<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\OrganizationApplication;
use Illuminate\Support\Facades\DB;

class OrganizationApplicationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $applications = [
            [
                'organization_name' => 'SC',
                'organization_description' => 'The Student Council serves as the voice of the student body, representing student interests and organizing campus-wide events to enhance the university experience.',
                'adviser_name' => 'Dr. Jane Smith',
                'organization_college' => 'College of Liberal Arts',
                'organization_email' => 'studentcouncil@university.edu',
                'abbreviation' => 'SC',
                'president_name' => 'John Doe',
                'degree_program' => 'Political Science',
                'year_level' => '4th Year',
                'contact_number' => '09123456789',
                'president_email' => 'john.doe@student.edu',
                'facebook_account' => 'facebook.com/studentcouncil',
                'student_id_number' => '2021-12345',
                'logo_path' => 'sample_logo.png',
                'student_id_photo_path' => 'sample_id.png',
                'status' => 'approved',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'organization_name' => 'CSS',
                'organization_description' => 'A community for computer science students to learn, collaborate, and advance their technical skills through workshops, hackathons, and networking events.',
                'adviser_name' => 'Prof. Bob Wilson',
                'organization_college' => 'College of Engineering',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'organization_name' => 'CAS',
                'organization_description' => 'Dedicated to promoting and preserving cultural arts through performances, workshops, and cultural exchange programs.',
                'adviser_name' => 'Ms. Sarah Lee',
                'organization_college' => 'College of Fine Arts',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'organization_name' => 'EC',
                'organization_description' => 'Committed to environmental conservation and sustainability through awareness campaigns, tree planting, and eco-friendly initiatives.',
                'adviser_name' => 'Dr. Emily Brown',
                'organization_college' => 'College of Science',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'organization_name' => 'BBT',
                'organization_description' => 'Represents the university in basketball competitions and promotes sportsmanship and athletic excellence among students.',
                'adviser_name' => 'Coach Anderson',
                'organization_college' => 'College of Physical Education',
                'created_at' => now()->subMonths(3),
                'updated_at' => now(),
            ],
            [
                'organization_name' => 'DS',
                'organization_description' => 'Enhances critical thinking and public speaking skills through debate competitions and argumentation workshops.',
                'adviser_name' => 'Prof. Michael Davis',
                'organization_college' => 'College of Liberal Arts',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'organization_name' => 'BC',
                'organization_description' => 'Bridges academic learning with practical business experience through seminars, networking, and entrepreneurship programs.',
                'adviser_name' => 'Dr. Lisa Chang',
                'organization_college' => 'College of Business',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'organization_name' => 'MS',
                'organization_description' => 'Promotes musical arts and talent development through concerts, music festivals, and collaborative performances.',
                'adviser_name' => 'Prof. Antonio Martinez',
                'organization_college' => 'College of Fine Arts',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        foreach ($applications as $app) {
            // Check if application already exists
            $existing = OrganizationApplication::where('organization_name', $app['organization_name'])->first();
            if (!$existing) {
                OrganizationApplication::create($app);
            }
        }

        $this->command->info('Successfully seeded organization applications.');
    }
}