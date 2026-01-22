<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Organization;
use App\Models\OrganizationApplication;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class SasController extends Controller
{
    public function index()
    {
        return $this->organizations();
    }

    public function organizations()
    {
        try {
            // Get organizations with additional details
            $organizations = Organization::leftJoin('organization_details', 'organizations.orgs_id', '=', 'organization_details.orgs_id')
                ->select('organizations.*', 
                        'organization_details.orgs_type',
                        'organization_details.orgs_adviser', 
                        'organization_details.orgs_status',
                        'organization_details.orgs_founded_year',
                        'organization_details.orgs_desc')
                ->get();
            
            // Get pending applications separately for the view
            $pendingApplications = OrganizationApplication::where('status', 'pending')->get();

            return view('sas.organizations_new', compact('organizations', 'pendingApplications'));
        } catch (\Exception $e) {
            Log::error('Error loading SAS organizations page: ' . $e->getMessage());
            // Return empty collections to prevent undefined variable error
            $organizations = collect();
            $pendingApplications = collect();
            return view('sas.organizations_new', compact('organizations', 'pendingApplications'));
        }
    }

    /**
     * Return organizations partial view for dashboard embedding (Dean dashboard)
     */
    public function organizationsPartial(Request $request)
    {
        try {
            // Get optional college filter (college code, e.g., 'CCICT')
            $college = $request->query('college', null);

            // Build base query with organization details
            Log::info('Loading organizations partial', ['college_filter' => $college]);

            $query = Organization::leftJoin('organization_details', 'organizations.orgs_id', '=', 'organization_details.orgs_id')
                ->select('organizations.*', 
                        'organization_details.orgs_type',
                        'organization_details.orgs_adviser', 
                        'organization_details.orgs_status',
                        'organization_details.orgs_founded_year',
                        'organization_details.orgs_desc');

            // Apply college filter when provided and not 'all'
            if ($college && strtolower($college) !== 'all') {
                $code = strtoupper($college);

                // If the provided value is a known college code, filter by orgs_type
                if (method_exists(\App\Models\College::class, 'isAffiliatedType') && \App\Models\College::isAffiliatedType($code)) {
                    $query->where('organization_details.orgs_type', $code);
                } else {
                    // Try find college by name (partial match)
                    $collegeModel = \App\Models\College::where('college_name', 'like', "%{$college}%")->first();
                    if ($collegeModel) {
                        $query->where('organization_details.college_id', $collegeModel->college_id);
                    } else {
                        // As a fallback, attempt case-insensitive match on orgs_type or orgs_college text fields
                        $query->where(function($q) use ($college) {
                            $q->where('organization_details.orgs_type', 'like', "%{$college}%")
                              ->orWhere('organization_details.orgs_college', 'like', "%{$college}%");
                        });
                    }
                }
            }

            $organizations = $query->get();

            return view('sas.organizations_partial', compact('organizations', 'college'));
        } catch (\Exception $e) {
            Log::error('Error loading organizations partial: ' . $e->getMessage());
            return '<div class="alert alert-danger">Error loading organizations. Please try again.</div>';
        }
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'org_id' => 'required|string|unique:organizations,orgs_id',
                'org_name' => 'required|string|max:255',
                'org_status' => 'required|boolean',
                'org_adviser' => 'nullable|string|max:255',
                'org_year' => 'nullable|integer|min:1900|max:' . date('Y'),
                'org_type' => 'nullable|string|max:255',
                'org_description' => 'nullable|string',
                'org_logo' => 'nullable|image|mimes:png,jpg,jpeg,gif|max:2048',
                'org_email' => 'required|email|max:255|unique:account_portal_credentials,email',
                'password' => 'required|string|min:8|confirmed',
            ]);

            // Handle logo upload
            $logo_filename = 'logo_default.png';
            if ($request->hasFile('org_logo')) {
                $file = $request->file('org_logo');
                $ext = $file->getClientOriginalExtension();
                $logo_filename = 'logo_' . $validated['org_id'] . '.' . $ext;
                $file->move(public_path('images/logos'), $logo_filename);
            }

            // Create organization record
            $organization = Organization::create([
                'orgs_id' => $validated['org_id'],
                'orgs_name' => $validated['org_name'],
                'orgs_logo' => $logo_filename,
                'orgs_created_at' => now(),
                'orgs_updated_at' => now()
            ]);

            // Save credentials to account_portal_credentials table
            \App\Models\AccountPortalCredential::create([
                'organization_name' => $validated['org_name'],
                'email' => $validated['org_email'],
                'password' => bcrypt($validated['password']),
            ]);

            // Create organization details record if we have a details table
            try {
                DB::table('organization_details')->insert([
                    'orgs_details_id' => 'ORGDET_' . $validated['org_id'],
                    'orgs_id' => $validated['org_id'],
                    'orgs_name' => $validated['org_name'],
                    'orgs_type' => $validated['org_type'] ?? '',
                    'orgs_adviser' => $validated['org_adviser'] ?? '',
                    'orgs_status' => $validated['org_status'],
                    'orgs_founded_year' => $validated['org_year'] ?? null,
                    'orgs_desc' => $validated['org_description'] ?? '',
                    'orgs_created_at' => now(),
                    'orgs_updated_at' => now()
                ]);
            } catch (\Exception $e) {
                Log::info('Organization details table not found or error inserting: ' . $e->getMessage());
            }

            return redirect()->route('sas.organizations')->with('success', 'Organization added successfully!');
        } catch (\Exception $e) {
            Log::error('Error creating organization: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Failed to create organization: ' . $e->getMessage())->withInput();
        }
    }

    public function show($id)
    {
        try {
            $organization = Organization::findOrFail($id);
            return view('sas.organization-details', compact('organization'));
        } catch (\Exception $e) {
            Log::error('Error loading organization details: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Organization not found.');
        }
    }

    public function edit($id)
    {
        try {
            $organization = Organization::findOrFail($id);
            return view('sas.organization-edit', compact('organization'));
        } catch (\Exception $e) {
            Log::error('Error loading organization for edit: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Organization not found.');
        }
    }

    public function getOrganizationsData(Request $request)
    {
        try {
            $organizations = collect();
            
            $approvedOrgs = Organization::all()->map(function ($org) {
                return [
                    'id' => $org->id,
                    'name' => $org->name,
                    'type' => $org->type ?? 'N/A',
                    'president' => $org->president ?? 'N/A',
                    'adviser' => $org->adviser ?? 'N/A',
                    'status' => 'Active',
                    // access level: limited_access / full_access (as set by OrgSync system)
                    'access' => function_exists('strtolower') ? (strtolower($org->status ?? '') === 'limited_access' ? '<span class="badge bg-warning">Limited</span>' : (strtolower($org->status ?? '') === 'full_access' ? '<span class="badge bg-success">Full</span>' : ($org->orgs_status ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-secondary">Inactive</span>'))) : ($org->orgs_status ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-secondary">Inactive</span>'),
                    'source' => 'organization'
                ];
            });

            $applications = OrganizationApplication::all()->map(function ($app) {
                return [
                    'id' => $app->id,
                    'name' => $app->organization_name,
                    'type' => $app->organization_type ?? 'N/A',
                    'president' => $app->president_name ?? 'N/A',
                    'adviser' => $app->adviser_name ?? 'N/A',
                    'status' => ucfirst($app->status),
                    'access' => ($app->orgsync_organization_id ? '<span class="badge bg-warning">Limited</span>' : '<span class="badge bg-secondary">N/A</span>'),
                    'source' => 'application'
                ];
            });

            $organizations = $approvedOrgs->merge($applications);
            $totalRecords = $organizations->count();

            $data = $organizations->values()->map(function ($org) {
                return [
                    'name' => $org['name'],
                    'type' => $org['type'],
                    'president' => $org['president'],
                    'adviser' => $org['adviser'],
                    'status' => '<span class="badge bg-success">' . $org['status'] . '</span>',
                    'actions' => '<button class="btn btn-sm btn-outline-primary">View</button>'
                ];
            });

            return response()->json([
                'draw' => intval($request->get('draw')),
                'recordsTotal' => $totalRecords,
                'recordsFiltered' => $totalRecords,
                'data' => $data->toArray()
            ]);

        } catch (\Exception $e) {
            Log::error('Error fetching organizations data: ' . $e->getMessage());
            return response()->json([
                'draw' => intval($request->get('draw', 1)),
                'recordsTotal' => 0,
                'recordsFiltered' => 0,
                'data' => []
            ]);
        }
    }

    public function archiveOrganization(Request $request, $id)
    {
        try {
            $source = $request->input('source');

            if ($source === 'organization') {
                $organization = Organization::findOrFail($id);
                $organization->is_archived = true;
                $organization->save();
                $message = 'Organization archived successfully';
            } else {
                $application = OrganizationApplication::findOrFail($id);
                $application->status = 'archived';
                $application->save();
                $message = 'Application archived successfully';
            }

            return response()->json([
                'success' => true,
                'message' => $message
            ]);

        } catch (\Exception $e) {
            Log::error('Error archiving organization: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Unable to archive organization'
            ], 500);
        }
    }

    public function unarchiveOrganization(Request $request, $id)
    {
        try {
            $source = $request->input('source');

            if ($source === 'organization') {
                $organization = Organization::findOrFail($id);
                $organization->is_archived = false;
                $organization->save();
                $message = 'Organization unarchived successfully';
            } else {
                $application = OrganizationApplication::findOrFail($id);
                $application->status = 'pending';
                $application->save();
                $message = 'Application unarchived successfully';
            }

            return response()->json([
                'success' => true,
                'message' => $message
            ]);

        } catch (\Exception $e) {
            Log::error('Error unarchiving organization: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Unable to unarchive organization'
            ], 500);
        }
    }

    public function getOrganizationDetails(Request $request, $id)
    {
        try {
            $source = $request->input('source');

            if ($source === 'organization') {
                $organization = Organization::findOrFail($id);
                $details = [
                    'name' => $organization->name,
                    'type' => $organization->type ?? 'N/A',
                    'president' => $organization->president ?? 'N/A',
                    'adviser' => $organization->adviser ?? 'N/A',
                    'description' => $organization->description ?? 'No description available',
                    'status' => $organization->is_archived ? 'Archived' : 'Active',
                    'created_at' => $organization->created_at ? $organization->created_at->format('M d, Y') : 'N/A',
                    'updated_at' => $organization->updated_at ? $organization->updated_at->format('M d, Y') : 'N/A'
                ];
            } else {
                $application = OrganizationApplication::findOrFail($id);
                $details = [
                    'name' => $application->organization_name,
                    'type' => $application->organization_type ?? 'N/A',
                    'president' => $application->president_name ?? 'N/A',
                    'adviser' => $application->adviser_name ?? 'N/A',
                    'description' => $application->organization_description ?? 'No description available',
                    'status' => ucfirst($application->status),
                    'created_at' => $application->created_at ? $application->created_at->format('M d, Y') : 'N/A',
                    'updated_at' => $application->updated_at ? $application->updated_at->format('M d, Y') : 'N/A'
                ];
            }

            return response()->json([
                'success' => true,
                'data' => $details
            ]);

        } catch (\Exception $e) {
            Log::error('Error fetching organization details: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Unable to load organization details'
            ], 500);
        }
    }

    // =====================================================
    // ACCREDITATION SCHEDULE MANAGEMENT
    // =====================================================

    /**
     * Get accreditation schedule status and list
     */
    public function getAccreditationSchedule()
    {
        try {
            $schedules = \App\Models\AccreditationSchedule::orderBy('start_date', 'desc')->get();
            $activeSchedule = \App\Models\AccreditationSchedule::getActive();
            
            return response()->json([
                'success' => true,
                'data' => [
                    'schedules' => $schedules,
                    'active_schedule' => $activeSchedule,
                    'is_portal_open' => \App\Models\AccreditationSchedule::isPortalOpen(),
                    'current_term' => \App\Models\AccreditationSchedule::getCurrentTermName(),
                    'remaining_days' => \App\Models\AccreditationSchedule::getRemainingDays()
                ]
            ]);
        } catch (\Exception $e) {
            Log::error('Error fetching accreditation schedule: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Unable to load accreditation schedule'
            ], 500);
        }
    }

    /**
     * Create a new accreditation schedule
     */
    public function createAccreditationSchedule(\Illuminate\Http\Request $request)
    {
        try {
            $validated = $request->validate([
                'academic_year' => 'required|string|max:20',
                'semester' => 'required|string|max:50',
                'term_name' => 'required|string|max:100',
                'start_date' => 'required|date',
                'end_date' => 'required|date|after:start_date',
                'is_active' => 'boolean',
                'allow_new_applications' => 'boolean',
                'allow_resubmissions' => 'boolean',
                'description' => 'nullable|string'
            ]);

            // If this schedule is set to active, deactivate all others
            if ($request->boolean('is_active', false)) {
                \App\Models\AccreditationSchedule::where('is_active', true)->update(['is_active' => false]);
            }

            $schedule = \App\Models\AccreditationSchedule::create([
                'academic_year' => $validated['academic_year'],
                'semester' => $validated['semester'],
                'term_name' => $validated['term_name'],
                'start_date' => $validated['start_date'],
                'end_date' => $validated['end_date'],
                'is_active' => $request->boolean('is_active', false),
                'allow_new_applications' => $request->boolean('allow_new_applications', true),
                'allow_resubmissions' => $request->boolean('allow_resubmissions', true),
                'description' => $validated['description'] ?? null,
                'created_by' => session('user_name', 'SAS Admin')
            ]);

            Log::info('Accreditation schedule created', [
                'schedule_id' => $schedule->id,
                'term_name' => $schedule->term_name,
                'created_by' => session('user_name')
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Accreditation schedule created successfully',
                'data' => $schedule
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Error creating accreditation schedule: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Unable to create accreditation schedule'
            ], 500);
        }
    }

    /**
     * Update an existing accreditation schedule
     */
    public function updateAccreditationSchedule(\Illuminate\Http\Request $request, $id)
    {
        try {
            $schedule = \App\Models\AccreditationSchedule::findOrFail($id);
            
            $validated = $request->validate([
                'academic_year' => 'sometimes|string|max:20',
                'semester' => 'sometimes|string|max:50',
                'term_name' => 'sometimes|string|max:100',
                'start_date' => 'sometimes|date',
                'end_date' => 'sometimes|date',
                'is_active' => 'sometimes|boolean',
                'allow_new_applications' => 'sometimes|boolean',
                'allow_resubmissions' => 'sometimes|boolean',
                'description' => 'nullable|string'
            ]);

            // If activating this schedule, deactivate all others
            if ($request->has('is_active') && $request->boolean('is_active')) {
                \App\Models\AccreditationSchedule::where('id', '!=', $id)
                    ->where('is_active', true)
                    ->update(['is_active' => false]);
            }

            $schedule->update($validated);

            Log::info('Accreditation schedule updated', [
                'schedule_id' => $schedule->id,
                'term_name' => $schedule->term_name,
                'updated_by' => session('user_name')
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Accreditation schedule updated successfully',
                'data' => $schedule->fresh()
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Accreditation schedule not found'
            ], 404);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Error updating accreditation schedule: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Unable to update accreditation schedule'
            ], 500);
        }
    }

    /**
     * Delete an accreditation schedule
     */
    public function deleteAccreditationSchedule($id)
    {
        try {
            $schedule = \App\Models\AccreditationSchedule::findOrFail($id);
            
            // Check if there are any applications linked to this schedule
            $applicationCount = \App\Models\OrganizationApplication::where('accreditation_schedule_id', $id)->count();
            if ($applicationCount > 0) {
                return response()->json([
                    'success' => false,
                    'message' => "Cannot delete this schedule. There are {$applicationCount} applications linked to it."
                ], 400);
            }

            $termName = $schedule->term_name;
            $schedule->delete();

            Log::info('Accreditation schedule deleted', [
                'schedule_id' => $id,
                'term_name' => $termName,
                'deleted_by' => session('user_name')
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Accreditation schedule deleted successfully'
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Accreditation schedule not found'
            ], 404);
        } catch (\Exception $e) {
            Log::error('Error deleting accreditation schedule: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Unable to delete accreditation schedule'
            ], 500);
        }
    }

    /**
     * Toggle the portal status (quick open/close)
     */
    public function toggleAccreditationPortal(\Illuminate\Http\Request $request)
    {
        try {
            $activeSchedule = \App\Models\AccreditationSchedule::getActive();
            
            if ($request->boolean('open', false)) {
                // Opening the portal - need to specify or create a schedule
                if ($request->has('schedule_id')) {
                    $schedule = \App\Models\AccreditationSchedule::findOrFail($request->schedule_id);
                    $schedule->activate();
                    
                    return response()->json([
                        'success' => true,
                        'message' => 'Accreditation portal opened successfully',
                        'is_open' => true,
                        'active_schedule' => $schedule
                    ]);
                } else {
                    // Create a quick schedule if none specified
                    $now = now();
                    $academicYear = $now->month >= 6 ? $now->year . '-' . ($now->year + 1) : ($now->year - 1) . '-' . $now->year;
                    
                    $semester = '1st Semester';
                    if ($now->month >= 1 && $now->month <= 5) {
                        $semester = '2nd Semester';
                    } elseif ($now->month >= 6 && $now->month <= 7) {
                        $semester = 'Summer';
                    }
                    
                    // Deactivate all existing schedules
                    \App\Models\AccreditationSchedule::where('is_active', true)->update(['is_active' => false]);
                    
                    $schedule = \App\Models\AccreditationSchedule::create([
                        'academic_year' => $academicYear,
                        'semester' => $semester,
                        'term_name' => "{$semester} AY {$academicYear}",
                        'start_date' => $now->toDateString(),
                        'end_date' => $now->addMonth()->toDateString(),
                        'is_active' => true,
                        'allow_new_applications' => true,
                        'allow_resubmissions' => true,
                        'description' => 'Quick-opened accreditation period',
                        'created_by' => session('user_name', 'SAS Admin')
                    ]);
                    
                    return response()->json([
                        'success' => true,
                        'message' => 'Accreditation portal opened with new schedule',
                        'is_open' => true,
                        'active_schedule' => $schedule
                    ]);
                }
            } else {
                // Closing the portal
                if ($activeSchedule) {
                    $activeSchedule->deactivate();
                    
                    return response()->json([
                        'success' => true,
                        'message' => 'Accreditation portal closed successfully',
                        'is_open' => false
                    ]);
                } else {
                    return response()->json([
                        'success' => true,
                        'message' => 'Accreditation portal is already closed',
                        'is_open' => false
                    ]);
                }
            }
        } catch (\Exception $e) {
            Log::error('Error toggling accreditation portal: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Unable to toggle accreditation portal status'
            ], 500);
        }
    }
}