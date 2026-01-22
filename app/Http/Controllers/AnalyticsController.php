<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
// use Barryvdh\DomPDF\Facade\Pdf; // Uncomment when DomPDF is installed

class AnalyticsController extends Controller
{
    public function index(Request $request)
    {
        $userRole = session('user_role', 'sas');
        $userId = session('user_id');
        $organizationId = session('organization_id');
        
        // Get filter parameters
        $semester = $request->get('semester', '1');
        $schoolYear = $request->get('school_year', date('Y'));
        $collegeFilter = $request->get('college', '');
        
        // Calculate date range based on semester and school year
        $dateRange = $this->getDateRangeForSemester($semester, $schoolYear);
        
        // Determine which organizations to filter by based on role
        $allowedOrgs = $this->getAllowedOrganizations($userRole, $userId, $organizationId, $collegeFilter);
        
        // Get all organizations from events table (since organization_details might be empty)
        $organizationsQuery = DB::table('events')
            ->select('orgs_id')
            ->whereNotNull('orgs_id')
            ->distinct();
        
        // Apply role-based filtering
        if ($allowedOrgs !== null) {
            $organizationsQuery->whereIn('orgs_id', $allowedOrgs);
        }
        
        $organizations = $organizationsQuery->get();
        
        // 1. SDG-Aligned Events Overview
        $sdgData = $this->getSDGAlignedEvents($dateRange, $allowedOrgs);
        
        // 2. Event Performance Metrics
        $eventPerformance = $this->getEventPerformance($dateRange, $allowedOrgs);
        
        // 3. Financial Reporting Efficiency
        $financialEfficiency = $this->getFinancialReportingEfficiency($dateRange, $allowedOrgs);
        
        // 4. Finance Overview
        $financeOverview = $this->getFinanceOverview($dateRange, $allowedOrgs);
        
        // 5. Event Finance KPIs
        $eventFinanceKPIs = $this->getEventFinanceKPIs($dateRange, $allowedOrgs);
        
        // Get available school years
        $schoolYears = $this->getAvailableSchoolYears();
        
        return view('analytics.dashboard', compact(
            'organizations',
            'sdgData',
            'eventPerformance',
            'financialEfficiency',
            'financeOverview',
            'eventFinanceKPIs',
            'semester',
            'schoolYear',
            'schoolYears',
            'userRole'
        ));
    }
    
    private function getAllowedOrganizations($userRole, $userId, $organizationId, $collegeFilter = '')
    {
        $role = strtolower($userRole);
        
        // If explicit college filter is provided, use it (for dashboard embedding)
        if (!empty($collegeFilter)) {
            $orgs = DB::table('organization_details')
                ->where('orgs_college', $collegeFilter)
                ->where('orgs_type', 'Departmental')
                ->pluck('orgs_id')
                ->toArray();
            return !empty($orgs) ? $orgs : ['NONE'];
        }
        
        // Campus Director and SAS: see all organizations
        if (in_array($role, ['director', 'campus_director', 'sas', 'sas_admin'])) {
            return null; // null means no filtering (all orgs)
        }
        
        // Student Organization: only see their own
        if (in_array($role, ['organization', 'organization_full', 'organization_limited'])) {
            return [$organizationId];
        }
        
        // Adviser: only see orgs they're connected to via organization_applications
        if (in_array($role, ['adviser'])) {
            $username = session('username');
            $userEmail = session('user_email');
            $completeName = session('complete_name');
            
            // Get orgs where this user is the adviser (via username, email, or name)
            $orgs = DB::table('organization_applications')
                ->where(function($q) use ($username, $userEmail, $completeName) {
                    $q->where('adviser_username', $username)
                      ->orWhere('adviser_email', $userEmail)
                      ->orWhere('adviser_name', $completeName);
                })
                ->whereNotNull('orgsync_organization_id')
                ->pluck('orgsync_organization_id')
                ->toArray();
            return !empty($orgs) ? $orgs : ['NONE']; // Return dummy value if no assignments
        }
        
        // College Dean: only see orgs in their college
        if (in_array($role, ['dean', 'college_dean'])) {
            $userDepartment = DB::table('users')
                ->where('user_id', $userId)
                ->value('department');
            
            if ($userDepartment) {
                $orgs = DB::table('organization_details')
                    ->where('orgs_college', $userDepartment)
                    ->where('orgs_type', 'Departmental')
                    ->pluck('orgs_id')
                    ->toArray();
                return !empty($orgs) ? $orgs : ['NONE'];
            }
            return ['NONE'];
        }
        
        return null; // Default: no filtering
    }
    
