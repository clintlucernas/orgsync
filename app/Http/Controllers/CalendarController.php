<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;
use Carbon\Carbon;

class CalendarController extends Controller
{
    /**
     * Display the calendar view
     */
    public function index(Request $request)
    {
        $userRole = session('user_role', 'sas');
        $college = $request->get('college', '');
        
        // If AJAX request, return partial view
        if ($request->has('ajax')) {
            return view('calendar.partial', compact('userRole', 'college'));
        }
        
        return view('calendar.index', compact('userRole', 'college'));
    }
    
    /**
     * Return partial view for AJAX loading (for embedding in dashboards)
     */
    public function partial(Request $request)
    {
        $userRole = session('user_role', 'sas');
        $college = $request->get('college', '');
        
        return view('calendar.partial', compact('userRole', 'college'));
    }

    /**
     * Get all events for calendar (AJAX)
     */
    public function getEvents(Request $request)
    {
        $allEvents = collect([]);
        $collegeFilter = $request->get('college', '');

        // Fetch events from the events table (unified schema)
        try {
            if (DB::getSchemaBuilder()->hasTable('events')) {
                $query = DB::table('events')
                    ->leftJoin('organization_details', 'events.orgs_id', '=', 'organization_details.orgs_id')
                    ->select(
                        'events.id as event_id',
                        'events.event_name as title',
                        'events.start_date as start',
                        'events.end_date as end',
                        'events.location',
                        'events.description',
                        'events.is_sdg_aligned',
                        'events.overall_status as status',
                        'events.dates_locked',
                        'events.dates_locked_at',
                        'organization_details.orgs_name as organization_name',
                        'organization_details.orgs_type as organization_type',
                        'organization_details.orgs_college',
                        DB::raw("'event' as event_type")
                    )
                    ->where(function($q) {
                        // Include approved events and pending events (for visibility)
                        $q->whereIn('events.overall_status', ['approved', 'pending'])
                          ->orWhereRaw("LOWER(events.overall_status) IN ('approved', 'pending', 'ongoing', 'completed')");
                    });
                
                // Apply college filter if provided
                if (!empty($collegeFilter)) {
                    $query->where('organization_details.orgs_college', $collegeFilter);
                }
                
                $newEvents = $query->get();

                $allEvents = $allEvents->concat($newEvents);
            }
        } catch (\Exception $e) {
            Log::warning('Error fetching events table: ' . $e->getMessage());
        }

        // Fetch SAS meetings (only if not filtering by college, since meetings are campus-wide)
        if (empty($collegeFilter)) {
            try {
                if (DB::getSchemaBuilder()->hasTable('sas_meetings')) {
                    $meetings = DB::table('sas_meetings')
                        ->select(
                            'meeting_id as event_id',
                            'meeting_title as title',
                            'meeting_start as start',
                            'meeting_end as end',
                            'meeting_location as location',
                            'meeting_description as description',
                            DB::raw("0 as is_sdg_aligned"),
                            DB::raw("'approved' as status"),
                            DB::raw("'SAS Office' as organization_name"),
                            DB::raw("NULL as organization_type"),
                            DB::raw("'meeting' as event_type"),
                            DB::raw("0 as dates_locked"),
                            DB::raw("NULL as dates_locked_at")
                        )
                        ->get();

                    $allEvents = $allEvents->concat($meetings);
                }
            } catch (\Exception $e) {
                Log::warning('Error fetching SAS meetings: ' . $e->getMessage());
            }
        }

        // Cache formatted events briefly to improve responsiveness for repeated loads
        $cacheKey = 'calendar_events_' . md5($collegeFilter);
        $formattedEvents = Cache::remember($cacheKey, 30, function() use ($allEvents) {
            return $allEvents->map(function($event) {
                $color = '#3788d8'; // Default blue for events
                
                if ($event->event_type === 'meeting') {
                    $color = '#dc3545'; // Red for meetings
                } elseif ($event->is_sdg_aligned) {
                    $color = '#28a745'; // Green for SDG-aligned events
                }

                // Determine status color overlay
                $status = strtolower($event->status ?? 'pending');
                if (in_array($status, ['approved', 'completed', 'ongoing'])) {
                    // Keep the main color
                } elseif (in_array($status, ['pending', 'submitted', 'sas_review', 'adviser_review', 'dean_review', 'director_review'])) {
                    // Slightly lighter for pending events
                    $color = $event->event_type === 'meeting' ? '#dc3545' : ($event->is_sdg_aligned ? '#28a745' : '#6c9bd1');
                }
                
                $datesLocked = $event->dates_locked ?? false;
                $datesLockedAt = $event->dates_locked_at ?? null;
                
                return [
                    'id' => $event->event_id,
                    'title' => $event->title . ($datesLocked ? ' 🔒' : ''),
                    'start' => $event->start,
                    'end' => $event->end,
                    'backgroundColor' => $color,
                    'borderColor' => $datesLocked ? '#198754' : $color, // Green border for locked dates
                    'extendedProps' => [
                        'location' => $event->location,
                        'description' => $event->description,
                        'organization' => $event->organization_name,
                        'type' => $event->event_type,
                        'is_sdg_aligned' => $event->is_sdg_aligned,
                        'status' => $status,
                        'dates_locked' => $datesLocked,
                        'dates_locked_at' => $datesLockedAt
                    ]
                ];
            })->values();
        });

        return response()->json($formattedEvents);
    }

