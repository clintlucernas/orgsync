<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\OrganizationApplication;

class UpdateTestApplication extends Command
{
    protected $signature = 'app:update-test-application';
    protected $description = 'Update test application with proper approval status';

    public function handle()
    {
        $app = OrganizationApplication::first();
        
        if (!$app) {
            $this->error('No applications found in database');
            return;
        }
        
        $this->info('Found application: ' . $app->organization_name);
        $this->info('Current SAS status: ' . ($app->sas_approval_status ?? 'null'));
        $this->info('Current CD status: ' . ($app->cd_approval_status ?? 'null'));
        
        $app->update([
            'sas_approval_status' => 'approved',
            'sas_reviewed_at' => now(),
            'sas_reviewed_by' => 'Test Admin',
            'cd_approval_status' => 'pending',
            'priority_level' => 'normal'
        ]);
        
        $this->info('Updated application with SAS approval status');
        $this->info('New SAS status: ' . $app->fresh()->sas_approval_status);
        $this->info('New CD status: ' . $app->fresh()->cd_approval_status);
        
        return 0;
    }
}
