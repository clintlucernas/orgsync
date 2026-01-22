<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\Finance;
use App\Models\FinanceDetail;
use Carbon\Carbon;

class FinanceReportController extends Controller
{
    /**
     * Display finance reports based on user role
     */
    public function index(Request $request)
    {
        $userRole = session('user_role', 'organization');
        $userId = session('user_id');
        $orgsId = session('organization_id');

        // Base query using event_finance_reports table (correct table name)
        $query = DB::table('event_finance_reports')
            ->join('events', 'event_finance_reports.event_id', '=', 'events.id')
            ->leftJoin('organization_details', 'event_finance_reports.orgs_id', '=', 'organization_details.orgs_id')
            ->select(
                'event_finance_reports.*',
                'event_finance_reports.id as finance_id',
                'event_finance_reports.net_amount',
                'event_finance_reports.status as fin_status',
                'event_finance_reports.created_at as fin_created_at',
                'events.event_name',
                'events.start_date as ev_start_date',
                'events.end_date as ev_end_date',
                'events.overall_status as event_status',
                'organization_details.orgs_name',
                'organization_details.orgs_college',
                'organization_details.orgs_type'
            );

        // Apply role-based filtering
        if (in_array(strtolower($userRole), ['organization', 'organization_full', 'organization_limited'])) {
            // Student orgs: only their own reports
            $query->where('event_finance_reports.orgs_id', $orgsId);
        } elseif (in_array(strtolower($userRole), ['adviser'])) {
            // Advisers: only their assigned organizations (via organization_applications)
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
            
            if ($advisedOrgs->count() > 0) {
                $query->whereIn('event_finance_reports.orgs_id', $advisedOrgs);
            } else {
                // If adviser has no assignments, show nothing
                $query->whereRaw('1 = 0');
            }
        } elseif (in_array(strtolower($userRole), ['dean', 'college_dean'])) {
            // College deans: only organizations in their college
            $deanCollege = session('dean_college', session('department'));
            
            if (!$deanCollege) {
                // Fallback: try to get from users table
                $deanCollege = DB::table('users')
                    ->where('user_id', $userId)
                    ->value('department');
            }
            
            if ($deanCollege) {
                // Filter by college code (orgs_type) for departmental organizations
                $collegeCodes = ['CAS', 'COE', 'CME', 'COT', 'COED', 'CCICT'];
                if (in_array(strtoupper($deanCollege), $collegeCodes)) {
                    $query->where('organization_details.orgs_type', strtoupper($deanCollege));
                } else {
                    // Try matching by full college name
                    $query->where('organization_details.orgs_college', $deanCollege);
                }
            } else {
                // If dean has no department assigned, show nothing
                $query->whereRaw('1 = 0');
            }
        }
        // Campus Director and SAS can see all (no filtering)

        // Apply filters
        if ($request->filled('status')) {
            $query->where('event_finance_reports.status', $request->status);
        }

        // College filter - supports college code (e.g., 'CCICT'), full name, or college_id
        if ($request->filled('college')) {
            $collegeFilter = $request->college;
            
            // Check if it's a college code (like CAS, COE, CCICT, etc.)
            $collegeCodes = ['CAS', 'COE', 'CME', 'COT', 'COED', 'CCICT'];
            if (in_array(strtoupper($collegeFilter), $collegeCodes)) {
                // Filter by orgs_type (college code) for departmental organizations
                $query->where('organization_details.orgs_type', strtoupper($collegeFilter));
            } elseif (is_numeric($collegeFilter)) {
                // Filter by college_id if numeric
                $query->where('organization_details.college_id', (int) $collegeFilter);
            } else {
                // Otherwise filter by full college name
                $query->where('organization_details.orgs_college', $collegeFilter);
            }
        }

        if ($request->filled('org_type')) {
            $query->where('organization_details.orgs_type', $request->org_type);
        }

        if ($request->filled('date_from')) {
            $query->where('events.end_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->where('events.end_date', '<=', $request->date_to);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('events.event_name', 'like', "%{$search}%")
                  ->orWhere('organization_details.orgs_name', 'like', "%{$search}%")
                  ->orWhere('event_finance_reports.id', 'like', "%{$search}%");
            });
        }

