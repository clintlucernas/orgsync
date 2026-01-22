<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class ApprovedEventsController extends Controller
{
    /**
     * Get all approved events for the organization
     */
    public function index(Request $request)
    {
        try {
            $orgsId = session('orgs_id');
            
            // Fallback: Try to get from authenticated user
            if (!$orgsId && auth()->check()) {
                $orgsId = auth()->user()->orgs_id;
                // Store in session for future requests
                if ($orgsId) {
                    session(['orgs_id' => $orgsId]);
                }
            }
            
            if (!$orgsId) {
                Log::warning('ApprovedEventsController: orgs_id not found', [
                    'session_all' => session()->all(),
                    'auth_check' => auth()->check(),
                    'auth_user' => auth()->check() ? auth()->user()->toArray() : null
                ]);
                
                return response()->json([
                    'success' => false,
                    'message' => 'Organization not found'
                ], 403);
            }

            Log::info('ApprovedEventsController: Loading events', [
                'orgs_id' => $orgsId,
                'session_all' => session()->all()
            ]);

            $search = $request->input('search', '');
            $status = $request->input('status', '');
            $financeStatus = $request->input('finance_status', '');

            $query = DB::table('events')
                ->leftJoin('event_finance_reports as fr', 'events.id', '=', 'fr.event_id')
                ->where('events.orgs_id', $orgsId)
                ->whereIn('events.overall_status', ['approved', 'pending']);

            // Apply search filter
            if (!empty($search)) {
                $query->where(function ($q) use ($search) {
                    $q->where('events.event_name', 'like', "%{$search}%")
                      ->orWhere('events.location', 'like', "%{$search}%");
                });
            }

            // Apply status filter
            if (!empty($status)) {
                // If status is for event lifecycle (Completed, Ongoing, Pending, Cancelled), filter by ev_status
                if (in_array(strtolower($status), ['completed', 'ongoing', 'pending', 'cancelled'])) {
                    // Use lowercase to match ENUM values in database
                    $evStatusValue = strtolower($status);
                    $query->where('events.ev_status', $evStatusValue);
                } else {
                    // Otherwise, filter by overall_status (for approval status)
                    $query->where('events.overall_status', strtolower($status));
                }
            }

            // Apply finance status filter
            if (!empty($financeStatus)) {
                $query->where('fr.status', $financeStatus);
            }

            $events = $query->select([
                'events.id as event_id',
                'events.event_name as name',
                'events.description',
                'events.location',
                'events.start_date',
                'events.end_date',
                'events.overall_status as status',
                'events.ev_status',
                'events.post_event_form_status',
                'events.created_at',
                // Include finance report data
                'fr.total_budget',
                'fr.total_expenses',
                'fr.total_income',
                'fr.net_amount',
                'fr.status as report_status',
                'fr.admin_remarks',
                'fr.submitted_at',
                'fr.deadline_at as finance_report_deadline'
            ])
            ->orderBy('events.start_date', 'desc')
            ->get();

            // Add attendee count and rating for each event, and update ev_status
            foreach ($events as $event) {
                // Update ev_status based on business rules
                $newEvStatus = null;
                $today = now()->startOfDay();
                $startDate = \Carbon\Carbon::parse($event->start_date)->startOfDay();
                $endDate = \Carbon\Carbon::parse($event->end_date)->endOfDay();
                
                // If overall_status is Cancelled, set ev_status to cancelled
                if (strtolower($event->status) === 'cancelled') {
                    $newEvStatus = 'cancelled';
                }
                // If current date is after end_date, set to completed
                elseif ($today->greaterThan($endDate)) {
                    $newEvStatus = 'completed';
                }
                // If current date is between start_date and end_date (inclusive), set to ongoing
                elseif ($today->greaterThanOrEqualTo($startDate) && $today->lessThanOrEqualTo($endDate)) {
                    $newEvStatus = 'ongoing';
                }
                // Otherwise, keep it as pending (upcoming event)
                else {
                    $newEvStatus = 'pending';
                }
                
                // Update ev_status in database if it has changed
                if ($newEvStatus !== $event->ev_status) {
                    DB::table('events')
                        ->where('id', $event->event_id)
                        ->update(['ev_status' => $newEvStatus]);
                    $event->ev_status = $newEvStatus;
                }
                
                $event->attendee_count = DB::table('event_attendees')
                    ->where('event_id', $event->event_id)
                    ->whereNotNull('checked_in_at')
                    ->count();
                
                $ratingData = DB::table('event_ratings')
                    ->where('event_id', $event->event_id)
                    ->selectRaw('AVG(rating) as avg_rating, COUNT(*) as rating_count')
                    ->first();
                
                $event->avg_rating = $ratingData->avg_rating ? round($ratingData->avg_rating, 1) : null;
                $event->rating_count = $ratingData->rating_count ?? 0;
                
                // Check if finance report is delayed
                $event->is_finance_delayed = false;
                $event->finance_report_status = $event->report_status ?? 'pending';
                if ($event->finance_report_status === 'pending' && $event->finance_report_deadline) {
                    if (now()->greaterThan($event->finance_report_deadline)) {
                        $event->is_finance_delayed = true;
                        // Update status to delayed in event_finance_reports
                        DB::table('event_finance_reports')
                            ->where('event_id', $event->event_id)
                            ->update(['status' => 'delayed']);
                        $event->finance_report_status = 'delayed';
                    }
                }
            }

            Log::info('ApprovedEventsController: Query result', [
                'events_count' => $events->count(),
                'orgs_id_used' => $orgsId
            ]);

            return response()->json([
                'success' => true,
                'events' => $events
            ]);

        } catch (\Exception $e) {
            Log::error('Error fetching approved events: ' . $e->getMessage(), [
                'exception' => $e->getTraceAsString()
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Failed to load events'
            ], 500);
        }
    }

    /**
     * Get event details with attendees and ratings
     */
    public function show($eventId)
    {
        try {
            $orgsId = session('orgs_id');
            
            if (!$orgsId) {
                return response()->json([
                    'success' => false,
                    'message' => 'Organization not found'
                ], 403);
            }

            // Get event details (new events table schema)
            $event = DB::table('events')
                ->where('id', $eventId)
                ->where('orgs_id', $orgsId)
                ->select([
                    'id as event_id',
                    'event_name as name',
                    'description',
                    'location',
                    'start_date',
                    'end_date',
                    'is_sdg_aligned as sdg_aligned',
                    'selected_sdgs',
                    'letter_of_intent',
                    'letter_for_venue',
                    'letter_for_participation',
                    'outside_event_form',
                    'recommending_approval',
                    'other_documents',
                    'overall_status as status',
                    'ev_status',
                    'post_event_form_status',
                    'created_at'
                ])
                ->first();

            if (!$event) {
                return response()->json([
                    'success' => false,
                    'message' => 'Event not found'
                ], 404);
            }

            // Get attendees
            $attendees = DB::table('event_attendees')
                ->where('event_id', $eventId)
                ->orderBy('checked_in_at', 'desc')
                ->get();

            // Get ratings with feedback
            $ratings = DB::table('event_ratings as r')
                ->join('event_attendees as a', 'r.attendee_id', '=', 'a.id')
                ->where('r.event_id', $eventId)
                ->select([
                    'r.*',
                    'a.full_name as attendee_name',
                    'a.attendee_type'
                ])
                ->orderBy('r.created_at', 'desc')
                ->get();

            // Calculate stats
            $totalAttendees = $attendees->whereNotNull('checked_in_at')->count();
            $memberCount = $attendees->where('attendee_type', 'member')->whereNotNull('checked_in_at')->count();
            $guestCount = $attendees->where('attendee_type', 'guest')->whereNotNull('checked_in_at')->count();
            
            $avgRating = $ratings->avg('rating');
            $ratingDistribution = [
                5 => $ratings->where('rating', 5)->count(),
                4 => $ratings->where('rating', 4)->count(),
                3 => $ratings->where('rating', 3)->count(),
                2 => $ratings->where('rating', 2)->count(),
                1 => $ratings->where('rating', 1)->count(),
            ];

            // Generate QR code URL for attendance
            $qrUrl = url("/event-attendance/{$eventId}");

            return response()->json([
                'success' => true,
                'event' => $event,
                'attendees' => $attendees,
                'ratings' => $ratings,
                'stats' => [
                    'total_attendees' => $totalAttendees,
                    'member_count' => $memberCount,
                    'guest_count' => $guestCount,
                    'avg_rating' => $avgRating ? round($avgRating, 1) : null,
                    'total_ratings' => $ratings->count(),
                    'rating_distribution' => $ratingDistribution
                ],
                'qr_url' => $qrUrl
            ]);

        } catch (\Exception $e) {
            Log::error('Error fetching event details: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to load event details'
            ], 500);
        }
    }

    /**
     * Generate QR code for event attendance
     */
    public function generateQrCode($eventId)
    {
        try {
            $orgsId = session('orgs_id');
            
            // Verify event belongs to organization (using events table)
            $event = DB::table('events')
                ->where('id', $eventId)
                ->where('orgs_id', $orgsId)
                ->first();

            if (!$event) {
                return response()->json([
                    'success' => false,
                    'message' => 'Event not found'
                ], 404);
            }

            // Generate QR code as base64
            $qrUrl = url("/event-attendance/{$eventId}");
            $qrCode = base64_encode(QrCode::format('png')->size(300)->generate($qrUrl));

            return response()->json([
                'success' => true,
                'qr_code' => 'data:image/png;base64,' . $qrCode,
                'qr_url' => $qrUrl
            ]);

        } catch (\Exception $e) {
            Log::error('Error generating QR code: ' . $e->getMessage());
            // Return a fallback QR code URL for JS generation
            return response()->json([
                'success' => true,
                'qr_url' => url("/event-attendance/{$eventId}"),
                'use_js_qr' => true
            ]);
        }
    }

    /**
     * Show attendance registration form (public page)
     */
    public function attendanceForm($eventId)
    {
        $event = DB::table('events')
            ->where('id', $eventId)
            ->whereIn('overall_status', ['approved', 'pending'])
            ->select([
                'id as event_id',
                'event_name as name',
                'description',
                'location',
                'start_date',
                'end_date'
            ])
            ->first();

        if (!$event) {
            abort(404, 'Event not found or not accepting attendance');
        }

        // Get organization info
        $organization = DB::table('events')
            ->join('organization_applications as o', 'events.orgs_id', '=', 'o.orgsync_organization_id')
            ->where('events.id', $eventId)
            ->select(['o.organization_name', 'o.logo_path'])
            ->first();

        return view('events.attendance-form', compact('event', 'organization'));
    }

    /**
     * Record attendance (public endpoint)
     */
    public function recordAttendance(Request $request, $eventId)
    {
        try {
            $validated = $request->validate([
                'attendee_type' => 'required|in:member,guest',
                'full_name' => 'required|string|max:255',
                'email' => 'nullable|email|max:255',
                'contact_number' => 'nullable|string|size:11|regex:/^[0-9]{11}$/',
                'student_id' => 'nullable|string|size:7|regex:/^[0-9]{7}$/',
                'organization_name' => 'nullable|string|max:255',
                'affiliation' => 'nullable|string|max:255',
            ]);

            // Verify event exists and is active
            $event = DB::table('events')
                ->where('id', $eventId)
                ->whereIn('overall_status', ['approved', 'pending'])
                ->first();

            if (!$event) {
                return response()->json([
                    'success' => false,
                    'message' => 'Event not found or not accepting attendance'
                ], 404);
            }

            // Check for duplicate attendance
            $existing = DB::table('event_attendees')
                ->where('event_id', $eventId)
                ->where('full_name', $validated['full_name'])
                ->where(function ($q) use ($validated) {
                    if (!empty($validated['email'])) {
                        $q->orWhere('email', $validated['email']);
                    }
                    if (!empty($validated['student_id'])) {
                        $q->orWhere('student_id', $validated['student_id']);
                    }
                })
                ->first();

            if ($existing) {
                return response()->json([
                    'success' => false,
                    'message' => 'You have already registered for this event',
                    'attendee_id' => $existing->id
                ], 400);
            }

            // Generate unique QR token
            $qrToken = Str::uuid()->toString();

            // Insert attendance record
            $attendeeId = DB::table('event_attendees')->insertGetId([
                'event_id' => $eventId,
                'attendee_type' => $validated['attendee_type'],
                'full_name' => $validated['full_name'],
                'email' => $validated['email'] ?? null,
                'contact_number' => $validated['contact_number'] ?? null,
                'student_id' => $validated['student_id'] ?? null,
                'organization_name' => $validated['organization_name'] ?? null,
                'affiliation' => $validated['affiliation'] ?? null,
                'checked_in_at' => now(),
                'qr_token' => $qrToken,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Attendance recorded successfully!',
                'attendee_id' => $attendeeId,
                'show_rating' => true // Prompt to rate after attendance
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Error recording attendance: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to record attendance'
            ], 500);
        }
    }

    /**
     * Submit event rating (public endpoint)
     */
    public function submitRating(Request $request, $eventId)
    {
        try {
            $validated = $request->validate([
                'attendee_id' => 'required|integer',
                'rating' => 'required|integer|min:1|max:5',
                'feedback' => 'nullable|string|max:1000',
            ]);

            // Verify attendee exists for this event
            $attendee = DB::table('event_attendees')
                ->where('id', $validated['attendee_id'])
                ->where('event_id', $eventId)
                ->first();

            if (!$attendee) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid attendee'
                ], 400);
            }

            // Check for existing rating
            $existingRating = DB::table('event_ratings')
                ->where('event_id', $eventId)
                ->where('attendee_id', $validated['attendee_id'])
                ->first();

            if ($existingRating) {
                return response()->json([
                    'success' => false,
                    'message' => 'You have already rated this event'
                ], 400);
            }

            // Insert rating
            DB::table('event_ratings')->insert([
                'event_id' => $eventId,
                'attendee_id' => $validated['attendee_id'],
                'rating' => $validated['rating'],
                'feedback' => $validated['feedback'] ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Thank you for your feedback!'
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Error submitting rating: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to submit rating'
            ], 500);
        }
    }

    /**
     * Mark event as completed and set finance deadline
     */
    public function completeEvent($eventId)
    {
        try {
            $orgsId = session('orgs_id');
            
            $event = DB::table('events')
                ->where('id', $eventId)
                ->where('orgs_id', $orgsId)
                ->select(['id as event_id', 'end_date'])
                ->first();

            if (!$event) {
                return response()->json([
                    'success' => false,
                    'message' => 'Event not found'
                ], 404);
            }

            // Set finance report deadline (2 days after event end)
            $deadline = \Carbon\Carbon::parse($event->end_date)->addDays(2);

            // Update event status
            DB::table('events')
                ->where('id', $eventId)
                ->update([
                    'overall_status' => 'approved',
                    'updated_at' => now()
                ]);
            
            // Create finance report entry with deadline if not exists
            $existingReport = DB::table('event_finance_reports')
                ->where('event_id', $eventId)
                ->first();
            
            if (!$existingReport) {
                DB::table('event_finance_reports')->insert([
                    'event_id' => $eventId,
                    'orgs_id' => $orgsId,
                    'status' => 'pending',
                    'deadline_at' => $deadline,
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Event marked as completed. Finance report due by ' . $deadline->format('M d, Y'),
                'deadline' => $deadline->toIso8601String()
            ]);

        } catch (\Exception $e) {
            Log::error('Error completing event: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to complete event'
            ], 500);
        }
    }

    /**
     * Submit finance report for event
     */
    public function submitFinanceReport(Request $request, $eventId)
    {
        try {
            $orgsId = session('orgs_id');
            
            $validated = $request->validate([
                'expense_particulars' => 'required|array|min:1',
                'expense_particulars.*' => 'required|string',
                'expense_or_number' => 'required|array|min:1',
                'expense_or_number.*' => 'required|string',
                'expense_date' => 'required|array|min:1',
                'expense_date.*' => 'required|date',
                'expense_amount' => 'required|array|min:1',
                'expense_amount.*' => 'required|numeric|min:0',
                
                'income_particulars' => 'required|array|min:1',
                'income_particulars.*' => 'required|string',
                'income_quantity' => 'required|array|min:1',
                'income_quantity.*' => 'required|numeric|min:0',
                'income_net_profit' => 'required|array|min:1',
                'income_net_profit.*' => 'required|numeric|min:0',
                'income_total' => 'required|array|min:1',
                'income_total.*' => 'required|numeric|min:0',
                
                'sponsor_name' => 'nullable|array',
                'sponsor_name.*' => 'nullable|string',
                'sponsor_amount' => 'nullable|array',
                'sponsor_amount.*' => 'nullable|numeric|min:0',
                
                'receipt_documents' => 'required|array|min:1',
                'receipt_documents.*' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
            ]);

            // Verify event belongs to organization
            $event = DB::table('events')
                ->where('id', $eventId)
                ->where('orgs_id', $orgsId)
                ->select(['id as event_id', 'event_name'])
                ->first();
            
            if (!$event) {
                return response()->json([
                    'success' => false,
                    'message' => 'Event not found'
                ], 404);
            }

            // Build expense items array
            $expenseItems = [];
            $totalExpenses = 0;
            foreach ($validated['expense_particulars'] as $index => $particular) {
                $amount = $validated['expense_amount'][$index];
                $expenseItems[] = [
                    'particulars' => $particular,
                    'or_number' => $validated['expense_or_number'][$index],
                    'date' => $validated['expense_date'][$index],
                    'amount' => $amount
                ];
                $totalExpenses += $amount;
            }

            // Build income items array
            $incomeItems = [];
            $totalIncome = 0;
            foreach ($validated['income_particulars'] as $index => $particular) {
                $total = $validated['income_total'][$index];
                $incomeItems[] = [
                    'particulars' => $particular,
                    'quantity' => $validated['income_quantity'][$index],
                    'net_profit' => $validated['income_net_profit'][$index],
                    'total_amount' => $total
                ];
                $totalIncome += $total;
            }

            // Build sponsor items array
            $sponsorItems = [];
            $totalSponsors = 0;
            if (!empty($validated['sponsor_name'])) {
                foreach ($validated['sponsor_name'] as $index => $name) {
                    if (!empty($name)) {
                        $amount = $validated['sponsor_amount'][$index] ?? 0;
                        $sponsorItems[] = [
                            'sponsor_name' => $name,
                            'amount' => $amount
                        ];
                        $totalSponsors += $amount;
                    }
                }
            }

            // Handle receipt documents upload
            $receiptPaths = [];
            if ($request->hasFile('receipt_documents')) {
                foreach ($request->file('receipt_documents') as $file) {
                    $path = $file->store('finance_receipts', 'public');
                    $receiptPaths[] = $path;
                }
            }

            // Get existing finance report for deadline info
            $existingFinanceReport = DB::table('event_finance_reports')
                ->where('event_id', $eventId)
                ->first();

            // Check if report is delayed
            $financeDeadline = $existingFinanceReport->deadline_at ?? null;
            $isDelayed = $financeDeadline && now()->greaterThan($financeDeadline);

            // Calculate totals
            $grandIncome = $totalIncome + $totalSponsors;
            $netAmount = $grandIncome - $totalExpenses;

            $reportData = [
                'total_budget' => $grandIncome,
                'total_expenses' => $totalExpenses,
                'total_income' => $totalIncome,
                'net_amount' => $netAmount,
                'expense_items' => json_encode($expenseItems),
                'income_items' => json_encode($incomeItems),
                'sponsor_items' => json_encode($sponsorItems),
                'receipt_documents' => json_encode($receiptPaths),
                'status' => 'submitted',
                'submitted_at' => now(),
                'updated_at' => now(),
            ];

            if ($existingFinanceReport) {
                DB::table('event_finance_reports')
                    ->where('event_id', $eventId)
                    ->update($reportData);
            } else {
                $reportData['event_id'] = $eventId;
                $reportData['orgs_id'] = $orgsId;
                $reportData['deadline_at'] = $financeDeadline;
                $reportData['created_at'] = now();
                DB::table('event_finance_reports')->insert($reportData);
            }

            return response()->json([
                'success' => true,
                'message' => 'Finance report submitted successfully!' . ($isDelayed ? ' (Note: Report was submitted after the deadline)' : '')
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Please fill in all required fields',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Error submitting finance report: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to submit finance report: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get finance report for event
     */
    public function getFinanceReport($eventId)
    {
        try {
            $orgsId = session('orgs_id');
            
            // Get event name
            $event = DB::table('events')
                ->where('id', $eventId)
                ->where('orgs_id', $orgsId)
                ->select(['event_name'])
                ->first();
            
            $report = DB::table('event_finance_reports')
                ->where('event_id', $eventId)
                ->where('orgs_id', $orgsId)
                ->first();

            if ($report) {
                // Decode old structure (backward compatibility)
                $report->expense_breakdown = json_decode($report->expense_breakdown);
                $report->income_breakdown = json_decode($report->income_breakdown);
                
                // Decode new structure
                $report->expense_items = json_decode($report->expense_items);
                $report->income_items = json_decode($report->income_items);
                $report->sponsor_items = json_decode($report->sponsor_items);
                $report->receipt_documents = json_decode($report->receipt_documents);
            }

            return response()->json([
                'success' => true,
                'report' => $report,
                'event_name' => $event ? $event->event_name : null
            ]);

        } catch (\Exception $e) {
            Log::error('Error fetching finance report: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to load finance report: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get events requiring finance reports (for Finance section)
     */
    public function getEventsRequiringFinanceReports()
    {
        try {
            $orgsId = session('orgs_id');
            
            if (!$orgsId) {
                return response()->json([
                    'success' => false,
                    'message' => 'Organization not found'
                ], 403);
            }

            $events = DB::table('events')
                ->leftJoin('event_finance_reports as fr', 'events.id', '=', 'fr.event_id')
                ->where('events.orgs_id', $orgsId)
                ->where('events.overall_status', 'approved')
                ->where(function($q) {
                    $q->whereNull('fr.status')
                      ->orWhereIn('fr.status', ['pending', 'delayed', 'rejected']);
                })
                ->select([
                    'events.id as event_id',
                    'events.event_name as name',
                    'events.end_date',
                    'fr.status as finance_report_status',
                    'fr.deadline_at as finance_report_deadline',
                    'fr.status as report_status',
                    'fr.admin_remarks'
                ])
                ->orderBy('fr.deadline_at', 'asc')
                ->get();

            // Check for delayed reports
            foreach ($events as $event) {
                $event->finance_report_status = $event->finance_report_status ?? 'pending';
                if ($event->finance_report_status === 'pending' && $event->finance_report_deadline) {
                    if (now()->greaterThan($event->finance_report_deadline)) {
                        $event->finance_report_status = 'delayed';
                        DB::table('event_finance_reports')
                            ->where('event_id', $event->event_id)
                            ->update(['status' => 'delayed']);
                    }
                }
            }

            return response()->json([
                'success' => true,
                'events' => $events
            ]);

        } catch (\Exception $e) {
            Log::error('Error fetching events requiring finance reports: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to load events'
            ], 500);
        }
    }

    /**
     * Submit post-event awards information
     */
    public function submitAwards(Request $request, $eventId)
    {
        try {
            $orgsId = session('orgs_id');
            
            if (!$orgsId && auth()->check()) {
                $orgsId = auth()->user()->orgs_id;
            }
            
            if (!$orgsId) {
                return response()->json([
                    'success' => false,
                    'message' => 'Organization not found'
                ], 403);
            }

            // Verify event belongs to organization and is completed
            $event = DB::table('events')
                ->where('event_id', $eventId)
                ->where('orgs_id', $orgsId)
                ->where('ev_status', 'completed')
                ->first();

            if (!$event) {
                return response()->json([
                    'success' => false,
                    'message' => 'Event not found or not completed'
                ], 404);
            }

            // Validate awards data
            $validated = $request->validate([
                'awards' => 'required|array|min:1',
                'awards.*.award_title' => 'required|string|max:255',
                'awards.*.award_category' => 'nullable|string|max:255',
                'awards.*.awarding_body' => 'nullable|string|max:255',
                'awards.*.award_date' => 'nullable|date',
                'awards.*.description' => 'nullable|string',
                'awards.*.certificate' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120'
            ]);

            // Process each award
            foreach ($validated['awards'] as $index => $awardData) {
                $certificatePath = null;

                // Handle certificate upload if provided
                if ($request->hasFile("awards.{$index}.certificate")) {
                    $file = $request->file("awards.{$index}.certificate");
                    $filename = time() . '_' . $index . '_' . $file->getClientOriginalName();
                    $certificatePath = $file->storeAs('awards_certificates', $filename, 'public');
                }

                // Insert award record
                DB::table('event_awards')->insert([
                    'event_id' => $eventId,
                    'orgs_id' => $orgsId,
                    'award_title' => $awardData['award_title'],
                    'award_category' => $awardData['award_category'] ?? null,
                    'awarding_body' => $awardData['awarding_body'] ?? null,
                    'award_date' => $awardData['award_date'] ?? null,
                    'description' => $awardData['description'] ?? null,
                    'certificate_path' => $certificatePath,
                    'status' => 'submitted',
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
            }

            // Update event post_event_form_status to completed
            DB::table('events')
                ->where('event_id', $eventId)
                ->update(['post_event_form_status' => 'completed']);

            return response()->json([
                'success' => true,
                'message' => 'Awards submitted successfully'
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Error submitting awards: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to submit awards: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Skip the post-event awards form
     */
    public function skipAwards(Request $request, $eventId)
    {
        try {
            $orgsId = session('orgs_id');
            
            if (!$orgsId && auth()->check()) {
                $orgsId = auth()->user()->orgs_id;
            }
            
            if (!$orgsId) {
                return response()->json([
                    'success' => false,
                    'message' => 'Organization not found'
                ], 403);
            }

            // Verify event belongs to organization and is completed
            $event = DB::table('events')
                ->where('event_id', $eventId)
                ->where('orgs_id', $orgsId)
                ->where('ev_status', 'completed')
                ->first();

            if (!$event) {
                return response()->json([
                    'success' => false,
                    'message' => 'Event not found or not completed'
                ], 404);
            }

            // Insert a record indicating no awards
            DB::table('event_awards')->insert([
                'event_id' => $eventId,
                'orgs_id' => $orgsId,
                'award_title' => 'No awards received',
                'status' => 'no_awards',
                'created_at' => now(),
                'updated_at' => now()
            ]);

            // Update event post_event_form_status to skipped
            DB::table('events')
                ->where('event_id', $eventId)
                ->update(['post_event_form_status' => 'skipped']);

            return response()->json([
                'success' => true,
                'message' => 'Awards form skipped'
            ]);

        } catch (\Exception $e) {
            Log::error('Error skipping awards form: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to skip awards form'
            ], 500);
        }
    }

    /**
     * Get awards for an event
     */
    public function getAwards($eventId)
    {
        try {
            $orgsId = session('orgs_id');
            
            if (!$orgsId && auth()->check()) {
                $orgsId = auth()->user()->orgs_id;
            }
            
            if (!$orgsId) {
                return response()->json([
                    'success' => false,
                    'message' => 'Organization not found'
                ], 403);
            }

            // Verify event belongs to organization
            $event = DB::table('events')
                ->where('event_id', $eventId)
                ->where('orgs_id', $orgsId)
                ->first();

            if (!$event) {
                return response()->json([
                    'success' => false,
                    'message' => 'Event not found'
                ], 404);
            }

            // Get awards for the event
            $awards = DB::table('event_awards')
                ->where('event_id', $eventId)
                ->where('orgs_id', $orgsId)
                ->orderBy('created_at', 'desc')
                ->get();

            return response()->json([
                'success' => true,
                'awards' => $awards
            ]);

        } catch (\Exception $e) {
            Log::error('Error fetching awards: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch awards'
            ], 500);
        }
    }
}
