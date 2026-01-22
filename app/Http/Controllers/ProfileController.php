<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\OrganizationApplication;
use App\Models\SystemLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    /**
     * Get user profile
     */
    public function index()
    {
        $profile = $this->getProfileData();
        
        if (!$profile) {
            return response()->json(['success' => false, 'message' => 'Not authenticated'], 401);
        }

        if (request()->ajax() || request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'profile' => $profile,
            ]);
        }

        return view('profile.index', compact('profile'));
    }

    /**
     * Get profile as partial view
     */
    public function partial()
    {
        $profile = $this->getProfileData();
        
        if (!$profile) {
            return response()->json(['success' => false, 'message' => 'Not authenticated'], 401);
        }

        return view('profile.partial', compact('profile'));
    }

    /**
     * Update profile
     */
    public function update(Request $request)
    {
        $user = $this->getCurrentUser();
        
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Not authenticated'], 401);
        }

        $validated = $request->validate([
            'complete_name' => 'sometimes|string|max:255',
            'user_email' => 'sometimes|email|max:255',
            'department' => 'sometimes|string|max:255|nullable',
        ]);

        try {
            $user->update($validated);

            // Update session data
            if (isset($validated['user_email'])) {
                session(['user_email' => $validated['user_email']]);
            }

            // Log the action
            $this->logActivity('Profile Update', 'User updated their profile');

            return response()->json([
                'success' => true,
                'message' => 'Profile updated successfully',
                'profile' => $this->getProfileData(),
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to update profile: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to update profile'
            ], 500);
        }
    }

    /**
     * Upload avatar
     */
    public function uploadAvatar(Request $request)
    {
        $request->validate([
            'avatar' => 'required|image|max:2048', // 2MB max
        ]);

        $user = $this->getCurrentUser();
        
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Not authenticated'], 401);
        }

        try {
            // Delete old avatar if exists
            if ($user->avatar_path) {
                Storage::disk('public')->delete($user->avatar_path);
            }

            // Store new avatar
            $path = $request->file('avatar')->store('avatars', 'public');
            
            $user->avatar_path = $path;
            $user->save();

            return response()->json([
                'success' => true,
                'message' => 'Avatar uploaded successfully',
                'avatar_url' => asset('storage/' . $path),
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to upload avatar: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to upload avatar'
            ], 500);
        }
    }

    /**
     * Get profile data based on user type
     */
    private function getProfileData()
    {
        $user = $this->getCurrentUser();
        $userRole = session('user_role');
        $organizationId = session('organization_id');

        if (!$user && !$organizationId) {
            return null;
        }

        $profile = [
            'type' => 'user',
            'role' => $userRole,
            'role_display' => $this->formatRoleDisplay($userRole),
        ];

        if ($user) {
            $profile['user'] = [
                'user_id' => $user->user_id,
                'username' => $user->username,
                'complete_name' => $user->complete_name,
                'email' => $user->user_email,
                'department' => $user->department,
                'account_status' => $user->account_status,
                'avatar_url' => $user->avatar_path ? asset('storage/' . $user->avatar_path) : null,
                'last_login' => $user->last_login_at,
                'created_at' => $user->user_created_at,
                'two_factor_enabled' => $user->two_factor_enabled ?? false,
            ];
        }

        // Add organization info for organization users
        if ($organizationId && in_array(strtolower($userRole), ['organization', 'organization_limited', 'organization_full'])) {
            $org = OrganizationApplication::find($organizationId);
            if ($org) {
                $profile['type'] = 'organization';
                $profile['organization'] = [
                    'id' => $org->id,
                    'name' => $org->organization_name,
                    'abbreviation' => $org->abbreviation,
                    'email' => $org->organization_email ?? $org->email_address,
                    'type' => $org->organization_type,
                    'classification' => $org->org_classification,
                    'college' => $org->college,
                    'department' => $org->department,
                    'status' => $org->status ?? $org->final_status,
                    'logo_url' => $org->logo_path ? asset('storage/' . $org->logo_path) : null,
                    'adviser_name' => $org->adviser_name,
                    'sas_approval_status' => $org->sas_approval_status,
                    'cd_approval_status' => $org->cd_approval_status,
                    'created_at' => $org->created_at,
                ];
            }
        }

        return $profile;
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
        return $user;
    }

    /**
     * Format role for display
     */
    private function formatRoleDisplay($role)
    {
        $role = strtolower($role ?? '');
        
        return match($role) {
            'organization' => 'Student Organization',
            'organization_limited' => 'Student Organization (Limited Access)',
            'organization_full' => 'Student Organization (Full Access)',
            'adviser' => 'Adviser',
            'college dean' => 'College Dean',
            'campus director', 'director' => 'Campus Director',
            'sas' => 'SAS Administrator',
            'co-sas' => 'Co-SAS Staff',
            'it' => 'IT Administrator',
            'student' => 'Student',
            default => ucfirst($role),
        };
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
}