        // Sorting
        $sort = $request->get('sort', 'newest');
        switch ($sort) {
            case 'oldest':
                $query->orderBy('event_finance_reports.created_at', 'asc');
                break;
            case 'highest_profit':
                $query->orderBy('event_finance_reports.net_amount', 'desc');
                break;
            case 'lowest_profit':
                $query->orderBy('event_finance_reports.net_amount', 'asc');
                break;
            default:
                $query->orderBy('event_finance_reports.created_at', 'desc');
        }

        // Only show completed events (by status or past end date)
        $query->where(function($q) {
            $q->whereRaw("LOWER(events.overall_status) = 'completed'")
              ->orWhere('events.end_date', '<', now());
        });

        $reports = $query->paginate(15);

        // Calculate total profit
        $totalProfit = DB::table('event_finance_reports')
            ->when(in_array(strtolower($userRole), ['organization', 'organization_full', 'organization_limited']), function($q) use ($orgsId) {
                return $q->where('orgs_id', $orgsId);
            })
            ->when(in_array(strtolower($userRole), ['adviser']), function($q) use ($userId) {
                $username = session('username');
                $userEmail = session('user_email');
                $completeName = session('complete_name');
                $advisedOrgs = DB::table('organization_applications')
                    ->where(function($sq) use ($username, $userEmail, $completeName) {
                        $sq->where('adviser_username', $username)
                          ->orWhere('adviser_email', $userEmail)
                          ->orWhere('adviser_name', $completeName);
                    })
                    ->whereNotNull('orgsync_organization_id')
                    ->pluck('orgsync_organization_id');
                if ($advisedOrgs->count() > 0) {
                    return $q->whereIn('orgs_id', $advisedOrgs);
                } else {
                    return $q->whereRaw('1 = 0');
                }
            })
            ->when(in_array(strtolower($userRole), ['dean', 'college_dean']), function($q) use ($userId) {
                $deanCollege = DB::table('users')->where('user_id', $userId)->value('department');
                if ($deanCollege) {
                    $orgsInCollege = DB::table('organization_details')
                        ->where('orgs_college', $deanCollege)
                        ->where('orgs_type', 'Departmental')
                        ->pluck('orgs_id');
                    return $q->whereIn('orgs_id', $orgsInCollege);
                } else {
                    return $q->whereRaw('1 = 0');
                }
            })
            ->sum('net_amount');

        // Get filter options
        $colleges = DB::table('organization_details')
            ->select('orgs_college')
            ->distinct()
            ->whereNotNull('orgs_college')
            ->where('orgs_type', 'Departmental')
            ->orderBy('orgs_college')
            ->pluck('orgs_college');

        $orgTypes = DB::table('organization_details')
            ->select('orgs_type')
            ->distinct()
            ->whereNotNull('orgs_type')
            ->orderBy('orgs_type')
            ->pluck('orgs_type');