    /**
     * Store a new SAS meeting
     */
    public function storeMeeting(Request $request)
    {
        $userRole = session('user_role', 'sas');
        
        // Only SAS can create meetings
        if (!in_array(strtolower($userRole), ['sas', 'sas_admin', 'director', 'campus_director', 'admin'])) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'start' => 'required|date',
            'end' => 'required|date|after:start',
            'location' => 'nullable|string|max:255',
            'description' => 'nullable|string'
        ]);

        // Server-side: prevent meetings scheduled in the past
        $startDt = Carbon::parse($validated['start']);
        if ($startDt->lt(Carbon::now())) {
            return response()->json(['error' => 'Meeting start date/time cannot be in the past'], 422);
        }

        // Create meetings table if it doesn't exist
        $this->ensureMeetingsTableExists();

        $meetingId = DB::table('sas_meetings')->insertGetId([
            'meeting_title' => $validated['title'],
            'meeting_start' => $validated['start'],
            'meeting_end' => $validated['end'],
            'meeting_location' => $validated['location'] ?? null,
            'meeting_description' => $validated['description'] ?? null,
            'created_by' => session('user_id'),
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return response()->json([
            'success' => true,
            'meeting_id' => $meetingId,
            'message' => 'Meeting added successfully'
        ]);
    }

    /**
     * Update an existing SAS meeting
     */
    public function updateMeeting(Request $request, $id)
    {
        $userRole = session('user_role', 'sas');
        
        // Only SAS can update meetings
        if (!in_array(strtolower($userRole), ['sas', 'sas_admin', 'director', 'campus_director', 'admin'])) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'start' => 'required|date',
            'end' => 'required|date|after:start',
            'location' => 'nullable|string|max:255',
            'description' => 'nullable|string'
        ]);

        DB::table('sas_meetings')
            ->where('meeting_id', $id)
            ->update([
                'meeting_title' => $validated['title'],
                'meeting_start' => $validated['start'],
                'meeting_end' => $validated['end'],
                'meeting_location' => $validated['location'] ?? null,
                'meeting_description' => $validated['description'] ?? null,
                'updated_at' => now()
            ]);

        return response()->json([
            'success' => true,
            'message' => 'Meeting updated successfully'
        ]);
    }

    /**
     * Delete a SAS meeting
     */
    public function deleteMeeting($id)
    {
        $userRole = session('user_role', 'sas');
        
        // Only SAS can delete meetings
        if (!in_array(strtolower($userRole), ['sas', 'sas_admin', 'director', 'campus_director', 'admin'])) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        DB::table('sas_meetings')->where('meeting_id', $id)->delete();

        return response()->json([
            'success' => true,
            'message' => 'Meeting deleted successfully'
        ]);
    }

    /**
     * Ensure the meetings table exists
     */
    private function ensureMeetingsTableExists()
    {
        if (!DB::getSchemaBuilder()->hasTable('sas_meetings')) {
            DB::statement("
                CREATE TABLE sas_meetings (
                    meeting_id INT AUTO_INCREMENT PRIMARY KEY,
                    meeting_title VARCHAR(255) NOT NULL,
                    meeting_start DATETIME NOT NULL,
                    meeting_end DATETIME NOT NULL,
                    meeting_location VARCHAR(255),
                    meeting_description TEXT,
                    created_by VARCHAR(50),
                    created_at TIMESTAMP NULL,
                    updated_at TIMESTAMP NULL
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            ");
        }
    }
}
