<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AnnouncementSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * Creates sample announcements and notifications for the notification bell
     */
    public function run(): void
    {
        $now = Carbon::now();
        
        // Get accredited organizations for organization-specific announcements
        $accreditedOrgs = DB::table('organization_applications')
            ->whereNotNull('orgsync_organization_id')
            ->where('cd_approval_status', 'approved')
            ->select('orgsync_organization_id', 'organization_name')
            ->get();
        
        $this->command->info("Creating announcements for OrgSync+ System...\n");

        // Define announcements data
        $announcements = [
            // === EMERGENCY/URGENT ANNOUNCEMENTS ===
            [
                'ANN_TITLE' => '🚨 Important: System Maintenance Scheduled',
                'ANN_MESSAGE' => '<p>Dear OrgSync+ Users,</p><p>The OrgSync+ system will undergo scheduled maintenance on <strong>January 10, 2026 from 10:00 PM to 2:00 AM</strong>. During this time, the system will be temporarily unavailable.</p><p>Please save all your work before the maintenance window. We apologize for any inconvenience.</p><p>Thank you for your understanding.</p><p><strong>IT Support Team</strong></p>',
                'target_audience' => 'all',
                'is_emergency' => true,
                'is_active' => true,
                'is_archived' => false,
                'created_by' => 'IT Support',
                'published_at' => $now->copy()->subDays(1),
                'expires_at' => $now->copy()->addDays(5),
                'views_count' => 45,
                'priority' => 'urgent',
                'source' => 'it_admin'
            ],
            [
                'ANN_TITLE' => '📢 Deadline Reminder: Activity Proposals Due Friday',
                'ANN_MESSAGE' => '<p>Good day, Student Organizations!</p><p>This is a friendly reminder that all <strong>Activity Proposals for the 2nd Semester</strong> must be submitted by <strong>Friday, January 10, 2026</strong>.</p><p>Please ensure the following are completed:</p><ul><li>Accomplished Activity Proposal Form</li><li>Budget Plan</li><li>Supporting Documents</li></ul><p>Late submissions will not be accepted. Submit via the OrgSync+ Events module.</p><p>Best regards,<br><strong>Student Affairs and Services Office</strong></p>',
                'target_audience' => 'organizations',
                'is_emergency' => false,
                'is_active' => true,
                'is_archived' => false,
                'created_by' => 'SAS Office',
                'published_at' => $now->copy()->subDays(2),
                'expires_at' => $now->copy()->addDays(3),
                'views_count' => 78,
                'priority' => 'high',
                'source' => 'sas'
            ],
            
            // === GENERAL ANNOUNCEMENTS ===
            [
                'ANN_TITLE' => '🎉 Welcome Back for 2nd Semester, A.Y. 2025-2026!',
                'ANN_MESSAGE' => '<p>Dear CTU Community,</p><p>Welcome back to the 2nd Semester of Academic Year 2025-2026!</p><p>We hope you had a restful break. As we start the new semester, the Student Affairs and Services Office is committed to supporting all student organizations in achieving their goals.</p><p>Key dates to remember:</p><ul><li>January 6, 2026 - First day of classes</li><li>January 15, 2026 - Organization registration deadline</li><li>January 20-24, 2026 - Organization Week</li></ul><p>Let\'s make this semester productive and memorable!</p><p><strong>SAS Office</strong></p>',
                'target_audience' => 'all',
                'is_emergency' => false,
                'is_active' => true,
                'is_archived' => false,
                'created_by' => 'SAS Office',
                'published_at' => $now->copy()->subDays(5),
                'expires_at' => $now->copy()->addDays(30),
                'views_count' => 156,
                'priority' => 'normal',
                'source' => 'sas'
            ],
            [
                'ANN_TITLE' => '📋 Organization Week 2026 - Call for Participation',
                'ANN_MESSAGE' => '<p>Attention all accredited student organizations!</p><p>The <strong>Organization Week 2026</strong> will be held on <strong>January 20-24, 2026</strong> at the CTU Main Campus.</p><p>Activities include:</p><ul><li>Organization Showcase Booths</li><li>Membership Drive</li><li>Inter-Org Sports Tournament</li><li>Talent Competition</li><li>Leadership Summit</li></ul><p>Registration is now open! Submit your participation form through OrgSync+ Events module by January 15, 2026.</p><p>Don\'t miss this opportunity to showcase your organization!</p><p><strong>SAS - Student Organizations Unit</strong></p>',
                'target_audience' => 'organizations',
                'is_emergency' => false,
                'is_active' => true,
                'is_archived' => false,
                'created_by' => 'SAS Office',
                'published_at' => $now->copy()->subDays(3),
                'expires_at' => $now->copy()->addDays(15),
                'views_count' => 89,
                'priority' => 'normal',
                'source' => 'sas'
            ],
            [
                'ANN_TITLE' => '💼 Campus Director\'s Message: New Semester Guidelines',
                'ANN_MESSAGE' => '<p>Dear Students and Organization Officers,</p><p>As we begin the new semester, I would like to remind everyone of the updated guidelines for student organization activities:</p><ol><li>All events must be submitted at least 2 weeks before the intended date</li><li>Finance reports are due within 5 days after event completion</li><li>Organizations must maintain at least 70% officer attendance in meetings</li><li>Community outreach programs are highly encouraged</li></ol><p>Let us work together to make this semester successful and impactful.</p><p>Warm regards,<br><strong>Dr. Maria Santos<br>Campus Director</strong></p>',
                'target_audience' => 'all',
                'is_emergency' => false,
                'is_active' => true,
                'is_archived' => false,
                'created_by' => 'Campus Director',
                'published_at' => $now->copy()->subDays(4),
                'expires_at' => $now->copy()->addDays(60),
                'views_count' => 234,
                'priority' => 'high',
                'source' => 'cd'
            ],
            [
                'ANN_TITLE' => '🔧 OrgSync+ New Features Released!',
                'ANN_MESSAGE' => '<p>Hello OrgSync+ Users!</p><p>We are excited to announce new features that have been added to the system:</p><ul><li><strong>Enhanced Event Management</strong> - Track attendance with QR codes</li><li><strong>Finance Report Module</strong> - Submit and track financial reports</li><li><strong>Organization Hub</strong> - View all accredited organizations</li><li><strong>Improved Notifications</strong> - Real-time alerts for important updates</li></ul><p>These features are designed to make organization management easier and more efficient.</p><p>For any technical issues, please contact IT Support.</p><p><strong>IT Development Team</strong></p>',
                'target_audience' => 'all',
                'is_emergency' => false,
                'is_active' => true,
                'is_archived' => false,
                'created_by' => 'IT Support',
                'published_at' => $now->copy()->subHours(12),
                'expires_at' => $now->copy()->addDays(30),
                'views_count' => 67,
                'priority' => 'normal',
                'source' => 'it_admin'
            ],
            [
                'ANN_TITLE' => '📊 Monthly Organization Performance Report Due',
                'ANN_MESSAGE' => '<p>Good day, Organization Presidents!</p><p>This is a reminder that the <strong>Monthly Organization Performance Report</strong> for January 2026 is due on <strong>January 31, 2026</strong>.</p><p>The report should include:</p><ul><li>Activities conducted</li><li>Member participation statistics</li><li>Financial summary</li><li>Upcoming plans</li></ul><p>Reports can be submitted through the OrgSync+ Reports module.</p><p><strong>SAS - Student Organizations Unit</strong></p>',
                'target_audience' => 'organizations',
                'is_emergency' => false,
                'is_active' => true,
                'is_archived' => false,
                'created_by' => 'SAS Office',
                'published_at' => $now->copy()->subHours(6),
                'expires_at' => $now->copy()->addDays(25),
                'views_count' => 34,
                'priority' => 'normal',
                'source' => 'sas'
            ],
            [
                'ANN_TITLE' => '🎓 Leadership Training Workshop - Free Registration',
                'ANN_MESSAGE' => '<p>Calling all student leaders!</p><p>The Student Affairs and Services Office, in partnership with the Office of the Campus Director, is conducting a <strong>FREE Leadership Training Workshop</strong>.</p><p><strong>Details:</strong></p><ul><li>Date: January 18, 2026 (Saturday)</li><li>Time: 8:00 AM - 5:00 PM</li><li>Venue: CTU Main Auditorium</li><li>Topics: Leadership Styles, Conflict Resolution, Event Management, Financial Literacy</li></ul><p>Certificate of Participation will be provided. Limited slots only!</p><p>Register now through OrgSync+ Events.</p><p><strong>SAS Office</strong></p>',
                'target_audience' => 'organizations',
                'is_emergency' => false,
                'is_active' => true,
                'is_archived' => false,
                'created_by' => 'SAS Office',
                'published_at' => $now->copy()->subDays(1),
                'expires_at' => $now->copy()->addDays(12),
                'views_count' => 112,
                'priority' => 'normal',
                'source' => 'sas'
            ],
        ];

        $createdCount = 0;
        $createdAnnouncements = [];

        foreach ($announcements as $announcement) {
            $priority = $announcement['priority'];
            $source = $announcement['source'];
            unset($announcement['priority'], $announcement['source']);

            // Don't set ANN_ID - it's auto_increment
            $announcement['SAS_ID'] = 'SAS001'; // Default SAS staff ID
            $announcement['created_at'] = $announcement['published_at'];
            $announcement['updated_at'] = $now;

            $annId = DB::table('announcements')->insertGetId($announcement);
            
            $createdAnnouncements[] = [
                'id' => $annId,
                'title' => $announcement['ANN_TITLE'],
                'priority' => $priority,
                'source' => $source,
                'target_audience' => $announcement['target_audience'],
                'is_emergency' => $announcement['is_emergency'],
            ];

            $this->command->info("Created announcement: {$announcement['ANN_TITLE']}");
            $createdCount++;
        }

        // Create user_notifications for each announcement to make them appear in the bell
        $this->createUserNotifications($createdAnnouncements, $accreditedOrgs, $now);

        $this->command->info("\n✅ Seeding complete!");
        $this->command->info("Created {$createdCount} announcements");
        $this->command->info("Notifications have been linked to the notification bell");
    }

    /**
     * Create user notifications for announcements
     */
    private function createUserNotifications(array $announcements, $accreditedOrgs, Carbon $now): void
    {
        $this->command->info("\nCreating user notifications...");

        foreach ($announcements as $announcement) {
            // For each accredited organization, create a notification
            foreach ($accreditedOrgs as $org) {
                // Check if announcement is targeted to this audience
                $targetAudience = $announcement['target_audience'];
                if ($targetAudience !== 'all' && $targetAudience !== 'organizations') {
                    continue;
                }

                // Create notification for the organization
                // Map emergency to 'urgent' since priority enum is: low, normal, high, urgent
                $priorityValue = $announcement['is_emergency'] ? 'urgent' : $announcement['priority'];
                if (!in_array($priorityValue, ['low', 'normal', 'high', 'urgent'])) {
                    $priorityValue = 'normal';
                }
                
                DB::table('user_notifications')->insert([
                    'user_id' => $org->orgsync_organization_id,
                    'user_type' => 'organization',
                    'announcement_id' => $announcement['id'], // Already numeric
                    'notification_type' => $announcement['source'],
                    'title' => $announcement['title'],
                    'message' => strip_tags(substr($announcement['title'], 0, 200)),
                    'priority' => $priorityValue,
                    'is_read' => false,
                    'read_at' => null,
                    'created_at' => $now->copy()->subHours(rand(1, 24)),
                    'updated_at' => $now,
                ]);
            }
        }

        $this->command->info("  - Notifications linked to " . $accreditedOrgs->count() . " accredited organization(s)");
    }
}
