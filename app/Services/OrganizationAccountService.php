<?php

namespace App\Services;

use App\Models\OrganizationApplication;
use App\Models\User;
use App\Mail\OrganizationAccountCreated;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrganizationAccountService
{
    /**
     * Create user account for approved organization and send email
     */
    public function createAccountAndSendEmail(OrganizationApplication $application, ?string $passwordOverride = null, ?string $orgsId = null, ?string $usernameOverride = null)
    {
        try {
            // Generate login credentials (allow forcing username)
            $credentials = $this->generateLoginCredentials($application, $passwordOverride, $usernameOverride);
            
            // Create user account
            // mark must_change_password if password override was provided
            $credentials['must_change_password'] = !empty($passwordOverride);
            $user = $this->createUserAccount($application, $credentials, $orgsId);
            
            // Send account creation email
            $this->sendAccountCreationEmail($application, $credentials);
            
            // Log the account creation
            Log::info('Organization account created successfully', [
                'organization' => $application->organization_name,
                'username' => $credentials['username'],
                'user_id' => $user->id,
                'application_id' => $application->id
            ]);
            
            return [
                'success' => true,
                'user' => $user,
                'credentials' => $credentials
            ];
            
        } catch (\Exception $e) {
            Log::error('Failed to create organization account', [
                'organization' => $application->organization_name,
                'error' => $e->getMessage(),
                'application_id' => $application->id
            ]);
            
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }
    
    /**
     * Generate secure login credentials
     */
    /**
     * Generate login credentials: username={abbrev}.orgsync, password={abbrev}@OrgSync$2025
     */
private function generateLoginCredentials(OrganizationApplication $application, ?string $passwordOverride = null, ?string $usernameOverride = null)
    {
        // Generate username: abbreviation (lowercase) + '.orgsync'
        if (!empty($usernameOverride)) {
            // sanitize override
            $baseUsername = preg_replace('/[^a-z0-9.]/', '', strtolower($usernameOverride));
        } else {
            $abbreviation = strtolower($application->abbreviation ?: 
                           str_replace(' ', '', $application->organization_name));
            $baseUsername = $abbreviation . '.orgsync';
        }

        // Ensure username is unique
        $username = $this->generateUniqueUsername($baseUsername);

        // Generate password: abbreviation@OrgSync$2025
        if (!empty($passwordOverride)) {
            $password = $passwordOverride;
        } else {
            $abbreviation = strtolower($application->abbreviation ?: 
                           str_replace(' ', '', $application->organization_name));
            $password = $abbreviation . '@OrgSync$2025';
        }

        return [
            'username' => $username,
            'password' => $password
        ];
    }
    
    /**
     * Generate unique username
     */
    private function generateUniqueUsername($baseUsername)
    {
        $username = $baseUsername;
        $counter = 1;
        
        // Clean username (allow dots for .orgsync format, keep alphanumeric)
        $username = preg_replace('/[^a-z0-9.]/', '', $username);
        
        // Ensure minimum length
        if (strlen($username) < 4) {
            $username = 'org.' . $username;
        }
        
        // Check for uniqueness and append number if needed
        while (User::where('username', $username)->exists()) {
            // For .orgsync usernames, insert counter before .orgsync
            if (str_ends_with($baseUsername, '.orgsync')) {
                $prefix = str_replace('.orgsync', '', $baseUsername);
                $username = $prefix . $counter . '.orgsync';
            } else {
                $username = $baseUsername . $counter;
            }
            $counter++;
        }
        
        return $username;
    }
    
    /**
     * Generate secure password
     */
    private function generateSecurePassword()
    {
        // Generate 12 character password with mixed case, numbers, and symbols
        $uppercase = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $lowercase = 'abcdefghijklmnopqrstuvwxyz';
        $numbers = '0123456789';
        $symbols = '!@#$%&*';
        
        $password = '';
        
        // Ensure at least one of each type
        $password .= $uppercase[rand(0, strlen($uppercase) - 1)];
        $password .= $lowercase[rand(0, strlen($lowercase) - 1)];
        $password .= $numbers[rand(0, strlen($numbers) - 1)];
        $password .= $symbols[rand(0, strlen($symbols) - 1)];
        
        // Fill remaining 8 characters
        $allChars = $uppercase . $lowercase . $numbers . $symbols;
        for ($i = 0; $i < 8; $i++) {
            $password .= $allChars[rand(0, strlen($allChars) - 1)];
        }
        
        // Shuffle the password
        $password = str_shuffle($password);
        
        return $password;
    }
    
    /**
     * Create user account in database
     */
    private function createUserAccount(OrganizationApplication $application, array $credentials, ?string $orgsId = null)
    {
        // Generate unique user_id
        $userId = 'ORG_' . str_pad($application->id, 6, '0', STR_PAD_LEFT);
        $email = $application->organization_email ?? $application->president_email ?? $application->email_address;

        // If a user with this email already exists, update it instead of creating a duplicate
        $existing = null;
        if (!empty($email)) {
            $existing = User::where('user_email', $email)->first();
        }

        // Ensure username uniqueness (if desired username is taken by someone else, append counter)
        // Allow dots for .orgsync format usernames
        $desiredUsername = preg_replace('/[^a-z0-9.]/', '', strtolower($credentials['username']));
        $finalUsername = $desiredUsername;
        $suffix = 1;
        while (User::where('username', $finalUsername)->where(function($q) use ($existing) {
            if ($existing) {
                // users table uses 'user_id' as primary key
                $q->where('user_id', '!=', $existing->user_id);
            }
        })->exists()) {
            $finalUsername = $desiredUsername . $suffix;
            $suffix++;
        }

        $data = [
            'user_id' => $userId,
            'orgs_id' => $orgsId,
            'personnel_id' => null,
            'complete_name' => $application->organization_name,
            'username' => $finalUsername,
            'user_email' => $email,
            'user_password' => Hash::make($credentials['password']),
            'must_change_password' => $credentials['must_change_password'] ?? false,
            'user_role' => 'organization'
        ];

        if ($existing) {
            // Update existing user with new organization linkage and credentials
            $existing->fill($data);
            $existing->save();
            // Also update application record with username/password for backward compatibility
            try {
                $application->username = $finalUsername;
                $application->password = \Illuminate\Support\Facades\Hash::make($credentials['password']);
                $application->save();
            } catch (\Exception $e) {
                Log::warning('Failed to update OrganizationApplication with credentials: ' . $e->getMessage());
            }
            return $existing;
        }

        $user = User::create($data);

        // Save username/password back to the application record for legacy login paths
        try {
            $application->username = $finalUsername;
            $application->password = \Illuminate\Support\Facades\Hash::make($credentials['password']);
            $application->save();
        } catch (\Exception $e) {
            Log::warning('Failed to update OrganizationApplication with credentials: ' . $e->getMessage());
        }

        return $user;
    }
    
    /**
     * Send account creation email
     */
    private function sendAccountCreationEmail(OrganizationApplication $application, array $credentials)
    {
        $loginUrl = config('app.url') . '/login';
        
        // Get the organization email (try multiple fields)
        $recipientEmail = $application->organization_email ?? 
                         $application->president_email ?? 
                         
                         $application->email;
        
        if (!$recipientEmail) {
            throw new \Exception('No valid email address found for organization');
        }
        
        // Build mailable
        $mailable = new OrganizationAccountCreated($application, $credentials, $loginUrl, $recipientEmail);

        try {
            // Send to primary recipient
            Log::info('Sending organization account email to primary recipient', [
                'recipient' => $recipientEmail,
                'organization' => $application->organization_name
            ]);
            Mail::to($recipientEmail)->send($mailable);

            // Also send copy to president if different email (avoid duplicates)
            if ($application->president_email && 
                $application->president_email !== $recipientEmail &&
                strtolower(trim($application->president_email)) !== strtolower(trim($recipientEmail))) {
                Log::info('Sending additional email to president', [
                    'president_email' => $application->president_email,
                    'organization' => $application->organization_name
                ]);
                Mail::to($application->president_email)->send($mailable);
            } else {
                Log::info('Skipping president email - same as primary recipient or empty', [
                    'president_email' => $application->president_email,
                    'primary_recipient' => $recipientEmail,
                    'organization' => $application->organization_name
                ]);
            }

            // Send a BCC copy to system mailbox for auditing (if configured)
            $adminAddress = config('mail.from.address');
            if ($adminAddress && 
                $adminAddress !== $recipientEmail &&
                strtolower(trim($adminAddress)) !== strtolower(trim($recipientEmail))) {
                Log::info('Sending admin copy', ['admin_email' => $adminAddress]);
                Mail::to($adminAddress)->send($mailable);
            }

            // Save a debug copy of the rendered email to storage for troubleshooting
            try {
                $rendered = $mailable->render();
                $filePath = storage_path('app/email-debug/org_account_' . now()->format('Ymd_His') . '_' . md5($recipientEmail) . '.html');
                @mkdir(dirname($filePath), 0755, true);
                file_put_contents($filePath, $rendered);
            } catch (\Exception $e) {
                Log::warning('Failed to save rendered email for debugging: ' . $e->getMessage());
            }

        } catch (\Exception $e) {
            // Log the mail error for debugging
            Log::error('Failed to send organization account creation email', [
                'recipient' => $recipientEmail,
                'error' => $e->getMessage()
            ]);

            // Save the mailable HTML to storage so an admin can retrieve it
            try {
                $rendered = $mailable->render();
                $filePath = storage_path('app/email-debug/org_account_error_' . now()->format('Ymd_His') . '_' . md5($recipientEmail) . '.html');
                @mkdir(dirname($filePath), 0755, true);
                file_put_contents($filePath, "<!-- Mail send error: " . $e->getMessage() . " -->\n" . $rendered);
            } catch (\Exception $ex) {
                Log::warning('Failed to save rendered email after send failure: ' . $ex->getMessage());
            }

            // Re-throw so upstream can handle if necessary
            throw $e;
        }
    }
    
    /**
     * Get organization email for sending notifications
     */
    public function getOrganizationEmail(OrganizationApplication $application)
    {
        return $application->organization_email ?? 
               $application->president_email ?? 
               
               $application->email;
    }
    
    /**
     * Validate if organization can receive account
     */
    public function canCreateAccount(OrganizationApplication $application)
    {
        $email = $this->getOrganizationEmail($application);
        
        return [
            'can_create' => !empty($email) && 
                           $application->sas_approval_status === 'approved' && 
                           $application->cd_approval_status === 'approved',
            'email' => $email,
            'reasons' => $this->getAccountCreationReasons($application, $email)
        ];
    }
    
    /**
     * Get reasons why account cannot be created
     */
    private function getAccountCreationReasons(OrganizationApplication $application, $email)
    {
        $reasons = [];
        
        if (empty($email)) {
            $reasons[] = 'No valid email address found';
        }
        
        if ($application->sas_approval_status !== 'approved') {
            $reasons[] = 'SAS approval required';
        }
        
        if ($application->cd_approval_status !== 'approved') {
            $reasons[] = 'CD approval required';
        }
        
        return $reasons;
    }

    /**
     * Sync credentials from Accreditation Portal to OrgSync+
     * This uses the SAME email and password the organization created in the Accreditation Portal
     * 
     * @param OrganizationApplication $application
     * @param string|null $orgsId
     * @return array
     */
    public function syncCredentialsFromAccreditationPortal(OrganizationApplication $application, ?string $orgsId = null)
    {
        try {
            $organizationEmail = $application->organization_email;
            
            if (!$organizationEmail) {
                throw new \Exception('No organization email found in application');
            }

            // Get credentials from Accreditation Portal database
            $portalCredential = DB::connection('accreditation')
                ->table('account_portal_credentials')
                ->where('organization_email', $organizationEmail)
                ->first();

            if (!$portalCredential) {
                Log::warning('No Accreditation Portal credentials found, falling back to standard account creation', [
                    'organization_email' => $organizationEmail
                ]);
                
                // Fallback to standard account creation if no portal credentials exist
                return $this->createAccountAndSendEmail($application, null, $orgsId);
            }

            // Use the organization email as username (email-based login)
            $username = $organizationEmail;
            
            // The password is already hashed in the portal, we'll use it directly
            $hashedPassword = $portalCredential->password;

            // Check if user already exists
            $existingUser = User::where('user_email', $organizationEmail)->first();
            
            $userId = 'ORG_' . str_pad($application->id, 6, '0', STR_PAD_LEFT);

            if ($existingUser) {
                // Update existing user with organization linkage and full access role
                $existingUser->update([
                    'orgs_id' => $orgsId,
                    'complete_name' => $application->organization_name,
                    'username' => $username, // Update username to email
                    'user_role' => 'organization_full', // Full access after CD approval
                    'account_status' => 'active',
                    'must_change_password' => false
                ]);
                $user = $existingUser;
                
                Log::info('Updated existing user with organization linkage', [
                    'user_id' => $user->user_id,
                    'orgs_id' => $orgsId,
                    'username' => $username
                ]);
            } else {
                // Create new user with Accreditation Portal credentials and full access role
                $user = User::create([
                    'user_id' => $userId,
                    'orgs_id' => $orgsId,
                    'personnel_id' => null,
                    'complete_name' => $application->organization_name,
                    'username' => $username, // Use email as username
                    'user_email' => $organizationEmail,
                    'user_password' => $hashedPassword, // Use the same hashed password from portal
                    'must_change_password' => false,
                    'user_role' => 'organization_full', // Full access after CD approval
                    'account_status' => 'active'
                ]);
                
                Log::info('Created OrgSync+ user with Accreditation Portal credentials', [
                    'user_id' => $userId,
                    'username' => $username,
                    'email' => $organizationEmail
                ]);
            }

            // Update sync tracking timestamps in Accreditation Portal database
            try {
                DB::connection('accreditation')
                    ->table('account_portal_credentials')
                    ->where('organization_email', $organizationEmail)
                    ->update([
                        'cd_approved_at' => now(),
                        'orgsync_synced_at' => now(),
                        'updated_at' => now()
                    ]);
            } catch (\Exception $e) {
                // Columns may not exist yet, log but don't fail
                Log::warning('Could not update sync timestamps (columns may not exist)', [
                    'error' => $e->getMessage()
                ]);
            }

            // Send notification email about OrgSync+ access
            $this->sendOrgSyncAccessNotification($application, $username);

            return [
                'success' => true,
                'user' => $user,
                'credentials' => [
                    'username' => $username,
                    'email' => $organizationEmail,
                    'message' => 'Using same credentials from Accreditation Portal'
                ]
            ];

        } catch (\Exception $e) {
            Log::error('Failed to sync credentials from Accreditation Portal', [
                'organization' => $application->organization_name,
                'error' => $e->getMessage(),
                'application_id' => $application->id
            ]);

            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Send notification that organization can now access OrgSync+
     * Using the same credentials they created in Accreditation Portal
     */
    private function sendOrgSyncAccessNotification(OrganizationApplication $application, string $username)
    {
        try {
            $recipientEmail = $application->organization_email ?: $application->president_email;
            
            if (!$recipientEmail) {
                throw new \Exception('No valid email address found');
            }

            $organizationName = $application->organization_name;
            $orgsyncUrl = config('app.url', 'http://localhost:8000') . '/login';

            $subject = "🎉 Congratulations! {$organizationName} is Now Fully Accredited - OrgSync+ Access Granted";

            $emailBody = "
            <html>
            <head>
                <style>
                    body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                    .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                    .header { background: linear-gradient(135deg, #28a745 0%, #20c997 100%); color: white; padding: 30px; text-align: center; border-radius: 12px 12px 0 0; }
                    .content { padding: 30px; background-color: #f9f9f9; }
                    .highlight { background-color: #d4edda; padding: 20px; border-left: 4px solid #28a745; margin: 20px 0; border-radius: 8px; }
                    .credentials-box { background: #fff; padding: 20px; border: 2px solid #28a745; border-radius: 10px; margin: 20px 0; }
                    .footer { padding: 20px; text-align: center; font-size: 12px; color: #666; background: #f1f1f1; border-radius: 0 0 12px 12px; }
                    .btn { display: inline-block; padding: 15px 30px; background: linear-gradient(135deg, #002b5c 0%, #004080 100%); color: white; text-decoration: none; border-radius: 8px; margin-top: 15px; font-weight: bold; }
                </style>
            </head>
            <body>
                <div class='container'>
                    <div class='header'>
                        <h1>🎉 Congratulations!</h1>
                        <h2>Your Organization is Fully Accredited!</h2>
                    </div>
                    <div class='content'>
                        <p>Dear <strong>{$organizationName}</strong>,</p>
                        
                        <div class='highlight'>
                            <p><strong>Great news!</strong> Your organization has been <strong>fully approved by the Campus Director</strong> and is now officially accredited!</p>
                        </div>
                        
                        <p>You can now access the <strong>OrgSync+ Student Organization Management System</strong> with full features.</p>
                        
                        <div class='credentials-box'>
                            <h3 style='margin-top: 0; color: #28a745;'>🔐 Your OrgSync+ Login Credentials</h3>
                            <p><strong>Use the same credentials you created in the Accreditation Portal:</strong></p>
                            <table style='width: 100%; margin-top: 10px;'>
                                <tr>
                                    <td style='padding: 8px; background: #f8f9fa; border-radius: 4px;'><strong>Username:</strong></td>
                                    <td style='padding: 8px; background: #e8f5e9; border-radius: 4px; font-family: monospace;'>{$username}</td>
                                </tr>
                                <tr>
                                    <td style='padding: 8px; background: #f8f9fa; border-radius: 4px;'><strong>Password:</strong></td>
                                    <td style='padding: 8px; background: #e8f5e9; border-radius: 4px;'>Same password you set in Accreditation Portal</td>
                                </tr>
                            </table>
                        </div>
                        
                        <p style='text-align: center;'>
                            <a href='{$orgsyncUrl}' class='btn'>Login to OrgSync+</a>
                        </p>
                        
                        <p><strong>What you can now do in OrgSync+:</strong></p>
                        <ul>
                            <li>Manage your organization's profile and information</li>
                            <li>Submit activity reports and proposals</li>
                            <li>Track organization officers and members</li>
                            <li>Access all organization management features</li>
                        </ul>
                        
                        <p>Thank you for completing the accreditation process!</p>
                        
                        <p>Best regards,<br>
                        <strong>Student Affairs and Services</strong><br>
                        OrgSync+ Team</p>
                    </div>
                    <div class='footer'>
                        <p>This is an automated message. For support, contact sas@ctu.edu.ph</p>
                    </div>
                </div>
            </body>
            </html>
            ";

            Mail::send([], [], function($message) use ($recipientEmail, $subject, $emailBody) {
                $message->to($recipientEmail)
                        ->subject($subject)
                        ->html($emailBody);
            });

            // Also send to president if different
            if ($application->president_email && 
                $application->president_email !== $recipientEmail) {
                Mail::send([], [], function($message) use ($application, $subject, $emailBody) {
                    $message->to($application->president_email)
                            ->subject($subject)
                            ->html($emailBody);
                });
            }

            Log::info('OrgSync+ access notification sent', [
                'organization' => $organizationName,
                'recipient' => $recipientEmail
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to send OrgSync+ access notification: ' . $e->getMessage());
        }
    }
}