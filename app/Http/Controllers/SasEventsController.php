<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;
use App\Services\SignatureManagementService;

class SasEventsController extends Controller
{
    protected $signatureService;

    public function __construct(SignatureManagementService $signatureService)
    {
        $this->signatureService = $signatureService;
    }
    /**
     * Display the Events Hub for SAS
     */
    public function index(Request $request)
    {
        // Fetch from events table (new unified schema)
        // Join with organization_details to get college_id, then join with colleges table
        $query = DB::table('events')
            ->leftJoin('organization_details', 'events.orgs_id', '=', 'organization_details.orgs_id')
            ->leftJoin('colleges', 'organization_details.college_id', '=', 'colleges.college_id')
            ->select(
                'events.id',
                'events.id as event_id',
                'events.orgs_id',
                'events.event_name',
                'events.description',
                'events.start_date',
                'events.end_date',
                'events.location',
                'events.is_sdg_aligned',
                'events.selected_sdgs',
                'events.event_type',
                'events.ev_status',
                'events.overall_status as event_status',
                'events.adviser_status',
                'events.sas_status',
                'events.dean_status',
                'events.campus_director_status',
                'events.created_at',
                'organization_details.orgs_name',
                'organization_details.orgs_type',
                'organization_details.college_id',
                'colleges.college_name'
            )
            ->orderBy('events.start_date', 'desc');

        // Apply status filter - use ev_status for event lifecycle status
        if ($request->filled('status')) {
            $status = strtoupper($request->status);
            // Filter by ev_status (event lifecycle status: PENDING, ONGOING, COMPLETED, CANCELLED)
            $query->where(function($q) use ($status) {
                $q->whereRaw('UPPER(events.ev_status) = ?', [$status]);
            });
        }

        // Apply college filter using college_id from colleges table
        if ($request->filled('college')) {
            $collegeId = $request->college;
            if (is_numeric($collegeId)) {
                // Filter by college_id
                $query->where('organization_details.college_id', $collegeId);
            } else {
                // Legacy support: filter by college_name if string passed
                $query->where('colleges.college_name', 'like', "%{$collegeId}%");
            }
        }

        if ($request->filled('date_from')) {
            $query->where('events.start_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->where('events.end_date', '<=', $request->date_to);
        }

        if ($request->filled('sdg_only')) {
            $query->where('events.is_sdg_aligned', 1);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('events.event_name', 'like', "%{$search}%")
                  ->orWhere('events.location', 'like', "%{$search}%")
                  ->orWhere('events.description', 'like', "%{$search}%");
            });
        }

        // Get sort order
        $sort = $request->get('sort', 'newest');
        if ($sort === 'oldest') {
            $query->orderBy('events.start_date', 'asc');
        }

        // Execute query and get results
        $eventsData = $query->get();
        
        // Process events data - organization info already joined
        foreach ($eventsData as $event) {
            $event->organization_name = $event->orgs_name ?? 'N/A';
            $event->organization_type = $event->orgs_type ?? 'N/A';
            $event->organization_college = $event->college_name ?? 'N/A';
            $event->organization_description = '';
            
            // Add default is_igp_event property (column doesn't exist in current schema)
            $event->is_igp_event = false;
            
            // Use ev_status for display, fallback to overall_status
            $event->event_status = strtoupper($event->ev_status ?? $event->event_status ?? 'PENDING');
            
            $event->start_date = \Carbon\Carbon::parse($event->start_date);
            $event->end_date = \Carbon\Carbon::parse($event->end_date);
            $event->created_at = \Carbon\Carbon::parse($event->created_at);
            
            // Parse selected_sdgs if it's a string
            if (is_string($event->selected_sdgs)) {
                $event->selected_sdgs = array_filter(array_map('trim', explode(';', $event->selected_sdgs)));
            }
        }
        
