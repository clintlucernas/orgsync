<?php

namespace App\Http\Controllers;

use App\Models\OrganizationApplication;
use App\Models\SystemLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Carbon\Carbon;

class SasApprovalsController extends Controller
{
    // Custom authentication check for SAS Admin and Co-SAS Staff roles
    private function checkSasAuth()
    {
        $userRole = session('user_role');
        $allowedRoles = ['sas', 'co-sas'];
        
        if (!$userRole || !in_array(strtolower($userRole), $allowedRoles)) {
            return redirect()->route('login')->with('error', 'Unauthorized access. SAS Admin or Co-SAS Staff role required.');
        }
        return null;
    }

    /**
     * Display the SAS approvals dashboard
     */
    public function index()
    {
        // Check authentication
        if ($authCheck = $this->checkSasAuth()) {
            return $authCheck;
        }

        // Get all organization applications submitted through the accreditation portal
        $pendingCount = OrganizationApplication::where(function($q){
                $q->where('status', 'pending')
                  ->whereNull('sas_approval_status')
                  ->orWhere('sas_approval_status', 'pending');
            })
            // Exclude departmental applications that have not yet been endorsed by the College Dean
            ->whereRaw("NOT (organization_type <> 'Not Affiliated' AND (dean_approval_status IS NULL OR dean_approval_status <> 'approved'))")
            ->count();
            
        $underReviewCount = OrganizationApplication::where('sas_approval_status', 'under_review')->count();
        $approvedCount = OrganizationApplication::where('sas_approval_status', 'approved')->count();
        $rejectedCount = OrganizationApplication::where('sas_approval_status', 'rejected')->count();

        $applications = OrganizationApplication::where(function($q){
                $q->where('status', 'pending')
                  ->orWhere('sas_approval_status', 'pending');
            })
            ->where('sas_approval_status', '!=', 'rejected')
            // Exclude departmental applications that have not yet been endorsed by the College Dean
            ->whereRaw("NOT (organization_type <> 'Not Affiliated' AND (dean_approval_status IS NULL OR dean_approval_status <> 'approved'))")
            ->get(['id', 'organization_name', 'constitution_bylaws_path', 'officers_list_path', 'members_list_path', 'activity_plan_path', 'endorsement_letter_path']);

        $documents = $applications->map(function ($app) {
            return [
                'name' => $app->organization_name . ' - Constitution & By-laws',
                'path' => $app->constitution_bylaws_path,
            ];
        });

        return view('sas.approvals.index', compact(
            'pendingCount',
            'underReviewCount', 
            'approvedCount',
            'rejectedCount',
            'documents'
        ));
    }

    /**
     * Get applications data for DataTables
     */
    public function getApplicationsData(Request $request)
    {
        // Check authentication
        if ($authCheck = $this->checkSasAuth()) {
            return response()->json(['error' => 'Unauthorized access.'], 401);
        }

        try {
            // First, let's check if any applications exist at all
            $totalApps = OrganizationApplication::count();
            Log::info('Total applications in database: ' . $totalApps);
            
            $status = $request->get('status', 'all');
            $priority = $request->get('priority', 'all');
            $search = $request->get('search');
            
            Log::info('Fetching applications with params:', [
                'status' => $status,
                'priority' => $priority,
                'search' => $search
            ]);

        $query = OrganizationApplication::query()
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
                'facebook_account',
                'student_id_number',
                'status',
                'sas_approval_status',
                'cd_approval_status',
                'final_status',
                'priority',
                'all_documents_verified',
                'created_at',
                'submitted_at',
                'sas_reviewed_at',
                'logo_path',
                'student_id_photo_path',
                'cor_file_path'
            ]);