    private function getDateRangeForSemester($semester, $schoolYear)
    {
        // Show all data from 2025 onwards (includes all events)
        $startDate = Carbon::create(2025, 1, 1)->startOfDay();
        $endDate = Carbon::create(2027, 12, 31)->endOfDay();
        
        return ['start' => $startDate, 'end' => $endDate];
    }
    
    private function getSDGAlignedEvents($dateRange, $allowedOrgs = null)
    {
        $query = DB::table('events')
            ->leftJoin('organizations', 'events.orgs_id', '=', 'organizations.orgs_id')
            ->whereBetween('events.start_date', [$dateRange['start'], $dateRange['end']])
            ->where('events.is_sdg_aligned', 1);
        
        // Apply organization filtering if specified
        if ($allowedOrgs !== null) {
            $query->whereIn('events.orgs_id', $allowedOrgs);
        }
        
        $events = $query->select(
                'events.orgs_id',
                DB::raw('COALESCE(organizations.orgs_displayed_name, events.orgs_id) as orgs_name'),
                'events.selected_sdgs',
                DB::raw('COUNT(*) as total_sdg_events')
            )
            ->groupBy('events.orgs_id', 'organizations.orgs_displayed_name', 'events.selected_sdgs')
            ->get();
        
        // Process SDG breakdown
        $orgSDGBreakdown = [];
        foreach ($events as $event) {
            $orgsId = $event->orgs_id;
            if (!isset($orgSDGBreakdown[$orgsId])) {
                $orgSDGBreakdown[$orgsId] = [
                    'orgs_name' => $event->orgs_name,
                    'total_events' => 0,
                    'sdgs' => array_fill(1, 17, 0)
                ];
            }
            
            $sdgs = json_decode($event->selected_sdgs, true) ?? [];
            foreach ($sdgs as $sdg) {
                if (is_numeric($sdg) && $sdg >= 1 && $sdg <= 17) {
                    $orgSDGBreakdown[$orgsId]['sdgs'][$sdg]++;
                    $orgSDGBreakdown[$orgsId]['total_events']++;
                }
            }
        }
        
        // Sort by total events
        uasort($orgSDGBreakdown, function($a, $b) {
            return $b['total_events'] <=> $a['total_events'];
        });
        
        return $orgSDGBreakdown;
    }
    
    private function getEventPerformance($dateRange, $allowedOrgs = null)
    {
        $query = DB::table('events')
            ->leftJoin('organizations', 'events.orgs_id', '=', 'organizations.orgs_id')
            ->leftJoin('event_attendees', 'events.id', '=', 'event_attendees.event_id')
            ->leftJoin('event_ratings', 'events.id', '=', 'event_ratings.event_id')
            ->leftJoin('event_awards', 'events.id', '=', 'event_awards.event_id')
            ->whereBetween('events.start_date', [$dateRange['start'], $dateRange['end']]);
        
        // Apply organization filtering if specified
        if ($allowedOrgs !== null) {
            $query->whereIn('events.orgs_id', $allowedOrgs);
        }
        
        $performance = $query->select(
                'events.orgs_id',
                DB::raw('COALESCE(organizations.orgs_displayed_name, events.orgs_id) as orgs_name'),
                DB::raw('COUNT(DISTINCT events.id) as total_events'),
                DB::raw('COUNT(DISTINCT event_attendees.id) as total_attendees'),
                DB::raw('COALESCE(AVG(event_ratings.rating), 0) as avg_rating'),
                DB::raw('COUNT(DISTINCT event_awards.id) as total_awards')
            )
            ->groupBy('events.orgs_id', 'organizations.orgs_displayed_name')
            ->orderByDesc('total_events')
            ->get();
        
        return $performance;
    }
    
