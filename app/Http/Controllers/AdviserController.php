<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\OrganizationApplication;
use App\Models\User;
use App\Services\PdfSignatureService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class AdviserController extends Controller
{
    /**
     * Get the currently authenticated user from session
     * This system uses custom session-based authentication, not Laravel Auth
     * @return object|null User object with session data
     */
    private function getSessionUser()
    {
        if (!session('logged_in')) {
            return null;
        }
        
        // Build a user object from session data
        $user = new \stdClass();
        $user->user_id = session('user_id');
        $user->username = session('username');
        $user->user_role = session('user_role');
        $user->complete_name = session('complete_name');
        $user->department = session('department');
        $user->organization = session('organization');
        $user->user_email = session('user_email');
        $user->signature_pin = null; // Default to null
        
        // Try to get additional user data from database if available
        if (session('username')) {
            $dbUser = DB::table('users')
                ->where('username', session('username'))
                ->first();
            
            if ($dbUser) {
                $user->user_id = $dbUser->user_id;
                $user->complete_name = $dbUser->complete_name ?? $user->complete_name;
                $user->department = $dbUser->department ?? $user->department;
                $user->organization = $dbUser->organization ?? $user->organization;
                $user->user_email = $dbUser->user_email ?? $user->user_email;
                $user->signature_pin = $dbUser->signature_pin ?? null;
            }
        }
        
        return $user;
    }
    
    /**
     * Get organizations for the current user based on their role
     * - Advisers: via organization_applications.adviser_username
     * - College Deans: via organization_details.orgs_college matching user's department
     */
    private function getOrganizationsForUser($user)
    {
        $organizations = collect();
        $orgIds = [];
        $userRole = strtolower($user->user_role);
        
        // Check if user is an adviser - get orgs via multiple methods
        if ($userRole === 'adviser') {
            // Method 1: via adviser_username in organization_applications
            $adviserOrgs = DB::table('organization_applications')
                ->where('adviser_username', $user->username)
                ->select('orgsync_organization_id as orgs_id', 'organization_name', 'organization_college')
                ->get();
            
            foreach ($adviserOrgs as $org) {
                if ($org->orgs_id) {
                    $organizations->push($org);
                    $orgIds[] = $org->orgs_id;
                }
            }
            
            // Method 2: via adviser_name in organization_applications (when username is empty)
            if ($user->complete_name) {
                $adviserByName = DB::table('organization_applications')
                    ->where('adviser_name', $user->complete_name)
                    ->whereNotIn('orgsync_organization_id', $orgIds)
                    ->select('orgsync_organization_id as orgs_id', 'organization_name', 'organization_college')
                    ->get();
                
                foreach ($adviserByName as $org) {
                    if ($org->orgs_id && !in_array($org->orgs_id, $orgIds)) {
                        $organizations->push($org);
                        $orgIds[] = $org->orgs_id;
                    }
                }
            }
            
            // Method 3: via users.organization field matching organization name or abbreviation
            if ($user->organization) {
                $orgName = $user->organization;
                $directOrgs = DB::table('organization_details')
                    ->where(function($query) use ($orgName) {
                        $query->where('orgs_name', 'LIKE', '%' . $orgName . '%');
                    })
                    ->select('orgs_id', 'orgs_name as organization_name', 'orgs_college as organization_college')
                    ->get();
                
                foreach ($directOrgs as $org) {
                    if (!in_array($org->orgs_id, $orgIds)) {
                        $organizations->push($org);
                        $orgIds[] = $org->orgs_id;
                    }
                }
                
                // Also check organization_applications by organization name or abbreviation
                $appOrgs = DB::table('organization_applications')
                    ->where(function($query) use ($orgName) {
                        $query->where('organization_name', 'LIKE', '%' . $orgName . '%')
                              ->orWhere('abbreviation', $orgName)
                              ->orWhere('abbreviation', 'LIKE', '%' . $orgName . '%');
                    })
                    ->whereNotIn('orgsync_organization_id', $orgIds)
                    ->select('orgsync_organization_id as orgs_id', 'organization_name', 'organization_college')
                    ->get();
                
                foreach ($appOrgs as $org) {
                    if ($org->orgs_id && !in_array($org->orgs_id, $orgIds)) {
                        $organizations->push($org);
                        $orgIds[] = $org->orgs_id;
                    }
                }
            }
            
            // Method 4: via adviser_email matching user's email address
            if ($user->user_email) {
                $adviserByEmail = DB::table('organization_applications')
                    ->where('adviser_email', $user->user_email)
                    ->whereNotNull('orgsync_organization_id')
                    ->whereNotIn('orgsync_organization_id', $orgIds)
                    ->select('orgsync_organization_id as orgs_id', 'organization_name', 'organization_college')
                    ->get();
                
                foreach ($adviserByEmail as $org) {
                    if ($org->orgs_id && !in_array($org->orgs_id, $orgIds)) {
                        $organizations->push($org);
                        $orgIds[] = $org->orgs_id;
                    }
                }
            }
            
            // Method 5: via advisers table joining with users (if table has proper structure)
            // Note: The advisers table may be empty or have different structure in some deployments
            try {
                if (DB::getSchemaBuilder()->hasColumn('advisers', 'user_id')) {
                    $adviserRecord = DB::table('advisers')
                        ->where('user_id', $user->user_id)
                        ->first();
                    
                    if ($adviserRecord && isset($adviserRecord->orgs_id) && $adviserRecord->orgs_id) {
                        // Get organization from organizations table by seq_id
                        $linkedOrg = DB::table('organizations')
                            ->where('seq_id', $adviserRecord->orgs_id)
                            ->first();
                        
                        if ($linkedOrg && !in_array($linkedOrg->orgs_id, $orgIds)) {
                            // Get org details
                            $orgDetail = DB::table('organization_details')
                                ->where('orgs_id', $linkedOrg->orgs_id)
                                ->first();
                            
                            $organizations->push((object)[
                                'orgs_id' => $linkedOrg->orgs_id,
                                'organization_name' => $linkedOrg->orgs_name ?? ($orgDetail->orgs_name ?? 'Unknown'),
                                'organization_college' => $orgDetail->orgs_college ?? 'N/A'
                            ]);
                            $orgIds[] = $linkedOrg->orgs_id;
                        }
                    }
                }
            } catch (\Exception $e) {
                // Skip this method if advisers table doesn't have expected structure
                Log::debug('Advisers table lookup skipped: ' . $e->getMessage());
            }
        }
        
        // Check if user is a college dean - get orgs via department matching orgs_college
        if (in_array($userRole, ['college dean', 'college-dean'])) {
            $userDepartment = $user->department;
            
            // Get all organizations in the dean's college
            $deanOrgs = DB::table('organization_details')
                ->where('orgs_college', $userDepartment)
                ->orWhere('orgs_college', 'LIKE', '%' . $userDepartment . '%')
                ->select('orgs_id', 'orgs_name as organization_name', 'orgs_college as organization_college')
                ->get();
            
            foreach ($deanOrgs as $org) {
                if (!in_array($org->orgs_id, $orgIds)) {
                    $organizations->push($org);
                    $orgIds[] = $org->orgs_id;
                }
            }
            
            // Also get from organization_applications for the dean's college
            $deanAppOrgs = DB::table('organization_applications')
                ->where('organization_college', $userDepartment)
                ->orWhere('organization_college', 'LIKE', '%' . $userDepartment . '%')
                ->whereNotIn('orgsync_organization_id', $orgIds)
                ->select('orgsync_organization_id as orgs_id', 'organization_name', 'organization_college')
                ->get();
            
            foreach ($deanAppOrgs as $org) {
                if ($org->orgs_id && !in_array($org->orgs_id, $orgIds)) {
                    $organizations->push($org);
                    $orgIds[] = $org->orgs_id;
                }
            }
        }
        
        Log::info('Organizations found for user', [
            'username' => $user->username,
            'role' => $userRole,
            'count' => count($orgIds),
            'org_ids' => $orgIds
        ]);
        
        return [
            'organizations' => $organizations,
            'orgIds' => $orgIds
        ];
    }
    
    /**
     * Get adviser and dean for a specific organization
     */
    private function getOrganizationStaff($orgsId)
    {
        $staff = [
            'adviser' => null,
            'dean' => null
        ];
        
        // Get organization details for college info
        $orgDetails = DB::table('organization_details')
            ->where('orgs_id', $orgsId)
            ->first();
        
        // Also try to get college from organization_applications if not in details
        $orgApplication = DB::table('organization_applications')
            ->where('orgsync_organization_id', $orgsId)
            ->select('adviser_username', 'adviser_name', 'adviser_email', 'organization_college')
            ->first();
        
        // Get adviser from organization_applications
        if ($orgApplication) {
            $adviser = null;
            
            // Try to find adviser by username first
            if ($orgApplication->adviser_username) {
                $adviser = DB::table('users')
                    ->where('username', $orgApplication->adviser_username)
                    ->select('user_id', 'username', 'complete_name', 'user_email', 'department')
                    ->first();
            }
            
            // If not found by username, try by name
            if (!$adviser && $orgApplication->adviser_name) {
                $adviser = DB::table('users')
                    ->where('complete_name', $orgApplication->adviser_name)
                    ->where('user_role', 'adviser')
                    ->select('user_id', 'username', 'complete_name', 'user_email', 'department')
                    ->first();
            }
            
            if ($adviser) {
                $staff['adviser'] = [
                    'user_id' => $adviser->user_id,
                    'username' => $adviser->username,
                    'name' => $adviser->complete_name ?? $orgApplication->adviser_name,
                    'email' => $adviser->user_email ?? $orgApplication->adviser_email,
                    'department' => $adviser->department
                ];
            } elseif ($orgApplication->adviser_name) {
                // Fallback: use info from organization_applications
                $staff['adviser'] = [
                    'name' => $orgApplication->adviser_name,
                    'email' => $orgApplication->adviser_email
                ];
            }
        }
        
        // Get college info (prefer organization_details, fallback to organization_applications)
        $orgCollege = $orgDetails->orgs_college ?? ($orgApplication->organization_college ?? null);
        
        // Get college dean based on organization's college
        if ($orgCollege) {
            $dean = DB::table('users')
                ->whereIn('user_role', ['college dean', 'college-dean', 'College Dean'])
                ->where(function($query) use ($orgCollege) {
                    $query->where('department', $orgCollege)
                          ->orWhere('department', 'LIKE', '%' . $orgCollege . '%');
                })
                ->where('account_status', 'active')
                ->select('user_id', 'username', 'complete_name', 'user_email', 'department')
                ->first();
            
            if ($dean) {
                $staff['dean'] = [
                    'user_id' => $dean->user_id,
                    'username' => $dean->username,
                    'name' => $dean->complete_name,
                    'email' => $dean->user_email,
                    'department' => $dean->department
                ];
            }
        }
        
        return $staff;
    }

    /**
     * Get all event requests for the adviser's organizations
     */
    public function getEventRequests()
    {
        try {
            // Use session-based authentication (this system uses custom session auth)
            $user = $this->getSessionUser();
            
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not authenticated'
                ], 401);
            }
            
            Log::info('Adviser/Dean fetching event requests', [
                'user_id' => $user->user_id,
                'username' => $user->username,
                'role' => $user->user_role,
                'department' => $user->department
            ]);
            
            // Get organizations for this user (works for both advisers and deans)
            $orgData = $this->getOrganizationsForUser($user);
            $organizations = $orgData['organizations'];
            $orgIds = $orgData['orgIds'];

            Log::info('Organizations found for user', [
                'count' => count($orgIds),
                'ids' => $orgIds,
                'role' => $user->user_role
            ]);
            
            if (empty($orgIds)) {
                return response()->json([
                    'success' => true,
                    'events' => [],
                    'message' => 'No organizations assigned to this user'
                ]);
            }

            // Get events from the database (events table - new schema)
            $events = DB::table('events')
                ->whereIn('orgs_id', $orgIds)
                ->select([
                    'id',
                    'event_name',
                    'orgs_id',
                    'location',
                    'start_date',
                    'end_date',
                    'description',
                    'is_sdg_aligned',
                    'selected_sdgs',
                    'adviser_status',
                    'overall_status',
                    'event_type',
                    'letter_of_intent',
                    'letter_for_venue',
                    'letter_for_participation',
                    'outside_event_form',
                    'recommending_approval',
                    'other_documents',
                    'created_at as submitted_at'
                ])
                ->orderBy('created_at', 'desc')
                ->get()
                ->map(function ($event) use ($organizations) {
                    // Find organization name
                    $org = $organizations->first(function ($o) use ($event) {
                        return $o->orgs_id === $event->orgs_id;
                    });
                    
                    // Get organization staff (adviser & dean)
                    $staff = $this->getOrganizationStaff($event->orgs_id);
                    
                    // For adviser dashboard, use adviser_status as the primary status indicator
                    $status = strtolower($event->adviser_status ?? 'pending');
                    
                    return [
                        'id' => $event->id,
                        'event_name' => $event->event_name,
                        'organization_name' => $org ? $org->organization_name : 'Unknown',
                        'organization_college' => $org ? ($org->organization_college ?? 'N/A') : 'N/A',
                        'adviser' => $staff['adviser'],
                        'dean' => $staff['dean'],
                        'event_type' => 'inside',
                        'location' => $event->location,
                        'start_date' => date('M d, Y', strtotime($event->start_date)),
                        'end_date' => date('M d, Y', strtotime($event->end_date)),
                        'status' => $status,
                        'overall_status' => strtolower($event->overall_status ?? 'pending'),
                        'submitted_at' => date('M d, Y h:i A', strtotime($event->submitted_at)),
                    ];
                });

            Log::info('Events found', ['count' => $events->count()]);

            return response()->json([
                'success' => true,
                'events' => $events
            ]);

        } catch (\Exception $e) {
            Log::error('Error fetching event requests: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());
            return response()->json([
                'success' => false,
                'message' => 'Failed to load event requests',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get detailed information about a specific event
     */
    public function getEventDetails($eventId)
    {
        try {
            $user = $this->getSessionUser();
            
            // Get organizations for this user (works for both advisers and deans)
            $orgData = $this->getOrganizationsForUser($user);
            $organizations = $orgData['organizations'];
            $orgIds = $orgData['orgIds'];
            
            // Get event from the database (events table - new schema)
            $event = DB::table('events')
                ->where('id', $eventId)
                ->whereIn('orgs_id', $orgIds)
                ->select([
                    'id',
                    'event_name',
                    'orgs_id',
                    'location',
                    'description',
                    'start_date',
                    'end_date',
                    'is_sdg_aligned',
                    'selected_sdgs',
                    'adviser_status',
                    'overall_status',
                    'event_type',
                    'letter_of_intent',
                    'letter_for_venue',
                    'letter_for_participation',
                    'outside_event_form',
                    'recommending_approval',
                    'other_documents',
                    'created_at as submitted_at'
                ])
                ->first();

            if (!$event) {
                return response()->json([
                    'success' => false,
                    'message' => 'Event not found or you do not have permission to view this event'
                ], 404);
            }

            // Find organization
            $org = $organizations->first(function ($o) use ($event) {
                return $o->orgs_id === $event->orgs_id;
            });
            
            // Get organization staff (adviser & dean)
            $staff = $this->getOrganizationStaff($event->orgs_id);
            
            // For adviser dashboard, use adviser_status as the primary status indicator
            $status = strtolower($event->adviser_status ?? 'pending');
            
            return response()->json([
                'success' => true,
                'event' => [
                    'id' => $event->id,
                    'event_name' => $event->event_name,
                    'organization_name' => $org ? $org->organization_name : 'Unknown',
                    'organization_college' => $org ? ($org->organization_college ?? 'N/A') : 'N/A',
                    'adviser' => $staff['adviser'],
                    'dean' => $staff['dean'],
                    'event_type' => $event->event_type ?? 'inside',
                    'location' => $event->location,
                    'description' => $event->description,
                    'start_date' => $event->start_date,
                    'end_date' => $event->end_date,
                    'is_sdg_aligned' => $event->is_sdg_aligned == 1,
                    'selected_sdgs' => json_decode($event->selected_sdgs),
                    'status' => $status,
                    'overall_status' => strtolower($event->overall_status ?? 'pending'),
                    'submitted_at' => date('M d, Y h:i A', strtotime($event->submitted_at)),
                    'letter_of_intent' => $event->letter_of_intent ?? null,
                    'letter_for_venue' => $event->letter_for_venue ?? null,
                    'letter_for_participation' => $event->letter_for_participation ?? null,
                    'outside_event_form' => $event->outside_event_form ?? null,
                    'recommending_approval' => $event->recommending_approval ?? null,
                    'other_documents' => json_decode($event->other_documents ?? '[]', true) ?? []
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Error fetching event details: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to load event details'
            ], 500);
        }
    }

    /**
     * Get all organizations for the current adviser/dean
     */
    public function getOrganizations()
    {
        try {
            $user = $this->getSessionUser();
            
            $orgData = $this->getOrganizationsForUser($user);
            $organizations = $orgData['organizations'];
            
            // Enrich with staff info
            $enrichedOrgs = $organizations->map(function($org) {
                $staff = $this->getOrganizationStaff($org->orgs_id);
                
                // Get organization details
                $details = DB::table('organization_details')
                    ->where('orgs_id', $org->orgs_id)
                    ->first();
                
                return [
                    'orgs_id' => $org->orgs_id,
                    'organization_name' => $org->organization_name,
                    'organization_college' => $org->organization_college ?? ($details->orgs_college ?? 'N/A'),
                    'orgs_type' => $details->orgs_type ?? 'N/A',
                    'orgs_status' => $details->orgs_status ?? 'active',
                    'adviser' => $staff['adviser'],
                    'dean' => $staff['dean']
                ];
            });
            
            return response()->json([
                'success' => true,
                'organizations' => $enrichedOrgs,
                'count' => $enrichedOrgs->count(),
                'user_role' => $user->user_role
            ]);
            
        } catch (\Exception $e) {
            Log::error('Error fetching organizations: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to load organizations'
            ], 500);
        }
    }
    
    /**
     * Get staff (adviser & dean) for a specific organization - API endpoint
     */
    public function getOrganizationStaffApi($orgsId)
    {
        try {
            $staff = $this->getOrganizationStaff($orgsId);
            
            // Get organization details
            $details = DB::table('organization_details')
                ->where('orgs_id', $orgsId)
                ->first();
            
            return response()->json([
                'success' => true,
                'organization' => [
                    'orgs_id' => $orgsId,
                    'orgs_name' => $details->orgs_name ?? 'Unknown',
                    'orgs_college' => $details->orgs_college ?? 'N/A',
                    'orgs_type' => $details->orgs_type ?? 'N/A'
                ],
                'staff' => $staff
            ]);
            
        } catch (\Exception $e) {
            Log::error('Error fetching organization staff: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to load organization staff'
            ], 500);
        }
    }

    /**
     * Get detailed organization information - API endpoint
     */
    public function getOrganizationDetails($orgsId)
    {
        try {
            $user = $this->getSessionUser();
            
            // Get organization details - try organization_details first
            $details = DB::table('organization_details')
                ->where('orgs_id', $orgsId)
                ->first();
            
            // Get application data for more info
            $application = DB::table('organization_applications')
                ->where('orgsync_organization_id', $orgsId)
                ->first();
            
            // If neither exists, return error
            if (!$details && !$application) {
                return response()->json([
                    'success' => false,
                    'message' => 'Organization not found'
                ], 404);
            }
            
            // Get staff info
            $staff = $this->getOrganizationStaff($orgsId);
            
            // Get officers from organization_applications
            $officers = [];
            if ($application) {
                $officers = [
                    'president' => [
                        'name' => $application->president_name ?? null,
                        'email' => $application->email_address ?? null,
                        'contact' => $application->contact_number ?? null,
                        'year_level' => $application->year_level ?? null,
                        'degree_program' => $application->degree_program ?? null,
                    ],
                    'vice_president' => [
                        'name' => $application->vice_president_name ?? null,
                    ],
                    'secretary' => [
                        'name' => $application->secretary_name ?? null,
                    ],
                    'treasurer' => [
                        'name' => $application->treasurer_name ?? null,
                    ],
                    'auditor' => [
                        'name' => $application->auditor_name ?? null,
                    ],
                    'pio' => [
                        'name' => $application->pio_name ?? null,
                    ],
                ];
            }
            
            // Get event statistics
            $eventStats = DB::table('events')
                ->where('orgs_id', $orgsId)
                ->selectRaw("
                    COUNT(*) as total_events,
                    SUM(CASE WHEN LOWER(overall_status) = 'approved' THEN 1 ELSE 0 END) as approved_events,
                    SUM(CASE WHEN LOWER(overall_status) = 'pending' THEN 1 ELSE 0 END) as pending_events,
                    SUM(CASE WHEN LOWER(overall_status) = 'completed' THEN 1 ELSE 0 END) as completed_events
                ")
                ->first();
            
            // Get members count if organization_members table exists
            $membersCount = 0;
            try {
                $membersCount = DB::table('organization_members')
                    ->where('orgs_id', $orgsId)
                    ->count();
            } catch (\Exception $e) {
                // Table doesn't exist, use default count
                $membersCount = 0;
            }
            
            return response()->json([
                'success' => true,
                'organization' => [
                    'orgs_id' => $orgsId,
                    'orgs_name' => $details->orgs_name ?? ($application->organization_name ?? 'Unknown'),
                    'orgs_abbreviation' => $application->abbreviation ?? null,
                    'orgs_college' => $details->orgs_college ?? ($application->organization_college ?? 'N/A'),
                    'orgs_type' => $details->orgs_type ?? ($application->organization_type ?? 'N/A'),
                    'orgs_status' => $details->orgs_status ?? 'active',
                    'orgs_description' => $details->orgs_desc ?? ($application->organization_description ?? ''),
                    'orgs_founded_year' => $details->orgs_founded_year ?? null,
                    'orgs_logo' => $details->orgs_logo ?? ($application->logo_path ?? null),
                    'orgs_email' => $application->organization_email ?? null,
                ],
                'officers' => $officers,
                'staff' => $staff,
                'statistics' => [
                    'total_events' => $eventStats->total_events ?? 0,
                    'approved_events' => $eventStats->approved_events ?? 0,
                    'pending_events' => $eventStats->pending_events ?? 0,
                    'completed_events' => $eventStats->completed_events ?? 0,
                    'members_count' => $membersCount,
                ]
            ]);
            
        } catch (\Exception $e) {
            Log::error('Error fetching organization details: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to load organization details'
            ], 500);
        }
    }

    /**
     * Verify adviser's signature PIN
     */
    public function verifyPin(Request $request)
    {
        try {
            $user = $this->getSessionUser();
            $pin = $request->input('pin');

            // Check if user has set up a PIN
            if (empty($user->signature_pin)) {
                return response()->json([
                    'success' => false,
                    'message' => 'You have not set up a signature PIN yet. Please set up your PIN in your profile settings.'
                ]);
            }

            // Verify PIN
            if ($user->signature_pin !== $pin) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid PIN. Please try again.'
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => 'PIN verified successfully'
            ]);

        } catch (\Exception $e) {
            Log::error('Error verifying PIN: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to verify PIN'
            ], 500);
        }
    }

    /**
     * Approve an event
     */
    public function approveEvent(Request $request, $eventId)
    {
        try {
            $user = $this->getSessionUser();
            $pin = $request->input('pin');
            $signatures = $request->input('signatures', []);

            // Verify PIN
            if (empty($user->signature_pin)) {
                return response()->json([
                    'success' => false,
                    'message' => 'You have not set up a signature PIN yet.'
                ]);
            }

            if ($user->signature_pin !== $pin) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid PIN.'
                ]);
            }

            // Validate that signatures were provided
            if (empty($signatures)) {
                return response()->json([
                    'success' => false,
                    'message' => 'No signatures provided. Please sign all documents.'
                ]);
            }
            
            // Fetch event from events table (new schema)
            $event = DB::table('events')
                ->where('id', $eventId)
                ->first();
            
            if (!$event) {
                return response()->json([
                    'success' => false,
                    'message' => 'Event not found'
                ], 404);
            }
            
            // Verify adviser/dean has access using the same lookup method
            $orgData = $this->getOrganizationsForUser($user);
            $orgIds = $orgData['orgIds'];

            if (!in_array($event->orgs_id, $orgIds)) {
                return response()->json([
                    'success' => false,
                    'message' => 'You do not have permission to approve this event'
                ], 403);
            }
            
            // Parse documents from event columns (new schema)
            $documents = [
                'letter_of_intent' => $event->letter_of_intent ?? null,
                'letter_for_venue' => $event->letter_for_venue ?? null,
                'letter_for_participation' => $event->letter_for_participation ?? null,
                'outside_event_form' => $event->outside_event_form ?? null,
                'recommending_approval' => $event->recommending_approval ?? null,
                'other_documents' => json_decode($event->other_documents ?? '[]', true) ?? [],
                'event_type' => $event->event_type ?? 'inside'
            ];
            
            // Prepare documents for signing
            $documentsToSign = [];
            foreach ($signatures as $sig) {
                $docType = $sig['document'] ?? null;
                $documentPath = null;
                
                // Get document path based on type from the parsed documents
                if (isset($documents[$docType])) {
                    $documentPath = $documents[$docType];
                }
                
                if ($documentPath && isset($sig['signature'])) {
                    $documentsToSign[] = [
                        'path' => $documentPath,
                        'signature' => $sig['signature'],
                        'position' => $sig['position'] ?? ['x' => 50, 'y' => 50, 'percentX' => 10, 'percentY' => 10],
                        'type' => $docType
                    ];
                }
            }
            
            // Embed signatures into PDF documents
            $successfullySignedCount = 0;
            $unsignedCount = 0;
            $signedDocuments = [];
            
            if (!empty($documentsToSign)) {
                $pdfSignatureService = new PdfSignatureService();
                $signedDocuments = $pdfSignatureService->embedMultipleSignatures(
                    $documentsToSign,
                    $user->complete_name,
                    now()->format('M d, Y h:i A')
                );
                
                // Update document paths with signed versions
                foreach ($signedDocuments as $signedDoc) {
                    $docType = $signedDoc['type'];
                    if ($docType && isset($documents[$docType])) {
                        // Update the path to the signed version
                        $documents[$docType] = $signedDoc['signed'];
                        
                        if ($signedDoc['successfully_signed']) {
                            $successfullySignedCount++;
                        } else {
                            $unsignedCount++;
                        }
                    }
                }
            }
            
            // Update event status and signed documents in the events table
            $now = now();
            
            // Build update data with individual document columns
            $updateData = [
                'adviser_status' => 'approved',
                'adviser_approved_at' => $now,
                'sas_status' => 'pending', // Set SAS status to pending after adviser approval
                'updated_at' => $now
            ];
            
            // Update individual document columns if they were signed
            foreach ($documents as $docType => $docPath) {
                if (in_array($docType, ['letter_of_intent', 'letter_for_venue', 'letter_for_participation', 'outside_event_form', 'recommending_approval'])) {
                    $updateData[$docType] = $docPath;
                }
            }
            
            // Handle other_documents separately (it's JSON)
            if (isset($documents['other_documents'])) {
                $updateData['other_documents'] = json_encode($documents['other_documents']);
            }
            
            DB::table('events')
                ->where('id', $eventId)
                ->update($updateData);

            // Log the approval
            Log::info('Event approved', [
                'event_id' => $eventId,
                'event_name' => $event->event_name ?? 'N/A',
                'approved_by' => $user->complete_name,
                'adviser_id' => $user->user_id
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Event approved successfully',
                'successfully_signed_count' => $successfullySignedCount,
                'unsigned_count' => $unsignedCount,
                'total_documents' => count($documents)
            ]);

        } catch (\Exception $e) {
            Log::error('Error approving event: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to approve event: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Reject an event
     */
    public function rejectEvent($eventId, Request $request)
    {
        try {
            $user = $this->getSessionUser();
            
            $request->validate([
                'rejection_reason' => 'required|string|max:1000'
            ]);

            // Fetch event from events table (new unified schema)
            $event = DB::table('events')
                ->where('id', $eventId)
                ->first();
            
            if (!$event) {
                return response()->json([
                    'success' => false,
                    'message' => 'Event not found'
                ], 404);
            }

            // Verify adviser/dean has access using the same lookup method
            $orgData = $this->getOrganizationsForUser($user);
            $orgIds = $orgData['orgIds'];

            if (!in_array($event->orgs_id, $orgIds)) {
                return response()->json([
                    'success' => false,
                    'message' => 'You do not have permission to reject this event'
                ], 403);
            }

            // Update event status in events table
            $now = now();
            
            DB::table('events')
                ->where('id', $eventId)
                ->update([
                    'adviser_status' => 'rejected',
                    'overall_status' => 'rejected',
                    'updated_at' => $now
                ]);

            // Log the rejection
            Log::info('Event rejected', [
                'event_id' => $eventId,
                'event_name' => $event->event_name ?? 'N/A',
                'rejected_by' => $user->complete_name,
                'adviser_id' => $user->user_id,
                'reason' => $request->rejection_reason
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Event rejected successfully'
            ]);

        } catch (\Exception $e) {
            Log::error('Error rejecting event: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to reject event: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * View/download event document securely
     */
    public function viewDocument(Request $request, $eventId, $documentType)
    {
        try {
            $user = $this->getSessionUser();
            
            // Get organizations for this user (reuse the same method for consistency)
            $orgData = $this->getOrganizationsForUser($user);
            $orgIds = $orgData['orgIds'];
            
            if (empty($orgIds)) {
                abort(403, 'No organizations assigned to this user');
            }
            
            // Get event from events table (new schema)
            $event = DB::table('events')
                ->where('id', $eventId)
                ->whereIn('orgs_id', $orgIds)
                ->select([
                    'id',
                    'letter_of_intent',
                    'letter_for_venue',
                    'letter_for_participation',
                    'outside_event_form',
                    'recommending_approval',
                    'other_documents'
                ])
                ->first();

            if (!$event) {
                abort(403, 'Unauthorized access to document');
            }
            
            // Build documents array from event columns
            $documents = [
                'letter_of_intent' => $event->letter_of_intent,
                'letter_for_venue' => $event->letter_for_venue,
                'letter_for_participation' => $event->letter_for_participation,
                'outside_event_form' => $event->outside_event_form,
                'recommending_approval' => $event->recommending_approval,
                'other_documents' => json_decode($event->other_documents ?? '[]', true) ?? []
            ];

            // Get document path based on type
            $documentPath = null;
            switch ($documentType) {
                case 'letter_of_intent':
                    $documentPath = $documents['letter_of_intent'] ?? null;
                    break;
                case 'letter_for_venue':
                    $documentPath = $documents['letter_for_venue'] ?? null;
                    break;
                case 'letter_for_participation':
                    $documentPath = $documents['letter_for_participation'] ?? null;
                    break;
                case 'outside_event_form':
                    $documentPath = $documents['outside_event_form'] ?? null;
                    break;
                case 'recommending_approval':
                    $documentPath = $documents['recommending_approval'] ?? null;
                    break;
                default:
                    // Check if it's an other_document
                    if (preg_match('/^other_document_(\d+)$/', $documentType, $matches)) {
                        $index = (int)$matches[1];
                        $otherDocs = $documents['other_documents'] ?? [];
                        if (isset($otherDocs[$index])) {
                            $documentPath = $otherDocs[$index];
                        }
                    }
            }

            if (!$documentPath) {
                Log::error('Document path not found in JSON', [
                    'event_id' => $eventId,
                    'document_type' => $documentType,
                    'available_docs' => array_keys($documents)
                ]);
                abort(404, 'Document not found');
            }

            // Check if file exists
            if (!Storage::disk('public')->exists($documentPath)) {
                Log::error('Document file does not exist', [
                    'path' => $documentPath,
                    'storage_path' => Storage::disk('public')->path($documentPath)
                ]);
                abort(404, 'Document file not found');
            }

            // Return the file as a response
            $fullPath = Storage::disk('public')->path($documentPath);
            $mimeType = mime_content_type($fullPath) ?: 'application/pdf';
            
            return response()->file($fullPath, [
                'Content-Type' => $mimeType,
                'Content-Disposition' => 'inline; filename="' . basename($documentPath) . '"'
            ]);

        } catch (\Exception $e) {
            Log::error('Error viewing document: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());
            abort(500, 'Failed to load document: ' . $e->getMessage());
        }
    }
    
    /**
     * Detect signature positions in event document
     */
    public function detectSignaturePosition(Request $request, $eventId, $documentType)
    {
        try {
            $user = $this->getSessionUser();
            
            // Get organizations for this user (reuse the same method for consistency)
            $orgData = $this->getOrganizationsForUser($user);
            $orgIds = $orgData['orgIds'];
            
            if (empty($orgIds)) {
                return response()->json(['success' => false, 'message' => 'No organizations assigned'], 403);
            }
            
            // Get event from events table (new schema)
            $event = DB::table('events')
                ->where('id', $eventId)
                ->whereIn('orgs_id', $orgIds)
                ->select([
                    'id',
                    'letter_of_intent',
                    'letter_for_venue',
                    'letter_for_participation',
                    'outside_event_form',
                    'recommending_approval',
                    'other_documents'
                ])
                ->first();

            if (!$event) {
                return response()->json(['success' => false, 'message' => 'Event not found'], 403);
            }

            // Build documents array and get document path
            $documents = [
                'letter_of_intent' => $event->letter_of_intent,
                'letter_for_venue' => $event->letter_for_venue,
                'letter_for_participation' => $event->letter_for_participation,
                'outside_event_form' => $event->outside_event_form,
                'recommending_approval' => $event->recommending_approval,
                'other_documents' => json_decode($event->other_documents ?? '[]', true) ?? []
            ];
            $documentPath = $documents[$documentType] ?? null;

            if (!$documentPath || !Storage::disk('public')->exists($documentPath)) {
                return response()->json(['success' => false, 'message' => 'Document not found'], 404);
            }

            // Use PDF signature service to detect positions
            $pdfService = new \App\Services\PdfSignatureService();
            $result = $pdfService->detectSignaturePositions($documentPath);

            return response()->json($result);

        } catch (\Exception $e) {
            Log::error('Error detecting signature position: ' . $e->getMessage());
            return response()->json([
                'success' => false, 
                'message' => 'Failed to detect signature positions: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Prepare documents for signing by matching signatures with document paths
     */
    private function prepareDocumentsForSigning($event, $signatures)
    {
        $documents = [];
        
        foreach ($signatures as $sig) {
            $docType = $sig['document'] ?? null;
            $documentPath = null;
            
            // Get document path based on type
            switch ($docType) {
                case 'letter_of_intent':
                    $documentPath = $event->letter_of_intent;
                    break;
                case 'letter_for_venue':
                    $documentPath = $event->letter_for_venue;
                    break;
                case 'letter_for_participation':
                    $documentPath = $event->letter_for_participation;
                    break;
                case 'outside_event_form':
                    $documentPath = $event->outside_event_form;
                    break;
                case 'recommending_approval':
                    $documentPath = $event->recommending_approval;
                    break;
                default:
                    // Check if it's an other_document
                    if (preg_match('/^other_document_(\d+)$/', $docType, $matches)) {
                        $index = (int)$matches[1];
                        if (isset($event->other_documents[$index])) {
                            $documentPath = $event->other_documents[$index];
                        }
                    }
            }
            
            if ($documentPath && isset($sig['signature'])) {
                $documents[] = [
                    'path' => $documentPath,
                    'signature' => $sig['signature'],
                    'position' => $sig['position'] ?? ['x' => 50, 'y' => 50, 'percentX' => 10, 'percentY' => 10],
                    'type' => $docType
                ];
            }
        }
        
        return $documents;
    }

    /**
     * Get the current user's PIN status
     */
    public function getPinStatus()
    {
        try {
            $user = $this->getSessionUser();
            
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not authenticated'
                ], 401);
            }
            
            // Check if the user has a PIN set
            $hasPin = !empty($user->signature_pin);
            
            return response()->json([
                'success' => true,
                'has_pin' => $hasPin
            ]);
            
        } catch (\Exception $e) {
            Log::error('Error checking PIN status: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error checking PIN status'
            ], 500);
        }
    }

    /**
     * Save/Update the user's signature PIN
     */
    public function savePin(Request $request)
    {
        try {
            $user = $this->getSessionUser();
            
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not authenticated'
                ], 401);
            }
            
            $currentPin = $request->input('current_pin');
            $newPin = $request->input('new_pin');
            
            // Validate new PIN format
            if (!preg_match('/^\d{6}$/', $newPin)) {
                return response()->json([
                    'success' => false,
                    'message' => 'New PIN must be exactly 6 digits'
                ], 422);
            }
            
            // Get the database user record
            $dbUser = DB::table('users')
                ->where('username', session('username'))
                ->first();
            
            if (!$dbUser) {
                return response()->json([
                    'success' => false,
                    'message' => 'User record not found'
                ], 404);
            }
            
            // If user already has a PIN, verify the current PIN
            if (!empty($dbUser->signature_pin)) {
                if (empty($currentPin)) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Current PIN is required to set a new PIN'
                    ], 422);
                }
                
                if ($dbUser->signature_pin !== $currentPin) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Current PIN is incorrect'
                    ], 422);
                }
            }
            
            // Update the PIN in the database
            DB::table('users')
                ->where('username', session('username'))
                ->update([
                    'signature_pin' => $newPin,
                    'user_updated_at' => now()
                ]);
            
            Log::info('Signature PIN updated', [
                'user_id' => $user->user_id,
                'username' => $user->username
            ]);
            
            return response()->json([
                'success' => true,
                'message' => 'Your signature PIN has been saved successfully'
            ]);
            
        } catch (\Exception $e) {
            Log::error('Error saving PIN: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error saving PIN: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get events from the adviser's assigned organizations
     */
    public function getAdviserEvents(Request $request)
    {
        try {
            $user = $this->getSessionUser();
            
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Not authenticated'
                ], 401);
            }

            // Get organizations for this adviser
            $orgData = $this->getOrganizationsForUser($user);
            $orgIds = $orgData['orgIds']; // Fixed: was 'org_ids', should be 'orgIds'

            Log::info('Adviser Events Request', [
                'user' => $user->username,
                'org_ids' => $orgIds,
                'org_count' => count($orgIds)
            ]);

            if (empty($orgIds)) {
                return response()->json([
                    'success' => true,
                    'events' => [],
                    'debug' => [
                        'message' => 'No organizations found for this adviser',
                        'user' => $user->username,
                        'user_role' => $user->user_role
                    ]
                ]);
            }

            // Build the query for events from adviser's organizations
            $eventsQuery = DB::table('events')
                ->leftJoin('organization_details', 'events.orgs_id', '=', 'organization_details.orgs_id')
                ->whereIn('events.orgs_id', $orgIds);

            // Filter by status if provided
            if ($request->has('status')) {
                $status = strtoupper($request->input('status'));
                $eventsQuery->where('events.ev_status', $status);
            }

            $events = $eventsQuery->select(
                'events.*',
                'organization_details.orgs_name as organization_name'
            )->get();

            // Enrich each event with additional data
            $events = $events->map(function($event) {
                // Get attendee count
                $attendeeCount = DB::table('event_attendees')
                    ->where('event_id', $event->id)
                    ->count();
                
                // Get rating stats
                $ratingStats = DB::table('event_ratings')
                    ->where('event_id', $event->id)
                    ->select(
                        DB::raw('AVG(overall_rating) as avg_rating'),
                        DB::raw('COUNT(*) as rating_count')
                    )
                    ->first();
                
                // Get finance report info
                $financeReport = DB::table('event_finance_reports')
                    ->where('event_id', $event->id)
                    ->select('report_status', 'submitted_at', 'total_income', 'total_expenses')
                    ->first();
                
                // Add computed fields with proper names
                $event->event_id = $event->id; // Add event_id alias for frontend compatibility
                $event->attendee_count = $attendeeCount;
                $event->avg_rating = $ratingStats->avg_rating ?? 0;
                $event->rating_count = $ratingStats->rating_count ?? 0;
                $event->report_status = $financeReport->report_status ?? 'pending';
                $event->finance_submitted_at = $financeReport->submitted_at ?? null;
                $event->total_income = $financeReport->total_income ?? 0;
                $event->total_expenses = $financeReport->total_expenses ?? 0;
                $event->sdg_aligned = $event->is_sdg_aligned; // Add sdg_aligned alias
                $event->is_finance_late = false;
                
                // Calculate if finance report is late (2 days after event end)
                if ($event->ev_status === 'completed' && $event->end_date) {
                    $endDate = new \DateTime($event->end_date);
                    $deadline = clone $endDate;
                    $deadline->modify('+2 days');
                    $now = new \DateTime();
                    
                    if (!$event->finance_submitted_at && $now > $deadline) {
                        $event->is_finance_late = true;
                        $event->report_status = 'Late';
                    } else if (!$event->finance_submitted_at) {
                        $event->report_status = 'Pending';
                    }
                }
                
                return $event;
            });

            Log::info('Adviser Events Response', [
                'event_count' => $events->count(),
                'org_ids' => $orgIds
            ]);

            return response()->json([
                'success' => true,
                'events' => $events,
                'organization_ids' => $orgIds,
                'debug' => [
                    'org_count' => count($orgIds),
                    'event_count' => $events->count()
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Error fetching adviser events: ' . $e->getMessage());
            Log::error($e->getTraceAsString());
            return response()->json([
                'success' => false,
                'message' => 'Failed to load events: ' . $e->getMessage(),
                'error_details' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get analytics data for events from adviser's organizations
     */
    public function getEventsAnalytics(Request $request)
    {
        try {
            $user = $this->getSessionUser();
            
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Not authenticated'
                ], 401);
            }

            // Get organizations for this adviser
            $orgData = $this->getOrganizationsForUser($user);
            $orgIds = $orgData['org_ids'];

            if (empty($orgIds)) {
                return response()->json([
                    'success' => true,
                    'analytics' => [
                        'total_events' => 0,
                        'completed_events' => 0,
                        'pending_events' => 0,
                        'sdg_aligned_events' => 0,
                        'late_reports' => 0,
                        'total_attendees' => 0,
                        'avg_rating' => 0
                    ]
                ]);
            }

            // Get analytics
            $analytics = DB::table('events')
                ->leftJoin('event_attendees', 'events.id', '=', 'event_attendees.event_id')
                ->leftJoin('event_ratings', 'events.id', '=', 'event_ratings.event_id')
                ->leftJoin('event_finance_reports', 'events.id', '=', 'event_finance_reports.event_id')
                ->whereIn('events.orgs_id', $orgIds)
                ->select(
                    DB::raw('COUNT(DISTINCT events.id) as total_events'),
                    DB::raw('SUM(CASE WHEN events.ev_status = "completed" THEN 1 ELSE 0 END) as completed_events'),
                    DB::raw('SUM(CASE WHEN events.ev_status = "pending" THEN 1 ELSE 0 END) as pending_events'),
                    DB::raw('SUM(CASE WHEN events.is_sdg_aligned = 1 THEN 1 ELSE 0 END) as sdg_aligned_events'),
                    DB::raw('COUNT(DISTINCT event_attendees.attendee_id) as total_attendees'),
                    DB::raw('AVG(event_ratings.overall_rating) as avg_rating')
                )
                ->first();

            // Calculate late reports
            $completedEvents = DB::table('events')
                ->leftJoin('event_finance_reports', 'events.id', '=', 'event_finance_reports.event_id')
                ->whereIn('events.orgs_id', $orgIds)
                ->where('events.ev_status', 'completed')
                ->select('events.id as event_id', 'events.end_date', 'event_finance_reports.submitted_at')
                ->get();

            $lateReports = 0;
            $now = new \DateTime();
            
            foreach ($completedEvents as $event) {
                if (!$event->submitted_at && $event->end_date) {
                    $endDate = new \DateTime($event->end_date);
                    $deadline = $endDate->modify('+2 days');
                    
                    if ($now > $deadline) {
                        $lateReports++;
                    }
                }
            }

            return response()->json([
                'success' => true,
                'analytics' => [
                    'total_events' => $analytics->total_events ?? 0,
                    'completed_events' => $analytics->completed_events ?? 0,
                    'pending_events' => $analytics->pending_events ?? 0,
                    'sdg_aligned_events' => $analytics->sdg_aligned_events ?? 0,
                    'late_reports' => $lateReports,
                    'total_attendees' => $analytics->total_attendees ?? 0,
                    'avg_rating' => round($analytics->avg_rating ?? 0, 2)
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Error fetching analytics: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to load analytics'
            ], 500);
        }
    }

    /**
     * Get concern requests for the adviser's organizations
     */
    public function getConcernRequests(Request $request)
    {
        try {
            $user = $this->getSessionUser();
            
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not authenticated'
                ], 401);
            }

            // Fetch all concern requests (adviser can see all pending ones for their review)
            $concerns = DB::table('concern_requests')
                ->orderBy('created_at', 'desc')
                ->get();

            return response()->json([
                'success' => true,
                'concerns' => $concerns
            ]);

        } catch (\Exception $e) {
            Log::error('Error fetching concern requests: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to load concern requests'
            ], 500);
        }
    }

    /**
     * Process (approve/reject) a concern request
     */
    public function processConcernRequest(Request $request, $requestId)
    {
        try {
            $user = $this->getSessionUser();
            
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not authenticated'
                ], 401);
            }

            $action = $request->input('action'); // 'approve' or 'reject'
            $remarks = $request->input('remarks', '');

            $concernRequest = DB::table('concern_requests')
                ->where('request_id', $requestId)
                ->first();

            if (!$concernRequest) {
                return response()->json([
                    'success' => false,
                    'message' => 'Request not found'
                ], 404);
            }

            // Verify this adviser is assigned to this organization
            // Use getOrganizationsForUser() which aggregates multiple methods for finding adviser orgs
            $adviserOrgs = $this->getOrganizationsForUser($user);
            $adviserOrgIds = $adviserOrgs->pluck('orgs_id')->toArray();

            // If adviser has no assigned organizations, return a helpful message
            if (empty($adviserOrgIds)) {
                Log::warning('Adviser has no assigned organizations', [
                    'request_id' => $requestId,
                    'session_email' => session('user_email'),
                    'session_complete_name' => session('complete_name'),
                    'user_object' => $user
                ]);

                return response()->json([
                    'success' => false,
                    'message' => 'You are not assigned to any organizations. Please contact your administrator.'
                ], 403);
            }

            // Log for debugging if authorization fails
            if (!in_array($concernRequest->orgs_id, $adviserOrgIds)) {
                Log::warning('Adviser not authorized for concern request', [
                    'request_id' => $requestId,
                    'concern_orgs_id' => $concernRequest->orgs_id,
                    'adviser_orgs' => $adviserOrgIds,
                    'session_email' => session('user_email'),
                    'session_complete_name' => session('complete_name'),
                    'user_object' => $user
                ]);

                return response()->json([
                    'success' => false,
                    'message' => 'You are not authorized to process this request'
                ], 403);
            }

            $newStatus = $action === 'approve' ? 'approved' : 'rejected';

            // Update the adviser status
            $updateData = [
                'adviser_status' => $newStatus,
                'adviser_approved_at' => now(),
                'adviser_remarks' => $remarks,
                'updated_at' => now()
            ];

            // If rejected, update overall status
            if ($action === 'reject') {
                $updateData['status'] = 'rejected';
            }

            DB::table('concern_requests')
                ->where('request_id', $requestId)
                ->update($updateData);

            Log::info('Concern request processed by adviser', [
                'request_id' => $requestId,
                'action' => $action,
                'adviser' => $user->full_name ?? session('full_name')
            ]);

            return response()->json([
                'success' => true,
                'message' => $action === 'approve' 
                    ? 'Request approved and forwarded to College Dean' 
                    : 'Request rejected'
            ]);

        } catch (\Exception $e) {
            Log::error('Error processing concern request: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to process request: ' . $e->getMessage()
            ], 500);
        }
    }
}
