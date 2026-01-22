<?php

namespace App\Http\Controllers;

use App\Models\College;
use App\Models\Dean;
use App\Models\Organization;
use App\Models\OrganizationApplication;
use App\Models\OrganizationDetail;
use App\Models\User;
use App\Models\Event;
use App\Models\SignatoryRouting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

class CollegeDeanDashboardController extends Controller
{
    /**
     * Get the current dean from the dean table based on session
     */
    protected function getCurrentDean()
    {
        $userId = session('user_id');
        $userEmail = session('user_email');
        $department = session('department');
        $collegeId = session('college_id');
        $userRole = session('user_role');
        
        // Debug logging
        Log::debug('getCurrentDean called', [
            'user_id' => $userId,
            'user_email' => $userEmail,
            'department' => $department,
            'college_id' => $collegeId,
            'user_role' => $userRole
        ]);
        
        // First try to find dean by user_id in dean table
        $dean = Dean::where('user_id', $userId)
            ->where('is_active', true)
            ->first();
        
        if ($dean) {
            Log::debug('Found dean in dean table by user_id');
            return $dean;
        }
        
        // Try by email
        if ($userEmail) {
            $dean = Dean::where('dean_email', $userEmail)
                ->where('is_active', true)
                ->first();
            
            if ($dean) {
                Log::debug('Found dean in dean table by email');
                return $dean;
            }
        }
        
        // Try by department/college code
        if ($department) {
            $dean = Dean::where('college_code', strtoupper($department))
                ->orWhere('department', $department)
                ->where('is_active', true)
                ->first();
            
            if ($dean) {
                Log::debug('Found dean in dean table by department');
                return $dean;
            }
        }
        
        // Fallback: Check colleges table for backward compatibility
        $college = null;
        
        // Try by college_id from session
        if ($collegeId) {
            $college = College::where('college_id', $collegeId)->first();
            Log::debug('Checking college by college_id', ['college_id' => $collegeId, 'found' => (bool)$college]);
        }
        
        // Try by dean_user_id
        if (!$college) {
            $college = College::where('college_dean_id', $userId)
                ->orWhere('dean_user_id', $userId)
                ->first();
        }
        
        if (!$college && $userEmail) {
            $college = College::where('dean_email', $userEmail)->first();
        }
        
        if (!$college && $department) {
            // Try to match by department name or code
            $college = College::where('college_code', strtoupper($department))
                ->orWhere('college_name', $department)
                ->orWhere('college_name', 'LIKE', '%' . $department . '%')
                ->first();
        }
        
        // Also try to get college from users table
        if (!$college && $userId) {
            $user = DB::table('users')
                ->where('user_id', $userId)
                ->first();
            
            if ($user && $user->college_id) {
                $college = College::where('college_id', $user->college_id)->first();
                Log::debug('Found college via user record', ['college_id' => $user->college_id]);
            }
        }
        
        // If found in colleges table, create a dean-like object
        if ($college) {
            Log::debug('Creating dean object from college', ['college_code' => $college->college_code]);
            return (object) [
                'id' => null,
                'user_id' => $userId,
                'dean_name' => $college->dean_name ?? session('complete_name'),
                'dean_email' => $college->dean_email ?? $userEmail,
                'college_id' => $college->college_id,
                'college_code' => $college->college_code,
                'college_name' => $college->college_name,
                'is_active' => true,
                '_from_colleges_table' => true,
            ];
        }
        
        Log::warning('No dean found for user', ['user_id' => $userId]);
        return null;
    }

    /**
     * Get organization IDs affiliated with the dean's college
     * Uses the dean table to determine college affiliation
     * Note: We match by orgs_name because orgs_details_id doesn't match between tables
     */
    protected function getDeanOrganizationIds($dean): array
    {
        if (!$dean) {
            return [];
        }
        
        $collegeId = $dean->college_id;
        $collegeCode = $dean->college_code;
        
        Log::debug('getDeanOrganizationIds called', [
            'college_id' => $collegeId,
            'college_code' => $collegeCode
        ]);
        
        // First, get organization names that are affiliated with this college
        // from organization_details table
        $affiliatedOrgNames = DB::table('organization_details')
            ->where(function ($query) use ($collegeId, $collegeCode) {
                if ($collegeId) {
                    $query->where('college_id', $collegeId);
                }
                if ($collegeCode) {
                    $query->orWhere('orgs_type', $collegeCode);
                }
            })
            ->pluck('orgs_name')
            ->toArray();
        
        Log::debug('Affiliated org names from organization_details', ['names' => $affiliatedOrgNames]);
        
        // Now find matching organizations by name in the organization table
        $orgIds = [];
        if (!empty($affiliatedOrgNames)) {
            $orgIds = DB::table('organizations')
                ->whereIn('orgs_name', $affiliatedOrgNames)
                ->pluck('orgs_id')
                ->toArray();
        }

        // Additionally include organizations that are directly marked with college_id or orgs_type
        $directOrgIds = DB::table('organizations')
            ->where(function ($q) use ($collegeId, $collegeCode) {
                if ($collegeId) {
                    $q->where('college_id', $collegeId);
                }
                if ($collegeCode) {
                    $q->orWhere('orgs_type', $collegeCode);
                }
            })
            ->pluck('orgs_id')
            ->toArray();

        // Merge and ensure uniqueness
        $allIds = array_unique(array_merge($orgIds, $directOrgIds));

        Log::debug('Matched organization IDs (merged from details and organizations)', ['org_ids' => $allIds]);

        return array_values($allIds);
    }
    