        // Filter by SAS approval status
        if ($status !== 'all') {
            if ($status === 'pending') {
                // Only show applications that are truly pending SAS approval
                $query->where(function($q) {
                    $q->whereNull('sas_approval_status')
                      ->orWhere('sas_approval_status', 'pending');
                })
                ->where(function($q) {
                    // Exclude already approved/rejected
                    $q->where('sas_approval_status', '!=', 'approved')
                      ->orWhereNull('sas_approval_status');
                })
                ->where(function($q) {
                    $q->where('sas_approval_status', '!=', 'rejected')
                      ->orWhereNull('sas_approval_status');
                });
            } else {
                $query->where('sas_approval_status', $status);
            }
        } else {
            // Show all applications
            $query->where('status', '!=', 'draft'); // Exclude drafts if any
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

        $applications = $query->orderBy('created_at', 'desc')->get();

        Log::info('Applications found:', ['count' => $applications->count()]);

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
                    'student_id_number' => $app->student_id_number,
                    'facebook_account' => $app->facebook_account,
                    'application_status' => $this->formatStatusBadge($app->status),
                    'sas_status' => $this->formatSasStatusBadge($app->sas_approval_status),
                    'sas_approval_status' => $app->sas_approval_status, // Raw status for frontend logic
                    'cd_status' => $this->formatCdStatusBadge($app->cd_approval_status),
                    'priority' => $this->formatPriorityBadge($app->priority),
                    'documents_verified' => $app->all_documents_verified ? 
                        '<span class="badge badge-success">✓ Verified</span>' : 
                        '<span class="badge badge-warning">Pending</span>',
                    'submitted_at' => $app->submitted_at ? $app->submitted_at->setTimezone(config('app.timezone'))->format('M d, Y h:i A') : ($app->created_at ? $app->created_at->setTimezone(config('app.timezone'))->format('M d, Y h:i A') : 'N/A'),
                    'reviewed_at' => $app->sas_reviewed_at ? 
                        $app->sas_reviewed_at->setTimezone(config('app.timezone'))->format('M d, Y h:i A') : 
                        'Not reviewed',
                    'logo_path' => $app->logo_path,
                    'student_id_photo_path' => $app->student_id_photo_path,
                    'cor_file_path' => $app->cor_file_path,
                    'actions' => $this->generateActionButtons($app)
                ];
            })
        ]);

        } catch (\Exception $e) {
            Log::error('Error fetching applications data: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());
            
            return response()->json([
                'data' => [],
                'error' => 'Failed to fetch applications data: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Show application details for review
     */
    public function show($id)
    {
        $application = OrganizationApplication::findOrFail($id);
        
        // Mark as under review if still pending or new from accreditation portal
        if ($application->sas_approval_status === 'pending' || 
            ($application->status === 'pending' && is_null($application->sas_approval_status))) {
            $application->update([
                'sas_approval_status' => 'under_review',
                'status' => 'under_review',
                'final_status' => 'sas_review'
            ]);

            // Log activity if SystemLog class exists
            try {
                if (class_exists('App\Models\SystemLog')) {
                    $userRole = session('user_role');
                    $username = session('username');
                    $logUserType = strtolower($userRole) === 'co-sas' ? 'Co-SAS Staff' : 'SAS Admin';
                    SystemLog::logActivity(
                        'SAS_REVIEW_STARTED',
                        $logUserType,
                        "Started reviewing application for {$application->organization_name}",
                        request()->ip()
                    );
                }
            } catch (\Exception $e) {
                Log::error('SystemLog error: ' . $e->getMessage());
            }
        }

        return view('sas.approvals.show', compact('application'));
    }

    /**
     * Get application details for slide panel (JSON response)
     */
    public function getDetails($id)
    {
        try {
            $application = OrganizationApplication::findOrFail($id);
            
            // Get contact info
            $contactName = $application->contact_person ?? $application->president_name ?? 'N/A';
            
            // Process organization image path
            $imagePath = null;
            $rawImagePath = $application->organization_image_path ?? $application->logo_path;
            
            if ($rawImagePath) {
                // Check if it's a full file system path (from accreditation portal)
                if (str_contains($rawImagePath, 'accreditation-portal-laravel') || str_contains($rawImagePath, 'uploads')) {
                    // Extract just the filename and use our local route to serve it
                    $filename = basename($rawImagePath);
                    $imagePath = '/org-image/' . $filename;
                } elseif (str_starts_with($rawImagePath, '/') || str_starts_with($rawImagePath, 'http')) {
                    // Already a URL or absolute web path
                    $imagePath = $rawImagePath;
                } else {
                    // Assume it's in storage
                    $imagePath = '/storage/' . $rawImagePath;
                }
            }
            
            return response()->json([
                'success' => true,
                'application' => [
                    'id' => $application->id,
                    'org_name' => $application->organization_name,
                    'displayed_organization_name' => $application->displayed_organization_name,
                    'abbreviation' => $application->abbreviation,
                    'org_type' => $application->organization_type,
                    'college' => $application->organization_college ?? $application->adviser_department ?? null,
                    'organization_email' => $application->organization_email,
                    'facebook_account' => $application->facebook_account,
                    'brief_description' => $application->brief_description,
                    'organization_image_path' => $imagePath,
                    'contact_info' => $contactName,
                    'email' => $application->contact_email ?? $application->president_email ?? $application->email_address ?? 'N/A',
                    'phone' => $application->contact_phone ?? $application->president_phone ?? $application->contact_number ?? 'N/A',
                    // President info
                    'president_name' => $application->president_name,
                    'president_email' => $application->email_address ?? $application->president_email,
                    'president_phone' => $application->contact_number ?? $application->president_phone,
                    'student_id_number' => $application->student_id_number,
                    'degree_program' => $application->degree_program,
                    'year_level' => $application->year_level,
                    // Adviser info
                    'adviser_name' => $application->proposed_adviser_1_name ?? $application->adviser_name,
                    'adviser_email' => $application->proposed_adviser_1_email ?? $application->adviser_email,
                    'adviser_department' => $application->proposed_adviser_1_department ?? $application->adviser_department,
                    // Status
                    'application_status' => $application->status,
                    'sas_status' => $application->sas_approval_status,
                    'cd_status' => $application->cd_approval_status,
                    'priority' => $application->priority ?? 'Normal',
                    'documents_verified' => $application->all_documents_verified ? 'Verified' : 'Pending',
                    'submitted_at' => $application->created_at,
                    'comments' => $application->sas_notes ?? $application->comments,
                ]
            ]);
        } catch (\Exception $e) {
            Log::error('Error fetching application details: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Application not found'
            ], 404);
        }
    }

    /**
     * Update document review status
     */
    public function updateDocumentStatus(Request $request, $id)
    {
        $application = OrganizationApplication::findOrFail($id);
        $documentType = $request->input('document_type');
        $status = $request->input('status'); // approved, rejected, needs_revision
        $comments = $request->input('comments');

        $documentReview = json_decode($application->document_review_status, true) ?? [];
        // Get the actual reviewer name and role
        $userRole = session('user_role');
        $username = session('username');
        $reviewerName = $username;
        
        // Set appropriate reviewer name based on role
        if (strtolower($userRole) === 'co-sas') {
            $reviewerName = $username . ' (Co-SAS Staff)';
        } elseif (strtolower($userRole) === 'sas') {
            $reviewerName = $username . ' (SAS Admin)';
        } else {
            $reviewerName = $username . ' (SAS Staff)';
        }

        $documentReview[$documentType] = [
            'status' => $status,
            'comments' => $comments,
            'reviewed_by' => $reviewerName,
            'reviewed_at' => now()->toDateTimeString()
        ];

        $application->update([
            'document_review_status' => json_encode($documentReview)
        ]);

        // Check if all required documents are approved
        $this->checkAllDocumentsStatus($application);

        $logUserType = strtolower($userRole) === 'co-sas' ? 'Co-SAS Staff' : 'SAS Admin';
        SystemLog::logActivity(
            'DOCUMENT_REVIEWED',
            $logUserType,
            "Reviewed {$documentType} for {$application->organization_name}: {$status}",
            request()->ip()
        );

        return response()->json([
            'success' => true,
            'message' => 'Document status updated successfully'
        ]);
    }

    /**
     * Approve application by SAS Admin or Co-SAS Staff
     * NOTE: This does NOT create OrgSync+ accounts - accounts are only created after CD approval
     * Organizations track their application progress in the Accreditation Portal
     */
    public function approve(Request $request, $id)
    {
        $request->validate([
            'comments' => 'nullable|string|max:1000'
        ]);

        $application = OrganizationApplication::findOrFail($id);

        // Get the actual reviewer name and role
        $userRole = session('user_role');
        $username = session('username');
        $reviewerName = $username;
        
        // Set appropriate reviewer name based on role
        if (strtolower($userRole) === 'co-sas') {
            $reviewerName = $username . ' (Co-SAS Staff)';
        } elseif (strtolower($userRole) === 'sas') {
            $reviewerName = $username . ' (SAS Admin)';
        } else {
            $reviewerName = $username . ' (SAS Staff)';
        }

        $application->update([
            'sas_approval_status' => 'approved',
            'sas_notes' => $request->comments,
            'sas_reviewed_by' => $reviewerName,
            'sas_reviewed_at' => now(),
            'final_status' => 'cd_review', // Move to Campus Director review
            'all_documents_verified' => true
        ]);

        // NOTE: NO OrgSync+ account creation here
        // Organizations can only access OrgSync+ after Campus Director final approval
        // They track their application progress in the Accreditation Portal using
        // the same credentials they created when registering

        // Determine destination based on organization type
        if (method_exists($application, 'requiresDeanApproval') && $application->requiresDeanApproval()) {
            Log::info('SAS approved application - forwarded to College Dean for endorsement', [
                'application_id' => $application->id,
                'organization' => $application->organization_name,
                'reviewed_by' => $reviewerName
            ]);

            $destinationMessage = 'College Dean for endorsement';
        } else {
            Log::info('SAS approved application - forwarded to Campus Director for final approval', [
                'application_id' => $application->id,
                'organization' => $application->organization_name,
                'reviewed_by' => $reviewerName
            ]);

            $destinationMessage = 'Campus Director for final approval';
        }

        // Send notification email to organization about SAS approval
        try {
            $this->sendSASApprovalNotificationEmail($application);
        } catch (\Exception $e) {
            Log::warning('Failed to send SAS approval notification email: ' . $e->getMessage());
        }

        // Log activity if SystemLog exists
        try {
            if (class_exists('App\\Models\\SystemLog')) {
                $logUserType = strtolower($userRole) === 'co-sas' ? 'Co-SAS Staff' : 'SAS Admin';
                SystemLog::logActivity(
                    'SAS_APPLICATION_APPROVED',
                    $logUserType,
                    "Approved application for {$application->organization_name} - forwarded to {$destinationMessage}",
                    request()->ip()
                );
            }
        } catch (\Exception $e) {
            Log::error('SystemLog error: ' . $e->getMessage());
        }

        return response()->json([
            'success' => true,
            'message' => "Application approved successfully and forwarded to {$destinationMessage}"
        ]);
    }

    /**
     * Reject application by SAS Admin or Co-SAS Staff
     */
    public function reject(Request $request, $id)
    {
        $request->validate([
            'comments' => 'required|string|max:1000'
        ]);

        $application = OrganizationApplication::findOrFail($id);

        // Get the actual reviewer name and role
        $userRole = session('user_role');
        $username = session('username');
        $reviewerName = $username;
        
        // Set appropriate reviewer name based on role
        if (strtolower($userRole) === 'co-sas') {
            $reviewerName = $username . ' (Co-SAS Staff)';
        } elseif (strtolower($userRole) === 'sas') {
            $reviewerName = $username . ' (SAS Admin)';
        } else {
            $reviewerName = $username . ' (SAS Staff)';
        }

        $application->update([
            'sas_approval_status' => 'rejected',
            'sas_notes' => $request->comments,
            'sas_reviewed_by' => $reviewerName,
            'sas_reviewed_at' => now(),
            'final_status' => 'rejected'
        ]);

        // Log activity if SystemLog exists
        try {
            if (class_exists('App\Models\SystemLog')) {
                $logUserType = strtolower($userRole) === 'co-sas' ? 'Co-SAS Staff' : 'SAS Admin';
                SystemLog::logActivity(
                    'SAS_APPLICATION_REJECTED',
                    $logUserType,
                    "Rejected application for {$application->organization_name}",
                    request()->ip()
                );
            }
        } catch (\Exception $e) {
            Log::error('SystemLog error: ' . $e->getMessage());
        }

        return response()->json([
            'success' => true,
            'message' => 'Application rejected successfully'
        ]);
    }

    /**
     * Update application priority
     */
    public function updatePriority(Request $request, $id)
    {
        $request->validate([
            'priority' => 'required|in:low,normal,high,urgent'
        ]);

        $application = OrganizationApplication::findOrFail($id);
        $application->update([
            'priority' => $request->priority
        ]);

        $userRole = session('user_role');
        $logUserType = strtolower($userRole) === 'co-sas' ? 'Co-SAS Staff' : 'SAS Admin';
        SystemLog::logActivity(
            'PRIORITY_UPDATED',
            $logUserType,
            "Updated priority to {$request->priority} for {$application->organization_name}",
            request()->ip()
        );

        return response()->json([
            'success' => true,
            'message' => 'Priority updated successfully'
        ]);
    }

    /**
     * Add internal notes
     */
    public function addNotes(Request $request, $id)
    {
        $request->validate([
            'notes' => 'required|string|max:2000'
        ]);

        $application = OrganizationApplication::findOrFail($id);
        
        // Get the actual reviewer name and role
        $userRole = session('user_role');
        $username = session('username');
        $noteAuthor = strtolower($userRole) === 'co-sas' ? 
            $username . ' (Co-SAS Staff)' : 
            (strtolower($userRole) === 'sas' ? $username . ' (SAS Admin)' : $username . ' (SAS Staff)');

        $existingNotes = $application->internal_notes ?? '';
        $newNote = "\n\n[" . now()->format('Y-m-d H:i:s') . " - {$noteAuthor}]\n" . $request->notes;
        
        $application->update([
            'internal_notes' => $existingNotes . $newNote
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Notes added successfully'
        ]);
    }

    /**
     * Download application document
     */
    public function downloadDocument($id, $documentType)
    {
        $application = OrganizationApplication::findOrFail($id);
        
        $documentField = $documentType . '_path';
        if (!$application->$documentField) {
            if (request()->query('inline')) {
                return response('Document not found', 404)->header('Content-Type', 'text/plain');
            }
            abort(404, 'Document not found');
        }

        $filePath = $application->$documentField;
        $foundPath = null;
        $filename = basename($filePath);
        
        // Check if the path is an absolute path and file exists directly
        if (preg_match('/^[A-Za-z]:[\\\\\\/]/', $filePath) && file_exists($filePath)) {
            $foundPath = $filePath;
        }
        // Check if path is relative (starts with 'uploads/')
        elseif (str_starts_with($filePath, 'uploads/')) {
            // This is a relative path from accreditation portal's public directory
            $accreditationPortalPath = base_path('../accreditation-portal-laravel/public/' . $filePath);
            if (file_exists($accreditationPortalPath)) {
                $foundPath = $accreditationPortalPath;
            }
        }
        // Check in Laravel's public storage
        elseif (Storage::disk('public')->exists($filePath)) {
            $foundPath = Storage::disk('public')->path($filePath);
        }
        else {
            // Fallback: Check accreditation portal uploads directory
            $accreditationPortalPath = 'c:\xampp\htdocs\accreditation-portal-laravel\public\uploads';
            $fallbackPaths = [
                $accreditationPortalPath . DIRECTORY_SEPARATOR . basename($filePath),
                $accreditationPortalPath . DIRECTORY_SEPARATOR . $filePath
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
                return response('File not found on disk or accreditation portal', 404)->header('Content-Type', 'text/plain');
            }
            abort(404, 'File not found on disk or accreditation portal');
        }
        
        // Log download/preview activity
        $userRole = session('user_role');
        $logUserType = strtolower($userRole) === 'co-sas' ? 'Co-SAS Staff' : 'SAS Admin';
        SystemLog::logActivity(
            'DOCUMENT_DOWNLOADED',
            $logUserType,
            "Accessed {$documentType} for {$application->organization_name}",
            request()->ip()
        );

        // If `inline=1` is present, return inline (preview) disposition so it can be embedded in an iframe/img
        if (request()->query('inline')) {
            return response()->file($foundPath, ['Content-Disposition' => 'inline; filename="' . $filename . '"']);
        }

        return response()->download($foundPath, $filename);
    }

    /**
     * Resolve a file path stored in the database or coming from accreditation portal uploads to an absolute file path on disk.
     * Returns absolute path string or null if not found.
     */
    private function resolveFilePath($filePath)
    {
        if (!$filePath) return null;

        // Quick check for Windows absolute path (e.g., C:\ or C:/) — avoid regex delimiter issues
        if (strlen($filePath) >= 3 && ctype_alpha($filePath[0]) && $filePath[1] === ':' && ($filePath[2] === '\\' || $filePath[2] === '/')) {
            if (file_exists($filePath)) {
                return $filePath;
            }
        }

        // If absolute path (Windows) and exists
        try {
        if (preg_match('/^[A-Za-z]:[\\\\\\\/]/', $filePath) && file_exists($filePath)) {
            return $filePath;
        }

        } catch (\Throwable $e) {
            // Ignore regex errors from preg_match
        }

        // If stored as relative to the accreditation portal public uploads folder
        if (str_starts_with($filePath, 'uploads/')) {
            $accreditationPortalPath = base_path('../accreditation-portal-laravel/public/' . $filePath);
            if (file_exists($accreditationPortalPath)) {
                return $accreditationPortalPath;
            }
        }

        // Check Laravel public storage disk
        if (Storage::disk('public')->exists($filePath)) {
            return Storage::disk('public')->path($filePath);
        }

        // Fallback: check uploads folder directly by filename
        $accreditationPortalUploads = base_path('../accreditation-portal-laravel/public/uploads');
        $possible = [
            $accreditationPortalUploads . DIRECTORY_SEPARATOR . basename($filePath),
            $accreditationPortalUploads . DIRECTORY_SEPARATOR . $filePath
        ];
        foreach ($possible as $p) {
            if (file_exists($p)) return $p;
        }

        return null;
    }

    /**
     * Download a file attached to an officer entry (COR or signature)
     */
    public function downloadOfficerDocument($id, $index, $fileType)
    {
        $allowed = ['cor' => 'cor_file_path', 'signature' => 'signature_path'];
        if (!array_key_exists($fileType, $allowed)) {
            abort(400, 'Invalid officer file type');
        }

        $application = OrganizationApplication::findOrFail($id);
        $officersData = $application->officers_data;
        if (is_string($officersData)) $officersData = json_decode($officersData, true);
        if (!is_array($officersData) || !isset($officersData[$index])) {
            abort(404, 'Officer not found');
        }

        $officer = $officersData[$index];
        $field = $allowed[$fileType];
        if (empty($officer[$field])) {
            if (request()->query('inline')) {
                return response('Document not found for officer', 404)->header('Content-Type', 'text/plain');
            }
            abort(404, 'Document not found for officer');
        }

        $filePath = $officer[$field];
        $foundPath = $this->resolveFilePath($filePath);
        $filename = basename($filePath);

        if (!$foundPath) {
            if (request()->query('inline')) {
                return response('File not found on disk or accreditation portal', 404)->header('Content-Type', 'text/plain');
            }
            abort(404, 'File not found on disk or accreditation portal');
        }

        $userRole = session('user_role');
        $logUserType = strtolower($userRole) === 'co-sas' ? 'Co-SAS Staff' : 'SAS Admin';
        SystemLog::logActivity(
            'DOCUMENT_DOWNLOADED',
            $logUserType,
            "Accessed officer {$index} {$fileType} for {$application->organization_name}",
            request()->ip()
        );

        if (request()->query('inline')) {
            return response()->file($foundPath, ['Content-Disposition' => 'inline; filename="' . $filename . '"']);
        }

        return response()->download($foundPath, $filename);
    }

    /**
     * Get approval statistics
     */
    public function getStatistics()
    {
        $stats = [
            'total_applications' => OrganizationApplication::count(),
            'pending_sas_review' => OrganizationApplication::where(function($q) {
                $q->where('status', 'pending')
                  ->whereNull('sas_approval_status')
                  ->orWhere('sas_approval_status', 'pending');
            })->count(),
            'under_sas_review' => OrganizationApplication::where('sas_approval_status', 'under_review')->count(),
            'sas_approved' => OrganizationApplication::where('sas_approval_status', 'approved')->count(),
            'sas_rejected' => OrganizationApplication::where('sas_approval_status', 'rejected')->count(),
            'awaiting_cd_review' => OrganizationApplication::where('final_status', 'cd_review')->count(),
            'fully_approved' => OrganizationApplication::where('final_status', 'approved')->count(),
            'today_submissions' => OrganizationApplication::whereDate('submitted_at', today())
                ->orWhereDate('created_at', today())->count(),
            'this_week_submissions' => OrganizationApplication::whereBetween('submitted_at', [
                now()->startOfWeek(),
                now()->endOfWeek()
            ])->orWhereBetween('created_at', [
                now()->startOfWeek(),
                now()->endOfWeek()
            ])->count()
        ];

        return response()->json($stats);
    }

    /**
     * Format status badges
     */
    private function formatStatusBadge($status)
    {
        $badges = [
            'pending' => '<span class="badge badge-warning">Pending</span>',
            'submitted' => '<span class="badge badge-info">Submitted</span>',
            'under_review' => '<span class="badge badge-primary">Under Review</span>',
            'approved' => '<span class="badge badge-success">Approved</span>',
            'rejected' => '<span class="badge badge-danger">Rejected</span>'
        ];

        return $badges[$status] ?? '<span class="badge badge-secondary">' . ucfirst($status) . '</span>';
    }

    private function formatSasStatusBadge($status)
    {
        $badges = [
            'pending' => '<span class="badge badge-warning">Pending Review</span>',
            'under_review' => '<span class="badge badge-primary">Under Review</span>',
            'approved' => '<span class="badge badge-success">✓ Approved</span>',
            'rejected' => '<span class="badge badge-danger">✗ Rejected</span>'
        ];

        return $badges[$status] ?? '<span class="badge badge-secondary">' . ucfirst($status) . '</span>';
    }

    private function formatCdStatusBadge($status)
    {
        $badges = [
            'pending' => '<span class="badge badge-secondary">Awaiting SAS</span>',
            'under_review' => '<span class="badge badge-primary">CD Reviewing</span>',
            'approved' => '<span class="badge badge-success">✓ CD Approved</span>',
            'rejected' => '<span class="badge badge-danger">✗ CD Rejected</span>'
        ];

        return $badges[$status] ?? '<span class="badge badge-secondary">' . ucfirst($status) . '</span>';
    }

    private function formatPriorityBadge($priority)
    {
        $badges = [
            'low' => '<span class="badge badge-light">Low</span>',
            'normal' => '<span class="badge badge-info">Normal</span>',
            'high' => '<span class="badge badge-warning">High</span>',
            'urgent' => '<span class="badge badge-danger">Urgent</span>'
        ];

        return $badges[$priority] ?? '<span class="badge badge-secondary">Normal</span>';
    }

    /**
     * Generate action buttons for each application
     */
    private function generateActionButtons($application)
    {
        $buttons = '';
        
        // Review button - opens slide panel instead of redirecting
        $buttons .= '<button onclick="openSlidePanel(\'' . $application->id . '\')" class="btn btn-sm btn-primary me-1">
                        <i class="fas fa-eye"></i> Review
                    </button>';

        // Quick approve/reject for pending applications
        if ($application->sas_approval_status === 'pending' || $application->sas_approval_status === 'under_review') {
            $buttons .= '<button onclick="quickApprove(\'' . $application->id . '\')" class="btn btn-sm btn-success me-1">
                            <i class="fas fa-check"></i>
                        </button>';
            $buttons .= '<button onclick="quickReject(\'' . $application->id . '\')" class="btn btn-sm btn-danger">
                            <i class="fas fa-times"></i>
                        </button>';
        }

        return $buttons;
    }

    /**
     * Check if all documents are approved
     */
    private function checkAllDocumentsStatus($application)
    {
        $documentReview = json_decode($application->document_review_status, true) ?? [];
        
        $requiredDocuments = [
            'constitution_bylaws',
            'organization_chart', 
            'list_of_officers',
            'list_of_members',
            'action_plans',
            'endorsement_letter',
            'student_id_photo'
        ];

        $allApproved = true;
        foreach ($requiredDocuments as $doc) {
            if (!isset($documentReview[$doc]) || $documentReview[$doc]['status'] !== 'approved') {
                $allApproved = false;
                break;
            }
        }

        $application->update([
            'all_documents_verified' => $allApproved
        ]);
    }

    /**
     * SAS Recommending Approval - Forward to Campus Director
     * This replaces the old Phase 1 approval that created OrgSync+ accounts.
     * Now SAS only gives a "recommending approval" and sends notification to organization.
     * OrgSync+ access is ONLY granted after CD approval.
     */
    public function recommendApproval($applicationId)
    {
        try {
            $application = OrganizationApplication::findOrFail($applicationId);
            
            // Get the actual reviewer name and role
            $userRole = session('user_role');
            $username = session('username');
            $reviewerName = $username;
            
            // Set appropriate reviewer name based on role
            if (strtolower($userRole) === 'co-sas') {
                $reviewerName = $username . ' (Co-SAS Staff)';
            } elseif (strtolower($userRole) === 'sas') {
                $reviewerName = $username . ' (SAS Admin)';
            } else {
                $reviewerName = $username . ' (SAS Staff)';
            }

            // Update organization status to SAS approved (recommending approval)
            // NO OrgSync+ account creation at this stage
            $application->update([
                'sas_approval_status' => 'approved',
                'sas_reviewed_at' => now(),
                'sas_reviewed_by' => $reviewerName,
                'application_stage' => 'sas_approved'
            ]);

            // Log the action
            try {
                $logUserType = strtolower($userRole) === 'co-sas' ? 'Co-SAS Staff' : 'SAS Admin';
                SystemLog::logActivity(
                    $logUserType,
                    $username,
                    $userRole,
                    'sas_recommend_approval',
                    "SAS Recommending Approval: {$logUserType} ({$username}) recommended {$application->organization_name} for College Dean endorsement",
                    request()->ip(),
                    request()->userAgent(),
                    session()->all()
                );
            } catch (\Exception $e) {
                Log::warning('Failed to create system log: ' . $e->getMessage());
            }

            // Send notification email about SAS approval (NO credentials - just progress notification)
            try {
                $emailResult = $this->sendSASApprovalNotificationEmail($application);
                if ($emailResult) {
                    Log::info('SAS recommending approval notification email sent successfully to: ' . ($application->organization_email ?: $application->president_email));
                }
            } catch (\Exception $e) {
                Log::error('Failed to send SAS approval notification email: ' . $e->getMessage());
            }

            return response()->json([
                'success' => true,
                'message' => 'SAS Recommending Approval Complete! Application forwarded to College Dean for endorsement.'
            ]);

        } catch (\Exception $e) {
            Log::error('SAS recommending approval error: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to process recommending approval. Please try again or contact IT support.',
                'debug' => config('app.debug') ? $e->getMessage() : null
            ]);
        }
    }

    /**
     * @deprecated Use recommendApproval() instead
     * Phase 1: SAS Approval - Grant limited OrgSync+ access
     * NOTE: This method is deprecated. OrgSync+ access is now only granted after CD approval.
     */
    public function approveOrganizationForOrgSync($applicationId)
    {
        try {
            $application = OrganizationApplication::findOrFail($applicationId);
            
            // Get the actual reviewer name and role
            $userRole = session('user_role');
            $username = session('username');
            $reviewerName = $username;
            
            // Set appropriate reviewer name based on role
            if (strtolower($userRole) === 'co-sas') {
                $reviewerName = $username . ' (Co-SAS Staff)';
            } elseif (strtolower($userRole) === 'sas') {
                $reviewerName = $username . ' (SAS Admin)';
            } else {
                $reviewerName = $username . ' (SAS Staff)';
            }

            // For departmental organizations, ensure Dean endorsement is completed first
            if (method_exists($application, 'requiresDeanApproval') && $application->requiresDeanApproval() && $application->dean_approval_status !== 'approved') {
                return response()->json([
                    'success' => false,
                    'message' => 'Dean endorsement is required before SAS can approve this departmental application.'
                ], 422);
            }

            // Update organization status to approved for OrgSync+ access (limited)
            $application->update([
                'sas_approval_status' => 'approved',
                'sas_reviewed_at' => now(),
                'sas_reviewed_by' => $reviewerName,
                'application_stage' => 'sas_approved'
            ]);

            // Generate OrgSync+ credentials with unique username
            $orgsyncUsername = $this->generateUniqueUsername($application->abbreviation ?: 'org');
            $tempPassword = ($application->abbreviation ?: 'ORG') . '@OrgSync$2025';

            // Check if organization already exists to prevent duplicates
            if (!$application->orgsync_organization_id || empty($application->orgsync_organization_id)) {
                // Create organization account in OrgSync+ database with limited access
                $orgsyncId = $this->createOrgSyncOrganizationAccount($application, $orgsyncUsername, $tempPassword, 'limited_access');

                if (!$orgsyncId) {
                    Log::error('Phase 1 org account creation failed; skipping credentials email.', [
                        'application_id' => $application->id,
                        'organization' => $application->organization_name
                    ]);

                    return response()->json([
                        'success' => false,
                        'message' => 'Phase 1 approval could not create the OrgSync+ account due to a database constraint. No credentials were sent. Please try again after fixing the issue.'
                    ], 500);
                }

                // Update application with OrgSync ID
                $application->update(['orgsync_organization_id' => $orgsyncId]);
            } else {
                // Organization already exists, use existing ID
                $orgsyncId = $application->orgsync_organization_id;
                Log::info('Organization account already exists, reusing: ' . $orgsyncId);
            }

            // Log the action
            try {
                $logUserType = strtolower($userRole) === 'co-sas' ? 'Co-SAS Staff' : 'SAS Admin';
                // Use logActivity to ensure required user_type and other fields are set
                SystemLog::logActivity(
                    $logUserType,
                    $username,
                    $userRole,
                    'sas_phase1_approval',
                    "Phase 1: {$logUserType} ({$username}) approved {$application->organization_name} for limited OrgSync+ access",
                    request()->ip(),
                    request()->userAgent(),
                    session()->all()
                );
            } catch (\Exception $e) {
                Log::warning('Failed to create system log: ' . $e->getMessage());
            }

            // Send email with OrgSync+ credentials for limited access
            try {
                $emailResult = $this->sendOrgSyncCredentialsEmail($application, $orgsyncUsername, $tempPassword);
                if ($emailResult !== false) {
                    Log::info('Phase 1 credentials email sent successfully to: ' . ($application->organization_email ?: $application->president_email));
                }
            } catch (\Exception $e) {
                Log::error('Failed to send credentials email: ' . $e->getMessage());
                Log::error('Email error trace: ' . $e->getTraceAsString());
            }

            return response()->json([
                'success' => true,
                'message' => 'Phase 1 Complete! Organization approved for limited OrgSync+ access. Credentials: ' . $orgsyncUsername,
                'orgsync_username' => $orgsyncUsername
            ]);

        } catch (\Exception $e) {
            Log::error('Phase 1 SAS approval error: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());
            
            return response()->json([
                'success' => false,
                'message' => 'Phase 1 approval failed. Please try again or contact IT support.',
                'debug' => config('app.debug') ? $e->getMessage() : null
            ]);
        }
    }

    /**
     * Phase 2: Campus Director Final Approval - Grant full system access
     */
    public function finalApproveOrganization($applicationId)
    {
        try {
            // Check authentication - Only Campus Director can do Phase 2 approval
            $userRole = strtolower(session('user_role', ''));
            $allowedRoles = ['campus director', 'campus_director', 'cd', 'director'];
            
            if (!$userRole || !in_array($userRole, $allowedRoles)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized access. Only Campus Director can perform Phase 2 approval. Your role: ' . session('user_role', 'none')
                ], 403);
            }

            // Validate required fields
            $validator = \Illuminate\Support\Facades\Validator::make(request()->all(), [
                'selected_adviser_number' => 'required|integer|in:1,2,3',
                'comments' => 'nullable|string|max:1000',
                'final_approval_notes' => 'nullable|string|max:1000',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Please select an adviser before approving.',
                    'errors' => $validator->errors()
                ], 422);
            }

            $selectedAdviserIndex = request()->input('selected_adviser_number');
            $application = OrganizationApplication::findOrFail($applicationId);
            
            // Get selected adviser details - check both field formats
            // First try the proposed_adviser_X_name format (if it exists)
            $adviserNameField = "proposed_adviser_{$selectedAdviserIndex}_name";
            $adviserEmailField = "proposed_adviser_{$selectedAdviserIndex}_email";
            $adviserDeptField = "proposed_adviser_{$selectedAdviserIndex}_department";
            
            $selectedAdviserName = $application->$adviserNameField ?? null;
            $selectedAdviserEmail = $application->$adviserEmailField ?? null;
            $selectedAdviserDept = $application->$adviserDeptField ?? null;

            // If not found, try parsing from comma-separated strings (accreditation portal format)
            if (!$selectedAdviserName && $application->adviser_name) {
                $adviserNames = explode(', ', $application->adviser_name);
                $adviserEmails = explode(', ', $application->adviser_email ?? '');
                $adviserDepts = explode(', ', $application->adviser_department ?? '');
                
                $index = $selectedAdviserIndex - 1; // Convert to 0-based index
                $selectedAdviserName = $adviserNames[$index] ?? null;
                $selectedAdviserEmail = $adviserEmails[$index] ?? null;
                $selectedAdviserDept = $adviserDepts[$index] ?? null;
            }

            if (!$selectedAdviserName || !$selectedAdviserEmail) {
                return response()->json([
                    'success' => false,
                    'message' => 'Selected adviser information is incomplete. Name: ' . ($selectedAdviserName ?? 'missing') . ', Email: ' . ($selectedAdviserEmail ?? 'missing')
                ], 422);
            }

            // Update application with selected adviser and approval status
            $application->update([
                'cd_approval_status' => 'approved',
                'cd_reviewed_at' => now(),
                'cd_reviewed_by' => session('user_name', 'Campus Director'),
                'final_status' => 'approved',
                'final_approved_at' => now(),
                'application_stage' => 'fully_approved',
                'cd_comments' => request()->input('comments') ?? $application->cd_comments,
                'internal_notes' => request()->input('final_approval_notes') ?? $application->internal_notes,
                'selected_adviser_index' => $selectedAdviserIndex,
                // Update adviser fields with selected adviser
                'adviser_name' => $selectedAdviserName,
                'adviser_email' => $selectedAdviserEmail,
                'adviser_department' => $selectedAdviserDept,
            ]);

            // Create adviser account and send credentials email
            $adviserAccountResult = ['success' => false, 'message' => 'Adviser account already exists'];
            
            if (!$application->adviser_account_created) {
                try {
                    $adviserService = new \App\Services\AdviserAccountService();
                    
                    // Get org_seq_id from request if available (passed from CD controller)
                    $orgSeqId = request()->input('org_seq_id');
                    
                    $adviserAccountResult = $adviserService->createAdviserAccount(
                        $selectedAdviserName,
                        $selectedAdviserEmail,
                        $selectedAdviserDept,
                        $application->abbreviation,
                        $application->organization_name,
                        $orgSeqId // Pass the org seq_id to link adviser to organization
                    );

                    if ($adviserAccountResult['success']) {
                        // Update application to mark adviser account as created
                        $application->update([
                            'adviser_account_created' => true,
                            'adviser_username' => $adviserAccountResult['username'],
                            'adviser_account_created_at' => now(),
                        ]);

                        Log::info('✓ Adviser account created successfully for Phase 2 approval', [
                            'application_id' => $applicationId,
                            'adviser_name' => $selectedAdviserName,
                            'adviser_email' => $selectedAdviserEmail,
                            'username' => $adviserAccountResult['username']
                        ]);
                    } else {
                        // Check if it's a duplicate email error
                        if (isset($adviserAccountResult['is_duplicate']) && $adviserAccountResult['is_duplicate']) {
                            Log::warning('⚠️  Adviser email is already in use by another user', [
                                'application_id' => $applicationId,
                                'adviser_email' => $selectedAdviserEmail,
                                'error' => $adviserAccountResult['message']
                            ]);
                            
                            // Don't fail the entire Phase 2 approval, but note the issue
                            $application->update([
                                'adviser_account_created' => false,
                                'internal_notes' => ($application->internal_notes ? $application->internal_notes . "\n\n" : '') . 
                                    "Note: Adviser account creation skipped - email {$selectedAdviserEmail} is already in use. Please create account manually with different email."
                            ]);
                        } else {
                            Log::warning('Failed to create adviser account during Phase 2 approval', [
                                'application_id' => $applicationId,
                                'error' => $adviserAccountResult['message']
                            ]);
                        }
                    }
                } catch (\Exception $e) {
                    Log::error('Error creating adviser account during Phase 2 approval: ' . $e->getMessage());
                    $adviserAccountResult = ['success' => false, 'message' => $e->getMessage()];
                }
            } else {
                $adviserAccountResult = ['success' => true, 'message' => 'Adviser account already exists', 'username' => $application->adviser_username];
                Log::info('Adviser account already created previously', [
                    'application_id' => $applicationId,
                    'username' => $application->adviser_username
                ]);
            }

            // Update OrgSync+ organization to full access
            $this->upgradeOrgSyncOrganizationAccess($application);

            // Ensure the organization_details record is active
            try {
                if (!empty($application->orgsync_organization_id) && DB::getSchemaBuilder()->hasTable('organization_details')) {
                    DB::table('organization_details')
                        ->where('orgs_details_id', $application->orgsync_organization_id)
                        ->update([
                            'orgs_status' => 1,
                            'orgs_updated_at' => now()
                        ]);
                }
            } catch (\Exception $e) {
                Log::warning('Failed to mark organization_details as active: ' . $e->getMessage());
            }

            // Get the actual reviewer name and role for Phase 2
            $currentUserRole = session('user_role');
            $currentUsername = session('username');
            $phase2Approver = strtolower($currentUserRole) === 'cd' ? 
                $currentUsername . ' (Campus Director)' : 
                (strtolower($currentUserRole) === 'sas' ? $currentUsername . ' (SAS Admin)' : 
                $currentUsername . ' (System)');

            // Log the action
            SystemLog::logActivity(
                // Determine readable user type
                strtolower(session('user_role')) === 'cd' ? 'Campus Director' : (strtolower(session('user_role')) === 'sas' ? 'SAS Admin' : session('user_role')),
                session('username') ?? 'system',
                session('user_role') ?? 'system',
                'cd_phase2_approval',
                "Phase 2: Final approval granted to {$application->organization_name} by {$phase2Approver} - Full OrgSync+ access",
                request()->ip(),
                request()->userAgent(),
                session()->all()
            );

            // Send notification emails
            $emailResults = [
                'adviser_email' => false,
                'adviser_email_status' => 'not_sent',
                'adviser_email_message' => '',
                'organization_email' => false
            ];
            
            // Email 1: Adviser credentials (check if actually sent during account creation)
            if ($adviserAccountResult['success']) {
                // Check if email was actually sent successfully
                if (isset($adviserAccountResult['email_sent']) && $adviserAccountResult['email_sent']) {
                    $emailResults['adviser_email'] = true;
                    $emailResults['adviser_email_status'] = isset($adviserAccountResult['is_existing']) ? 'resent_to_existing' : 'sent';
                    $emailResults['adviser_email_message'] = $adviserAccountResult['email_message'] ?? 'Email sent successfully';
                    Log::info('✉️ Adviser credentials email sent successfully to: ' . $selectedAdviserEmail);
                } else {
                    $emailResults['adviser_email'] = false;
                    $emailResults['adviser_email_status'] = 'account_created_email_failed';
                    $emailResults['adviser_email_message'] = $adviserAccountResult['email_message'] ?? 'Email sending failed';
                    Log::warning('✉️ Adviser account created but email failed to send to: ' . $selectedAdviserEmail . ' - ' . ($adviserAccountResult['email_message'] ?? 'Unknown error'));
                }
            } else {
                $emailResults['adviser_email_status'] = isset($adviserAccountResult['is_duplicate']) ? 'duplicate_email_error' : 'failed';
                $emailResults['adviser_email_message'] = $adviserAccountResult['message'] ?? 'Account creation failed';
                Log::warning('✉️ Adviser email not sent - ' . $adviserAccountResult['message']);
            }
            
            // Email 2: Organization full accreditation certificate
            try {
                $this->sendFullAccreditationEmail($application);
                $emailResults['organization_email'] = true;
                Log::info('✉️ Organization accreditation email sent to: ' . ($application->organization_email ?? $application->president_email));
            } catch (\Exception $e) {
                Log::error('Failed to send organization accreditation email: ' . $e->getMessage());
            }

            // Build success message
            $message = '🏆 Phase 2 Complete! Organization is now FULLY ACCREDITED with complete OrgSync+ access!';
            
            if ($emailResults['adviser_email'] && $emailResults['organization_email']) {
                $message .= ' Credentials sent to adviser and organization.';
            } elseif ($emailResults['adviser_email']) {
                $message .= ' Adviser credentials sent. Organization email may have failed.';
            } elseif ($emailResults['organization_email']) {
                if ($emailResults['adviser_email_status'] === 'duplicate_email_error') {
                    $message .= ' Organization accredited. Note: Adviser email is already in use - please create adviser account manually with a different email.';
                } elseif ($emailResults['adviser_email_status'] === 'account_created_email_failed') {
                    $message .= ' Organization accredited. Note: Adviser account created but email failed to send. Please check email configuration.';
                } else {
                    $message .= ' Organization accredited. Adviser email may have failed - check logs.';
                }
            } else {
                if ($emailResults['adviser_email_status'] === 'duplicate_email_error') {
                    $message .= ' Organization accredited. Note: Adviser email already in use by another user.';
                } elseif ($emailResults['adviser_email_status'] === 'account_created_email_failed') {
                    $message .= ' Organization accredited. Note: Adviser account created but email failed. Please check email configuration and resend credentials manually.';
                }
            }

            return response()->json([
                'success' => true,
                'message' => $message,
                'email_results' => $emailResults,
                'adviser_account' => [
                    'created' => $adviserAccountResult['success'],
                    'email_sent' => $adviserAccountResult['email_sent'] ?? false,
                    'username' => $adviserAccountResult['username'] ?? null
                ]
            ]);
        } catch (\Exception $e) {
            Log::error('Phase 2 final approval error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'An error occurred during Phase 2 approval: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Resend adviser credentials for an application (can be used if email failed)
     */
    public function resendAdviserCredentials($id)
    {
        $application = OrganizationApplication::findOrFail($id);

        $adviserName = $application->adviser_name ?? null;
        $adviserEmail = $application->adviser_email ?? null;
        $adviserDept = $application->adviser_department ?? null;

        if (empty($adviserEmail) || !filter_var($adviserEmail, FILTER_VALIDATE_EMAIL)) {
            return response()->json(['success' => false, 'message' => 'No valid adviser email on file.'], 400);
        }

        try {
            $service = new \App\Services\AdviserAccountService();
            $result = $service->createAdviserAccount($adviserName ?? 'Adviser', $adviserEmail, $adviserDept, $application->abbreviation ?? '', $application->organization_name ?? '', $application->orgsync_organization_id ?? null);

            if ($result['success']) {
                // Update application flags if needed
                $application->update([
                    'adviser_account_created' => true,
                    'adviser_username' => $result['username'] ?? $application->adviser_username,
                    'adviser_account_created_at' => now()
                ]);
            }

            return response()->json(['success' => $result['success'], 'message' => $result['message'], 'result' => $result]);
        } catch (\Exception $e) {
            Log::error('Failed to resend adviser credentials: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Failed to resend adviser credentials: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Generate the next organization ID
     */
    private function generateNextOrgsId()
    {
        // Get the maximum seq_id to ensure proper sequencing
        $maxSeqId = DB::table('organization')->max('seq_id');
        $nextSeqId = ($maxSeqId ?? 0) + 1;
        
        // Format as ORGS0001, ORGS0002, etc.
        return 'ORGS' . str_pad($nextSeqId, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Generate a unique username by checking for existing ones and adding numbers if needed
     */
    private function generateUniqueUsername($abbreviation)
    {
        $baseUsername = strtolower($abbreviation) . '.orgsync';
        
        // Check if username already exists
        $existingCount = DB::table('users')->where('username', $baseUsername)->count();
        
        if ($existingCount == 0) {
            return $baseUsername;
        }
        
        // If exists, try with numbers until we find a unique one
        $counter = 1;
        do {
            $testUsername = strtolower($abbreviation) . $counter . '.orgsync';
            $exists = DB::table('users')->where('username', $testUsername)->exists();
            $counter++;
        } while ($exists && $counter <= 100); // Safety limit
        
        return $testUsername;
    }

    /**
     * Create organization account in OrgSync+ database
     */
    private function createOrgSyncOrganizationAccount($application, $username, $password, $accessLevel = 'limited_access')
    {
        try {
            // Check if organization tables exist
            if (!DB::getSchemaBuilder()->hasTable('organization') || !DB::getSchemaBuilder()->hasTable('organization_details')) {
                Log::warning('Organization tables do not exist - simulating creation');
                return false;
            }

            // Generate identifiers and next sequence values
            $nextOrgsId = $this->generateNextOrgsId();
            $nextDetailsId = 'ORGSDET' . str_pad(substr($nextOrgsId, 4), 4, '0', STR_PAD_LEFT);

            $maxSeqId = DB::table('organizations')->max('seq_id');
            $nextSeqId = ($maxSeqId ?? 0) + 1;

            $maxDetailsSeqId = DB::table('organization_details')->max('seq_id');
            $nextDetailsSeqId = ($maxDetailsSeqId ?? 0) + 1;

            return DB::transaction(function () use ($application, $username, $password, $accessLevel, $nextOrgsId, $nextDetailsId, $nextSeqId, $nextDetailsSeqId) {
                // Generate unique user_id first, before creating organization
                $userId = 'USR_' . strtoupper(substr(md5($username . time()), 0, 8));
                
                // Ensure user_id is unique
                while (DB::table('users')->where('user_id', $userId)->exists()) {
                    $userId = 'USR_' . strtoupper(substr(md5($username . time() . rand()), 0, 8));
                }

                // MySQL schema has circular FKs between organization and organization_details.
                // Temporarily disable FK checks to seed both rows atomically, then re-enable.
                DB::statement('SET FOREIGN_KEY_CHECKS=0');

                try {
                    // Check if user with this email already exists
                    $userEmail = $application->organization_email ?: $application->president_email ?: 'org@example.com';
                    $existingUser = DB::table('users')->where('user_email', $userEmail)->first();
                    
                    if ($existingUser) {
                        // User already exists - update it instead of creating new
                        $userId = $existingUser->user_id;
                        DB::table('users')->where('user_id', $userId)->update([
                            'orgs_id' => $nextOrgsId,
                            'complete_name' => $application->organization_name,
                            'username' => $username,
                            'user_password' => bcrypt($password),
                            'user_role' => $accessLevel === 'limited_access' ? 'organization_limited' : 'organization_full',
                            'account_status' => 'active',
                            'must_change_password' => true,
                            'user_updated_at' => now(),
                        ]);
                        Log::info("Updated existing User account: {$username} (User ID: {$userId}, Email: {$userEmail})");
                    } else {
                        // Create user account FIRST so we have a valid user_id for the organization
                        $userData = [
                            'user_id' => $userId,
                            'orgs_id' => $nextOrgsId,
                            'complete_name' => $application->organization_name,
                            'username' => $username,
                            'user_email' => $userEmail,
                            'user_password' => bcrypt($password),
                            'user_role' => $accessLevel === 'limited_access' ? 'organization_limited' : 'organization_full',
                            'account_status' => 'active',
                            'must_change_password' => true,
                            'user_created_at' => now(),
                            'user_updated_at' => now(),
                        ];

                        if (DB::getSchemaBuilder()->hasTable('users')) {
                            DB::table('users')->insert($userData);
                            Log::info("Created User account first: {$username} (User ID: {$userId})");
                        }
                    }

                    // Check if organization with this name already exists
                    $existingOrg = DB::table('organizations')
                        ->where('orgs_name', $application->organization_name)
                        ->first();
                    
                    if ($existingOrg) {
                        // Organization already exists - update user reference and return existing ID
                        DB::table('users')->where('user_id', $userId)->update([
                            'orgs_id' => $existingOrg->orgs_id,
                        ]);
                        Log::info("Organization already exists, reusing: {$existingOrg->orgs_id} for {$application->organization_name}");
                        DB::statement('SET FOREIGN_KEY_CHECKS=1');
                        return $existingOrg->orgs_id;
                    }

                    // Insert organization_details
                    // Map college abbreviation to full name (ENUM values)
                    $collegeMapping = [
                        'COE' => 'College of Education',
                        'CE' => 'College of Engineering',
                        'COT' => 'College of Technology',
                        'CME' => 'College of Management and Entrepreneurship',
                        'CICT' => 'College of Information and Communications Technology',
                        'CAS' => 'College of Arts and Sciences',
                        'UNIFIED' => 'Unified',
                    ];
                    
                    // Map organization type to proper ENUM value (case-sensitive)
                    $typeMapping = [
                        'departmental' => 'Departmental',
                        'unified' => 'Unified',
                    ];
                    
                    $rawCollege = strtoupper(trim($application->organization_college ?? ''));
                    $rawType = strtolower(trim($application->organization_type ?? ''));
                    
                    $mappedCollege = $collegeMapping[$rawCollege] ?? 'College of Technology';
                    $mappedType = $typeMapping[$rawType] ?? 'Departmental';
                    
                    // Check if organization_details already exists for this org
                    $existingDetails = DB::table('organization_details')
                        ->where('orgs_name', $application->organization_name)
                        ->first();
                    
                    if (!$existingDetails) {
                        $detailsData = [
                            'orgs_details_id' => $nextDetailsId,
                            'seq_id' => $nextDetailsSeqId,
                            'orgs_id' => $nextOrgsId,
                            'stud_id_number' => $application->student_id_number ?: '000000',
                            'orgs_name' => $application->organization_name ?: 'New Organization',
                            'orgs_type' => $mappedType,
                            'orgs_college' => $mappedCollege,
                            'orgs_status' => 1,
                            'orgs_founded_year' => now()->format('Y-m-d'),
                            'orgs_description' => substr($application->organization_description ?: '', 0, 100),
                            'orgs_created_at' => now()->format('Y-m-d'),
                            'orgs_updated_at' => now()->format('Y-m-d'),
                        ];
                        DB::table('organization_details')->insert($detailsData);
                    } else {
                        $nextDetailsId = $existingDetails->orgs_details_id;
                        $nextOrgsId = $existingDetails->orgs_id;
                    }

                    // Insert organization with the valid user_id we just created (only if not exists)
                    $existingOrgCheck = DB::table('organizations')->where('orgs_id', $nextOrgsId)->exists();
                    if (!$existingOrgCheck) {
                        $organizationData = [
                            'orgs_id' => $nextOrgsId,
                            'seq_id' => $nextSeqId,
                            'user_id' => $userId,
                            'orgs_details_id' => $nextDetailsId,
                            'orgs_name' => $application->organization_name ?: 'New Organization',
                            'orgs_logo' => null,
                            'orgs_status' => 1,
                            'orgs_created_at' => now()->format('Y-m-d'),
                            'orgs_updated_at' => now()->format('Y-m-d'),
                        ];
                        DB::table('organizations')->insert($organizationData);
                        Log::info("Created organization and organization_details records: {$application->organization_name} (IDs: {$nextOrgsId}, {$nextDetailsId}, User: {$userId})");
                    } else {
                        // Update existing organization with new user_id
                        DB::table('organizations')->where('orgs_id', $nextOrgsId)->update([
                            'user_id' => $userId,
                            'orgs_updated_at' => now()->format('Y-m-d'),
                        ]);
                        Log::info("Updated existing organization: {$application->organization_name} (ID: {$nextOrgsId}, User: {$userId})");
                    }
                } finally {
                    DB::statement('SET FOREIGN_KEY_CHECKS=1');
                }

                return $nextOrgsId;
            });

        } catch (\Exception $e) {
            Log::error('Failed to create OrgSync+ organization account: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());
            return false;
        }
    }

    /**
     * Create User account for login authentication
     */
    private function createUserAccount($application, $username, $password, $orgsyncId, $accessLevel)
    {
        try {
            // Generate unique user_id
            $userId = 'USR_' . strtoupper(substr(md5($username . time()), 0, 8));
            
            // Ensure user_id is unique
            while (DB::table('users')->where('user_id', $userId)->exists()) {
                $userId = 'USR_' . strtoupper(substr(md5($username . time() . rand()), 0, 8));
            }

            // Prepare user data (matching the actual migration structure)
            $userData = [
                'user_id' => $userId,
                'orgs_id' => $orgsyncId,
                'complete_name' => $application->organization_name,
                'username' => $username,
                'user_email' => $application->organization_email ?: $application->president_email ?: 'org@example.com',
                'user_password' => bcrypt($password),
                'user_role' => $accessLevel === 'limited_access' ? 'organization_limited' : 'organization_full',
                'user_created_at' => now(),
                'user_updated_at' => now(),
            ];

            // Create user account
            if (DB::getSchemaBuilder()->hasTable('users')) {
                DB::table('users')->insert($userData);
                Log::info("Created User account for login: {$username} (User ID: {$userId})");
            } else {
                Log::warning('Users table does not exist - cannot create login account');
            }

        } catch (\Exception $e) {
            Log::error('Failed to create User account: ' . $e->getMessage(), [
                'username' => $username,
                'organization' => $application->organization_name,
                'error_trace' => $e->getTraceAsString()
            ]);
            
            // Don't throw exception to prevent blocking the approval process
        }
    }

    /**
     * Upgrade organization to full access in OrgSync+ database
     * Now using organization_details table instead of organization table
     */
    private function upgradeOrgSyncOrganizationAccess($application)
    {
        try {
            // Check if organization_details table exists
            if (!DB::getSchemaBuilder()->hasTable('organization_details')) {
                Log::warning('organization_details table does not exist - simulating upgrade');
                return true; // Simulate success for development
            }

            // Check if we have a valid OrgSync ID
            if (!$application->orgsync_organization_id || empty($application->orgsync_organization_id)) {
                Log::error("No OrgSync organization ID found for: {$application->organization_name}. Organization should have been created in Phase 1.");
                return false;
            }

            // Check if organization_details record exists
            $existingOrg = DB::table('organization_details')
                ->where('orgs_details_id', $application->orgsync_organization_id)
                ->first();

            if (!$existingOrg) {
                Log::error("Organization details record not found (ID: {$application->orgsync_organization_id}) for: {$application->organization_name}. This should not happen.");
                return false;
            }

            // Update existing organization_details status to full access
            $updated = DB::table('organization_details')
                ->where('orgs_details_id', $application->orgsync_organization_id)
                ->update([
                    'orgs_status' => 1,
                    'orgs_updated_at' => now(),
                ]);

            if ($updated > 0) {
                Log::info("Upgraded OrgSync+ organization to full access: {$application->organization_name} (ID: {$application->orgsync_organization_id})");
                
                // Also upgrade the user account to full access
                $this->upgradeUserAccountAccess($application);
                
                return true;
            } else {
                Log::warning("No organization_details found with ID {$application->orgsync_organization_id} for: {$application->organization_name}");
                return false;
            }
            
        } catch (\Exception $e) {
            Log::error('Failed to upgrade OrgSync+ organization access: ' . $e->getMessage());
            Log::error('Application ID: ' . $application->id . ', OrgSync ID: ' . $application->orgsync_organization_id);
            return false;
        }
    }

    /**
     * Upgrade user account to full access
     */
    private function upgradeUserAccountAccess($application)
    {
        try {
            // Find the user account by organization ID or username
            if (DB::getSchemaBuilder()->hasTable('users')) {
                // Try to find by orgs_id first, then by username
                $userUpdated = DB::table('users')
                    ->where(function($query) use ($application) {
                        $query->where('orgs_id', $application->orgsync_organization_id);
                        if (!empty($application->username)) {
                            $query->orWhere('username', $application->username);
                        }
                    })
                    ->update([
                        'user_role' => 'organization_full',
                        'user_updated_at' => now(),
                    ]);

                if ($userUpdated > 0) {
                    Log::info("Upgraded User account to full access for: {$application->organization_name} (Updated {$userUpdated} accounts)");
                } else {
                    Log::warning("No user account found to upgrade for organization ID: {$application->orgsync_organization_id} or username: {$application->username}");
                }
            } else {
                Log::warning('Users table does not exist - cannot upgrade user account');
            }
            
        } catch (\Exception $e) {
            Log::error('Failed to upgrade user account access: ' . $e->getMessage(), [
                'organization' => $application->organization_name,
                'orgsync_id' => $application->orgsync_organization_id,
                'username' => $application->username
            ]);
        }
    }

    /**
     * Send OrgSync+ credentials email for limited access
     */
    private function sendOrgSyncCredentialsEmail($application, $username, $password)
    {
        try {
            // Prepare credentials array
            $credentials = [
                'username' => $username,
                'password' => $password,
                'access_level' => 'limited_access'
            ];

            // Determine recipient email (prioritize organization email, fallback to president email)
            $recipientEmail = $application->organization_email ?: 
                             $application->president_email ?: 
                             $application->email_address;

            if (!$recipientEmail) {
                throw new \Exception('No valid email address found for organization');
            }

            // Login URL for OrgSync+ system
            $loginUrl = config('app.url') . '/login';

            try {
                // Use the Phase 1 specific mailable class
                $mailable = new \App\Mail\Phase1ApprovalMail(
                    $application, 
                    $credentials, 
                    $loginUrl, 
                    $recipientEmail
                );

                // Send to primary recipient
                Mail::to($recipientEmail)->send($mailable);

                // Also send copy to president if different email
                if ($application->president_email && 
                    $application->president_email !== $recipientEmail &&
                    strtolower(trim($application->president_email)) !== strtolower(trim($recipientEmail))) {
                    Mail::to($application->president_email)->send($mailable);
                }

            } catch (\Exception $mailableError) {
                // Fallback to simple raw email if mailable fails
                Log::warning('Mailable failed, using fallback email method: ' . $mailableError->getMessage());
                
                $subject = 'Phase 1 Approval - OrgSync+ Limited Access Credentials';
                $message = "Dear {$application->organization_name},\n\n";
                $message .= "We would like to inform you that {$application->organization_name} passed the Phase 1: Initial application for the accreditation.\n\n";
                $message .= "Below is your login credentials for the OrgSync+ System:\n\n";
                $message .= "Username: {$username}\n";
                $message .= "Password: {$password}\n\n";
                $message .= "NOTE: Upon logging in to the system, please change your desired password. Your access to the system is LIMITED wherein you can track realtime process of your organization application for accreditation.\n\n";
                $message .= "If you have other concerns, kindly message us at https://www.facebook.com/CTUSAO or email us at sao@ctu.edu.ph\n\n";
                $message .= "Thank you.";

                // Send fallback email
                Mail::raw($message, function ($mail) use ($recipientEmail, $subject) {
                    $mail->to($recipientEmail)
                         ->subject($subject)
                         ->from(config('mail.from.address'), config('mail.from.name'));
                });

                // Also send copy to president if different email
                if ($application->president_email && 
                    $application->president_email !== $recipientEmail &&
                    strtolower(trim($application->president_email)) !== strtolower(trim($recipientEmail))) {
                    Mail::raw($message, function ($mail) use ($application, $subject) {
                        $mail->to($application->president_email)
                             ->subject($subject)
                             ->from(config('mail.from.address'), config('mail.from.name'));
                    });
                }
            }

            Log::info("Phase 1 credentials email sent successfully", [
                'organization' => $application->organization_name,
                'recipient' => $recipientEmail,
                'username' => $username,
                'access_level' => 'limited_access'
            ]);

            return true;

        } catch (\Exception $e) {
            Log::error('Failed to send OrgSync+ credentials email: ' . $e->getMessage(), [
                'organization' => $application->organization_name,
                'recipient_email' => $recipientEmail ?? 'unknown',
                'error_trace' => $e->getTraceAsString()
            ]);
            
            // Don't throw exception to prevent blocking the approval process
            // Just log the error and continue
            return false;
        }
    }

    /**
     * Send SAS approval notification email to organization
     * This notifies the organization that their application has been approved by SAS
     * and is now forwarded to the Campus Director for final approval.
     * Note: No OrgSync+ credentials are sent at this stage - organization can only track
     * progress in the Accreditation Portal until CD approval.
     * 
     * @param OrganizationApplication $application
     * @return bool
     */
    private function sendSASApprovalNotificationEmail($application)
    {
        try {
            // Determine recipient email (prioritize organization email, fallback to president email)
            $recipientEmail = $application->organization_email ?: 
                             $application->president_email ?: 
                             $application->email_address;

            if (!$recipientEmail) {
                throw new \Exception('No valid email address found for organization');
            }

            $organizationName = $application->organization_name;
            $abbreviation = $application->abbreviation ?? '';
            $accreditationPortalUrl = env('ACCREDITATION_PORTAL_URL', 'http://localhost:8001');

            // Email subject
            $subject = "Application Update: SAS Approval Completed - {$organizationName}";

            // Email body
            $emailBody = "
            <html>
            <head>
                <style>
                    body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                    .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                    .header { background-color: #1a5f7a; color: white; padding: 20px; text-align: center; }
                    .content { padding: 20px; background-color: #f9f9f9; }
                    .highlight { background-color: #e8f5e9; padding: 15px; border-left: 4px solid #4caf50; margin: 15px 0; }
                    .info-box { background-color: #fff3e0; padding: 15px; border-left: 4px solid #ff9800; margin: 15px 0; }
                    .footer { padding: 15px; text-align: center; font-size: 12px; color: #666; }
                    .btn { display: inline-block; padding: 12px 24px; background-color: #1a5f7a; color: white; text-decoration: none; border-radius: 5px; margin-top: 15px; }
                </style>
            </head>
            <body>
                <div class='container'>
                    <div class='header'>
                        <h2>Application Progress Update</h2>
                    </div>
                    <div class='content'>
                        <p>Dear <strong>{$organizationName}" . ($abbreviation ? " ({$abbreviation})" : "") . "</strong>,</p>
                        
                        <div class='highlight'>
                            <p><strong>Great news!</strong> Your organization's accreditation application has been <strong>approved by the Student Affairs and Services (SAS)</strong> department.</p>
                        </div>
                        
                        <p>Your application has now been forwarded to the <strong>Campus Director</strong> for final review and approval.</p>
                        
                        <div class='info-box'>
                            <p><strong>What happens next?</strong></p>
                            <ul>
                                <li>The Campus Director will review your application</li>
                                <li>You will receive another notification once the final decision is made</li>
                                <li>If approved, you will receive your OrgSync+ login credentials</li>
                            </ul>
                        </div>
                        
                        <p><strong>Track Your Application Status</strong></p>
                        <p>You can monitor your application progress in real-time by logging into the Accreditation Portal:</p>
                        
                        <p style='text-align: center;'>
                            <a href='{$accreditationPortalUrl}' class='btn'>Track Application Status</a>
                        </p>
                        
                        <p>Thank you for your patience during this process.</p>
                        
                        <p>Best regards,<br>
                        <strong>Student Affairs and Services</strong><br>
                        Accreditation Management System</p>
                    </div>
                    <div class='footer'>
                        <p>This is an automated message. Please do not reply directly to this email.</p>
                    </div>
                </div>
            </body>
            </html>
            ";

            // Send the email
            Mail::send([], [], function($message) use ($recipientEmail, $subject, $emailBody, $organizationName) {
                $message->to($recipientEmail)
                        ->subject($subject)
                        ->html($emailBody);
            });

            // Also send copy to president if different email
            if ($application->president_email && 
                $application->president_email !== $recipientEmail &&
                strtolower(trim($application->president_email)) !== strtolower(trim($recipientEmail))) {
                
                Mail::send([], [], function($message) use ($application, $subject, $emailBody) {
                    $message->to($application->president_email)
                            ->subject($subject)
                            ->html($emailBody);
                });
            }

            Log::info("SAS approval notification email sent successfully", [
                'organization' => $organizationName,
                'recipient' => $recipientEmail,
                'application_id' => $application->id
            ]);

            return true;

        } catch (\Exception $e) {
            Log::error('Failed to send SAS approval notification email: ' . $e->getMessage(), [
                'organization' => $application->organization_name ?? 'Unknown',
                'recipient_email' => $recipientEmail ?? 'unknown',
                'application_id' => $application->id ?? 'unknown',
                'error_trace' => $e->getTraceAsString()
            ]);
            
            // Don't throw exception to prevent blocking the approval process
            return false;
        }
    }

    /**
     * Send full accreditation email for Phase 2 completion
     */
    private function sendFullAccreditationEmail($application)
    {
        try {
            // Determine recipient email (prioritize organization email, fallback to president email)
            $recipientEmail = $application->organization_email ?: 
                             $application->president_email ?: 
                             $application->email_address;

            if (!$recipientEmail) {
                throw new \Exception('No valid email address found for organization');
            }

            // Send email using the new Phase 2 email template
            $phase2Mail = new \App\Mail\Phase2ApprovalMail($application, $recipientEmail);
            Mail::to($recipientEmail)->send($phase2Mail);

            // Also send copy to president if different email
            if ($application->president_email && 
                $application->president_email !== $recipientEmail &&
                strtolower(trim($application->president_email)) !== strtolower(trim($recipientEmail))) {
                $phase2MailPresident = new \App\Mail\Phase2ApprovalMail($application, $application->president_email);
                Mail::to($application->president_email)->send($phase2MailPresident);
            }

            Log::info("Phase 2 full accreditation email sent successfully", [
                'organization' => $application->organization_name,
                'recipient' => $recipientEmail,
                'phase' => 'Phase 2 Complete'
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to send full accreditation email: ' . $e->getMessage(), [
                'organization' => $application->organization_name,
                'recipient_email' => $recipientEmail ?? 'unknown',
                'error_trace' => $e->getTraceAsString()
            ]);
            
            // Don't throw exception to prevent blocking the approval process
            // Just log the error and continue
        }
    }

    /**
     * Export selected applications to Excel/CSV
     */
    public function exportApplications(Request $request)
    {
        // Check authentication
        if ($authCheck = $this->checkSasAuth()) {
            return response()->json(['error' => 'Unauthorized access.'], 401);
        }

        try {
            $applicationIds = $request->input('application_ids', []);
            $exportType = $request->input('export_type', 'selected');
            
            if (empty($applicationIds)) {
                return response()->json([
                    'success' => false,
                    'message' => 'No applications selected for export.'
                ], 400);
            }

            // Fetch applications data
            $applications = OrganizationApplication::whereIn('id', $applicationIds)
                ->select([
                    'id',
                    'organization_name',
                    'abbreviation', 
                    'organization_type',
                    'organization_email',
                    'president_name',
                    'president_email',
                    'degree_program',
                    'contact_number',
                    'sas_approval_status',
                    'cd_approval_status',
                    'created_at',
                    'updated_at'
                ])
                ->get();

            if ($applications->isEmpty()) {
                return response()->json([
                    'success' => false,
                    'message' => 'No applications found for the selected IDs.'
                ], 404);
            }

            // Generate CSV content
            $filename = 'organization_applications_' . date('Y-m-d_H-i-s') . '.csv';
            $headers = [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => 'attachment; filename="' . $filename . '"',
                'Cache-Control' => 'no-cache, must-revalidate'
            ];

            $callback = function() use ($applications) {
                $file = fopen('php://output', 'w');
                
                // CSV headers
                fputcsv($file, [
                    'ID',
                    'Organization Name', 
                    'Abbreviation',
                    'Type',
                    'Email',
                    'President Name',
                    'President Email',
                    'Degree Program',
                    'Contact Number',
                    'SAS Status',
                    'CD Status',
                    'Submitted Date',
                    'Last Updated'
                ]);

                // CSV data
                foreach ($applications as $app) {
                    fputcsv($file, [
                        $app->id,
                        $app->organization_name,
                        $app->abbreviation,
                        $app->organization_type,
                        $app->organization_email,
                        $app->president_name,
                        $app->president_email,
                        $app->degree_program,
                        $app->contact_number,
                        $app->sas_approval_status ?? 'pending',
                        $app->cd_approval_status ?? 'pending', 
                        $app->created_at ? $app->created_at->format('Y-m-d H:i:s') : '',
                        $app->updated_at ? $app->updated_at->format('Y-m-d H:i:s') : ''
                    ]);
                }

                fclose($file);
            };

            // Log the export action
            Log::info('Applications exported', [
                'user_id' => session('user_id'),
                'username' => session('username'),
                'export_count' => $applications->count(),
                'application_ids' => $applicationIds,
                'export_type' => $exportType
            ]);

            return response()->stream($callback, 200, $headers);

        } catch (\Exception $e) {
            Log::error('Export error: ' . $e->getMessage(), [
                'user_id' => session('user_id'),
                'request_data' => $request->all(),
                'error_trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Export failed: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Generate a temporary password for OrgSync+ account
     */
    private function generateTemporaryPassword($length = 12)
    {
        $uppercase = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $lowercase = 'abcdefghijklmnopqrstuvwxyz';
        $numbers = '0123456789';
        $special = '!@#$%^&*';
        
        $all = $uppercase . $lowercase . $numbers . $special;
        $password = '';
        
        // Ensure at least one character from each category
        $password .= $uppercase[random_int(0, strlen($uppercase) - 1)];
        $password .= $lowercase[random_int(0, strlen($lowercase) - 1)];
        $password .= $numbers[random_int(0, strlen($numbers) - 1)];
        $password .= $special[random_int(0, strlen($special) - 1)];
        
        // Fill remaining length with random characters
        for ($i = 4; $i < $length; $i++) {
            $password .= $all[random_int(0, strlen($all) - 1)];
        }
        
        // Shuffle the password
        $password = str_shuffle($password);
        
        return $password;
    }
}