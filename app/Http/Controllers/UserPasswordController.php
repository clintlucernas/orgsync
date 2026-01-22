<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\SystemLog;

class UserPasswordController extends Controller
{
    // Show change password form for logged-in users
    public function showChangeForm()
    {
        // Check if user is logged in via session
        if (!session('logged_in') || !session('user_id')) {
            return redirect()->route('login')->with('error', 'Please login to change your password.');
        }
        
        return view('auth.change-password');
    }

    // Process password change
    public function change(Request $request)
    {
        $request->validate([
            'password' => 'required|string|min:8|confirmed',
        ]);

        // Check session-based authentication
        if (!session('logged_in') || !session('user_id')) {
            return redirect()->route('login')->with('error', 'Please login to change your password.');
        }

        $userId = session('user_id');
        
        // Get user from database
        $user = User::where('user_id', $userId)->first();
        
        if (!$user) {
            return redirect()->route('login')->with('error', 'User not found. Please login again.');
        }

        try {
            $hashedPassword = Hash::make($request->password);
            
            $user->user_password = $hashedPassword;
            $user->must_change_password = false;
            $user->save();
            
            // Update session to reflect password change is no longer required
            session(['must_change_password' => false]);

            // If this is an organization user, also update the password in Accreditation Portal
            if ($user->user_role === 'organization' && $user->user_email) {
                try {
                    DB::connection('accreditation')
                        ->table('account_portal_credentials')
                        ->where('organization_email', $user->user_email)
                        ->update([
                            'password' => $hashedPassword,
                            'temp_password' => null,
                            'temp_password_expires_at' => null,
                            'updated_at' => now()
                        ]);
                    
                    Log::info('Updated Accreditation Portal password for organization', [
                        'email' => $user->user_email
                    ]);
                } catch (\Exception $portalError) {
                    Log::warning('Failed to update Accreditation Portal password: ' . $portalError->getMessage());
                    // Don't fail the whole operation if portal update fails
                }
            }

            // Log the password change
            try {
                SystemLog::logActivity(
                    ucfirst($user->user_role ?? 'User'),
                    $user->username,
                    $user->user_role ?? 'user',
                    'Password Change',
                    'User changed their password (first-time login)',
                    $request->ip(),
                    $request->userAgent(),
                    []
                );
            } catch (\Exception $logError) {
                Log::warning('Failed to log password change: ' . $logError->getMessage());
            }

            // Redirect based on user role
            $redirectRoute = $this->getRedirectRouteByRole($user->user_role);
            
            return redirect()->route($redirectRoute)->with('success', 'Password changed successfully. Welcome to your dashboard!');
        } catch (\Exception $e) {
            Log::error('Failed to change user password: ' . $e->getMessage());
            return back()->with('error', 'Failed to update password. Please try again.');
        }
    }

    /**
     * Get the appropriate dashboard route based on user role
     */
    private function getRedirectRouteByRole($role)
    {
        $role = strtolower($role ?? '');
        
        return match($role) {
            'organization', 'organization_limited', 'organization_full' => 'dashboard.student-organization',
            'adviser' => 'dashboard.adviser',
            'college dean' => 'dashboard.dean',
            'campus director', 'director' => 'director.dashboard',
            'sas', 'co-sas' => 'dashboard.admin',
            // Note: IT Admin uses separate IT Admin Portal (orgsync-it-admin)
            'student' => 'dashboard.student',
            default => 'dashboard.student-organization',
        };
    }
}