    /**
     * Get all organizations affiliated with the dean's college
     */
    public function getOrganizations(Request $request)
    {
        try {
            $dean = $this->getCurrentDean();
            
            if (!$dean) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unable to determine your college. Please contact administrator.',
                    'organizations' => [],
                    'debug' => [
                        'session_user_id' => session('user_id'),
                        'session_email' => session('user_email'),
                        'session_department' => session('department'),
                        'session_college_id' => session('college_id'),
                        'session_user_role' => session('user_role'),
                    ]
                ], 400);
            }
            
            $collegeId = $dean->college_id;
            $collegeCode = $dean->college_code;
            
            Log::info('Dean organizations query', [
                'dean_id' => $dean->id ?? 'N/A',
                'dean_name' => $dean->dean_name ?? 'Unknown',
                'college_id' => $collegeId,
                'college_code' => $collegeCode,
            ]);
            
            // Fetch organizations that are affiliated with this dean's college.
            // We include organizations that either:
            //  - have an organizationDetail with matching college_id or orgs_type, OR
            //  - are directly marked on the organizations table via college_id or orgs_type
            $organizations = Organization::with(['organizationDetail'])
                ->where(function ($q) use ($collegeId, $collegeCode) {
                    $q->whereHas('organizationDetail', function ($q2) use ($collegeId, $collegeCode) {
                        $q2->where('college_id', $collegeId)
                           ->orWhere('orgs_type', $collegeCode);
                    })
                    ->orWhere('college_id', $collegeId)
                    ->orWhere('orgs_type', $collegeCode);
                })
                ->orderBy('orgs_name')
                ->get();
            
            Log::info('Organizations found', ['count' => $organizations->count()]);
            
            // Also get from organization_details directly if organization table doesn't have all
            $orgDetails = OrganizationDetail::where('college_id', $collegeId)
                ->orWhere('orgs_type', $collegeCode)
                ->with('organization')
                ->get();
            
            Log::info('Organization details found', ['count' => $orgDetails->count()]);
            
            // Merge unique organizations
            $allOrgIds = $organizations->pluck('orgs_id')->toArray();
            foreach ($orgDetails as $detail) {
                if ($detail->organization && !in_array($detail->organization->orgs_id, $allOrgIds)) {
                    $organizations->push($detail->organization);
                    $allOrgIds[] = $detail->organization->orgs_id;
                }
            }
            
            // Format response
            $formattedOrgs = $organizations->map(function ($org) use ($collegeCode) {
                $detail = $org->organizationDetail;
                return [
                    'orgs_id' => $org->orgs_id,
                    'orgs_name' => $org->orgs_name,
                    'orgs_displayed_name' => $org->orgs_displayed_name ?? $org->orgs_name,
                    'orgs_acronym' => $detail->orgs_acronym ?? null,
                    'orgs_type' => $detail->orgs_type ?? $org->orgs_type ?? $collegeCode,
                    'orgs_status' => $org->orgs_status,
                    'college_id' => $detail->college_id ?? $org->college_id ?? null,
                    'adviser_name' => $detail->adviser_name ?? null,
                    'president_name' => $detail->president_name ?? $org->president_name ?? null,
                    'members_count' => $detail->members_count ?? 0,
                    'created_at' => $org->orgs_created_at ?? $org->created_at,
                ];
            });
            
            return response()->json([
                'success' => true,
                'dean' => [
                    'id' => $dean->id ?? null,
                    'name' => $dean->dean_name ?? session('complete_name'),
                    'email' => $dean->dean_email ?? null,
                ],
                'college' => [
                    'id' => $dean->college_id,
                    'code' => $dean->college_code,
                    'name' => $dean->college_name ?? Dean::COLLEGE_NAMES[$dean->college_code] ?? $dean->college_code
                ],
                'organizations' => $formattedOrgs,
                'total' => $formattedOrgs->count(),
                'active' => $formattedOrgs->filter(fn($o) => $o['orgs_status'] === true || $o['orgs_status'] === 1)->count(),
                'pending' => $formattedOrgs->filter(fn($o) => $o['orgs_status'] === 'pending')->count(),
            ]);
            
        } catch (\Exception $e) {
            Log::error('Error fetching college organizations: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Failed to load organizations: ' . $e->getMessage(),
                'organizations' => [],
                'error_details' => $e->getMessage(),
            ], 500);
        }
    }
    
    /**
     * Get all events from organizations affiliated with the dean's college
     */
    public function getEvents(Request $request)
    {
        try {
            $dean = $this->getCurrentDean();
            
            if (!$dean) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unable to determine your college.',
                    'events' => []
                ], 400);
            }
            
            // Get organization IDs affiliated with this dean's college
            $orgIds = $this->getDeanOrganizationIds($dean);
            
            // Fetch events from these organizations (new events table schema)
            $events = DB::table('events')
                ->leftJoin('organization_details as o', 'events.orgs_id', '=', 'o.orgs_id')
                ->whereIn('events.orgs_id', $orgIds)
                ->select(
                    'events.id as event_id',
                    'events.orgs_id',
                    'events.overall_status as ev_status',
                    'events.created_at as event_created_at',
                    'events.event_name as ev_name',
                    'events.description as ev_description',
                    'events.start_date as ev_start_date',
                    'events.end_date as ev_end_date',
                    'events.location as ev_loc',
                    'events.is_sdg_aligned as ev_sdg_aligned',
                    'o.orgs_name'
                )
                ->orderBy('events.start_date', 'desc')
                ->get();
            
            return response()->json([
                'success' => true,
                'dean' => [
                    'id' => $dean->id ?? null,
                    'name' => $dean->dean_name ?? session('complete_name'),
                ],
                'college' => [
                    'id' => $dean->college_id,
                    'code' => $dean->college_code,
                    'name' => $dean->college_name ?? Dean::COLLEGE_NAMES[$dean->college_code] ?? $dean->college_code
                ],
                'events' => $events,
                'total' => $events->count(),
                'pending' => $events->where('ev_status', 'pending')->count(),
                'approved' => $events->where('ev_status', 'approved')->count(),
            ]);
            
        } catch (\Exception $e) {
            Log::error('Error fetching college events: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to load events: ' . $e->getMessage(),
                'events' => []
            ], 500);
        }
    }
    
    /**
     * Get pending documents requiring dean's signature
     */
    public function getPendingDocuments(Request $request)
    {
        try {
            $dean = $this->getCurrentDean();
            $userId = session('user_id');
            
            if (!$dean) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unable to determine your college.',
                    'documents' => []
                ], 400);
            }
            
            // Get organization IDs affiliated with this dean's college
            $orgIds = $this->getDeanOrganizationIds($dean);
            
            $pendingItems = [];
            
            // 1. Check org_requests table (uses orgs_id column)
            // Note: Using standard join for better compatibility
            if (Schema::hasTable('org_requests') && Schema::hasColumn('org_requests', 'adviser_status')) {
                $pendingRequests = DB::table('org_requests as r')
                    ->leftJoin('organization as o', 'r.orgs_id', '=', 'o.orgs_id')
                    ->whereIn('r.orgs_id', $orgIds)
                    ->where('r.request_type', 'event')
                    ->where('r.adviser_status', 'approved')
                    ->where(function ($query) {
                        $query->where('r.dean_status', 'pending')
                              ->orWhereNull('r.dean_status');
                    })
                    ->select(
                        'r.id as request_id',
                        'r.orgs_id',
                        'r.request_title',
                        'r.event_name',
                        'r.start_date',
                        'r.end_date',
                        'r.location',
                        'r.description',
                        'r.adviser_status',
                        'r.dean_status',
                        'r.created_at',
                        'o.orgs_name'
                    )
                    ->orderBy('r.created_at', 'desc')
                    ->get();
                
                foreach ($pendingRequests as $request) {
                    $pendingItems[] = [
                        'routing_id' => 'request_' . $request->request_id,
                        'document_type' => 'Event Request',
                        'document_name' => $request->event_name ?? $request->request_title ?? 'Event Request',
                        'organization_name' => $request->orgs_name ?? 'Unknown Organization',
                        'orgs_id' => $request->orgs_id,
                        'request_id' => $request->request_id,
                        'status' => 'pending',
                        'created_at' => $request->created_at,
                        'event_date' => $request->start_date,
                        'event_location' => $request->location,
                        'type' => 'event_request',
                    ];
                }
            }
            
            // 2. Check events with pending dean status - dean hasn't approved yet
            // Events that adviser approved but dean hasn't signed yet
            $eventsWithPendingDeanSignature = DB::table('events')
                ->leftJoin('organization_details as o', 'events.orgs_id', '=', 'o.orgs_id')
                ->leftJoin('event_signatures as es', function($join) {
                    $join->on('events.id', '=', 'es.event_id')
                         ->where('es.signatory_role', 'LIKE', '%dean%');
                })
                ->whereIn('events.orgs_id', $orgIds)
                ->where('events.adviser_status', 'approved') // Adviser has approved
                ->where('events.dean_status', 'pending') // Dean hasn't approved yet
                ->select(
                    'events.id as event_id',
                    'events.orgs_id',
                    'events.overall_status as ev_status',
                    'events.created_at as event_created_at',
                    'events.event_name as ev_name',
                    'events.description as ev_description',
                    'events.start_date as ev_start_date',
                    'events.end_date as ev_end_date',
                    'events.location as ev_loc',
                    'o.orgs_name',
                    'es.signature_status'
                )
                ->distinct()
                ->orderBy('events.created_at', 'desc')
                ->get();
            
            foreach ($eventsWithPendingDeanSignature as $event) {
                $pendingItems[] = [
                    'routing_id' => 'event_' . $event->event_id,
                    'document_type' => 'Event',
                    'document_name' => $event->ev_name ?? 'Event',
                    'organization_name' => $event->orgs_name ?? 'Unknown Organization',
                    'orgs_id' => $event->orgs_id,
                    'event_id' => $event->event_id,
                    'status' => 'pending',
                    'created_at' => $event->event_created_at,
                    'event_date' => $event->ev_start_date,
                    'event_end_date' => $event->ev_end_date,
                    'event_location' => $event->ev_loc,
                    'description' => $event->ev_description,
                    'type' => 'event',
                ];
            }
            
            // 3. Also fetch from signatory_routing table for other document types
            $pendingDocs = SignatoryRouting::where('status', 'pending')
                ->where(function ($query) use ($userId) {
                    $query->where('signatory_user_id', $userId)
                        ->orWhere('signatory_role', 'College Dean')
                        ->orWhere('signatory_role', 'college_dean');
                })
                ->with(['document'])
                ->orderBy('created_at', 'desc')
                ->get();
            
            // Filter to only include documents from affiliated organizations
            foreach ($pendingDocs as $routing) {
                if ($routing->document && isset($routing->document->orgs_id)) {
                    if (in_array($routing->document->orgs_id, $orgIds)) {
                        $pendingItems[] = [
                            'routing_id' => $routing->id,
                            'document_type' => $routing->document_type ?? 'Document',
                            'document_name' => $routing->document->name ?? $routing->document->title ?? 'Document',
                            'organization_name' => $routing->document->organization_name ?? 'Unknown Organization',
                            'orgs_id' => $routing->document->orgs_id,
                            'status' => 'pending',
                            'created_at' => $routing->created_at,
                            'type' => 'routing',
                        ];
                    }
                }
            }
            
            // Sort by created_at descending
            usort($pendingItems, function ($a, $b) {
                return strtotime($b['created_at'] ?? 0) - strtotime($a['created_at'] ?? 0);
            });
            
            return response()->json([
                'success' => true,
                'documents' => $pendingItems,
                'count' => count($pendingItems)
            ]);
            
        } catch (\Exception $e) {
            Log::error('Error fetching pending documents: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to load pending documents: ' . $e->getMessage(),
                'documents' => []
            ], 500);
        }
    }
    
    /**
     * Get dashboard statistics for the college dean
     */
    public function getStatistics(Request $request)
    {
        try {
            $dean = $this->getCurrentDean();
            
            if (!$dean) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unable to determine your college.',
                    'statistics' => null
                ], 400);
            }
            
            $orgIds = $this->getDeanOrganizationIds($dean);
            
            // Organization statistics
            $totalOrgs = count($orgIds);
            
            $activeOrgs = Organization::whereIn('orgs_id', $orgIds)
                ->where('orgs_status', true)
                ->count();
            
            $pendingOrgs = Organization::whereIn('orgs_id', $orgIds)
                ->where('orgs_status', false)
                ->count();
            
            // Event statistics (using events table)
            $totalEvents = DB::table('events')
                ->whereIn('orgs_id', $orgIds)
                ->count();
            
            $pendingEvents = DB::table('events')
                ->whereIn('orgs_id', $orgIds)
                ->whereRaw("LOWER(overall_status) = 'pending'")
                ->count();
            
            $approvedEvents = DB::table('events')
                ->whereIn('orgs_id', $orgIds)
                ->whereRaw("LOWER(overall_status) = 'approved'")
                ->count();
            
            // Pending documents for signature
            $userId = session('user_id');
            $pendingDocs = SignatoryRouting::where('status', 'pending')
                ->where(function ($query) use ($userId) {
                    $query->where('signatory_user_id', $userId)
                        ->orWhere('signatory_role', 'College Dean')
                        ->orWhere('signatory_role', 'college_dean');
                })
                ->count();
            
            return response()->json([
                'success' => true,
                'dean' => [
                    'id' => $dean->id ?? null,
                    'name' => $dean->dean_name ?? session('complete_name'),
                ],
                'college' => [
                    'id' => $dean->college_id,
                    'code' => $dean->college_code,
                    'name' => $dean->college_name ?? Dean::COLLEGE_NAMES[$dean->college_code] ?? $dean->college_code
                ],
                'statistics' => [
                    'organizations' => [
                        'total' => $totalOrgs,
                        'active' => $activeOrgs,
                        'pending' => $pendingOrgs,
                    ],
                    'events' => [
                        'total' => $totalEvents,
                        'pending' => $pendingEvents,
                        'approved' => $approvedEvents,
                    ],
                    'pending_documents' => $pendingDocs
                ]
            ]);
            
        } catch (\Exception $e) {
            Log::error('Error fetching college dean statistics: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to load statistics',
                'statistics' => null
            ], 500);
        }
    }
    
    /**
     * Approve a document as college dean
     */
    public function approveDocument(Request $request, $routingId)
    {
        try {
            $dean = $this->getCurrentDean();
            $userId = session('user_id');
            
            if (!$dean) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unable to verify your college assignment.'
                ], 400);
            }
            
            $routing = SignatoryRouting::find($routingId);
            
            if (!$routing) {
                return response()->json([
                    'success' => false,
                    'message' => 'Document routing not found.'
                ], 404);
            }
            
            // Verify the dean is authorized
            if ($routing->signatory_user_id && $routing->signatory_user_id !== $userId) {
                // Check if this routing is for college dean role
                if (!in_array($routing->signatory_role, ['College Dean', 'college_dean'])) {
                    return response()->json([
                        'success' => false,
                        'message' => 'You are not authorized to approve this document.'
                    ], 403);
                }
            }
            
            // Update the routing
            $routing->status = 'approved';
            $routing->acted_at = now();
            $routing->remarks = $request->input('remarks', 'Approved by College Dean');
            $routing->save();
            
            // Advance to next step if applicable
            $nextStep = SignatoryRouting::where('document_id', $routing->document_id)
                ->where('sequence_order', '>', $routing->sequence_order)
                ->where('status', 'waiting')
                ->orderBy('sequence_order')
                ->first();
            
            if ($nextStep) {
                $nextStep->status = 'pending';
                $nextStep->notified_at = now();
                $nextStep->save();
            }
            
            Log::info('College Dean approved document', [
                'routing_id' => $routingId,
                'document_id' => $routing->document_id,
                'dean_user_id' => $userId,
                'college' => $dean->college_code ?? 'unknown'
            ]);
            
            return response()->json([
                'success' => true,
                'message' => 'Document approved successfully.'
            ]);
            
        } catch (\Exception $e) {
            Log::error('Error approving document as dean: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to approve document.'
            ], 500);
        }
    }
    
    /**
     * Reject a document as college dean
     */
    public function rejectDocument(Request $request, $routingId)
    {
        try {
            $dean = $this->getCurrentDean();
            $userId = session('user_id');
            
            if (!$dean) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unable to verify your college assignment.'
                ], 400);
            }
            
            $request->validate([
                'remarks' => 'required|string|min:10'
            ]);
            
            $routing = SignatoryRouting::find($routingId);
            
            if (!$routing) {
                return response()->json([
                    'success' => false,
                    'message' => 'Document routing not found.'
                ], 404);
            }
            
            // Update the routing
            $routing->status = 'rejected';
            $routing->acted_at = now();
            $routing->remarks = $request->input('remarks');
            $routing->save();
            
            // Cancel all subsequent steps
            SignatoryRouting::where('document_id', $routing->document_id)
                ->where('sequence_order', '>', $routing->sequence_order)
                ->update(['status' => 'cancelled']);
            
            Log::info('College Dean rejected document', [
                'routing_id' => $routingId,
                'document_id' => $routing->document_id,
                'dean_user_id' => $userId,
                'college' => $dean->college_code ?? 'unknown',
                'reason' => $request->input('remarks')
            ]);
            
            return response()->json([
                'success' => true,
                'message' => 'Document rejected.'
            ]);
            
        } catch (\Exception $e) {
            Log::error('Error rejecting document as dean: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to reject document.'
            ], 500);
        }
    }
    
    /**
     * Get event details for the signature modal
     *
     * @param Request $request
     * @param mixed $eventId
     * @return \Illuminate\Http\JsonResponse
     */
    public function getEventDetails(Request $request, $eventId)
    {
        try {
            $dean = $this->getCurrentDean();
            
            if (!$dean) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unable to verify your college assignment.'
                ], 400);
            }
            
            // Parse the event ID
            $isOrgRequest = str_starts_with($eventId, 'request_');
            $isEvent = str_starts_with($eventId, 'event_');
            $actualId = preg_replace('/^(request_|event_)/', '', $eventId);
            
            $event = null;
            $documents = [];
            
            // Check org_requests table first (only if it exists)
            if (($isOrgRequest || !$isEvent) && Schema::hasTable('org_requests')) {
                $orgRequest = DB::table('org_requests')
                    ->leftJoin('organization_details as od', 'org_requests.orgs_details_id', '=', 'od.orgs_details_id')
                    ->leftJoin('organization_applications as oa', 'od.orgs_id', '=', 'oa.id')
                    ->where('org_requests.id', $actualId)
                    ->select(
                        'org_requests.*',
                        'od.orgs_name as od_name',
                        'oa.organization_name as org_name'
                    )
                    ->first();
                
                if ($orgRequest) {
                    $event = [
                        'id' => 'request_' . $orgRequest->id,
                        'ev_name' => $orgRequest->event_name ?? $orgRequest->title ?? 'N/A',
                        'org_name' => $orgRequest->org_name ?? $orgRequest->od_name ?? 'N/A',
                        'ev_date_start' => $orgRequest->event_date ?? $orgRequest->date_from ?? $orgRequest->created_at ?? 'N/A',
                        'status' => $orgRequest->status ?? 'pending'
                    ];
                    
                    // Get documents from org_requests if any
                    if (!empty($orgRequest->document_path)) {
                        $documents[] = [
                            'document_name' => 'Request Document',
                            'document_path' => asset($orgRequest->document_path)
                        ];
                    }
                }
            }
            
            // Check events table (new schema)
            if (!$event) {
                $eventRecord = DB::table('events')
                    ->leftJoin('organization_details as od', 'events.orgs_id', '=', 'od.orgs_id')
                    ->leftJoin('organization_applications as oa', 'od.orgs_id', '=', 'oa.orgsync_organization_id')
                    ->where('events.id', $actualId)
                    ->select(
                        'events.*',
                        'events.event_name as ev_name',
                        'events.description as ev_description',
                        'events.start_date as ev_start_date',
                        'events.end_date as ev_end_date',
                        'events.location as ev_loc',
                        'od.orgs_name as od_name',
                        'oa.organization_name as org_name'
                    )
                    ->first();
                
                if ($eventRecord) {
                    $event = [
                        'id' => $eventRecord->id,
                        'event_id' => $eventRecord->id,
                        'ev_name' => $eventRecord->ev_name ?? $eventRecord->event_name ?? 'N/A',
                        'ev_description' => $eventRecord->ev_description ?? $eventRecord->description ?? '',
                        'ev_start_date' => $eventRecord->ev_start_date ?? $eventRecord->start_date ?? null,
                        'ev_end_date' => $eventRecord->ev_end_date ?? $eventRecord->end_date ?? null,
                        'ev_loc' => $eventRecord->ev_loc ?? $eventRecord->location ?? 'N/A',
                        'ev_participants' => $eventRecord->expected_attendees ?? $eventRecord->actual_attendees ?? 'N/A',
                        'orgs_name' => $eventRecord->od_name ?? $eventRecord->org_name ?? 'N/A',
                        'orgs_displayed_name' => $eventRecord->org_name ?? $eventRecord->od_name ?? 'N/A',
                        'ev_status' => $eventRecord->overall_status ?? $eventRecord->status ?? 'pending',
                        'status' => $eventRecord->overall_status ?? $eventRecord->status ?? 'pending',
                        'is_sdg_aligned' => $eventRecord->is_sdg_aligned ?? false
                    ];
                    
                    // Get documents from event_documents table
                    $eventDocs = DB::table('event_documents')
                        ->where('event_id', $eventRecord->id)
                        ->get();
                    
                    foreach ($eventDocs as $doc) {
                        $documents[] = [
                            'document_name' => $doc->document_name ?? 'Document',
                            'document_path' => !empty($doc->document_path) ? asset($doc->document_path) : '#'
                        ];
                    }
                }
            }
            
            if (!$event) {
                return response()->json([
                    'success' => false,
                    'message' => 'Event not found.'
                ], 404);
            }
            
            return response()->json([
                'success' => true,
                'event' => $event,
                'documents' => $documents
            ]);
            
        } catch (\Exception $e) {
            Log::error('Error getting event details', [
                'event_id' => $eventId,
                'error' => $e->getMessage()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to load event details: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Approve an event request as College Dean
     *
     * @param Request $request
     * @param mixed $eventId - can be "request_123" or "event_123" or just "123"
     * @return \Illuminate\Http\JsonResponse
     */
    public function approveEvent(Request $request, $eventId)
    {
        try {
            $dean = $this->getCurrentDean();
            $userId = session('user_id');
            $userName = session('complete_name') ?? session('user_name') ?? 'College Dean';
            $userEmail = session('user_email') ?? '';
            
            if (!$dean) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unable to verify your college assignment.'
                ], 400);
            }
            
            // Parse the ID to determine source (request_ prefix means org_requests, event_ means event table)
            $isOrgRequest = str_starts_with($eventId, 'request_');
            $isEvent = str_starts_with($eventId, 'event_');
            $actualId = preg_replace('/^(request_|event_)/', '', $eventId);
            
            $orgIds = $this->getDeanOrganizationIds($dean);
            
            // Handle org_requests table (only if it exists)
            if ($isOrgRequest && Schema::hasTable('org_requests')) {
                $orgRequest = DB::table('org_requests')
                    ->where('id', $actualId)
                    ->first();
                
                if ($orgRequest) {
                    if (!in_array($orgRequest->orgs_id, $orgIds)) {
                        return response()->json([
                            'success' => false,
                            'message' => 'You are not authorized to approve this event request.'
                        ], 403);
                    }
                    
                    if ($orgRequest->adviser_status !== 'approved') {
                        return response()->json([
                            'success' => false,
                            'message' => 'This event request has not been approved by the adviser yet.'
                        ], 400);
                    }
                    
                    if ($orgRequest->dean_status === 'approved') {
                        return response()->json([
                            'success' => false,
                            'message' => 'This event request has already been approved by the dean.'
                        ], 400);
                    }
                    
                    DB::table('org_requests')
                        ->where('id', $actualId)
                        ->update([
                            'dean_status' => 'approved',
                            'dean_remarks' => $request->input('remarks', 'Approved by College Dean'),
                            'dean_approved_at' => now(),
                            'updated_at' => now()
                        ]);
                    
                    Log::info('College Dean approved event request', [
                        'request_id' => $actualId,
                        'dean_user_id' => $userId,
                        'college' => $dean->college_code ?? 'unknown'
                    ]);
                    
                    return response()->json([
                        'success' => true,
                        'message' => 'Event request approved successfully.'
                    ]);
                }
            }
            
            // Handle events table (new schema - events with adviser_status approved that need dean signature)
            if ($isEvent || !$isOrgRequest) {
                $event = DB::table('events')
                    ->where('id', $actualId)
                    ->first();
                
                if ($event) {
                    if (!in_array($event->orgs_id, $orgIds)) {
                        return response()->json([
                            'success' => false,
                            'message' => 'You are not authorized to approve this event.'
                        ], 403);
                    }
                    
                    // Event should have adviser_status approved
                    if ($event->adviser_status !== 'approved') {
                        return response()->json([
                            'success' => false,
                            'message' => 'This event has not been approved by the adviser yet. Current adviser status: ' . $event->adviser_status
                        ], 400);
                    }
                    
                    // Check if already approved by dean
                    if ($event->dean_status === 'approved') {
                        return response()->json([
                            'success' => false,
                            'message' => 'This event has already been approved by the dean.'
                        ], 400);
                    }
                    
                    // Handle signature data (base64 from canvas or uploaded image)
                    $signatureData = $request->input('signature');
                    $signatureImagePath = null;
                    
                    if ($signatureData && str_starts_with($signatureData, 'data:image')) {
                        // Save the signature image
                        $signatureImagePath = $this->saveSignatureImage($signatureData, $actualId, 'college_dean');
                    }
                    
                    // Create or update dean signature record
                    $existingSignature = DB::table('event_signatures')
                        ->where('event_id', $actualId)
                        ->where('signatory_role', 'college_dean')
                        ->first();
                    
                    if ($existingSignature) {
                        // Update existing signature
                        $updateData = [
                            'signature_status' => 'signed',
                            'signatory_user_id' => $userId,
                            'signatory_name' => $userName,
                            'signatory_email' => $userEmail,
                            'comments' => $request->input('remarks', 'Approved by College Dean'),
                            'signed_at' => now(),
                            'updated_at' => now()
                        ];
                        
                        if ($signatureData) {
                            $updateData['signature_data'] = $signatureData;
                        }
                        if ($signatureImagePath) {
                            $updateData['signature_image_path'] = $signatureImagePath;
                        }
                        
                        DB::table('event_signatures')
                            ->where('id', $existingSignature->id)
                            ->update($updateData);
                    } else {
                        // Create new signature record
                        DB::table('event_signatures')->insertGetId([
                            'event_id' => $actualId,
                            'event_document_id' => null,
                            'signatory_role' => 'college_dean',
                            'signatory_user_id' => $userId,
                            'signatory_name' => $userName,
                            'signatory_email' => $userEmail,
                            'signature_status' => 'signed',
                            'signature_data' => $signatureData,
                            'signature_image_path' => $signatureImagePath,
                            'signing_order' => 3, // After adviser (1) and SAS (2)
                            'comments' => $request->input('remarks', 'Approved by College Dean'),
                            'signed_at' => now(),
                            'created_at' => now(),
                            'updated_at' => now()
                        ]);
                    }
                    
                    // Update event status in events table (new unified schema)
                    DB::table('events')
                        ->where('id', $actualId)
                        ->update([
                            'dean_status' => 'approved',
                            'dean_approved_at' => now(),
                            'updated_at' => now()
                        ]);
                    
                    Log::info('College Dean approved event', [
                        'event_id' => $actualId,
                        'event_name' => $event->event_name ?? 'Unknown',
                        'dean_user_id' => $userId,
                        'college' => $dean->college_code ?? 'unknown'
                    ]);
                    
                    return response()->json([
                        'success' => true,
                        'message' => 'Event approved successfully.'
                    ]);
                }
            }
            
            return response()->json([
                'success' => false,
                'message' => 'Event or request not found.'
            ], 404);
            
        } catch (\Exception $e) {
            Log::error('Error approving event as dean: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to approve event: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Reject an event request as College Dean
     *
     * @param Request $request
     * @param mixed $eventId - can be "request_123" or "event_123" or just "123"
     * @return \Illuminate\Http\JsonResponse
     */
    public function rejectEvent(Request $request, $eventId)
    {
        try {
            $dean = $this->getCurrentDean();
            $userId = session('user_id');
            $userName = session('complete_name') ?? session('user_name') ?? 'College Dean';
            $userEmail = session('user_email') ?? '';
            
            if (!$dean) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unable to verify your college assignment.'
                ], 400);
            }
            
            $request->validate([
                'remarks' => 'required|string|min:10'
            ]);
            
            // Parse the ID to determine source
            $isOrgRequest = str_starts_with($eventId, 'request_');
            $isEvent = str_starts_with($eventId, 'event_');
            $actualId = preg_replace('/^(request_|event_)/', '', $eventId);
            
            $orgIds = $this->getDeanOrganizationIds($dean);
            
            // Handle org_requests table (only if it exists)
            if ($isOrgRequest && Schema::hasTable('org_requests')) {
                $orgRequest = DB::table('org_requests')
                    ->where('id', $actualId)
                    ->first();
                
                if ($orgRequest) {
                    if (!in_array($orgRequest->orgs_id, $orgIds)) {
                        return response()->json([
                            'success' => false,
                            'message' => 'You are not authorized to reject this event request.'
                        ], 403);
                    }
                    
                    DB::table('org_requests')
                        ->where('id', $actualId)
                        ->update([
                            'dean_status' => 'rejected',
                            'dean_remarks' => $request->input('remarks'),
                            'dean_approved_at' => now(),
                            'overall_status' => 'rejected',
                            'updated_at' => now()
                        ]);
                    
                    Log::info('College Dean rejected event request', [
                        'request_id' => $actualId,
                        'dean_user_id' => $userId,
                        'college' => $dean->college_code ?? 'unknown',
                        'reason' => $request->input('remarks')
                    ]);
                    
                    return response()->json([
                        'success' => true,
                        'message' => 'Event request rejected.'
                    ]);
                }
            }
            
            // Handle events table (new schema)
            if ($isEvent || !$isOrgRequest) {
                $event = DB::table('events')
                    ->where('id', $actualId)
                    ->first();
                
                if ($event) {
                    if (!in_array($event->orgs_id, $orgIds)) {
                        return response()->json([
                            'success' => false,
                            'message' => 'You are not authorized to reject this event.'
                        ], 403);
                    }
                    
                    // Create or update dean signature record with rejected status
                    $existingSignature = DB::table('event_signatures')
                        ->where('event_id', $actualId)
                        ->where('signatory_role', 'college_dean')
                        ->first();
                    
                    if ($existingSignature) {
                        DB::table('event_signatures')
                            ->where('id', $existingSignature->id)
                            ->update([
                                'signature_status' => 'declined',
                                'signatory_user_id' => $userId,
                                'signatory_name' => $userName,
                                'signatory_email' => $userEmail,
                                'comments' => $request->input('remarks'),
                                'signed_at' => now(),
                                'updated_at' => now()
                            ]);
                    } else {
                        DB::table('event_signatures')->insertGetId([
                            'event_id' => $actualId,
                            'event_document_id' => null,
                            'signatory_role' => 'college_dean',
                            'signatory_user_id' => $userId,
                            'signatory_name' => $userName,
                            'signatory_email' => $userEmail,
                            'signature_status' => 'declined',
                            'signing_order' => 2,
                            'comments' => $request->input('remarks'),
                            'signed_at' => now(),
                            'created_at' => now(),
                            'updated_at' => now()
                        ]);
                    }
                    
                    // Update event status to rejected in events table (new schema)
                    DB::table('events')
                        ->where('id', $actualId)
                        ->update([
                            'dean_status' => 'rejected',
                            'dean_remarks' => $request->input('remarks'),
                            'dean_approved_at' => now(),
                            'overall_status' => 'rejected',
                            'updated_at' => now()
                        ]);
                    
                    Log::info('College Dean rejected event', [
                        'event_id' => $actualId,
                        'event_name' => $event->event_name ?? 'Unknown',
                        'dean_user_id' => $userId,
                        'college' => $dean->college_code ?? 'unknown',
                        'reason' => $request->input('remarks')
                    ]);
                    
                    return response()->json([
                        'success' => true,
                        'message' => 'Event rejected.'
                    ]);
                }
            }
            
            return response()->json([
                'success' => false,
                'message' => 'Event or request not found.'
            ], 404);
            
        } catch (\Exception $e) {
            Log::error('Error rejecting event as dean: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to reject event: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Save signature image from base64 data
     *
     * @param string $base64Data
     * @param string $eventId
     * @param string $role
     * @return string|null The path to the saved image
     */
    protected function saveSignatureImage($base64Data, $eventId, $role)
    {
        try {
            // Extract the image data from base64
            $imageData = preg_replace('/^data:image\/\w+;base64,/', '', $base64Data);
            $imageData = base64_decode($imageData);
            
            if (!$imageData) {
                Log::warning('Invalid base64 signature data');
                return null;
            }
            
            // Create directory if it doesn't exist
            $directory = public_path('uploads/signatures/' . date('Y/m'));
            if (!is_dir($directory)) {
                mkdir($directory, 0755, true);
            }
            
            // Generate unique filename
            $filename = sprintf('%s_%s_%s_%s.png', $eventId, $role, time(), uniqid());
            $filePath = $directory . '/' . $filename;
            
            // Save the file
            file_put_contents($filePath, $imageData);
            
            // Return the relative path for storage in database
            $relativePath = 'uploads/signatures/' . date('Y/m') . '/' . $filename;
            
            Log::info('Signature image saved', [
                'event_id' => $eventId,
                'role' => $role,
                'path' => $relativePath
            ]);
            
            return $relativePath;
            
        } catch (\Exception $e) {
            Log::error('Failed to save signature image', [
                'error' => $e->getMessage(),
                'event_id' => $eventId,
                'role' => $role
            ]);
            return null;
        }
    }

    /**
     * Get pending organization applications for Dean endorsement
     */
    public function getDeanPendingApplications(Request $request)
    {
        try {
            $dean = $this->getCurrentDean();
            $college = $request->input('college', null);
            
            if (!$dean && !$college) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unable to determine your college.',
                    'applications' => []
                ], 400);
            }
            
            $collegeCode = $college ?: $dean->college_code ?? null;
            
            Log::info('Dean pending applications request', [
                'college_filter' => $collegeCode,
                'dean' => $dean ? ($dean->dean_name ?? 'Unknown') : 'No dean found'
            ]);
            
            // Query organization_applications table for pending dean approvals
            // These are departmental organizations that SAS has approved
            $query = DB::table('organization_applications')
                ->where('dean_approval_status', 'pending')
                ->where('sas_approval_status', 'approved')
                ->whereNotNull('submitted_at')
                ->where(function($q) {
                    $q->where('organization_type', 'departmental')
                      ->orWhere('organization_type', 'academic')
                      ->orWhereIn('organization_type', ['CAS', 'COE', 'CME', 'COT', 'COED', 'CCICT']);
                });
            
            // Filter by college if specified
            if ($collegeCode && $collegeCode !== 'all' && $collegeCode !== '') {
                $query->where(function($q) use ($collegeCode) {
                    $q->where('organization_college', $collegeCode)
                      ->orWhere('organization_college', 'LIKE', '%' . $collegeCode . '%');
                });
            }
            
            $applications = $query->orderBy('submitted_at', 'asc')->get();
            
            Log::info('Found dean pending applications', ['count' => $applications->count()]);
            
            // Format the response
            $formattedApplications = $applications->map(function($app) {
                $submittedAt = $app->submitted_at ? \Carbon\Carbon::parse($app->submitted_at) : null;
                return [
                    'id' => $app->id,
                    'tracking_number' => 'APP-' . str_pad($app->id, 6, '0', STR_PAD_LEFT),
                    'organization_name' => $app->organization_name,
                    'abbreviation' => $app->abbreviation ?? null,
                    'organization_type' => $app->organization_type ?? null,
                    'organization_college' => $app->organization_college ?? 'N/A',
                    'president_name' => $app->president_name ?? null,
                    'organization_email' => $app->organization_email ?? null,
                    'contact_number' => $app->contact_number ?? null,
                    'submitted_at' => $submittedAt ? $submittedAt->format('M d, Y h:i A') : 'N/A',
                    'days_pending' => $submittedAt ? $submittedAt->diffInDays(now()) : 0,
                    'status' => $app->status ?? 'pending',
                    'dean_approval_status' => $app->dean_approval_status,
                    'sas_approval_status' => $app->sas_approval_status,
                ];
            });
            
            return response()->json([
                'success' => true,
                'applications' => $formattedApplications,
                'total_count' => $formattedApplications->count(),
                'filtered_by_college' => $collegeCode ?? 'all'
            ]);
            
        } catch (\Exception $e) {
            Log::error('Error fetching dean pending applications: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while fetching pending applications.',
                'error' => $e->getMessage(),
                'applications' => []
            ], 500);
        }
    }

    /**
     * Dean approves/endorses an organization application
     */
    public function deanApproveApplication(Request $request, $id)
    {
        try {
            $dean = $this->getCurrentDean();
            $notes = $request->input('notes', '');
            
            Log::info('Dean approving application', [
                'application_id' => $id,
                'dean' => $dean ? ($dean->dean_name ?? 'Unknown') : 'No dean found',
                'notes' => $notes
            ]);
            
            // Update the application
            $updated = DB::table('organization_applications')
                ->where('id', $id)
                ->update([
                    'dean_approval_status' => 'approved',
                    'dean_approved_at' => now(),
                    'dean_approved_by' => $dean ? ($dean->dean_name ?? session('complete_name')) : session('complete_name'),
                    'dean_notes' => $notes,
                    'cd_approval_status' => 'pending', // Forward to Campus Director
                    'updated_at' => now()
                ]);
            
            if ($updated) {
                Log::info('Application endorsed by dean', ['application_id' => $id]);
                return response()->json([
                    'success' => true,
                    'message' => 'Application endorsed successfully. Forwarded to Campus Director.'
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Application not found or already processed.'
                ], 404);
            }
            
        } catch (\Exception $e) {
            Log::error('Error in dean approval: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while processing the approval.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Reject an organization application
     */
    public function rejectApplication(Request $request, $id)
    {
        try {
            $stage = $request->input('stage', 'dean');
            $reason = $request->input('rejection_reason', '');
            $rejectedBy = $request->input('rejected_by', session('complete_name'));
            
            Log::info('Rejecting application', [
                'application_id' => $id,
                'stage' => $stage,
                'rejected_by' => $rejectedBy,
                'reason' => $reason
            ]);
            
            $updateData = [
                'status' => 'rejected',
                'rejection_reason' => $reason,
                'rejected_by' => $rejectedBy,
                'rejected_at' => now(),
                'updated_at' => now()
            ];
            
            // Update the appropriate approval status based on stage
            if ($stage === 'dean') {
                $updateData['dean_approval_status'] = 'rejected';
            } elseif ($stage === 'sas') {
                $updateData['sas_approval_status'] = 'rejected';
            } elseif ($stage === 'cd') {
                $updateData['cd_approval_status'] = 'rejected';
            }
            
            $updated = DB::table('organization_applications')
                ->where('id', $id)
                ->update($updateData);
            
            if ($updated) {
                Log::info('Application rejected', ['application_id' => $id, 'stage' => $stage]);
                return response()->json([
                    'success' => true,
                    'message' => 'Application rejected and archived.'
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Application not found or already processed.'
                ], 404);
            }
            
        } catch (\Exception $e) {
            Log::error('Error rejecting application: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while rejecting the application.',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
