<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\SystemLog;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class AnnouncementController extends Controller
{
    /**
     * Get all announcements for the dashboard
     */
    public function index(Request $request)
    {
        $userRole = session('user_role', 'organization');
        $audience = $this->mapRoleToAudience($userRole);

        $query = Announcement::active()
            ->published()
            ->forAudience($audience)
            ->pinnedFirst();

        $announcements = $query->paginate(10);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'announcements' => $announcements->items(),
                'pagination' => [
                    'current_page' => $announcements->currentPage(),
                    'last_page' => $announcements->lastPage(),
                    'total' => $announcements->total(),
                ]
            ]);
        }

        return view('announcements.index', compact('announcements'));
    }

    /**
     * Get announcements as partial for AJAX loading
     */
    public function partial(Request $request)
    {
        $userRole = session('user_role', 'organization');
        $audience = $this->mapRoleToAudience($userRole);

        $query = Announcement::active()
            ->published()
            ->forAudience($audience)
            ->pinnedFirst();

        $announcements = $query->limit(20)->get();

        return view('announcements.partial', compact('announcements'));
    }

    /**
     * Show single announcement
     */
    public function show($id)
    {
        $announcement = Announcement::findOrFail($id);
        $announcement->incrementViews();

        if (request()->ajax() || request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'announcement' => $announcement
            ]);
        }

        return view('announcements.show', compact('announcement'));
    }

    /**
     * Create a new announcement (SAS Admin only)
     */
    public function store(Request $request)
    {
        $userRole = strtolower(session('user_role', ''));
        
        // Only SAS admins can create system-wide announcements
        if (!in_array($userRole, ['sas', 'co-sas', 'it'])) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'type' => 'required|in:general,event,important,maintenance',
            'priority' => 'required|in:low,normal,high,urgent',
            'target_audience' => 'required|in:all,organizations,advisers,students,staff',
            'published_at' => 'nullable|date',
            'expires_at' => 'nullable|date|after:published_at',
            'is_pinned' => 'boolean',
            'attachment' => 'nullable|file|max:10240', // 10MB max
        ]);

        try {
            $attachment_path = null;
            if ($request->hasFile('attachment')) {
                $attachment_path = $request->file('attachment')->store('announcements', 'public');
            }

            $announcement = Announcement::create([
                'title' => $validated['title'],
                'content' => $validated['content'],
                'type' => $validated['type'],
                'priority' => $validated['priority'],
                'target_audience' => $validated['target_audience'],
                'published_at' => $validated['published_at'] ?? now(),
                'expires_at' => $validated['expires_at'] ?? null,
                'is_active' => true,
                'is_pinned' => $validated['is_pinned'] ?? false,
                'created_by' => Auth::id() ?? session('user_id'),
                'attachment_path' => $attachment_path,
                'views_count' => 0,
            ]);

            // Log the action
            try {
                SystemLog::logActivity(
                    'SAS Admin',
                    session('username'),
                    $userRole,
                    'Create Announcement',
                    'Created announcement: ' . $announcement->title,
                    request()->ip(),
                    request()->userAgent(),
                    []
                );
            } catch (\Exception $e) {
                Log::warning('Failed to log announcement creation: ' . $e->getMessage());
            }

            return response()->json([
                'success' => true,
                'message' => 'Announcement created successfully',
                'announcement' => $announcement
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to create announcement: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to create announcement: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update an announcement
     */
    public function update(Request $request, $id)
    {
        $userRole = strtolower(session('user_role', ''));
        
        if (!in_array($userRole, ['sas', 'co-sas', 'it'])) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $announcement = Announcement::findOrFail($id);

        $validated = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'content' => 'sometimes|required|string',
            'type' => 'sometimes|required|in:general,event,important,maintenance',
            'priority' => 'sometimes|required|in:low,normal,high,urgent',
            'target_audience' => 'sometimes|required|in:all,organizations,advisers,students,staff',
            'published_at' => 'nullable|date',
            'expires_at' => 'nullable|date',
            'is_active' => 'boolean',
            'is_pinned' => 'boolean',
        ]);

        try {
            $announcement->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'Announcement updated successfully',
                'announcement' => $announcement->fresh()
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to update announcement: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to update announcement'
            ], 500);
        }
    }

    /**
     * Delete an announcement
     */
    public function destroy($id)
    {
        $userRole = strtolower(session('user_role', ''));
        
        if (!in_array($userRole, ['sas', 'co-sas', 'it'])) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        try {
            $announcement = Announcement::findOrFail($id);
            
            // Delete attachment if exists
            if ($announcement->attachment_path) {
                Storage::disk('public')->delete($announcement->attachment_path);
            }
            
            $announcement->delete();

            return response()->json([
                'success' => true,
                'message' => 'Announcement deleted successfully'
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to delete announcement: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete announcement'
            ], 500);
        }
    }

    /**
     * Map user role to target audience
     */
    private function mapRoleToAudience($role)
    {
        $role = strtolower($role);
        
        return match($role) {
            'organization', 'organization_limited', 'organization_full' => 'organizations',
            'adviser' => 'advisers',
            'student' => 'students',
            'sas', 'co-sas', 'it', 'campus director', 'director', 'college dean' => 'staff',
            default => 'all',
        };
    }

    /**
     * Get announcements for admin management
     */
    public function adminIndex(Request $request)
    {
        $userRole = strtolower(session('user_role', ''));
        
        if (!in_array($userRole, ['sas', 'co-sas', 'it'])) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $announcements = Announcement::orderByDesc('created_at')->paginate(15);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'announcements' => $announcements->items(),
                'pagination' => [
                    'current_page' => $announcements->currentPage(),
                    'last_page' => $announcements->lastPage(),
                    'total' => $announcements->total(),
                ]
            ]);
        }

        return view('announcements.admin', compact('announcements'));
    }

    /**
     * Toggle like on an announcement (Anonymous)
     */
    public function toggleLike(Request $request, $id)
    {
        try {
            $userId = session('user_id') ?? session('STUD_ID_NUMBER') ?? $request->ip();
            
            // If it's a GET request, just return the current state
            if ($request->isMethod('get')) {
                $existingLike = DB::table('announcement_likes')
                    ->where('announcement_id', $id)
                    ->where('user_id', $userId)
                    ->first();
                    
                $likesCount = DB::table('announcement_likes')
                    ->where('announcement_id', $id)
                    ->count();
                    
                return response()->json([
                    'success' => true,
                    'liked' => $existingLike ? true : false,
                    'likes_count' => $likesCount
                ]);
            }
            
            // Check if already liked using DB facade
            $existingLike = DB::table('announcement_likes')
                ->where('announcement_id', $id)
                ->where('user_id', $userId)
                ->first();
            
            if ($existingLike) {
                // Unlike
                DB::table('announcement_likes')
                    ->where('announcement_id', $id)
                    ->where('user_id', $userId)
                    ->delete();
                
                $liked = false;
            } else {
                // Like
                DB::table('announcement_likes')->insert([
                    'announcement_id' => $id,
                    'user_id' => $userId,
                    'likeable_type' => 'announcement',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                
                $liked = true;
            }
            
            // Get updated like count
            $likesCount = DB::table('announcement_likes')
                ->where('announcement_id', $id)
                ->count();
            
            return response()->json([
                'success' => true,
                'liked' => $liked,
                'likes_count' => $likesCount
            ]);
            
        } catch (\Exception $e) {
            Log::error('Failed to toggle like: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to toggle like'
            ], 500);
        }
    }

    /**
     * Get comments for an announcement (displayed as Anonymous User)
     */
    public function getComments(Request $request, $id)
    {
        try {
            $comments = DB::table('announcement_comments')
                ->where('announcement_id', $id)
                ->where('is_approved', 1)
                ->whereNull('deleted_at')
                ->orderBy('created_at', 'desc')
                ->get()
                ->map(function ($comment) {
                    return [
                        'id' => $comment->id,
                        'comment' => $comment->comment,
                        'user_name' => 'Anonymous User', // Always show as anonymous
                        'created_at' => Carbon::parse($comment->created_at)->diffForHumans(),
                        'created_at_full' => Carbon::parse($comment->created_at)->format('M d, Y h:i A'),
                    ];
                });
            
            return response()->json([
                'success' => true,
                'comments' => $comments,
                'total' => $comments->count()
            ]);
            
        } catch (\Exception $e) {
            Log::error('Failed to get comments: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to get comments'
            ], 500);
        }
    }

    /**
     * Add a comment to an announcement (stored with Anonymous User)
     */
    public function addComment(Request $request, $id)
    {
        $validated = $request->validate([
            'comment' => 'required|string|max:1000',
        ]);
        
        try {
            $userId = session('user_id') ?? session('STUD_ID_NUMBER') ?? $request->ip();
            $userRole = session('user_role', 'guest');
            
            $commentId = DB::table('announcement_comments')->insertGetId([
                'announcement_id' => $id,
                'user_id' => $userId,
                'user_name' => 'Anonymous User', // Always store as anonymous
                'user_type' => $userRole,
                'comment' => $validated['comment'],
                'is_approved' => 1, // Auto-approve for now
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            
            // Get comment count
            $commentsCount = DB::table('announcement_comments')
                ->where('announcement_id', $id)
                ->where('is_approved', 1)
                ->whereNull('deleted_at')
                ->count();
            
            return response()->json([
                'success' => true,
                'message' => 'Comment added successfully',
                'comment' => [
                    'id' => $commentId,
                    'comment' => $validated['comment'],
                    'user_name' => 'Anonymous User',
                    'created_at' => 'Just now',
                    'created_at_full' => now()->format('M d, Y h:i A'),
                ],
                'comments_count' => $commentsCount
            ]);
            
        } catch (\Exception $e) {
            Log::error('Failed to add comment: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to add comment'
            ], 500);
        }
    }

    /**
     * Mark an announcement as read
     */
    public function markAsRead(Request $request, $id)
    {
        try {
            $userId = session('user_id') ?? session('STUD_ID_NUMBER') ?? $request->ip();
            
            // Check if already marked as read
            $existingRead = DB::table('announcement_reads')
                ->where('announcement_id', $id)
                ->where('user_id', $userId)
                ->first();
            
            if (!$existingRead) {
                // Mark as read
                DB::table('announcement_reads')->insert([
                    'announcement_id' => $id,
                    'user_id' => $userId,
                    'read_at' => now(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
            
            return response()->json([
                'success' => true,
                'message' => 'Announcement marked as read'
            ]);
            
        } catch (\Exception $e) {
            Log::error('Failed to mark as read: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to mark as read'
            ], 500);
        }
    }

    /**
     * Check if announcements are read by user
     */
    public function getReadStatus(Request $request)
    {
        try {
            $userId = session('user_id') ?? session('STUD_ID_NUMBER') ?? $request->ip();
            $announcementIds = $request->input('ids', []);
            
            if (empty($announcementIds)) {
                return response()->json([
                    'success' => true,
                    'read_ids' => []
                ]);
            }
            
            $readAnnouncements = DB::table('announcement_reads')
                ->where('user_id', $userId)
                ->whereIn('announcement_id', $announcementIds)
                ->pluck('announcement_id')
                ->toArray();
            
            return response()->json([
                'success' => true,
                'read_ids' => $readAnnouncements
            ]);
            
        } catch (\Exception $e) {
            Log::error('Failed to get read status: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'read_ids' => []
            ], 500);
        }
    }
}
