<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SystemLog;
use Carbon\Carbon;

class SystemLogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Clear existing logs
        SystemLog::truncate();

        // Create sample system logs
        $logs = [
            [
                'user_type' => 'SAS Admin',
                'username' => 'sas_admin',
                'user_role' => 'sas',
                'action' => 'Login',
                'details' => 'SAS Administrator logged in',
                'ip_address' => '127.0.0.1',
                'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36',
                'created_at' => Carbon::now()->subMinutes(30),
            ],
            [
                'user_type' => 'Campus Director',
                'username' => 'cd_admin',
                'user_role' => 'campus director',
                'action' => 'Login',
                'details' => 'Campus Director logged in',
                'ip_address' => '127.0.0.1',
                'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36',
                'created_at' => Carbon::now()->subMinutes(25),
            ],
            [
                'user_type' => 'Student Organization',
                'username' => 'student_council',
                'user_role' => 'organization',
                'action' => 'Login',
                'details' => 'Student Organization logged in: Student Council',
                'ip_address' => '192.168.1.100',
                'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36',
                'created_at' => Carbon::now()->subMinutes(20),
            ],
            [
                'user_type' => 'Adviser',
                'username' => 'john.adviser',
                'user_role' => 'adviser',
                'action' => 'Login',
                'details' => 'Adviser logged in',
                'ip_address' => '192.168.1.50',
                'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36',
                'created_at' => Carbon::now()->subMinutes(15),
            ],
            [
                'user_type' => 'SAS Admin',
                'username' => 'sas_admin',
                'user_role' => 'sas',
                'action' => 'Create',
                'details' => 'Created new organization approval',
                'ip_address' => '127.0.0.1',
                'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36',
                'created_at' => Carbon::now()->subMinutes(10),
            ],
            [
                'user_type' => 'Campus Director',
                'username' => 'cd_admin',
                'user_role' => 'campus director',
                'action' => 'Update',
                'details' => 'Updated organization status',
                'ip_address' => '127.0.0.1',
                'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36',
                'created_at' => Carbon::now()->subMinutes(8),
            ],
            [
                'user_type' => 'Student Organization',
                'username' => 'cs_society',
                'user_role' => 'organization',
                'action' => 'Login',
                'details' => 'Student Organization logged in: Computer Science Society',
                'ip_address' => '192.168.1.101',
                'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36',
                'created_at' => Carbon::now()->subMinutes(5),
            ],
            [
                'user_type' => 'IT Admin',
                'username' => 'it_admin',
                'user_role' => 'it',
                'action' => 'Login',
                'details' => 'IT Administrator logged in',
                'ip_address' => '127.0.0.1',
                'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36',
                'created_at' => Carbon::now()->subMinutes(2),
            ]
        ];

        foreach ($logs as $log) {
            SystemLog::create($log);
        }
    }
}