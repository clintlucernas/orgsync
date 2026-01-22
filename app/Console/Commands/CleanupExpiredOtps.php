<?php

namespace App\Console\Commands;

use App\Models\OtpVerification;
use Illuminate\Console\Command;

class CleanupExpiredOtps extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'otp:cleanup {--force : Force cleanup without confirmation}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Clean up expired OTP verification records';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting OTP cleanup process...');

        // Get count of expired records
        $expiredCount = OtpVerification::where('expires_at', '<', now()->subHours(1))->count();

        if ($expiredCount === 0) {
            $this->info('No expired OTP records found.');
            return Command::SUCCESS;
        }

        $this->line("Found {$expiredCount} expired OTP records.");

        if (!$this->option('force') && !$this->confirm('Do you want to delete these records?')) {
            $this->info('Cleanup cancelled.');
            return Command::SUCCESS;
        }

        // Perform cleanup
        $deletedCount = OtpVerification::cleanupExpired();

        $this->info("Successfully deleted {$deletedCount} expired OTP records.");

        return Command::SUCCESS;
    }
}
