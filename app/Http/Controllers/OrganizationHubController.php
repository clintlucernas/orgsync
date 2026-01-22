<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class OrganizationHubController extends Controller
{
    /**
     * Get all accredited organizations
     * This includes both:
     * 1. Organizations from organization_applications with final_status = 'approved'
     * 2. Active organizations from organization_details (legacy/existing orgs)
     */
    public function index(Request $request)
    {
        try {
            $search = $request->input('search', '');
            $college = $request->input('college', '');
            $sortBy = $request->input('sort_by', 'organization_name');
            $sortDir = $request->input('sort_dir', 'asc');
            // If include_all is true, return all organizations regardless of final_status/orgs_status
            $includeAll = $request->boolean('include_all', true); // default true to show all orgs by default
            // expose whether an organization is accredited (final_status == 'approved')
            $includeAccreditedOnly = !$includeAll; // preserve default legacy behavior when include_all is false

            $organizations = collect();
            $allColleges = collect();

            // Source 1: Organizations from organization_applications
            $appOrgsQuery = DB::table('organization_applications')
                ->when($includeAccreditedOnly, function ($q) {
                    return $q->where('final_status', 'approved');
                })
                ->whereNotNull('orgsync_organization_id');

            // Apply search filter
            if (!empty($search)) {
                $appOrgsQuery->where(function ($q) use ($search) {
                    $q->where('organization_name', 'like', "%{$search}%")
                      ->orWhere('abbreviation', 'like', "%{$search}%")
                      ->orWhere('organization_college', 'like', "%{$search}%");
                });
            }

            // Apply college filter
            if (!empty($college)) {
                $appOrgsQuery->where('organization_college', $college);
            }

            $appOrgs = $appOrgsQuery->select([
                'id',
                'organization_name',
                'abbreviation',
                'organization_college as college',
                'organization_type',
                'organization_email',
                'organization_facebook',
                'logo_path',
                'orgsync_organization_id',
                'adviser_name',
                'adviser_email',
                'president_name',
                'created_at'
            ])->get();

            foreach ($appOrgs as $org) {
                $org->source = 'application';
                $organizations->push($org);
            }

            // Source 2: Organizations from organization_details (legacy orgs)
            $detailsQuery = DB::table('organization_details')
                ->when(!$includeAll, function ($q) {
                    return $q->where('orgs_status', 1); // Active organizations only when include_all is false
                });

            // Apply search filter
            if (!empty($search)) {
                $detailsQuery->where(function ($q) use ($search) {
                    $q->where('orgs_name', 'like', "%{$search}%")
                      ->orWhere('orgs_college', 'like', "%{$search}%");
                });
            }

            // Apply college filter
            if (!empty($college)) {
                $detailsQuery->where('orgs_college', $college);
            }

            // Exclude organizations that are already in organization_applications
            $existingOrgIds = $appOrgs->pluck('orgsync_organization_id')->filter()->toArray();
            if (!empty($existingOrgIds)) {
                $detailsQuery->whereNotIn('orgs_id', $existingOrgIds);
            }

            $detailsOrgs = $detailsQuery->select([
                'seq_id as id',
                'orgs_name as organization_name',
                DB::raw("NULL as abbreviation"),
                'orgs_college as college',
                'orgs_type as organization_type',
                DB::raw("NULL as organization_email"),
                DB::raw("NULL as organization_facebook"),
                DB::raw("NULL as logo_path"),
                'orgs_id as orgsync_organization_id',
                DB::raw("NULL as adviser_name"),
                DB::raw("NULL as adviser_email"),
                DB::raw("NULL as president_name"),
                'orgs_created_at as created_at'
            ])->get();

            foreach ($detailsOrgs as $org) {
                $org->source = 'details';
                $organizations->push($org);
            }

            // Get officer count for each organization
            foreach ($organizations as $org) {
                try {
                    $org->officer_count = DB::table('orgsofficers')
                        ->where('orgs_id', $org->orgsync_organization_id)
                        ->count();
                } catch (\Exception $e) {
                    // Table doesn't exist, set count to 0
                    $org->officer_count = 0;
                }
            }

            // Apply sorting
            $allowedSorts = ['organization_name', 'abbreviation', 'college', 'created_at'];
            $sortField = in_array($sortBy, $allowedSorts) ? $sortBy : 'organization_name';
            
            if ($sortDir === 'desc') {
                $organizations = $organizations->sortByDesc($sortField)->values();
            } else {
                $organizations = $organizations->sortBy($sortField)->values();
            }

            // Get unique colleges for filter dropdown from both sources
            $appColleges = DB::table('organization_applications')
                ->when($includeAccreditedOnly, function ($q) {
                    return $q->where('final_status', 'approved');
                })
                ->whereNotNull('organization_college')
                ->distinct()
                ->pluck('organization_college');

            $detailsColleges = DB::table('organization_details')
                ->when(!$includeAll, function ($q) {
                    return $q->where('orgs_status', 1);
                })
                ->whereNotNull('orgs_college')
                ->where('orgs_college', '!=', '')
                ->where('orgs_college', '!=', 'N/A')
                ->distinct()
                ->pluck('orgs_college');

            $colleges = $appColleges->merge($detailsColleges)->unique()->filter()->sort()->values();

            return response()->json([
                'success' => true,
                'organizations' => $organizations,
                'colleges' => $colleges
            ]);

        } catch (\Exception $e) {
            Log::error('Error fetching organizations: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to load organizations'
            ], 500);
        }
    }

    /**
     * Get single organization details
     */
    public function show($orgsId)
    {
        try {
            $organization = DB::table('organization_applications')
                ->where('orgsync_organization_id', $orgsId)
                ->first();

            if (!$organization) {
                return response()->json([
                    'success' => false,
                    'message' => 'Organization not found'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'organization' => $organization
            ]);

        } catch (\Exception $e) {
            Log::error('Error fetching organization: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to load organization'
            ], 500);
        }
    }

    /**
     * Get officers for a specific organization
     */
    public function getOfficers($orgsId)
    {
        try {
            // Try to get officers from orgsofficers table (if exists)
            try {
                $officers = DB::table('orgsofficers')
                    ->join('orgsofficers_details', 'orgsofficers.offi_det_id', '=', 'orgsofficers_details.offi_det_id')
                    ->where('orgsofficers.orgs_id', $orgsId)
                ->select([
                    'orgsofficers.offi_det_id',
                    'orgsofficers.stud_full_name',
                    'orgsofficers.stud_id_number',
                    'orgsofficers_details.offi_det_position',
                    'orgsofficers_details.offi_det_program',
                    'orgsofficers_details.offi_det_email',
                    'orgsofficers_details.offi_det_contact',
                    'orgsofficers_details.offi_det_college',
                    'orgsofficers.stud_created_at as created_at'
                ])
                ->orderByRaw("FIELD(orgsofficers_details.offi_det_position, 'President', 'Vice President', 'Secretary', 'Treasurer', 'Auditor', 'P.R.O.', 'Business Manager') ASC")
                ->get();
            } catch (\Exception $tableException) {
                // orgsofficers table doesn't exist
                $officers = collect([]);
            }

            // If no officers in orgsofficers table, check organization_applications
            if ($officers->isEmpty()) {
                $org = DB::table('organization_applications')
                    ->where('orgsync_organization_id', $orgsId)
                    ->first();

                if ($org) {
                    $appOfficers = collect([]);
                    
                    if (!empty($org->president_name)) {
                        $appOfficers->push((object)[
                            'offi_det_id' => 'app_pres',
                            'stud_full_name' => $org->president_name,
                            'stud_id_number' => $org->president_student_id ?? null,
                            'offi_det_position' => 'President',
                            'offi_det_program' => null,
                            'offi_det_email' => $org->president_email ?? null,
                            'offi_det_contact' => null,
                            'offi_det_college' => $org->college ?? null,
                            'offi_det_section' => null,
                            'offi_det_department' => null,
                            'offi_det_cor_path' => null,
                            'offi_det_signature_path' => null,
                            'detail_created_at' => null,
                            'detail_updated_at' => null,
                            'created_at' => $org->created_at,
                            'updated_at' => $org->updated_at
                        ]);
                    }
                    
                    if (!empty($org->vice_president_name)) {
                        $appOfficers->push((object)[
                            'offi_det_id' => 'app_vp',
                            'stud_full_name' => $org->vice_president_name,
                            'stud_id_number' => null,
                            'offi_det_position' => 'Vice President',
                            'offi_det_program' => null,
                            'offi_det_email' => null,
                            'offi_det_contact' => null,
                            'offi_det_college' => $org->college ?? null,
                            'offi_det_section' => null,
                            'offi_det_department' => null,
                            'offi_det_cor_path' => null,
                            'offi_det_signature_path' => null,
                            'detail_created_at' => null,
                            'detail_updated_at' => null,
                            'created_at' => $org->created_at,
                            'updated_at' => $org->updated_at
                        ]);
                    }
                    
                    if (!empty($org->secretary_name)) {
                        $appOfficers->push((object)[
                            'offi_det_id' => 'app_sec',
                            'stud_full_name' => $org->secretary_name,
                            'stud_id_number' => null,
                            'offi_det_position' => 'Secretary',
                            'offi_det_program' => null,
                            'offi_det_email' => null,
                            'offi_det_contact' => null,
                            'offi_det_college' => $org->college ?? null,
                            'offi_det_section' => null,
                            'offi_det_department' => null,
                            'offi_det_cor_path' => null,
                            'offi_det_signature_path' => null,
                            'detail_created_at' => null,
                            'detail_updated_at' => null,
                            'created_at' => $org->created_at,
                            'updated_at' => $org->updated_at
                        ]);
                    }
                    
                    if (!empty($org->treasurer_name)) {
                        $appOfficers->push((object)[
                            'offi_det_id' => 'app_tres',
                            'stud_full_name' => $org->treasurer_name,
                            'stud_id_number' => null,
                            'offi_det_position' => 'Treasurer',
                            'offi_det_program' => null,
                            'offi_det_email' => null,
                            'offi_det_contact' => null,
                            'offi_det_college' => $org->college ?? null,
                            'offi_det_section' => null,
                            'offi_det_department' => null,
                            'offi_det_cor_path' => null,
                            'offi_det_signature_path' => null,
                            'detail_created_at' => null,
                            'detail_updated_at' => null,
                            'created_at' => $org->created_at,
                            'updated_at' => $org->updated_at
                        ]);
                    }
                    
                    if (!empty($org->auditor_name)) {
                        $appOfficers->push((object)[
                            'offi_det_id' => 'app_aud',
                            'stud_full_name' => $org->auditor_name,
                            'stud_id_number' => null,
                            'offi_det_position' => 'Auditor',
                            'offi_det_program' => null,
                            'offi_det_email' => null,
                            'offi_det_contact' => null,
                            'offi_det_college' => $org->college ?? null,
                            'created_at' => $org->created_at
                        ]);
                    }
                    
                    $officers = $appOfficers;
                }
            }

            return response()->json([
                'success' => true,
                'officers' => $officers
            ]);

        } catch (\Exception $e) {
            Log::error('Error fetching officers: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to load officers'
            ], 500);
        }
    }

    /**
     * Officer Management - Get all officers across all organizations (for org's own view)
     */
    public function officerManagement(Request $request)
    {
        try {
            // Allow orgs_id to be passed as a query parameter (used when viewing other organizations from Organization Hub)
            // If no orgs_id is provided, return officers across ALL organizations
            $orgsId = $request->input('orgs_id', session('orgs_id', null));


            $search = $request->input('search', '');
            $position = $request->input('position', '');
            $sortBy = $request->input('sort_by', 'offi_det_position');
            $sortDir = $request->input('sort_dir', 'asc');

            // Try to query officers from orgsofficers tables (may not exist)
            $officers = collect([]);
            $positions = collect(['President', 'Vice President', 'Secretary', 'Treasurer', 'Auditor', 'P.R.O.', 'Business Manager']);
            
            try {
                $query = DB::table('orgsofficers')
                    ->join('orgsofficers_details', 'orgsofficers.offi_det_id', '=', 'orgsofficers_details.offi_det_id')
                    ->leftJoin('organization_applications', 'organization_applications.orgsync_organization_id', '=', 'orgsofficers.orgs_id');

                // If orgsId provided, limit by that org, otherwise fetch across all orgs
                if ($orgsId) {
                    $query->where('orgsofficers.orgs_id', $orgsId);
                }

                // Apply search filter
                if (!empty($search)) {
                    $query->where(function ($q) use ($search) {
                        $q->where('orgsofficers.stud_full_name', 'like', "%{$search}%")
                          ->orWhere('orgsofficers.stud_id_number', 'like', "%{$search}%")
                          ->orWhere('orgsofficers_details.offi_det_position', 'like', "%{$search}%")
                          ->orWhere('orgsofficers_details.offi_det_program', 'like', "%{$search}%")
                          ->orWhere('organization_applications.organization_name', 'like', "%{$search}%");
                    });
                }

                // Apply position filter
                if (!empty($position)) {
                    $query->where('orgsofficers_details.offi_det_position', $position);
                }

                $allowedSorts = ['offi_det_position', 'stud_full_name', 'stud_id_number', 'offi_det_program', 'offi_det_college', 'created_at', 'detail_created_at', 'organization_name', 'orgs_id'];
                $officers = $query->select([
                    'orgsofficers.orgs_id as orgs_id',
                    'organization_applications.organization_name as organization_name',
                    'orgsofficers.offi_det_id',
                    'orgsofficers.stud_full_name',
                    'orgsofficers.stud_id_number',
                    'orgsofficers_details.offi_det_position',
                    'orgsofficers_details.offi_det_program',
                    'orgsofficers_details.offi_det_email',
                    'orgsofficers_details.offi_det_contact',
                    'orgsofficers_details.offi_det_college',
                    'orgsofficers_details.offi_det_section',
                    'orgsofficers_details.offi_det_department',
                    'orgsofficers_details.offi_det_cor_path',
                    'orgsofficers_details.offi_det_signature_path',
                    'orgsofficers.stud_created_at as created_at',
                    'orgsofficers_details.offi_det_created_at as detail_created_at',
                    'orgsofficers_details.offi_det_updated_at as detail_updated_at',
                ]);

                if (in_array($sortBy, $allowedSorts)) {
                    if ($sortBy === 'offi_det_position') {
                        $officers = $officers->orderByRaw("FIELD(orgsofficers_details.offi_det_position, 'President', 'Vice President', 'Secretary', 'Treasurer', 'Auditor', 'P.R.O.', 'Business Manager') " . ($sortDir === 'desc' ? 'DESC' : 'ASC'));
                    } else {
                        $officers = $officers->orderBy($sortBy, $sortDir === 'desc' ? 'desc' : 'asc');
                    }
                }

                $officers = $officers->get();

                // Get unique positions from existing data and merge with defaults
                $dbPositions = DB::table('orgsofficers_details')->distinct()->pluck('offi_det_position')->filter()->values();
                $defaultPositions = collect(['President', 'Vice President', 'Secretary', 'Treasurer', 'Auditor', 'P.R.O.', 'Business Manager']);
                $positions = $dbPositions->merge($defaultPositions)->unique()->values();
            } catch (\Exception $tableException) {
                // Tables don't exist, fall back to organization_applications
                $officers = collect([]);
                $org = DB::table('organization_applications')
                    ->where('orgsync_organization_id', $orgsId)
                    ->first();
                
                if ($org) {
                    if (!empty($org->president_name)) {
                        $officers->push((object)[
                            'offi_det_id' => 'app_pres',
                            'stud_full_name' => $org->president_name,
                            'stud_id_number' => $org->president_student_id ?? null,
                            'offi_det_position' => 'President',
                            'offi_det_program' => null,
                            'offi_det_email' => $org->president_email ?? null,
                            'offi_det_contact' => null,
                            'offi_det_college' => $org->organization_college ?? null,
                            'created_at' => $org->created_at,
                            'updated_at' => $org->updated_at
                        ]);
                    }
                    if (!empty($org->vice_president_name)) {
                        $officers->push((object)[
                            'offi_det_id' => 'app_vp',
                            'stud_full_name' => $org->vice_president_name,
                            'stud_id_number' => null,
                            'offi_det_position' => 'Vice President',
                            'offi_det_program' => null,
                            'offi_det_email' => null,
                            'offi_det_contact' => null,
                            'offi_det_college' => $org->organization_college ?? null,
                            'created_at' => $org->created_at,
                            'updated_at' => $org->updated_at
                        ]);
                    }
                    if (!empty($org->secretary_name)) {
                        $officers->push((object)[
                            'offi_det_id' => 'app_sec',
                            'stud_full_name' => $org->secretary_name,
                            'stud_id_number' => null,
                            'offi_det_position' => 'Secretary',
                            'offi_det_program' => null,
                            'offi_det_email' => null,
                            'offi_det_contact' => null,
                            'offi_det_college' => $org->organization_college ?? null,
                            'created_at' => $org->created_at,
                            'updated_at' => $org->updated_at
                        ]);
                    }
                    if (!empty($org->treasurer_name)) {
                        $officers->push((object)[
                            'offi_det_id' => 'app_tres',
                            'stud_full_name' => $org->treasurer_name,
                            'stud_id_number' => null,
                            'offi_det_position' => 'Treasurer',
                            'offi_det_program' => null,
                            'offi_det_email' => null,
                            'offi_det_contact' => null,
                            'offi_det_college' => $org->organization_college ?? null,
                            'created_at' => $org->created_at,
                            'updated_at' => $org->updated_at
                        ]);
                    }
                }
            }

            // Get organization info
            $organization = DB::table('organization_applications')
                ->where('orgsync_organization_id', $orgsId)
                ->select('organization_name', 'abbreviation')
                ->first();

            return response()->json([
                'success' => true,
                'officers' => $officers,
                'organization' => $organization,
                'positions' => $positions
            ]);

        } catch (\Exception $e) {
            Log::error('Error fetching officer management data: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to load officer management data'
            ], 500);
        }
    }
}
