<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\AnnouncementDraft;
use App\Models\UserNotification;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class SasAnnouncementController extends Controller
{
    /**
     * Display announcement management page
     */
    public function index(): View
    {
        return view('sas.announcements.index');
    }

    /**
     * Get announcements data for DataTable
     * 
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getData(Request $request): JsonResponse
    {
        /** @var \Illuminate\Database\Eloquent\Builder $query */
        // Check if requesting archived announcements
        $isArchived = $request->has('archived') && $request->input('archived') == '1';
        $query = Announcement::where('is_archived', $isArchived)->orderBy('created_at', 'desc');

        // Filters
        if ($request->filled('status_filter')) {
            $query->where('is_active', $request->input('status_filter') == '1');
        }

        if ($request->filled('emergency_filter')) {
            $query->where('is_emergency', $request->input('emergency_filter') == '1');
        }

        // Search
        if ($request->has('search') && $request->search['value']) {
            $searchValue = $request->search['value'];
            $query->where(function($q) use ($searchValue) {
                $q->where('title', 'LIKE', "%{$searchValue}%")
                  ->orWhere('message', 'LIKE', "%{$searchValue}%");
            });
        }

        $totalRecords = $query->count();
        
        // Pagination
        $start = $request->input('start', 0);
        $length = $request->input('length', 10);
        
        $announcements = $query->skip($start)->take($length)->get();

        $data = $announcements->map(function($announcement) {
            return [
                'id' => $announcement->ANN_ID,
                'ANN_ID' => $announcement->ANN_ID,
                'title' => $announcement->title ?? $announcement->ANN_TITLE,
                'message' => strlen(strip_tags($announcement->message ?? $announcement->ANN_MESSAGE ?? '')) > 100 
                    ? substr(strip_tags($announcement->message ?? $announcement->ANN_MESSAGE ?? ''), 0, 100) . '...' 
                    : strip_tags($announcement->message ?? $announcement->ANN_MESSAGE ?? ''),
                'full_message' => $announcement->message ?? $announcement->ANN_MESSAGE,
                'ANN_TITLE' => $announcement->ANN_TITLE,
                'ANN_MESSAGE' => $announcement->ANN_MESSAGE,
                'status_badge' => $this->getStatusBadge($announcement),
                'is_emergency' => $announcement->is_emergency,
                'is_active' => $announcement->is_active,
                'target_audience' => ucfirst($announcement->target_audience ?? 'all'),
                'views_count' => $announcement->views_count ?? 0,
                'created_by' => $announcement->created_by,
                'created_at' => $announcement->created_at ? $announcement->created_at->format('M d, Y - h:i A') : null,
                'expires_at' => $announcement->expires_at ? $announcement->expires_at->format('Y-m-d\TH:i') : null,
                'actions' => $this->getActionButtons($announcement)
            ];
        });

        return response()->json([
            'draw' => intval($request->input('draw')),
            'recordsTotal' => $totalRecords,
            'recordsFiltered' => $totalRecords,
            'data' => $data
        ]);
    }

    /**
     * Get status badge HTML
     */
    private function getStatusBadge($announcement): string
    {
        $badges = [];
        
        if ($announcement->is_emergency) {
            $badges[] = '<span class="badge bg-danger emergency-indicator"><i class="fas fa-exclamation-triangle"></i> Emergency</span>';
        }
        
        if ($announcement->is_active) {
            $badges[] = '<span class="badge bg-success">Active</span>';
        } else {
            $badges[] = '<span class="badge bg-secondary">Inactive</span>';
        }
        
        return implode(' ', $badges);
    }

    /**
     * Store new announcement
     */
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'message' => 'required|string',
            'is_emergency' => 'nullable',
            'published_at' => 'nullable|date',
            'expires_at' => 'nullable|date|after:published_at'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $isEmergency = $request->input('is_emergency') === '1' || $request->input('is_emergency') === true || $request->input('is_emergency') === 1;

            // Always create a published announcement with target_audience = 'all'
            $announcement = Announcement::create([
                'title' => $request->input('title'),
                'message' => $this->processImagesInContent($request->input('message')),
                'is_emergency' => $isEmergency,
                'is_active' => true,
                'created_by' => session('user_name', 'SAS Admin'),
                'target_audience' => 'all', // Always announce to everyone
                'published_at' => $request->input('published_at') ?? now(),
                'expires_at' => $request->input('expires_at'),
                'views_count' => 0
            ]);

            // Create notifications for users
            $this->createNotificationsForAnnouncement($announcement);

            return response()->json([
                'success' => true,
                'message' => 'Announcement created and published successfully',
                'announcement' => $announcement
            ]);

        } catch (\Exception $e) {
            Log::error('Error creating announcement: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error creating announcement: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Process images in content (convert base64 to URLs if needed)
     */
    private function processImagesInContent(string $content): string
    {
        // For now, return content as-is
        // In production, you might want to handle base64 image uploads
        return $content;
    }

    /**
     * Publish a draft
     */
    public function publishDraft($draftId): JsonResponse
    {
        try {
            $draft = AnnouncementDraft::findOrFail($draftId);

            // Create announcement from draft
            $announcement = Announcement::create([
                'title' => $draft->title,
                'message' => $draft->message,
                'is_emergency' => $draft->is_emergency,
                'is_active' => true,
                'created_by' => $draft->created_by,
                'target_audience' => $draft->target_audience,
                'published_at' => now(),
                'expires_at' => $draft->expires_at,
                'views_count' => 0
            ]);

            // Create notifications
            $this->createNotificationsForAnnouncement($announcement);

            // Delete draft
            $draft->delete();

            return response()->json([
                'success' => true,
                'message' => 'Draft published successfully',
                'announcement' => $announcement
            ]);

        } catch (\Exception $e) {
            Log::error('Error publishing draft: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error publishing draft: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get drafts data for DataTable
     */
    public function getDraftsData(Request $request): JsonResponse
    {
        $query = AnnouncementDraft::orderBy('created_at', 'desc');

        // Filters
        if ($request->filled('type_filter')) {
            $query->where('is_emergency', $request->input('type_filter') == '1');
        }

        // Search
        if ($request->has('search') && $request->search['value']) {
            $searchValue = $request->search['value'];
            $query->where(function($q) use ($searchValue) {
                $q->where('title', 'LIKE', "%{$searchValue}%")
                  ->orWhere('message', 'LIKE', "%{$searchValue}%");
            });
        }

        $totalRecords = $query->count();
        
        // Pagination
        $start = $request->input('start', 0);
        $length = $request->input('length', 10);
        
        $drafts = $query->skip($start)->take($length)->get();

        $data = $drafts->map(function($draft) {
            return [
                'id' => $draft->id,
                'title' => $draft->title ?: '(Untitled)',
                'message' => $draft->message ?: '(No content)',
                'full_message' => $draft->message,
                'is_emergency' => $draft->is_emergency,
                'target_audience' => ucfirst($draft->target_audience),
                'scheduled_at' => $draft->scheduled_at,
                'created_at' => $draft->created_at,
                'created_by' => $draft->created_by,
            ];
        });

        return response()->json([
            'draw' => intval($request->input('draw')),
            'recordsTotal' => $totalRecords,
            'recordsFiltered' => $totalRecords,
            'data' => $data
        ]);
    }

    /**
     * Delete a draft
     */
    public function deleteDraft($draftId): JsonResponse
    {
        try {
            $draft = AnnouncementDraft::findOrFail($draftId);
            $draft->delete();

            return response()->json([
                'success' => true,
                'message' => 'Draft deleted successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error deleting draft: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update announcement
     */
    public function update(Request $request, $id): JsonResponse
    {
        $announcement = Announcement::findOrFail($id);

        $input = $request->all();
        if (array_key_exists('published_at', $input) && $input['published_at'] === '') {
            $input['published_at'] = null;
        }
        if (array_key_exists('expires_at', $input) && $input['expires_at'] === '') {
            $input['expires_at'] = null;
        }

        $validator = Validator::make($input, [
            'title' => 'required|string|max:255',
            'message' => 'required|string',
            'target_audience' => 'required|in:all,students,organizations,sas_staff',
            'is_emergency' => 'nullable',
            'is_active' => 'nullable|boolean',
            'published_at' => 'nullable|date',
            'expires_at' => 'nullable|date|after:published_at'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $publishedAt = $input['published_at'] ?? $announcement->published_at;
            $isActive = isset($input['is_active']) ? (bool)$input['is_active'] : $announcement->is_active;
            if ($publishedAt) {
                $publishedTimestamp = strtotime($publishedAt);
                if ($publishedTimestamp > time() && !isset($input['is_active'])) {
                    $isActive = false;
                }
            }

            $announcement->update([
                'title' => $input['title'],
                'message' => $input['message'],
                'target_audience' => $input['target_audience'],
                'is_emergency' => $request->has('is_emergency'),
                'is_active' => $isActive,
                'published_at' => $input['published_at'] ?? $announcement->published_at,
                'expires_at' => $input['expires_at'] ?? $announcement->expires_at
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Announcement updated successfully',
                'announcement' => $announcement
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error updating announcement: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Delete announcement
     */
    public function destroy($id): JsonResponse
    {
        try {
            $announcement = Announcement::findOrFail($id);
            
            // Delete related notifications
            UserNotification::where('announcement_id', $id)->delete();
            
            $announcement->delete();

            return response()->json([
                'success' => true,
                'message' => 'Announcement deleted successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error deleting announcement: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Archive an announcement (soft-archive)
     */
    public function archive($id): JsonResponse
    {
        try {
            $announcement = Announcement::findOrFail($id);
            $announcement->is_archived = true;
            $announcement->is_active = false;
            $announcement->save();

            return response()->json([
                'success' => true,
                'message' => 'Announcement archived successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error archiving announcement: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Archive all expired announcements
     */
    public function archiveExpired(): JsonResponse
    {
        try {
            $expiredCount = Announcement::where('is_archived', false)
                ->whereNotNull('expires_at')
                ->where('expires_at', '<', now())
                ->update([
                    'is_archived' => true,
                    'is_active' => false
                ]);

            return response()->json([
                'success' => true,
                'message' => "Archived {$expiredCount} expired announcements",
                'count' => $expiredCount
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error archiving expired announcements: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Toggle announcement status
     */
    public function toggleStatus($id): JsonResponse
    {
        try {
            $announcement = Announcement::findOrFail($id);
            $announcement->is_active = !$announcement->is_active;
            $announcement->save();

            return response()->json([
                'success' => true,
                'message' => 'Announcement status updated',
                'is_active' => $announcement->is_active
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error updating status: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Show specific announcement
     */
    public function show($id): JsonResponse
    {
        try {
            $announcement = Announcement::findOrFail($id);
            
            // Return a formatted response with consistent field names
            return response()->json([
                'success' => true,
                'id' => $announcement->ANN_ID,
                'ANN_ID' => $announcement->ANN_ID,
                'title' => $announcement->ANN_TITLE,
                'ANN_TITLE' => $announcement->ANN_TITLE,
                'message' => $announcement->ANN_MESSAGE,
                'ANN_MESSAGE' => $announcement->ANN_MESSAGE,
                'target_audience' => $announcement->target_audience,
                'is_emergency' => (bool) $announcement->is_emergency,
                'is_active' => (bool) $announcement->is_active,
                'expires_at' => $announcement->expires_at ? $announcement->expires_at->format('Y-m-d\TH:i') : null,
                'created_at' => $announcement->created_at ? $announcement->created_at->format('M d, Y - h:i A') : null,
                'views_count' => $announcement->views_count ?? 0
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Announcement not found'
            ], 404);
        }
    }

    /**
     * Show specific draft
     */
    public function showDraft($id): JsonResponse
    {
        try {
            $draft = AnnouncementDraft::findOrFail($id);
            return response()->json([
                'success' => true,
                'draft' => [
                    'id' => $draft->id,
                    'title' => $draft->title,
                    'message' => $draft->message,
                    'full_message' => $draft->message,
                    'is_emergency' => $draft->is_emergency,
                    'target_audience' => ucfirst($draft->target_audience),
                    'created_by' => $draft->created_by,
                    'created_at' => $draft->created_at->format('M d, Y - h:i A'),
                    'scheduled_at' => $draft->scheduled_at ? $draft->scheduled_at->format('M d, Y - h:i A') : null,
                    'status' => $draft->scheduled_at ? 
                        ($draft->scheduled_at <= now() ? 'Ready to Publish' : 'Scheduled') : 
                        'Unscheduled',
                    'views_count' => 0
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Draft not found'
            ], 404);
        }
    }

    /**
     * Get announcement statistics
     */
    public function getStatistics(): JsonResponse
    {
        try {
            // Try to count drafts, but handle case where table doesn't exist
            $draftsCount = 0;
            try {
                $draftsCount = AnnouncementDraft::count();
            } catch (\Exception $e) {
                // Table might not exist, ignore
            }

            $stats = [
                'total' => Announcement::where('is_archived', false)->count(),
                'draft' => Announcement::where('is_active', false)->where('is_archived', false)->count(),
                'drafts' => $draftsCount,
                'emergency' => Announcement::where('is_emergency', true)->where('is_archived', false)->count(),
                'active' => Announcement::where('is_active', true)->where('is_archived', false)->count(),
                'archived' => Announcement::where('is_archived', true)->count(),
                'published' => Announcement::whereNotNull('published_at')->where('is_archived', false)->count(),
                'total_views' => Announcement::sum('views_count') ?? 0,
                'recent' => Announcement::where('created_at', '>=', now()->subDays(7))->where('is_archived', false)->count()
            ];

            return response()->json(array_merge(['success' => true, 'statistics' => $stats], $stats));
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error loading statistics: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Restore an archived announcement
     */
    public function restore($id): JsonResponse
    {
        try {
            $announcement = Announcement::findOrFail($id);
            $announcement->is_archived = false;
            $announcement->is_active = true;
            $announcement->save();

            return response()->json([
                'success' => true,
                'message' => 'Announcement restored successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error restoring announcement: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Create notifications for announcement
     */
    private function createNotificationsForAnnouncement($announcement): void
    {
        // Get all users based on target audience
        $users = collect();

        if ($announcement->target_audience === 'all') {
            $users = \App\Models\User::where('account_status', 'active')->get();
        } else {
            $users = \App\Models\User::where('user_role', $announcement->target_audience)
                                   ->where('account_status', 'active')
                                   ->get();
        }

        // Create individual notifications for each user
        foreach ($users as $user) {
            UserNotification::create([
                'user_id' => $user->user_id,
                'user_type' => $user->user_role ?? 'student',
                'announcement_id' => $announcement->id,
                'notification_type' => 'announcement',
                'title' => $announcement->title,
                'message' => strip_tags($announcement->message),
                'priority' => $announcement->is_emergency ? 'high' : 'normal',
                'is_read' => false,
                'created_at' => now(),
                'updated_at' => now()
            ]);
        }

        // Create a broadcast notification
        UserNotification::create([
            'user_id' => 'broadcast_all',
            'user_type' => 'broadcast',
            'announcement_id' => $announcement->id,
            'notification_type' => 'announcement_broadcast',
            'title' => 'New Announcement: ' . $announcement->title,
            'message' => 'A new ' . ($announcement->is_emergency ? 'emergency ' : '') . 'announcement has been posted.',
            'priority' => $announcement->is_emergency ? 'high' : 'normal',
            'is_read' => false,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        Log::info('Created notifications for announcement', [
            'announcement_id' => $announcement->id,
            'user_count' => $users->count(),
            'target_audience' => $announcement->target_audience,
            'is_emergency' => $announcement->is_emergency
        ]);
    }

    /**
     * Get action buttons for DataTable
     */
    private function getActionButtons($announcement): string
    {
        // Prefer modern primary key 'id' but fall back to legacy 'ANN_ID' for compatibility
        $id = $announcement->id ?? $announcement->ANN_ID ?? null;
        
        $viewBtn = '<button class="btn btn-sm btn-info view-announcement" data-id="' . $id . '" title="View">
                    <i class="fas fa-eye"></i>
                </button>';
        
        $editBtn = '<button class="btn btn-sm btn-warning edit-announcement" data-id="' . $id . '" title="Edit">
                    <i class="fas fa-edit"></i>
                </button>';
        
        $archiveBtn = '<button class="btn btn-sm btn-danger archive-announcement" data-id="' . $id . '" title="Archive">
                      <i class="fas fa-archive"></i>
                  </button>';

        return '<div class="btn-group">' . $viewBtn . ' ' . $editBtn . ' ' . $archiveBtn . '</div>';
    }

    /**
     * Get notification count for a user
     */
    public function getNotificationCount($userId)
    {
        try {
            $count = UserNotification::where('user_id', $userId)
                                   ->where('is_read', false)
                                   ->count();

            return response()->json([
                'success' => true,
                'count' => $count
            ]);
        } catch (\Exception $e) {
            Log::error('Error getting notification count: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'count' => 0
            ], 500);
        }
    }

    /**
     * Show archived announcements page
     */
    public function archivedIndex(): View
    {
        return view('sas.announcements.archived');
    }

    /**
     * Show drafts and scheduled announcements page
     */
    public function draftsIndex(): View
    {
        return view('sas.announcements.drafts');
    }

    /**
     * Return announcements for a specific user
     */
    public function announcementsForUser($userId, Request $request)
    {
        try {
            $user = \App\Models\User::where('user_id', $userId)->first();
            $userRole = $user ? ($user->user_role ?? 'student') : ($request->input('user_type', 'student'));

            $query = Announcement::where('is_active', true)
                        ->whereNotNull('published_at')
                        ->where('published_at', '<=', now())
                        ->where(function($q) use ($userRole) {
                            $q->where('target_audience', 'all')
                              ->orWhere('target_audience', $userRole);
                        })
                        ->where(function($q) {
                            $q->whereNull('expires_at')->orWhere('expires_at', '>', now());
                        });

            $announcements = $query->orderBy('is_emergency', 'desc')
                                   ->orderBy('published_at', 'desc')
                                   ->get();

            $results = $announcements->map(function($a) use ($userId) {
                $notif = UserNotification::where('announcement_id', $a->id)
                            ->where('user_id', $userId)
                            ->first();

                return [
                    'id' => $a->id,
                    'title' => $a->title,
                    'message' => $a->message,
                    'is_emergency' => (bool)$a->is_emergency,
                    'is_active' => (bool)$a->is_active,
                    'published_at' => $a->published_at ? $a->published_at->toDateTimeString() : null,
                    'expires_at' => $a->expires_at ? $a->expires_at->toDateTimeString() : null,
                    'views_count' => $a->views_count ?? 0,
                    'is_read' => $notif ? (bool)$notif->is_read : false,
                    'notification_id' => $notif ? $notif->id : null,
                    'created_at' => $a->created_at->toDateTimeString()
                ];
            });

            return response()->json([
                'success' => true,
                'announcements' => $results->values()
            ]);

        } catch (\Exception $e) {
            Log::error('Error fetching announcements for user: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'announcements' => []
            ], 500);
        }
    }

    /**
     * Mark an announcement as viewed
     */
    public function markViewed(Request $request, $id)
    {
        $userId = $request->input('user_id');
        if (!$userId) {
            return response()->json(['success' => false, 'message' => 'user_id required'], 422);
        }

        try {
            $announcement = Announcement::findOrFail($id);

            $notification = UserNotification::where('announcement_id', $id)
                                ->where('user_id', $userId)
                                ->first();

            $incremented = false;

            if ($notification) {
                if (!$notification->is_read) {
                    $notification->update(['is_read' => true, 'read_at' => now()]);
                    $announcement->increment('views_count');
                    $incremented = true;
                }
            } else {
                UserNotification::create([
                    'user_id' => $userId,
                    'user_type' => $request->input('user_type', 'student'),
                    'announcement_id' => $id,
                    'notification_type' => 'announcement',
                    'title' => $announcement->title,
                    'message' => strip_tags($announcement->message),
                    'priority' => $announcement->is_emergency ? 'high' : 'normal',
                    'is_read' => true,
                    'read_at' => now(),
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
                $announcement->increment('views_count');
                $incremented = true;
            }

            return response()->json([
                'success' => true,
                'message' => 'Announcement marked as viewed',
                'views_incremented' => $incremented
            ]);

        } catch (\Exception $e) {
            Log::error('Error marking announcement viewed: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Error marking viewed'], 500);
        }
    }

    /**
     * Mark notification as read
     */
    public function markAsRead($notificationId)
    {
        try {
            $notification = UserNotification::findOrFail($notificationId);
            $notification->update(['is_read' => true, 'read_at' => now()]);

            return response()->json([
                'success' => true,
                'message' => 'Notification marked as read'
            ]);
        } catch (\Exception $e) {
            Log::error('Error marking notification as read: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to mark notification as read'
            ], 500);
        }
    }

    /**
     * Get user notifications
     */
    public function getUserNotifications($userId, Request $request)
    {
        try {
            $priorityOrder = "CASE
                WHEN priority = 'urgent' THEN 1
                WHEN priority = 'high' THEN 2
                WHEN priority = 'normal' THEN 3
                WHEN priority = 'low' THEN 4
                ELSE 5 END";

            $notifications = UserNotification::where('user_id', $userId)
                                           ->with('announcement')
                                           ->orderBy('is_read', 'asc')
                                           ->orderByRaw($priorityOrder)
                                           ->orderBy('created_at', 'desc')
                                           ->limit($request->get('limit', 10))
                                           ->get();

            return response()->json([
                'success' => true,
                'notifications' => $notifications
            ]);
        } catch (\Exception $e) {
            Log::error('Error getting user notifications: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'notifications' => []
            ], 500);
        }
    }
}