    private function getFinancialReportingEfficiency($dateRange, $allowedOrgs = null)
    {
        $query = DB::table('event_finance_reports')
            ->join('events', 'event_finance_reports.event_id', '=', 'events.id')
            ->leftJoin('organizations', 'event_finance_reports.orgs_id', '=', 'organizations.orgs_id')
            ->whereBetween('events.end_date', [$dateRange['start'], $dateRange['end']]);
        
        // Apply organization filtering if specified
        if ($allowedOrgs !== null) {
            $query->whereIn('event_finance_reports.orgs_id', $allowedOrgs);
        }
        
        $efficiency = $query->select(
                'event_finance_reports.orgs_id',
                DB::raw('COALESCE(organizations.orgs_displayed_name, event_finance_reports.orgs_id) as orgs_name'),
                DB::raw('COUNT(*) as total_reports'),
                DB::raw('SUM(CASE WHEN event_finance_reports.status = "completed" THEN 1 ELSE 0 END) as submitted_reports'),
                DB::raw('SUM(CASE WHEN DATEDIFF(event_finance_reports.submitted_at, events.end_date) <= 7 THEN 1 ELSE 0 END) as on_time_reports')
            )
            ->groupBy('event_finance_reports.orgs_id', 'organizations.orgs_displayed_name')
            ->get();
        
        // Calculate efficiency percentage
        foreach ($efficiency as $org) {
            $org->efficiency_rate = $org->total_reports > 0 
                ? round(($org->on_time_reports / $org->total_reports) * 100, 2)
                : 0;
        }
        
        return $efficiency->sortByDesc('efficiency_rate');
    }
    
    private function getFinanceOverview($dateRange, $allowedOrgs = null)
    {
        // Get data from event finance reports
        $eventFinanceQuery = DB::table('event_finance_reports as fr')
            ->join('events as e', 'fr.event_id', '=', 'e.id')
            ->leftJoin('organizations as o', 'fr.orgs_id', '=', 'o.orgs_id')
            ->whereBetween('e.end_date', [$dateRange['start'], $dateRange['end']]);
        
        if ($allowedOrgs !== null) {
            $eventFinanceQuery->whereIn('fr.orgs_id', $allowedOrgs);
        }
        
        $eventFinanceData = $eventFinanceQuery->select(
                'fr.orgs_id',
                DB::raw('COALESCE(o.orgs_displayed_name, fr.orgs_id) as orgs_name'),
                DB::raw('SUM(fr.total_income) as total_income'),
                DB::raw('SUM(fr.total_expenses) as total_expenses'),
                DB::raw('SUM(fr.net_amount) as net_profit'),
                DB::raw('SUM(fr.total_budget) as total_budget'),
                DB::raw('COUNT(fr.id) as event_report_count')
            )
            ->groupBy('fr.orgs_id', 'o.orgs_displayed_name')
            ->get();
        
        // Convert to collection of objects sorted by net profit
        $result = $eventFinanceData->map(function($item) {
            return (object)[
                'orgs_id' => $item->orgs_id,
                'orgs_name' => $item->orgs_name,
                'total_income' => (float)$item->total_income,
                'total_expenses' => (float)$item->total_expenses,
                'net_profit' => (float)$item->net_profit,
                'event_income' => (float)$item->total_income,
                'event_expenses' => (float)$item->total_expenses,
                'event_net' => (float)$item->net_profit,
                'total_budget' => (float)$item->total_budget,
                'event_report_count' => (int)$item->event_report_count
            ];
        })->sortByDesc('net_profit')->values();
        
        return $result;
    }
    
