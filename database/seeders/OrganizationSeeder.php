<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Organization;
use Illuminate\Support\Facades\DB;

class OrganizationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // This seeder has been disabled to avoid creating static test data.
        // Organizations will now use auto-generated IDs (ORGS0001, ORGS0002, etc.)
        // and should be created through the proper application process.
        
        $this->command->info('Organization seeder skipped - using new ID system. Organizations should be created through applications.');
        
        // Optional: Create one sample organization for testing the new ID system
        if ($this->command->confirm('Create a sample organization for testing the new ID system?', false)) {
            $sampleOrg = Organization::create([
                // orgs_id will be auto-generated as ORGS0001
                'user_id' => null,
                'orgs_name' => 'Sample Student Organization',
                'orgs_type' => 'Academic',
                'orgs_status' => true,
                'orgs_founded_year' => 2025,
                'abbreviation' => 'SSO',
                'email' => 'sample@university.edu',
                'logo_path' => null,
                'status' => 'active',
                'president_name' => 'Sample President',
                'degree_program' => 'Computer Science',
                'year_level' => '4th Year',
                'contact_number' => '09123456789',
                'president_email' => 'president@student.edu',
                'facebook_account' => null,
                'student_id_number' => '2025-00001',
                'username' => 'sample_org',
                'password' => null,
                'orgs_created_at' => now(),
                'orgs_updated_at' => now(),
            ]);
            
            $this->command->info('Sample organization created with ID: ' . $sampleOrg->orgs_id);
        }
    }
}