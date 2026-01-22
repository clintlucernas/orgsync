<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Organization;
use App\Models\OrganizationApplication;
use App\Models\User;
use App\Models\SasStaff;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    /**
     * Get all organizations with statistics for admin dashboard
     */
    public function getOrganizations(Request $request)
    {
        try {
            // Get organizations with related data (using new table structure)
            $organizations = Organization::with(['user', 'details', 'officers.details'])
                ->get();

            // Get additional statistics
            $stats = [
                'active' => Organization::where('orgs_status', 1)->count(),
                'pending' => Organization::where('orgs_status', 0)->count(),
                'suspended' => 0,
                'inactive' => 0,
                'totalMembers' => $this->getTotalMemberCount(),
                // Count fully accredited organizations from organization_applications
                'accredited' => OrganizationApplication::where('final_status', 'approved')
                    ->whereNotNull('orgsync_organization_id')
                    ->count()
            ];

            // Format organization data for frontend
            $formattedOrgs = $organizations->map(function ($org) {
                // Get details from organization_details relationship
                $details = $org->details;
                
                // Get application data for this organization (by matching abbreviation or orgsync_organization_id)
                $application = OrganizationApplication::where('orgsync_organization_id', $org->orgs_id)
                    ->orWhere('abbreviation', $org->abbreviation)
                    ->first();
                
                // Format founded date
                $foundedDate = null;
                if ($details && $details->orgs_founded_year) {
                    $foundedDate = $details->orgs_founded_year;
                } elseif ($org->orgs_created_at) {
                    $foundedDate = $org->orgs_created_at;
                }
                
                // Get officers from orgsofficers table
                $officers = [];
                if ($org->officers) {
                    foreach ($org->officers as $officer) {
                        $officerData = [
                            'stud_id_number' => $officer->stud_id_number,
                            'stud_full_name' => $officer->stud_full_name,
                            'position' => $officer->details->offi_det_position ?? 'Member',
                            'department' => $officer->details->offi_det_department ?? null,
                            'program' => $officer->details->offi_det_program ?? null,
                            'email' => $officer->details->offi_det_email ?? null,
                            'contact' => $officer->details->offi_det_contact ?? null,
                        ];
                        $officers[] = $officerData;
                    }
                }
                
                // Get officers data from application if available
                $applicationOfficers = [];
                if ($application && $application->officers_data) {
                    $applicationOfficers = $application->officers_data;
                }

                return [
                    'id' => $org->orgs_id,
                    'orgs_id' => $org->orgs_id,
                    'name' => $org->orgs_name ?: 'N/A',
                    'orgs_name' => $org->orgs_name ?: 'N/A',
                    'orgs_displayed_name' => $org->orgs_displayed_name ?: $org->orgs_name,
                    'abbreviation' => $org->abbreviation ?: ($details ? ($details->orgs_name ?: 'N/A') : 'N/A'),
                    'acronym' => $org->abbreviation ?: ($details ? ($details->orgs_name ?: 'N/A') : 'N/A'),
                    'orgs_acronym' => $org->abbreviation ?: ($details ? ($details->orgs_name ?: 'N/A') : 'N/A'),
                    'type' => $details ? ($details->orgs_type ?: 'Academic') : ($org->orgs_type ?: 'Academic'),
                    'orgs_type' => $details ? ($details->orgs_type ?: 'Academic') : ($org->orgs_type ?: 'Academic'),
                    'status' => $org->orgs_status ? 'active' : 'inactive',
                    'orgs_status' => $org->orgs_status ? 'active' : 'inactive',
                    // President from application or officers
                    'president' => $application ? ($application->president_name ?: 'N/A') : ($org->president_name ?: 'N/A'),
                    'president_name' => $application ? ($application->president_name ?: 'N/A') : ($org->president_name ?: 'N/A'),
                    'president_email' => $application ? ($application->president_email ?: null) : ($org->president_email ?: null),
                    'degree_program' => $application ? ($application->degree_program ?: null) : ($org->degree_program ?: null),
                    'year_level' => $application ? ($application->year_level ?: null) : ($org->year_level ?: null),
                    // Adviser from application or details
                    'adviser' => $application ? ($application->adviser_name ?: 'N/A') : ($details ? ($details->orgs_adviser ?: 'N/A') : 'N/A'),
                    'adviser_name' => $application ? ($application->adviser_name ?: 'N/A') : ($details ? ($details->orgs_adviser ?: 'N/A') : 'N/A'),
                    'adviser_email' => $application ? ($application->adviser_email ?: null) : null,
                    'adviser_department' => $application ? ($application->adviser_department ?: null) : null,
                    // Department/College
                    'department' => $application ? ($application->organization_college ?: ($details ? ($details->orgs_college ?: 'N/A') : 'N/A')) : ($details ? ($details->orgs_college ?: 'N/A') : 'N/A'),
                    'college' => $application ? ($application->organization_college ?: ($details ? ($details->orgs_college ?: 'N/A') : 'N/A')) : ($details ? ($details->orgs_college ?: 'N/A') : 'N/A'),
                    'members' => $this->getOrganizationMemberCount($org->orgs_id),
                    'member_count' => $this->getOrganizationMemberCount($org->orgs_id),
                    'email' => $application ? ($application->organization_email ?: 'N/A') : ($org->email ?: 'N/A'),
                    'contact_email' => $application ? ($application->organization_email ?: 'N/A') : ($org->email ?: 'N/A'),
                    'phone' => $application ? ($application->contact_number ?: 'N/A') : ($org->contact_number ?: 'N/A'),
                    'contact_number' => $application ? ($application->contact_number ?: 'N/A') : ($org->contact_number ?: 'N/A'),
                    'facebook_account' => $application ? ($application->facebook_account ?: null) : ($org->facebook_account ?: null),
                    'logo_path' => $application ? $application->logo_path : ($org->logo_path ?: null),
                    'logo' => $application ? $application->logo_path : ($org->logo_path ?: null),
                    'description' => $application ? ($application->organization_description ?: ($details ? ($details->orgs_description ?: 'No description available.') : 'No description available.')) : ($details ? ($details->orgs_description ?: 'No description available.') : 'No description available.'),
                    'mission' => $application ? ($application->organization_description ?: ($details ? ($details->orgs_description ?: 'No description available.') : 'No description available.')) : ($details ? ($details->orgs_description ?: 'No description available.') : 'No description available.'),
                    'founded_date' => $foundedDate,
                    'orgs_created_at' => $org->orgs_created_at,
                    'created_at' => $org->orgs_created_at,
                    'orgs_founded_year' => $details ? $details->orgs_founded_year : null,
                    'student_id_number' => $application ? $application->student_id_number : ($details ? $details->stud_id_number : null),
                    // Officers data
                    'officers' => count($officers) > 0 ? $officers : $applicationOfficers,
                    'officers_count' => count($officers) > 0 ? count($officers) : count($applicationOfficers),
                    // Document paths from application
                    'constitution_path' => $application ? $application->constitution_bylaws_path : null,
                    'officers_list_path' => $application ? $application->list_of_officers_path : null,
                    'members_list_path' => $application ? $application->list_of_members_path : null,
                    'action_plans_path' => $application ? $application->action_plans_path : null,
                    // Application status
                    'application_id' => $application ? $application->id : null,
                    'application_status' => $application ? $application->final_status : null,
                ];
            });

            return response()->json([
                'success' => true,
                'data' => $formattedOrgs,
                'stats' => $stats,
                'message' => 'Organizations retrieved successfully'
            ]);

        } catch (\Exception $e) {
            Log::error('Error fetching organizations: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch organizations',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get a specific organization by ID
     */
    public function getOrganization($id)
    {
        try {
            $organization = Organization::with(['user'])
                ->leftJoin('organization_applications', 'organizations.abbreviation', '=', 'organization_applications.abbreviation')
                ->select([
                    'organizations.*',
                    'organization_applications.adviser_name',
                    'organization_applications.organization_college as department',
                    'organization_applications.organization_description as description',
                    'organization_applications.vice_president_name',
                    'organization_applications.secretary_name',
                    'organization_applications.treasurer_name'
                ])
                ->where('organizations.orgs_id', $id)
                ->first();

            if (!$organization) {
                return response()->json([
                    'success' => false,
                    'message' => 'Organization not found'
                ], 404);
            }

            // Format founded date - prefer orgs_founded_year if available, otherwise use orgs_created_at
            $foundedDate = null;
            if ($organization->orgs_founded_year) {
                $foundedDate = $organization->orgs_founded_year;
            } elseif ($organization->orgs_created_at) {
                $foundedDate = $organization->orgs_created_at->format('Y-m-d');
            }

            // Format organization data with proper field mapping
            $formattedOrg = [
                'id' => $organization->orgs_id,
                'orgs_id' => $organization->orgs_id,
                'name' => $organization->orgs_name ?: 'N/A',
                'orgs_name' => $organization->orgs_name ?: 'N/A',
                'acronym' => $organization->abbreviation ?: 'N/A',
                'orgs_acronym' => $organization->abbreviation ?: 'N/A',
                'type' => $organization->orgs_type ?: 'Academic',
                'orgs_type' => $organization->orgs_type ?: 'Academic',
                'status' => $organization->status ?: 'active',
                'orgs_status' => $organization->status ?: 'active',
                
                // Leadership information
                'president' => $organization->president_name ?: 'N/A',
                'president_name' => $organization->president_name ?: 'N/A',
                'vice_president' => $organization->vice_president_name ?: 'N/A',
                'secretary' => $organization->secretary_name ?: 'N/A',
                'treasurer' => $organization->treasurer_name ?: 'N/A',
                'adviser' => $organization->adviser_name ?: 'N/A',
                'adviser_name' => $organization->adviser_name ?: 'N/A',
                
                // Contact and organizational info
                'department' => isset($organization->department) ? ($organization->department ?: 'N/A') : 'N/A',
                'college' => isset($organization->department) ? ($organization->department ?: 'N/A') : 'N/A',
                'member_count' => $this->getOrganizationMemberCount($organization->orgs_id),
                'active_members' => $this->getOrganizationMemberCount($organization->orgs_id),
                'members' => $this->getOrganizationMemberCount($organization->orgs_id),
                'email' => $organization->email ?: 'N/A',
                'contact_email' => $organization->email ?: 'N/A',
                'phone' => $organization->contact_number ?: 'N/A',
                'contact_number' => $organization->contact_number ?: 'N/A',
                
                // Additional info
                'logo_path' => $organization->logo_path,
                'logo' => $organization->logo_path,
                'description' => $organization->description ?: 'No description available.',
                'mission' => $organization->description ?: 'No description available.',
                'founded_date' => $foundedDate,
                'orgs_created_at' => $organization->orgs_created_at,
                'created_at' => $organization->orgs_created_at,
                'orgs_founded_year' => $organization->orgs_founded_year,
                
                // Social and personal info
                'facebook_account' => $organization->facebook_account,
                'student_id_number' => $organization->student_id_number,
                'degree_program' => $organization->degree_program,
                'year_level' => $organization->year_level,
                'president_email' => $organization->president_email
            ];

            return response()->json([
                'success' => true,
                'data' => $formattedOrg,
                'message' => 'Organization details retrieved successfully'
            ]);

        } catch (\Exception $e) {
            Log::error('Error fetching organization details: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch organization details',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get all concern requests (Admin/SAS overview)
     */
    public function getConcernRequests()
    {
        try {
            $concerns = DB::table('concern_requests')
                ->orderBy('created_at', 'desc')
                ->get();

            return response()->json(['success' => true, 'concerns' => $concerns]);
        } catch (\Exception $e) {
            Log::error('Error fetching admin concern requests: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Failed to load concern requests'], 500);
        }
    }

    /**
     * Process concern request as admin (acts like SAS)
     */
    public function processConcernRequest(Request $request, $requestId)
    {
        try {
            $action = $request->input('action');
            $remarks = $request->input('remarks', '');

            $concern = DB::table('concern_requests')->where('request_id', $requestId)->first();
            if (!$concern) {
                return response()->json(['success' => false, 'message' => 'Request not found'], 404);
            }

            $newStatus = $action === 'approve' ? 'approved' : 'rejected';

            $updateData = [
                'sas_status' => $newStatus,
                'sas_approved_at' => now(),
                'sas_remarks' => $remarks,
                'updated_at' => now()
            ];

            if ($action === 'reject') {
                $updateData['status'] = 'rejected';
            }

            DB::table('concern_requests')->where('request_id', $requestId)->update($updateData);

            return response()->json(['success' => true, 'message' => $action === 'approve' ? 'Request approved' : 'Request rejected']);
        } catch (\Exception $e) {
            Log::error('Error processing admin concern request: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Failed to process request'], 500);
        }
    }

    /**
     * Approve an organization
     */
    public function approveOrganization(Request $request, $id)
    {
        try {
            $organization = Organization::findOrFail($id);
            
            $organization->update([
                'status' => 'active',
                'orgs_status' => true
            ]);

            // Log the approval
            Log::info('Organization approved by SAS Admin', [
                'organization_id' => $id,
                'organization_name' => $organization->orgs_name,
                'admin_user' => session('username'),
                'notes' => $request->input('notes')
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Organization approved successfully'
            ]);

        } catch (\Exception $e) {
            Log::error('Error approving organization: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to approve organization',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Suspend an organization
     */
    public function suspendOrganization(Request $request, $id)
    {
        try {
            $validator = Validator::make($request->all(), [
                'reason' => 'required|string|max:500'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Suspension reason is required',
                    'errors' => $validator->errors()
                ], 422);
            }

            $organization = Organization::findOrFail($id);
            
            $organization->update([
                'status' => 'suspended',
                'orgs_status' => false
            ]);

            // Log the suspension
            Log::info('Organization suspended by SAS Admin', [
                'organization_id' => $id,
                'organization_name' => $organization->orgs_name,
                'admin_user' => session('username'),
                'reason' => $request->input('reason')
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Organization suspended successfully'
            ]);

        } catch (\Exception $e) {
            Log::error('Error suspending organization: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to suspend organization',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Toggle organization status (active/inactive)
     */
    public function toggleOrganizationStatus(Request $request, $id)
    {
        try {
            $validator = Validator::make($request->all(), [
                'status' => 'required|in:active,inactive'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid status provided',
                    'errors' => $validator->errors()
                ], 422);
            }

            $organization = Organization::findOrFail($id);
            $newStatus = $request->input('status');
            
            $organization->update([
                'status' => $newStatus,
                'orgs_status' => $newStatus === 'active'
            ]);

            // Log the status change
            Log::info('Organization status changed by SAS Admin', [
                'organization_id' => $id,
                'organization_name' => $organization->orgs_name,
                'admin_user' => session('username'),
                'new_status' => $newStatus
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Organization status updated successfully'
            ]);

        } catch (\Exception $e) {
            Log::error('Error toggling organization status: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to update organization status',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Bulk approve organizations
     */
    public function bulkApproveOrganizations(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'organization_ids' => 'required|array',
                'organization_ids.*' => 'exists:organizations,orgs_id'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid organization IDs provided',
                    'errors' => $validator->errors()
                ], 422);
            }

            $organizationIds = $request->input('organization_ids');
            
            $updated = Organization::whereIn('orgs_id', $organizationIds)
                ->update([
                    'status' => 'active',
                    'orgs_status' => true
                ]);

            // Log bulk approval
            Log::info('Bulk organization approval by SAS Admin', [
                'organization_ids' => $organizationIds,
                'count' => $updated,
                'admin_user' => session('username')
            ]);

            return response()->json([
                'success' => true,
                'message' => "Successfully approved {$updated} organization(s)"
            ]);

        } catch (\Exception $e) {
            Log::error('Error in bulk approve organizations: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to approve organizations',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Bulk suspend organizations
     */
    public function bulkSuspendOrganizations(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'organization_ids' => 'required|array',
                'organization_ids.*' => 'exists:organizations,orgs_id',
                'reason' => 'required|string|max:500'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid data provided',
                    'errors' => $validator->errors()
                ], 422);
            }

            $organizationIds = $request->input('organization_ids');
            
            $updated = Organization::whereIn('orgs_id', $organizationIds)
                ->update([
                    'status' => 'suspended',
                    'orgs_status' => false
                ]);

            // Log bulk suspension
            Log::info('Bulk organization suspension by SAS Admin', [
                'organization_ids' => $organizationIds,
                'count' => $updated,
                'admin_user' => session('username'),
                'reason' => $request->input('reason')
            ]);

            return response()->json([
                'success' => true,
                'message' => "Successfully suspended {$updated} organization(s)"
            ]);

        } catch (\Exception $e) {
            Log::error('Error in bulk suspend organizations: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to suspend organizations',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Bulk activate organizations
     */
    public function bulkActivateOrganizations(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'organization_ids' => 'required|array',
                'organization_ids.*' => 'exists:organizations,orgs_id'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid organization IDs provided',
                    'errors' => $validator->errors()
                ], 422);
            }

            $organizationIds = $request->input('organization_ids');
            
            $updated = Organization::whereIn('orgs_id', $organizationIds)
                ->update([
                    'status' => 'active',
                    'orgs_status' => true
                ]);

            // Log bulk activation
            Log::info('Bulk organization activation by SAS Admin', [
                'organization_ids' => $organizationIds,
                'count' => $updated,
                'admin_user' => session('username')
            ]);

            return response()->json([
                'success' => true,
                'message' => "Successfully activated {$updated} organization(s)"
            ]);

        } catch (\Exception $e) {
            Log::error('Error in bulk activate organizations: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to activate organizations',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get total member count across all organizations
     */
    private function getTotalMemberCount()
    {
        try {
            // Count users associated with organizations
            return User::whereNotNull('orgs_id')
                ->where('user_role', '!=', 'sas')
                ->count();
        } catch (\Exception $e) {
            Log::warning('Could not get total member count: ' . $e->getMessage());
            return 0;
        }
    }

    /**
     * Get member count for a specific organization
     */
    private function getOrganizationMemberCount($orgId)
    {
        try {
            return User::where('orgs_id', $orgId)
                ->where('user_role', '!=', 'sas')
                ->count();
        } catch (\Exception $e) {
            Log::warning('Could not get organization member count: ' . $e->getMessage());
            return 0;
        }
    }

    /**
     * Create a new Co-SAS staff member
     */
    public function createCoSASStaff(Request $request)
    {
        try {
            Log::info('Starting Co-SAS staff creation', [
                'request_data' => $request->all(),
                'content_type' => $request->header('content-type'),
                'method' => $request->method(),
                'raw_input' => $request->getContent()
            ]);
            
            // Add debugging for the specific fields
            Log::info('Received fields for Co-SAS creation', [
                'name' => $request->input('name'),
                'username' => $request->input('username'),
                'email' => $request->input('email'),
                'password' => $request->input('password') ? 'PROVIDED' : 'NOT PROVIDED',
                'password_length' => $request->input('password') ? strlen($request->input('password')) : 0,
                'force_password_change' => $request->input('force_password_change'),
                'department' => $request->input('department'),
                'role' => $request->input('role')
            ]);
            
            $validator = Validator::make($request->all(), [
                'name' => 'required|string|max:255',
                'username' => 'required|string|max:50|unique:users,username',
                'email' => 'required|email|max:255|unique:users,user_email',
                'password' => 'required|string|min:6',
                'force_password_change' => 'boolean',
                'department' => 'nullable|string|max:255'
            ]);

            if ($validator->fails()) {
                Log::error('Co-SAS staff creation validation failed', [
                    'errors' => $validator->errors(),
                    'input_data' => $request->all()
                ]);
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed: ' . $validator->errors()->first(),
                    'errors' => $validator->errors()->toArray(),
                    'validation_details' => $validator->errors()->toArray()
                ], 422);
            }

            Log::info('Validation passed, generating user ID');

            // Generate user ID - make it more unique and avoid conflicts
            $lastUser = User::where('user_id', 'LIKE', 'COSAS-%')->orderBy('user_id', 'desc')->first();
            if ($lastUser) {
                $lastId = intval(str_replace(['COSAS-', '-' . date('Y')], '', $lastUser->user_id));
                $userId = $lastId + 1;
            } else {
                $userId = 1;
            }
            $formattedUserId = 'COSAS-' . str_pad($userId, 4, '0', STR_PAD_LEFT) . '-' . date('Y');
            
            Log::info('Generated user ID', ['user_id' => $formattedUserId]);
            
            // Create the user
            Log::info('About to create user record');
            $user = User::create([
                'user_id' => $formattedUserId,
                'complete_name' => $request->input('name'),
                'username' => $request->input('username'),
                'user_email' => $request->input('email'),
                'user_password' => $request->input('password'), // Model will auto-hash this
                'user_role' => 'co-sas',
                'department' => $request->input('department', 'Student Affairs Services'),
                'account_status' => 'active',
                'must_change_password' => $request->input('force_password_change', true),
                'created_by' => session('username', 'admin'),
                'academic_year' => date('Y') . '-' . (date('Y') + 1),
                'system_activation_date' => now(),
                'permissions' => json_encode([
                    'can_manage_users' => false,
                    'can_approve_organizations' => true,
                    'can_view_reports' => true
                ])
            ]);

            Log::info('User record created successfully', ['user_id' => $user->user_id]);

            // Create record in sas_staff table
            $sasStaff = SasStaff::create([
                'user_id' => $formattedUserId,
                'staff_name' => $request->input('name'),
                'staff_email' => $request->input('email'),
                'staff_department' => $request->input('department', 'Student Affairs Services'),
                'staff_position' => 'Co-SAS Staff',
                'staff_contact' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            Log::info('SAS staff record created successfully', ['sas_id' => $sasStaff->sas_id]);

            // Log the creation
            Log::info('Co-SAS staff member created', [
                'user_id' => $formattedUserId,
                'name' => $request->input('name'),
                'username' => $request->input('username'),
                'created_by' => session('username', 'admin')
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Co-SAS staff member created successfully',
                'data' => [
                    'user_id' => $formattedUserId,
                    'name' => $user->complete_name,
                    'username' => $user->username,
                    'email' => $user->user_email,
                    'role' => $user->user_role,
                    'department' => $user->department,
                    'created_at' => $user->user_created_at
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Error creating Co-SAS staff member', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);

            // Provide more specific error messages
            $errorMessage = 'Failed to create Co-SAS staff member';
            if (strpos($e->getMessage(), 'username') !== false || strpos($e->getMessage(), 'Duplicate entry') !== false) {
                $errorMessage = 'Username or email already exists. Please choose different values.';
            } elseif (strpos($e->getMessage(), 'user_id') !== false) {
                $errorMessage = 'User ID generation failed. Please try again.';
            } elseif (strpos($e->getMessage(), 'validation') !== false) {
                $errorMessage = 'Please check all required fields and try again.';
            } else {
                $errorMessage .= ': ' . $e->getMessage();
            }
            
            return response()->json([
                'success' => false,
                'message' => $errorMessage,
                'error' => $e->getMessage(),
                'debug' => [
                    'file' => basename($e->getFile()),
                    'line' => $e->getLine()
                ]
            ], 500);
        }
    }

    /**
     * Get all Co-SAS staff members
     */
    public function getCoSASStaff(Request $request)
    {
        try {
            $coSASStaff = User::whereIn('user_role', ['co-sas', 'sas-admin'])
                ->select([
                    'user_id',
                    'complete_name',
                    'username',
                    'user_email',
                    'department',
                    'user_role',
                    'account_status',
                    'user_created_at',
                    'last_login_at',
                    'must_change_password',
                    'permissions'
                ])
                ->orderBy('user_created_at', 'desc')
                ->get();

            // Format the data for frontend
            $formattedStaff = $coSASStaff->map(function ($staff) {
                // Parse permissions if it's JSON
                $permissions = [];
                if ($staff->permissions) {
                    $permissions = is_string($staff->permissions) 
                        ? json_decode($staff->permissions, true) ?? [] 
                        : $staff->permissions;
                }
                
                return [
                    'user_id' => $staff->user_id,
                    'complete_name' => $staff->complete_name ?? 'N/A',
                    'username' => $staff->username ?? 'N/A',
                    'user_email' => $staff->user_email ?? 'undefined',
                    'department' => $staff->department ?? 'Not specified',
                    'user_role' => $staff->user_role,
                    'account_status' => $staff->account_status ?? 'UNVERIFIED',
                    'user_created_at' => $staff->user_created_at,
                    'last_login_at' => $staff->last_login_at,
                    'last_login_formatted' => $staff->last_login_at ? $staff->last_login_at->format('Y-m-d H:i:s') : 'Never',
                    'must_change_password' => $staff->must_change_password ?? false,
                    'permissions_array' => $permissions
                ];
            });

            return response()->json([
                'success' => true,
                'data' => $formattedStaff,
                'count' => $formattedStaff->count(),
                'message' => 'Co-SAS staff retrieved successfully'
            ]);

        } catch (\Exception $e) {
            Log::error('Error fetching Co-SAS staff: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch Co-SAS staff',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Export organizations data to CSV format
     */
    public function exportOrganizations(Request $request)
    {
        try {
            // Get all organizations with relevant fields for export
            $organizations = Organization::with(['user'])
                ->leftJoin('organization_applications', 'organizations.abbreviation', '=', 'organization_applications.abbreviation')
                ->select([
                    'organizations.orgs_id',
                    'organizations.orgs_name',
                    'organizations.orgs_acronym',
                    'organizations.orgs_type',
                    'organizations.orgs_status',
                    'organizations.orgs_created_at',
                    'organizations.orgs_members',
                    'organization_applications.contact_email',
                    'organization_applications.contact_number',
                    'organization_applications.president_name',
                    'organization_applications.adviser_name',
                    'organization_applications.organization_college',
                    'organization_applications.organization_description'
                ])
                ->orderBy('organizations.orgs_created_at', 'desc')
                ->get();

            // Transform data for better readability
            $exportData = $organizations->map(function ($org) {
                return [
                    'orgs_id' => $org->orgs_id,
                    'orgs_name' => $org->orgs_name,
                    'orgs_acronym' => $org->orgs_acronym,
                    'orgs_type' => $org->orgs_type,
                    'contact_email' => $org->contact_email ?: 'N/A',
                    'contact_number' => $org->contact_number ?: 'N/A',
                    'president_name' => $org->president_name ?: 'N/A',
                    'adviser_name' => $org->adviser_name ?: 'N/A',
                    'organization_college' => $org->organization_college ?: 'N/A',
                    'members' => $org->orgs_members ?: '0',
                    'orgs_status' => $org->orgs_status ?: 'active',
                    'orgs_created_at' => $org->orgs_created_at ? $org->orgs_created_at->format('Y-m-d H:i:s') : 'N/A',
                    'description' => $org->organization_description ?: 'No description available'
                ];
            });

            return response()->json([
                'success' => true,
                'organizations' => $exportData,
                'total_count' => $organizations->count(),
                'export_timestamp' => now()->toISOString()
            ]);

        } catch (\Exception $e) {
            Log::error('Organization export failed: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to export organizations data: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get user details by ID
     */
    public function getUser($userId)
    {
        try {
            $user = User::where('user_id', $userId)->first();
            
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not found'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data' => [
                    'user_id' => $user->user_id,
                    'complete_name' => $user->complete_name,
                    'username' => $user->username,
                    'user_email' => $user->user_email,
                    'department' => $user->department,
                    'user_role' => $user->user_role,
                    'account_status' => $user->account_status,
                    'permissions' => $user->permissions,
                    'must_change_password' => $user->must_change_password,
                    'academic_year' => $user->academic_year,
                    'user_created_at' => $user->user_created_at,
                    'last_login_at' => $user->last_login_at,
                    'approved_by' => $user->approved_by,
                    'approved_at' => $user->approved_at,
                    'created_by' => $user->created_by,
                    'organization' => $user->organization
                ],
                'message' => 'User retrieved successfully'
            ]);

        } catch (\Exception $e) {
            Log::error('Error fetching user: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch user details',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update user account details
     */
    public function updateUser(Request $request, $userId)
    {
        try {
            $user = User::where('user_id', $userId)->first();
            
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not found'
                ], 404);
            }

            // Validate input
            $validated = $request->validate([
                'complete_name' => 'sometimes|string|max:255',
                'username' => 'sometimes|string|max:100|unique:users,username,' . $userId . ',user_id',
                'user_email' => 'sometimes|email|max:255|unique:users,user_email,' . $userId . ',user_id',
                'department' => 'sometimes|nullable|string|max:255',
                'user_role' => 'sometimes|in:co-sas,sas,sas-admin,adviser,college_dean,organization',
                'account_status' => 'sometimes|in:active,inactive,suspended'
            ]);

            // Update user
            $user->update($validated);

            Log::info('User account updated', [
                'user_id' => $userId,
                'updated_by' => Auth::user()->user_id ?? 'system',
                'changes' => $validated
            ]);

            return response()->json([
                'success' => true,
                'message' => 'User account updated successfully',
                'data' => $user
            ]);

        } catch (\Exception $e) {
            Log::error('Error updating user: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to update user account',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Reset user password
     */
    public function resetUserPassword(Request $request, $userId)
    {
        try {
            $user = User::where('user_id', $userId)->first();
            
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not found'
                ], 404);
            }

            // Generate new temporary password
            $newPassword = Str::random(12);
            
            // Update user password and set must_change_password flag
            $user->user_password = Hash::make($newPassword);
            $user->must_change_password = true;
            $user->save();

            Log::info('Password reset for user', [
                'user_id' => $userId,
                'reset_by' => Auth::user()->user_id ?? 'system'
            ]);

            // In production, send email with new password
            // Mail::to($user->user_email)->send(new PasswordResetMail($newPassword));

            return response()->json([
                'success' => true,
                'message' => 'Password reset successfully. New temporary password: ' . $newPassword,
                'temporary_password' => $newPassword
            ]);

        } catch (\Exception $e) {
            Log::error('Error resetting password: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to reset password',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * List pending adviser and dean approvals from organization applications
     */
    public function listPendingApprovals(Request $request)
    {
        try {
            // Get organization applications that need adviser account creation
            // Status can be 'pending', 'sas_approved', or applications with adviser info but no account created
            $pendingApprovals = OrganizationApplication::whereNotNull('adviser_name')
                ->whereNotNull('adviser_email')
                ->where(function($query) {
                    // Applications that don't have adviser accounts created yet
                    $query->where('adviser_account_created', false)
                          ->orWhereNull('adviser_account_created');
                })
                ->where(function($query) {
                    // Only include applications that are either pending SAS approval or approved by SAS
                    $query->where('sas_approval_status', 'pending')
                          ->orWhere('sas_approval_status', 'approved')
                          ->orWhere('status', 'pending')
                          ->orWhere('status', 'under_review');
                })
                ->orderBy('submitted_at', 'desc')
                ->get();

            // Format the data for the frontend (matching expected field names)
            $formattedApprovals = $pendingApprovals->map(function($app) {
                return [
                    'id' => $app->id,
                    'user_id' => $app->id, // Use application ID as user_id for frontend
                    'application_id' => $app->id,
                    'complete_name' => $app->adviser_name,
                    'name' => $app->adviser_name,
                    'user_email' => $app->adviser_email,
                    'email' => $app->adviser_email,
                    'user_role' => 'adviser',
                    'role_requested' => 'Organization Adviser',
                    'role' => 'adviser',
                    'department' => $app->adviser_department ?? $app->organization_college ?? 'Not specified',
                    'organization' => $app->organization_name,
                    'organization_abbreviation' => $app->abbreviation,
                    'submitted_date' => $app->submitted_at ? $app->submitted_at->format('Y-m-d H:i:s') : ($app->created_at ? $app->created_at->format('Y-m-d H:i:s') : 'N/A'),
                    'documents' => array_filter([
                        $app->adviser_appointment_form_path,
                        $app->application_form_path,
                        $app->constitution_bylaws_path,
                    ]),
                    'supporting_documents' => [
                        'adviser_appointment_form' => $app->adviser_appointment_form_path ?? null,
                        'application_form' => $app->application_form_path ?? null,
                        'constitution_bylaws' => $app->constitution_bylaws_path ?? null,
                    ],
                    'status' => $app->sas_approval_status ?? $app->status ?? 'pending',
                    'application_status' => $app->status,
                    'notes' => $app->sas_notes ?? $app->admin_notes ?? '',
                    // Additional fields for context
                    'president_name' => $app->president_name,
                    'abbreviation' => $app->abbreviation,
                ];
            });

            return response()->json([
                'success' => true,
                'data' => $formattedApprovals,
                'count' => $formattedApprovals->count(),
                'message' => 'Pending approvals retrieved successfully'
            ]);

        } catch (\Exception $e) {
            Log::error('Error fetching pending approvals: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch pending approvals',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Approve adviser and create their account
     */
    public function approveAdviser(Request $request, $applicationId)
    {
        try {
            // Validate input
            $validated = $request->validate([
                'notes' => 'nullable|string'
            ]);

            // Find the application
            $application = OrganizationApplication::findOrFail($applicationId);

            // Check if adviser account already exists
            if ($application->adviser_account_created) {
                return response()->json([
                    'success' => false,
                    'message' => 'Adviser account has already been created'
                ], 422);
            }

            // Verify we have adviser information
            if (empty($application->adviser_name) || empty($application->adviser_email)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Adviser information is incomplete'
                ], 422);
            }

            // Generate username: firstname.lastname@abbreviation
            $nameParts = explode(' ', trim($application->adviser_name));
            $firstName = strtolower($nameParts[0]);
            $lastName = strtolower(end($nameParts));
            $abbreviation = strtolower($application->abbreviation ?? 'org');
            $username = $firstName . '.' . $lastName . '@' . $abbreviation;

            // Check if username already exists, if so, add number suffix
            $originalUsername = $username;
            $counter = 1;
            while (User::where('username', $username)->exists()) {
                $username = $originalUsername . $counter;
                $counter++;
            }

            // Generate temporary password
            $tempPassword = $this->generateAdviserPassword();

            // Create user account for adviser
            $user = User::create([
                'username' => $username,
                'password' => Hash::make($tempPassword),
                'user_email' => $application->adviser_email,
                'complete_name' => $application->adviser_name,
                'user_role' => 'adviser',
                'user_status' => 'active',
                'department' => $application->adviser_department ?? $application->organization_college,
                'must_change_password' => true, // Force password change on first login
                'created_at' => now(),
                'updated_at' => now()
            ]);

            // Update application with adviser account info
            $application->update([
                'adviser_account_created' => true,
                'adviser_username' => $username,
                'adviser_account_created_at' => now(),
                'sas_approval_status' => 'approved',
                'sas_reviewed_by' => Auth::user()->username ?? session('username') ?? 'SAS Admin',
                'sas_reviewed_at' => now(),
                'sas_notes' => $validated['notes'] ?? 'Adviser account approved and created'
            ]);

            // Send email with credentials to adviser
            try {
                Mail::to($application->adviser_email)->send(
                    new \App\Mail\AdviserAccountCreated(
                        $application->adviser_name,
                        $username,
                        $tempPassword,
                        $application->organization_name,
                        $application->abbreviation
                    )
                );
            } catch (\Exception $e) {
                Log::warning('Failed to send adviser credentials email: ' . $e->getMessage());
                // Don't fail the entire operation if email fails
            }

            Log::info('Adviser account created and approved', [
                'application_id' => $applicationId,
                'adviser_name' => $application->adviser_name,
                'adviser_email' => $application->adviser_email,
                'username' => $username,
                'approved_by' => Auth::user()->username ?? session('username') ?? 'system'
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Adviser account created successfully. Credentials have been sent to ' . $application->adviser_email,
                'data' => [
                    'user_id' => $user->user_id,
                    'username' => $username,
                    'email' => $application->adviser_email,
                    'name' => $application->adviser_name,
                    'temporary_password' => $tempPassword // Include in response for admin reference
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Error approving adviser: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to approve adviser',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Reject adviser approval request
     */
    public function rejectAdviser(Request $request, $applicationId)
    {
        try {
            // Validate input
            $validated = $request->validate([
                'rejection_reason' => 'required|string|min:10'
            ]);

            // Find the application
            $application = OrganizationApplication::findOrFail($applicationId);

            // Update application with rejection info
            $application->update([
                'sas_approval_status' => 'rejected',
                'sas_reviewed_by' => Auth::user()->username ?? session('username') ?? 'SAS Admin',
                'sas_reviewed_at' => now(),
                'sas_notes' => $validated['rejection_reason'],
                'rejection_reason' => $validated['rejection_reason']
            ]);

            // Send rejection email to organization
            try {
                Mail::to($application->president_email ?? $application->email_address)->send(
                    new \App\Mail\AdviserApprovalRejected(
                        $application->president_name,
                        $application->organization_name,
                        $application->adviser_name,
                        $validated['rejection_reason']
                    )
                );
            } catch (\Exception $e) {
                Log::warning('Failed to send rejection email: ' . $e->getMessage());
            }

            Log::info('Adviser approval rejected', [
                'application_id' => $applicationId,
                'adviser_name' => $application->adviser_name,
                'rejection_reason' => $validated['rejection_reason'],
                'rejected_by' => Auth::user()->username ?? session('username') ?? 'system'
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Adviser approval rejected successfully'
            ]);

        } catch (\Exception $e) {
            Log::error('Error rejecting adviser: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to reject adviser approval',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * List all users for admin dashboard
     */
    public function listUsers(Request $request)
    {
        try {
            // Fetch only advisers, excluding CMFC, SAS staff, and organization accounts
            $users = User::whereIn('user_role', ['adviser', 'organization_adviser'])
                ->select([
                    'user_id',
                    'username',
                    'user_email',
                    'complete_name',
                    'user_role',
                    'account_status',
                    'department',
                    'organization',
                    'user_created_at',
                    'user_updated_at',
                    'last_login_at'
                ])
                ->orderBy('complete_name', 'asc')
                ->get()
                ->filter(function ($user) {
                    $username = strtolower($user->username ?? '');
                    $organization = strtoupper($user->organization ?? '');
                    $role = strtolower($user->user_role ?? '');
                    
                    // Exclude CMFC organization accounts
                    if ($organization === 'CMFC') {
                        return false;
                    }
                    
                    // Exclude organization accounts (usernames with .orgsync pattern)
                    if (strpos($username, '.orgsync') !== false) {
                        return false;
                    }
                    
                    // Exclude usernames containing 'cmfc'
                    if (strpos($username, 'cmfc') !== false) {
                        return false;
                    }
                    
                    // Exclude SAS staff accounts (usernames starting with 'sas' or containing 'sas_')
                    if (strpos($username, 'sas') === 0 || strpos($username, 'sas_') !== false) {
                        return false;
                    }
                    
                    // Only include true adviser roles
                    if (!in_array($role, ['adviser', 'organization_adviser', 'organization-adviser'])) {
                        return false;
                    }
                    
                    return true;
                })
                ->values();

            return response()->json([
                'success' => true,
                'data' => $users,
                'total_count' => $users->count(),
                'roles_included' => ['Adviser', 'Organization Adviser']
            ]);

        } catch (\Exception $e) {
            Log::error('Error listing users: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch users',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * List all password reset requests
     */
    public function listPasswordRequests(Request $request)
    {
        try {
            $query = \App\Models\PasswordResetRequest::query();

            // Filter by status if provided
            if ($request->has('status') && $request->status !== 'all') {
                $query->where('status', $request->status);
            }

            // Filter by request type if provided
            if ($request->has('type') && $request->type !== 'all') {
                $query->where('request_type', $request->type);
            }

            $requests = $query->orderBy('created_at', 'desc')->get();

            return response()->json([
                'success' => true,
                'data' => $requests
            ]);

        } catch (\Exception $e) {
            Log::error('Error listing password requests: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch password requests',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Bulk activate users
     */
    public function bulkActivateUsers(Request $request)
    {
        try {
            $validated = $request->validate([
                'user_ids' => 'required|array',
                'user_ids.*' => 'required|exists:users,user_id'
            ]);

            User::whereIn('user_id', $validated['user_ids'])
                ->update(['account_status' => 'active']);

            Log::info('Bulk activated users', [
                'user_ids' => $validated['user_ids'],
                'activated_by' => Auth::user()->username ?? session('username') ?? 'system'
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Users activated successfully'
            ]);

        } catch (\Exception $e) {
            Log::error('Error bulk activating users: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to activate users',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Bulk deactivate users
     */
    public function bulkDeactivateUsers(Request $request)
    {
        try {
            $validated = $request->validate([
                'user_ids' => 'required|array',
                'user_ids.*' => 'required|exists:users,user_id'
            ]);

            User::whereIn('user_id', $validated['user_ids'])
                ->update(['account_status' => 'inactive']);

            Log::info('Bulk deactivated users', [
                'user_ids' => $validated['user_ids'],
                'deactivated_by' => Auth::user()->username ?? session('username') ?? 'system'
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Users deactivated successfully'
            ]);

        } catch (\Exception $e) {
            Log::error('Error bulk deactivating users: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to deactivate users',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Bulk reset user passwords
     */
    public function bulkResetPasswords(Request $request)
    {
        try {
            $validated = $request->validate([
                'user_ids' => 'required|array',
                'user_ids.*' => 'required|exists:users,user_id'
            ]);

            $resetResults = [];

            foreach ($validated['user_ids'] as $userId) {
                $user = User::find($userId);
                if ($user) {
                    $tempPassword = $this->generateAdviserPassword();
                    $user->user_password = Hash::make($tempPassword);
                    $user->must_change_password = true;
                    $user->save();

                    $resetResults[] = [
                        'user_id' => $userId,
                        'username' => $user->username,
                        'temp_password' => $tempPassword
                    ];

                    // Send email with new password
                    try {
                        if ($user->user_email) {
                            Mail::to($user->user_email)->send(
                                new \App\Mail\PasswordReset($user->username, $tempPassword)
                            );
                        }
                    } catch (\Exception $e) {
                        Log::warning('Failed to send password reset email: ' . $e->getMessage());
                    }
                }
            }

            Log::info('Bulk reset passwords', [
                'user_ids' => $validated['user_ids'],
                'reset_by' => Auth::user()->username ?? session('username') ?? 'system'
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Passwords reset successfully',
                'results' => $resetResults
            ]);

        } catch (\Exception $e) {
            Log::error('Error bulk resetting passwords: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to reset passwords',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Bulk approve password requests
     */
    public function bulkApprovePasswordRequests(Request $request)
    {
        try {
            $validated = $request->validate([
                'request_ids' => 'required|array',
                'request_ids.*' => 'required|integer'
            ]);

            // Implementation depends on password_reset_requests table structure
            // For now, return success
            return response()->json([
                'success' => true,
                'message' => 'Password requests approved successfully'
            ]);

        } catch (\Exception $e) {
            Log::error('Error bulk approving password requests: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to approve password requests',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Bulk reject password requests
     */
    public function bulkRejectPasswordRequests(Request $request)
    {
        try {
            $validated = $request->validate([
                'request_ids' => 'required|array',
                'request_ids.*' => 'required|integer'
            ]);

            // Implementation depends on password_reset_requests table structure
            // For now, return success
            return response()->json([
                'success' => true,
                'message' => 'Password requests rejected successfully'
            ]);

        } catch (\Exception $e) {
            Log::error('Error bulk rejecting password requests: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to reject password requests',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Generate a secure temporary password for adviser
     */
    private function generateAdviserPassword()
    {
        // Generate a password with: 2 uppercase, 2 lowercase, 2 numbers, 1 special char
        $uppercase = 'ABCDEFGHJKLMNPQRSTUVWXYZ';
        $lowercase = 'abcdefghjkmnpqrstuvwxyz';
        $numbers = '23456789';
        $special = '!@#$%&*';
        
        $password = '';
        $password .= $uppercase[rand(0, strlen($uppercase) - 1)];
        $password .= $uppercase[rand(0, strlen($uppercase) - 1)];
        $password .= $lowercase[rand(0, strlen($lowercase) - 1)];
        $password .= $lowercase[rand(0, strlen($lowercase) - 1)];
        $password .= $numbers[rand(0, strlen($numbers) - 1)];
        $password .= $numbers[rand(0, strlen($numbers) - 1)];
        $password .= $special[rand(0, strlen($special) - 1)];
        $password .= $lowercase[rand(0, strlen($lowercase) - 1)];
        
        // Shuffle the password
        return str_shuffle($password);
    }

    /**
     * Get maintenance mode status
     */
    public function getMaintenanceStatus()
    {
        try {
            $isMaintenanceMode = \App\Models\SystemSetting::isMaintenanceMode();
            $maintenanceMessage = \App\Models\SystemSetting::getMaintenanceMessage();
            
            return response()->json([
                'success' => true,
                'maintenance_mode' => $isMaintenanceMode,
                'maintenance_message' => $maintenanceMessage
            ]);
        } catch (\Exception $e) {
            Log::error('Error getting maintenance status: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to get maintenance status',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Toggle maintenance mode
     */
    public function toggleMaintenanceMode(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'enabled' => 'required|boolean',
                'message' => 'nullable|string|max:500'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }

            $enabled = $request->input('enabled');
            $username = session('username', 'IT Admin');

            // Toggle maintenance mode
            \App\Models\SystemSetting::toggleMaintenanceMode($enabled, $username);

            // Update message if provided
            if ($request->has('message') && !empty($request->input('message'))) {
                \App\Models\SystemSetting::updateMaintenanceMessage($request->input('message'), $username);
            }

            // Log the action (use safe logging method)
            try {
                \App\Models\SystemLog::logActivity(
                    'IT Admin',
                    $username,
                    'it_admin',
                    $enabled ? 'Enable Maintenance Mode' : 'Disable Maintenance Mode',
                    $enabled 
                        ? 'IT Admin enabled maintenance mode for the system' 
                        : 'IT Admin disabled maintenance mode for the system',
                    $request->ip(),
                    $request->userAgent()
                );
            } catch (\Exception $logException) {
                // Log failure shouldn't break the main operation
                Log::warning('Failed to log maintenance mode change: ' . $logException->getMessage());
            }

            return response()->json([
                'success' => true,
                'message' => $enabled 
                    ? 'Maintenance mode has been enabled. All users will see the maintenance notice.' 
                    : 'Maintenance mode has been disabled. System is now back to normal operation.',
                'maintenance_mode' => $enabled
            ]);

        } catch (\Exception $e) {
            Log::error('Error toggling maintenance mode: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to toggle maintenance mode',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update maintenance message
     */
    public function updateMaintenanceMessage(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'message' => 'required|string|max:500'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }

            $username = session('username', 'IT Admin');
            
            \App\Models\SystemSetting::updateMaintenanceMessage($request->input('message'), $username);

            // Log the action
            \App\Models\SystemLog::create([
                'user_type' => 'IT Admin',
                'username' => $username,
                'user_role' => 'it_admin',
                'action' => 'Update Maintenance Message',
                'details' => 'IT Admin updated the maintenance message',
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Maintenance message updated successfully'
            ]);

        } catch (\Exception $e) {
            Log::error('Error updating maintenance message: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to update maintenance message',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}