    /**
     * Get event finance KPIs for analytics dashboard
     */
    private function getEventFinanceKPIs($dateRange, $allowedOrgs = null)
    {
        $query = DB::table('event_finance_reports as fr')
            ->join('events as e', 'fr.event_id', '=', 'e.id')
            ->whereBetween('e.end_date', [$dateRange['start'], $dateRange['end']]);
        
        if ($allowedOrgs !== null) {
            $query->whereIn('fr.orgs_id', $allowedOrgs);
        }
        
        $kpis = $query->select([
            DB::raw('COUNT(*) as total_reports'),
            DB::raw('SUM(CASE WHEN fr.status = "completed" THEN 1 ELSE 0 END) as approved_reports'),
            DB::raw('SUM(CASE WHEN fr.status = "pending" THEN 1 ELSE 0 END) as pending_reports'),
            DB::raw('SUM(CASE WHEN fr.status = "submitted" THEN 1 ELSE 0 END) as submitted_reports'),
            DB::raw('SUM(CASE WHEN fr.status = "rejected" THEN 1 ELSE 0 END) as rejected_reports'),
            DB::raw('SUM(CASE WHEN fr.status = "delayed" THEN 1 ELSE 0 END) as delayed_reports'),
            DB::raw('SUM(fr.total_budget) as total_budget'),
            DB::raw('SUM(fr.total_expenses) as total_expenses'),
            DB::raw('SUM(fr.total_income) as total_income'),
            DB::raw('SUM(fr.net_amount) as net_amount'),
            DB::raw('AVG(CASE WHEN fr.total_budget > 0 THEN (fr.total_expenses / fr.total_budget) * 100 ELSE NULL END) as avg_budget_utilization')
        ])->first();
        
        return $kpis;
    }
    
    private function getAvailableSchoolYears()
    {
        $currentYear = date('Y');
        $years = [];
        for ($i = $currentYear - 5; $i <= $currentYear + 1; $i++) {
            $years[] = $i;
        }
        return $years;
    }
    
    public function export(Request $request)
    {
        $format = $request->get('format', 'pdf');
        $semester = $request->get('semester', '1');
        $schoolYear = $request->get('school_year', date('Y'));
        
        $userRole = session('user_role', 'sas');
        $userId = session('user_id');
        $organizationId = session('organization_id');
        
        $dateRange = $this->getDateRangeForSemester($semester, $schoolYear);
        $allowedOrgs = $this->getAllowedOrganizations($userRole, $userId, $organizationId);
        
        $data = [
            'semester' => $semester,
            'schoolYear' => $schoolYear,
            'sdgData' => $this->getSDGAlignedEvents($dateRange, $allowedOrgs),
            'eventPerformance' => $this->getEventPerformance($dateRange, $allowedOrgs),
            'financialEfficiency' => $this->getFinancialReportingEfficiency($dateRange, $allowedOrgs),
            'financeOverview' => $this->getFinanceOverview($dateRange, $allowedOrgs),
            'eventFinanceKPIs' => $this->getEventFinanceKPIs($dateRange, $allowedOrgs),
        ];
        
        if ($format == 'pdf') {
            // Check if DomPDF is available (using string to avoid IDE warnings when package not installed)
            $pdfClass = 'Barryvdh\\DomPDF\\Facade\\Pdf';
            if (!class_exists($pdfClass)) {
                return redirect()->back()->with('error', 'PDF export requires DomPDF package. Please run: composer require barryvdh/laravel-dompdf');
            }
            $pdf = $pdfClass::loadView('analytics.export-pdf', $data);
            return $pdf->download('analytics-report-' . $schoolYear . '-sem' . $semester . '.pdf');
        } else {
            return $this->exportToCSV($data, $schoolYear, $semester);
        }
    }
    
    private function exportToCSV($data, $schoolYear, $semester)
    {
        $filename = 'analytics-report-' . $schoolYear . '-sem' . $semester . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];
        
