<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SomeController;

use App\Http\Controllers\SasApprovalsController;
use App\Http\Controllers\CdApprovalsController;
use App\Http\Controllers\CollegeDeanController;
use App\Http\Controllers\DataReflectionController;
use App\Http\Controllers\TestOtpController;
use App\Http\Controllers\AccountPortalController;
use App\Http\Controllers\UserPasswordController;
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\SasAnnouncementController;
use Illuminate\Support\Facades\Mail;

// QR code for organization portal
// QR code for organization portal

// Public Event Attendance Routes (accessed via QR code - no auth required)
Route::get('/event-attendance/{eventId}', [App\Http\Controllers\ApprovedEventsController::class, 'attendanceForm'])
    ->name('event-attendance.form');
Route::post('/event-attendance/{eventId}', [App\Http\Controllers\ApprovedEventsController::class, 'recordAttendance'])
    ->name('event-attendance.record');
Route::post('/event-attendance/{eventId}/rating', [App\Http\Controllers\ApprovedEventsController::class, 'submitRating'])
    ->name('event-attendance.rating');

// Public maintenance status check (for AJAX calls)
Route::get('/api/maintenance/status', function () {
    try {
        return response()->json([
            'maintenance_mode' => \App\Models\SystemSetting::isMaintenanceMode(),
            'maintenance_message' => \App\Models\SystemSetting::getMaintenanceMessage()
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'maintenance_mode' => false,
            'maintenance_message' => ''
        ]);
    }
});

// IT Admin Portal API Routes (for external IT Admin Portal authentication)
Route::prefix('api/it-admin')->group(function () {
    Route::post('/authenticate', [AuthController::class, 'apiAuthenticate']);
    Route::get('/health', [AuthController::class, 'apiHealth']);
});

// API Health check endpoint
Route::get('/api/health', [AuthController::class, 'apiHealth']);

// Home route - show student portal as the public landing page (no redirect)
Route::get('/', [App\Http\Controllers\StudentPortalController::class, 'index'])->name('home');

// Authentication routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/forgot-password', [AuthController::class, 'forgotPassword'])->name('forgot-password');

// Test CSRF page (for debugging 419 errors)
Route::get('/test-csrf', function () {
    return view('test-csrf');
})->name('test.csrf');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Debug route - REMOVE IN PRODUCTION
Route::get('/debug-session', function () {
    $sessionOrgId = session('organization_id');
    $allOrgs = \App\Models\OrganizationApplication::select('id', 'organization_name')->get();
    $matchingOrg = \App\Models\OrganizationApplication::where('id', $sessionOrgId)->first();
    
    return [
        'session_org_id' => $sessionOrgId,
        'session_org_name' => session('organization_name'),
        'org_exists_in_db' => $matchingOrg ? 'YES' : 'NO',
        'all_orgs' => $allOrgs,
        'fix_available' => $allOrgs->isNotEmpty(),
    ];
});

Route::get('/fix-session', function () {
    $firstOrg = \App\Models\OrganizationApplication::first();
    if ($firstOrg) {
        session(['organization_id' => $firstOrg->id]);
        return ['success' => true, 'new_org_id' => $firstOrg->id, 'message' => 'Session updated! Try creating event again.'];
    }
    return ['success' => false, 'message' => 'No organizations found in database'];
});

// Temporary stub for pending approvals (until SasAdminUserController is implemented)
Route::middleware(['web'])->prefix('admin')->group(function () {
    Route::get('/pending-approvals/{userId}', function ($userId) {
        return response()->json([
            'success' => false,
            'message' => 'User approval details not yet implemented'
        ]);
    });
});

// CSRF token refresh route
Route::get('/csrf-token', function () {
    return response()->json(['csrf_token' => csrf_token()]);
});

// Route to serve organization images from accreditation portal
Route::get('/org-image/{filename}', function ($filename) {
    // Search for the file in accreditation portal's uploads directory
    $basePath = base_path('../accreditation-portal-laravel/public/uploads');
    
    // Search recursively for the file
    $iterator = new \RecursiveIteratorIterator(
        new \RecursiveDirectoryIterator($basePath, \RecursiveDirectoryIterator::SKIP_DOTS),
        \RecursiveIteratorIterator::LEAVES_ONLY
    );
    
    foreach ($iterator as $file) {
        if ($file->getFilename() === $filename) {
            $path = $file->getPathname();
            $mimeType = mime_content_type($path);
            return response()->file($path, ['Content-Type' => $mimeType]);
        }
    }
    
    // Return a placeholder or 404
    return response()->json(['error' => 'Image not found'], 404);
})->where('filename', '.*');

// Enhanced CSRF token refresh route (for logout functionality)
Route::get('/refresh-csrf', function () {
    return response()->json(['token' => csrf_token()]);
});

// OTP verification routes removed

// Test OTP routes (development only)
Route::get('/test/otp/generate', [TestOtpController::class, 'testOtp'])->name('test.otp.generate');
Route::post('/test/otp/verify', [TestOtpController::class, 'testVerify'])->name('test.otp.verify');
Route::get('/test/otp/recent', [TestOtpController::class, 'getRecentOtps'])->name('test.otp.recent');

// SAS Approvals routes (protected by middleware)
Route::middleware(['web'])->prefix('sas/approvals')->name('sas.approvals.')->group(function () {
    Route::get('/', [SasApprovalsController::class, 'index'])->name('index');
    Route::get('/data', [SasApprovalsController::class, 'getApplicationsData'])->name('data');
    Route::get('/statistics', [SasApprovalsController::class, 'getStatistics'])->name('statistics');
    Route::post('/export', [SasApprovalsController::class, 'exportApplications'])->name('export');
    Route::get('/{id}/details', [SasApprovalsController::class, 'getDetails'])->name('details');
    Route::get('/{id}', [SasApprovalsController::class, 'show'])->name('show');
    Route::post('/{id}/approve', [SasApprovalsController::class, 'approve'])->name('approve');
    Route::post('/{id}/reject', [SasApprovalsController::class, 'reject'])->name('reject');
    Route::post('/{id}/priority', [SasApprovalsController::class, 'updatePriority'])->name('priority');
    Route::post('/{id}/notes', [SasApprovalsController::class, 'addNotes'])->name('notes');
    Route::post('/{id}/document-status', [SasApprovalsController::class, 'updateDocumentStatus'])->name('document-status');
    // Resend adviser credentials - tries to (re)create account or resend credentials if adviser exists
    Route::post('/{id}/resend-adviser', [SasApprovalsController::class, 'resendAdviserCredentials'])->name('resend-adviser');
    Route::get('/{id}/download/{documentType}', [SasApprovalsController::class, 'downloadDocument'])->name('download');
    // Download officer-specific files (COR and signature) by officer index
    Route::get('/{id}/download/officer/{index}/{fileType}', [SasApprovalsController::class, 'downloadOfficerDocument'])->name('download.officer');
});

// SAS Event Request Management routes
Route::middleware(['web'])->prefix('sas/api')->group(function () {
    Route::get('/event-requests', [App\Http\Controllers\SasEventRequestController::class, 'index']);
    Route::get('/events/{id}', [App\Http\Controllers\SasEventRequestController::class, 'show']);
    Route::post('/events/{id}/approve', [App\Http\Controllers\SasEventRequestController::class, 'approve']);
    Route::post('/events/{id}/reject', [App\Http\Controllers\SasEventRequestController::class, 'reject']);
});

// SAS Announcement Management routes (protected by middleware)
Route::middleware(['web'])->prefix('sas/announcements')->name('sas.announcements.')->group(function () {
    Route::get('/', [SasAnnouncementController::class, 'index'])->name('index');
    Route::get('/data', [SasAnnouncementController::class, 'getData'])->name('data');
    Route::get('/statistics', [SasAnnouncementController::class, 'getStatistics'])->name('statistics');
    Route::get('/archived', [SasAnnouncementController::class, 'archivedIndex'])->name('archived');
    Route::post('/archive-expired', [SasAnnouncementController::class, 'archiveExpired'])->name('archive-expired');
    
    // Draft routes - must be before /{id} routes
    Route::get('/drafts', [SasAnnouncementController::class, 'draftsIndex'])->name('drafts');
    Route::get('/drafts/data', [SasAnnouncementController::class, 'getDraftsData'])->name('drafts.data');
    Route::get('/drafts/{id}', [SasAnnouncementController::class, 'showDraft'])->name('drafts.show');
    Route::post('/drafts/{id}/publish', [SasAnnouncementController::class, 'publishDraft'])->name('drafts.publish');
    Route::delete('/drafts/{id}', [SasAnnouncementController::class, 'deleteDraft'])->name('drafts.delete');
    
    // User API routes - must be before /{id} routes  
    Route::get('/user/{userId}/list', [SasAnnouncementController::class, 'announcementsForUser'])->name('user.list');
    
    // General announcement routes with {id} parameter - must be last
    Route::post('/', [SasAnnouncementController::class, 'store'])->name('store');
    Route::get('/{id}', [SasAnnouncementController::class, 'show'])->name('show');
    Route::put('/{id}', [SasAnnouncementController::class, 'update'])->name('update');
    Route::delete('/{id}', [SasAnnouncementController::class, 'destroy'])->name('destroy');
    Route::post('/{id}/toggle-status', [SasAnnouncementController::class, 'toggleStatus'])->name('toggle-status');
    Route::post('/{id}/archive', [SasAnnouncementController::class, 'archive'])->name('archive');
    Route::post('/{id}/restore', [SasAnnouncementController::class, 'restore'])->name('restore');
    Route::post('/{id}/view', [SasAnnouncementController::class, 'markViewed'])->name('view');
});

