<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\UserNotification;
use Carbon\Carbon;

class EventNotificationService
{
    /**
     * Notification types for events
     */
    const TYPE_EVENT_APPROVED = 'event_approved';
    const TYPE_EVENT_DATE_LOCKED = 'event_date_locked';
    const TYPE_EVENT_REMINDER = 'event_reminder';
    const TYPE_EVENT_REJECTED = 'event_rejected';

    /**
     * Send notifications when an event is fully approved
     * This will notify all relevant users and dashboards
     * 
     * @param object $event The event object
     * @param string $approverName Name of the person who gave final approval
     * @return array Results of notification sending
     */
    public function sendEventApprovalNotifications($event, $approverName = 'Campus Director')
    {
        $results = [
            'success' => true,
            'notifications_sent' => 0,
            'errors' => []
        ];

        try {
            // Get event details with organization info
            $eventDetails = DB::table('events as e')
                ->leftJoin('organization_details as od', 'e.orgs_id', '=', 'od.orgs_id')
                ->where('e.id', $event->id ?? $event)
                ->select([
                    'e.*',
                    'od.orgs_name',
                    'od.orgs_type',
                    'od.orgs_adviser as adviser_id'
                ])
                ->first();

            if (!$eventDetails) {
                throw new \Exception('Event not found');
            }

            $eventName = $eventDetails->event_name;
            $orgName = $eventDetails->orgs_name ?? 'Organization';
            $startDate = Carbon::parse($eventDetails->start_date)->format('M d, Y');
            $endDate = Carbon::parse($eventDetails->end_date)->format('M d, Y');
            $location = $eventDetails->location ?? 'TBA';

            // Create notification message
            $title = "✅ Event Approved & Dates Locked: {$eventName}";
            $message = "The event \"{$eventName}\" by {$orgName} has been officially approved and the dates are now locked in.\n\n" .
                      "📅 Event Period: {$startDate} - {$endDate}\n" .
                      "📍 Location: {$location}\n\n" .
                      "These dates are now confirmed and reserved on the calendar. " .
                      "Approved by: {$approverName}";

            // 1. Notify the Student Organization (event owner)
            $this->notifyOrganization($eventDetails, $title, $message, $results);

            // Determine if org is unified (Not Affiliated)
            $isUnified = strtolower($eventDetails->orgs_type ?? '') === 'not affiliated';

            // 2. Notify the Adviser (if departmental organization)
            if ($eventDetails->adviser_id && !$isUnified) {
                $this->notifyAdviser($eventDetails, $title, $message, $results);
            }

            // 3. Notify SAS Admin
            $this->notifySASAdmin($eventDetails, $title, $message, $results);

            // 4. Notify Dean (if departmental organization)
            if (!$isUnified) {
                $this->notifyDean($eventDetails, $title, $message, $results);
            }

            // 5. Create a system-wide calendar notification
            $this->createCalendarNotification($eventDetails, $results);

            // 6. Update event to mark notification as sent
            DB::table('events')
                ->where('id', $eventDetails->id)
                ->update([
                    'notification_sent_at' => now()
                ]);

            Log::info('Event approval notifications sent', [
                'event_id' => $eventDetails->id,
                'event_name' => $eventName,
                'notifications_sent' => $results['notifications_sent']
            ]);

        } catch (\Exception $e) {
            $results['success'] = false;
            $results['errors'][] = $e->getMessage();
            Log::error('Error sending event approval notifications: ' . $e->getMessage());
        }

        return $results;
    }

