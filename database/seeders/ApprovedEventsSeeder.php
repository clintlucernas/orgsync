<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class ApprovedEventsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get all accredited organizations from organization_applications (organizations with full OrgSync+ access)
        $accreditedOrganizations = DB::table('organization_applications')
            ->whereNotNull('orgsync_organization_id')
            ->where('cd_approval_status', 'approved')
            ->select('orgsync_organization_id', 'organization_name', 'abbreviation')
            ->get();
        
        if ($accreditedOrganizations->isEmpty()) {
            // Fallback to organization table if no accredited organizations found
            $organization = DB::table('organization')->first();
            if (!$organization) {
                $this->command->error('No accredited organization found. Please ensure organizations have completed accreditation in the OrgSync+ System.');
                return;
            }
            $accreditedOrganizations = collect([[
                'orgsync_organization_id' => $organization->orgs_id,
                'organization_name' => $organization->orgs_name,
                'abbreviation' => $organization->abbreviation ?? null
            ]]);
        }
        
        $this->command->info("Found " . $accreditedOrganizations->count() . " accredited organization(s) in OrgSync+ System:");
        foreach ($accreditedOrganizations as $org) {
            $orgData = is_array($org) ? (object)$org : $org;
            $this->command->info("  - {$orgData->organization_name} ({$orgData->orgsync_organization_id})");

        }

        $now = Carbon::now();
        
        // Define events with different statuses - each event will be assigned to an accredited organization
        // Events are distributed among accredited organizations to showcase events from different organizations
        $eventsData = [
            // === COMPLETED EVENTS (Past) - Finance Report Required ===
            [
                'name' => 'Tech Innovation Summit 2025',
                'description' => 'Annual technology innovation summit featuring keynote speakers, workshops, and project showcases from leading tech companies and student innovators.',
                'start_date' => $now->copy()->subDays(15)->format('Y-m-d'),
                'end_date' => $now->copy()->subDays(14)->format('Y-m-d'),
                'location' => 'CTU Main Auditorium',
                'status' => 'APPROVED',
                'finance_status' => 'pending', // Needs finance report
                'is_igp' => true,
                'sdg_aligned' => true,
                'selected_sdgs' => [4, 9, 17],
                'org_index' => 0, // Will be assigned to first accredited org
            ],
            [
                'name' => 'Environmental Awareness Week',
                'description' => 'Week-long celebration of environmental awareness with tree planting, waste segregation workshops, and eco-friendly product showcases.',
                'start_date' => $now->copy()->subDays(10)->format('Y-m-d'),
                'end_date' => $now->copy()->subDays(5)->format('Y-m-d'),
                'location' => 'University Grounds',
                'status' => 'APPROVED',
                'finance_status' => 'submitted', // Submitted but pending approval
                'is_igp' => false,
                'sdg_aligned' => true,
                'selected_sdgs' => [6, 13, 15],
                'org_index' => 1, // Will be assigned to second accredited org (or cycle back)
            ],
            [
                'name' => 'Arts and Culture Festival',
                'description' => 'Celebration of local arts and culture featuring performances, art exhibits, and cultural workshops highlighting Cebuano heritage.',
                'start_date' => $now->copy()->subDays(20)->format('Y-m-d'),
                'end_date' => $now->copy()->subDays(18)->format('Y-m-d'),
                'location' => 'CTU Gymnasium',
                'status' => 'APPROVED',
                'finance_status' => 'approved', // Finance report approved
                'is_igp' => true,
                'sdg_aligned' => true,
                'selected_sdgs' => [4, 11],
                'org_index' => 2,
            ],
            [
                'name' => 'Coding Bootcamp for Beginners',
                'description' => 'Three-day intensive coding bootcamp for students interested in programming, covering Python, HTML/CSS, and basic web development.',
                'start_date' => $now->copy()->subDays(8)->format('Y-m-d'),
                'end_date' => $now->copy()->subDays(6)->format('Y-m-d'),
                'location' => 'Computer Laboratory 1',
                'status' => 'APPROVED',
                'finance_status' => 'delayed', // Missed deadline
                'is_igp' => false,
                'sdg_aligned' => true,
                'selected_sdgs' => [4, 8, 9],
                'org_index' => 3,
            ],

            // === ONGOING EVENTS (Current) ===
            [
                'name' => 'Leadership Training Workshop',
                'description' => 'Two-week leadership development program focusing on team management, communication skills, and organizational leadership.',
                'start_date' => $now->copy()->subDays(3)->format('Y-m-d'),
                'end_date' => $now->copy()->addDays(11)->format('Y-m-d'),
                'location' => 'Conference Room A',
                'status' => 'APPROVED',
                'finance_status' => 'not_required',
                'is_igp' => false,
                'sdg_aligned' => true,
                'selected_sdgs' => [4, 16],
                'org_index' => 4,
            ],
            [
                'name' => 'Community Outreach Program',
                'description' => 'Ongoing community service initiative providing educational support and basic needs to underprivileged communities.',
                'start_date' => $now->copy()->subDays(2)->format('Y-m-d'),
                'end_date' => $now->copy()->addDays(5)->format('Y-m-d'),
                'location' => 'Barangay Luz Community Center',
                'status' => 'APPROVED',
                'finance_status' => 'not_required',
                'is_igp' => false,
                'sdg_aligned' => true,
                'selected_sdgs' => [1, 2, 4, 10],
                'org_index' => 5,
            ],

            // === UPCOMING EVENTS (Future) ===
            [
                'name' => 'Sports Fest 2026',
                'description' => 'Annual inter-organization sports competition featuring basketball, volleyball, badminton, and e-sports tournaments.',
                'start_date' => $now->copy()->addDays(7)->format('Y-m-d'),
                'end_date' => $now->copy()->addDays(14)->format('Y-m-d'),
                'location' => 'CTU Sports Complex',
                'status' => 'APPROVED',
                'finance_status' => 'not_required',
                'is_igp' => true,
                'sdg_aligned' => true,
                'selected_sdgs' => [3, 4],
                'org_index' => 6,
            ],
            [
                'name' => 'Mental Health Awareness Seminar',
                'description' => 'Educational seminar on mental health awareness, stress management, and available counseling services for students.',
                'start_date' => $now->copy()->addDays(14)->format('Y-m-d'),
                'end_date' => $now->copy()->addDays(14)->format('Y-m-d'),
                'location' => 'Audio Visual Room',
                'status' => 'APPROVED',
                'finance_status' => 'not_required',
                'is_igp' => false,
                'sdg_aligned' => true,
                'selected_sdgs' => [3, 4],
                'org_index' => 7,
            ],
            [
                'name' => 'Entrepreneurship Summit',
                'description' => 'Business summit featuring successful entrepreneurs, startup pitching competition, and business networking opportunities.',
                'start_date' => $now->copy()->addDays(21)->format('Y-m-d'),
                'end_date' => $now->copy()->addDays(22)->format('Y-m-d'),
                'location' => 'CTU Function Hall',
                'status' => 'APPROVED',
                'finance_status' => 'not_required',
                'is_igp' => true,
                'sdg_aligned' => true,
                'selected_sdgs' => [8, 9, 12],
                'org_index' => 8,
            ],

            // === PENDING APPROVAL EVENTS ===
            [
                'name' => 'Inter-University Debate Competition',
                'description' => 'Debate competition featuring teams from various universities in the Visayas region on current social and political issues.',
                'start_date' => $now->copy()->addDays(30)->format('Y-m-d'),
                'end_date' => $now->copy()->addDays(31)->format('Y-m-d'),
                'location' => 'CTU Auditorium',
                'status' => 'PENDING',
                'finance_status' => 'not_required',
                'is_igp' => false,
                'sdg_aligned' => true,
                'selected_sdgs' => [4, 16, 17],
                'org_index' => 9,
            ],
        ];

        $createdEvents = [];
        $organizationEventCount = []; // Track events per organization
        
        // Temporarily disable triggers to manually control IDs
        DB::unprepared('DROP TRIGGER IF EXISTS before_insert_event');
        DB::unprepared('DROP TRIGGER IF EXISTS before_insert_event_details');

        foreach ($eventsData as $eventData) {
            // Assign organization based on org_index (cycles through available accredited organizations)
            $orgIndex = $eventData['org_index'] % $accreditedOrganizations->count();
            $assignedOrg = $accreditedOrganizations->values()[$orgIndex];
            $assignedOrg = is_array($assignedOrg) ? (object)$assignedOrg : $assignedOrg;
            
            $orgsId = $assignedOrg->orgsync_organization_id;
            $orgName = $assignedOrg->organization_name;
            
            // Track events per organization
            if (!isset($organizationEventCount[$orgsId])) {
                $organizationEventCount[$orgsId] = ['name' => $orgName, 'count' => 0];
            }
            $organizationEventCount[$orgsId]['count']++;
            
            // Generate event IDs manually (trigger-style) using raw SQL for auto_increment
            DB::insert('INSERT INTO eventseq (seq) VALUES (NULL)');
            $eventSeq = DB::getPdo()->lastInsertId();
            $eventId = 'EV' . str_pad($eventSeq, 4, '0', STR_PAD_LEFT);
            
            DB::insert('INSERT INTO eventdetailsseq (seq) VALUES (NULL)');
            $eventDetSeq = DB::getPdo()->lastInsertId();
            $eventDetId = 'EVD' . str_pad($eventDetSeq, 4, '0', STR_PAD_LEFT);
            
            // Calculate finance deadline (2 days after event end)
            $eventEndDate = Carbon::parse($eventData['end_date']);
            $financeDeadline = $eventEndDate->copy()->addDays(2)->format('Y-m-d H:i:s');
            
            // Create event_details record
            DB::table('event_details')->insert([
                'event_det_id' => $eventDetId,
                'event_id' => $eventId,
                'ev_name' => $eventData['name'],
                'ev_description' => $eventData['description'],
                'ev_start_date' => $eventData['start_date'],
                'ev_end_date' => $eventData['end_date'],
                'ev_loc' => $eventData['location'],
                'ev_sdg_aligned' => $eventData['sdg_aligned'] ? 1 : 0,
                'selected_sdgs' => json_encode($eventData['selected_sdgs']),
                'ev_is_igp_event' => $eventData['is_igp'] ? 1 : 0,
                'ev_status' => $eventData['status'],
                'finance_report_status' => $eventData['finance_status'],
                'finance_report_deadline' => $eventData['status'] === 'APPROVED' && $eventEndDate->isPast() ? $financeDeadline : null,
                'ev_supporting_pdfs' => json_encode([
                    'letter_of_intent' => null,
                    'letter_for_venue' => null,
                    'letter_for_participation' => null,
                    'outside_event_form' => null,
                    'recommending_approval' => null,
                    'other_documents' => [],
                    'event_type' => 'inside'
                ]),
                'ev_updated_at' => $now,
                'ev_created_at' => $now->copy()->subDays(30),
            ]);

            // Create event record
            DB::table('event')->insert([
                'event_id' => $eventId,
                'orgs_id' => $orgsId,
                'finance_id' => null,
                'user_id' => null,
                'event_det_id' => $eventDetId,
                'ev_status' => $eventData['status'],
                'event_updated_at' => $now,
                'event_created_at' => $now->copy()->subDays(30),
            ]);

            $createdEvents[] = [
                'event_id' => $eventId,
                'event_det_id' => $eventDetId,
                'name' => $eventData['name'],
                'status' => $eventData['status'],
                'finance_status' => $eventData['finance_status'],
                'start_date' => $eventData['start_date'],
                'end_date' => $eventData['end_date'],
                'is_igp' => $eventData['is_igp'],
                'orgs_id' => $orgsId,
            ];

            $this->command->info("Created event: {$eventData['name']} ({$eventId}) → by {$orgName}");
        }
        
        // Recreate the triggers
        DB::unprepared("
            CREATE TRIGGER before_insert_event BEFORE INSERT ON event
            FOR EACH ROW
            BEGIN
                INSERT INTO eventseq VALUES (NULL);
                SET NEW.event_id = CONCAT('EV', LPAD(LAST_INSERT_ID(), 4, '0'));
            END
        ");
        
        DB::unprepared("
            CREATE TRIGGER before_insert_event_details BEFORE INSERT ON event_details
            FOR EACH ROW
            BEGIN
                INSERT INTO event_details_seq VALUES (NULL);
                SET NEW.event_det_id = CONCAT('EVD', LPAD(LAST_INSERT_ID(), 4, '0'));
            END
        ");

        // Create attendees and ratings for completed and ongoing events
        $this->createAttendeesAndRatings($createdEvents);

        // Create finance reports for completed events
        $this->createFinanceReports($createdEvents);

        $this->command->info("\n✅ Seeding complete!");
        $this->command->info("Created " . count($createdEvents) . " events from " . count($organizationEventCount) . " accredited organization(s):");
        foreach ($organizationEventCount as $orgId => $data) {
            $this->command->info("  - {$data['name']} ({$orgId}): {$data['count']} event(s)");
        }
    }

    /**
     * Create attendees and ratings for events
     */
    private function createAttendeesAndRatings(array $events): void
    {
        $attendeeNames = [
            'Juan Dela Cruz', 'Maria Santos', 'Pedro Garcia', 'Ana Rodriguez',
            'Carlos Reyes', 'Lucia Fernandez', 'Miguel Torres', 'Sofia Mendoza',
            'Antonio Ramos', 'Isabella Cruz', 'Jose Morales', 'Gabriela Lopez',
            'Francisco Hernandez', 'Carmen Diaz', 'Ricardo Gonzales', 'Elena Martinez',
            'Roberto Silva', 'Patricia Aquino', 'Eduardo Castro', 'Monica Villanueva'
        ];

        $feedbacks = [
            'Great event! Very informative and well-organized.',
            'Learned a lot from this event. Looking forward to more!',
            'Excellent speakers and engaging activities.',
            'The venue was perfect and the schedule was well-planned.',
            'Would definitely recommend to other students.',
            'Amazing experience! Thank you organizers!',
            'Very educational and fun at the same time.',
            'Good event but could use better time management.',
            'Wonderful initiative by the organization.',
            'Exceeded my expectations. Well done!'
        ];

        foreach ($events as $event) {
            // Only create attendees for approved events that are not upcoming
            if ($event['status'] !== 'APPROVED') continue;
            
            $eventEndDate = Carbon::parse($event['end_date']);
            $eventStartDate = Carbon::parse($event['start_date']);
            
            // Skip future events
            if ($eventStartDate->isFuture()) continue;

            // Determine number of attendees based on event type
            $attendeeCount = rand(15, 35);
            $memberCount = (int)($attendeeCount * 0.7); // 70% members
            $guestCount = $attendeeCount - $memberCount;

            $createdAttendees = [];

            // Create member attendees
            for ($i = 0; $i < $memberCount; $i++) {
                $name = $attendeeNames[array_rand($attendeeNames)] . ' ' . ($i + 1);
                $attendeeId = DB::table('event_attendees')->insertGetId([
                    'event_id' => $event['event_id'],
                    'attendee_type' => 'member',
                    'full_name' => $name,
                    'email' => strtolower(str_replace(' ', '.', $name)) . '@ctu.edu.ph',
                    'contact_number' => '09' . rand(100000000, 999999999),
                    'student_id' => '2024-' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT),
                    'organization_name' => null,
                    'affiliation' => 'Cebu Technological University',
                    'checked_in_at' => Carbon::parse($event['start_date'])->addHours(rand(7, 10))->addMinutes(rand(0, 59)),
                    'qr_token' => Str::random(64),
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ]);
                $createdAttendees[] = $attendeeId;
            }

            // Create guest attendees
            $guestOrgs = ['UP Cebu', 'USC', 'USJR', 'CIT-U', 'UC', 'SWU', 'Community Guest'];
            for ($i = 0; $i < $guestCount; $i++) {
                $name = $attendeeNames[array_rand($attendeeNames)] . ' Guest ' . ($i + 1);
                $attendeeId = DB::table('event_attendees')->insertGetId([
                    'event_id' => $event['event_id'],
                    'attendee_type' => 'guest',
                    'full_name' => $name,
                    'email' => strtolower(str_replace(' ', '.', $name)) . '@gmail.com',
                    'contact_number' => '09' . rand(100000000, 999999999),
                    'student_id' => null,
                    'organization_name' => $guestOrgs[array_rand($guestOrgs)],
                    'affiliation' => $guestOrgs[array_rand($guestOrgs)],
                    'checked_in_at' => Carbon::parse($event['start_date'])->addHours(rand(7, 10))->addMinutes(rand(0, 59)),
                    'qr_token' => Str::random(64),
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ]);
                $createdAttendees[] = $attendeeId;
            }

            // Create ratings for completed events (only for past events)
            if ($eventEndDate->isPast()) {
                $ratingsCount = (int)(count($createdAttendees) * 0.6); // 60% of attendees rate
                $ratedAttendees = array_slice($createdAttendees, 0, $ratingsCount);
                
                foreach ($ratedAttendees as $attendeeId) {
                    DB::table('event_ratings')->insert([
                        'event_id' => $event['event_id'],
                        'attendee_id' => $attendeeId,
                        'rating' => rand(3, 5), // Ratings between 3-5 stars
                        'feedback' => rand(0, 1) ? $feedbacks[array_rand($feedbacks)] : null,
                        'created_at' => Carbon::now(),
                        'updated_at' => Carbon::now(),
                    ]);
                }
            }

            $this->command->info("  - Added {$attendeeCount} attendees for: {$event['name']}");
        }
    }

    /**
     * Create finance reports for completed events
     */
    private function createFinanceReports(array $events): void
    {
        foreach ($events as $event) {
            if ($event['status'] !== 'APPROVED') continue;
            
            $eventEndDate = Carbon::parse($event['end_date']);
            $orgsId = $event['orgs_id']; // Use the organization ID from the event
            
            // Only create finance reports for past events
            if (!$eventEndDate->isPast()) continue;
            
            $deadline = $eventEndDate->copy()->addDays(2);
            
            // Determine budget and expenses based on IGP status
            $isIgp = $event['is_igp'];
            
            if ($isIgp) {
                $totalBudget = rand(15000, 50000);
                $totalExpenses = rand((int)($totalBudget * 0.5), (int)($totalBudget * 0.8));
                $totalIncome = rand((int)($totalBudget * 0.8), (int)($totalBudget * 1.2));
            } else {
                $totalBudget = rand(5000, 20000);
                $totalExpenses = rand((int)($totalBudget * 0.7), (int)($totalBudget * 0.95));
                $totalIncome = 0; // Non-IGP events typically have no income
            }
            
            $netAmount = $totalIncome - $totalExpenses;

            // Expense breakdown
            $expenseBreakdown = [
                ['item' => 'Venue/Facilities', 'amount' => rand(1000, 5000)],
                ['item' => 'Food and Refreshments', 'amount' => rand(2000, 8000)],
                ['item' => 'Materials and Supplies', 'amount' => rand(500, 3000)],
                ['item' => 'Transportation', 'amount' => rand(500, 2000)],
                ['item' => 'Marketing and Promotion', 'amount' => rand(500, 2000)],
                ['item' => 'Miscellaneous', 'amount' => rand(200, 1000)],
            ];

            // Income breakdown for IGP events
            $incomeBreakdown = $isIgp ? [
                ['source' => 'Registration Fees', 'amount' => rand(5000, 20000)],
                ['source' => 'Sponsorships', 'amount' => rand(5000, 15000)],
                ['source' => 'Product Sales', 'amount' => rand(2000, 10000)],
            ] : [];

            // Determine report status based on event's finance_status
            $reportStatus = $event['finance_status'];
            $submittedAt = null;
            $reviewedAt = null;
            $reviewedBy = null;
            $adminRemarks = null;

            if ($reportStatus === 'submitted') {
                $submittedAt = $eventEndDate->copy()->addDays(1)->format('Y-m-d H:i:s');
            } elseif ($reportStatus === 'approved') {
                $submittedAt = $eventEndDate->copy()->addHours(12)->format('Y-m-d H:i:s');
                $reviewedAt = $eventEndDate->copy()->addDays(1)->format('Y-m-d H:i:s');
                $reviewedBy = 'SAS Admin';
                $adminRemarks = 'Finance report approved. All documents are in order.';
            } elseif ($reportStatus === 'delayed') {
                // Delayed - no submission yet, past deadline
                $reportStatus = 'delayed';
            }

            // Only create finance report if status is not 'not_required' and not 'pending'
            if (!in_array($event['finance_status'], ['not_required', 'pending'])) {
                DB::table('event_finance_reports')->insert([
                    'event_id' => $event['event_id'],
                    'orgs_id' => $orgsId,
                    'total_budget' => $totalBudget,
                    'total_expenses' => $totalExpenses,
                    'total_income' => $totalIncome,
                    'net_amount' => $netAmount,
                    'expense_breakdown' => json_encode($expenseBreakdown),
                    'income_breakdown' => json_encode($incomeBreakdown),
                    'notes' => 'Finance report for ' . $event['name'],
                    'supporting_document' => null,
                    'status' => $reportStatus === 'delayed' ? 'delayed' : $reportStatus,
                    'deadline_at' => $deadline->format('Y-m-d H:i:s'),
                    'submitted_at' => $submittedAt,
                    'reviewed_by' => $reviewedBy,
                    'reviewed_at' => $reviewedAt,
                    'admin_remarks' => $adminRemarks,
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ]);
                
                $this->command->info("  - Created finance report for: {$event['name']} (Status: {$reportStatus})");
            }

            // Also create pending finance report entry for events that need it
            if ($event['finance_status'] === 'pending') {
                DB::table('event_finance_reports')->insert([
                    'event_id' => $event['event_id'],
                    'orgs_id' => $orgsId,
                    'total_budget' => 0,
                    'total_expenses' => 0,
                    'total_income' => 0,
                    'net_amount' => 0,
                    'expense_breakdown' => null,
                    'income_breakdown' => null,
                    'notes' => null,
                    'supporting_document' => null,
                    'status' => 'pending',
                    'deadline_at' => $deadline->format('Y-m-d H:i:s'),
                    'submitted_at' => null,
                    'reviewed_by' => null,
                    'reviewed_at' => null,
                    'admin_remarks' => null,
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ]);
                
                $this->command->info("  - Created pending finance report for: {$event['name']}");
            }
        }
    }
}
