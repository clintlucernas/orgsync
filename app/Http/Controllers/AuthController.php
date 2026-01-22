<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use Illuminate\Support\Facades\Log;

class AuthController extends Controller
{
    /**
     * Path to secure credentials files
     */
    private function getSecureCredentialsPath($type)
    {
        $paths = [
            'sas_admin' => storage_path('app/secure/sas_admin_credentials.php'),
            'campus_director' => storage_path('app/secure/campus_director_credentials.php'),
            'it_admin' => storage_path('app/secure/it_admin_credentials.php'),
        ];
        return $paths[$type] ?? null;
    }

    /**
     * Check if username matches a secure credential file
     */
    private function checkSecureCredentials($username, $password)
    {
        // Check SAS Admin
        $sasPath = $this->getSecureCredentialsPath('sas_admin');
        if (file_exists($sasPath)) {
            $sasCredentials = include $sasPath;
            if (is_array($sasCredentials) && 
                $username === $sasCredentials['username'] && 
                Hash::check($password, $sasCredentials['password_hash'])) {
                return [
                    'type' => 'sas_admin',
                    'username' => $sasCredentials['username'],
                    'email' => $sasCredentials['email'] ?? 'sas.admin@orgsync.local',
                    'role' => 'sas',
                    'complete_name' => 'SAS Administrator'
                ];
            }
        }

        // Check Campus Director
        $cdPath = $this->getSecureCredentialsPath('campus_director');
        if (file_exists($cdPath)) {
            $cdCredentials = include $cdPath;
            if (is_array($cdCredentials) && 
                $username === $cdCredentials['username'] && 
                Hash::check($password, $cdCredentials['password_hash'])) {
                return [
                    'type' => 'campus_director',
                    'username' => $cdCredentials['username'],
                    'email' => $cdCredentials['email'] ?? 'cd@ctu.edu.ph',
                    'role' => 'campus_director',
                    'complete_name' => 'Campus Director'
                ];
            }
        }

        // Note: IT Admin login is handled by the separate IT Admin Portal (orgsync-it-admin)
        // IT Admin credentials are still used for API authentication from the IT Admin Portal

        return null;
    }

    /**
     * Show login form
     */
    public function showLogin()
    {
        // If already logged in, redirect to appropriate dashboard
        if (session('logged_in') && session('user_role')) {
            return $this->redirectToDashboard(session('user_role'));
        }
        
        // Check maintenance mode - show maintenance page if enabled
        $maintenanceMode = \App\Models\SystemSetting::isMaintenanceMode();
        $maintenanceMessage = \App\Models\SystemSetting::getMaintenanceMessage();
        
        return view('auth.login', [
            'maintenance_mode' => $maintenanceMode,
            'maintenance_message' => $maintenanceMessage
        ]);
    }
    
