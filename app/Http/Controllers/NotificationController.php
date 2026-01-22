<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\UserNotification;
use App\Models\Announcement;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class NotificationController extends Controller
{
    /**
     * Notification source constants
     */
    const SOURCE_SAS = 'sas';
    const SOURCE_CD = 'cd';
    const SOURCE_IT_ADMIN = 'it_admin';
    const SOURCE_STUDENT_ORG = 'student_org';
    const SOURCE_SYSTEM = 'system';
    const SOURCE_EVENT_APPROVAL = 'event_approval';
    
    /**
     * Get user notifications - includes ALL system events:
     * - SAS Announcements
     * - Campus Director (CD) Announcements
     * - IT Admin Maintenance Notifications
     * - Student Organization Announcements
     * - Event Approval Notifications (locked dates)
     * - Emergency alerts (highest priority)
     */
    public function getUserNotifications(Request $request): JsonResponse
    {
        $userId = $request->input('user_id', session('user_id', session('STUD_ID_NUMBER', 'guest')));
        $userType = $request->input('user_type', session('user_role', 'student'));
        $limit = $request->input('limit', 15);
        
        // Get list of read announcement IDs for this user
        $readAnnouncementIds = $this->getReadAnnouncementIds($userId);
        
        try {
            $allNotifications = collect();
            
            // 1. Get notifications from user_notifications table (All Sources)
            $priorityOrder = "CASE
                WHEN priority = 'emergency' THEN 0
                WHEN priority = 'urgent' THEN 1
                WHEN priority = 'high' THEN 2
                WHEN priority = 'normal' THEN 3
                WHEN priority = 'low' THEN 4
                ELSE 5 END";

            $userNotifications = UserNotification::forUser($userId, $userType)
                ->with('announcement')
                ->orderBy('is_read', 'asc')
                ->orderByRaw($priorityOrder)
                ->orderBy('created_at', 'desc')
                ->limit($limit)
                ->get();
            
            // Format user notifications
            foreach ($userNotifications as $notification) {
                $announcement = $notification->announcement;
                $clean_message = strip_tags($announcement->message ?? $notification->message ?? '');
                $preview = substr($clean_message, 0, 100) . (strlen($clean_message) > 100 ? '...' : '');
                
                // Determine notification source and styling
                $source = $this->determineNotificationSource($notification, $announcement);
                $sourceInfo = $this->getSourceInfo($source);
                
                $isEmergency = ($announcement->is_emergency ?? false) || $notification->priority === 'emergency';
                
                // Check if read from announcement_reads table
                $announcementId = $notification->announcement_id ?? $notification->id;
                $isRead = in_array((string)$announcementId, $readAnnouncementIds) || ($notification->is_read ?? false);
                
                $allNotifications->push([
                    'id' => (int)$notification->id,
                    'announcement_id' => $notification->announcement_id ?? $notification->id,
                    'title' => $announcement->title ?? $notification->title,
                    'message' => $clean_message,
                    'preview' => $preview,
                    'type' => 'announcement',
                    'notification_type' => $notification->notification_type ?? 'announcement',
                    'source' => $source,
                    'source_label' => $sourceInfo['label'],
                    'source_color' => $sourceInfo['color'],
                    'source_icon' => $sourceInfo['icon'],
                    'is_emergency' => $isEmergency,
                    'is_read' => $isRead,
                    'created_by' => $announcement->created_by ?? $sourceInfo['label'],
                    'icon' => $isEmergency ? '🚨' : $sourceInfo['icon'],
                    'date' => $notification->created_at->format('M d, Y - h:i A'),
                    'date_short' => $notification->created_at->format('M d'),
                    'time' => $notification->created_at->format('h:i A'),
                    'time_ago' => $notification->created_at->diffForHumans(),
                    'timestamp' => $notification->created_at->timestamp,
                    'read' => $isRead,
                    'priority' => $isEmergency ? 'emergency' : ($notification->priority ?? 'normal'),
                    'priority_order' => $this->getPriorityOrder($isEmergency ? 'emergency' : ($notification->priority ?? 'normal')),
                    'organization_name' => null,
                    'link' => "/announcements/{$notification->announcement_id}?from=notification"
                ]);
            }
            
            // 2. Get organization events (for all organizations or user's organization)
            $orgEvents = $this->getOrganizationEvents($userId, $userType);
            $allNotifications = $allNotifications->merge($orgEvents);
            
            // 3. Get IT Admin maintenance notifications
            $maintenanceNotifications = $this->getMaintenanceNotifications($userType);
            $allNotifications = $allNotifications->merge($maintenanceNotifications);
            
            // 4. Get Campus Director announcements
            $cdAnnouncements = $this->getCDNotifications($userType);
            $allNotifications = $allNotifications->merge($cdAnnouncements);
            
            // 5. Get Student Organization announcements
            $studentOrgAnnouncements = $this->getStudentOrgNotifications($userId, $userType);
            $allNotifications = $allNotifications->merge($studentOrgAnnouncements);
            
            // 6. Get recent announcements if notifications are empty
            if ($allNotifications->isEmpty()) {
                $announcements = Announcement::active()
                    ->published()
                    ->forAudience($userType)
                    ->orderBy('is_emergency', 'desc')
                    ->orderBy('created_at', 'desc')
                    ->limit($limit)
                    ->get();
                
                foreach ($announcements as $announcement) {
                    $clean_message = strip_tags($announcement->message ?? '');
                    $preview = substr($clean_message, 0, 100) . (strlen($clean_message) > 100 ? '...' : '');
                    $source = $this->determineAnnouncementSource($announcement);
                    $sourceInfo = $this->getSourceInfo($source);
                    
                    // Check if read from announcement_reads table
                    $isRead = in_array((string)$announcement->id, $readAnnouncementIds);
                    
                    $allNotifications->push([
                        'id' => (int)$announcement->id,
                        'announcement_id' => $announcement->id,
                        'title' => $announcement->title,
                        'message' => $clean_message,
                        'preview' => $preview,
                        'type' => 'announcement',
                        'notification_type' => 'announcement',
                        'source' => $source,
                        'source_label' => $sourceInfo['label'],
                        'source_color' => $sourceInfo['color'],
                        'source_icon' => $sourceInfo['icon'],
                        'is_emergency' => $announcement->is_emergency ?? false,
                        'is_read' => $isRead,
                        'created_by' => $announcement->created_by ?? $sourceInfo['label'],
                        'icon' => $announcement->is_emergency ? '🚨' : $sourceInfo['icon'],
                        'date' => $announcement->created_at->format('M d, Y - h:i A'),
                        'date_short' => $announcement->created_at->format('M d'),
                        'time' => $announcement->created_at->format('h:i A'),
                        'time_ago' => $announcement->created_at->diffForHumans(),
                        'timestamp' => $announcement->created_at->timestamp,
                        'read' => $isRead,
                        'priority' => $announcement->is_emergency ? 'emergency' : 'normal',
                        'priority_order' => $this->getPriorityOrder($announcement->is_emergency ? 'emergency' : 'normal'),
                        'organization_name' => null,
                        'link' => "/announcements/{$announcement->id}?from=notification"
                    ]);
                }
            }
            
            // Sort all notifications: EMERGENCY FIRST, then unread, then by priority, then by timestamp
            $sorted = $allNotifications->sortBy([
                ['priority_order', 'asc'],  // Emergency (0) comes first
                ['read', 'asc'],             // Unread before read
                ['timestamp', 'desc']        // Most recent first
            ])->take($limit)->values();
            
            $unread_count = $sorted->where('read', false)->count();
            $emergency_count = $sorted->where('is_emergency', true)->count();
            $event_count = $sorted->where('notification_type', 'event')->count();
            
            return response()->json([
                'success' => true,
                'notifications' => $sorted->values(),
                'total_count' => $sorted->count(),
                'unread_count' => $unread_count,
                'emergency_count' => $emergency_count,
                'event_count' => $event_count,
                'last_updated' => now()->toDateTimeString(),
                'server_time' => time()
            ]);
            
        } catch (\Exception $e) {
            Log::error('Error in getUserNotifications: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
                'notifications' => [],
                'total_count' => 0,
                'unread_count' => 0,
                'emergency_count' => 0
            ], 500);
        }
    }
    
    /**
     * Determine notification source from notification/announcement
     */
    private function determineNotificationSource($notification, $announcement): string
    {
        $notificationType = $notification->notification_type ?? '';
        $createdBy = strtolower($announcement->created_by ?? '');
        
        if (str_contains($notificationType, 'maintenance') || str_contains($createdBy, 'it')) {
            return self::SOURCE_IT_ADMIN;
        }
        if (str_contains($notificationType, 'cd') || str_contains($createdBy, 'director') || str_contains($createdBy, 'cd')) {
            return self::SOURCE_CD;
        }
        if (str_contains($notificationType, 'org') || str_contains($notificationType, 'student')) {
            return self::SOURCE_STUDENT_ORG;
        }
        
        return self::SOURCE_SAS;
    }
    
    /**
     * Determine announcement source
     */
    private function determineAnnouncementSource($announcement): string
    {
        $createdBy = strtolower($announcement->created_by ?? '');
        $type = strtolower($announcement->type ?? '');
        $title = strtolower($announcement->title ?? '');
        
        if (str_contains($type, 'maintenance') || str_contains($createdBy, 'it') || str_contains($title, 'maintenance')) {
            return self::SOURCE_IT_ADMIN;
        }
        if (str_contains($createdBy, 'director') || str_contains($createdBy, 'cd')) {
            return self::SOURCE_CD;
        }
        if (str_contains($createdBy, 'organization') || str_contains($createdBy, 'org')) {
            return self::SOURCE_STUDENT_ORG;
        }
        
        return self::SOURCE_SAS;
    }
    
    /**
     * Get list of announcement IDs that the user has read
     */
    private function getReadAnnouncementIds($userId): array
    {
        try {
            return DB::table('announcement_reads')
                ->where('user_id', $userId)
                ->pluck('announcement_id')
                ->map(fn($id) => (string) $id)
                ->toArray();
        } catch (\Exception $e) {
            Log::warning('Error fetching read announcements: ' . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Get source information (label, color, icon)
     */
    private function getSourceInfo(string $source): array
    {
        return match($source) {
            self::SOURCE_SAS => [
                'label' => 'SAS',
                'color' => '#007bff',
                'icon' => '📢'
            ],
            self::SOURCE_CD => [
                'label' => 'Campus Director',
                'color' => '#6f42c1',
                'icon' => '🎓'
            ],
            self::SOURCE_IT_ADMIN => [
                'label' => 'IT Admin',
                'color' => '#fd7e14',
                'icon' => '🔧'
            ],
            self::SOURCE_STUDENT_ORG => [
                'label' => 'Student Org',
                'color' => '#28a745',
                'icon' => '🏛️'
            ],
            self::SOURCE_EVENT_APPROVAL, 'event_approved', 'event_date_locked' => [
                'label' => 'Event Approved',
                'color' => '#28a745',
                'icon' => '✅'
            ],
            default => [
                'label' => 'System',
                'color' => '#6c757d',
                'icon' => '📋'
            ]
        };
    }
    
    /**
     * Get priority order for sorting (lower = higher priority)
     */
    private function getPriorityOrder(string $priority): int
    {
        return match($priority) {
            'emergency' => 0,
            'urgent' => 1,
            'high' => 2,
            'normal' => 3,
            'low' => 4,
            default => 5
        };
    }
    
    /**
     * Get IT Admin maintenance notifications
     */
    private function getMaintenanceNotifications(string $userType): \Illuminate\Support\Collection
    {
        $notifications = collect();
        
        try {
            // Check for maintenance announcements in announcements table
            $maintenanceAnnouncements = Announcement::where(function($query) {
                    $query->where('type', 'maintenance')
                          ->orWhere('created_by', 'LIKE', '%IT%')
                          ->orWhere('ANN_TITLE', 'LIKE', '%maintenance%')
                          ->orWhere('ANN_TITLE', 'LIKE', '%system%');
                })
                ->where('is_active', true)
                ->where(function($query) {
                    $query->whereNull('expires_at')
                          ->orWhere('expires_at', '>', now());
                })
                ->orderByRaw('COALESCE(is_emergency, 0) DESC')
                ->orderBy('created_at', 'desc')
                ->limit(5)
                ->get();
            
            foreach ($maintenanceAnnouncements as $announcement) {
                $clean_message = strip_tags($announcement->message ?? '');
                $preview = substr($clean_message, 0, 80) . '...';
                $createdAt = Carbon::parse($announcement->created_at);
                
                $notifications->push([
                    'id' => 'maint_' . $announcement->id,
                    'announcement_id' => $announcement->id,
                    'title' => $announcement->title,
                    'message' => $clean_message,
                    'preview' => $preview,
                    'type' => 'maintenance',
                    'notification_type' => 'maintenance',
                    'source' => self::SOURCE_IT_ADMIN,
                    'source_label' => 'IT Admin',
                    'source_color' => '#fd7e14',
                    'source_icon' => '🔧',
                    'is_emergency' => $announcement->is_emergency ?? false,
                    'is_read' => false,
                    'created_by' => 'IT Admin',
                    'icon' => $announcement->is_emergency ? '🚨' : '🔧',
                    'date' => $createdAt->format('M d, Y - h:i A'),
                    'date_short' => $createdAt->format('M d'),
                    'time' => $createdAt->format('h:i A'),
                    'time_ago' => $createdAt->diffForHumans(),
                    'timestamp' => $createdAt->timestamp,
                    'read' => false,
                    'priority' => $announcement->is_emergency ? 'emergency' : 'normal',
                    'priority_order' => $this->getPriorityOrder($announcement->is_emergency ? 'emergency' : 'normal'),
                    'organization_name' => null,
                    'link' => "/announcements/{$announcement->id}?from=notification"
                ]);
            }
        } catch (\Exception $e) {
            Log::warning('Error fetching maintenance notifications: ' . $e->getMessage());
        }
        
        return $notifications;
    }
    
    /**
     * Get Campus Director (CD) announcements
     */
    private function getCDNotifications(string $userType): \Illuminate\Support\Collection
    {
        $notifications = collect();
        
        try {
            // Check for CD announcements
            $cdAnnouncements = Announcement::where(function($query) {
                    $query->where('created_by', 'LIKE', '%Director%')
                          ->orWhere('created_by', 'LIKE', '%CD%')
                          ->orWhere('ANN_TITLE', 'LIKE', '%campus%');
                })
                ->where('is_active', true)
                ->where(function($query) {
                    $query->whereNull('expires_at')
                          ->orWhere('expires_at', '>', now());
                })
                ->orderByRaw('COALESCE(is_emergency, 0) DESC')
                ->orderBy('created_at', 'desc')
                ->limit(5)
                ->get();
            
            foreach ($cdAnnouncements as $announcement) {
                $clean_message = strip_tags($announcement->message ?? '');
                $preview = substr($clean_message, 0, 80) . '...';
                $createdAt = Carbon::parse($announcement->created_at);
                
                $notifications->push([
                    'id' => 'cd_' . $announcement->id,
                    'announcement_id' => $announcement->id,
                    'title' => $announcement->title,
                    'message' => $clean_message,
                    'preview' => $preview,
                    'type' => 'announcement',
                    'notification_type' => 'cd_announcement',
                    'source' => self::SOURCE_CD,
                    'source_label' => 'Campus Director',
                    'source_color' => '#6f42c1',
                    'source_icon' => '🎓',
                    'is_emergency' => $announcement->is_emergency ?? false,
                    'is_read' => false,
                    'created_by' => 'Campus Director',
                    'icon' => $announcement->is_emergency ? '🚨' : '🎓',
                    'date' => $createdAt->format('M d, Y - h:i A'),
                    'date_short' => $createdAt->format('M d'),
                    'time' => $createdAt->format('h:i A'),
                    'time_ago' => $createdAt->diffForHumans(),
                    'timestamp' => $createdAt->timestamp,
                    'read' => false,
                    'priority' => $announcement->is_emergency ? 'emergency' : 'normal',
                    'priority_order' => $this->getPriorityOrder($announcement->is_emergency ? 'emergency' : 'normal'),
                    'organization_name' => null,
                    'link' => "/announcements/{$announcement->id}?from=notification"
                ]);
            }
        } catch (\Exception $e) {
            Log::warning('Error fetching CD notifications: ' . $e->getMessage());
        }
        
        return $notifications;
    }
    
    /**
     * Get Student Organization announcements
     */
    private function getStudentOrgNotifications(string $userId, string $userType): \Illuminate\Support\Collection
    {
        $notifications = collect();
        
        try {
            // Get user's organization if applicable
            $user = User::where('user_id', $userId)->first();
            $userOrgsId = $user->orgs_id ?? null;
            
            // Check for organization-related announcements (by created_by field containing org-related keywords)
            $orgAnnouncements = Announcement::where(function($query) {
                    $query->where('created_by', 'LIKE', '%Organization%')
                          ->orWhere('created_by', 'LIKE', '%Org%')
                          ->orWhere('ANN_TITLE', 'LIKE', '%organization%');
                })
                ->where('is_active', true)
                ->where(function($query) {
                    $query->whereNull('expires_at')
                          ->orWhere('expires_at', '>', now());
                })
                ->orderByRaw('COALESCE(is_emergency, 0) DESC')
                ->orderBy('created_at', 'desc')
                ->limit(5)
                ->get();
            
            foreach ($orgAnnouncements as $announcement) {
                $clean_message = strip_tags($announcement->message ?? '');
                $preview = substr($clean_message, 0, 80) . '...';
                $createdAt = Carbon::parse($announcement->created_at);
                
                // Get organization name from created_by field
                $orgName = 'Student Organization';
                if ($announcement->created_by) {
                    $orgName = $announcement->created_by;
                }
                
                $notifications->push([
                    'id' => 'org_' . $announcement->id,
                    'announcement_id' => $announcement->id,
                    'title' => $announcement->title,
                    'message' => $clean_message,
                    'preview' => $preview,
                    'type' => 'announcement',
                    'notification_type' => 'org_announcement',
                    'source' => self::SOURCE_STUDENT_ORG,
                    'source_label' => $orgName,
                    'source_color' => '#28a745',
                    'source_icon' => '🏛️',
                    'is_emergency' => $announcement->is_emergency ?? false,
                    'is_read' => false,
                    'created_by' => $orgName,
                    'icon' => $announcement->is_emergency ? '🚨' : '🏛️',
                    'date' => $createdAt->format('M d, Y - h:i A'),
                    'date_short' => $createdAt->format('M d'),
                    'time' => $createdAt->format('h:i A'),
                    'time_ago' => $createdAt->diffForHumans(),
                    'timestamp' => $createdAt->timestamp,
                    'read' => false,
                    'priority' => $announcement->is_emergency ? 'emergency' : 'normal',
                    'priority_order' => $this->getPriorityOrder($announcement->is_emergency ? 'emergency' : 'normal'),
                    'organization_name' => $orgName,
                    'link' => "/announcements/{$announcement->id}?from=notification"
                ]);
            }
        } catch (\Exception $e) {
            Log::warning('Error fetching student org notifications: ' . $e->getMessage());
        }
        
        return $notifications;
    }
    
    /**
     * Get organization events as notifications
     */
    private function getOrganizationEvents($userId, $userType): \Illuminate\Support\Collection
    {
        $notifications = collect();
        
        try {
            // Get user's organization if applicable
            $user = User::where('user_id', $userId)->first();
            $userOrgsId = $user->orgs_id ?? null;
            
            // Build events query based on user type (using events table)
            $eventsQuery = DB::table('events as e')
                ->leftJoin('organization_details as o', 'e.orgs_id', '=', 'o.orgs_id');
            
            // For students/organization users, show their org's events + approved events from other orgs
            if (in_array($userType, ['student', 'students', 'organizations'])) {
                $eventsQuery->where(function($query) use ($userOrgsId) {
                    // User's organization events (all statuses)
                    if ($userOrgsId) {
                        $query->where('e.orgs_id', $userOrgsId);
                    }
                    // OR approved events from all organizations (for visibility)
                    $query->orWhere('e.overall_status', 'approved');
                });
            } else {
                // For staff/admin, show all recent events
                $eventsQuery->whereIn('e.overall_status', ['submitted', 'approved', 'pending', 'sas_review', 'adviser_review', 'dean_review']);
            }
            
            // Get events from last 30 days or upcoming
            $events = $eventsQuery
                ->where(function($query) {
                    $query->where('e.created_at', '>=', now()->subDays(30))
                          ->orWhere('e.start_date', '>=', now()->format('Y-m-d'));
                })
                ->select([
                    'e.id as event_id',
                    'e.orgs_id',
                    'e.overall_status as status',
                    'e.created_at as event_created_at',
                    'e.updated_at as event_updated_at',
                    'e.event_name',
                    'e.description',
                    'e.start_date',
                    'e.end_date',
                    'e.location',
                    'o.orgs_name as organization_name'
                ])
                ->orderBy('e.created_at', 'desc')
                ->limit(10)
                ->get();
            
            foreach ($events as $event) {
                $isUpcoming = $event->start_date && Carbon::parse($event->start_date)->isFuture();
                $isOwn = $userOrgsId && $event->orgs_id === $userOrgsId;
                
                // Determine notification title based on status and ownership
                if ($isOwn) {
                    $title = $this->getEventNotificationTitle($event->status, $event->event_name);
                } else {
                    $title = "📅 {$event->organization_name}: {$event->event_name}";
                }
                
                // Create preview message
                $preview = $event->description 
                    ? substr(strip_tags($event->description), 0, 80) . '...'
                    : ($event->start_date ? "Event on " . Carbon::parse($event->start_date)->format('M d, Y') : 'No details available');
                
                // Determine icon based on status
                $icon = $this->getEventIcon($event->status, $isUpcoming);
                
                // Determine priority
                $priority = 'normal';
                if ($isOwn && in_array($event->status, ['rejected'])) {
                    $priority = 'high';
                } elseif ($isUpcoming && Carbon::parse($event->start_date)->diffInDays(now()) <= 3) {
                    $priority = 'high'; // Event happening soon
                }
                
                $createdAt = $event->event_created_at ? Carbon::parse($event->event_created_at) : now();
                
                $notifications->push([
                    'id' => 'event_' . $event->event_id,
                    'announcement_id' => null,
                    'event_id' => $event->event_id,
                    'title' => $title,
                    'message' => $event->description ?? '',
                    'preview' => $preview,
                    'type' => 'event',
                    'notification_type' => 'event',
                    'is_emergency' => false,
                    'is_read' => !$isOwn, // Mark as unread only for own org events
                    'created_by' => $event->organization_name ?? 'Organization',
                    'icon' => $icon,
                    'date' => $createdAt->format('M d, Y - h:i A'),
                    'date_short' => $createdAt->format('M d'),
                    'time' => $createdAt->format('h:i A'),
                    'time_ago' => $createdAt->diffForHumans(),
                    'timestamp' => $createdAt->timestamp,
                    'read' => !$isOwn,
                    'priority' => $priority,
                    'organization_name' => $event->organization_name,
                    'event_status' => $event->status,
                    'event_date' => $event->start_date,
                    'link' => "/dashboard/student-organization?section=events&event_id={$event->event_id}"
                ]);
            }
        } catch (\Exception $e) {
            // Log error but don't fail - just return empty collection
            Log::warning('Error fetching organization events for notifications: ' . $e->getMessage());
        }
        
        return $notifications;
    }
    
    /**
     * Get notification title based on event status
     */
    private function getEventNotificationTitle($status, $eventName): string
    {
        return match($status) {
            'submitted' => "📤 Event Submitted: {$eventName}",
            'approved' => "✅ Event Approved & Dates Locked: {$eventName}",
            'rejected' => "❌ Event Rejected: {$eventName}",
            'pending' => "⏳ Event Pending: {$eventName}",
            'sas_review' => "📋 Event Under SAS Review: {$eventName}",
            'adviser_review' => "👨‍🏫 Event Awaiting Adviser Review: {$eventName}",
            'dean_review' => "🎓 Event Awaiting Dean Review: {$eventName}",
            'director_review' => "📊 Event Awaiting Director Review: {$eventName}",
            default => "📅 Event Update: {$eventName}"
        };
    }
    
    /**
     * Get icon for event based on status
     */
    private function getEventIcon($status, $isUpcoming): string
    {
        if ($isUpcoming) return '📅';
        
        return match($status) {
            'submitted' => '📤',
            'approved' => '✅',
            'rejected' => '❌',
            'pending' => '⏳',
            'sas_review', 'adviser_review', 'dean_review', 'director_review' => '📋',
            default => '📅'
        };
    }

    /**
     * Mark notification as read
     */
    public function markAsRead(Request $request): JsonResponse
    {
        $notificationId = $request->input('notification_id');
        $userId = $request->input('user_id', session('user_id', session('STUD_ID_NUMBER', 'guest')));
        $userType = $request->input('user_type', session('user_role', 'student'));
        
        if (!$notificationId) {
            return response()->json([
                'success' => false,
                'message' => 'Notification ID required'
            ], 422);
        }
        
        try {
            // Try to mark in user_notifications table first
            $updated = UserNotification::where('id', $notificationId)
                ->orWhere('announcement_id', $notificationId)
                ->where('user_id', $userId)
                ->where('user_type', $userType)
                ->update([
                    'is_read' => true,
                    'read_at' => now()
                ]);
            
            // Get updated unread count
            $unread_count = UserNotification::forUser($userId, $userType)
                ->unread()
                ->count();
            
            return response()->json([
                'success' => true,
                'message' => 'Notification marked as read',
                'unread_count' => $unread_count
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Mark all notifications as read
     */
    public function markAllAsRead(Request $request): JsonResponse
    {
        $userId = $request->input('user_id', session('user_id', session('STUD_ID_NUMBER', 'guest')));
        $userType = $request->input('user_type', session('user_role', 'student'));
        
        try {
            UserNotification::forUser($userId, $userType)
                ->unread()
                ->update([
                    'is_read' => true,
                    'read_at' => now()
                ]);
            
            return response()->json([
                'success' => true,
                'message' => 'All notifications marked as read',
                'unread_count' => 0
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get notification counts for dashboard - includes announcements, events, maintenance, and all sources
     */
    public function getCounts(Request $request): JsonResponse
    {
        $userId = $request->input('user_id', session('user_id', session('STUD_ID_NUMBER', 'guest')));
        $userType = $request->input('user_type', session('user_role', 'student'));
        
        try {
            // Count unread user notifications (announcements)
            $unread_count = UserNotification::forUser($userId, $userType)
                ->unread()
                ->count();
            
            // Count emergency notifications
            $emergency_count = UserNotification::forUser($userId, $userType)
                ->unread()
                ->whereHas('announcement', function($query) {
                    $query->where('is_emergency', true);
                })
                ->count();
            
            // Count organization events (for user's org or all approved events)
            $event_count = 0;
            try {
                $user = User::where('user_id', $userId)->first();
                $userOrgsId = $user->orgs_id ?? null;
                
                // Count events that need attention (pending, recently updated) using events table
                $eventsQuery = DB::table('events as e');
                
                if ($userOrgsId) {
                    // For org users: show their events + approved events from others
                    $eventsQuery->where(function($query) use ($userOrgsId) {
                        $query->where('e.orgs_id', $userOrgsId)
                              ->orWhere('e.overall_status', 'approved');
                    });
                } else {
                    // For non-org users: show only approved events
                    $eventsQuery->where('e.overall_status', 'approved');
                }
                
                $event_count = $eventsQuery
                    ->where(function($query) {
                        $query->where('e.created_at', '>=', now()->subDays(7))
                              ->orWhere('e.start_date', '>=', now()->format('Y-m-d'));
                    })
                    ->count();
            } catch (\Exception $e) {
                // Ignore event count errors
                Log::warning('Event count error: ' . $e->getMessage());
            }
            
            // Count maintenance notifications (IT Admin)
            $maintenance_count = 0;
            try {
                $maintenance_count = Announcement::where(function($query) {
                        $query->where('type', 'LIKE', '%maintenance%')
                              ->orWhere('created_by', 'LIKE', '%IT%')
                              ->orWhere('ANN_TITLE', 'LIKE', '%maintenance%')
                              ->orWhere('ANN_TITLE', 'LIKE', '%system%');
                    })
                    ->where('is_active', true)
                    ->where(function($query) {
                        $query->whereNull('expires_at')
                              ->orWhere('expires_at', '>', now());
                    })
                    ->where('created_at', '>=', now()->subDays(14))
                    ->count();
            } catch (\Exception $e) {
                Log::warning('Maintenance count error: ' . $e->getMessage());
            }
            
            // Count SAS announcements (recent)
            $sas_count = 0;
            try {
                $sas_count = Announcement::where('is_active', true)
                    ->where(function($query) {
                        $query->whereNull('expires_at')
                              ->orWhere('expires_at', '>', now());
                    })
                    ->where('created_at', '>=', now()->subDays(14))
                    ->where(function($query) {
                        $query->where('created_by', 'LIKE', '%SAS%')
                              ->orWhere('created_by', 'LIKE', '%Student Affairs%')
                              ->orWhere('created_by', 'LIKE', '%Admin%');
                    })
                    ->count();
            } catch (\Exception $e) {
                Log::warning('SAS count error: ' . $e->getMessage());
            }
            
            // Add event count + maintenance count to total unread (capped)
            $total_unread = $unread_count + min($event_count, 5) + min($maintenance_count, 3);
            
            return response()->json([
                'success' => true,
                'unread_count' => $total_unread,
                'announcement_count' => $unread_count,
                'emergency_count' => $emergency_count,
                'event_count' => $event_count,
                'maintenance_count' => $maintenance_count,
                'sas_count' => $sas_count
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'unread_count' => 0,
                'emergency_count' => 0,
                'event_count' => 0
            ]);
        }
    }

    /**
     * Create notifications for new announcement
     */
    public function createNotificationsForAnnouncement($announcementId): void
    {
        $announcement = Announcement::find($announcementId);
        
        if (!$announcement) {
            return;
        }
        
        // This is a simplified implementation
        // In a real system, you'd get actual user lists from your user tables
        $userTypes = ['student', 'sas_staff', 'adviser', 'dean', 'campus_director'];
        
        foreach ($userTypes as $userType) {
            if ($announcement->target_audience === 'all' || $announcement->target_audience === $userType) {
                // Create notification for this user type
                // This would typically involve getting actual user IDs from your user system
                UserNotification::create([
                    'user_id' => 'all_' . $userType, // Placeholder - implement proper user system
                    'user_type' => $userType,
                    'announcement_id' => $announcementId,
                    'notification_type' => 'announcement',
                    'title' => $announcement->title,
                    'message' => $announcement->message,
                    'priority' => $announcement->is_emergency ? 'emergency' : 'normal'
                ]);
            }
        }
    }
    
    /**
     * Display all notifications page - "See all notifications"
     */
    public function index(Request $request)
    {
        $userId = session('user_id', session('STUD_ID_NUMBER', 'guest'));
        $userType = session('user_role', 'student');
        $filter = $request->input('filter', 'all'); // all, unread, emergency, sas, cd, it_admin, student_org, events
        
        // Get all notifications with higher limit
        $notificationsResponse = $this->getUserNotifications(new Request([
            'user_id' => $userId,
            'user_type' => $userType,
            'limit' => 100
        ]));
        
        $data = json_decode($notificationsResponse->getContent(), true);
        $notifications = collect($data['notifications'] ?? []);
        
        // Apply filters
        if ($filter !== 'all') {
            $notifications = $notifications->filter(function($notification) use ($filter) {
                switch($filter) {
                    case 'unread':
                        return !$notification['read'];
                    case 'emergency':
                        return $notification['is_emergency'];
                    case 'sas':
                        return ($notification['source'] ?? '') === self::SOURCE_SAS;
                    case 'cd':
                        return ($notification['source'] ?? '') === self::SOURCE_CD;
                    case 'it_admin':
                        return ($notification['source'] ?? '') === self::SOURCE_IT_ADMIN || $notification['notification_type'] === 'maintenance';
                    case 'student_org':
                        return ($notification['source'] ?? '') === self::SOURCE_STUDENT_ORG || $notification['notification_type'] === 'org_announcement';
                    case 'events':
                        return $notification['notification_type'] === 'event';
                    default:
                        return true;
                }
            });
        }
        
        // Group notifications by date
        $grouped = $notifications->groupBy(function($notification) {
            $date = Carbon::parse($notification['date']);
            if ($date->isToday()) return 'Today';
            if ($date->isYesterday()) return 'Yesterday';
            if ($date->isCurrentWeek()) return 'This Week';
            if ($date->isCurrentMonth()) return 'This Month';
            return $date->format('F Y');
        });
        
        return view('notifications.index', [
            'notifications' => $notifications->values(),
            'groupedNotifications' => $grouped,
            'currentFilter' => $filter,
            'counts' => [
                'all' => $data['total_count'] ?? 0,
                'unread' => $data['unread_count'] ?? 0,
                'emergency' => $data['emergency_count'] ?? 0,
                'events' => $data['event_count'] ?? 0
            ]
        ]);
    }
    
    /**
     * Get all notifications as JSON (for AJAX pagination)
     */
    public function getAllNotifications(Request $request): JsonResponse
    {
        $userId = $request->input('user_id', session('user_id', session('STUD_ID_NUMBER', 'guest')));
        $userType = $request->input('user_type', session('user_role', 'student'));
        $page = $request->input('page', 1);
        $perPage = $request->input('per_page', 20);
        $filter = $request->input('filter', 'all');
        
        // Get all notifications
        $notificationsResponse = $this->getUserNotifications(new Request([
            'user_id' => $userId,
            'user_type' => $userType,
            'limit' => 200
        ]));
        
        $data = json_decode($notificationsResponse->getContent(), true);
        $notifications = collect($data['notifications'] ?? []);
        
        // Apply filters
        if ($filter !== 'all') {
            $notifications = $notifications->filter(function($notification) use ($filter) {
                switch($filter) {
                    case 'unread':
                        return !$notification['read'];
                    case 'emergency':
                        return $notification['is_emergency'];
                    case 'sas':
                        return ($notification['source'] ?? '') === self::SOURCE_SAS;
                    case 'cd':
                        return ($notification['source'] ?? '') === self::SOURCE_CD;
                    case 'it_admin':
                        return ($notification['source'] ?? '') === self::SOURCE_IT_ADMIN || $notification['notification_type'] === 'maintenance';
                    case 'student_org':
                        return ($notification['source'] ?? '') === self::SOURCE_STUDENT_ORG || $notification['notification_type'] === 'org_announcement';
                    case 'events':
                        return $notification['notification_type'] === 'event';
                    default:
                        return true;
                }
            });
        }
        
        // Paginate
        $total = $notifications->count();
        $paginated = $notifications->slice(($page - 1) * $perPage, $perPage)->values();
        
        return response()->json([
            'success' => true,
            'notifications' => $paginated,
            'pagination' => [
                'current_page' => (int)$page,
                'per_page' => (int)$perPage,
                'total' => $total,
                'last_page' => ceil($total / $perPage),
                'has_more' => ($page * $perPage) < $total
            ]
        ]);
    }
}