        // Manual pagination
        $perPage = 20;
        $currentPage = $request->get('page', 1);
        $total = $eventsData->count();
        $events = new \Illuminate\Pagination\LengthAwarePaginator(
            $eventsData->forPage($currentPage, $perPage),
            $total,
            $perPage,
            $currentPage,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        // Get colleges for filter from colleges table
        $colleges = DB::table('colleges')
            ->select('college_id', 'college_name', 'college_code')
            ->where('is_active', true)
            ->orderBy('college_name')
            ->get();

        // Get statistics (using events table with ev_status)
        $stats = [
            'total' => DB::table('events')->count(),
            'completed' => DB::table('events')->whereRaw('UPPER(ev_status) = ?', ['COMPLETED'])->count(),
            'upcoming' => DB::table('events')->where('start_date', '>', now())->count(),
            'ongoing' => DB::table('events')->whereRaw('UPPER(ev_status) = ?', ['ONGOING'])->count(),
            'pending' => DB::table('events')->whereRaw('UPPER(ev_status) = ?', ['PENDING'])->count(),
        ];

        // Get user role to determine which sidebar to show
        $userRole = strtolower(session('user_role', ''));
        
        // If JSON format requested, return JSON response
        if ($request->has('format') && $request->input('format') === 'json') {
            return response()->json([
                'success' => true,
                'events' => $eventsData->map(function($event) {
                    return [
                        'event_id' => $event->event_id,
                        'event_name' => $event->event_name,
                        'description' => $event->description,
                        'start_date' => $event->start_date->format('M d, Y'),
                        'end_date' => $event->end_date->format('M d, Y'),
                        'location' => $event->location,
                        'organization_name' => $event->organization_name,
                        'organization_college' => $event->organization_college,
                        'is_sdg_aligned' => $event->is_sdg_aligned,
                        'is_igp_event' => $event->is_igp_event ?? false,
                        'event_status' => $event->event_status,
                    ];
                })->values(),
                'colleges' => $colleges,
                'stats' => $stats
            ]);
        }
        
        // If AJAX request, return partial view
        if ($request->has('ajax')) {
            return view('sas.events-hub.partial', compact('events', 'colleges', 'stats', 'userRole'));
        }
        
        return view('sas.events-hub.index', compact('events', 'colleges', 'stats', 'userRole'));
    }

