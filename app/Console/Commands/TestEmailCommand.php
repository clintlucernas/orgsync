<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class TestEmailCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'email:test {email?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send a test email to verify email integration is working';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $testEmail = $this->argument('email') ?? 'test@example.com';
        
        $this->info('Testing email configuration...');
        $this->line('');
        
        // Display current email configuration
        $this->info('Current Email Configuration:');
        $this->table(['Setting', 'Value'], [
            ['Mailer', config('mail.default')],
            ['Host', config('mail.mailers.smtp.host')],
            ['Port', config('mail.mailers.smtp.port')],
            ['From Address', config('mail.from.address')],
            ['From Name', config('mail.from.name')],
            ['Encryption', config('mail.mailers.smtp.encryption')],
            ['Username', config('mail.mailers.smtp.username')],
        ]);
        
        $this->line('');
        $this->info('Attempting to send test email to: ' . $testEmail);
        
        try {
            Mail::raw('This is a test email from OrgSync+ to verify email integration is working correctly.', function($message) use ($testEmail) {
                $message->to($testEmail)
                        ->subject('OrgSync+ Email Integration Test');
            });
            
            $this->info('✓ Test email sent successfully!');
            $this->line('');
            $this->comment('The email has been queued for sending. Check your inbox shortly.');
            $this->comment('If you don\'t receive the email, check your spam folder or verify the SMTP credentials.');
            
            return Command::SUCCESS;
        } catch (\Exception $e) {
            $this->error('✗ Failed to send test email');
            $this->line('');
            $this->error('Error: ' . $e->getMessage());
            $this->line('');
            $this->comment('Troubleshooting tips:');
            $this->comment('1. Verify MAIL_HOST, MAIL_PORT, MAIL_USERNAME, and MAIL_PASSWORD in .env');
            $this->comment('2. Check that MAIL_ENCRYPTION is set correctly (usually "tls" or "ssl")');
            $this->comment('3. Ensure the email account allows SMTP connections');
            $this->comment('4. Check your firewall/network allows outbound SMTP connections');
            
            return Command::FAILURE;
        }
    }
}
