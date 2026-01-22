<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\EventPostReport;
use Carbon\Carbon;

class EventPostReportController extends Controller
{
    public function create($eventId)
    {
        $orgsId = session('organization_id');
        
        // Get event details (using events table)
        $event = DB::table('events')
            ->where('id', $eventId)
            ->where('orgs_id', $orgsId)
            ->whereRaw("LOWER(overall_status) = 'completed'")
            ->select(
                'id as event_id',
                'orgs_id',
                'event_name as ev_name',
                'start_date as ev_start_date',
                'end_date as ev_end_date',
                'location as ev_loc',
                'overall_status as ev_status'
            )
            ->first();

        if (!$event) {
            return redirect()->back()->with('error', 'Event not found or not yet completed.');
        }

        // Get participant count from event_attendance table
        $participantCount = DB::table('event_attendance')
            ->where('event_id', $eventId)
            ->count();

        // Check if post-report already exists
        $existingReport = EventPostReport::where('event_id', $eventId)->first();

        return view('events.post-report', compact('event', 'existingReport', 'participantCount'));
    }

    public function store(Request $request, $eventId)
    {
        $orgsId = session('organization_id');
        
        $request->validate([
            'achievements' => 'nullable|string',
            'awards_won' => 'nullable|string',
            'event_summary' => 'nullable|string',
            'challenges_faced' => 'nullable|string',
            'recommendations' => 'nullable|string',
            'certificates' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:10240',
            'photos' => 'nullable|file|mimes:jpg,jpeg,png,zip|max:20480',
        ]);

        // Get participant count from event_attendance table
        $participantCount = DB::table('event_attendance')
            ->where('event_id', $eventId)
            ->count();

        $data = [
            'event_id' => $eventId,
            'orgs_id' => $orgsId,
            'achievements' => $request->achievements,
            'awards_won' => $request->awards_won,
            'participants_count' => $participantCount,
            'event_summary' => $request->event_summary,
            'challenges_faced' => $request->challenges_faced,
            'recommendations' => $request->recommendations,
            'submission_status' => $request->has('submit') ? 'SUBMITTED' : 'DRAFT',
            'submitted_at' => $request->has('submit') ? now() : null,
        ];

        // Handle file uploads
        if ($request->hasFile('certificates')) {
            $file = $request->file('certificates');
            $filename = time() . '_certificates_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/event-certificates'), $filename);
            $data['certificates_path'] = 'uploads/event-certificates/' . $filename;
        }

        if ($request->hasFile('photos')) {
            $file = $request->file('photos');
            $filename = time() . '_photos_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/event-photos'), $filename);
            $data['photos_path'] = 'uploads/event-photos/' . $filename;
        }

        // Check if report exists
        $existingReport = EventPostReport::where('event_id', $eventId)->first();

        if ($existingReport) {
            $existingReport->update($data);
            $message = $request->has('submit') ? 'Post-event report submitted successfully!' : 'Draft saved successfully!';
        } else {
            EventPostReport::create($data);
            $message = $request->has('submit') ? 'Post-event report submitted successfully!' : 'Draft saved successfully!';
        }

        return redirect()->back()->with('success', $message);
    }

    public function index()
    {
        $userRole = session('user_role');
        $orgsId = session('organization_id');
        $userId = session('user_id');

        $query = DB::table('event_post_reports')
            ->join('events', 'event_post_reports.event_id', '=', 'events.id')
            ->join('organization_details', 'event_post_reports.orgs_id', '=', 'organization_details.orgs_id')
            ->select(
                'event_post_reports.*',
                'events.event_name as ev_name',
                'events.start_date as ev_start_date',
                'events.end_date as ev_end_date',
                'organization_details.orgs_name'
            );

        // Filter based on role
        if (in_array(strtolower($userRole), ['organization', 'organization_full', 'organization_limited'])) {
            $query->where('event_post_reports.orgs_id', $orgsId);
        } elseif (strtolower($userRole) == 'adviser') {
            $username = session('username');
            $userEmail = session('user_email');
            $completeName = session('complete_name');
            
            $advisedOrgs = DB::table('organization_applications')
                ->where(function($q) use ($username, $userEmail, $completeName) {
                    $q->where('adviser_username', $username)
                      ->orWhere('adviser_email', $userEmail)
                      ->orWhere('adviser_name', $completeName);
                })
                ->whereNotNull('orgsync_organization_id')
                ->pluck('orgsync_organization_id');
            $query->whereIn('event_post_reports.orgs_id', $advisedOrgs);
        } elseif (in_array(strtolower($userRole), ['dean', 'college_dean'])) {
            $deanDept = DB::table('users')->where('user_id', $userId)->value('department');
            if ($deanDept) {
                $query->where('organization_details.orgs_college', $deanDept)
                      ->where('organization_details.orgs_type', 'Departmental');
            } else {
                $query->whereRaw('1 = 0');
            }
        }

        $reports = $query->orderBy('event_post_reports.submitted_at', 'desc')->paginate(20);

        return view('events.post-reports-list', compact('reports', 'userRole'));
    }

    public function show($reportId)
    {
        $report = EventPostReport::with(['event', 'organization'])->findOrFail($reportId);
        
        $eventDetails = DB::table('events')
            ->where('id', $report->event_id)
            ->select(
                'id as event_id',
                'event_name as ev_name',
                'description as ev_description',
                'location as ev_loc',
                'start_date as ev_start_date',
                'end_date as ev_end_date',
                'is_sdg_aligned as ev_sdg_aligned',
                'selected_sdgs'
            )
            ->first();

        return view('events.post-report-view', compact('report', 'eventDetails'));
    }
}
