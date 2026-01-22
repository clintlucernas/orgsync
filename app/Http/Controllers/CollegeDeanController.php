<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use App\Models\User;
use Carbon\Carbon;

class CollegeDeanController extends Controller
{
    /**
     * Generate college dean invitation
     */
    public function generateInvitation(Request $request)
    {
        $request->validate([
            'college' => 'required|string',
            'token' => 'required|string|size:64',
            'dean_email' => 'required|email'
        ]);

        try {
            // Check if there's already a pending invitation for this college
            $existingInvitation = DB::table('college_dean_invitations')
                ->where('college', $request->college)
                ->where('status', 'pending')
                ->where('expires_at', '>', now())
                ->first();

            if ($existingInvitation) {
                return response()->json([
                    'success' => false,
                    'message' => 'There is already a pending invitation for this college'
                ], 400);
            }

            // Create invitation
            DB::table('college_dean_invitations')->insert([
                'token' => $request->token,
                'college' => $request->college,
                'dean_email' => $request->dean_email,
                'invited_by' => session('username', 'SAS Admin'),
                'status' => 'pending',
                'expires_at' => Carbon::now()->addDays(7), // Expires in 7 days
                'created_at' => now(),
                'updated_at' => now()
            ]);

            $invitationLink = url("/college-dean/invitation/{$request->token}");

            // Send email invitation
            $emailSent = false;
            $emailError = null;
            
            try {
                // Send email synchronously using the Mail facade
                Mail::to($request->dean_email)->send(new \App\Mail\CollegeDeanInvitation([
                    'college' => $request->college,
                    'invitation_link' => $invitationLink,
                    'expires_at' => Carbon::now()->addDays(7)->format('F d, Y'),
                    'dean_email' => $request->dean_email
                ]));
                $emailSent = true;
                
                Log::info('College Dean invitation email sent', [
                    'college' => $request->college,
                    'email' => $request->dean_email
                ]);
            } catch (\Exception $mailError) {
                Log::error('Failed to send invitation email: ' . $mailError->getMessage(), [
                    'email' => $request->dean_email,
                    'error' => $mailError->getMessage(),
                    'trace' => $mailError->getTraceAsString()
                ]);
                $emailError = $mailError->getMessage();
                $emailSent = false;
            }

            $message = 'Invitation generated successfully!';
            if ($emailSent) {
                $message .= ' Email sent to ' . $request->dean_email;
            } else {
                $message .= ' However, email could not be sent. Please share the invitation link manually.';
            }

            return response()->json([
                'success' => true,
                'message' => $message,
                'invitation_link' => $invitationLink,
                'email_sent' => $emailSent,
                'email_error' => $emailError
            ]);

        } catch (\Exception $e) {
            Log::error('Error generating college dean invitation: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to generate invitation'
            ], 500);
        }
    }

    /**
     * List all college deans and invitations
     */
    public function list()
    {
        try {
            // Get all college deans
            $deans = User::where('user_role', 'college dean')
                ->select('user_id', 'complete_name', 'user_email', 'department', 'account_status')
                ->get();

            // Get all invitations
            $invitations = DB::table('college_dean_invitations')
                ->orderBy('created_at', 'desc')
                ->get();

            return response()->json([
                'success' => true,
                'deans' => $deans,
                'invitations' => $invitations
            ]);

        } catch (\Exception $e) {
            Log::error('Error listing college deans: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to load college dean data'
            ], 500);
        }
    }

    /**
     * Revoke invitation
     */
    public function revokeInvitation($token)
    {
        try {
            Log::info('Attempting to revoke invitation', ['token' => substr($token, 0, 20) . '...']);

            $invitation = DB::table('college_dean_invitations')
                ->where('token', $token)
                ->first();

            if (!$invitation) {
                Log::warning('Invitation not found for revoke', ['token' => substr($token, 0, 20) . '...']);
                return response()->json([
                    'success' => false,
                    'message' => 'Invitation not found'
                ], 404);
            }

            if ($invitation->status !== 'pending') {
                Log::warning('Attempted to revoke non-pending invitation', [
                    'token' => substr($token, 0, 20) . '...',
                    'status' => $invitation->status
                ]);
                return response()->json([
                    'success' => false,
                    'message' => 'Only pending invitations can be revoked. This invitation is already ' . $invitation->status . '.'
                ], 400);
            }

            // Update invitation status to revoked (not expired, to distinguish from time expiry)
            DB::table('college_dean_invitations')
                ->where('token', $token)
                ->update([
                    'status' => 'revoked',
                    'revoked_by' => session('username', 'SAS Admin'),
                    'revoked_at' => now(),
                    'updated_at' => now()
                ]);

            Log::info('Invitation revoked successfully', [
                'college' => $invitation->college,
                'revoked_by' => session('username', 'SAS Admin')
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Invitation for ' . $invitation->college . ' has been revoked successfully'
            ]);

        } catch (\Exception $e) {
            Log::error('Error revoking invitation: ' . $e->getMessage(), [
                'token' => substr($token, 0, 20) . '...',
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Failed to revoke invitation: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Show invitation acceptance page
     */
    public function showInvitation($token)
    {
        $invitation = DB::table('college_dean_invitations')
            ->where('token', $token)
            ->first();

        if (!$invitation) {
            abort(404, 'Invitation not found');
        }

        if ($invitation->status !== 'pending') {
            return view('college-dean.invitation-invalid', [
                'reason' => $invitation->status === 'accepted' ? 'already_accepted' : 'expired'
            ]);
        }

        if (Carbon::parse($invitation->expires_at)->isPast()) {
            DB::table('college_dean_invitations')
                ->where('token', $token)
                ->update(['status' => 'expired', 'updated_at' => now()]);

            return view('college-dean.invitation-invalid', ['reason' => 'expired']);
        }

        // Check if a dean already exists for this college
        $existingDean = User::where('user_role', 'college dean')
            ->where('department', $invitation->college)
            ->first();

        if ($existingDean) {
            // Mark the invitation as expired since a dean already exists
            DB::table('college_dean_invitations')
                ->where('token', $token)
                ->update(['status' => 'expired', 'updated_at' => now()]);

            return view('college-dean.invitation-invalid', [
                'reason' => 'dean_exists',
                'college' => $invitation->college
            ]);
        }

        return view('college-dean.invitation', [
            'invitation' => $invitation,
            'token' => $token
        ]);
    }

    /**
     * Accept invitation and create account
     */
    public function acceptInvitation(Request $request, $token)
    {
        Log::info('Accept invitation attempt', [
            'token' => substr($token, 0, 30) . '...',
            'email' => $request->email,
            'complete_name' => $request->complete_name
        ]);

        // Check for duplicate email before validation to provide clearer error
        $existingEmail = User::where('user_email', $request->email)->first();
        if ($existingEmail) {
            Log::warning('College dean invitation rejected - email already in use', [
                'email' => $request->email,
                'existing_user_id' => $existingEmail->user_id,
                'existing_username' => $existingEmail->username
            ]);
            return response()->json([
                'success' => false,
                'message' => 'This email address is already registered in the system. Please use a different email address or contact the SAS administrator for assistance.'
            ], 422);
        }

        $request->validate([
            'complete_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,user_email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        // No domain restriction: allow personal or official email addresses for college dean accounts
        $email = strtolower(trim($request->email));

        try {
            $invitation = DB::table('college_dean_invitations')
                ->where('token', $token)
                ->where('status', 'pending')
                ->first();

            if (!$invitation || Carbon::parse($invitation->expires_at)->isPast()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid or expired invitation'
                ], 400);
            }

            // Check if college already has a dean
            $existingDean = User::where('user_role', 'college dean')
                ->where('department', $invitation->college)
                ->first();

            if ($existingDean) {
                return response()->json([
                    'success' => false,
                    'message' => 'This college already has an assigned dean'
                ], 400);
            }

            // Generate user_id
            $latestUser = User::orderBy('user_id', 'desc')->first();
            $lastNumber = $latestUser ? (int) preg_replace('/[^0-9]/', '', $latestUser->user_id) : 0;
            $userId = 'USR' . str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);

            // Generate username
            $nameParts = explode(' ', trim($request->complete_name));
            $firstName = strtolower($nameParts[0] ?? 'dean');
            $lastName = strtolower($nameParts[count($nameParts) - 1] ?? '');
            $baseUsername = $firstName . '.' . $lastName . '.dean';
            
            $username = $baseUsername;
            $counter = 1;
            while (User::where('username', $username)->exists()) {
                $username = $baseUsername . $counter;
                $counter++;
            }

            // Create user account
            $user = User::create([
                'user_id' => $userId,
                'complete_name' => $request->complete_name,
                'username' => $username,
                'user_email' => $request->email,
                'user_password' => Hash::make($request->password),
                'user_role' => 'college dean',
                'department' => $invitation->college,
                'account_status' => 'active',
                'must_change_password' => false,
                'created_by' => 'system',
                'academic_year' => date('Y'),
            ]);

            // Update invitation status
            DB::table('college_dean_invitations')
                ->where('token', $token)
                ->update([
                    'status' => 'accepted',
                    'accepted_by_email' => $request->email,
                    'created_user_id' => $user->user_id,
                    'accepted_at' => now(),
                    'updated_at' => now()
                ]);

            return response()->json([
                'success' => true,
                'message' => 'Account created successfully! You can now log in.',
                'username' => $username
            ]);

        } catch (\Exception $e) {
            Log::error('Error accepting invitation: ' . $e->getMessage(), [
                'token' => substr($token, 0, 30) . '...',
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Failed to create account: ' . $e->getMessage()
            ], 500);
        }
    }
}