// Notification routes - Updated with unified NotificationController
Route::middleware(['web'])->prefix('notifications')->name('notifications.')->group(function () {
    // Main notifications page - "See all notifications"
    Route::get('/all', [App\Http\Controllers\NotificationController::class, 'index'])->name('page');
    Route::get('/list', [App\Http\Controllers\NotificationController::class, 'getAllNotifications'])->name('list');
    
    // API endpoints
    Route::get('/', [App\Http\Controllers\NotificationController::class, 'getUserNotifications'])->name('index');
    Route::post('/mark-read', [App\Http\Controllers\NotificationController::class, 'markAsRead'])->name('mark-read');
    Route::post('/mark-all-read', [App\Http\Controllers\NotificationController::class, 'markAllAsRead'])->name('mark-all-read');
    Route::get('/counts', [App\Http\Controllers\NotificationController::class, 'getCounts'])->name('counts');
    // Legacy routes for compatibility
    Route::get('/count/{userId}', [SasAnnouncementController::class, 'getNotificationCount'])->name('count');
    Route::post('/read/{notificationId}', [SasAnnouncementController::class, 'markAsRead'])->name('read');
    Route::get('/user/{userId}', [SasAnnouncementController::class, 'getUserNotifications'])->name('user');
});

// Cross-system SAS and CD approval routes
Route::middleware(['web'])->prefix('admin/applications')->group(function () {
    Route::post('/{id}/approve-orgsync', [SasApprovalsController::class, 'approveOrganizationForOrgSync'])->name('admin.application.approve.orgsync');
    Route::post('/{id}/recommend-approval', [SasApprovalsController::class, 'recommendApproval'])->name('admin.application.recommend.approval');
    Route::post('/{id}/final-approve', [SasApprovalsController::class, 'finalApproveOrganization'])->name('admin.application.final.approve');
});

// College Dean Invitation routes (SAS Admin)
Route::middleware(['web'])->prefix('sas/college-dean')->group(function () {
    Route::post('/generate-invitation', [CollegeDeanController::class, 'generateInvitation'])->name('sas.college-dean.generate-invitation');
    Route::get('/list', [CollegeDeanController::class, 'list'])->name('sas.college-dean.list');
    Route::post('/revoke-invitation/{token}', [CollegeDeanController::class, 'revokeInvitation'])->name('sas.college-dean.revoke-invitation');
});

// College Dean Invitation acceptance (Public)
Route::get('/college-dean/invitation/{token}', [CollegeDeanController::class, 'showInvitation'])->name('college-dean.invitation');
Route::post('/college-dean/invitation/{token}/accept', [CollegeDeanController::class, 'acceptInvitation'])->name('college-dean.accept-invitation');

// Campus Director Approvals routes (protected by middleware)
Route::middleware(['web'])->prefix('cd/approvals')->name('cd.approvals.')->group(function () {
    Route::get('/', [App\Http\Controllers\CdApprovalsController::class, 'index'])->name('index');
    Route::get('/data', [App\Http\Controllers\CdApprovalsController::class, 'getApplicationsData'])->name('data');
    Route::get('/statistics', [App\Http\Controllers\CdApprovalsController::class, 'getStatistics'])->name('statistics');
    Route::get('/{id}', [App\Http\Controllers\CdApprovalsController::class, 'show'])->name('show');
    Route::post('/{id}/approve', [App\Http\Controllers\CdApprovalsController::class, 'approve'])->name('approve');
    Route::post('/{id}/reject', [App\Http\Controllers\CdApprovalsController::class, 'reject'])->name('reject');
    Route::post('/{id}/revision', [App\Http\Controllers\CdApprovalsController::class, 'requestRevision'])->name('revision');
    Route::post('/{id}/priority', [App\Http\Controllers\CdApprovalsController::class, 'updatePriority'])->name('priority');
    Route::get('/{id}/download/{documentType}', [App\Http\Controllers\CdApprovalsController::class, 'downloadDocument'])->name('download');
    
    // Campus Director Final Approval - Select Adviser & Grant OrgSync+ full access
    Route::post('/{id}/final-approve', [App\Http\Controllers\CdApprovalsController::class, 'finalApproveOrganization'])->name('final-approve');
});

// CD PIN verification route
Route::middleware(['web'])->post('/cd/verify-pin', [App\Http\Controllers\CdApprovalsController::class, 'verifyPin'])->name('cd.verify.pin');

// Test email template route (remove in production)
Route::get('/test/email-template/{id}', function($id) {
    $application = App\Models\OrganizationApplication::findOrFail($id);
    $credentials = [
        'username' => 'cebutech',
        'password' => 'TempPass123!'
    ];
    $loginUrl = config('app.url') . '/login';
    
    return new App\Mail\OrganizationAccountCreated($application, $credentials, $loginUrl, $application->email);
});

// Test route to check organization accounts (remove in production)
Route::get('/check-org-accounts', function() {
    $orgs = App\Models\OrganizationApplication::whereNotNull('username')
        ->get(['id', 'organization_name', 'username', 'status']);
    
    $output = '<h3>Organization Accounts:</h3>';
    foreach($orgs as $org) {
        $output .= '<p>Username: <strong>' . $org->username . '</strong> | Organization: ' . $org->organization_name . ' | Status: ' . $org->status . '</p>';
    }
    
    return $output;
});



// Test route to check organizations table (remove in production)
Route::get('/check-organizations', function() {
    $orgs = App\Models\Organization::all();
    
    $output = '<h3>Organizations Table (' . $orgs->count() . ' records):</h3>';
    if ($orgs->count() > 0) {
        foreach($orgs as $org) {
            $output .= '<p><strong>' . ($org->orgs_name ?: 'No Name') . '</strong> (' . ($org->abbreviation ?: 'No Abbrev') . ') | ID: ' . $org->orgs_id . ' | Type: ' . ($org->orgs_type ?: 'N/A') . ' | Status: ' . ($org->status ?: 'N/A') . '</p>';
        }
    } else {
        $output .= '<p><em>No organizations found in the database.</em></p>';
        $output .= '<p><strong>Note:</strong> You may need to add some organizations to the database first.</p>';
    }
    
    // Also check organization applications
    $apps = App\Models\OrganizationApplication::all();
    $output .= '<hr><h3>Organization Applications (' . $apps->count() . ' records):</h3>';
    if ($apps->count() > 0) {
        foreach($apps->take(5) as $app) {
            $output .= '<p><strong>' . ($app->organization_name ?: 'No Name') . '</strong> | Abbrev: ' . ($app->abbreviation ?: 'N/A') . ' | Status: ' . ($app->status ?: 'N/A') . '</p>';
        }
    } else {
        $output .= '<p><em>No organization applications found.</em></p>';
    }
    
    return $output;
});

// Organization access status endpoint for tenants to poll after CD final approval
Route::get('/organization/access-status', [App\Http\Controllers\DashboardController::class, 'getOrganizationAccessStatus'])->name('organization.access.status');

// Data Reflection routes (protected by middleware)
Route::middleware(['web'])->prefix('data-reflection')->name('data.reflection.')->group(function () {
    Route::get('/', [App\Http\Controllers\DataReflectionController::class, 'index'])->name('index');
    Route::get('/statistics', [App\Http\Controllers\DataReflectionController::class, 'getApplicationStats'])->name('statistics');
    Route::get('/trends', [App\Http\Controllers\DataReflectionController::class, 'getApplicationTrends'])->name('trends');
    Route::get('/status-distribution', [App\Http\Controllers\DataReflectionController::class, 'getStatusDistribution'])->name('status-distribution');
    Route::get('/processing-time', [App\Http\Controllers\DataReflectionController::class, 'getProcessingTimeAnalytics'])->name('processing-time');
    Route::get('/applications', [App\Http\Controllers\DataReflectionController::class, 'getApplicationsData'])->name('applications');
    Route::get('/export', [App\Http\Controllers\DataReflectionController::class, 'exportReport'])->name('export');
});

