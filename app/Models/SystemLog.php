<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SystemLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_type',
        'username',
        'user_role',
        'action',
        'details',
        'ip_address',
        'user_agent',
        'session_data'
    ];

    protected $casts = [
        'session_data' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    /**
     * Get formatted timestamp in 12-hour format
     */
    public function getFormattedTimeAttribute()
    {
        return $this->created_at->format('M j, Y g:i:s A');
    }

    /**
     * Get short formatted time (time only)
     */
    public function getShortTimeAttribute()
    {
        return $this->created_at->format('g:i:s A');
    }

    /**
     * Log a system activity with safe error handling
     */
    public static function logActivity($userType, $username, $userRole, $action, $details = null, $ipAddress = null, $userAgent = null, $sessionData = null)
    {
        try {
            return self::create([
                'user_type' => $userType,
                'username' => $username,
                'user_role' => $userRole,
                'action' => $action,
                'details' => $details,
                'ip_address' => $ipAddress,
                'user_agent' => $userAgent,
                'session_data' => $sessionData
            ]);
        } catch (\Exception $e) {
            // Log error to file instead of crashing the request
            \Illuminate\Support\Facades\Log::warning('Failed to create system log: ' . $e->getMessage(), [
                'user_type' => $userType,
                'username' => $username,
                'user_role' => $userRole,
                'action' => $action,
                'error' => $e->getMessage()
            ]);
            return null;
        }
    }

    /**
     * Get recent logs for IT dashboard
     */
    public static function getRecentLogs($limit = 50)
    {
        return self::orderBy('created_at', 'desc')
                   ->limit($limit)
                   ->get();
    }

    /**
     * Get logs by user type
     */
    public static function getLogsByUserType($userType, $limit = 50)
    {
        return self::where('user_type', $userType)
                   ->orderBy('created_at', 'desc')
                   ->limit($limit)
                   ->get();
    }

    /**
     * Get logs by action
     */
    public static function getLogsByAction($action, $limit = 50)
    {
        return self::where('action', $action)
                   ->orderBy('created_at', 'desc')
                   ->limit($limit)
                   ->get();
    }
}