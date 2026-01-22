<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\OrganizationApplication;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DataReflectionController extends Controller
{
    // Custom authentication check for IT Admin role
    private function checkItAuth()
    {
        $userRole = session('user_role');
        if (!$userRole || strtolower($userRole) !== 'it') {
            return redirect()->route('login')->with('error', 'Unauthorized access. IT Admin role required.');
        }
        return null;
    }

    /**
     * Display the data reflection dashboard
     */
    public function index()
    {
        // Check authentication
        if ($authCheck = $this->checkItAuth()) {
            return $authCheck;
        }

        return view('data-reflection.index');
    }

    /**
     * Get comprehensive application statistics
     */
    public function getApplicationStats()
    {
        $stats = [
            // Overall application counts
            'total_applications' => OrganizationApplication::count(),
            'pending_applications' => OrganizationApplication::where('status', 'pending')->count(),
            'approved_applications' => OrganizationApplication::where('status', 'approved')->count(),
            'rejected_applications' => OrganizationApplication::where('status', 'rejected')->count(),
            
            // Approval workflow statistics
            'sas_pending' => OrganizationApplication::where('sas_approval_status', 'pending')->count(),
            'sas_approved' => OrganizationApplication::where('sas_approval_status', 'approved')->count(),
            'sas_rejected' => OrganizationApplication::where('sas_approval_status', 'rejected')->count(),
            
            'cd_pending' => OrganizationApplication::where('cd_approval_status', 'pending')
                                                 ->where('sas_approval_status', 'approved')
                                                 ->count(),
            'cd_approved' => OrganizationApplication::where('cd_approval_status', 'approved')->count(),
            'cd_rejected' => OrganizationApplication::where('cd_approval_status', 'rejected')->count(),
            
            'finally_approved' => OrganizationApplication::where('final_status', 'approved')->count(),
            
            // Priority distribution
            'low_priority' => OrganizationApplication::where('priority_level', 'low')->count(),
            'normal_priority' => OrganizationApplication::where('priority_level', 'normal')->count(),
            'high_priority' => OrganizationApplication::where('priority_level', 'high')->count(),
            'urgent_priority' => OrganizationApplication::where('priority_level', 'urgent')->count(),
            
            // Document verification status
            'documents_verified' => OrganizationApplication::where('all_documents_verified', true)->count(),
            'documents_pending' => OrganizationApplication::where('all_documents_verified', false)->count(),
            
            // Recent activity (last 30 days)
            'recent_applications' => OrganizationApplication::where('created_at', '>=', Carbon::now()->subDays(30))->count(),
            'recent_approvals' => OrganizationApplication::where('sas_reviewed_at', '>=', Carbon::now()->subDays(30))
                                                        ->where('sas_approval_status', 'approved')
                                                        ->count(),
        ];

        return response()->json($stats);
    }

    /**
     * Get application trends over time
     */
    public function getApplicationTrends()
    {
        $monthlyData = OrganizationApplication::select(
                DB::raw('YEAR(created_at) as year'),
                DB::raw('MONTH(created_at) as month'),
                DB::raw('COUNT(*) as applications_count'),
                DB::raw('SUM(CASE WHEN sas_approval_status = "approved" THEN 1 ELSE 0 END) as sas_approved_count'),
                DB::raw('SUM(CASE WHEN cd_approval_status = "approved" THEN 1 ELSE 0 END) as cd_approved_count'),
                DB::raw('SUM(CASE WHEN final_status = "approved" THEN 1 ELSE 0 END) as finally_approved_count')
            )
            ->where('created_at', '>=', Carbon::now()->subYear())
            ->groupBy('year', 'month')
            ->orderBy('year', 'asc')
            ->orderBy('month', 'asc')
            ->get();

        $formattedData = $monthlyData->map(function ($item) {
            return [
                'period' => Carbon::createFromDate($item->year, $item->month, 1)->format('M Y'),
                'applications' => $item->applications_count,
                'sas_approved' => $item->sas_approved_count,
                'cd_approved' => $item->cd_approved_count,
                'finally_approved' => $item->finally_approved_count,
                'approval_rate' => $item->applications_count > 0 ? 
                    round(($item->finally_approved_count / $item->applications_count) * 100, 2) : 0
            ];
        });

        return response()->json($formattedData);
    }

    /**
     * Get status distribution data
     */
    public function getStatusDistribution()
    {
        $statusData = [
            'application_status' => [
                'pending' => OrganizationApplication::where('status', 'pending')->count(),
                'approved' => OrganizationApplication::where('status', 'approved')->count(),
                'rejected' => OrganizationApplication::where('status', 'rejected')->count(),
                'under_review' => OrganizationApplication::where('status', 'under_review')->count(),
            ],
            'sas_approval_status' => [
                'pending' => OrganizationApplication::where('sas_approval_status', 'pending')->count(),
                'under_review' => OrganizationApplication::where('sas_approval_status', 'under_review')->count(),
                'approved' => OrganizationApplication::where('sas_approval_status', 'approved')->count(),
                'rejected' => OrganizationApplication::where('sas_approval_status', 'rejected')->count(),
            ],
            'cd_approval_status' => [
                'pending' => OrganizationApplication::where('cd_approval_status', 'pending')->count(),
                'under_review' => OrganizationApplication::where('cd_approval_status', 'under_review')->count(),
                'approved' => OrganizationApplication::where('cd_approval_status', 'approved')->count(),
                'rejected' => OrganizationApplication::where('cd_approval_status', 'rejected')->count(),
            ],
            'priority_distribution' => [
                'low' => OrganizationApplication::where('priority_level', 'low')->count(),
                'normal' => OrganizationApplication::where('priority_level', 'normal')->count(),
                'high' => OrganizationApplication::where('priority_level', 'high')->count(),
                'urgent' => OrganizationApplication::where('priority_level', 'urgent')->count(),
            ]
        ];

        return response()->json($statusData);
    }

    /**
     * Get detailed application data for table view
     */
    public function getApplicationsData(Request $request)
    {
        $query = OrganizationApplication::select([
            'id', 'organization_name', 'president_name', 'president_email',
            'status', 'sas_approval_status', 'cd_approval_status', 'final_status',
            'priority_level', 'created_at', 'sas_reviewed_at', 'cd_reviewed_at',
            'all_documents_verified'
        ]);

        // Apply filters
        if ($request->has('status_filter') && $request->status_filter) {
            $query->where('status', $request->status_filter);
        }

        if ($request->has('sas_status_filter') && $request->sas_status_filter) {
            $query->where('sas_approval_status', $request->sas_status_filter);
        }

        if ($request->has('cd_status_filter') && $request->cd_status_filter) {
            $query->where('cd_approval_status', $request->cd_status_filter);
        }

        if ($request->has('priority_filter') && $request->priority_filter) {
            $query->where('priority_level', $request->priority_filter);
        }

        if ($request->has('date_from') && $request->date_from) {
            $query->where('created_at', '>=', Carbon::parse($request->date_from));
        }

        if ($request->has('date_to') && $request->date_to) {
            $query->where('created_at', '<=', Carbon::parse($request->date_to)->endOfDay());
        }

        $applications = $query->orderBy('created_at', 'desc')->get();

        return response()->json([
            'data' => $applications->map(function ($app) {
                return [
                    'id' => $app->id,
                    'organization_name' => $app->organization_name,
                    'president_name' => $app->president_name,
                    'president_email' => $app->president_email,
                    'status' => [
                        'application' => $app->status,
                        'sas' => $app->sas_approval_status,
                        'cd' => $app->cd_approval_status,
                        'final' => $app->final_status
                    ],
                    'priority' => $app->priority_level,
                    'documents_verified' => $app->all_documents_verified,
                    'dates' => [
                        'submitted' => $app->created_at ? $app->created_at->format('M d, Y') : 'N/A',
                        'sas_reviewed' => $app->sas_reviewed_at ? $app->sas_reviewed_at->format('M d, Y H:i') : 'N/A',
                        'cd_reviewed' => $app->cd_reviewed_at ? $app->cd_reviewed_at->format('M d, Y H:i') : 'N/A'
                    ],
                    'processing_time' => $this->calculateProcessingTime($app)
                ];
            })
        ]);
    }

    /**
     * Calculate processing time for an application
     */
    private function calculateProcessingTime($application)
    {
        $submitted = $application->created_at;
        $lastUpdate = $application->cd_reviewed_at ?? $application->sas_reviewed_at ?? $application->created_at;
        
        if ($submitted && $lastUpdate) {
            $diff = $submitted->diffInDays($lastUpdate);
            return $diff . ' day' . ($diff !== 1 ? 's' : '');
        }
        
        return 'N/A';
    }

    /**
     * Get processing time analytics
     */
    public function getProcessingTimeAnalytics()
    {
        $applications = OrganizationApplication::whereNotNull('sas_reviewed_at')->get();
        
        $processingTimes = $applications->map(function ($app) {
            return $app->created_at->diffInDays($app->sas_reviewed_at);
        })->filter()->values();

        $analytics = [
            'average_processing_time' => $processingTimes->avg(),
            'median_processing_time' => $processingTimes->median(),
            'min_processing_time' => $processingTimes->min(),
            'max_processing_time' => $processingTimes->max(),
            'total_processed' => $processingTimes->count(),
        ];

        // Processing time distribution
        $distribution = [
            '0-3_days' => $processingTimes->filter(fn($time) => $time <= 3)->count(),
            '4-7_days' => $processingTimes->filter(fn($time) => $time >= 4 && $time <= 7)->count(),
            '8-14_days' => $processingTimes->filter(fn($time) => $time >= 8 && $time <= 14)->count(),
            '15-30_days' => $processingTimes->filter(fn($time) => $time >= 15 && $time <= 30)->count(),
            'over_30_days' => $processingTimes->filter(fn($time) => $time > 30)->count(),
        ];

        return response()->json([
            'analytics' => $analytics,
            'distribution' => $distribution
        ]);
    }

    /**
     * Export data reflection report
     */
    public function exportReport(Request $request)
    {
        $format = $request->get('format', 'json');
        
        $data = [
            'generated_at' => now()->toISOString(),
            'statistics' => $this->getApplicationStats()->getData(),
            'trends' => $this->getApplicationTrends()->getData(),
            'status_distribution' => $this->getStatusDistribution()->getData(),
            'processing_analytics' => $this->getProcessingTimeAnalytics()->getData(),
            'applications' => $this->getApplicationsData($request)->getData()
        ];

        switch ($format) {
            case 'csv':
                return $this->exportAsCsv($data);
            default:
                return response()->json($data);
        }
    }

    /**
     * Export data as CSV
     */
    private function exportAsCsv($data)
    {
        $filename = 'application_data_reflection_' . date('Y-m-d_H-i-s') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($data) {
            $file = fopen('php://output', 'w');
            
            // Write CSV headers
            fputcsv($file, [
                'Organization Name', 'President', 'Email', 'Status', 
                'SAS Status', 'CD Status', 'Priority', 'Submitted', 
                'Processing Time', 'Documents Verified'
            ]);

            // Write application data
            foreach ($data['applications']->data as $app) {
                fputcsv($file, [
                    $app['organization_name'],
                    $app['president_name'],
                    $app['president_email'],
                    $app['status']['application'],
                    $app['status']['sas'],
                    $app['status']['cd'],
                    $app['priority'],
                    $app['dates']['submitted'],
                    $app['processing_time'],
                    $app['documents_verified'] ? 'Yes' : 'No'
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}