// Dashboard routes (protected)
// System logs testing routes (for development)
Route::get('/test/add-sample-logs', [App\Http\Controllers\SystemLogController::class, 'addSampleLogs']);
Route::get('/api/system-logs', [App\Http\Controllers\SystemLogController::class, 'getLogs']);

Route::middleware(['web'])->group(function () {
    Route::get('/dashboard/student', [DashboardController::class, 'student'])->name('dashboard.student');
    Route::get('/dashboard/adviser', [DashboardController::class, 'adviser'])->name('dashboard.adviser');
    Route::get('/dashboard/dean', [DashboardController::class, 'dean'])->name('dashboard.dean');
    Route::get('/dashboard/director', [DashboardController::class, 'director'])->name('director.dashboard');
    Route::get('/dashboard/admin', [DashboardController::class, 'admin'])->name('dashboard.admin');
    // Note: IT Admin dashboard removed - IT Admin uses separate IT Admin Portal (orgsync-it-admin)
    
    // College Dean Dashboard API Routes
    Route::prefix('dean')->name('dean.')->group(function () {
        Route::get('/api/organizations', [App\Http\Controllers\CollegeDeanDashboardController::class, 'getOrganizations'])->name('api.organizations');
        Route::get('/api/events', [App\Http\Controllers\CollegeDeanDashboardController::class, 'getEvents'])->name('api.events');
        Route::get('/api/pending-documents', [App\Http\Controllers\CollegeDeanDashboardController::class, 'getPendingDocuments'])->name('api.pending-documents');
        Route::get('/api/statistics', [App\Http\Controllers\CollegeDeanDashboardController::class, 'getStatistics'])->name('api.statistics');
        Route::post('/api/documents/{routingId}/approve', [App\Http\Controllers\CollegeDeanDashboardController::class, 'approveDocument'])->name('api.documents.approve');
        Route::post('/api/documents/{routingId}/reject', [App\Http\Controllers\CollegeDeanDashboardController::class, 'rejectDocument'])->name('api.documents.reject');
        // Event approval routes for dean signatory
        Route::get('/api/events/{eventId}/details', [App\Http\Controllers\CollegeDeanDashboardController::class, 'getEventDetails'])->name('api.events.details');
        Route::post('/api/events/{eventId}/approve', [App\Http\Controllers\CollegeDeanDashboardController::class, 'approveEvent'])->name('api.events.approve');
        Route::post('/api/events/{eventId}/reject', [App\Http\Controllers\CollegeDeanDashboardController::class, 'rejectEvent'])->name('api.events.reject');
    });
    
    // Admin Routes for Organization Applications (Dean Endorsement)
    Route::prefix('admin/applications')->group(function () {
        Route::get('/dean/pending', [App\Http\Controllers\CollegeDeanDashboardController::class, 'getDeanPendingApplications'])->name('admin.applications.dean.pending');
        Route::post('/{id}/dean-approve', [App\Http\Controllers\CollegeDeanDashboardController::class, 'deanApproveApplication'])->name('admin.applications.dean.approve');
        Route::post('/{id}/reject', [App\Http\Controllers\CollegeDeanDashboardController::class, 'rejectApplication'])->name('admin.applications.reject');
    });
    
    // Adviser Event Request Routes
    Route::prefix('adviser')->name('adviser.')->group(function () {
        Route::get('/event-requests', [App\Http\Controllers\AdviserController::class, 'getEventRequests'])->name('event-requests');
        Route::get('/event-requests/{id}', [App\Http\Controllers\AdviserController::class, 'getEventDetails'])->name('event-requests.show');
        Route::get('/event-requests/{eventId}/document/{documentType}', [App\Http\Controllers\AdviserController::class, 'viewDocument'])->name('event-document');
        Route::post('/event-requests/{eventId}/document/{documentType}/detect-signature', [App\Http\Controllers\AdviserController::class, 'detectSignaturePosition'])->name('event-document.detect-signature');
        Route::post('/verify-pin', [App\Http\Controllers\AdviserController::class, 'verifyPin'])->name('verify-pin');
        Route::post('/event-requests/{id}/approve', [App\Http\Controllers\AdviserController::class, 'approveEvent'])->name('event-requests.approve');
        Route::post('/event-requests/{id}/reject', [App\Http\Controllers\AdviserController::class, 'rejectEvent'])->name('event-requests.reject');
        Route::get('/organizations', [App\Http\Controllers\AdviserController::class, 'getOrganizations'])->name('organizations');
        Route::get('/organizations/{orgsId}/details', [App\Http\Controllers\AdviserController::class, 'getOrganizationDetails'])->name('organizations.details');
        Route::get('/organizations/{orgsId}/staff', [App\Http\Controllers\AdviserController::class, 'getOrganizationStaffApi'])->name('organizations.staff');
        
        // Analytics Routes - Get events from adviser's organizations
        Route::get('/events', [App\Http\Controllers\AdviserController::class, 'getAdviserEvents'])->name('events');
        Route::get('/events/analytics', [App\Http\Controllers\AdviserController::class, 'getEventsAnalytics'])->name('events.analytics');
        
        // Settings Routes
        Route::get('/settings/pin-status', [App\Http\Controllers\AdviserController::class, 'getPinStatus'])->name('settings.pin-status');
        Route::post('/settings/save-pin', [App\Http\Controllers\AdviserController::class, 'savePin'])->name('settings.save-pin');
        
        // Concern Requests Routes
        Route::get('/concern-requests', [App\Http\Controllers\AdviserController::class, 'getConcernRequests'])->name('concern-requests');
        Route::post('/concern-requests/{requestId}/process', [App\Http\Controllers\AdviserController::class, 'processConcernRequest'])->name('concern-requests.process');
        
        // Admin Concern Requests (for SAS/admin UI)
        Route::get('/admin/concern-requests', [App\Http\Controllers\AdminController::class, 'getConcernRequests'])->name('admin.concern-requests');
        Route::post('/admin/concern-requests/{requestId}/process', [App\Http\Controllers\AdminController::class, 'processConcernRequest'])->name('admin.concern-requests.process');
    });
    
    // Director Event Request Routes
    Route::prefix('director')->name('director.')->group(function () {
        Route::get('/event-requests', [App\Http\Controllers\DirectorController::class, 'getEventRequests'])->name('event-requests');
        Route::get('/event-requests/{id}', [App\Http\Controllers\DirectorController::class, 'getEventDetails'])->name('event-requests.show');
        Route::get('/event-requests/{eventId}/document/{documentType}', [App\Http\Controllers\DirectorController::class, 'viewDocument'])->name('event-document');
        Route::post('/event-requests/{id}/approve', [App\Http\Controllers\DirectorController::class, 'approveEvent'])->name('event-requests.approve');
        Route::post('/event-requests/{id}/reject', [App\Http\Controllers\DirectorController::class, 'rejectEvent'])->name('event-requests.reject');
        Route::post('/verify-pin', [App\Http\Controllers\DirectorController::class, 'verifyPin'])->name('verify-pin');
        Route::get('/settings/pin-status', [App\Http\Controllers\DirectorController::class, 'getPinStatus'])->name('settings.pin-status');
        Route::post('/settings/save-pin', [App\Http\Controllers\DirectorController::class, 'savePin'])->name('settings.save-pin');
        
        // Director Signature Workflow Routes
        Route::get('/api/pending-signatures', [App\Http\Controllers\DirectorController::class, 'getPendingSignatures'])->name('api.pending-signatures');
        Route::get('/api/events/{eventId}/signature-details', [App\Http\Controllers\DirectorController::class, 'getEventSignatureDetails'])->name('api.event-signature-details');
        Route::post('/api/events/{eventId}/approve-with-signature', [App\Http\Controllers\DirectorController::class, 'approveEventWithSignature'])->name('api.approve-with-signature');
        Route::post('/api/events/{eventId}/reject', [App\Http\Controllers\DirectorController::class, 'rejectEventFromSignature'])->name('api.reject-from-signature');

        // Director Concern Requests
        Route::get('/concern-requests', [App\Http\Controllers\DirectorController::class, 'getConcernRequests'])->name('concern-requests');
        Route::post('/concern-requests/{requestId}/process', [App\Http\Controllers\DirectorController::class, 'processConcernRequest'])->name('concern-requests.process');
    });
    
    // Student Organization Dashboard with accreditation check
    Route::get('/dashboard/student-organization', [DashboardController::class, 'studentOrganization'])
        ->middleware('org.accreditation:limited')
        ->name('dashboard.student-organization');
    
    // Officer Management Routes
    Route::middleware('org.accreditation:limited')->group(function () {
        Route::post('/officers', [App\Http\Controllers\OfficerController::class, 'store'])->name('officers.store');
        Route::get('/officers/{id}', [App\Http\Controllers\OfficerController::class, 'show'])->name('officers.show');
        Route::put('/officers/{id}', [App\Http\Controllers\OfficerController::class, 'update'])->name('officers.update');
        Route::delete('/officers/{id}', [App\Http\Controllers\OfficerController::class, 'destroy'])->name('officers.destroy');
    });
    
    // Get all approved events from accredited organizations
    Route::get('/api/approved-events', [DashboardController::class, 'getAllApprovedEvents'])
        ->middleware('org.accreditation:limited')
        ->name('api.approved-events');
    
    // Student Organization Event Management Routes
    Route::middleware('org.accreditation:limited')->prefix('student-org')->name('student-org.')->group(function () {
        Route::get('/events', [App\Http\Controllers\StudentOrgEventController::class, 'getOrganizationEvents'])
            ->name('events.index');
        Route::get('/events/{eventId}', [App\Http\Controllers\StudentOrgEventController::class, 'getEventDetails'])
            ->name('events.show');
        Route::get('/events/{eventId}/document/{documentType}', [App\Http\Controllers\StudentOrgEventController::class, 'viewDocument'])
            ->name('events.document');
        Route::post('/events/create', [App\Http\Controllers\StudentOrgEventController::class, 'create'])
            ->name('events.create');
        Route::put('/events/{eventId}/update', [App\Http\Controllers\StudentOrgEventController::class, 'update'])
            ->name('events.update');
        Route::delete('/events/{eventId}/cancel', [App\Http\Controllers\StudentOrgEventController::class, 'cancel'])
            ->name('events.cancel');
        
        // Organization Hub & Officer Management Routes
        Route::get('/organization-hub', [App\Http\Controllers\OrganizationHubController::class, 'index'])
            ->name('organization-hub.index');
        Route::get('/organization-hub/{orgsId}', [App\Http\Controllers\OrganizationHubController::class, 'show'])
            ->name('organization-hub.show');
        Route::get('/organization-hub/{orgsId}/officers', [App\Http\Controllers\OrganizationHubController::class, 'getOfficers'])
            ->name('organization-hub.officers');
        Route::get('/officer-management', [App\Http\Controllers\OrganizationHubController::class, 'officerManagement'])
            ->name('officer-management.index');
        
        // Other Concerns - Request Submissions
        Route::get('/concerns', [App\Http\Controllers\ConcernsController::class, 'index'])
            ->name('concerns.index');
        Route::get('/concerns/officers', [App\Http\Controllers\ConcernsController::class, 'getOfficers'])
            ->name('concerns.officers');
        Route::post('/concerns/officer-change', [App\Http\Controllers\ConcernsController::class, 'submitOfficerChange'])
            ->name('concerns.officer-change');
        Route::post('/concerns/adviser-change', [App\Http\Controllers\ConcernsController::class, 'submitAdviserChange'])
            ->name('concerns.adviser-change');
        Route::post('/concerns/{requestId}/process', [App\Http\Controllers\ConcernsController::class, 'processRequest'])
            ->name('concerns.process');
        
        // Approved Events Management (Events tab under Operations)
        Route::get('/approved-events', [App\Http\Controllers\ApprovedEventsController::class, 'index'])
            ->name('approved-events.index');
        Route::get('/approved-events/{eventId}', [App\Http\Controllers\ApprovedEventsController::class, 'show'])
            ->name('approved-events.show');
        Route::get('/approved-events/{eventId}/qr-code', [App\Http\Controllers\ApprovedEventsController::class, 'generateQrCode'])
            ->name('approved-events.qr-code');
        Route::post('/approved-events/{eventId}/complete', [App\Http\Controllers\ApprovedEventsController::class, 'completeEvent'])
            ->name('approved-events.complete');
        Route::get('/approved-events/{eventId}/finance-report', [App\Http\Controllers\ApprovedEventsController::class, 'getFinanceReport'])
            ->name('approved-events.finance-report');
        Route::post('/approved-events/{eventId}/finance-report', [App\Http\Controllers\ApprovedEventsController::class, 'submitFinanceReport'])
            ->name('approved-events.finance-report.submit');
        Route::get('/events-requiring-finance-reports', [App\Http\Controllers\ApprovedEventsController::class, 'getEventsRequiringFinanceReports'])
            ->name('events-requiring-finance-reports');
        Route::post('/events/{eventId}/awards/submit', [App\Http\Controllers\ApprovedEventsController::class, 'submitAwards'])
            ->name('events.awards.submit');
        Route::post('/events/{eventId}/awards/skip', [App\Http\Controllers\ApprovedEventsController::class, 'skipAwards'])
            ->name('events.awards.skip');
        Route::get('/events/{eventId}/awards', [App\Http\Controllers\ApprovedEventsController::class, 'getAwards'])
            ->name('events.awards.get');
    });
    
    // Document Signature Routes
    Route::prefix('signatures')->name('signatures.')->group(function () {
        Route::get('/pending', [App\Http\Controllers\SignatureController::class, 'getPendingDocuments'])
            ->name('pending');
        Route::post('/sign', [App\Http\Controllers\SignatureController::class, 'signDocument'])
            ->name('sign');
        Route::post('/reject', [App\Http\Controllers\SignatureController::class, 'rejectDocument'])
            ->name('reject');
        Route::get('/download/{documentId}', [App\Http\Controllers\SignatureController::class, 'downloadDocument'])
            ->name('download');
        // New role-based signature routes
        Route::get('/position', [App\Http\Controllers\SignatureController::class, 'getSignaturePosition'])
            ->name('position');
        Route::post('/sign-with-role', [App\Http\Controllers\SignatureController::class, 'signDocumentWithRoleDetection'])
            ->name('sign-with-role');
    });
    
    // Organization accreditation status routes (basic access level)
    Route::middleware('org.accreditation:basic')->prefix('organization')->name('organization.')->group(function () {
        Route::get('/accreditation/status', [DashboardController::class, 'accreditationStatus'])
            ->name('accreditation.status');
        
        // Event Management for Student Organizations
        Route::prefix('events')->name('events.')->group(function () {
            Route::get('/', [App\Http\Controllers\EventController::class, 'index'])->name('index');
            Route::get('/create', [App\Http\Controllers\EventController::class, 'create'])->name('create');
            Route::post('/', [App\Http\Controllers\EventController::class, 'store'])->name('store');
            Route::get('/{event}', [App\Http\Controllers\EventController::class, 'show'])->name('show');
            Route::get('/{event}/download/{document}', [App\Http\Controllers\EventController::class, 'downloadDocument'])->name('download');
        });
    });
    
    // Event Signature Routes for SAS, Advisers, Deans, and Directors
    Route::prefix('events/signatures')->name('events.signatures.')->group(function () {
        // SAS Staff Event Review
        Route::middleware('role:sas_staff')->prefix('sas')->name('sas.')->group(function () {
            Route::get('/', [App\Http\Controllers\EventSignatureController::class, 'index'])->name('index');
            Route::get('/{event}', [App\Http\Controllers\EventSignatureController::class, 'show'])->name('show');
            Route::post('/{event}/sign', [App\Http\Controllers\EventSignatureController::class, 'sign'])->name('sign');
            Route::post('/{event}/reject', [App\Http\Controllers\EventSignatureController::class, 'reject'])->name('reject');
        });
        
        // Adviser Event Review
        Route::middleware('role:adviser')->prefix('adviser')->name('adviser.')->group(function () {
            Route::get('/', [App\Http\Controllers\EventSignatureController::class, 'index'])->name('index');
            Route::get('/{event}', [App\Http\Controllers\EventSignatureController::class, 'show'])->name('show');
            Route::post('/{event}/sign', [App\Http\Controllers\EventSignatureController::class, 'sign'])->name('sign');
            Route::post('/{event}/reject', [App\Http\Controllers\EventSignatureController::class, 'reject'])->name('reject');
        });
        
        // College Dean Event Review
        Route::middleware('role:dean')->prefix('dean')->name('dean.')->group(function () {
            Route::get('/', [App\Http\Controllers\EventSignatureController::class, 'index'])->name('index');
            Route::get('/{event}', [App\Http\Controllers\EventSignatureController::class, 'show'])->name('show');
            Route::post('/{event}/sign', [App\Http\Controllers\EventSignatureController::class, 'sign'])->name('sign');
            Route::post('/{event}/reject', [App\Http\Controllers\EventSignatureController::class, 'reject'])->name('reject');
        });
        
        // Campus Director Event Review
        Route::middleware('role:director')->prefix('director')->name('director.')->group(function () {
            Route::get('/', [App\Http\Controllers\EventSignatureController::class, 'index'])->name('index');
            Route::get('/{event}', [App\Http\Controllers\EventSignatureController::class, 'show'])->name('show');
            Route::post('/{event}/sign', [App\Http\Controllers\EventSignatureController::class, 'sign'])->name('sign');
            Route::post('/{event}/reject', [App\Http\Controllers\EventSignatureController::class, 'reject'])->name('reject');
        });
    });

    // Event Approval API Routes (AJAX endpoints)
    Route::prefix('events')->name('events.')->group(function () {
        Route::post('/approve', [App\Http\Controllers\EventSignatureController::class, 'approveEvent'])->name('approve');
        Route::post('/reject', [App\Http\Controllers\EventSignatureController::class, 'rejectEventAjax'])->name('reject');
        Route::get('/{eventId}/signature-status', [App\Http\Controllers\EventSignatureController::class, 'getSignatureStatus'])->name('signature-status');
        Route::get('/{eventId}/documents', [App\Http\Controllers\SasEventsController::class, 'getEventDocuments'])->name('documents');
        Route::get('/approved', [App\Http\Controllers\SasEventsController::class, 'getApprovedEvents'])->name('approved');
    });

    // SAS Events Hub Routes
    Route::prefix('sas')->name('sas.')->group(function () {
        Route::get('/events-hub', [App\Http\Controllers\SasEventsController::class, 'index'])->name('events-hub.index');
        Route::get('/events-hub/pending', [App\Http\Controllers\SasEventsController::class, 'pendingApproval'])->name('events-hub.pending');
        Route::get('/events-hub/{id}', [App\Http\Controllers\SasEventsController::class, 'show'])->name('events-hub.show');
        Route::post('/events/approve', [App\Http\Controllers\SasEventsController::class, 'approveEvent'])->name('events.approve');
        Route::post('/events/reject', [App\Http\Controllers\SasEventsController::class, 'rejectEvent'])->name('events.reject');
        Route::get('/events-hub/export', [App\Http\Controllers\SasEventsController::class, 'export'])->name('events-hub.export');

        // SAS Concern Requests
        Route::get('/concern-requests', [App\Http\Controllers\SasEventRequestController::class, 'getConcernRequests'])->name('concern-requests');
        Route::post('/concern-requests/{requestId}/process', [App\Http\Controllers\SasEventRequestController::class, 'processConcernRequest'])->name('concern-requests.process');
    });
    
    // Admin Organization Management API routes
    Route::prefix('admin')->group(function () {
        Route::get('/organizations/list', [App\Http\Controllers\AdminController::class, 'getOrganizations']);
        Route::get('/organizations/export', [App\Http\Controllers\AdminController::class, 'exportOrganizations']);
        Route::get('/organizations/{id}', [App\Http\Controllers\AdminController::class, 'getOrganization']);
        Route::post('/organizations/{id}/approve', [App\Http\Controllers\AdminController::class, 'approveOrganization']);
        Route::post('/organizations/{id}/suspend', [App\Http\Controllers\AdminController::class, 'suspendOrganization']);
        Route::post('/organizations/{id}/toggle-status', [App\Http\Controllers\AdminController::class, 'toggleOrganizationStatus']);
        Route::post('/organizations/bulk-approve', [App\Http\Controllers\AdminController::class, 'bulkApproveOrganizations']);
        Route::post('/organizations/bulk-suspend', [App\Http\Controllers\AdminController::class, 'bulkSuspendOrganizations']);
        Route::post('/organizations/bulk-activate', [App\Http\Controllers\AdminController::class, 'bulkActivateOrganizations']);
        
        // Maintenance Mode routes (IT Admin)
        Route::get('/maintenance/status', [App\Http\Controllers\AdminController::class, 'getMaintenanceStatus']);
        Route::post('/maintenance/toggle', [App\Http\Controllers\AdminController::class, 'toggleMaintenanceMode']);
        Route::post('/maintenance/message', [App\Http\Controllers\AdminController::class, 'updateMaintenanceMessage']);
    });
});

