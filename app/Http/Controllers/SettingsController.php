<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\OtpVerification;
use App\Models\SystemLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SettingsController extends Controller
{
    /**
     * Settings index page
     */
    public function index()
    {
        $user = $this->getCurrentUser();
        if (!$user) {
            return redirect()->route('login')->with('error', 'Please login to access settings.');
        }

        if (request()->ajax() || request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'user' => $this->formatUserData($user),
                'two_factor_enabled' => $user->two_factor_enabled ?? false,
            ]);
        }

        return view('settings.index', compact('user'));
    }

    /**
     * Get account information
     */
    public function account()
    {
        $user = $this->getCurrentUser();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Not authenticated'], 401);
        }

        return response()->json([
            'success' => true,
            'user' => $this->formatUserData($user),
        ]);
    }

    /**
     * Update account information
     */
    public function updateAccount(Request $request)
    {
        $user = $this->getCurrentUser();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Not authenticated'], 401);
        }

        $validated = $request->validate([
            'complete_name' => 'sometimes|string|max:255',
            'user_email' => 'sometimes|email|max:255',
        ]);

        try {
            // Check if this is a virtual user (file-based auth) - cannot update
            if (!$user->exists) {
                return response()->json([
                    'success' => false,
                    'message' => 'Account settings cannot be modified for this user type'
                ], 403);
            }
            
            $user->update($validated);

            // Update session if email changed
            if (isset($validated['user_email'])) {
                session(['user_email' => $validated['user_email']]);
            }

            // Log the action
            $this->logActivity('Update Account', 'User updated account information');

            return response()->json([
                'success' => true,
                'message' => 'Account updated successfully',
                'user' => $this->formatUserData($user->fresh()),
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to update account: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to update account'
            ], 500);
        }
    }

    /**
     * Get password settings
     */
    public function password()
    {
        return response()->json([
            'success' => true,
            'message' => 'Password change form',
        ]);
    }

    /**
     * Update password
     */
    public function updatePassword(Request $request)
    {
        $user = $this->getCurrentUser();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Not authenticated'], 401);
        }

        $validated = $request->validate([
            'current_password' => 'required|string',
            'password' => 'required|string|min:8|confirmed',
        ]);

        // Verify current password
        if (!Hash::check($validated['current_password'], $user->user_password)) {
            return response()->json([
                'success' => false,
                'message' => 'Current password is incorrect'
            ], 422);
        }

        try {
            // Check if this is a virtual user (file-based auth) - cannot update
            if (!$user->exists) {
                return response()->json([
                    'success' => false,
                    'message' => 'Password cannot be changed for this user type'
                ], 403);
            }
            
            $user->user_password = Hash::make($validated['password']);
            $user->save();

            // Log the action
            $this->logActivity('Password Change', 'User changed their password');

            return response()->json([
                'success' => true,
                'message' => 'Password changed successfully'
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to update password: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to update password'
            ], 500);
        }
    }

    /**
     * Get 2FA settings
     */
    public function twoFactor()
    {
        $user = $this->getCurrentUser();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Not authenticated'], 401);
        }

        return response()->json([
            'success' => true,
            'two_factor_enabled' => $user->two_factor_enabled ?? false,
            'two_factor_email' => $user->two_factor_email ?? $user->user_email,
        ]);
    }

    /**
     * Enable 2FA
     */
    public function enableTwoFactor(Request $request)
    {
        $user = $this->getCurrentUser();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Not authenticated'], 401);
        }

        $validated = $request->validate([
            'email' => 'required|email',
        ]);

        try {
            // Generate OTP and send to email
            $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
            
            // Store OTP
            OtpVerification::create([
                'user_id' => $user->user_id,
                'email' => $validated['email'],
                'otp' => Hash::make($otp),
                'purpose' => '2fa_setup',
                'expires_at' => now()->addMinutes(10),
            ]);

            // Send OTP via email
            $this->sendOtpEmail($validated['email'], $otp, $user->complete_name ?? $user->username);

            // Log the action
            $this->logActivity('2FA Setup', 'User initiated 2FA setup');

            return response()->json([
                'success' => true,
                'message' => 'Verification code sent to your email. Please verify to complete 2FA setup.',
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to enable 2FA: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to send verification code'
            ], 500);
        }
    }

    /**
     * Verify 2FA setup
     */
    public function verifyTwoFactor(Request $request)
    {
        $user = $this->getCurrentUser();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Not authenticated'], 401);
        }

        $validated = $request->validate([
            'otp' => 'required|string|size:6',
            'email' => 'required|email',
        ]);

        try {
            // Find the OTP record
            $otpRecord = OtpVerification::where('user_id', $user->user_id)
                ->where('email', $validated['email'])
                ->where('purpose', '2fa_setup')
                ->where('expires_at', '>', now())
                ->where('used_at', null)
                ->latest()
                ->first();

            if (!$otpRecord || !Hash::check($validated['otp'], $otpRecord->otp)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid or expired verification code'
                ], 422);
            }

            // Mark OTP as used
            $otpRecord->update(['used_at' => now()]);

            // Check if this is a virtual user (file-based auth) - cannot update
            if (!$user->exists) {
                return response()->json([
                    'success' => false,
                    'message' => '2FA cannot be enabled for this user type'
                ], 403);
            }

            // Enable 2FA for user
            $user->two_factor_enabled = true;
            $user->two_factor_email = $validated['email'];
            $user->save();

            // Log the action
            $this->logActivity('2FA Enabled', 'User successfully enabled 2FA');

            return response()->json([
                'success' => true,
                'message' => 'Two-factor authentication enabled successfully!'
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to verify 2FA: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to verify code'
            ], 500);
        }
    }

    /**
     * Disable 2FA
     */
    public function disableTwoFactor(Request $request)
    {
        $user = $this->getCurrentUser();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Not authenticated'], 401);
        }

        $validated = $request->validate([
            'password' => 'required|string',
        ]);

        // Verify password
        if (!Hash::check($validated['password'], $user->user_password)) {
            return response()->json([
                'success' => false,
                'message' => 'Password is incorrect'
            ], 422);
        }

        try {
            // Check if this is a virtual user (file-based auth) - cannot update
            if (!$user->exists) {
                return response()->json([
                    'success' => false,
                    'message' => '2FA cannot be disabled for this user type'
                ], 403);
            }
            
            $user->two_factor_enabled = false;
            $user->two_factor_email = null;
            $user->save();

            // Log the action
            $this->logActivity('2FA Disabled', 'User disabled 2FA');

            return response()->json([
                'success' => true,
                'message' => 'Two-factor authentication disabled'
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to disable 2FA: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to disable 2FA'
            ], 500);
        }
    }

    /**
     * Get current user
     */
    private function getCurrentUser()
    {
        $user = Auth::user();
        if (!$user) {
            $userId = session('user_id');
            if ($userId) {
                $user = User::find($userId);
            }
        }
        
        // Fallback for file-based authentication (SAS, IT Admin, Campus Director)
        // These users don't have user_id in session but have username
        if (!$user && session('username') && session('user_role')) {
            $user = User::where('username', session('username'))->first();
            
            // If still no user found, create a virtual user object for display purposes
            if (!$user) {
                $user = new User();
                $user->username = session('username');
                $user->complete_name = ucwords(str_replace('_', ' ', session('username')));
                $user->user_email = session('user_email', '');
                $user->user_role = session('user_role');
                $user->two_factor_enabled = false;
            }
        }
        
        return $user;
    }

    /**
     * Format user data for response
     */
    private function formatUserData($user)
    {
        return [
            'user_id' => $user->user_id,
            'username' => $user->username,
            'complete_name' => $user->complete_name,
            'user_email' => $user->user_email,
            'user_role' => $user->user_role,
            'organization' => $user->organization,
            'department' => $user->department,
            'account_status' => $user->account_status,
            'last_login_at' => $user->last_login_at,
            'two_factor_enabled' => $user->two_factor_enabled ?? false,
        ];
    }

    /**
     * Log activity
     */
    private function logActivity($action, $details)
    {
        try {
            SystemLog::logActivity(
                ucfirst(session('user_role', 'User')),
                session('username'),
                session('user_role', 'user'),
                $action,
                $details,
                request()->ip(),
                request()->userAgent(),
                []
            );
        } catch (\Exception $e) {
            Log::warning('Failed to log activity: ' . $e->getMessage());
        }
    }

    /**
     * Send OTP email
     */
    private function sendOtpEmail($email, $otp, $name)
    {
        try {
            Mail::send([], [], function ($message) use ($email, $otp, $name) {
                $message->to($email)
                    ->subject('OrgSync+ - Two-Factor Authentication Setup')
                    ->html("
                        <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto;'>
                            <div style='background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 30px; text-align: center;'>
                                <h1 style='color: white; margin: 0;'>OrgSync+</h1>
                            </div>
                            <div style='padding: 30px; background: #f8f9fa;'>
                                <h2 style='color: #333;'>Hello {$name},</h2>
                                <p style='color: #666;'>You are setting up Two-Factor Authentication for your account.</p>
                                <p style='color: #666;'>Your verification code is:</p>
                                <div style='background: #fff; padding: 20px; text-align: center; border-radius: 8px; margin: 20px 0;'>
                                    <h1 style='color: #667eea; letter-spacing: 8px; margin: 0;'>{$otp}</h1>
                                </div>
                                <p style='color: #999; font-size: 14px;'>This code will expire in 10 minutes.</p>
                                <p style='color: #999; font-size: 14px;'>If you did not request this, please ignore this email.</p>
                            </div>
                        </div>
                    ");
            });
        } catch (\Exception $e) {
            Log::error('Failed to send OTP email: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Get PIN status (for Campus Director)
     */
    public function getPin()
    {
        $user = $this->getCurrentUser();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Not authenticated'], 401);
        }

        return response()->json([
            'success' => true,
            'pin_enabled' => !empty($user->approval_pin),
            'user_role' => session('user_role'),
        ]);
    }

    /**
     * Setup PIN for Campus Director approvals
     */
    public function setupPin(Request $request)
    {
        $user = $this->getCurrentUser();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Not authenticated'], 401);
        }

        // Only Campus Directors can set up approval PINs
        $userRole = strtolower(session('user_role', ''));
        if (!in_array($userRole, ['campus director', 'director', 'college dean'])) {
            return response()->json([
                'success' => false,
                'message' => 'PIN setup is only available for Campus Directors and College Deans'
            ], 403);
        }

        $validated = $request->validate([
            'pin' => 'required|string|size:6|regex:/^[0-9]+$/',
            'confirm_pin' => 'required|same:pin',
        ]);

        try {
            // Check if this is a virtual user (file-based auth) - store in session
            if (!$user->exists) {
                // For file-based auth users, store hashed PIN in session
                session(['approval_pin' => Hash::make($validated['pin'])]);
                
                $this->logActivity('PIN Setup', 'User set up approval PIN (session-based)');

                return response()->json([
                    'success' => true,
                    'message' => 'Approval PIN set up successfully! You can now use it for approvals.'
                ]);
            }

            // For database users, store in database
            $user->approval_pin = Hash::make($validated['pin']);
            $user->save();

            $this->logActivity('PIN Setup', 'User set up approval PIN');

            return response()->json([
                'success' => true,
                'message' => 'Approval PIN set up successfully! You can now use it for approvals.'
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to setup PIN: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to set up PIN'
            ], 500);
        }
    }

    /**
     * Verify PIN for approval process
     */
    public function verifyPin(Request $request)
    {
        $user = $this->getCurrentUser();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Not authenticated'], 401);
        }

        $validated = $request->validate([
            'pin' => 'required|string|size:6',
        ]);

        try {
            $storedPin = null;
            
            // Check session first (for file-based auth users)
            if (session('approval_pin')) {
                $storedPin = session('approval_pin');
            } elseif ($user->exists && $user->approval_pin) {
                $storedPin = $user->approval_pin;
            }

            if (!$storedPin) {
                return response()->json([
                    'success' => false,
                    'message' => 'No PIN has been set up. Please configure your PIN in Security settings first.'
                ], 422);
            }

            if (!Hash::check($validated['pin'], $storedPin)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid PIN'
                ], 422);
            }

            return response()->json([
                'success' => true,
                'message' => 'PIN verified successfully'
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to verify PIN: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to verify PIN'
            ], 500);
        }
    }

    /**
     * Disable PIN
     */
    public function disablePin(Request $request)
    {
        $user = $this->getCurrentUser();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Not authenticated'], 401);
        }

        $validated = $request->validate([
            'pin' => 'required|string|size:6',
        ]);

        try {
            $storedPin = null;
            
            // Check session first (for file-based auth users)
            if (session('approval_pin')) {
                $storedPin = session('approval_pin');
            } elseif ($user->exists && $user->approval_pin) {
                $storedPin = $user->approval_pin;
            }

            if (!$storedPin || !Hash::check($validated['pin'], $storedPin)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid PIN'
                ], 422);
            }

            // Clear PIN
            if (session('approval_pin')) {
                session()->forget('approval_pin');
            }
            
            if ($user->exists) {
                $user->approval_pin = null;
                $user->save();
            }

            $this->logActivity('PIN Disabled', 'User disabled approval PIN');

            return response()->json([
                'success' => true,
                'message' => 'Approval PIN has been disabled'
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to disable PIN: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to disable PIN'
            ], 500);
        }
    }
}
