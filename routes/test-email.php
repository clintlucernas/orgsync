<?php

use Illuminate\Support\Facades\Route;
use App\Mail\Phase1ApprovalMail;
use App\Models\OrganizationApplication;
use Illuminate\Support\Facades\Mail;

// Test route for Phase 1 email with enhanced image support
Route::get('/test-phase1-email', function () {
    // Create a mock application for testing
    $testApplication = new OrganizationApplication([
        'organization_name' => 'Test Student Organization',
        'abbreviation' => 'TSO',
        'organization_email' => 'test@example.com',
        'president_name' => 'John Doe'
    ]);

    $credentials = [
        'username' => 'tso.orgsync',
        'password' => 'TSO@OrgSync$2025',
        'access_level' => 'limited_access'
    ];

    $loginUrl = config('app.url') . '/login';

    $mailable = new Phase1ApprovalMail(
        $testApplication,
        $credentials,
        'test@example.com',
        $loginUrl
    );

    // Return the email preview instead of sending
    return $mailable->render();
});

// Test base64 image encoding functionality
Route::get('/test-image-encoding', function () {
    $imagePath = public_path('graphics/email_coverImage.jpg');
    
    if (!file_exists($imagePath)) {
        return response()->json([
            'success' => false,
            'error' => 'Image file not found',
            'path' => $imagePath,
            'public_path' => public_path()
        ]);
    }
    
    $imageData = base64_encode(file_get_contents($imagePath));
    $imageType = mime_content_type($imagePath);
    $base64Image = 'data:' . $imageType . ';base64,' . $imageData;
    
    return response()->json([
        'success' => true,
        'image_exists' => true,
        'image_path' => $imagePath,
        'mime_type' => $imageType,
        'file_size' => filesize($imagePath) . ' bytes',
        'base64_prefix' => substr($base64Image, 0, 100) . '...',
        'full_length' => strlen($base64Image) . ' characters',
        'ready_for_email' => true
    ]);
});

// Test user session information for approval tracking
Route::get('/test-user-session', function () {
    return response()->json([
        'user_role' => session('user_role'),
        'user_name' => session('user_name'),
        'username' => session('username'),
        'user_id' => session('user_id'),
        'all_session_data' => session()->all(),
        'co_sas_can_approve' => in_array(strtolower(session('user_role', '')), ['sas', 'co-sas'])
    ]);
});

// Test route to check and manage duplicate users
Route::get('/test-duplicate-users', function () {
    $duplicateUsers = \App\Models\User::where('username', 'LIKE', 'SAS_%')
        ->orWhere('username', 'LIKE', 'test_%')
        ->orWhere('user_email', 'LIKE', '%test%')
        ->orWhere('user_email', 'lucernas.clint03@gmail.com')
        ->get(['user_id', 'username', 'user_email', 'complete_name', 'user_role', 'user_created_at']);
    
    return response()->json([
        'found_duplicates' => $duplicateUsers->count(),
        'users' => $duplicateUsers->toArray()
    ]);
});

// Test route to clean up test users (use with caution)
Route::delete('/test-cleanup-users', function () {
    $deletedCount = \App\Models\User::where('username', 'LIKE', 'test_%')
        ->orWhere('user_email', 'LIKE', '%test%')
        ->whereIn('user_role', ['co-sas'])
        ->where('username', '!=', 'admin') // Safety check
        ->delete();
    
    return response()->json([
        'deleted_users' => $deletedCount,
        'message' => 'Test users cleaned up'
    ]);
});

// Debug route to check recent Co-SAS staff creations
Route::get('/debug-cosas-creation', function () {
    $recentUsers = \App\Models\User::where('user_role', 'co-sas')
        ->orderBy('user_created_at', 'desc')
        ->limit(10)
        ->get(['user_id', 'complete_name', 'username', 'user_email', 'account_status', 'user_created_at'])
        ->toArray();
    
    $lastLogEntries = [];
    $logPath = storage_path('logs/laravel.log');
    if (file_exists($logPath)) {
        $logLines = file($logPath, FILE_IGNORE_NEW_LINES);
        $coSasLines = array_filter($logLines, function($line) {
            return strpos($line, 'Co-SAS') !== false;
        });
        $lastLogEntries = array_slice(array_reverse($coSasLines), 0, 5);
    }
    
    return response()->json([
        'recent_cosas_users' => $recentUsers,
        'total_cosas_count' => \App\Models\User::where('user_role', 'co-sas')->count(),
        'recent_log_entries' => $lastLogEntries,
        'message' => 'Co-SAS creation debug info'
    ]);
});