// Events data endpoint for DataTables
Route::get('/events-data', function() {
    // Sample events data for now - you can replace with actual data from database
    return response()->json([
        [
            'name' => 'Annual Science Fair',
            'date' => '2024-03-15',
            'status' => 'Completed',
            'participants' => 150,
            'budget' => 25000,
            'description' => 'A showcase of innovative science projects by students',
            'venue' => 'University Gymnasium',
            'organizer' => 'Science Club',
            'contact' => 'science@university.edu'
        ],
        [
            'name' => 'Leadership Summit',
            'date' => '2024-04-20',
            'status' => 'Upcoming',
            'participants' => 80,
            'budget' => 15000,
            'description' => 'Leadership development workshop for student organizations',
            'venue' => 'Conference Hall A',
            'organizer' => 'Student Government',
            'contact' => 'sg@university.edu'
        ],
        [
            'name' => 'Cultural Night',
            'date' => '2024-02-28',
            'status' => 'Completed',
            'participants' => 200,
            'budget' => 30000,
            'description' => 'Celebration of diverse cultures through performances',
            'venue' => 'Main Auditorium',
            'organizer' => 'Cultural Society',
            'contact' => 'culture@university.edu'
        ],
        [
            'name' => 'Tech Conference 2024',
            'date' => '2024-05-10',
            'status' => 'Planning',
            'participants' => 120,
            'budget' => 40000,
            'description' => 'Technology conference featuring industry speakers',
            'venue' => 'IT Building Hall',
            'organizer' => 'Tech Club',
            'contact' => 'tech@university.edu'
        ],
        [
            'name' => 'Sports Festival',
            'date' => '2024-01-15',
            'status' => 'Completed',
            'participants' => 300,
            'budget' => 20000,
            'description' => 'Annual inter-college sports competition',
            'venue' => 'Sports Complex',
            'organizer' => 'Sports Committee',
            'contact' => 'sports@university.edu'
        ]
    ]);
})->name('events.data');