    /**
     * Get event details for modal view
     */
    public function show(Request $request, $id)
    {
        // Fetch event data (using events table) with college info
        $event = DB::table('events')
            ->leftJoin('organization_details', 'events.orgs_id', '=', 'organization_details.orgs_id')
            ->leftJoin('colleges', 'organization_details.college_id', '=', 'colleges.college_id')
            ->where('events.id', $id)
            ->select(
                'events.id',
                'events.id as event_id',
                'events.orgs_id',
                'events.event_name',
                'events.description',
                'events.start_date',
                'events.end_date',
                'events.location',
                'events.is_sdg_aligned',
                'events.selected_sdgs',
                'events.event_type',
                'events.ev_status',
                'events.overall_status',
                'events.created_at',
                'organization_details.orgs_name',
                'organization_details.orgs_type',
                'organization_details.college_id',
                'colleges.college_name'
            )
            ->first();
        
        if (!$event) {
            if ($request->has('format') && $request->input('format') === 'json') {
                return response()->json(['success' => false, 'message' => 'Event not found'], 404);
            }
            abort(404, 'Event not found');
        }
        
        // Map organization and college info
        $event->organization_name = $event->orgs_name ?? 'N/A';
        $event->organization_type = $event->orgs_type ?? 'N/A';
        $event->organization_college = $event->college_name ?? 'N/A';
        $event->organization_description = '';
        
        // Use ev_status for display, fallback to overall_status
        $event->event_status = strtoupper($event->ev_status ?? $event->overall_status ?? 'PENDING');
        
        $event->organization = (object)[
            'organization_name' => $event->organization_name,
            'organization_type' => $event->organization_type,
            'organization_college' => $event->organization_college,
            'organization_description' => $event->organization_description
        ];
        
        // Convert dates to Carbon instances
        $event->start_date = \Carbon\Carbon::parse($event->start_date);
        $event->end_date = \Carbon\Carbon::parse($event->end_date);
        $event->created_at = \Carbon\Carbon::parse($event->created_at);
        
        // Add default is_igp_event property (column doesn't exist in current schema)
        $event->is_igp_event = false;
        
        // Parse selected_sdgs if it's a string
        if (is_string($event->selected_sdgs)) {
            $event->selected_sdgs = array_filter(array_map('trim', explode(';', $event->selected_sdgs)));
        } else {
            $event->selected_sdgs = [];
        }

        // Generate QR code URL for attendance form  
        $attendanceUrl = route('events.attendance.form', ['event' => $event->event_id]);
        
        // Generate QR code as SVG using chillerlan/php-qrcode
        $options = new QROptions([
            'outputType' => QRCode::OUTPUT_MARKUP_SVG,
            'eccLevel' => QRCode::ECC_L,
            'scale' => 10,
            'imageBase64' => false,
            'svgViewBoxSize' => 400,
        ]);
        
        $qrCode = (new QRCode($options))->render($attendanceUrl);

        // Get attendance and feedback data
        $attendanceData = $this->getAttendanceData($event->event_id);
        $feedbackData = $this->getFeedbackData($event->event_id);

        // Get finance report if exists (using event_finance_reports table)
        $financeReport = DB::table('event_finance_reports')
            ->where('event_id', $event->event_id)
            ->first();

        // Default collections
        $financeDetails = collect([]);
        $expenses = collect([]);
        $income = collect([]);

        // Normalize finance report fields for compatibility with views
        if ($financeReport) {
            // Map legacy/status column to expected fin_status alias
            if (isset($financeReport->status) && !isset($financeReport->fin_status)) {
                $financeReport->fin_status = $financeReport->status;
            }

            // Parse receipt/income/expense JSON columns into collections if present
            $expenseBreakdown = json_decode($financeReport->expense_breakdown ?? '[]', true) ?: [];
            $incomeBreakdown = json_decode($financeReport->income_breakdown ?? '[]', true) ?: [];

            $expenses = collect($expenseBreakdown);
            $income = collect($incomeBreakdown);

            // Parse receipt_documents (array) and supporting_document for display
            $receiptDocuments = json_decode($financeReport->receipt_documents ?? '[]', true) ?: [];
            $financeReport->receipt_documents = $receiptDocuments;
            if (isset($financeReport->supporting_document)) {
                $financeReport->supporting_document = $financeReport->supporting_document;
            }

            // Ensure numeric totals exist for display
            $financeReport->total_expenses = $financeReport->total_expenses ?? array_sum(array_column($expenseBreakdown, 'amount'));
            $financeReport->total_income = $financeReport->total_income ?? array_sum(array_column($incomeBreakdown, 'amount'));
            $financeReport->net_amount = $financeReport->net_amount ?? ($financeReport->total_income - $financeReport->total_expenses);

            // Ensure remarks exist (support legacy column names)
            if (!isset($financeReport->fin_remarks)) {
                $financeReport->fin_remarks = $financeReport->notes ?? $financeReport->remarks ?? null;
            }

            // Ensure fin_status exists
            $financeReport->fin_status = $financeReport->fin_status ?? ($financeReport->status ?? 'DRAFT');
        } else {
            $financeReport = null;
        }

        // If JSON format requested, return JSON response for modal
        if ($request->has('format') && $request->input('format') === 'json') {
            return response()->json([
                'success' => true,
                'event' => [
                    'event_id' => $event->event_id,
                    'event_name' => $event->event_name,
                    'description' => $event->description,
                    'start_date' => $event->start_date->format('M d, Y'),
                    'end_date' => $event->end_date->format('M d, Y'),
                    'location' => $event->location,
                    'organization_name' => $event->organization_name,
                    'organization_type' => $event->organization_type,
                    'organization_college' => $event->organization_college,
                    'is_sdg_aligned' => $event->is_sdg_aligned,
                    'is_igp_event' => $event->is_igp_event ?? false,
                    'event_status' => $event->event_status,
                    'selected_sdgs' => $event->selected_sdgs,
                    'attendance' => [
                        'members' => $attendanceData['members'] ?? 0,
                        'non_members' => $attendanceData['non_members'] ?? 0,
                        'total' => $attendanceData['total'] ?? 0,
                        'details' => collect($attendanceData['details'] ?? [])->map(function($a) {
                            return [
                                'name' => $a->full_name ?? 'N/A',
                                'email' => $a->email ?? 'N/A',
                                'type' => $a->attendee_type ?? 'guest',
                                'attended_at' => $a->checked_in_at ?? $a->created_at ?? null
                            ];
                        })->values()
                    ],
                    'feedback' => [
                        'average_rating' => $feedbackData['average_rating'] ?? 0,
                        'total_responses' => $feedbackData['total_responses'] ?? 0,
                        'feedbacks' => collect($feedbackData['feedbacks'] ?? [])->map(function($f) {
                            return [
                                'rating' => $f->rating ?? 0,
                                'comment' => $f->feedback ?? '',
                                'submitted_at' => $f->created_at ?? null
                            ];
                        })->values()
                    ]
                ]
            ]);
        }

        return view('sas.events-hub.show', compact(
            'event',
            'qrCode',
            'attendanceUrl',
            'attendanceData',
            'feedbackData',
            'financeReport',
            'expenses',
            'income'
        ));
    }

