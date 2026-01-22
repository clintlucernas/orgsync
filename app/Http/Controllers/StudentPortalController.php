<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\OrganizationApplication;
use App\Models\Event;
use App\Models\Announcement;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class StudentPortalController extends Controller
{
    /**
     * Student Portal Home Page
     * Shows overview, featured organizations, upcoming events, and announcements
     */
    public function index()
    {
        // Get featured/recently approved organizations (limit 6)
        $featuredOrganizations = OrganizationApplication::where('final_status', 'approved')
            ->orderBy('final_approved_at', 'desc')
            ->limit(6)
            ->get();

        // Get upcoming events from events table (only approved events)
        $upcomingEvents = Event::where('overall_status', 'approved')
            ->where('start_date', '>=', Carbon::today())
            ->orderBy('start_date', 'asc')
            ->limit(6)
            ->get();

        // Get recent announcements for students
        $announcements = Announcement::where('is_active', true)
            ->where(function ($query) {
                $query->whereNull('expires_at')
                    ->orWhere('expires_at', '>=', Carbon::now());
            })
            ->where(function ($query) {
                $query->where('target_audience', 'all')
                    ->orWhere('target_audience', 'students')
                    ->orWhere('target_audience', 'organizations');
            })
            ->where('is_archived', false)
            ->orderBy('is_emergency', 'desc')
            ->orderBy('published_at', 'desc')
            ->limit(5)
            ->get();

        // Get statistics
        $stats = [
            'total_organizations' => OrganizationApplication::where('final_status', 'approved')->count(),
            'total_events' => Event::where('overall_status', 'approved')->count(),
            'upcoming_events' => Event::where('overall_status', 'approved')
                ->where('start_date', '>=', Carbon::today())
                ->count(),
            'active_announcements' => Announcement::where('is_active', true)
                ->where('is_archived', false)
                ->count(),
        ];

        return view('student-portal.index', compact(
            'featuredOrganizations',
            'upcomingEvents',
            'announcements',
            'stats'
        ));
    }

    /**
     * List all accredited organizations
     */
    public function organizations(Request $request)
    {
        $query = OrganizationApplication::where('final_status', 'approved');

        // Filter by organization type
        if ($request->has('type') && $request->type !== 'all') {
            $query->where('organization_type', $request->type);
        }

        // Filter by college
        if ($request->has('college') && $request->college !== 'all') {
            $query->where('organization_college', $request->college);
        }

        // Search by name
        if ($request->has('search') && !empty($request->search)) {
            $query->where(function ($q) use ($request) {
                $q->where('organization_name', 'LIKE', '%' . $request->search . '%')
                    ->orWhere('abbreviation', 'LIKE', '%' . $request->search . '%')
                    ->orWhere('organization_description', 'LIKE', '%' . $request->search . '%');
            });
        }

        $organizations = $query->orderBy('organization_name', 'asc')->paginate(12);

        // Get unique colleges and types for filters
        $colleges = OrganizationApplication::where('final_status', 'approved')
            ->whereNotNull('organization_college')
            ->distinct()
            ->pluck('organization_college');

        $types = OrganizationApplication::where('final_status', 'approved')
            ->whereNotNull('organization_type')
            ->distinct()
            ->pluck('organization_type');

        return view('student-portal.organizations', compact('organizations', 'colleges', 'types'));
    }

    /**
     * Show single organization details
     */
    public function showOrganization($id)
    {
        $organization = OrganizationApplication::where('id', $id)
            ->where('final_status', 'approved')
            ->firstOrFail();

        // Get organization's upcoming events
        $orgsId = $organization->orgsync_organization_id ?? $organization->orgs_id ?? $id;
        $upcomingEvents = Event::where('orgs_id', $orgsId)
            ->where('overall_status', 'approved')
            ->where('start_date', '>=', Carbon::today())
            ->orderBy('start_date', 'asc')
            ->limit(5)
            ->get();

        // Get organization's past events
        $pastEvents = Event::where('orgs_id', $orgsId)
            ->where('overall_status', 'approved')
            ->where('end_date', '<', Carbon::today())
            ->orderBy('end_date', 'desc')
            ->limit(5)
            ->get();

        // Announcements are system-wide (no organization_id column), so return empty for org details
        $announcements = collect([]);

        return view('student-portal.organization-detail', compact(
            'organization',
            'upcomingEvents',
            'pastEvents',
            'announcements'
        ));
    }

    /**
     * List all events (only approved events)
     */
    public function events(Request $request)
    {
        $query = Event::where('overall_status', 'approved');

        // Filter by status (upcoming/past/all)
        if ($request->has('status')) {
            if ($request->status === 'upcoming') {
                $query->where('start_date', '>=', Carbon::today());
            } elseif ($request->status === 'past') {
                $query->where('end_date', '<', Carbon::today());
            } elseif ($request->status === 'ongoing') {
                $query->where('start_date', '<=', Carbon::today())
                    ->where('end_date', '>=', Carbon::today());
            }
        }

        // Filter by organization
        if ($request->has('organization') && $request->organization !== 'all') {
            $query->where('orgs_id', $request->organization);
        }

        // Search by name
        if ($request->has('search') && !empty($request->search)) {
            $query->where(function ($q) use ($request) {
                $q->where('event_name', 'LIKE', '%' . $request->search . '%')
                    ->orWhere('description', 'LIKE', '%' . $request->search . '%')
                    ->orWhere('location', 'LIKE', '%' . $request->search . '%');
            });
        }

        $events = $query->orderBy('start_date', 'asc')
            ->paginate(12);

        // Get approved organizations for filter
        $organizations = OrganizationApplication::where('final_status', 'approved')
            ->orderBy('organization_name')
            ->get(['id', 'organization_name', 'abbreviation']);

        return view('student-portal.events', compact('events', 'organizations'));
    }

    /**
     * Show single event details (only if approved)
     */
    public function showEvent($id)
    {
        // Only show approved events
        $event = Event::where('id', $id)
            ->where('overall_status', 'approved')
            ->firstOrFail();

        // Get related events from same organization (only approved)
        $relatedEvents = collect([]);
        if ($event->orgs_id) {
            $relatedEvents = Event::where('orgs_id', $event->orgs_id)
                ->where('overall_status', 'approved')
                ->where('id', '!=', $id)
                ->orderBy('start_date', 'desc')
                ->limit(3)
                ->get();
        }

        return view('student-portal.event-detail', compact('event', 'relatedEvents'));
    }

    /**
     * About OrgSync+ page
     */
    public function about()
    {
        $stats = [
            'total_organizations' => OrganizationApplication::where('final_status', 'approved')->count(),
            'total_events' => Event::where('overall_status', 'approved')->count(),
            'years_active' => Carbon::now()->year - 2024 + 1, // Assuming started in 2024
        ];

        return view('student-portal.about', compact('stats'));
    }

    /**
     * Announcements listing page
     */
    public function announcements(Request $request)
    {
        $query = Announcement::where('is_active', true)
            ->where('is_archived', false)
            ->where(function ($query) {
                $query->whereNull('expires_at')
                    ->orWhere('expires_at', '>=', Carbon::now());
            })
            ->where(function ($query) {
                $query->where('target_audience', 'all')
                    ->orWhere('target_audience', 'students')
                    ->orWhere('target_audience', 'organizations');
            });

        // Filter by emergency
        if ($request->has('emergency') && $request->emergency == '1') {
            $query->where('is_emergency', true);
        }

        $announcements = $query->orderBy('is_emergency', 'desc')
            ->orderBy('published_at', 'desc')
            ->paginate(10);

        return view('student-portal.announcements', compact('announcements'));
    }
}