// Requirements and applications
Route::get('/requirements', function () {
    return view('requirements.index');
})->name('requirements.index');

// Admin routes (temporarily disabled - dashboard under maintenance)
// Route::post('/admin/create-account', [SomeController::class, 'createAccount'])->name('admin.create-account');
// Route::post('/admin/reset-password', [SomeController::class, 'resetPassword'])->name('admin.reset-password');
// Route::post('/admin/deactivate-user', [SomeController::class, 'deactivateUser'])->name('admin.deactivate-user');
// Route::get('/admin/manage-accounts', [SomeController::class, 'method'])->name('admin.manage-accounts');
// Route::get('/admin/view-account/{id}', [SomeController::class, 'method'])->name('admin.view-account');
// Route::get('/admin/edit-account/{id}', [SomeController::class, 'method'])->name('admin.edit-account');
// Route::get('/admin/delete-account/{id}', [SomeController::class, 'method'])->name('admin.delete-account');
// Route::get('/admin/logs', [SomeController::class, 'method'])->name('admin.logs');
// Route::get('/admin/settings', [SomeController::class, 'method'])->name('admin.settings');
// Route::get('/admin/backup-restore', [SomeController::class, 'method'])->name('admin.backup-restore');
// Route::get('/admin/export-users', [SomeController::class, 'exportUsers'])->name('admin.export-users');
// Route::get('/admin/generate-report', [SomeController::class, 'generateReport'])->name('admin.generate-report');
// Route::get('/admin/reports', [SomeController::class, 'method'])->name('admin.reports');
// Route::get('/admin/profile', [SomeController::class, 'method'])->name('admin.profile');
// Route::get('/admin/users', function() {
//     // Placeholder view or redirect
//     return 'Admin users page placeholder.';
// })->name('admin.users');

// Keep basic admin redirect for login purposes
Route::get('/admin', function () {
    return redirect()->route('dashboard.admin');
});