    /**
     * Get attendance data for an event
     */
    private function getAttendanceData($eventId)
    {
        try {
            // Query event_attendees table using event_id directly
            $attendance = DB::table('event_attendees')
                ->where('event_id', $eventId)
                ->get();

            $members = $attendance->where('attendee_type', 'member')->count();
            $nonMembers = $attendance->whereNotIn('attendee_type', ['member'])->count();

            return [
                'members' => $members,
                'non_members' => $nonMembers,
                'total' => $attendance->count(),
                'details' => $attendance
            ];
        } catch (\Exception $e) {
            // Table doesn't exist or query failed
            return [
                'members' => 0,
                'non_members' => 0,
                'total' => 0,
                'details' => collect([])
            ];
        }
    }

    /**
     * Get feedback/review data for an event
     */
    private function getFeedbackData($eventId)
    {
        try {
            // Query event_ratings table using event_id directly
            $feedbacks = DB::table('event_ratings')
                ->where('event_id', $eventId)
                ->get();

            if ($feedbacks->isEmpty()) {
                return [
                    'average_rating' => 0,
                    'total_responses' => 0,
                    'feedbacks' => collect([])
                ];
            }

            $averageRating = $feedbacks->avg('rating');
            
            return [
                'average_rating' => round($averageRating, 2),
                'total_responses' => $feedbacks->count(),
                'feedbacks' => $feedbacks
            ];
        } catch (\Exception $e) {
            // Table doesn't exist or query failed
            return [
                'average_rating' => 0,
                'total_responses' => 0,
                'feedbacks' => collect([])
            ];
        }
    }

