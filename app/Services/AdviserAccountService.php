<?php

namespace App\Services;

use App\Models\User;
use App\Models\Adviser;
use App\Models\AdviserDetail;
use App\Models\Organization;
use App\Models\OrganizationDetail;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AdviserAccountService
{
    /**
     * Create adviser account and send credentials via email
     *
     * @param string $adviserName
     * @param string $adviserEmail
     * @param string $adviserDepartment
     * @param string $orgAbbreviation
     * @param string $orgName
     * @param int|null $orgsSeqId Optional organization seq_id to link adviser directly
     * @return array
     */
    public function createAdviserAccount($adviserName, $adviserEmail, $adviserDepartment, $orgAbbreviation, $orgName, $orgsSeqId = null)
    {
        try {
            // Check if user with this email already exists
            $existingUser = User::where('user_email', $adviserEmail)->first();
            
            if ($existingUser) {
                // User already exists with this email
                Log::warning('Adviser email already exists in system', [
                    'existing_username' => $existingUser->username,
                    'existing_role' => $existingUser->user_role,
                    'existing_name' => $existingUser->complete_name,
                    'adviser_email' => $adviserEmail,
                    'new_adviser_name' => $adviserName
                ]);
                
                // If existing user is already an adviser for this org, just resend credentials
                if ($existingUser->user_role === 'adviser' && $existingUser->organization === $orgAbbreviation) {
                    $temporaryPassword = $this->generateTemporaryPassword($orgAbbreviation);
                    
                    // Update password and send new credentials
                    $existingUser->update([
                        'user_password' => Hash::make($temporaryPassword),
                        'must_change_password' => true,
                    ]);

                    // Check if adviser records exist, create/update them
                    // Resolve organization by full name first, then fallback to details
                    $organization = Organization::where('orgs_name', 'LIKE', "%{$orgName}%")->first();
                    if (!$organization) {
                        $orgDetail = OrganizationDetail::where('orgs_name', 'LIKE', "%{$orgName}%")->first();
                        $organization = $orgDetail ? Organization::where('orgs_details_id', $orgDetail->orgs_details_id)->first() : null;
                    }
                    // Use seq_id (integer) for adviser table, not orgs_id (varchar)
                    $orgsSeqId = $organization ? $organization->seq_id : null;
                    
                    $adviser = Adviser::where('user_id', $existingUser->user_id)->first();
                    
                    if (!$adviser) {
                        // Create adviser record if it doesn't exist
                        $adviser = Adviser::create([
                            'user_id' => $existingUser->user_id,
                            'orgs_id' => $orgsSeqId,
                            'name' => $adviserName,
                            'email' => $adviserEmail,
                        ]);
                    } else {
                        // Update existing adviser record
                        $adviser->update([
                            'orgs_id' => $orgsSeqId,
                            'name' => $adviserName,
                            'email' => $adviserEmail,
                        ]);
                    }
                    
                    $emailResult = $this->sendCredentialsEmail($existingUser, $temporaryPassword, $orgName, $orgAbbreviation);
                    
                    Log::info('Adviser credentials resent to existing account with updated adviser records', [
                        'username' => $existingUser->username,
                        'email' => $adviserEmail,
                        'adviser_id' => $adviser->id,
                        'email_sent' => $emailResult['success'],
                        'email_message' => $emailResult['message']
                    ]);
                    
                    return [
                        'success' => true,
                        'message' => 'Adviser credentials resent to existing account',
                        'username' => $existingUser->username,
                        'user_id' => $existingUser->user_id,
                        'adviser_id' => $adviser->id,
                        'is_existing' => true,
                        'email_sent' => $emailResult['success'],
                        'email_message' => $emailResult['message']
                    ];
                }
                
                // Email is used by another user/role - cannot create adviser account
                return [
                    'success' => false,
                    'message' => "Email {$adviserEmail} is already registered to {$existingUser->complete_name} ({$existingUser->user_role}). Please use a different email address.",
                    'is_duplicate' => true
                ];
            }

            // Generate username from adviser name only (no abbreviation)
            $nameParts = explode(' ', trim($adviserName));
            $firstName = strtolower($nameParts[0] ?? 'adviser');
            $lastName = strtolower($nameParts[count($nameParts) - 1] ?? '');
            
            // Username format: firstname.lastname or firstname only
            if ($firstName !== $lastName && !empty($lastName)) {
                $baseUsername = $firstName . '.' . $lastName;
            } else {
                $baseUsername = $firstName;
            }
            
            // Fallback if username generation failed
            if (empty($baseUsername) || $baseUsername === '.') {
                $baseUsername = 'adviser';
            }
            
            $username = $baseUsername;
            
            // Ensure username is unique
            $counter = 1;
            while (User::where('username', $username)->exists()) {
                $username = $baseUsername . $counter;
                $counter++;
            }

            // Generate temporary password
            $temporaryPassword = $this->generateTemporaryPassword($orgAbbreviation);

            // Generate unique user_id
            $userId = $this->generateUserId();

            // Create user account
            $user = User::create([
                'user_id' => $userId,
                'complete_name' => $adviserName,
                'username' => $username,
                'user_email' => $adviserEmail,
                'user_password' => Hash::make($temporaryPassword),
                'user_role' => 'adviser',
                'department' => $adviserDepartment,
                'organization' => $orgAbbreviation,
                'account_status' => 'active',
                'must_change_password' => true,
                'created_by' => 'system',
                'academic_year' => date('Y'),
            ]);

            // Get organization ID - use provided orgsSeqId if available, otherwise search by name
            if (!$orgsSeqId) {
                $organization = Organization::where('orgs_name', 'LIKE', "%{$orgName}%")->first();
                if (!$organization) {
                    $orgDetail = OrganizationDetail::where('orgs_name', 'LIKE', "%{$orgName}%")->first();
                    $organization = $orgDetail ? Organization::where('orgs_details_id', $orgDetail->orgs_details_id)->first() : null;
                }
                // Use seq_id (integer) for adviser table, not orgs_id (varchar)
                $orgsSeqId = $organization ? $organization->seq_id : null;
            }

            // Ensure orgsSeqId is not null; some older applications don't have an org seq mapping
            if (is_null($orgsSeqId)) {
                $orgsSeqId = 0;
            }
            // Create record in adviser table
            $adviser = Adviser::create([
                'user_id' => $userId,
                'orgs_id' => $orgsSeqId,
                'name' => $adviserName,
                'email' => $adviserEmail,
            ]);

            // Send credentials email and capture result
            $emailResult = $this->sendCredentialsEmail($user, $temporaryPassword, $orgName, $orgAbbreviation);

            Log::info('Adviser account created successfully', [
                'adviser_name' => $adviserName,
                'username' => $username,
                'email' => $adviserEmail,
                'organization' => $orgName,
                'adviser_id' => $adviser->id,
                'user_id' => $userId,
                'orgs_id' => $orgsSeqId,
                'email_sent' => $emailResult['success'],
                'email_message' => $emailResult['message']
            ]);

            return [
                'success' => true,
                'message' => 'Adviser account created successfully',
                'username' => $username,
                'user_id' => $user->user_id,
                'adviser_id' => $adviser->id,
                'email_sent' => $emailResult['success'],
                'email_message' => $emailResult['message']
            ];

        } catch (\Exception $e) {
            Log::error('Failed to create adviser account: ' . $e->getMessage(), [
                'adviser_name' => $adviserName,
                'email' => $adviserEmail,
                'trace' => $e->getTraceAsString()
            ]);

            return [
                'success' => false,
                'message' => 'Failed to create adviser account: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Generate unique user ID for adviser
     *
     * @return string
     */
    private function generateUserId()
    {
        // Get the latest user ID
        $latestUser = User::orderBy('user_id', 'desc')->first();
        
        if (!$latestUser) {
            return 'USR0001';
        }
        
        // Extract number from user_id (e.g., USR0001 -> 1)
        $lastNumber = (int) preg_replace('/[^0-9]/', '', $latestUser->user_id);
        $nextNumber = $lastNumber + 1;
        
        // Format with leading zeros
        return 'USR' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Generate unique adviser ID
     *
     * @return int
     */
    private function generateAdviserId()
    {
        // Get the latest adviser ID
        $latestAdviser = Adviser::orderBy('id', 'desc')->first();
        
        if (!$latestAdviser) {
            return 1;
        }
        
        return $latestAdviser->id + 1;
    }

    /**
     * Generate unique adviser detail ID
     *
     * @return int
     */
    private function generateAdviserDetailId()
    {
        // Get the latest adviser_details ID
        $latestDetail = AdviserDetail::orderBy('id', 'desc')->first();
        
        if (!$latestDetail) {
            return 1;
        }
        
        return $latestDetail->id + 1;
    }

    /**
     * Generate temporary password for adviser
     * Format: {organization_abbreviation}.orgsync2025
     *
     * @param string $orgAbbreviation
     * @return string
     */
    private function generateTemporaryPassword($orgAbbreviation)
    {
        // Clean and format the abbreviation (uppercase, remove special characters except letters/numbers)
        $cleanAbbrev = preg_replace('/[^A-Za-z0-9]/', '', $orgAbbreviation);
        $cleanAbbrev = strtoupper($cleanAbbrev);
        
        // If abbreviation is empty, use default
        if (empty($cleanAbbrev)) {
            $cleanAbbrev = 'ORG';
        }
        
        return $cleanAbbrev . '.orgsync2025';
    }

    /**
     * Send login credentials to adviser via email
     *
     * @param User $user
     * @param string $temporaryPassword
     * @param string $orgName
     * @param string $orgAbbreviation
     * @return array ['success' => bool, 'message' => string]
     */
    private function sendCredentialsEmail($user, $temporaryPassword, $orgName, $orgAbbreviation)
    {
        try {
            // Validate email before attempting to send
            if (empty($user->user_email) || !filter_var($user->user_email, FILTER_VALIDATE_EMAIL)) {
                Log::error('Invalid adviser email address', [
                    'email' => $user->user_email,
                    'username' => $user->username
                ]);
                return [
                    'success' => false,
                    'message' => 'Invalid adviser email address: ' . ($user->user_email ?? 'empty')
                ];
            }

            $emailData = [
                'name' => $user->complete_name,
                'username' => $user->username,
                'password' => $temporaryPassword,
                'email' => $user->user_email,
                'organization_name' => $orgName,
                'organization_abbreviation' => $orgAbbreviation,
                'login_url' => url('/login')
            ];

            Log::info('Attempting to send adviser credentials email via Mailable', [
                'email' => $user->user_email,
                'username' => $user->username,
                'organization' => $orgName
            ]);

            try {
                // Use the Mailable class so the mailer config, from address and queueing work consistently
                $mailable = new \App\Mail\AdviserAccountCreated(
                    $user->complete_name,
                    $user->username,
                    $temporaryPassword,
                    $orgName,
                    $orgAbbreviation
                );
                // Explicitly set 'from' to the system email if not configured properly
                if (config('mail.from.address')) {
                    $mailable->from(config('mail.from.address'), config('mail.from.name'));
                }

                Mail::to($user->user_email)->send($mailable);

                Log::info('Adviser credentials email sent successfully (Mailable)', [
                    'email' => $user->user_email,
                    'username' => $user->username
                ]);

                return [
                    'success' => true,
                    'message' => 'Email sent successfully to ' . $user->user_email
                ];
            } catch (\Exception $mailableEx) {
                // Log and attempt fallback to the legacy template send
                Log::warning('Mailable send failed, attempting fallback Mail::send: ' . $mailableEx->getMessage(), ['trace' => $mailableEx->getTraceAsString()]);
                try {
                    Mail::send('emails.adviser-credentials', $emailData, function ($message) use ($user, $orgName) {
                        $message->to($user->user_email, $user->complete_name)
                            ->subject('You Have Been Selected as Adviser for ' . $orgName . ' - OrgSync+ Login Credentials');
                    });

                    Log::info('Adviser credentials email sent successfully (fallback Mail::send)', [
                        'email' => $user->user_email,
                        'username' => $user->username
                    ]);

                    return [
                        'success' => true,
                        'message' => 'Email sent successfully (fallback) to ' . $user->user_email
                    ];
                } catch (\Exception $fallbackEx) {
                    Log::error('Failed to send adviser credentials email (fallback): ' . $fallbackEx->getMessage(), ['trace' => $fallbackEx->getTraceAsString()]);
                    return [
                        'success' => false,
                        'message' => 'Failed to send email: ' . $fallbackEx->getMessage()
                    ];
                }
            }

        } catch (\Exception $e) {
            Log::error('Failed to send adviser credentials email: ' . $e->getMessage(), [
                'email' => $user->user_email,
                'username' => $user->username,
                'trace' => $e->getTraceAsString()
            ]);
            
            return [
                'success' => false,
                'message' => 'Failed to send email: ' . $e->getMessage()
            ];
        }
    }
}