    /**
     * Handle login for all user types (SAS Admin, Campus Director, IT Admin from secure files, others from database)
     */
    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string'
        ]);
        
        $username = $request->input('username');
        $password = $request->input('password');
        
        // Check if maintenance mode is active
        $maintenanceMode = \App\Models\SystemSetting::isMaintenanceMode();
        
        // First, check secure credential files (SAS Admin, Campus Director, IT Admin)
        $secureUser = $this->checkSecureCredentials($username, $password);
        
        if ($secureUser) {
            // During maintenance mode, only allow IT Admin to login
            if ($maintenanceMode && $secureUser['role'] !== 'it_admin') {
                return back()->withErrors(['login' => 'System is under maintenance. Only IT Admin can access the system at this time.'])->withInput(['username' => $username]);
            }
            
            // Set up session for secure credential user
            session([
                'logged_in' => true,
                'user_id' => $secureUser['type'] . '_secure',
                'username' => $secureUser['username'],
                'user_role' => $secureUser['role'],
                'user_email' => $secureUser['email'],
                'complete_name' => $secureUser['complete_name'],
                'department' => null,
                'orgs_id' => null,
                'organization' => null,
                'personnel_id' => null,
                'must_change_password' => false,
                'login_time' => now(),
                'auth_type' => 'secure_file'
            ]);
            
            // Log the login
            try {
                DB::table('system_logs')->insert([
                    'user_type' => ucwords(str_replace('_', ' ', $secureUser['role'])),
                    'username' => $secureUser['username'],
                    'user_role' => $secureUser['role'],
                    'action' => 'Login',
                    'details' => 'Secure credential user logged in successfully',
                    'ip_address' => $request->ip(),
                    'user_agent' => $request->userAgent(),
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
            } catch (\Exception $e) {
                Log::warning('Failed to log login: ' . $e->getMessage());
            }
            
            return $this->redirectToDashboard($secureUser['role']);
        }
        
        // If not a secure credential user, check database
        $user = User::where('username', $username)
                    ->orWhere('user_email', $username) // Also allow login with email
                    ->first();
        
        if (!$user) {
            // User not found in OrgSync+ database
            // Check if they're a CD-approved organization from Accreditation Portal
            $portalLoginResult = $this->tryAccreditationPortalLogin($username, $password);
            
            if ($portalLoginResult['success']) {
                // Organization is CD approved - create their OrgSync+ account now
                return $this->handleAccreditationPortalLogin($portalLoginResult, $request);
            }
            
            // Not found anywhere
            return back()->withErrors(['login' => 'Invalid username or password.'])->withInput(['username' => $username]);
        }
        
        // During maintenance mode, only IT Admin can login (database users cannot login)
        if ($maintenanceMode) {
            return back()->withErrors(['login' => 'System is under maintenance. Only IT Admin can access the system at this time.'])->withInput(['username' => $username]);
        }
        
        // Check account status
        if (isset($user->account_status) && $user->account_status !== 'active') {
            return back()->withErrors(['login' => 'Your account is not active. Please contact the administrator.'])->withInput(['username' => $username]);
        }
        
        // Verify password
        if (!Hash::check($password, $user->user_password)) {
            return back()->withErrors(['login' => 'Invalid username or password.'])->withInput(['username' => $username]);
        }
        
        // Check if user is an organization and verify CD approval status
        $userRole = strtolower($user->user_role ?? '');
        if (in_array($userRole, ['organization', 'organization_full', 'organization_limited'])) {
            // Check if organization has been approved by Campus Director
            $hasFullAccess = $this->checkOrganizationCDApproval($user);
            
            if (!$hasFullAccess) {
                Log::info('Organization login blocked - not CD approved yet', [
                    'username' => $user->username,
                    'orgs_id' => $user->orgs_id
                ]);
                
                return back()->withErrors([
                    'login' => 'Your organization\'s application is still being processed. Please track your application status in the Accreditation Portal. You can only access OrgSync+ after Campus Director approval.'
                ])->withInput(['username' => $username]);
            }
        }
        
        // Set up session with user data
        session([
            'logged_in' => true,
            'user_id' => $user->user_id,
            'username' => $user->username,
            'user_role' => $user->user_role,
            'user_email' => $user->user_email,
            'complete_name' => $user->complete_name,
            'department' => $user->department,
            'orgs_id' => $user->orgs_id,
            'organization' => $user->organization,
            'personnel_id' => $user->personnel_id,
            'must_change_password' => $user->must_change_password ?? false,
            'login_time' => now()
        ]);
        
        // Update last login time
        try {
            $user->last_login_at = now();
            $user->save();
        } catch (\Exception $e) {
            Log::warning('Failed to update last_login_at: ' . $e->getMessage());
        }
        
        // Log the login
        try {
            DB::table('system_logs')->insert([
                'user_type' => ucwords(str_replace('_', ' ', $user->user_role)),
                'username' => $user->username,
                'user_role' => $user->user_role,
                'action' => 'Login',
                'details' => 'User logged in successfully',
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'created_at' => now(),
                'updated_at' => now()
            ]);
        } catch (\Exception $e) {
            // Continue even if logging fails
            Log::warning('Failed to log login: ' . $e->getMessage());
        }
        
        // Check if password change is required
        if ($user->must_change_password) {
            return redirect()->route('user.password.change.form');
        }
        
        // Redirect to appropriate dashboard based on role
        return $this->redirectToDashboard($user->user_role);
    }
    
    /**
     * Redirect user to their role-appropriate dashboard
     */
    private function redirectToDashboard($role)
    {
        $role = strtolower($role);
        
        switch ($role) {
            case 'sas':
            case 'sas_admin':
            case 'co-sas':
            case 'co_sas':
                return redirect()->route('dashboard.admin');
                
            case 'college_dean':
            case 'college dean':
                return redirect()->route('dashboard.dean');
                
            case 'campus_director':
            case 'campus director':
            case 'director':
                return redirect()->route('director.dashboard');
                
            case 'adviser':
            case 'organization_adviser':
                return redirect()->route('dashboard.adviser');
                
            case 'organization':
            case 'organization_full':
            case 'organization_limited':
                return redirect()->route('dashboard.student-organization');
                
            // Note: IT Admin uses separate IT Admin Portal (orgsync-it-admin)
                
            default:
                return redirect()->route('home');
        }
    }
    
    /**
     * Handle logout
     */
    public function logout(Request $request)
    {
        $userRole = session('user_role', 'unknown');
        $username = session('username', 'unknown');
        
        // Log the logout
        try {
            DB::table('system_logs')->insert([
                'user_type' => ucwords(str_replace('_', ' ', $userRole)),
                'username' => $username,
                'user_role' => $userRole,
                'action' => 'Logout',
                'details' => 'User logged out',
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'created_at' => now(),
                'updated_at' => now()
            ]);
        } catch (\Exception $e) {
            // Continue even if logging fails
        }
        
        // Clear all session data
        session()->flush();
        
        return redirect()->route('login')->with('success', 'You have been logged out successfully.');
    }
    
    /**
     * Handle forgot password request
     */
    public function forgotPassword(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'g-recaptcha-response' => 'required'
        ]);
        
        $username = $request->input('username');
        
        // Find user
        $user = User::where('username', $username)->first();
        
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Username not found in our records.'
            ], 404);
        }
        
        // Log the password reset request
        try {
            DB::table('password_reset_requests')->insert([
                'username' => $username,
                'user_email' => $user->user_email,
                'status' => 'pending',
                'requested_at' => now(),
                'ip_address' => $request->ip()
            ]);
        } catch (\Exception $e) {
            // Table might not exist, continue anyway
        }
        
        return response()->json([
            'success' => true,
            'message' => 'Password reset request submitted. SAS staff will contact you via email.'
        ]);
    }

    /**
     * API: Authenticate IT Admin from external IT Admin Portal
     * This endpoint allows the separate IT Admin Portal to authenticate
     * against the credentials stored in OrgSync+ secure storage.
     */
    public function apiAuthenticate(Request $request)
    {
        // Validate API key (optional extra security)
        $apiKey = $request->header('X-API-Key');
        $expectedKey = env('IT_ADMIN_API_KEY', 'orgsync-it-admin-secret-key');
        
        if ($apiKey && $apiKey !== $expectedKey) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid API key'
            ], 401);
        }

        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string'
        ]);

        $credentialsPath = $this->getSecureCredentialsPath('it_admin');

        if (!file_exists($credentialsPath)) {
            return response()->json([
                'success' => false,
                'message' => 'Credentials not configured'
            ], 500);
        }

        $credentials = include $credentialsPath;

        if (!is_array($credentials)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid credentials configuration'
            ], 500);
        }

        $username = $request->input('username');
        $password = $request->input('password');
        
        // IT Admin uses 'password' key in credentials file
        $passwordField = $credentials['password_hash'] ?? $credentials['password'] ?? null;

        if ($username === $credentials['username'] && $passwordField && Hash::check($password, $passwordField)) {
            // Generate a simple token for session tracking
            $token = bin2hex(random_bytes(32));
            
            // Log the API login
            try {
                DB::table('system_logs')->insert([
                    'user_type' => 'IT Admin',
                    'username' => $credentials['username'],
                    'user_role' => 'it_admin',
                    'action' => 'API Login',
                    'details' => 'IT Admin authenticated via IT Admin Portal API',
                    'ip_address' => $request->ip(),
                    'user_agent' => $request->userAgent(),
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
            } catch (\Exception $e) {
                // Continue even if logging fails
            }

            return response()->json([
                'success' => true,
                'token' => $token,
                'user' => [
                    'username' => $credentials['username'],
                    'email' => $credentials['email'] ?? 'orgsync.system@gmail.com',
                ],
                'message' => 'Authentication successful'
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Invalid username or password'
        ], 401);
    }

    /**
     * API: Health check endpoint for IT Admin Portal
     */
    public function apiHealth()
    {
        return response()->json([
            'status' => 'online',
            'service' => 'OrgSync+ API',
            'timestamp' => now()->toIso8601String()
        ]);
    }

    /**
     * Check if organization has been approved by Campus Director
     * Only CD-approved organizations can access OrgSync+
     */
    private function checkOrganizationCDApproval($user)
    {
        try {
            // First check if user_role is organization_full - this means full access
            if (strtolower($user->user_role ?? '') === 'organization_full') {
                return true;
            }
            
            // Check organization_applications table first (most reliable source)
            $application = DB::connection('accreditation')
                ->table('organization_applications')
                ->where(function($query) use ($user) {
                    $query->where('organization_email', $user->user_email)
                          ->orWhere('orgsync_organization_id', $user->orgs_id);
                })
                ->first();
                
            if ($application) {
                // CD approval status must be 'approved' OR final_status must be 'approved'
                if (($application->cd_approval_status ?? '') === 'approved' || 
                    ($application->final_status ?? '') === 'approved') {
                    return true;
                }
            }
            
            // Check organization_details table as secondary check
            if ($user->orgs_id) {
                $orgDetails = DB::table('organization_details')
                    ->where('orgs_id', $user->orgs_id)
                    ->first();
                    
                if ($orgDetails) {
                    $accreditationStatus = $orgDetails->accreditation_status ?? null;
                    
                    // 'full_access', 'approved', or 'accredited' means CD has approved
                    if (in_array($accreditationStatus, ['full_access', 'approved', 'accredited'])) {
                        return true;
                    }
                    
                    // Also check orgs_status = 1 (active) as indicator of approval
                    if (($orgDetails->orgs_status ?? 0) == 1 && $application && ($application->cd_approval_status ?? '') === 'approved') {
                        return true;
                    }
                }
            }
            
            // Check account_portal_credentials for cd_approved_at timestamp
            $portalCred = DB::connection('accreditation')
                ->table('account_portal_credentials')
                ->where('organization_email', $user->user_email)
                ->first();
                
            if ($portalCred && !empty($portalCred->cd_approved_at)) {
                return true;
            }
            
            // Default: deny access
            return false;
            
        } catch (\Exception $e) {
            Log::error('Error checking organization CD approval: ' . $e->getMessage());
            
            // If there's a database error, check user role as fallback
            // Only organization_full role gets access
            return strtolower($user->user_role ?? '') === 'organization_full';
        }
    }

    /**
     * Try to authenticate using Accreditation Portal credentials
     * This allows organizations to login with the same email/password they created in the portal
     * 
     * @param string $username Username or email
     * @param string $password Plain text password
     * @return array
     */
    private function tryAccreditationPortalLogin($username, $password)
    {
        try {
            // Check Accreditation Portal credentials
            $credential = DB::connection('accreditation')
                ->table('account_portal_credentials')
                ->where(function($query) use ($username) {
                    $query->where('organization_email', $username)
                          ->orWhere('username', $username);
                })
                ->first();

            if (!$credential) {
                return ['success' => false, 'reason' => 'not_found'];
            }

            // Verify password - check both regular password and temp password
            $validPassword = Hash::check($password, $credential->password);
            $isTempPassword = false;
            
            // Check if temp password was used (for renewal organizations)
            if (!$validPassword && !empty($credential->temp_password)) {
                if (Hash::check($password, $credential->temp_password)) {
                    // Check if temp password has expired
                    if (!empty($credential->temp_password_expires_at)) {
                        $expiresAt = \Carbon\Carbon::parse($credential->temp_password_expires_at);
                        if ($expiresAt->isPast()) {
                            return ['success' => false, 'reason' => 'temp_password_expired', 
                                    'message' => 'Your temporary password has expired. Please request a new one from the Accreditation Portal.'];
                        }
                    }
                    $validPassword = true;
                    $isTempPassword = true;
                }
            }
            
            if (!$validPassword) {
                return ['success' => false, 'reason' => 'invalid_password'];
            }

            // Check if organization application exists and is CD approved
            $application = DB::connection('accreditation')
                ->table('organization_applications')
                ->where('organization_email', $credential->organization_email)
                ->first();

            if (!$application) {
                return ['success' => false, 'reason' => 'no_application'];
            }

            // Check CD approval status
            if (($application->cd_approval_status ?? '') !== 'approved') {
                return [
                    'success' => false, 
                    'reason' => 'not_approved',
                    'message' => 'Your organization application is still being processed. Please track your status in the Accreditation Portal.'
                ];
            }

            return [
                'success' => true,
                'credential' => $credential,
                'application' => $application,
                'is_temp_password' => $isTempPassword
            ];

        } catch (\Exception $e) {
            Log::error('Error checking Accreditation Portal credentials: ' . $e->getMessage());
            return ['success' => false, 'reason' => 'error', 'message' => $e->getMessage()];
        }
    }

    /**
     * Handle login for organization using Accreditation Portal credentials
     * Creates or updates the OrgSync+ user account and logs them in
     */
    private function handleAccreditationPortalLogin($portalResult, Request $request)
    {
        try {
            $credential = $portalResult['credential'];
            $application = $portalResult['application'];
            $isTempPassword = $portalResult['is_temp_password'] ?? false;

            // Check if user already exists in OrgSync+
            $user = User::where('user_email', $credential->organization_email)->first();

            if (!$user) {
                // Create user account in OrgSync+ with the same credentials
                $userId = 'ORG_' . str_pad($application->id, 6, '0', STR_PAD_LEFT);
                
                $user = User::create([
                    'user_id' => $userId,
                    'orgs_id' => $application->orgsync_organization_id ?? null,
                    'personnel_id' => null,
                    'complete_name' => $credential->organization_name,
                    'username' => $credential->username ?? $credential->organization_email,
                    'user_email' => $credential->organization_email,
                    'user_password' => $credential->password, // Already hashed
                    'must_change_password' => $isTempPassword, // Force password change if using temp password
                    'user_role' => 'organization',
                    'account_status' => 'active'
                ]);

                Log::info('Created OrgSync+ user from Accreditation Portal login', [
                    'user_id' => $userId,
                    'email' => $credential->organization_email,
                    'used_temp_password' => $isTempPassword
                ]);
            } else {
                // User exists - update must_change_password if using temp password
                if ($isTempPassword) {
                    $user->must_change_password = true;
                    $user->save();
                }
            }

            // If using temp password, clear it from the portal after successful login
            if ($isTempPassword) {
                try {
                    DB::connection('accreditation')
                        ->table('account_portal_credentials')
                        ->where('organization_email', $credential->organization_email)
                        ->update([
                            'temp_password' => null,
                            'temp_password_expires_at' => null,
                            'updated_at' => now()
                        ]);
                } catch (\Exception $e) {
                    Log::warning('Failed to clear temp password: ' . $e->getMessage());
                }
            }

            // Set up session
            $mustChangePassword = $isTempPassword || ($user->must_change_password ?? false);
            
            session([
                'logged_in' => true,
                'user_id' => $user->user_id,
                'username' => $user->username,
                'user_role' => 'organization',
                'user_email' => $user->user_email,
                'complete_name' => $user->complete_name,
                'department' => null,
                'orgs_id' => $user->orgs_id,
                'organization' => $credential->organization_name,
                'personnel_id' => null,
                'must_change_password' => $mustChangePassword,
                'login_time' => now(),
                'organization_logged_in' => true
            ]);

            // Log the login
            try {
                DB::table('system_logs')->insert([
                    'user_type' => 'Organization',
                    'username' => $user->username,
                    'user_role' => 'organization',
                    'action' => 'Login',
                    'details' => "Organization {$credential->organization_name} logged in using Accreditation Portal credentials" . ($isTempPassword ? ' (temporary password)' : ''),
                    'ip_address' => $request->ip(),
                    'user_agent' => $request->userAgent(),
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
            } catch (\Exception $e) {
                Log::warning('Failed to log organization login: ' . $e->getMessage());
            }

            // If password change is required, redirect to password change form
            if ($mustChangePassword) {
                return redirect()->route('user.password.change.form');
            }

            return $this->redirectToDashboard('organization');

        } catch (\Exception $e) {
            Log::error('Error handling Accreditation Portal login: ' . $e->getMessage());
            return back()->withErrors(['login' => 'An error occurred during login. Please try again.']);
        }
    }
}