// Admin user management routes
Route::prefix('admin')->group(function () {
    // Fetch all advisers/staff list
    Route::get('/users/list', function () {
        try {
            $users = \App\Models\User::whereIn('user_role', ['adviser', 'organization_adviser'])
                ->select('user_id', 'complete_name', 'username', 'user_email', 'user_role', 'department', 'organization', 'account_status', 'last_login_at', 'user_created_at')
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
                ->values()
                ->map(function ($user) {
                    return [
                        'user_id' => $user->user_id,
                        'complete_name' => $user->complete_name,
                        'username' => $user->username,
                        'user_email' => $user->user_email,
                        'user_role' => $user->user_role,
                        'formatted_role' => ucwords(str_replace(['_', '-'], ' ', $user->user_role)),
                        'department' => $user->department,
                        'organization' => $user->organization,
                        'account_status' => $user->account_status ?? 'active',
                        'last_login_at' => $user->last_login_at,
                        'created_at' => $user->user_created_at,
                    ];
                });

            return response()->json([
                'success' => true,
                'data' => $users,
                'total_count' => $users->count(),
                'roles_included' => ['Adviser', 'Organization Adviser']
            ]);
        } catch (\Exception $e) {
            Log::error('Error fetching advisers list: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error fetching advisers list',
                'error' => $e->getMessage()
            ], 500);
        }
    })->name('admin.users.list');
});

// Enhanced SAS Admin user management API - DISABLED (Controller deleted)
// use App\Http\Controllers\SasAdminUserController;

// COMMENTED OUT - SasAdminUserController was deleted
/*
Route::prefix('admin')->middleware(['web'])->group(function () {
    // Original user management routes
    Route::get('/users/list', [SasAdminUserController::class, 'list'])->name('admin.users.list');
    Route::get('/users/export', [SasAdminUserController::class, 'exportUsers'])->name('admin.users.export');
    Route::get('/users/{id}', [SasAdminUserController::class, 'show'])->name('admin.users.show');
    Route::post('/users', [SasAdminUserController::class, 'store'])->name('admin.users.store');
    Route::put('/users/{id}', [SasAdminUserController::class, 'update'])->name('admin.users.update');
    Route::post('/users/{id}/deactivate', [SasAdminUserController::class, 'deactivate'])->name('admin.users.deactivate');
    Route::post('/users/{id}/reset-password', [SasAdminUserController::class, 'resetPassword'])->name('admin.users.reset');
    
    // System-wide activation toggle
    Route::post('/system/toggle-activation', [SasAdminUserController::class, 'toggleSystemActivation'])->name('admin.system.toggle-activation');
    
    // Co-SAS Staff Management
    Route::get('/co-sas/list', [SasAdminUserController::class, 'listCoSASStaff'])->name('admin.co-sas.list');
    // Route removed to prevent conflicts - use /admin/co-sas-staff instead
    
    // Pending Approvals Management  
    Route::get('/pending-approvals/list', [SasAdminUserController::class, 'listPendingApprovals'])->name('admin.pending-approvals.list');
    Route::get('/pending-approvals/{userId}', [SasAdminUserController::class, 'getPendingApprovalDetails'])->name('admin.pending-approvals.details');
    Route::post('/pending-approvals/{userId}/approve', [SasAdminUserController::class, 'approvePendingUser'])->name('admin.pending-approvals.approve');
    Route::post('/pending-approvals/{userId}/reject', [SasAdminUserController::class, 'rejectPendingUser'])->name('admin.pending-approvals.reject');
    
    // Bulk Operations
    Route::post('/users/bulk-activate', [SasAdminUserController::class, 'bulkActivateUsers'])->name('admin.users.bulk-activate');
    Route::post('/users/bulk-deactivate', [SasAdminUserController::class, 'bulkDeactivateUsers'])->name('admin.users.bulk-deactivate');
});
*/




// SAS specific routes (temporarily disabled - dashboard under maintenance)
// Route::get('/sas/events', function() {
//     return view('sas.events');
// })->name('sas.events');

// Route::get('/sas/approvals', function() {
//     return view('sas.approvals');
// })->name('sas.approvals');

// Organization resource routes (temporarily disabled - dashboard under maintenance)
// Route::get('/organizations', [App\Http\Controllers\SasController::class, 'index'])->name('organizations.index');
// Route::get('/organizations/{id}', [App\Http\Controllers\SasController::class, 'show'])->name('organizations.show');
// Route::get('/organizations/{id}/edit', [App\Http\Controllers\SasController::class, 'edit'])->name('organizations.edit');

// SAS specific organization routes (temporarily disabled - dashboard under maintenance)
Route::get('/sas/organizations', [App\Http\Controllers\SasController::class, 'organizations'])->name('sas.organizations');
Route::get('/sas/organizations/partial', [App\Http\Controllers\SasController::class, 'organizationsPartial'])->name('sas.organizations.partial');
// Route::post('/sas/organizations', [App\Http\Controllers\SasController::class, 'store'])->name('sas.organizations.store');
Route::get('/sas/organizations/data', [App\Http\Controllers\SasController::class, 'getOrganizationsData'])->name('sas.organizations.data');
// Route::post('/sas/organizations/{id}/archive', [App\Http\Controllers\SasController::class, 'archiveOrganization'])->name('sas.organizations.archive');
// Route::post('/sas/organizations/{id}/unarchive', [App\Http\Controllers\SasController::class, 'unarchiveOrganization'])->name('sas.organizations.unarchive');
// Route::get('/sas/organizations/{id}/details', [App\Http\Controllers\SasController::class, 'show'])->name('sas.organization.details');

// SAS Accreditation Schedule Management Routes
Route::middleware(['web'])->prefix('sas/accreditation-schedule')->name('sas.accreditation.')->group(function () {
    Route::get('/', [App\Http\Controllers\SasController::class, 'getAccreditationSchedule'])->name('index');
    Route::post('/', [App\Http\Controllers\SasController::class, 'createAccreditationSchedule'])->name('create');
    Route::put('/{id}', [App\Http\Controllers\SasController::class, 'updateAccreditationSchedule'])->name('update');
    Route::delete('/{id}', [App\Http\Controllers\SasController::class, 'deleteAccreditationSchedule'])->name('delete');
    Route::post('/toggle', [App\Http\Controllers\SasController::class, 'toggleAccreditationPortal'])->name('toggle');
});
// Account portal credentials form submission
Route::post('/account-portal/store', [AccountPortalController::class, 'store'])->name('account-portal.store');
// Password change (forced first-login)
Route::get('/user/password/change', [UserPasswordController::class, 'showChangeForm'])->name('user.password.change.form');
Route::post('/user/password/change', [UserPasswordController::class, 'change'])->name('user.password.change');

// Admin routes for managing student organizations and Co-SAS staff
Route::middleware(['web'])->prefix('admin')->name('admin.')->group(function () {
    // Organization management
    Route::get('/organizations', [App\Http\Controllers\AdminController::class, 'getOrganizations'])->name('organizations');
    Route::get('/organizations/{id}', [App\Http\Controllers\AdminController::class, 'getOrganization'])->name('organizations.show');
    Route::post('/organizations/{id}/approve', [App\Http\Controllers\AdminController::class, 'approveOrganization'])->name('organizations.approve');
    Route::post('/organizations/{id}/suspend', [App\Http\Controllers\AdminController::class, 'suspendOrganization'])->name('organizations.suspend');
    Route::post('/organizations/{id}/toggle-status', [App\Http\Controllers\AdminController::class, 'toggleOrganizationStatus'])->name('organizations.toggle-status');
    Route::post('/organizations/bulk-approve', [App\Http\Controllers\AdminController::class, 'bulkApproveOrganizations'])->name('organizations.bulk-approve');
    Route::post('/organizations/bulk-suspend', [App\Http\Controllers\AdminController::class, 'bulkSuspendOrganizations'])->name('organizations.bulk-suspend');
    Route::post('/organizations/bulk-activate', [App\Http\Controllers\AdminController::class, 'bulkActivateOrganizations'])->name('organizations.bulk-activate');
    
    // Co-SAS Staff management
    Route::post('/co-sas-staff', [App\Http\Controllers\AdminController::class, 'createCoSASStaff'])->name('co-sas-staff.create');
    Route::get('/co-sas-staff', [App\Http\Controllers\AdminController::class, 'getCoSASStaff'])->name('co-sas-staff.index');
    
    // User management
    Route::get('/pending-approvals/list', [App\Http\Controllers\AdminController::class, 'listPendingApprovals'])->name('admin.pending-approvals.list');
    Route::post('/pending-approvals/{applicationId}/approve-adviser', [App\Http\Controllers\AdminController::class, 'approveAdviser'])->name('admin.pending-approvals.approve-adviser');
    Route::post('/pending-approvals/{applicationId}/reject-adviser', [App\Http\Controllers\AdminController::class, 'rejectAdviser'])->name('admin.pending-approvals.reject-adviser');
    Route::get('/users/list', [App\Http\Controllers\AdminController::class, 'listUsers'])->name('admin.users.list');
    Route::get('/users/{userId}', [App\Http\Controllers\AdminController::class, 'getUser'])->name('admin.users.show');
    Route::put('/users/{userId}', [App\Http\Controllers\AdminController::class, 'updateUser'])->name('admin.users.update');
    Route::post('/users/{userId}/reset-password', [App\Http\Controllers\AdminController::class, 'resetUserPassword'])->name('admin.users.reset-password');
    Route::post('/users/bulk-activate', [App\Http\Controllers\AdminController::class, 'bulkActivateUsers'])->name('admin.users.bulk-activate');
    Route::post('/users/bulk-deactivate', [App\Http\Controllers\AdminController::class, 'bulkDeactivateUsers'])->name('admin.users.bulk-deactivate');
    Route::post('/users/bulk-reset-passwords', [App\Http\Controllers\AdminController::class, 'bulkResetPasswords'])->name('admin.users.bulk-reset-passwords');
    
    // Staff & Faculty from organization applications
    Route::get('/advisers/list', [App\Http\Controllers\DashboardController::class, 'getAdvisersList'])->name('admin.advisers.list');
    Route::get('/staff-faculty/from-applications', [App\Http\Controllers\DashboardController::class, 'getStaffFacultyFromApplications'])->name('admin.staff-faculty.from-applications');
    Route::post('/staff-faculty/create-account', [App\Http\Controllers\DashboardController::class, 'createStaffAccount'])->name('admin.staff-faculty.create-account');
    Route::get('/organizations/applications/{id}', [App\Http\Controllers\DashboardController::class, 'getApplicationDetails'])->name('admin.organizations.applications.show');
    
    // Legacy routes (backwards compatibility)
    Route::get('/staff/from-applications', [App\Http\Controllers\DashboardController::class, 'getStaffFacultyFromApplications'])->name('admin.staff.from-applications');
    Route::post('/staff/create-account', [App\Http\Controllers\DashboardController::class, 'createStaffAccount'])->name('admin.staff.create-account');
    
    // Password requests
    Route::get('/password-requests/list', [App\Http\Controllers\AdminController::class, 'listPasswordRequests'])->name('admin.password-requests.list');
    Route::post('/password-requests/bulk-approve', [App\Http\Controllers\AdminController::class, 'bulkApprovePasswordRequests'])->name('admin.password-requests.bulk-approve');
    Route::post('/password-requests/bulk-reject', [App\Http\Controllers\AdminController::class, 'bulkRejectPasswordRequests'])->name('admin.password-requests.bulk-reject');

    // Advisers (used by admin dashboard JS)
    Route::get('/advisers/list', [App\Http\Controllers\DashboardController::class, 'getAdvisersList'])->name('admin.advisers.list');
});

