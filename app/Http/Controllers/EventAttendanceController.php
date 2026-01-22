<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EventAttendanceController extends Controller
{
    /**
     * Show the attendance and feedback form
     */
    public function showForm($eventId)
    {
        // Fetch event data (using events table)
        $event = DB::table('events')
            ->where('id', $eventId)
            ->select(
                'id as event_id',
                'orgs_id',
                'event_name',
                'description',
                'start_date',
                'end_date',
                'location',
                'overall_status as event_status'
            )
            ->first();
        
        if (!$event) {
            abort(404, 'Event not found');
        }
        
        // Get organization details
        $organization = DB::table('organization_details')
            ->where('orgs_id', $event->orgs_id)
            ->first();
        
        $event->organization_name = $organization->orgs_name ?? 'N/A';
        $event->organization_college = $organization->orgs_college ?? 'N/A';
        
        // Convert dates to Carbon instances
        $event->start_date = \Carbon\Carbon::parse($event->start_date);
        $event->end_date = \Carbon\Carbon::parse($event->end_date);
        
        return view('events.attendance-form', compact('event'));
    }

    /**
     * Submit attendance and feedback
     */
    public function submitAttendance(Request $request, $eventId)
    {
        // Get event (using events table)
        $event = DB::table('events')
            ->where('id', $eventId)
            ->first();
        
        if (!$event) {
            return response()->json([
                'success' => false,
                'message' => 'Event not found'
            ], 404);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'attendee_type' => 'required|in:member,non-member',
            'student_id' => 'nullable|string|max:50',
            'rating' => 'required|integer|min:1|max:5',
            'feedback' => 'nullable|string|max:1000',
        ]);

        try {
            DB::beginTransaction();

            // Insert attendance record using event_id (bigint)
            DB::table('event_attendance')->insert([
                'event_id' => $eventId,
                'name' => $validated['name'],
                'email' => $validated['email'],
                'attendee_type' => $validated['attendee_type'],
                'student_id' => $validated['student_id'] ?? null,
                'attended_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Insert feedback record using event_id (bigint)
            DB::table('event_feedback')->insert([
                'event_id' => $eventId,
                'name' => $validated['name'],
                'email' => $validated['email'],
                'rating' => $validated['rating'],
                'feedback' => $validated['feedback'] ?? null,
                'submitted_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::commit();

            return redirect()->route('events.attendance.form', $event->id)
                ->with('success', 'Thank you for your attendance and feedback!');

        } catch (\Exception $e) {
            DB::rollBack();
            \Illuminate\Support\Facades\Log::error('Error submitting attendance: ' . $e->getMessage());
            
            return back()
                ->withInput()
                ->with('error', 'Failed to submit your response. Please try again.');
        }
    }
}