    /**
     * Lock event dates and mark as confirmed
     * 
     * @param int|object $event Event ID or event object
     * @return bool Success status
     */
    public function lockEventDates($event)
    {
        try {
            $eventId = is_object($event) ? $event->id : $event;

            DB::table('events')
                ->where('id', $eventId)
                ->update([
                    'dates_locked' => true,
                    'dates_locked_at' => now(),
                    'updated_at' => now()
                ]);

            Log::info('Event dates locked', ['event_id' => $eventId]);
            return true;

        } catch (\Exception $e) {
            Log::error('Error locking event dates: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Notify the organization that owns the event
     */
    private function notifyOrganization($event, $title, $message, &$results)
    {
        try {
            // Get organization members/officers
            $orgMembers = DB::table('organization_officers')
                ->where('orgs_id', $event->orgs_id)
                ->whereIn('status', ['active', 'approved'])
                ->get();

            foreach ($orgMembers as $member) {
                $userId = $member->stud_id ?? $member->user_id;
                if ($userId) {
                    $this->createNotification($userId, 'organization', $title, $message, self::TYPE_EVENT_APPROVED, [
                        'event_id' => $event->id,
                        'event_name' => $event->event_name,
                        'orgs_id' => $event->orgs_id,
                        'start_date' => $event->start_date,
                        'end_date' => $event->end_date,
                        'location' => $event->location
                    ]);
                    $results['notifications_sent']++;
                }
            }

            // Also create a general notification for the organization
            $this->createNotification($event->orgs_id, 'organization_full', $title, $message, self::TYPE_EVENT_APPROVED, [
                'event_id' => $event->id,
                'event_name' => $event->event_name,
                'is_org_notification' => true
            ]);
            $results['notifications_sent']++;

        } catch (\Exception $e) {
            $results['errors'][] = 'Organization notification failed: ' . $e->getMessage();
        }
    }

    /**
     * Notify the adviser
     */
    private function notifyAdviser($event, $title, $message, &$results)
    {
        try {
            if (!$event->adviser_id) return;

            // Get adviser details
            $adviser = DB::table('advisers')
                ->where('adviser_id', $event->adviser_id)
                ->first();

            if ($adviser) {
                $this->createNotification(
                    $adviser->adviser_id,
                    'adviser',
                    $title,
                    $message,
                    self::TYPE_EVENT_APPROVED,
                    [
                        'event_id' => $event->id,
                        'event_name' => $event->event_name,
                        'orgs_id' => $event->orgs_id
                    ]
                );
                $results['notifications_sent']++;
            }

        } catch (\Exception $e) {
            $results['errors'][] = 'Adviser notification failed: ' . $e->getMessage();
        }
    }

    /**
     * Notify SAS Admin
     */
    private function notifySASAdmin($event, $title, $message, &$results)
    {
        try {
            // Get SAS admin users
            $sasUsers = DB::table('users')
                ->where('role', 'sas')
                ->orWhere('user_type', 'sas')
                ->get();

            foreach ($sasUsers as $sasUser) {
                $this->createNotification(
                    $sasUser->id ?? $sasUser->user_id,
                    'sas',
                    $title,
                    $message,
                    self::TYPE_EVENT_APPROVED,
                    [
                        'event_id' => $event->id,
                        'event_name' => $event->event_name,
                        'orgs_id' => $event->orgs_id
                    ]
                );
                $results['notifications_sent']++;
            }

            // Also check secure_user_settings for SAS credentials
            $secureUsers = DB::table('secure_user_settings')
                ->where('role', 'sas_admin')
                ->get();

            foreach ($secureUsers as $secureUser) {
                $this->createNotification(
                    $secureUser->username,
                    'sas',
                    $title,
                    $message,
                    self::TYPE_EVENT_APPROVED,
                    [
                        'event_id' => $event->id,
                        'event_name' => $event->event_name,
                        'orgs_id' => $event->orgs_id
                    ]
                );
                $results['notifications_sent']++;
            }

        } catch (\Exception $e) {
            $results['errors'][] = 'SAS notification failed: ' . $e->getMessage();
        }
    }

    /**
     * Notify the College Dean
     */
    private function notifyDean($event, $title, $message, &$results)
    {
        try {
            // Get the dean based on organization's college/department
            $deans = DB::table('college_deans')
                ->where('college', $event->orgs_type)
                ->where('status', 'active')
                ->get();

            foreach ($deans as $dean) {
                $this->createNotification(
                    $dean->dean_id ?? $dean->id,
                    'dean',
                    $title,
                    $message,
                    self::TYPE_EVENT_APPROVED,
                    [
                        'event_id' => $event->id,
                        'event_name' => $event->event_name,
                        'orgs_id' => $event->orgs_id
                    ]
                );
                $results['notifications_sent']++;
            }

        } catch (\Exception $e) {
            $results['errors'][] = 'Dean notification failed: ' . $e->getMessage();
        }
    }

    /**
     * Create a calendar-wide notification for all users
     */
    private function createCalendarNotification($event, &$results)
    {
        try {
            // Insert into a calendar_events or announcements table for public visibility
            $announcementId = DB::table('announcements')->insertGetId([
                'title' => "📅 New Event: {$event->event_name}",
                'message' => "A new event \"{$event->event_name}\" has been approved and scheduled.\n\n" .
                            "Organization: " . ($event->orgs_displayed_name ?? $event->orgs_name) . "\n" .
                            "Date: " . Carbon::parse($event->start_date)->format('M d, Y') . " - " . Carbon::parse($event->end_date)->format('M d, Y') . "\n" .
                            "Location: " . ($event->location ?? 'TBA'),
                'audience' => 'all',
                'category' => 'event',
                'is_published' => true,
                'is_emergency' => false,
                'created_by' => 'System',
                'created_by_role' => 'system',
                'source' => 'event_approval',
                'publish_at' => now(),
                'expires_at' => Carbon::parse($event->end_date)->addDays(1),
                'created_at' => now(),
                'updated_at' => now()
            ]);

            $results['notifications_sent']++;
            $results['announcement_id'] = $announcementId;

        } catch (\Exception $e) {
            // This might fail if announcements table structure is different
            Log::warning('Calendar announcement creation failed: ' . $e->getMessage());
            $results['errors'][] = 'Calendar notification failed: ' . $e->getMessage();
        }
    }

    /**
     * Create a user notification record
     */
    private function createNotification($userId, $userType, $title, $message, $notificationType, $metadata = [])
    {
        try {
            DB::table('user_notifications')->insert([
                'user_id' => $userId,
                'user_type' => $userType,
                'notification_type' => $notificationType,
                'title' => $title,
                'message' => $message,
                'is_read' => false,
                'priority' => 'high',
                'metadata' => json_encode($metadata),
                'created_at' => now(),
                'updated_at' => now()
            ]);

            return true;
        } catch (\Exception $e) {
            Log::error('Failed to create notification: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Send rejection notification
     */
    public function sendEventRejectionNotification($event, $reason, $rejectedBy = 'Campus Director')
    {
        try {
            $eventDetails = DB::table('events as e')
                ->leftJoin('organization_details as od', 'e.orgs_id', '=', 'od.orgs_id')
                ->where('e.id', is_object($event) ? $event->id : $event)
                ->select(['e.*', 'od.orgs_name', 'od.orgs_adviser as adviser_id'])
                ->first();

            if (!$eventDetails) return ['success' => false, 'message' => 'Event not found'];

            $title = "❌ Event Rejected: {$eventDetails->event_name}";
            $message = "Unfortunately, the event \"{$eventDetails->event_name}\" has been rejected.\n\n" .
                      "Reason: {$reason}\n\n" .
                      "Rejected by: {$rejectedBy}\n\n" .
                      "Please review the feedback and submit a revised proposal if needed.";

            // Notify the organization
            $this->createNotification(
                $eventDetails->orgs_id,
                'organization_full',
                $title,
                $message,
                self::TYPE_EVENT_REJECTED,
                [
                    'event_id' => $eventDetails->id,
                    'event_name' => $eventDetails->event_name,
                    'rejection_reason' => $reason
                ]
            );

            return ['success' => true, 'notifications_sent' => 1];

        } catch (\Exception $e) {
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }
}
