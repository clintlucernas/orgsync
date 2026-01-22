<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Artisan;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Home page - redirects to appropriate dashboard or login
     */
    public function home()
    {
        // Check if maintenance mode is active
        $maintenanceMode = \App\Models\SystemSetting::isMaintenanceMode();
        
        // Return the welcome/home view
        return view('welcome', [
            'maintenance_mode' => $maintenanceMode
        ]);
    }

    /**
     * SAS Admin Dashboard
     */
    public function admin(Request $request)
    {
        // Check if user is logged in with appropriate role
        if (!session('logged_in') || !in_array(strtolower(session('user_role', '')), ['sas', 'sas_admin', 'co-sas', 'co_sas'])) {
            return redirect()->route('login')->withErrors(['login' => 'Please login to access this page.']);
        }
        
        return view('dashboards.admin');
    }
    
    /**
     * Student Organization Dashboard
     */
    public function studentOrganization(Request $request)
    {
        // Check if user is logged in with appropriate role
        if (!session('logged_in') || !in_array(strtolower(session('user_role', '')), ['organization', 'organization_full', 'organization_limited'])) {
            return redirect()->route('login')->withErrors(['login' => 'Please login to access this page.']);
        }
        
        $orgsId = session('orgs_id');
        $organization = null;
        $officers = collect([]);
        $adviser = null;
        
        if ($orgsId) {
            // Find in organization_applications table using orgsync_organization_id
            // This links the ORGS0001 format (user's orgs_id) to the application record
            $organization = DB::table('organization_applications')
                ->where('orgsync_organization_id', $orgsId)
                ->first();
            
            // Fallback: try matching by id directly (for legacy data)
            if (!$organization) {
                $organization = DB::table('organization_applications')->where('id', $orgsId)->first();
            }
            
            // Get officers from orgsofficers table (if table exists)
            try {
                $officers = DB::table('orgsofficers')
                    ->join('orgsofficers_details', 'orgsofficers.offi_det_id', '=', 'orgsofficers_details.offi_det_id')
                    ->where('orgsofficers.orgs_id', $orgsId)
                    ->select('orgsofficers.*', 'orgsofficers_details.*')
                    ->orderByRaw("FIELD(orgsofficers_details.offi_det_position, 'President', 'Vice President', 'Secretary', 'Treasurer', 'Auditor', 'P.R.O.', 'Business Manager') ASC")
                    ->get();
            } catch (\Exception $e) {
                // Table doesn't exist, use empty collection
                $officers = collect([]);
            }
            
            // If no officers in orgsofficers table, check organization_applications for officer info
            if ($officers->isEmpty() && $organization) {
                $appOfficers = collect([]);
                
                // Check for vice_president_name
                if (!empty($organization->vice_president_name)) {
                    $appOfficers->push((object)[
                        'offi_det_id' => 'app_vp',
                        'offi_det_position' => 'Vice President',
                        'offi_det_full_name' => $organization->vice_president_name,
                        'offi_det_student_id' => null,
                        'offi_det_program' => null,
                        'offi_det_email' => null,
                        'offi_det_contact_number' => null,
                        'from_application' => true
                    ]);
                }
                
                // Check for secretary_name
                if (!empty($organization->secretary_name)) {
                    $appOfficers->push((object)[
                        'offi_det_id' => 'app_sec',
                        'offi_det_position' => 'Secretary',
                        'offi_det_full_name' => $organization->secretary_name,
                        'offi_det_student_id' => null,
                        'offi_det_program' => null,
                        'offi_det_email' => null,
                        'offi_det_contact_number' => null,
                        'from_application' => true
                    ]);
                }
                
                // Check for treasurer_name
                if (!empty($organization->treasurer_name)) {
                    $appOfficers->push((object)[
                        'offi_det_id' => 'app_treas',
                        'offi_det_position' => 'Treasurer',
                        'offi_det_full_name' => $organization->treasurer_name,
                        'offi_det_student_id' => null,
                        'offi_det_program' => null,
                        'offi_det_email' => null,
                        'offi_det_contact_number' => null,
                        'from_application' => true
                    ]);
                }
                
                if ($appOfficers->isNotEmpty()) {
                    $officers = $appOfficers;
                }
            }
            
            // Get adviser information from organization_applications first (primary source)
            $adviser = null;
            if ($organization) {
                $selectedAdviser = $organization->selected_adviser_number ?? $organization->selected_adviser_index ?? null;
                if ($selectedAdviser) {
                    $adviserName = $organization->{"proposed_adviser_{$selectedAdviser}_name"} ?? null;
                    $adviserEmail = $organization->{"proposed_adviser_{$selectedAdviser}_email"} ?? null;
                    $adviserDept = $organization->{"proposed_adviser_{$selectedAdviser}_department"} ?? null;
                    if ($adviserName) {
                        $adviser = (object)[
                            'adv_first_name' => $adviserName,
                            'adv_last_name' => '',
                            'adv_email' => $adviserEmail,
                            'adv_department' => $adviserDept,
                            'adv_contact_number' => null,
                            'adv_position' => 'Organization Adviser'
                        ];
                    }
                }
                
                // Fallback to adviser_name field
                if (!$adviser) {
                    $adviserName = $organization->adviser_name ?? null;
                    if ($adviserName) {
                        $adviser = (object)[
                            'adv_first_name' => $adviserName,
                            'adv_last_name' => '',
                            'adv_email' => $organization->adviser_email ?? null,
                            'adv_department' => $organization->adviser_department ?? null,
                            'adv_contact_number' => null,
                            'adv_position' => 'Organization Adviser'
                        ];
                    }
                }
            }
        }
        
        return view('dashboards.student-organization', compact('organization', 'officers', 'adviser'));
    }
    
    /**
     * College Dean Dashboard
     */
    public function dean(Request $request)
    {
        // Check if user is logged in with appropriate role
        if (!session('logged_in') || !in_array(strtolower(session('user_role', '')), ['college_dean', 'college dean'])) {
            return redirect()->route('login')->withErrors(['login' => 'Please login to access this page.']);
        }
        
        // Determine dean's college from session or default
        $deanCollege = session('dean_college', session('department', session('organization', 'CCICT')));

        return view('dashboards.dean', compact('deanCollege'));
    }
    
    /**
     * Campus Director Dashboard
     */
    public function director(Request $request)
    {
        // Check if user is logged in with appropriate role
        if (!session('logged_in') || !in_array(strtolower(session('user_role', '')), ['campus_director', 'campus director', 'director'])) {
            return redirect()->route('login')->withErrors(['login' => 'Please login to access this page.']);
        }
        
        return view('dashboards.director');
    }
    
    /**
     * Adviser Dashboard
     */
    public function adviser(Request $request)
    {
        // Check if user is logged in with appropriate role
        if (!session('logged_in') || !in_array(strtolower(session('user_role', '')), ['adviser', 'organization_adviser'])) {
            return redirect()->route('login')->withErrors(['login' => 'Please login to access this page.']);
        }
        
        return view('dashboards.adviser');
    }
    
    /**
     * Student Dashboard
     */
    public function student(Request $request)
    {
        // Check if user is logged in
        if (!session('logged_in')) {
            return redirect()->route('login')->withErrors(['login' => 'Please login to access this page.']);
        }
        
        return view('dashboards.student');
    }
    
    // Note: IT Admin Dashboard removed - IT Admin uses separate IT Admin Portal (orgsync-it-admin)
    
    /**
     * Get all approved events for the organization calendar
     */
    public function getAllApprovedEvents(Request $request)
    {
        try {
            // Use new events table structure
            $events = DB::table('events')
                ->whereIn('overall_status', ['approved', 'pending'])
                ->select(
                    'id as event_id',
                    'event_name as event_title',
                    'description as event_description',
                    'start_date as event_start_date',
                    'end_date as event_end_date',
                    'location as event_location',
                    'orgs_id'
                )
                ->orderBy('start_date', 'asc')
                ->get();
                
            return response()->json([
                'success' => true,
                'events' => $events
            ]);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Error fetching approved events: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch events',
                'events' => []
            ]);
        }
    }

    /**
     * Main dashboard with statistics
     */
    public function index()
    {
        $userCount = DB::table('users')->count();
        $orgCount = DB::table('organization_applications')->count();
        $pendingOrgs = DB::table('organization_applications')->where('status', 'pending')->count();
        $recentUsers = DB::table('users')->orderBy('created_at', 'desc')->limit(5)->get();
        $recentOrgs = DB::table('organization_applications')->orderBy('created_at', 'desc')->limit(5)->get();
        
        return view('dashboard.index', compact('userCount', 'orgCount', 'pendingOrgs', 'recentUsers', 'recentOrgs'));
    }
    
    /**
     * User management page
     */
    public function users(Request $request)
    {
        $search = $request->get('search', '');
        $role = $request->get('role', '');
        
        $query = DB::table('users');
        
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('username', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%");
            });
        }
        
        if ($role) {
            $query->where('role', $role);
        }
        
        $users = $query->orderBy('created_at', 'desc')->paginate(15);
        
        return view('dashboard.users', compact('users', 'search', 'role'));
    }
    
    /**
     * Organization management page
     */
    public function organizations(Request $request)
    {
        $search = $request->get('search', '');
        $status = $request->get('status', '');
        
        $query = DB::table('organization_applications');
        
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('organization_name', 'like', "%{$search}%")
                  ->orWhere('acronym', 'like', "%{$search}%");
            });
        }
        
        if ($status) {
            $query->where('status', $status);
        }
        
        $organizations = $query->orderBy('created_at', 'desc')->paginate(15);
        
        return view('dashboard.organizations', compact('organizations', 'search', 'status'));
    }
    
    /**
     * Activity logs page
     */
    public function logs(Request $request)
    {
        $search = $request->get('search', '');
        $action = $request->get('action', '');
        $userType = $request->get('user_type', '');
        
        $query = DB::table('system_logs');
        
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('username', 'like', "%{$search}%")
                  ->orWhere('details', 'like', "%{$search}%");
            });
        }
        
        if ($action) {
            $query->where('action', $action);
        }
        
        if ($userType) {
            $query->where('user_type', $userType);
        }
        
        $logs = $query->orderBy('created_at', 'desc')->paginate(20);
        
        return view('dashboard.logs', compact('logs', 'search', 'action', 'userType'));
    }
    
    /**
     * Maintenance mode page
     */
    public function maintenance()
    {
        $setting = DB::table('system_settings')->where('setting_key', 'maintenance_mode')->first();
        $messageSetting = DB::table('system_settings')->where('setting_key', 'maintenance_message')->first();
        
        $maintenanceMode = $setting ? ($setting->setting_value === '1' || $setting->setting_value === 'true') : false;
        $maintenanceMessage = $messageSetting ? $messageSetting->setting_value : '';
        
        return view('dashboard.maintenance', compact('maintenanceMode', 'maintenanceMessage'));
    }
    
    /**
     * Toggle maintenance mode
     */
    public function toggleMaintenance(Request $request)
    {
        $currentSetting = DB::table('system_settings')->where('setting_key', 'maintenance_mode')->first();
        $newValue = $currentSetting && ($currentSetting->setting_value === '1' || $currentSetting->setting_value === 'true') ? '0' : '1';
        
        DB::table('system_settings')->updateOrInsert(
            ['setting_key' => 'maintenance_mode'],
            ['setting_value' => $newValue, 'updated_at' => now()]
        );
        
        if ($request->filled('message')) {
            DB::table('system_settings')->updateOrInsert(
                ['setting_key' => 'maintenance_message'],
                ['setting_value' => $request->input('message'), 'updated_at' => now()]
            );
        }
        
        // Log the action
        DB::table('system_logs')->insert([
            'user_type' => 'IT Admin',
            'username' => session('it_admin_username', 'itadmin'),
            'action' => $newValue === '1' ? 'Enable Maintenance' : 'Disable Maintenance',
            'details' => 'Maintenance mode ' . ($newValue === '1' ? 'enabled' : 'disabled'),
            'ip_address' => $request->ip(),
            'created_at' => now()
        ]);
        
        return redirect()->route('maintenance')->with('success', 'Maintenance mode updated.');
    }
    
    /**
     * Reports and statistics page
     */
    public function reports()
    {
        $userStats = [
            'total' => DB::table('users')->count(),
            'sasAdmin' => DB::table('users')->where('role', 'sas_admin')->count(),
            'advisers' => DB::table('users')->where('role', 'adviser')->count(),
            'students' => DB::table('users')->where('role', 'student_organization')->count(),
        ];
        
        $orgStats = [
            'total' => DB::table('organization_applications')->count(),
            'accredited' => DB::table('organization_applications')->where('status', 'accredited')->count(),
            'pending' => DB::table('organization_applications')->where('status', 'pending')->count(),
            'rejected' => DB::table('organization_applications')->where('status', 'rejected')->count(),
        ];
        
        $activityStats = [
            'total' => DB::table('system_logs')->count(),
            'today' => DB::table('system_logs')->whereDate('created_at', Carbon::today())->count(),
            'thisWeek' => DB::table('system_logs')->whereBetween('created_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()])->count(),
        ];
        
        return view('dashboard.reports', compact('userStats', 'orgStats', 'activityStats'));
    }
    
    /**
     * Export users to CSV
     */
    public function exportUsers()
    {
        $users = DB::table('users')->get();
        
        $filename = 'users_export_' . date('Y-m-d_His') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];
        
        $callback = function() use ($users) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['ID', 'Username', 'Email', 'First Name', 'Last Name', 'Role', 'Created At']);
            
            foreach ($users as $user) {
                fputcsv($file, [
                    $user->id ?? '',
                    $user->username ?? '',
                    $user->email ?? '',
                    $user->first_name ?? '',
                    $user->last_name ?? '',
                    $user->role ?? '',
                    $user->created_at ?? ''
                ]);
            }
            fclose($file);
        };
        
        return response()->stream($callback, 200, $headers);
    }
    
    /**
     * Export organizations to CSV
     */
    public function exportOrganizations()
    {
        $orgs = DB::table('organization_applications')->get();
        
        $filename = 'organizations_export_' . date('Y-m-d_His') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];
        
        $callback = function() use ($orgs) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['ID', 'Organization Name', 'Acronym', 'Status', 'Created At']);
            
            foreach ($orgs as $org) {
                fputcsv($file, [
                    $org->id ?? '',
                    $org->organization_name ?? '',
                    $org->acronym ?? '',
                    $org->status ?? '',
                    $org->created_at ?? ''
                ]);
            }
            fclose($file);
        };
        
        return response()->stream($callback, 200, $headers);
    }
    
    /**
     * Clear application cache
     */
    public function clearCache(Request $request)
    {
        try {
            Artisan::call('cache:clear');
            Artisan::call('config:clear');
            Artisan::call('view:clear');
            
            DB::table('system_logs')->insert([
                'user_type' => 'IT Admin',
                'username' => session('username', 'itadmin'),
                'action' => 'Clear Cache',
                'details' => 'Application cache cleared',
                'ip_address' => $request->ip(),
                'created_at' => now()
            ]);
            
            return redirect()->back()->with('success', 'Cache cleared successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to clear cache: ' . $e->getMessage());
        }
    }
    
    /**
     * System health check
     */
    public function systemHealth()
    {
        $health = [
            'database' => false,
            'storage' => false,
            'cache' => false
        ];
        
        // Check database
        try {
            DB::connection()->getPdo();
            $health['database'] = true;
        } catch (\Exception $e) {
            $health['database'] = false;
        }
        
        // Check storage
        $health['storage'] = is_writable(storage_path());
        
        // Check cache
        try {
            cache()->put('health_check', true, 1);
            $health['cache'] = cache()->get('health_check') === true;
        } catch (\Exception $e) {
            $health['cache'] = false;
        }
        
        return response()->json($health);
    }
}