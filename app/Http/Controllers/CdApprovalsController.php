<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\OrganizationApplication;
use App\Models\SystemLog;
use App\Models\Organization;
use App\Models\OrganizationDetail;
use App\Models\OrgsOfficer;
use App\Models\OrgsOfficerDetail;
use App\Services\OrganizationAccountService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;

class CdApprovalsController extends Controller
{
    // Constructor removed as middleware will be handled at route level

    /**
     * Display the CD approvals dashboard
     */
    public function index()
    {
        // Get statistics for dashboard cards
        // Exclude applications that are already fully approved (status = 'approved')
        $pendingCount = OrganizationApplication::where('sas_approval_status', 'approved')
            ->where('status', '!=', 'approved')
            ->where(function($q) {
                $q->whereNull('cd_approval_status')
                  ->orWhere('cd_approval_status', 'pending');
            })->count();
            
        $underReviewCount = OrganizationApplication::where('sas_approval_status', 'approved')
            ->where('status', '!=', 'approved')
            ->where('cd_approval_status', 'under_review')->count();
        $approvedCount = OrganizationApplication::where('cd_approval_status', 'approved')->count();
        $rejectedCount = OrganizationApplication::where('cd_approval_status', 'rejected')->count();
        
        return view('cd.approvals.index', compact(
            'pendingCount',
            'underReviewCount',
            'approvedCount', 
            'rejectedCount'
        ));
    }