// Verify current logged-in user's password (used by JS confirmation flows)
Route::post('/user/verify-password', [App\Http\Controllers\AuthController::class, 'verifyCurrentPassword'])->name('user.verify.password');

// Include test email routes (remove in production)
if (config('app.debug')) {
    include __DIR__ . '/test-email.php';
}

// Test email route (development only)
Route::get('/test-gmail', function () {
    try {
        Mail::raw('Test email from OrgSync+ - Gmail SMTP is working!', function ($mail) {
            $mail->to('cmfc.ctumain@gmail.com')
                 ->subject('OrgSync+ Email Test - SUCCESS!')
                 ->from(config('mail.from.address'), config('mail.from.name'));
        });
        return '✅ SUCCESS! Email sent successfully! Check your inbox at: cmfc.ctumain@gmail.com';
    } catch (\Exception $e) {
        return '❌ ERROR: ' . $e->getMessage();
    }
});

// Test route for adviser dashboard
Route::get('/test-adviser-dashboard', function () {
    return view('dashboards.adviser');
});

// =====================================================
// EVENTS HUB, FINANCE REPORTS, ANALYTICS & LEADERBOARD
// =====================================================

// SAS Events Hub routes
Route::middleware(['web'])->prefix('sas/events-hub')->name('sas.events-hub.')->group(function () {
    Route::get('/', [App\Http\Controllers\SasEventsController::class, 'index'])->name('index');
    Route::get('/{id}', [App\Http\Controllers\SasEventsController::class, 'show'])->name('show');
    Route::get('/{id}/approve', [App\Http\Controllers\SasEventsController::class, 'showApprovalForm'])->name('approve');
    Route::post('/{id}/approve', [App\Http\Controllers\SasEventsController::class, 'approveEvent'])->name('approve.submit');
    Route::get('/{id}/reject', [App\Http\Controllers\SasEventsController::class, 'showRejectForm'])->name('reject');
    Route::post('/{id}/reject', [App\Http\Controllers\SasEventsController::class, 'rejectEvent'])->name('reject.submit');
    Route::get('/export', [App\Http\Controllers\SasEventsController::class, 'export'])->name('export');
});

// API endpoint for Events Hub (JSON format for dashboard)
Route::middleware(['web'])->get('/api/sas/events', [App\Http\Controllers\SasEventsController::class, 'index'])->name('api.sas.events');

// General Events Hub route (accessible by all authenticated users)
Route::middleware(['web'])->get('/events-hub', [App\Http\Controllers\SasEventsController::class, 'index'])->name('events-hub.index');
Route::middleware(['web'])->get('/events-hub/{id}', [App\Http\Controllers\SasEventsController::class, 'show'])->name('events-hub.show');

// Event Post-Reports routes
Route::middleware(['web'])->prefix('events/post-reports')->name('events.post-reports.')->group(function () {
    Route::get('/', [App\Http\Controllers\EventPostReportController::class, 'index'])->name('index');
    Route::get('/{eventId}/create', [App\Http\Controllers\EventPostReportController::class, 'create'])->name('create');
    Route::post('/{eventId}', [App\Http\Controllers\EventPostReportController::class, 'store'])->name('store');
    Route::get('/{reportId}/view', [App\Http\Controllers\EventPostReportController::class, 'show'])->name('show');
});

// Event Attendance & Feedback Form (Public)
Route::middleware(['web'])->prefix('events')->name('events.')->group(function () {
    Route::get('/{event}/attendance', [App\Http\Controllers\EventAttendanceController::class, 'showForm'])->name('attendance.form');
    Route::post('/{event}/attendance', [App\Http\Controllers\EventAttendanceController::class, 'submitForm'])->name('attendance.submit');
});

// Finance Reports routes
Route::middleware(['web'])->prefix('finance/reports')->name('finance.reports.')->group(function () {
    Route::get('/', [App\Http\Controllers\FinanceReportController::class, 'index'])->name('index');
    Route::get('/partial', [App\Http\Controllers\FinanceReportController::class, 'partial'])->name('partial');
    Route::get('/available-events', [App\Http\Controllers\FinanceReportController::class, 'availableEvents'])->name('availableEvents');
    Route::get('/create', [App\Http\Controllers\FinanceReportController::class, 'create'])->name('create');
    Route::post('/', [App\Http\Controllers\FinanceReportController::class, 'store'])->name('store');
    Route::get('/{id}', [App\Http\Controllers\FinanceReportController::class, 'show'])->name('show');
    Route::get('/{id}/edit', [App\Http\Controllers\FinanceReportController::class, 'edit'])->name('edit');
    Route::put('/{id}', [App\Http\Controllers\FinanceReportController::class, 'update'])->name('update');
    Route::post('/{id}/details', [App\Http\Controllers\FinanceReportController::class, 'addDetail'])->name('addDetail');
    Route::delete('/{id}/details/{detailId}', [App\Http\Controllers\FinanceReportController::class, 'deleteDetail'])->name('deleteDetail');
    Route::patch('/{id}/submit', [App\Http\Controllers\FinanceReportController::class, 'submit'])->name('submit');
    Route::patch('/{id}/archive', [App\Http\Controllers\FinanceReportController::class, 'archive'])->name('archive');
    // Download / Preview finance supporting documents and receipts (secure, auth-checked)
    Route::get('/{id}/download/{type}/{index?}', [App\Http\Controllers\FinanceReportController::class, 'download'])->name('download');
    // Secure download by path (validates that the path belongs to the report)
    Route::get('/{id}/download-by-path', [App\Http\Controllers\FinanceReportController::class, 'downloadByPath'])->name('download.byPath');
});

// Analytics Dashboard routes
Route::middleware(['web'])->prefix('analytics')->name('analytics.')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\AnalyticsController::class, 'index'])->name('dashboard');
    Route::get('/export', [App\Http\Controllers\AnalyticsController::class, 'export'])->name('export');
    Route::get('/leaderboard', [App\Http\Controllers\AnalyticsController::class, 'leaderboard'])->name('leaderboard');
    Route::get('/leaderboard-ajax', [App\Http\Controllers\AnalyticsController::class, 'leaderboardAjax'])->name('leaderboard-ajax');
});

// Leaderboard route (redirect to analytics leaderboard)
Route::get('/leaderboard', [App\Http\Controllers\AnalyticsController::class, 'leaderboard'])->name('leaderboard.view');

