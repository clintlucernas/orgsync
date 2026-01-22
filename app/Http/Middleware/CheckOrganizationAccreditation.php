<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class CheckOrganizationAccreditation
{
    /**
     * Handle an incoming request to check organization accreditation level.
     * This middleware determines what features organizations can access based on their approval status.
     * 
     * Access Levels:
     * - basic: Can only view accreditation status (accounts created from accreditation portal, not yet approved)
     * - limited: SAS approved, waiting for Campus Director approval (can view limited features)
     * - full: Fully accredited by Campus Director (can access all features)
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $requiredLevel = 'basic'): Response
    {
        // Check if organization is logged in
        $userRole = strtolower(session('user_role', ''));
        $isOrgRole = in_array($userRole, ['organization', 'organization_limited', 'organization_full']);
        
        // Check if user is logged in as an organization
        $isOrgLoggedIn = session('organization_logged_in') || 
                        (session('logged_in') && $isOrgRole);

        if (!$isOrgLoggedIn) {
            return redirect()->route('login')->with('error', 'Please log in to access this page.');
        }

        // Determine organization's accreditation status from database
        $accreditationStatus = $this->getOrganizationAccreditationStatus($request);

        // Store status in request attributes for controller use
        $request->attributes->set('organization_accreditation_status', $accreditationStatus);
        
        // Store in session for view usage
        session(['organization_access_level' => $accreditationStatus]);

        // Check access level
        // basic: Can only view accreditation status
        // limited: Can access dashboard but with limited features (SAS approved only)
        // full: Full access to all features (CD approved)
        
        if ($requiredLevel === 'basic') {
            // Anyone logged in as organization can access
            return $next($request);
        }

        if ($requiredLevel === 'limited' && in_array($accreditationStatus, ['limited', 'full'])) {
            return $next($request);
        }

        if ($requiredLevel === 'full' && $accreditationStatus === 'full') {
            return $next($request);
        }

        // Redirect to accreditation status page if access denied
        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => false,
                'message' => 'Your organization does not have access to this feature. Please wait for Campus Director approval.',
                'access_level' => $accreditationStatus,
                'required_level' => $requiredLevel
            ], 403);
        }

        return redirect()->route('organization.accreditation.status')
            ->with('warning', 'Your organization does not have access to this feature yet. Please wait for full accreditation approval.');
    }

    /**
     * Determine organization's current accreditation status from database
     */
    private function getOrganizationAccreditationStatus(Request $request): string
    {
        $userRole = strtolower(session('user_role', ''));
        $orgsId = session('orgs_id');
        
        // Check user role for pre-defined access levels
        if ($userRole === 'organization_full') {
            return 'full';
        }

        if ($userRole === 'organization_limited') {
            return 'limited';
        }

        // Check database for organization status
        if ($orgsId) {
            try {
                // Check the organizations table for status
                $organization = DB::table('organizations')
                    ->where('orgs_id', $orgsId)
                    ->first();

                if ($organization) {
                    // Check status field
                    $status = strtolower($organization->status ?? '');
                    
                    if ($status === 'full_access' || $status === 'fully_approved') {
                        return 'full';
                    }
                    
                    if ($status === 'limited_access' || $status === 'sas_approved') {
                        return 'limited';
                    }
                }

                // Also check organization_applications table
                $application = DB::table('organization_applications')
                    ->where('orgsync_organization_id', $orgsId)
                    ->first();

                if ($application) {
                    // Check if fully approved (CD approved)
                    if ($application->final_status === 'approved' && 
                        $application->cd_approval_status === 'approved') {
                        return 'full';
                    }

                    // Check if SAS approved (limited access)
                    if ($application->sas_approval_status === 'approved') {
                        return 'limited';
                    }
                }

            } catch (\Exception $e) {
                Log::error('Error checking organization accreditation status: ' . $e->getMessage());
            }
        }
        
        // For basic organization role with limited access
        if ($userRole === 'organization') {
            return 'limited';
        }

        // For organizations logging in via application portal
        if (session('organization_logged_in')) {
            $sas_status = session('sas_approval_status');
            $cd_status = session('cd_approval_status');

            if ($cd_status === 'approved') {
                return 'full';
            }

            if ($sas_status === 'approved') {
                return 'limited';
            }

            return 'basic';
        }

        return 'basic';
    }
}