    /**
     * Export events data
     */
    public function export(Request $request)
    {
        // Apply same filters as index
        $query = DB::table('events')
            ->select(
                'id',
                'id as event_id',
                'orgs_id',
                'event_name',
                'description',
                'start_date',
                'end_date',
                'location',
                'is_sdg_aligned',
                'selected_sdgs',
                'event_type',
                'overall_status as event_status'
            );

        if ($request->filled('status')) {
            $statusFilter = strtoupper($request->status);
            if ($statusFilter === 'COMPLETED') {
                $query->where('end_date', '<', now());
            } elseif ($statusFilter === 'UPCOMING') {
                $query->where('start_date', '>', now());
            } elseif ($statusFilter === 'ONGOING') {
                $query->where('start_date', '<=', now())
                      ->where('end_date', '>=', now());
            }
        }

        $events = $query->get();
        
        // Get organization names
        $orgIds = $events->pluck('orgs_id')->unique()->filter();
        $organizations = DB::table('organization_details')
            ->whereIn('orgs_id', $orgIds)
            ->pluck('orgs_name', 'orgs_id');

        // Generate CSV
        $filename = 'events_export_' . now()->format('Y-m-d_His') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($events, $organizations) {
            $file = fopen('php://output', 'w');
            
            // Add CSV headers
            fputcsv($file, [
                'Event ID',
                'Event Name',
                'Organization',
                'Location',
                'Start Date',
                'End Date',
                'IGP Event',
                'SDG Aligned',
                'Status'
            ]);

            // Add data rows
            foreach ($events as $event) {
                $status = $this->getEventStatus($event);
                
                fputcsv($file, [
                    $event->event_id,
                    $event->event_name,
                    $organizations->get($event->orgs_id, 'N/A'),
                    $event->location,
                    $event->start_date,
                    $event->end_date,
                    $event->event_type === 'inside' ? 'Inside Campus' : 'Outside Campus',
                    $event->is_sdg_aligned ? 'Yes' : 'No',
                    $status
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Get event status label
     */
    private function getEventStatus($event)
    {
        $endDate = \Carbon\Carbon::parse($event->end_date);
        $startDate = \Carbon\Carbon::parse($event->start_date);
        
        if ($endDate < now()) {
            return 'Completed';
        } elseif ($startDate > now()) {
            return 'Upcoming';
        } else {
            return 'Ongoing';
        }
    }

    /**
     * Get events pending SAS approval
     */
    public function pendingApproval(Request $request)
    {
        $query = DB::table('events')
            ->leftJoin('event_signatures', function($join) {
                $join->on('events.id', '=', 'event_signatures.event_id')
                     ->where('event_signatures.signatory_role', '=', 'sas');
            })
            ->whereNull('event_signatures.id')
            ->where('events.overall_status', 'PENDING')
            ->select(
                'events.id',
                'events.id as event_id',
                'events.orgs_id',
                'events.event_name',
                'events.description',
                'events.start_date',
                'events.end_date',
                'events.location',
                'events.overall_status as event_status',
                'events.created_at'
            )
            ->orderBy('events.created_at', 'desc');

        $pendingEvents = $query->paginate(15);

        // Attach organization details
        $orgIds = collect($pendingEvents->items())->pluck('orgs_id')->unique()->filter();
        $organizations = DB::table('organization_details')
            ->whereIn('orgs_id', $orgIds)
            ->get()
            ->keyBy('orgs_id');

        foreach ($pendingEvents as $event) {
            $org = $organizations->get($event->orgs_id);
            $event->organization_name = $org->orgs_name ?? 'N/A';
            $event->organization_type = $org->orgs_type ?? 'N/A';
            $event->organization_college = $org->orgs_college ?? 'N/A';
            
            $event->start_date = \Carbon\Carbon::parse($event->start_date);
            $event->end_date = \Carbon\Carbon::parse($event->end_date);
        }

        $userRole = strtolower(session('user_role', ''));

        return view('sas.events-hub.pending-approval', compact('pendingEvents', 'userRole'));
    }

    /**
     * Show approval form for SAS
     */
    public function showApprovalForm($id)
    {
        $event = DB::table('events')
            ->where('id', $id)
            ->first();

        if (!$event) {
            return redirect()->route('sas.events-hub.index')->with('error', 'Event not found');
        }

        // Get organization details
        $organization = DB::table('organization_details')
            ->where('orgs_id', $event->orgs_id)
            ->first();

        return view('sas.events-hub.approve', compact('event', 'organization'));
    }

    /**
     * Show reject form for SAS
     */
    public function showRejectForm($id)
    {
        $event = DB::table('events')
            ->where('id', $id)
            ->first();

        if (!$event) {
            return redirect()->route('sas.events-hub.index')->with('error', 'Event not found');
        }

        return view('sas.events-hub.reject', compact('event'));
    }

    /**
     * Approve event (SAS - watermark only)
     */
    public function approveEvent(Request $request, $id)
    {
        $request->validate([
            'remarks' => 'nullable|string|max:1000'
        ]);

        $userId = session('user_id');
        $userName = session('user_name', 'SAS Dean');

        // Update event status
        DB::table('events')
            ->where('id', $id)
            ->update([
                'sas_status' => 'approved',
                'sas_approved_at' => now(),
                'campus_director_status' => 'pending', // Move to campus director
                'updated_at' => now()
            ]);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Event approved successfully'
            ]);
        }

        return redirect()->route('sas.events-hub.index')->with('success', 'Event approved successfully');
    }

    /**
     * Reject event (SAS)
     */
    public function rejectEvent(Request $request, $id)
    {
        $request->validate([
            'reason' => 'required|string|max:1000'
        ]);

        $userId = session('user_id');
        $userName = session('user_name', 'SAS Dean');

        // Update event status
        DB::table('events')
            ->where('id', $id)
            ->update([
                'sas_status' => 'rejected',
                'sas_remarks' => $request->reason,
                'overall_status' => 'rejected',
                'updated_at' => now()
            ]);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Event rejected'
            ]);
        }