// Calendar routes
Route::middleware(['web'])->prefix('calendar')->name('calendar.')->group(function () {
    Route::get('/', [CalendarController::class, 'index'])->name('index');
    Route::get('/partial', [CalendarController::class, 'partial'])->name('partial');
    Route::get('/events', [CalendarController::class, 'getEvents'])->name('events');
    Route::post('/meetings', [CalendarController::class, 'storeMeeting'])->name('meetings.store');
    Route::put('/meetings/{id}', [CalendarController::class, 'updateMeeting'])->name('meetings.update');
    Route::delete('/meetings/{id}', [CalendarController::class, 'deleteMeeting'])->name('meetings.delete');
});

// Announcement routes
Route::middleware(['web'])->prefix('announcements')->name('announcements.')->group(function () {
    Route::get('/', [App\Http\Controllers\AnnouncementController::class, 'index'])->name('index');
    Route::get('/partial', [App\Http\Controllers\AnnouncementController::class, 'partial'])->name('partial');
    Route::get('/admin', [App\Http\Controllers\AnnouncementController::class, 'adminIndex'])->name('admin');
    Route::post('/read-status', [App\Http\Controllers\AnnouncementController::class, 'getReadStatus'])->name('read.status');
    Route::post('/', [App\Http\Controllers\AnnouncementController::class, 'store'])->name('store');
    Route::get('/{id}', [App\Http\Controllers\AnnouncementController::class, 'show'])->name('show');
    Route::put('/{id}', [App\Http\Controllers\AnnouncementController::class, 'update'])->name('update');
    Route::delete('/{id}', [App\Http\Controllers\AnnouncementController::class, 'destroy'])->name('destroy');
    
    // Like and Comment routes (Anonymous)
    Route::get('/{id}/like', [App\Http\Controllers\AnnouncementController::class, 'toggleLike'])->name('like.status');
    Route::post('/{id}/like', [App\Http\Controllers\AnnouncementController::class, 'toggleLike'])->name('like');
    Route::get('/{id}/comments', [App\Http\Controllers\AnnouncementController::class, 'getComments'])->name('comments');
    Route::post('/{id}/comments', [App\Http\Controllers\AnnouncementController::class, 'addComment'])->name('comments.store');
    
    // Mark as read
    Route::post('/{id}/read', [App\Http\Controllers\AnnouncementController::class, 'markAsRead'])->name('read');
});

// Settings routes
Route::middleware(['web'])->prefix('settings')->name('settings.')->group(function () {
    Route::get('/', [App\Http\Controllers\SettingsController::class, 'index'])->name('index');
    Route::get('/account', [App\Http\Controllers\SettingsController::class, 'account'])->name('account');
    Route::put('/account', [App\Http\Controllers\SettingsController::class, 'updateAccount'])->name('account.update');
    Route::get('/password', [App\Http\Controllers\SettingsController::class, 'password'])->name('password');
    Route::put('/password', [App\Http\Controllers\SettingsController::class, 'updatePassword'])->name('password.update');
    Route::get('/2fa', [App\Http\Controllers\SettingsController::class, 'twoFactor'])->name('2fa');
    Route::post('/2fa/enable', [App\Http\Controllers\SettingsController::class, 'enableTwoFactor'])->name('2fa.enable');
    Route::post('/2fa/disable', [App\Http\Controllers\SettingsController::class, 'disableTwoFactor'])->name('2fa.disable');
    Route::post('/2fa/verify', [App\Http\Controllers\SettingsController::class, 'verifyTwoFactor'])->name('2fa.verify');
    
    // PIN routes (for Campus Director approval process)
    Route::get('/pin', [App\Http\Controllers\SettingsController::class, 'getPin'])->name('pin');
    Route::post('/pin/setup', [App\Http\Controllers\SettingsController::class, 'setupPin'])->name('pin.setup');
    Route::post('/pin/verify', [App\Http\Controllers\SettingsController::class, 'verifyPin'])->name('pin.verify');
    Route::post('/pin/disable', [App\Http\Controllers\SettingsController::class, 'disablePin'])->name('pin.disable');
});

// ============================================
// ORGANIZATION HUB ROUTES - All Dashboards
// View accredited organizations and officers
// ============================================

// Admin Organization Hub Routes
Route::middleware(['web'])->prefix('admin')->name('admin.orghub.')->group(function () {
    Route::get('/organization-hub', [App\Http\Controllers\OrganizationHubController::class, 'index'])->name('index');
    Route::get('/organization-hub/{orgsId}', [App\Http\Controllers\OrganizationHubController::class, 'show'])->name('show');
    Route::get('/organization-hub/{orgsId}/officers', [App\Http\Controllers\OrganizationHubController::class, 'getOfficers'])->name('officers');
});

// SAS/IT Organization Hub Routes
Route::middleware(['web'])->prefix('sas')->name('sas.orghub.')->group(function () {
    Route::get('/organization-hub', [App\Http\Controllers\OrganizationHubController::class, 'index'])->name('index');
    Route::get('/organization-hub/{orgsId}', [App\Http\Controllers\OrganizationHubController::class, 'show'])->name('show');
    Route::get('/organization-hub/{orgsId}/officers', [App\Http\Controllers\OrganizationHubController::class, 'getOfficers'])->name('officers');
});

// Adviser Organization Hub Routes
Route::middleware(['web'])->prefix('adviser')->name('adviser.orghub.')->group(function () {
    Route::get('/organization-hub', [App\Http\Controllers\OrganizationHubController::class, 'index'])->name('index');
    Route::get('/organization-hub/{orgsId}', [App\Http\Controllers\OrganizationHubController::class, 'show'])->name('show');
    Route::get('/organization-hub/{orgsId}/officers', [App\Http\Controllers\OrganizationHubController::class, 'getOfficers'])->name('officers');
});

// Dean Organization Hub Routes
Route::middleware(['web'])->prefix('dean')->name('dean.orghub.')->group(function () {
    Route::get('/organization-hub', [App\Http\Controllers\OrganizationHubController::class, 'index'])->name('index');
    Route::get('/organization-hub/{orgsId}', [App\Http\Controllers\OrganizationHubController::class, 'show'])->name('show');
    Route::get('/organization-hub/{orgsId}/officers', [App\Http\Controllers\OrganizationHubController::class, 'getOfficers'])->name('officers');
});

// Director Organization Hub Routes
Route::middleware(['web'])->prefix('director')->name('director.orghub.')->group(function () {
    Route::get('/organization-hub', [App\Http\Controllers\OrganizationHubController::class, 'index'])->name('index');
    Route::get('/organization-hub/{orgsId}', [App\Http\Controllers\OrganizationHubController::class, 'show'])->name('show');
    Route::get('/organization-hub/{orgsId}/officers', [App\Http\Controllers\OrganizationHubController::class, 'getOfficers'])->name('officers');
});

// User Profile routes (for all dashboards)
Route::middleware(['web'])->prefix('profile')->name('profile.')->group(function () {
    Route::get('/', [App\Http\Controllers\ProfileController::class, 'index'])->name('index');
    Route::get('/partial', [App\Http\Controllers\ProfileController::class, 'partial'])->name('partial');
    Route::put('/update', [App\Http\Controllers\ProfileController::class, 'update'])->name('update');
    Route::post('/upload-avatar', [App\Http\Controllers\ProfileController::class, 'uploadAvatar'])->name('upload-avatar');
});

// ============================================
// PUBLIC STUDENT PORTAL ROUTES
// For CTU Main Campus Students to view organizations, events, and announcements
// ============================================
Route::prefix('portal')->name('portal.')->group(function () {
    // Home page - Overview of OrgSync+ for students
    Route::get('/', [App\Http\Controllers\StudentPortalController::class, 'index'])->name('home');
    
    // Organizations - List all accredited organizations
    Route::get('/organizations', [App\Http\Controllers\StudentPortalController::class, 'organizations'])->name('organizations');
    Route::get('/organizations/{id}', [App\Http\Controllers\StudentPortalController::class, 'showOrganization'])->name('organizations.show');
    
    // Events - View all approved events
    Route::get('/events', [App\Http\Controllers\StudentPortalController::class, 'events'])->name('events');
    Route::get('/events/{id}', [App\Http\Controllers\StudentPortalController::class, 'showEvent'])->name('events.show');
    
    // Announcements - View announcements for students
    Route::get('/announcements', [App\Http\Controllers\StudentPortalController::class, 'announcements'])->name('announcements');
    
    // About OrgSync+ - System introduction and information
    Route::get('/about', [App\Http\Controllers\StudentPortalController::class, 'about'])->name('about');
});