        return view('finance.reports.index', compact('reports', 'totalProfit', 'colleges', 'orgTypes', 'userRole'));
    }

    /**
     * Return partial view for AJAX loading
     */
    public function partial(Request $request)
    {
        $userRole = session('user_role', 'organization');
        $userId = session('user_id');
        $orgsId = session('organization_id');

        // Base query using event_finance_reports table
        $query = DB::table('event_finance_reports')
            ->join('events', 'event_finance_reports.event_id', '=', 'events.id')
            ->leftJoin('organization_details', 'event_finance_reports.orgs_id', '=', 'organization_details.orgs_id')
            ->select(
                'event_finance_reports.*',
                'event_finance_reports.id as finance_id',
                'event_finance_reports.net_amount',
                'event_finance_reports.status as fin_status',
                'event_finance_reports.created_at as fin_created_at',
                'event_finance_reports.supporting_document',
                'event_finance_reports.notes',
                'event_finance_reports.submitted_at',
                'events.event_name',
                'events.start_date as ev_start_date',
                'events.end_date as ev_end_date',
                'events.overall_status as event_status',
                'organization_details.orgs_name',
                'organization_details.orgs_college',
                'organization_details.orgs_type'
            );

        // Apply role-based filtering
        if (in_array(strtolower($userRole), ['organization', 'organization_full', 'organization_limited'])) {
            $query->where('event_finance_reports.orgs_id', $orgsId);
        } elseif (in_array(strtolower($userRole), ['adviser'])) {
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
            
            if ($advisedOrgs->count() > 0) {
                $query->whereIn('event_finance_reports.orgs_id', $advisedOrgs);
            } else {
                $query->whereRaw('1 = 0');
            }
        } elseif (in_array(strtolower($userRole), ['dean', 'college_dean'])) {
            // Get the dean's college code from session or users table
            $deanCollege = session('dean_college', session('department'));
            
            if (!$deanCollege) {
                // Fallback: try to get from users table
                $deanCollege = DB::table('users')
                    ->where('user_id', $userId)
                    ->value('department');
            }
            
            if ($deanCollege) {
                // Filter by college code (orgs_type) for departmental organizations
                $collegeCodes = ['CAS', 'COE', 'CME', 'COT', 'COED', 'CCICT'];
                if (in_array(strtoupper($deanCollege), $collegeCodes)) {
                    $query->where('organization_details.orgs_type', strtoupper($deanCollege));
                } else {
                    // Try matching by full college name
                    $query->where('organization_details.orgs_college', $deanCollege);
                }
            } else {
                $query->whereRaw('1 = 0');
            }
        }
        // Campus Director and SAS can see all (no filtering applied)

        // Apply filters from request
        if ($request->filled('status')) {
            $query->where('event_finance_reports.status', $request->status);
        }

        // College filter - supports college code (e.g., 'CCICT'), full name, or college_id
        if ($request->filled('college')) {
            $collegeFilter = $request->college;
            
            // Check if it's a college code (like CAS, COE, CCICT, etc.)
            $collegeCodes = ['CAS', 'COE', 'CME', 'COT', 'COED', 'CCICT'];
            if (in_array(strtoupper($collegeFilter), $collegeCodes)) {
                // Filter by orgs_type (college code) for departmental organizations
                $query->where('organization_details.orgs_type', strtoupper($collegeFilter));
            } elseif (is_numeric($collegeFilter)) {
                // Filter by college_id if numeric
                $query->where('organization_details.college_id', (int) $collegeFilter);
            } else {
                // Otherwise filter by full college name
                $query->where('organization_details.orgs_college', $collegeFilter);
            }
        }

        // college_id filter - direct numeric filter
        if ($request->filled('college_id')) {
            $query->where('organization_details.college_id', (int) $request->college_id);
        }

        if ($request->filled('date_from')) {
            $query->where('events.end_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->where('events.end_date', '<=', $request->date_to);
        }

        // Sorting
        $sort = $request->get('sort', 'newest');
        switch ($sort) {
            case 'oldest':
                $query->orderBy('event_finance_reports.created_at', 'asc');
                break;
            case 'highest_profit':
                $query->orderBy('event_finance_reports.net_amount', 'desc');
                break;
            case 'lowest_profit':
                $query->orderBy('event_finance_reports.net_amount', 'asc');
                break;
            default:
                $query->orderBy('event_finance_reports.created_at', 'desc');
        }

        // Only show completed events
        $query->where(function($q) {
            $q->whereRaw("LOWER(events.overall_status) = 'completed'")
              ->orWhere('events.end_date', '<', now());
        });

        $reports = $query->paginate(10);

        // Calculate total profit (only for non-director roles)
        $totalProfit = 0;
        if (!in_array(strtolower($userRole), ['director', 'campus_director'])) {
            $totalProfit = DB::table('event_finance_reports')
                ->when(in_array(strtolower($userRole), ['organization', 'organization_full', 'organization_limited']), function($q) use ($orgsId) {
                    return $q->where('orgs_id', $orgsId);
                })
                ->sum('net_amount');
        }

        // Get filter options
        $colleges = DB::table('organization_details')
            ->select('orgs_college')
            ->distinct()
            ->whereNotNull('orgs_college')
            ->orderBy('orgs_college')
            ->pluck('orgs_college');

        return view('finance.reports.partial', compact('reports', 'totalProfit', 'colleges', 'userRole'));
    }

    /**
     * Show the form for creating a new finance report
     */
    public function create(Request $request)
    {
        $orgsId = session('organization_id');
        
        // Get completed events without finance reports (using events table)
        $events = DB::table('events')
            ->where('events.orgs_id', $orgsId)
            ->where(function($q) {
                $q->whereRaw("LOWER(events.overall_status) = 'completed'")
                  ->orWhere('events.end_date', '<', now());
            })
            ->whereNotExists(function($query) {
                $query->select(DB::raw(1))
                      ->from('event_finance_reports')
                      ->whereRaw('event_finance_reports.event_id = events.id');
            })
            ->select(
                'events.id as event_id',
                'events.event_name',
                'events.start_date as ev_start_date',
                'events.end_date as ev_end_date',
                'events.overall_status as ev_status'
            )
            ->orderBy('events.end_date', 'desc')
            ->get();

        $eventId = $request->get('event_id');

        return view('finance.reports.create', compact('events', 'eventId'));
    }

    /**
     * Get available events for creating finance report (API endpoint)
     */
    public function availableEvents(Request $request)
    {
        $orgsId = session('organization_id');
        
        if (!$orgsId) {
            return response()->json([
                'success' => false,
                'message' => 'Organization not found',
                'events' => []
            ]);
        }
        
        // Get completed events without finance reports (using events table)
        $events = DB::table('events')
            ->where('events.orgs_id', $orgsId)
            ->where(function($q) {
                $q->whereRaw("LOWER(events.overall_status) = 'completed'")
                  ->orWhere('events.end_date', '<', now());
            })
            ->whereNotExists(function($query) {
                $query->select(DB::raw(1))
                      ->from('event_finance_reports')
                      ->whereRaw('event_finance_reports.event_id = events.id');
            })
            ->select(
                'events.id as event_id',
                'events.event_name',
                'events.start_date as ev_start_date',
                'events.end_date as ev_end_date',
                'events.overall_status as ev_status'
            )
            ->orderBy('events.end_date', 'desc')
            ->get();

        $formattedEvents = $events->map(function($event) {
            return [
                'event_id' => $event->event_id,
                'event_name' => $event->event_name,
                'event_date' => Carbon::parse($event->ev_end_date)->format('M d, Y'),
                'status' => $event->ev_status
            ];
        });

        return response()->json([
            'success' => true,
            'events' => $formattedEvents
        ]);
    }

    /**
     * Store a newly created finance report
     */
    public function store(Request $request)
    {
        // Handle JSON request from modal
        if ($request->expectsJson() || $request->isJson()) {
            $request->validate([
                'event_id' => 'required|exists:events,id',
                'remarks' => 'nullable|string|max:1000',
            ]);

            $orgsId = session('organization_id');
            
            if (!$orgsId) {
                return response()->json([
                    'success' => false,
                    'message' => 'Organization not found'
                ], 400);
            }
            
            $financeId = $this->generateFinanceId();

            try {
                DB::table('event_finance_reports')->insert([
                    'event_id' => $request->event_id,
                    'orgs_id' => $orgsId,
                    'total_budget' => 0.00,
                    'total_expenses' => 0.00,
                    'total_income' => 0.00,
                    'net_amount' => 0.00,
                    'notes' => $request->remarks,
                    'status' => 'pending',
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
                
                $financeId = DB::getPdo()->lastInsertId();

                return response()->json([
                    'success' => true,
                    'message' => 'Finance report created successfully',
                    'finance_id' => $financeId,
                    'redirect_url' => route('finance.reports.edit', $financeId)
                ]);
            } catch (\Exception $e) {
                Log::error('Failed to create finance report: ' . $e->getMessage());
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to create finance report'
                ], 500);
            }
        }

        // Handle traditional form submission
        $request->validate([
            'event_id' => 'required|exists:events,id',
            'remarks' => 'nullable|string|max:1000',
        ]);

        $orgsId = session('organization_id');

        DB::table('event_finance_reports')->insert([
            'event_id' => $request->event_id,
            'orgs_id' => $orgsId,
            'total_budget' => 0.00,
            'total_expenses' => 0.00,
            'total_income' => 0.00,
            'net_amount' => 0.00,
            'notes' => $request->remarks,
            'status' => 'pending',
            'created_at' => now(),
            'updated_at' => now()
        ]);
        
        $financeId = DB::getPdo()->lastInsertId();

        return redirect()->route('finance.reports.edit', $financeId)
            ->with('success', 'Finance report created successfully. Add income and expenses.');
    }

    /**
     * Display the specified finance report
     */
    public function show(Request $request, $id)
    {
        $report = DB::table('event_finance_reports')
            ->join('events', 'event_finance_reports.event_id', '=', 'events.id')
            ->leftJoin('organization_details', 'event_finance_reports.orgs_id', '=', 'organization_details.orgs_id')
            ->where('event_finance_reports.id', $id)
            ->select(
                'event_finance_reports.*',
                'events.event_name',
                'events.start_date as ev_start_date',
                'events.end_date as ev_end_date',
                'events.location as event_location',
                'organization_details.orgs_name',
                'organization_details.orgs_college'
            )
            ->first();

        if (!$report) {
            if ($request->has('format') && $request->input('format') === 'json') {
                return response()->json(['success' => false, 'message' => 'Report not found'], 404);
            }
            abort(404);
        }

        // Parse expense_breakdown and income_breakdown JSON columns
        $expenseBreakdown = json_decode($report->expense_breakdown ?? '[]', true) ?: [];
        $incomeBreakdown = json_decode($report->income_breakdown ?? '[]', true) ?: [];
        $receiptDocuments = json_decode($report->receipt_documents ?? '[]', true) ?: [];

        $expenses = collect($expenseBreakdown);
        $income = collect($incomeBreakdown);

        // Return JSON response for modal view
        if ($request->has('format') && $request->input('format') === 'json') {
            return response()->json([
                'success' => true,
                'report' => [
                    'finance_id' => $report->id,
                    'event_name' => $report->event_name,
                    'organization_name' => $report->orgs_name ?? 'N/A',
                    'college' => $report->orgs_college ?? 'N/A',
                    'event_date' => Carbon::parse($report->ev_end_date)->format('M d, Y'),
                    'status' => $report->status,
                    'total_income' => $report->total_income,
                    'total_expenses' => $report->total_expenses,
                    'net_amount' => $report->net_amount,
                    'remarks' => $report->notes,
                    'supporting_document' => $report->supporting_document,
                    'receipt_documents' => $receiptDocuments,
                    'expenses' => $expenses->map(function($exp) {
                        return [
                            'description' => $exp['particulars'] ?? $exp['description'] ?? '',
                            'amount' => $exp['amount'] ?? 0,
                            'or_number' => $exp['or_number'] ?? '',
                        ];
                    })->values(),
                    'income' => $income->map(function($inc) {
                        return [
                            'description' => $inc['particulars'] ?? $inc['description'] ?? '',
                            'amount' => $inc['amount'] ?? 0,
                            'or_number' => $inc['or_number'] ?? '',
                        ];
                    })->values(),
                ]
            ]);
        }

        $details = collect(array_merge(
            array_map(function($exp) { $exp['line_type'] = 'EXPENSE'; return (object)$exp; }, $expenseBreakdown),
            array_map(function($inc) { $inc['line_type'] = 'INCOME'; return (object)$inc; }, $incomeBreakdown)
        ));

        return view('finance.reports.show', compact('report', 'details', 'expenses', 'income'));
    }

    /**
     * Show the form for editing the specified finance report
     */
    public function edit($id)
    {
        $report = DB::table('event_finance_reports')
            ->join('events', 'event_finance_reports.event_id', '=', 'events.id')
            ->leftJoin('organization_details', 'event_finance_reports.orgs_id', '=', 'organization_details.orgs_id')
            ->where('event_finance_reports.id', $id)
            ->select(
                'event_finance_reports.*',
                'events.event_name',
                'events.start_date as ev_start_date',
                'events.end_date as ev_end_date',
                'organization_details.orgs_name'
            )
            ->first();
        
        if (!$report) {
            abort(404, 'Finance report not found');
        }
        
        // Check authorization
        $orgsId = session('organization_id');
        if ($report->orgs_id !== $orgsId) {
            abort(403, 'Unauthorized access');
        }

        // Parse expense_breakdown and income_breakdown JSON columns
        $expenseBreakdown = json_decode($report->expense_breakdown ?? '[]', true) ?: [];
        $incomeBreakdown = json_decode($report->income_breakdown ?? '[]', true) ?: [];

        $details = collect(array_merge(
            array_map(function($exp, $idx) { return (object)array_merge($exp, ['line_type' => 'EXPENSE', 'fin_det_id' => 'exp_'.$idx]); }, $expenseBreakdown, array_keys($expenseBreakdown)),
            array_map(function($inc, $idx) { return (object)array_merge($inc, ['line_type' => 'INCOME', 'fin_det_id' => 'inc_'.$idx]); }, $incomeBreakdown, array_keys($incomeBreakdown))
        ));
        
        $expenses = collect($expenseBreakdown)->map(function($exp, $idx) { 
            return (object)array_merge($exp, ['line_type' => 'EXPENSE', 'fin_det_id' => 'exp_'.$idx]); 
        });
        $income = collect($incomeBreakdown)->map(function($inc, $idx) { 
            return (object)array_merge($inc, ['line_type' => 'INCOME', 'fin_det_id' => 'inc_'.$idx]); 
        });

        return view('finance.reports.edit', compact('report', 'details', 'expenses', 'income'));
    }

    /**
     * Update the specified finance report
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'remarks' => 'nullable|string|max:1000',
        ]);

        DB::table('event_finance_reports')
            ->where('id', $id)
            ->update([
                'notes' => $request->remarks,
                'updated_at' => now()
            ]);

        return redirect()->route('finance.reports.show', $id)
            ->with('success', 'Finance report updated successfully.');
    }

    /**
     * Add a detail line (income or expense)
     */
    public function addDetail(Request $request, $id)
    {
        $request->validate([
            'line_type' => 'required|in:EXPENSE,INCOME',
            'particulars' => 'required|string|max:255',
            'or_number' => 'nullable|string|max:50',
            'or_date' => 'nullable|date',
            'amount' => 'required|numeric|min:0',
            'receipt' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        $receiptPath = null;
        if ($request->hasFile('receipt')) {
            $receiptPath = $request->file('receipt')->store('finance_receipts', 'public');
        }

        // Get current report
        $report = DB::table('event_finance_reports')->where('id', $id)->first();
        if (!$report) {
            return back()->with('error', 'Finance report not found');
        }

        // Parse existing breakdowns
        $expenseBreakdown = json_decode($report->expense_breakdown ?? '[]', true) ?: [];
        $incomeBreakdown = json_decode($report->income_breakdown ?? '[]', true) ?: [];

        $newItem = [
            'particulars' => $request->particulars,
            'or_number' => $request->or_number,
            'or_date' => $request->or_date,
            'amount' => $request->amount,
            'receipt_path' => $receiptPath,
            'created_at' => now()->toDateTimeString()
        ];

        if ($request->line_type === 'EXPENSE') {
            $expenseBreakdown[] = $newItem;
        } else {
            $incomeBreakdown[] = $newItem;
        }

        // Recalculate totals
        $totalExpenses = array_sum(array_column($expenseBreakdown, 'amount'));
        $totalIncome = array_sum(array_column($incomeBreakdown, 'amount'));
        $netAmount = $totalIncome - $totalExpenses;

        DB::table('event_finance_reports')
            ->where('id', $id)
            ->update([
                'expense_breakdown' => json_encode($expenseBreakdown),
                'income_breakdown' => json_encode($incomeBreakdown),
                'total_expenses' => $totalExpenses,
                'total_income' => $totalIncome,
                'net_amount' => $netAmount,
                'updated_at' => now()
            ]);

        return back()->with('success', ucfirst(strtolower($request->line_type)) . ' added successfully.');
    }

    /**
     * Delete a detail line
     */
    public function deleteDetail($id, $detailId)
    {
        // Get current report
        $report = DB::table('event_finance_reports')->where('id', $id)->first();
        if (!$report) {
            return back()->with('error', 'Finance report not found');
        }

        // Parse existing breakdowns
        $expenseBreakdown = json_decode($report->expense_breakdown ?? '[]', true) ?: [];
        $incomeBreakdown = json_decode($report->income_breakdown ?? '[]', true) ?: [];

        // Determine which array to modify based on detailId prefix
        if (strpos($detailId, 'exp_') === 0) {
            $index = (int) substr($detailId, 4);
            if (isset($expenseBreakdown[$index])) {
                array_splice($expenseBreakdown, $index, 1);
            }
        } elseif (strpos($detailId, 'inc_') === 0) {
            $index = (int) substr($detailId, 4);
            if (isset($incomeBreakdown[$index])) {
                array_splice($incomeBreakdown, $index, 1);
            }
        }

        // Recalculate totals
        $totalExpenses = array_sum(array_column($expenseBreakdown, 'amount'));
        $totalIncome = array_sum(array_column($incomeBreakdown, 'amount'));
        $netAmount = $totalIncome - $totalExpenses;

        DB::table('event_finance_reports')
            ->where('id', $id)
            ->update([
                'expense_breakdown' => json_encode($expenseBreakdown),
                'income_breakdown' => json_encode($incomeBreakdown),
                'total_expenses' => $totalExpenses,
                'total_income' => $totalIncome,
                'net_amount' => $netAmount,
                'updated_at' => now()
            ]);

        return back()->with('success', 'Item deleted successfully.');
    }

    /**
     * Submit the finance report
     */
    public function submit($id)
    {
        DB::table('event_finance_reports')
            ->where('id', $id)
            ->update([
                'status' => 'submitted',
                'submitted_at' => now(),
                'updated_at' => now()
            ]);

        return back()->with('success', 'Finance report submitted successfully.');
    }

    /**
     * Archive the finance report
     */
    public function archive($id)
    {
        DB::table('event_finance_reports')
            ->where('id', $id)
            ->update([
                'status' => 'archived',
                'updated_at' => now()
            ]);

        return back()->with('success', 'Finance report archived successfully.');
    }

    /**
     * Recalculate totals for a finance report
     */
    private function recalculateTotals($id)
    {
        $report = DB::table('event_finance_reports')->where('id', $id)->first();
        if (!$report) {
            return;
        }

        $expenseBreakdown = json_decode($report->expense_breakdown ?? '[]', true) ?: [];
        $incomeBreakdown = json_decode($report->income_breakdown ?? '[]', true) ?: [];

        $totalExpenses = array_sum(array_column($expenseBreakdown, 'amount'));
        $totalIncome = array_sum(array_column($incomeBreakdown, 'amount'));
        $netAmount = $totalIncome - $totalExpenses;

        DB::table('event_finance_reports')
            ->where('id', $id)
            ->update([
                'total_expenses' => $totalExpenses,
                'total_income' => $totalIncome,
                'net_amount' => $netAmount,
                'updated_at' => now()
            ]);
    }

    /**
     * Generate unique finance ID (kept for backwards compatibility)
     */
    private function generateFinanceId()
    {
        $lastFinance = DB::table('event_finance_reports')
            ->orderBy('id', 'desc')
            ->first();

        if ($lastFinance) {
            $newId = $lastFinance->id + 1;
        } else {
            $newId = 1;
        }

        return 'FIN' . str_pad($newId, 7, '0', STR_PAD_LEFT);
    }

    /**
     * Download or preview a supporting document or receipt for a finance report
     */
    public function download(Request $request, $id, $type, $index = null)
    {
        $report = DB::table('event_finance_reports')->where('id', $id)->first();
        if (!$report) {
            abort(404, 'Report not found');
        }

        // Authorization checks (reuse existing role-based logic)
        $userRole = session('user_role', 'organization');
        $userId = session('user_id');
        $orgsId = session('organization_id');

        if (in_array(strtolower($userRole), ['organization', 'organization_full', 'organization_limited'])) {
            if ($report->orgs_id !== $orgsId) {
                abort(403, 'Unauthorized access');
            }
        } elseif (in_array(strtolower($userRole), ['adviser'])) {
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

            if (!($advisedOrgs->count() > 0 && in_array($report->orgs_id, $advisedOrgs->toArray()))) {
                abort(403, 'Unauthorized access');
            }
        } elseif (in_array(strtolower($userRole), ['dean', 'college_dean'])) {
            $deanCollege = session('dean_college', session('department'));
            if (!$deanCollege) {
                $deanCollege = DB::table('users')->where('user_id', $userId)->value('department');
            }
            if ($deanCollege) {
                // Validate the org's college matches dean's college
                $orgCollege = DB::table('organization_details')->where('orgs_id', $report->orgs_id)->value('orgs_college');
                $orgType = DB::table('organization_details')->where('orgs_id', $report->orgs_id)->value('orgs_type');
                $collegeCodes = ['CAS', 'COE', 'CME', 'COT', 'COED', 'CCICT'];
                if (in_array(strtoupper($deanCollege), $collegeCodes)) {
                    if (strtoupper($orgType) !== strtoupper($deanCollege)) {
                        abort(403, 'Unauthorized access');
                    }
                } else {
                    if ($orgCollege !== $deanCollege) {
                        abort(403, 'Unauthorized access');
                    }
                }
            } else {
                abort(403, 'Unauthorized access');
            }
        }

        // Determine file path
        $path = null;
        if ($type === 'supporting') {
            $path = $report->supporting_document;
        } elseif ($type === 'receipt') {
            $receiptDocuments = json_decode($report->receipt_documents ?? '[]', true) ?: [];
            if (!is_numeric($index) || !isset($receiptDocuments[(int)$index])) {
                abort(404, 'Receipt not found');
            }
            $path = $receiptDocuments[(int)$index];
        } else {
            abort(400, 'Invalid document type');
        }

        if (!$path) {
            abort(404, 'File not found');
        }

        // Resolve possible storage locations
        $candidatePaths = [
            storage_path('app/public/' . ltrim($path, '/')),
            storage_path('app/' . ltrim($path, '/')),
            public_path(ltrim($path, '/'))
        ];

        $fullPath = null;
        foreach ($candidatePaths as $p) {
            if (file_exists($p)) { $fullPath = $p; break; }
        }

        if (!$fullPath) {
            Log::warning('Finance file not found: ' . $path . ' (report: ' . $id . ')');
            abort(404, 'File not found');
        }

        $download = $request->query('download');
        if ($download) {
            return response()->download($fullPath, basename($fullPath));
        }

        return response()->file($fullPath);
    }

    /**
     * Download a file by path but ensure it belongs to the finance report (prevents arbitrary file access)
     */
    public function downloadByPath(Request $request, $id)
    {
        $path = $request->query('path');
        if (!$path) {
            abort(400, 'Missing path');
        }

        $report = DB::table('event_finance_reports')->where('id', $id)->first();
        if (!$report) {
            abort(404, 'Report not found');
        }

        // Check that the path exists within the report's known document fields
        $allowed = false;

        if (!empty($report->supporting_document) && $report->supporting_document === $path) {
            $allowed = true;
        }

        $receiptDocuments = json_decode($report->receipt_documents ?? '[]', true) ?: [];
        if (!$allowed && in_array($path, $receiptDocuments)) {
            $allowed = true;
        }

        // Check expense/income breakdowns
        $expenseBreakdown = json_decode($report->expense_breakdown ?? '[]', true) ?: [];
        $incomeBreakdown = json_decode($report->income_breakdown ?? '[]', true) ?: [];

        foreach (array_merge($expenseBreakdown, $incomeBreakdown) as $item) {
            if (isset($item['receipt_path']) && $item['receipt_path'] === $path) {
                $allowed = true;
                break;
            }
        }

        if (!$allowed) {
            abort(403, 'Unauthorized file access');
        }

        // Resolve paths similarly to download()
        $candidatePaths = [
            storage_path('app/public/' . ltrim($path, '/')),
            storage_path('app/' . ltrim($path, '/')),
            public_path(ltrim($path, '/'))
        ];

        $fullPath = null;
        foreach ($candidatePaths as $p) {
            if (file_exists($p)) { $fullPath = $p; break; }
        }

        if (!$fullPath) {
            Log::warning('Finance file not found by path: ' . $path . ' (report: ' . $id . ')');
            abort(404, 'File not found');
        }

        $download = $request->query('download');
        if ($download) {
            return response()->download($fullPath, basename($fullPath));
        }

        return response()->file($fullPath);
    }
}