        return redirect()->route('sas.events-hub.index')->with('success', 'Event rejected');
    }

    /**
     * Get event documents for approval review
     */
    public function getEventDocuments($eventId)
    {
        $documents = DB::table('event_documents')
            ->where('event_id', $eventId)
            ->get();

        $signatureStatus = $this->signatureService->getEventSignatureStatus($eventId);

        return response()->json([
            'success' => true,
            'documents' => $documents,
            'signature_status' => $signatureStatus
        ]);
    }

    /**
     * Get fully approved events for all dashboards
     */
    public function getApprovedEvents(Request $request)
    {
        $query = DB::table('events')
            ->where('overall_status', 'APPROVED')
            ->select(
                'id',
                'id as event_id',
                'orgs_id',
                'event_name',
                'description',
                'start_date',
                'end_date',
                'location',
                'overall_status as event_status',
                'created_at'
            )
            ->orderBy('start_date', 'desc');

        // Apply filters
        if ($request->filled('org_id')) {
            $query->where('orgs_id', $request->org_id);
        }

        if ($request->filled('college')) {
            $orgIds = DB::table('organization_details')
                ->where('orgs_college', $request->college)
                ->pluck('orgs_id');
            $query->whereIn('orgs_id', $orgIds);
        }

        if ($request->filled('upcoming_only')) {
            $query->where('start_date', '>', now());
        }

        $events = $query->paginate(20);

        // Attach organization details
        $orgIds = collect($events->items())->pluck('orgs_id')->unique()->filter();
        $organizations = DB::table('organization_details')
            ->whereIn('orgs_id', $orgIds)
            ->get()
            ->keyBy('orgs_id');

        foreach ($events as $event) {
            $org = $organizations->get($event->orgs_id);
            $event->organization_name = $org->orgs_name ?? 'N/A';
            $event->organization_type = $org->orgs_type ?? 'N/A';
            $event->organization_college = $org->orgs_college ?? 'N/A';
            
            $event->start_date = \Carbon\Carbon::parse($event->start_date);
            $event->end_date = \Carbon\Carbon::parse($event->end_date);
        }

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'events' => $events->items(),
                'pagination' => [
                    'total' => $events->total(),
                    'per_page' => $events->perPage(),
                    'current_page' => $events->currentPage(),
                    'last_page' => $events->lastPage()
                ]
            ]);
        }

        return $events;
    }
}