        $callback = function() use ($data) {
            $file = fopen('php://output', 'w');
            
            // Event Performance
            fputcsv($file, ['EVENT PERFORMANCE']);
            fputcsv($file, ['Organization', 'Total Events', 'Total Attendees', 'Avg Rating']);
            foreach ($data['eventPerformance'] as $perf) {
                fputcsv($file, [
                    $perf->orgs_name,
                    $perf->total_events,
                    $perf->total_attendees,
                    number_format($perf->avg_rating, 2)
                ]);
            }
            fputcsv($file, []);
            
            // Financial Overview
            fputcsv($file, ['FINANCIAL OVERVIEW']);
            fputcsv($file, ['Organization', 'Total Income', 'Total Expenses', 'Net Profit']);
            foreach ($data['financeOverview'] as $fin) {
                fputcsv($file, [
                    $fin->orgs_name,
                    number_format($fin->total_income, 2),
                    number_format($fin->total_expenses, 2),
                    number_format($fin->net_profit, 2)
                ]);
            }
            
            fclose($file);
        };
        
        return response()->stream($callback, 200, $headers);
    }
    
    /**
     * Get organization stats for leaderboard calculation
     */
    private function getOrganizationStats($org, $dateRange, $hasEventPostReports)
    {
        $orgId = $org->orgs_id;
        
        // Awards - count from event_post_reports.awards_won
        $awards = 0;
        if ($hasEventPostReports) {
            try {
                $awards = DB::table('event_post_reports')
                    ->join('events', 'event_post_reports.event_id', '=', 'events.id')
                    ->where('event_post_reports.orgs_id', $orgId)
                    ->whereBetween('events.start_date', [$dateRange['start'], $dateRange['end']])
                    ->where('event_post_reports.awards_won', '!=', '')
                    ->whereNotNull('event_post_reports.awards_won')
                    ->count();
            } catch (\Exception $e) {
                $awards = 0;
            }
        }
        
        // Completed Events
        $events = DB::table('events')
            ->where('events.orgs_id', $orgId)
            ->whereBetween('events.start_date', [$dateRange['start'], $dateRange['end']])
            ->where('events.overall_status', 'approved')
            ->count();
        
        // SDG-aligned events
        $sdgEvents = DB::table('events')
            ->where('events.orgs_id', $orgId)
            ->whereBetween('events.start_date', [$dateRange['start'], $dateRange['end']])
            ->where('events.is_sdg_aligned', 1)
            ->count();
        
        // Late submissions from event_finance_reports table
        $lateSubmissions = DB::table('event_finance_reports')
            ->join('events', 'event_finance_reports.event_id', '=', 'events.id')
            ->where('event_finance_reports.orgs_id', $orgId)
            ->whereBetween('events.end_date', [$dateRange['start'], $dateRange['end']])
            ->whereRaw('DATEDIFF(event_finance_reports.submitted_at, events.end_date) > 7')
            ->count();
        
        // Average event rating
        $avgRating = DB::table('events')
            ->join('event_ratings', 'events.id', '=', 'event_ratings.event_id')
            ->where('events.orgs_id', $orgId)
            ->whereBetween('events.start_date', [$dateRange['start'], $dateRange['end']])
            ->avg('event_ratings.rating') ?? 0;
        
        // Finance Report KPIs from event_finance_reports table
        $financeReports = DB::table('event_finance_reports')
            ->where('orgs_id', $orgId)
            ->select([
                DB::raw('COUNT(*) as total_reports'),
                DB::raw('SUM(CASE WHEN status = "approved" THEN 1 ELSE 0 END) as approved_reports'),
                DB::raw('SUM(CASE WHEN status = "submitted" THEN 1 ELSE 0 END) as submitted_reports'),
                DB::raw('SUM(CASE WHEN status = "pending" THEN 1 ELSE 0 END) as pending_reports'),
                DB::raw('SUM(total_income) as total_income'),
                DB::raw('SUM(total_expenses) as total_expenses'),
                DB::raw('SUM(net_amount) as net_amount')
            ])
            ->first();
        
        // On-time finance report submissions (submitted within 7 days of event end)
        $onTimeFinanceReports = DB::table('event_finance_reports as efr')
            ->join('events', 'efr.event_id', '=', 'events.id')
            ->where('efr.orgs_id', $orgId)
            ->whereIn('efr.status', ['approved', 'submitted'])
            ->whereNotNull('efr.submitted_at')
            ->whereRaw('DATEDIFF(efr.submitted_at, events.end_date) <= 7')
            ->count();
        
        return [
            'orgs_id' => $orgId,
            'orgs_name' => $org->orgs_name,
            'orgs_type' => $org->orgs_type,
            'awards' => $awards,
            'events' => $events,
            'sdg_aligned_events' => $sdgEvents,
            'late_submissions' => $lateSubmissions,
            'avg_rating' => round($avgRating, 2),
            // Finance Report KPIs
            'total_finance_reports' => $financeReports->total_reports ?? 0,
            'approved_finance_reports' => $financeReports->approved_reports ?? 0,
            'on_time_finance_reports' => $onTimeFinanceReports,
            'total_income' => $financeReports->total_income ?? 0,
            'total_expenses' => $financeReports->total_expenses ?? 0,
            'net_amount' => $financeReports->net_amount ?? 0,
        ];
    }
    
    /**
     * Calculate total points for leaderboard
     */
    private function calculateTotalPoints($row)
    {
        // Points calculation:
        // - Awards: 5 points each
        // - Completed Events: 3 points each
        // - SDG-aligned Events: 5 points each (bonus)
        // - Approved Finance Reports: 3 points each
        // - On-time Finance Reports: 2 points each (bonus)
        // - Late Submissions: -2 points each (penalty)
        // - Average Rating: direct value (x1 weight)
        // - Profitable Events (net_amount > 0): +1 point per ₱10,000 net profit
        $profitBonus = $row['net_amount'] > 0 ? floor($row['net_amount'] / 10000) : 0;
        
        return ($row['awards'] * 5)
            + ($row['events'] * 3)
            + ($row['sdg_aligned_events'] * 5)
            + ($row['approved_finance_reports'] * 3)
            + ($row['on_time_finance_reports'] * 2)
            - ($row['late_submissions'] * 2)
            + $row['avg_rating']
            + $profitBonus;
    }
    
    public function leaderboard(Request $request)
    {
        $userRole = session('user_role', 'sas');
        $userId = session('user_id');
        $organizationId = session('organization_id');

        // Filters
        $semester = $request->get('semester', '1');
        $schoolYear = $request->get('school_year', date('Y'));
        $orgType = $request->get('org_type', '');

        $dateRange = $this->getDateRangeForSemester($semester, $schoolYear);

        // Get all org types for filter dropdown
        $orgTypes = DB::table('organization_details')
            ->distinct()->pluck('orgs_type')->filter()->values();

        // Get all organizations (no role-based filtering for leaderboard - everyone can see all rankings)
        $orgsQuery = DB::table('organization_details')
            ->select('orgs_id', 'orgs_name', 'orgs_type')
            ->where('orgs_status', 1);
        if ($orgType) {
            $orgsQuery->where('orgs_type', $orgType);
        }
        $organizations = $orgsQuery->get();

        // Check if event_post_reports table exists (for awards counting)
        $hasEventPostReports = \Illuminate\Support\Facades\Schema::hasTable('event_post_reports');

        // Gather stats for each org using helper method
        $stats = [];
        foreach ($organizations as $org) {
            $stats[$org->orgs_id] = $this->getOrganizationStats($org, $dateRange, $hasEventPostReports);
        }

        // Calculate total points
        foreach ($stats as &$row) {
            $row['total_points'] = $this->calculateTotalPoints($row);
        }
        unset($row);

        // Sort by total points desc, then by org name
        usort($stats, function($a, $b) {
            if ($b['total_points'] == $a['total_points']) {
                return strcmp($a['orgs_name'], $b['orgs_name']);
            }
            return $b['total_points'] <=> $a['total_points'];
        });

        // Determine badges
        $mostSDG = collect($stats)->max('sdg_aligned_events');
        $highestRating = collect($stats)->max('avg_rating');
        $mostProfitable = collect($stats)->max('net_amount');

        // Assign rank, handle ties
        $leaderboard = [];
        $lastPoints = null;
        $rank = 0;
        $displayRank = 0;
        foreach ($stats as $i => $row) {
            if ($lastPoints === null || $row['total_points'] < $lastPoints) {
                $displayRank = $rank + 1;
            }
            $rank++;
            $row['rank'] = $displayRank;
            $row['rank_label'] = $displayRank . ($displayRank == 1 ? 'st' : ($displayRank == 2 ? 'nd' : ($displayRank == 3 ? 'rd' : 'th')));
            $row['most_sdg'] = $row['sdg_aligned_events'] == $mostSDG && $mostSDG > 0;
            $row['highest_rating'] = $row['avg_rating'] == $highestRating && $highestRating > 0;
            $row['most_profitable'] = $row['net_amount'] == $mostProfitable && $mostProfitable > 0;
            $leaderboard[] = $row;
            $lastPoints = $row['total_points'];
        }

        // For filter dropdowns
        $semesters = [1, 2];
        $schoolYears = $this->getAvailableSchoolYears();

        return view('analytics.leaderboard', compact(
            'leaderboard', 'semester', 'schoolYear', 'schoolYears', 'orgType', 'orgTypes', 'semesters'
        ));
    }

    // AJAX Leaderboard - returns just the table content for dashboard integration
    public function leaderboardAjax(Request $request)
    {
        $userRole = session('user_role', 'sas');
        $userId = session('user_id');
        $organizationId = session('organization_id');

        // Filters
        $semester = $request->get('semester', '1');
        $schoolYear = $request->get('school_year', date('Y'));
        $orgType = $request->get('org_type', '');

        $dateRange = $this->getDateRangeForSemester($semester, $schoolYear);

        // Get all org types for filter dropdown
        $orgTypes = DB::table('organization_details')
            ->distinct()->pluck('orgs_type')->filter()->values();

        // Get all organizations (no role-based filtering for leaderboard - everyone can see all rankings)
        $orgsQuery = DB::table('organization_details')
            ->select('orgs_id', 'orgs_name', 'orgs_type')
            ->where('orgs_status', 1);
        if ($orgType) {
            $orgsQuery->where('orgs_type', $orgType);
        }
        $organizations = $orgsQuery->get();

        // Check if event_post_reports table exists (for awards counting)
        $hasEventPostReports = \Illuminate\Support\Facades\Schema::hasTable('event_post_reports');

        // Gather stats for each org using helper method
        $stats = [];
        foreach ($organizations as $org) {
            $stats[$org->orgs_id] = $this->getOrganizationStats($org, $dateRange, $hasEventPostReports);
        }

        // Calculate total points
        foreach ($stats as &$row) {
            $row['total_points'] = $this->calculateTotalPoints($row);
        }
        unset($row);

        // Sort by total points desc, then by org name
        usort($stats, function($a, $b) {
            if ($b['total_points'] == $a['total_points']) {
                return strcmp($a['orgs_name'], $b['orgs_name']);
            }
            return $b['total_points'] <=> $a['total_points'];
        });

        // Determine badges
        $mostSDG = collect($stats)->max('sdg_aligned_events');
        $highestRating = collect($stats)->max('avg_rating');
        $mostProfitable = collect($stats)->max('net_amount');

        // Assign rank, handle ties
        $leaderboard = [];
        $lastPoints = null;
        $rank = 0;
        $displayRank = 0;
        foreach ($stats as $i => $row) {
            if ($lastPoints === null || $row['total_points'] < $lastPoints) {
                $displayRank = $rank + 1;
            }
            $rank++;
            $row['rank'] = $displayRank;
            $row['rank_label'] = $displayRank . ($displayRank == 1 ? 'st' : ($displayRank == 2 ? 'nd' : ($displayRank == 3 ? 'rd' : 'th')));
            $row['most_sdg'] = $row['sdg_aligned_events'] == $mostSDG && $mostSDG > 0;
            $row['highest_rating'] = $row['avg_rating'] == $highestRating && $highestRating > 0;
            $row['most_profitable'] = $row['net_amount'] == $mostProfitable && $mostProfitable > 0;
            $leaderboard[] = $row;
            $lastPoints = $row['total_points'];
        }

        // Return just the leaderboard table for AJAX
        return view('analytics.leaderboard-table', compact('leaderboard'));
    }
}
