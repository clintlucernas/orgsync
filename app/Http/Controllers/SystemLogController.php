<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SystemLog;
use Carbon\Carbon;

class SystemLogController extends Controller
{
    /**
     * Add sample system logs for testing
     */
    public function addSampleLogs()
    {
        $logs = [
            [
                'user_type' => 'Campus Director',
                'username' => 'cd_admin',
                'user_role' => 'campus director',
                'action' => 'Login',
                'details' => 'Campus Director logged in',
                'ip_address' => '127.0.0.1',
                'created_at' => Carbon::now()->subMinutes(10),
            ],
            [
                'user_type' => 'Student Organization',
                'username' => 'student_council',
                'user_role' => 'organization',
                'action' => 'Login',
                'details' => 'Student Organization logged in: Student Council',
                'ip_address' => '192.168.1.100',
                'created_at' => Carbon::now()->subMinutes(8),
            ],
            [
                'user_type' => 'Adviser',
                'username' => 'john.adviser',
                'user_role' => 'adviser',
                'action' => 'Login',
                'details' => 'Adviser logged in',
                'ip_address' => '192.168.1.50',
                'created_at' => Carbon::now()->subMinutes(5),
            ],
            [
                'user_type' => 'SAS Admin',
                'username' => 'sas_admin',
                'user_role' => 'sas',
                'action' => 'Logout',
                'details' => 'SAS Administrator logged out',
                'ip_address' => '127.0.0.1',
                'created_at' => Carbon::now()->subMinutes(3),
            ],
            [
                'user_type' => 'Campus Director',
                'username' => 'cd_admin',
                'user_role' => 'campus director',
                'action' => 'Update',
                'details' => 'Updated organization approval status',
                'ip_address' => '127.0.0.1',
                'created_at' => Carbon::now()->subMinutes(1),
            ]
        ];

        foreach ($logs as $log) {
            try {
                SystemLog::create($log);
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::warning('Failed to create sample system log: ' . $e->getMessage());
            }
        }

        return response()->json(['message' => 'Sample logs added successfully', 'count' => count($logs)]);
    }

    /**
     * Get system logs for API
     */
    public function getLogs(Request $request)
    {
        $query = SystemLog::orderBy('created_at', 'desc');

        // Filter by user type if provided
        if ($request->has('user_type')) {
            $query->where('user_type', $request->user_type);
        }

        // Filter by action if provided
        if ($request->has('action')) {
            $query->where('action', $request->action);
        }

        // Limit results
        $limit = $request->get('limit', 50);
        $logs = $query->limit($limit)->get();

        // Format timestamps to 12-hour format for API response
        $logs = $logs->map(function ($log) {
            $logArray = $log->toArray();
            $logArray['formatted_time'] = $log->created_at->format('M j, Y g:i:s A');
            return $logArray;
        });

        return response()->json($logs);
    }
}