    /**
     * Get applications data for DataTables (only SAS approved applications)
     */
    public function getApplicationsData(Request $request)
    {
        try {
            $status = $request->get('status', 'all');
            $priority = $request->get('priority', 'all');
            $search = $request->get('search');
            
            // Only get applications that have been approved by SAS
            // Exclude applications that are already fully approved (status = 'approved')
            $query = OrganizationApplication::query()
                ->where('sas_approval_status', 'approved')
                ->where(function($q) {
                    $q->where('status', '!=', 'approved')
                      ->orWhereNull('status');
                })
                ->select([
                    'id',
                    'organization_name',
                    'abbreviation',
                    'organization_email',
                    'president_name',
                    'degree_program',
                    'year_level',
                    'contact_number',
                    'email_address',
                    'status',
                    'sas_approval_status',
                    'cd_approval_status',
                    'final_status',
                    'priority',
                    'all_documents_verified',
                    'created_at',
                    'submitted_at',
                    'sas_reviewed_at',
                    'cd_reviewed_at',
                    'sas_reviewed_by',
                    'cd_reviewed_by'
                ]);

            // Filter by CD approval status
            if ($status !== 'all') {
                if ($status === 'pending') {
                    $query->where(function($q) {
                        $q->whereNull('cd_approval_status')
                          ->orWhere('cd_approval_status', 'pending');
                    });
                } else {
                    $query->where('cd_approval_status', $status);
                }
            }

            // Filter by priority
            if ($priority !== 'all') {
                $query->where('priority', $priority);
            }

            // Search functionality
            if ($search) {
                $query->where(function($q) use ($search) {
                    $q->where('organization_name', 'like', "%{$search}%")
                      ->orWhere('president_name', 'like', "%{$search}%")
                      ->orWhere('contact_number', 'like', "%{$search}%")
                      ->orWhere('email_address', 'like', "%{$search}%");
                });
            }

            $applications = $query->orderBy('sas_reviewed_at', 'desc')->get();

            return response()->json([
                'data' => $applications->map(function ($app) {
                    return [
                        'id' => $app->id,
                        'organization_name' => $app->organization_name,
                        'abbreviation' => $app->abbreviation,
                        'organization_email' => $app->organization_email,
                        'president_name' => $app->president_name,
                        'degree_program' => $app->degree_program,
                        'year_level' => $app->year_level,
                        'contact_info' => $app->contact_number . '<br><small>' . $app->email_address . '</small>',
                        'sas_approval' => '<span class="badge badge-success">✓ SAS Approved</span>',
                        'cd_status' => $this->formatCdStatusBadge($app->cd_approval_status),
                        'cd_approval_status' => $app->cd_approval_status ?? 'pending',
                        'priority' => $this->formatPriorityBadge($app->priority),
                        'sas_approved_at' => $app->sas_reviewed_at ? $app->sas_reviewed_at->format('M d, Y h:i A') : 'N/A',
                        'sas_approved_by' => $app->sas_reviewed_by ?? 'SAS Admin',
                        'cd_reviewed_at' => $app->cd_reviewed_at ? $app->cd_reviewed_at->format('M d, Y h:i A') : 'Not reviewed',
                        'submitted_at' => $app->submitted_at,
                        'actions' => $this->generateActionButtons($app)
                    ];
                })
            ]);

        } catch (\Exception $e) {
            Log::error('Error fetching CD applications data: ' . $e->getMessage());
            
            return response()->json([
                'data' => [],
                'error' => 'Failed to fetch applications data: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Show detailed application for CD review
     */
    public function show($id)
    {
        try {
            $application = OrganizationApplication::findOrFail($id);
            
            // Ensure this application was approved by SAS
            if ($application->sas_approval_status !== 'approved') {
                if (request()->ajax() || request()->wantsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Application must be approved by SAS first.'
                    ], 400);
                }
                return redirect()->route('cd.approvals.index')
                               ->with('error', 'Application must be approved by SAS first.');
            }

            // Mark as under review if still pending
            if (in_array($application->cd_approval_status, ['pending', null])) {
                $application->update(['cd_approval_status' => 'under_review']);
                
                // Safely log the activity
                try {
                    $this->safeSystemLog(
                        'Campus Director',
                        Auth::user()->username ?? session('username') ?? 'campus_director',
                        'campus director',
                        'cd_application_under_review',
                        "Campus Director started reviewing application for {$application->organization_name}"
                    );
                } catch (\Exception $e) {
                    Log::warning('System log creation failed: ' . $e->getMessage());
                }
            }

            // Return JSON for AJAX requests
            if (request()->ajax() || request()->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'application' => $application
                ]);
            }

            return view('cd.approvals.show', compact('application'));
        } catch (\Exception $e) {
            if (request()->ajax() || request()->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Application not found'
                ], 404);
            }
            return redirect()->route('cd.approvals.index')
                           ->with('error', 'Application not found.');
        }
    }

    /**
     * Approve application (Final Approval)
     */
    public function approve(Request $request, $id)
    {
        Log::info('CD Approval process started', [
            'application_id' => $id,
            'user_id' => Auth::id(),
            'user_name' => Auth::user()->name ?? 'Unknown',
            'request_data' => $request->all()
        ]);

        $request->validate([
            'cd_comments' => 'nullable|string|max:1000',
            'final_approval_notes' => 'nullable|string|max:1000'
        ]);

        try {
            $application = OrganizationApplication::findOrFail($id);
            
            Log::info('Application found', [
                'application_id' => $application->id,
                'sas_approval_status' => $application->sas_approval_status,
                'cd_approval_status' => $application->cd_approval_status
            ]);
            
            if ($application->sas_approval_status !== 'approved') {
                Log::warning('Application not SAS approved', [
                    'application_id' => $id,
                    'sas_status' => $application->sas_approval_status
                ]);
                
                return response()->json([
                    'success' => false, 
                    'message' => 'Application must be approved by SAS first.'
                ], 400);
            }

            // Update application status
            Log::info('Updating application status...');
            $application->update([
                'cd_approval_status' => 'approved',
                'final_status' => 'approved',
                'cd_comments' => $request->cd_comments,
                'internal_notes' => $request->final_approval_notes,
                'cd_reviewed_at' => now(),
                'cd_reviewed_by' => session('username')
            ]);

            Log::info('Application status updated successfully');

            // Before creating the user account, create the Organization record so we can link the user
            Log::info('Creating Organization record for approved application...');
            // Generate a unique orgs_id (prefix ORG_ + 6 random alphanumeric uppercase)
            $orgsId = 'ORG_' . Str::upper(Str::random(6));
            while (Organization::where('orgs_id', $orgsId)->exists()) {
                $orgsId = 'ORG_' . Str::upper(Str::random(6));
            }

            // Determine organization logo - prefer organization_image_path, fallback to logo_path
            $orgLogo = $application->organization_image_path ?? $application->logo_path;

            $organization = Organization::create([
                'orgs_id' => $orgsId,
                'orgs_name' => $application->organization_name,
                'orgs_displayed_name' => $application->displayed_organization_name ?? $application->organization_name,
                'orgs_logo' => $orgLogo,
                'abbreviation' => $application->abbreviation,
                'email' => $application->organization_email ?? $application->president_email ?? $application->email,
                'status' => 'accredited',
                'orgs_status' => 1,
                'orgs_created_at' => now(),
                'orgs_updated_at' => now()
            ]);

            Log::info('Organization created: ' . $organization->orgs_id);

            // Create OrganizationDetail record
            $orgsDetailsId = 'ORGD_' . Str::upper(Str::random(6));
            while (OrganizationDetail::where('orgs_details_id', $orgsDetailsId)->exists()) {
                $orgsDetailsId = 'ORGD_' . Str::upper(Str::random(6));
            }

            $organizationDetail = OrganizationDetail::create([
                'orgs_details_id' => $orgsDetailsId,
                'orgs_id' => $organization->orgs_id,
                'stud_id_number' => $application->student_id_number,
                'orgs_name' => $application->organization_name,
                'orgs_type' => $application->organization_type ?? 'student_organization',
                'orgs_college' => $application->organization_college ?? $application->college ?? null,
                'orgs_status' => true,
                'orgs_founded_year' => now(),
                'orgs_description' => $application->organization_description ?? $application->brief_description ?? 'Student Organization',
                'orgs_created_at' => now(),
                'orgs_updated_at' => now(),
            ]);

            // Update organization with details reference
            $organization->update(['orgs_details_id' => $organizationDetail->orgs_details_id]);

            Log::info('OrganizationDetail created: ' . $organizationDetail->orgs_details_id);

            // Create officers from officers_data if available
            $officersData = $application->officers_data ?? [];
            if (!empty($officersData) && is_array($officersData)) {
                foreach ($officersData as $officer) {
                    try {
                        $studentIdNumber = $officer['student_id'] ?? 'STUD_' . Str::upper(Str::random(8));
                        
                        // Create officer detail record first
                        $offiDetId = 'OFFD_' . Str::upper(Str::random(6));
                        while (OrgsOfficerDetail::where('offi_det_id', $offiDetId)->exists()) {
                            $offiDetId = 'OFFD_' . Str::upper(Str::random(6));
                        }
                        
                        $officerDetail = OrgsOfficerDetail::create([
                            'offi_det_id' => $offiDetId,
                            'stud_id_number' => $studentIdNumber,
                            'offi_det_college' => $officer['college'] ?? $application->organization_college ?? '',
                            'offi_det_section' => $officer['year_section'] ?? '',
                            'offi_det_department' => $officer['college'] ?? '',
                            'offi_det_program' => $officer['course'] ?? '',
                            'offi_det_position' => $officer['position'] ?? '',
                            'offi_det_contact' => $officer['contact_number'] ?? '',
                            'offi_det_email' => $officer['email'] ?? '',
                            'offi_det_cor_path' => $officer['cor_file_path'] ?? null,
                            'offi_det_signature_path' => $officer['signature_path'] ?? null,
                            'offi_det_created_at' => now(),
                            'offi_det_updated_at' => now(),
                        ]);
                        
                        // Create officer record
                        OrgsOfficer::create([
                            'stud_id_number' => $studentIdNumber,
                            'orgs_id' => $organization->orgs_id,
                            'offi_det_id' => $officerDetail->offi_det_id,
                            'orgs_details_id' => $organizationDetail->orgs_details_id,
                            'stud_full_name' => $officer['name'] ?? '',
                            'stud_created_at' => now(),
                            'stud_updated_at' => now(),
                        ]);
                        
                        Log::info('Officer created: ' . $officer['name'] . ' (' . $officer['position'] . ')');
                    } catch (\Exception $officerException) {
                        Log::error('Failed to create officer: ' . $officerException->getMessage(), [
                            'officer' => $officer
                        ]);
                        // Continue with other officers even if one fails
                    }
                }
            }

            // Create organization account using Accreditation Portal credentials
            Log::info('Starting account creation process using Accreditation Portal credentials...');
            $accountService = new OrganizationAccountService();
            
            // Sync credentials from Accreditation Portal instead of generating new ones
            // This ensures the organization uses the SAME credentials they created in the portal
            $accountResult = $accountService->syncCredentialsFromAccreditationPortal($application, $organization->orgs_id);
            
            Log::info('Account creation result', [
                'success' => $accountResult['success'],
                'error' => $accountResult['error'] ?? null
            ]);
            
            if (!$accountResult['success']) {
                // Log error but don't fail the approval
                Log::error('Account creation failed after approval', [
                    'application_id' => $application->id,
                    'error' => $accountResult['error']
                ]);
                
                $message = 'Application approved successfully, but account sync failed. Please contact IT support.';
            } else {
                $message = 'Application approved successfully! Organization can now access OrgSync+ using their Accreditation Portal credentials.';
            }

            // Log the approval
            try {
                SystemLog::create([
                    'user_type' => 'Campus Director',
                    'username' => Auth::user()->username ?? session('username') ?? 'campus_director',
                    'user_role' => 'campus director',
                    'action' => 'cd_application_approved',
                    'details' => "Campus Director gave final approval to {$application->organization_name}",
                    'ip_address' => $request->ip(),
                    'user_agent' => $request->userAgent(),
                    'session_data' => session()->all()
                ]);
                Log::info('System log created successfully');
            } catch (\Exception $logException) {
                Log::error('Failed to create system log', [
                    'error' => $logException->getMessage(),
                    'application_id' => $id
                ]);
                // Don't fail the approval process for logging issues
            }

            // Organization already created earlier and linked to user

            Log::info('CD Approval process completed successfully', [
                'application_id' => $id,
                'message' => $message
            ]);

            return response()->json([
                'success' => true, 
                'message' => $message,
                'account_created' => $accountResult['success']
            ]);
            
        } catch (\Exception $e) {
            Log::error('Error in CD approval process', [
                'application_id' => $id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);
            
            return response()->json([
                'success' => false, 
                'message' => 'Failed to process approval. Please try again. Error: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Reject application
     */
    public function reject(Request $request, $id)
    {
        $request->validate([
            'cd_comments' => 'required|string|max:1000',
            'rejection_reason' => 'required|string|max:1000'
        ]);

        $application = OrganizationApplication::findOrFail($id);
        
        if ($application->sas_approval_status !== 'approved') {
            return response()->json(['success' => false, 'message' => 'Application must be approved by SAS first.']);
        }

        $application->update([
            'cd_approval_status' => 'rejected',
            'final_status' => 'rejected',
            'cd_comments' => $request->cd_comments,
            'rejection_reason' => $request->rejection_reason,
            'cd_reviewed_at' => now(),
            'cd_reviewed_by' => session('username')
        ]);

        try {
            SystemLog::create([
                'user_type' => 'Campus Director',
                'username' => Auth::user()->username ?? session('username') ?? 'campus_director',
                'user_role' => 'campus director',
                'action' => 'cd_application_rejected',
                'details' => "Campus Director rejected application for {$application->organization_name}",
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'session_data' => session()->all()
            ]);
        } catch (\Exception $e) {
            Log::warning('Failed to create system log for rejection', [
                'error' => $e->getMessage(),
                'application_id' => $id
            ]);
        }

        // No automatic messages for reject here (rejection differs from revision request)

        return response()->json([
            'success' => true, 
            'message' => 'Application rejected successfully.'
        ]);
    }

    /**
     * Request revision from organization
     */
    public function requestRevision(Request $request, $id)
    {
        $request->validate([
            'cd_comments' => 'required|string|max:1000',
            'internal_notes' => 'required|string|max:1000'
        ]);

        $application = OrganizationApplication::findOrFail($id);
        
        if ($application->sas_approval_status !== 'approved') {
            return response()->json(['success' => false, 'message' => 'Application must be approved by SAS first.']);
        }

        $application->update([
            'cd_approval_status' => 'revision_needed',
            'final_status' => 'cd_review',
            'cd_comments' => $request->cd_comments,
            'internal_notes' => $request->internal_notes,
            'cd_reviewed_at' => now(),
            'cd_reviewed_by' => session('username')
        ]);

        try {
            SystemLog::create([
                'user_type' => 'Campus Director',
                'username' => Auth::user()->username ?? session('username') ?? 'campus_director',
                'user_role' => 'campus director',
                'action' => 'cd_application_revision_requested',
                'details' => "Campus Director requested revision for {$application->organization_name}",
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'session_data' => session()->all()
            ]);
        } catch (\Exception $e) {
            Log::warning('Failed to create system log for revision request', [
                'error' => $e->getMessage(),
                'application_id' => $id
            ]);
        }

        // Send revision notification to organization
        $emailSent = false;
        try {
            $recipientEmail = $application->organization_email ?? $application->president_email ?? $application->email_address;
            if ($recipientEmail) {
                \Illuminate\Support\Facades\Mail::to($recipientEmail)->send(new \App\Mail\RevisionRequested($application, $request->cd_comments, $request->internal_notes));
                if ($application->president_email && strtolower(trim($application->president_email)) !== strtolower(trim($recipientEmail))) {
                    \Illuminate\Support\Facades\Mail::to($application->president_email)->send(new \App\Mail\RevisionRequested($application, $request->cd_comments, $request->internal_notes));
                }
                $emailSent = true;
            } else {
                Log::warning('Unable to send CD revision email — no recipient found for application ' . $application->id);
            }
        } catch (\Exception $e) {
            Log::error('Failed to send revision requested email: ' . $e->getMessage());
        }

        return response()->json([
            'success' => true,
            'message' => 'Revision requested successfully. Organization will be notified.',
            'email_sent' => $emailSent
        ]);
    }

    /**
     * Update priority level
     */
    public function updatePriority(Request $request, $id)
    {
        $request->validate([
            'priority' => 'required|in:low,medium,high,urgent'
        ]);

        $application = OrganizationApplication::findOrFail($id);
        $oldPriority = $application->priority;
        
        $application->update([
            'priority' => $request->priority
        ]);

        try {
            SystemLog::create([
                'user_type' => 'Campus Director',
                'username' => Auth::user()->username ?? session('username') ?? 'campus_director',
                'user_role' => 'campus director',
                'action' => 'cd_application_priority_updated',
                'details' => "Campus Director changed priority for {$application->organization_name} from {$oldPriority} to {$request->priority}",
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'session_data' => session()->all()
            ]);
        } catch (\Exception $e) {
            Log::warning('Failed to create system log for priority update', [
                'error' => $e->getMessage(),
                'application_id' => $id
            ]);
        }

        return response()->json([
            'success' => true, 
            'message' => 'Priority updated successfully.'
        ]);
    }

    /**
     * Download application document
     */
    public function downloadDocument($id, $type)
    {
        $application = OrganizationApplication::findOrFail($id);
        // Support a wider set of document keys used by the blades (cor_file, student_id_photo, constitution_bylaws, etc.)
        $fileMap = [
            'cor_file' => $application->cor_file_path,
            'student_id_photo' => $application->student_id_photo_path,
            'constitution_bylaws' => $application->constitution_bylaws_path,
            'officers_list' => $application->officers_list_path,
            'members_list' => $application->members_list_path,
            'activity_plan' => $application->activity_plan_path,
            'endorsement_letter' => $application->endorsement_letter_path,

            // legacy/alternate keys kept for backward compatibility
            'application_form' => $application->application_form_path ?? null,
            'constitution' => $application->constitution_path ?? $application->constitution_bylaws_path ?? null,
            'endorsement' => $application->endorsement_path ?? $application->endorsement_letter_path ?? null,
            'adviser_form' => $application->adviser_appointment_form_path ?? null
        ];

        if (!isset($fileMap[$type]) || !$fileMap[$type]) {
            // For inline preview requests (iframes), return a plain 404 text response so
            // the iframe doesn't get redirected HTML of the parent page.
            if (request()->query('inline')) {
                return response('Document not found', 404)->header('Content-Type', 'text/plain');
            }
            abort(404, 'Document not found');
        }

        $filePath = $fileMap[$type];
        $foundPath = null;
        $filename = basename($filePath);

        // Check if the path is an absolute path and file exists directly
        if (preg_match('/^[A-Za-z]:[\\\\\\/]/', $filePath) && file_exists($filePath)) {
            $foundPath = $filePath;
        }
        // Check if path is relative (starts with 'uploads/')
        elseif (str_starts_with($filePath, 'uploads/')) {
            // Check in accreditation portal's public directory
            $accreditationPortalPath = base_path('../accreditation-portal-laravel/public/' . $filePath);
            if (file_exists($accreditationPortalPath)) {
                $foundPath = $accreditationPortalPath;
            }
        }
        // Check in Laravel's storage disks
        elseif (Storage::exists($filePath)) {
            $foundPath = Storage::path($filePath);
        }
        elseif (Storage::disk('public')->exists($filePath)) {
            $foundPath = Storage::disk('public')->path($filePath);
        }
        else {
            // Fallback: Check accreditation portal uploads directory
            $accreditationPortalPath = base_path('../accreditation-portal-laravel/public/uploads');
            $fallbackPaths = [
                $accreditationPortalPath . DIRECTORY_SEPARATOR . basename($filePath),
                $accreditationPortalPath . DIRECTORY_SEPARATOR . $filePath,
                // Also check with uploads prefix removed
                $accreditationPortalPath . DIRECTORY_SEPARATOR . str_replace('uploads/', '', $filePath)
            ];
            
            foreach ($fallbackPaths as $path) {
                if (file_exists($path)) {
                    $foundPath = $path;
                    break;
                }
            }
        }
        
        if (!$foundPath) {
            if (request()->query('inline')) {
                return response('File not found in storage or accreditation portal.', 404)->header('Content-Type', 'text/plain');
            }
            abort(404, 'File not found in storage or accreditation portal.');
        }

        // Log the document access
        try {
            SystemLog::create([
                'user_type' => 'Campus Director',
                'username' => Auth::user()->username ?? session('username') ?? 'campus_director',
                'user_role' => 'campus director',
                'action' => 'cd_document_downloaded',
                'details' => "Campus Director accessed {$type} for {$application->organization_name}",
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'session_data' => session()->all()
            ]);
        } catch (\Exception $e) {
            Log::warning('Failed to create system log for document access', [
                'error' => $e->getMessage(),
                'application_id' => $id
            ]);
        }
        
        // If `inline=1` is present in the query string, render the file inline (preview)
        if (request()->query('inline')) {
            return response()->file($foundPath, ['Content-Disposition' => 'inline; filename="' . $filename . '"']);
        }
        
        return response()->download($foundPath, $filename);
    }

    /**
     * Get approval statistics for dashboard
     */
    public function getStatistics()
    {
        try {
            $stats = [
                'success' => true,
                'pending' => OrganizationApplication::where('sas_approval_status', 'approved')
                                                  ->where(function($q) {
                                                      $q->whereNull('cd_approval_status')
                                                        ->orWhere('cd_approval_status', 'pending');
                                                  })
                                                  ->count(),
                'under_review' => OrganizationApplication::where('sas_approval_status', 'approved')
                                                       ->where('cd_approval_status', 'under_review')
                                                       ->count(),
                'approved' => OrganizationApplication::where('cd_approval_status', 'approved')->count(),
                'rejected' => OrganizationApplication::where('cd_approval_status', 'rejected')->count(),
                'revision_needed' => OrganizationApplication::where('cd_approval_status', 'revision_needed')
                                                           ->count(),
                'high_priority' => OrganizationApplication::where('sas_approval_status', 'approved')
                                                        ->whereIn('priority', ['high', 'urgent'])
                                                        ->whereIn('cd_approval_status', ['pending', 'under_review'])
                                                        ->count()
            ];

            return response()->json($stats);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error loading statistics: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Format CD status badges
     */
    private function formatCdStatusBadge($status)
    {
        $badges = [
            'pending' => '<span class="badge badge-warning">Pending Review</span>',
            'under_review' => '<span class="badge badge-primary">Under Review</span>',
            'approved' => '<span class="badge badge-success">✓ Approved</span>',
            'rejected' => '<span class="badge badge-danger">✗ Rejected</span>',
            'revision_needed' => '<span class="badge badge-secondary">Revision Needed</span>'
        ];

        return $badges[$status] ?? '<span class="badge badge-warning">Pending Review</span>';
    }

    /**
     * Format priority badges
     */
    private function formatPriorityBadge($priority)
    {
        $badges = [
            'low' => '<span class="badge badge-light">Low</span>',
            'normal' => '<span class="badge badge-info">Normal</span>',
            'high' => '<span class="badge badge-warning">High</span>',
            'urgent' => '<span class="badge badge-danger">Urgent</span>'
        ];

        return $badges[$priority] ?? '<span class="badge badge-info">Normal</span>';
    }

    /**
     * Verify Campus Director PIN
     */
    public function verifyPin(Request $request)
    {
        $request->validate([
            'pin' => 'required|string|size:6'
        ]);

        try {
            // For now, we'll use a default PIN - later this should be stored in user profile
            $defaultPin = '123456'; // TODO: Get from user's profile
            
            if ($request->pin === $defaultPin) {
                return response()->json([
                    'success' => true,
                    'message' => 'PIN verified successfully'
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid PIN. Please try again.'
                ], 400);
            }
        } catch (\Exception $e) {
            Log::error('PIN verification error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'PIN verification failed'
            ], 500);
        }
    }

    /**
     * Check Campus Director authentication and authorization
     */
    private function checkCdAuth()
    {
        $userRole = session('user_role');
        // Accept both 'campus director' (full name) and legacy shorthand 'cd'
        if (!$userRole || !in_array(strtolower($userRole), ['campus director', 'cd'])) {
            return redirect()->route('login')->with('error', 'Unauthorized access. Campus Director role required.');
        }
        return null;
    }

    /**
     * Campus Director Final Approval - Select Adviser & Grant full OrgSync+ system access
     * This completes the accreditation process after SAS approval
     */
    public function finalApproveOrganization(Request $request, $applicationId)
    {
        // Check authentication - Only Campus Director can do final approval
        $userRole = strtolower(session('user_role', ''));
        $allowedRoles = ['campus director', 'campus_director', 'cd', 'director'];
        
        if (!$userRole || !in_array($userRole, $allowedRoles)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized access. Only Campus Director can perform final approval.'
            ], 403);
        }

        Log::info('CD Final Approval process started', [
            'application_id' => $applicationId,
            'request_data' => $request->all(),
            'user_role' => $userRole
        ]);

        $request->validate([
            'selected_adviser_number' => 'required|integer|in:1,2,3',
            'comments' => 'nullable|string|max:1000',
            'final_approval_notes' => 'nullable|string|max:1000',
            'pin_verified' => 'required|in:1,true'
        ]);

        // If pin_verified is not true, return error
        if (!$request->boolean('pin_verified')) {
            return response()->json([
                'success' => false,
                'message' => 'PIN verification is required to complete final approval.'
            ], 422);
        }

        try {
            $application = OrganizationApplication::findOrFail($applicationId);
            
            Log::info('Application found for final approval', [
                'application_id' => $application->id,
                'sas_approval_status' => $application->sas_approval_status,
                'cd_approval_status' => $application->cd_approval_status
            ]);
            
            if ($application->sas_approval_status !== 'approved') {
                Log::warning('Application not SAS approved for final approval', [
                    'application_id' => $applicationId,
                    'sas_status' => $application->sas_approval_status
                ]);
                
                return response()->json([
                    'success' => false, 
                    'message' => 'Application must be approved by SAS first.'
                ], 400);
            }

            // STEP 1: Generate IDs first (both orgs_id and orgs_details_id needed for organization table)
            Log::info('Creating Organization record for CD approved application...');
            
            // Generate orgs_details_id in advance (required NOT NULL field in organization table)
            $orgsDetailsId = 'ORGD_' . Str::upper(Str::random(6));
            while (OrganizationDetail::where('orgs_details_id', $orgsDetailsId)->exists()) {
                $orgsDetailsId = 'ORGD_' . Str::upper(Str::random(6));
            }
            
            // Determine organization logo - prefer organization_image_path, fallback to logo_path
            $orgLogo = $application->organization_image_path ?? $application->logo_path;
            
            // Create Organization record
            // Note: orgs_id is auto-generated by database trigger (bi_organization)
            // The trigger inserts into organization_seq and uses LAST_INSERT_ID() for seq_id
            // Then generates orgs_id as CONCAT('ORGS', LPAD(seq_id, 4, '0'))
            // user_id is set to NULL initially - will be updated after user account is created
            $organization = Organization::create([
                'user_id' => null, // Set to null initially, foreign key constraint requires existing user
                'orgs_name' => $application->organization_name,
                'orgs_displayed_name' => $application->displayed_organization_name ?? $application->organization_name,
                'abbreviation' => $application->abbreviation,
                'email' => $application->organization_email ?? $application->email_address,
                'logo_path' => $orgLogo,
                'orgs_type' => $application->organization_type ?? 'Not Affiliated',
                'orgs_status' => 1,
                'president_name' => $application->president_name,
                'degree_program' => $application->degree_program,
                'year_level' => $application->year_level,
                'contact_number' => $application->contact_number,
                'president_email' => $application->president_email ?? $application->email_address,
                'orgs_created_at' => now(),
                'orgs_updated_at' => now()
            ]);
            
            // The organization was created with trigger-generated orgs_id, but we need to retrieve the actual value
            // Query the latest organization by our known values to get the real orgs_id
            $createdOrg = Organization::where('orgs_name', $application->organization_name)
                ->where('orgs_name', $application->organization_name)
                ->orderBy('orgs_created_at', 'desc')
                ->first();
            
            if (!$createdOrg) {
                throw new \Exception('Failed to retrieve created organization record');
            }
            
            $orgsId = $createdOrg->orgs_id;
            $organization = $createdOrg;
            
            Log::info('Organization created: ' . $orgsId);
            
            // STEP 2: Create Organization Details record (using the pre-generated orgs_details_id)
            
            $organizationDetail = OrganizationDetail::create([
                'orgs_details_id' => $orgsDetailsId,
                'orgs_id' => $orgsId,
                'orgs_name' => $application->organization_name,
                'orgs_type' => $application->organization_type ?? 'Not Affiliated',
                'orgs_adviser' => null, // Will be set later when adviser is assigned
                'orgs_status' => 1,
                'orgs_founded_year' => date('Y'),
                'orgs_desc' => $application->organization_description ?? $application->brief_description ?? 'Student Organization',
                'orgs_term' => date('Y') . '-' . (date('Y') + 1), // Current academic year
                'orgs_created_at' => now(),
                'orgs_updated_at' => now()
            ]);
            
            Log::info('Organization Details created', [
                'orgs_details_id' => $orgsDetailsId,
                'orgs_id' => $orgsId
            ]);

            // The organization already has the correct seq_id from when we queried it
            // Store both orgs_id and org_seq_id in request for adviser creation
            $request->merge([
                'orgs_id' => $orgsId,
                'org_seq_id' => $organization->seq_id  // Pass the seq_id for adviser linking
            ]);

            // STEP 3: Now delegate to SAS approvals controller for adviser creation logic
            $sasController = new \App\Http\Controllers\SasApprovalsController();
            $result = $sasController->finalApproveOrganization($applicationId);

            // If SAS controller returned a JSON response early with error, forward it
            if (is_object($result) && method_exists($result, 'getStatusCode') && $result->getStatusCode() >= 400) {
                return $result;
            }

            Log::info('Application status updated successfully for final approval');
            
            // Create officers records from application data
            $officersResult = $this->createOfficersFromApplication($application, $orgsId, $orgsDetailsId);
            if ($officersResult['success']) {
                Log::info('Officers records created successfully', [
                    'count' => $officersResult['count']
                ]);
            } else {
                Log::warning('Failed to create officers records', [
                    'error' => $officersResult['error']
                ]);
            }
            
            // Update the application with the new organization ID
            $application->update([
                'orgsync_organization_id' => $orgsId
            ]);
            
            Log::info('Application updated with organization ID: ' . $orgsId);

            // Sync credentials from Accreditation Portal to OrgSync+
            // This uses the SAME email/password the organization created in the Accreditation Portal
            Log::info('Syncing credentials from Accreditation Portal for fully approved organization...');
            $accountService = new OrganizationAccountService();
            
            // Use the new sync method that uses Accreditation Portal credentials
            $accountResult = $accountService->syncCredentialsFromAccreditationPortal($application, $orgsId);
            
            Log::info('Account sync result for final approval', [
                'success' => $accountResult['success'],
                'error' => $accountResult['error'] ?? null
            ]);
            
            if (!$accountResult['success']) {
                Log::error('Account creation failed after CD approval', [
                    'application_id' => $application->id,
                    'error' => $accountResult['error']
                ]);
                
                $message = 'Final approval completed, but account creation failed. Please contact IT support.';
            } else {
                $message = '🏆 Approved! Organization is now FULLY ACCREDITED with complete OrgSync+ access!';
            }

            // Log the CD final approval
            try {
                SystemLog::create([
                    'user_type' => 'Campus Director',
                    'username' => Auth::user()->username ?? session('username') ?? 'campus_director',
                    'user_role' => 'campus director',
                    'action' => 'cd_final_approval',
                    'details' => "Campus Director granted final approval to {$application->organization_name} - Full OrgSync+ access",
                    'ip_address' => $request->ip(),
                    'user_agent' => $request->userAgent(),
                    'session_data' => session()->all()
                ]);
                Log::info('Final approval system log created successfully');
            } catch (\Exception $logException) {
                Log::error('Failed to create final approval system log', [
                    'error' => $logException->getMessage(),
                    'application_id' => $applicationId
                ]);
            }

            Log::info('CD Final Approval process completed successfully', [
                'application_id' => $applicationId,
                'message' => $message
            ]);

            return response()->json([
                'success' => true, 
                'message' => $message,
                'account_created' => $accountResult['success']
            ]);
            
        } catch (\Exception $e) {
            Log::error('Error in CD final approval process', [
                'application_id' => $applicationId,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);
            
            return response()->json([
                'success' => false, 
                'message' => 'Failed to process final approval. Please try again. Error: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Generate action buttons for each application
     */
    private function generateActionButtons($application)
    {
        // Simple View only button that links to the detail page
        $button = '<a href="' . route('cd.approvals.show', $application->id) . '" class="btn btn-sm btn-info" title="View Application Details"><i class="fas fa-eye"></i> View</a>';

        return $button;
    }

    /**
     * Safely log system activity without crashing if database fails
     */
    protected function safeSystemLog($userType, $username, $userRole, $action, $details = null)
    {
        try {
            SystemLog::create([
                'user_type' => $userType,
                'username' => $username ?? 'unknown',
                'user_role' => $userRole,
                'action' => $action,
                'details' => $details,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'session_data' => session()->all()
            ]);
        } catch (\Exception $e) {
            // Log to file instead of failing the request
            Log::warning('Failed to create system log', [
                'error' => $e->getMessage(),
                'action' => $action,
                'username' => $username
            ]);
        }
    }

    /**
     * Create officers records after organization approval
     * This saves the president and any other officers to orgsofficers tables
     */
    protected function createOfficersFromApplication($application, $orgsId, $orgsDetailsId)
    {
        try {
            Log::info('Creating officers records for approved organization', [
                'application_id' => $application->id,
                'orgs_id' => $orgsId
            ]);

            $officers = [];

            // Add president as an officer
            if ($application->president_name && $application->student_id_number) {
                $officers[] = [
                    'name' => $application->president_name,
                    'student_id' => $application->student_id_number,
                    'position' => 'President',
                    'email' => $application->president_email ?? $application->email_address,
                    'contact' => $application->contact_number,
                    'program' => $application->degree_program,
                    'year_level' => $application->year_level,
                    'college' => $application->organization_college ?? 'N/A',
                ];
            }

            // Add vice president if exists
            if (!empty($application->vice_president_name)) {
                $officers[] = [
                    'name' => $application->vice_president_name,
                    'student_id' => null, // Would need to be provided in application
                    'position' => 'Vice President',
                    'email' => null,
                    'contact' => null,
                    'program' => null,
                    'year_level' => null,
                    'college' => $application->organization_college ?? 'N/A',
                ];
            }

            // Add secretary if exists
            if (!empty($application->secretary_name)) {
                $officers[] = [
                    'name' => $application->secretary_name,
                    'student_id' => null,
                    'position' => 'Secretary',
                    'email' => null,
                    'contact' => null,
                    'program' => null,
                    'year_level' => null,
                    'college' => $application->organization_college ?? 'N/A',
                ];
            }

            // Add treasurer if exists
            if (!empty($application->treasurer_name)) {
                $officers[] = [
                    'name' => $application->treasurer_name,
                    'student_id' => null,
                    'position' => 'Treasurer',
                    'email' => null,
                    'contact' => null,
                    'program' => null,
                    'year_level' => null,
                    'college' => $application->organization_college ?? 'N/A',
                ];
            }

            $createdCount = 0;
            foreach ($officers as $officerData) {
                // Skip if no student ID (required for orgsofficers table)
                if (empty($officerData['student_id'])) {
                    Log::warning('Skipping officer without student ID', [
                        'name' => $officerData['name'],
                        'position' => $officerData['position']
                    ]);
                    continue;
                }

                // Generate officer detail ID
                $lastDetail = DB::table('orgsofficers_details')->orderBy('seq_id', 'desc')->first();
                $seqId = $lastDetail ? ($lastDetail->seq_id + 1) : 1;
                $offiDetId = 'OD' . str_pad($seqId, 4, '0', STR_PAD_LEFT);

                // Create officer detail record first
                DB::table('orgsofficers_details')->insert([
                    'offi_det_id' => $offiDetId,
                    'seq_id' => $seqId,
                    'stud_id_number' => $officerData['student_id'],
                    'offi_det_college' => $officerData['college'],
                    'offi_det_section' => $officerData['year_level'],
                    'offi_det_program' => $officerData['program'],
                    'offi_det_position' => $officerData['position'],
                    'offi_det_contact' => $officerData['contact'],
                    'offi_det_email' => $officerData['email'],
                    'offi_det_created_at' => now(),
                    'offi_det_updated_at' => now(),
                ]);

                // Create main officer record
                DB::table('orgsofficers')->insert([
                    'stud_id_number' => $officerData['student_id'],
                    'orgs_id' => $orgsId,
                    'offi_det_id' => $offiDetId,
                    'orgs_details_id' => $orgsDetailsId,
                    'stud_full_name' => $officerData['name'],
                    'stud_created_at' => now(),
                    'stud_updated_at' => now(),
                ]);

                $createdCount++;
                Log::info('Officer record created', [
                    'student_id' => $officerData['student_id'],
                    'name' => $officerData['name'],
                    'position' => $officerData['position'],
                    'offi_det_id' => $offiDetId
                ]);
            }

            Log::info('Officers creation completed', [
                'total_created' => $createdCount,
                'orgs_id' => $orgsId
            ]);

            return ['success' => true, 'count' => $createdCount];

        } catch (\Exception $e) {
            Log::error('Failed to create officers records', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }
}