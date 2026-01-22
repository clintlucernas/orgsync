<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class ConcernsController extends Controller
{
    /**
     * Get pending concern requests for the organization
     */
    public function index(Request $request)
    {
        try {
            $orgsId = session('orgs_id');
            
            if (!$orgsId) {
                return response()->json([
                    'success' => false,
                    'message' => 'Organization not found'
                ], 403);
            }

            $concerns = DB::table('concern_requests')
                ->where('orgs_id', $orgsId)
                ->orderBy('created_at', 'desc')
                ->get();

            return response()->json([
                'success' => true,
                'concerns' => $concerns
            ]);

        } catch (\Exception $e) {
            Log::error('Error fetching concerns: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to load concerns'
            ], 500);
        }
    }

    /**
     * Get officers for the organization
     */
    public function getOfficers(Request $request)
    {
        try {
            // Allow orgs_id via query parameter (so callers can request officers for other orgs)
            $orgsId = $request->input('orgs_id', session('orgs_id'));
            
            if (!$orgsId) {
                return response()->json([
                    'success' => false,
                    'message' => 'Organization not found'
                ], 404);
            }

            // Get organization details first (try organization_details, then fallback to organization_applications)
            $orgDetails = DB::table('organization_details')
                ->where('orgs_id', $orgsId)
                ->first();

            if (!$orgDetails) {
                // Try organization_applications (orgsync_organization_id)
                $orgApp = DB::table('organization_applications')
                    ->where('orgsync_organization_id', $orgsId)
                    ->first();

                if ($orgApp) {
                    $orgDetails = (object)[
                        'orgs_college' => $orgApp->organization_college ?? null,
                        'orgs_type' => $orgApp->organization_type ?? null
                    ];
                }
            }

            if (!$orgDetails) {
                return response()->json([
                    'success' => false,
                    'message' => 'Organization details not found'
                ], 404);
            }

            // Get officers from orgsofficers joined with orgsofficers_details
            $officers = DB::table('orgsofficers')
                ->join('orgsofficers_details', 'orgsofficers.offi_det_id', '=', 'orgsofficers_details.offi_det_id')
                ->where('orgsofficers.orgs_id', $orgsId)
                ->select(
                    'orgsofficers.id',
                    'orgsofficers.stud_id_number',
                    'orgsofficers.stud_full_name',
                    'orgsofficers_details.offi_det_id',
                    'orgsofficers_details.offi_det_position',
                    'orgsofficers_details.offi_det_program',
                    'orgsofficers_details.offi_det_email',
                    'orgsofficers_details.offi_det_contact',
                    'orgsofficers_details.offi_det_college',
                    'orgsofficers_details.offi_det_section',
                    'orgsofficers_details.offi_det_department',
                    'orgsofficers_details.offi_det_cor_path',
                    'orgsofficers_details.offi_det_signature_path'
                )
                ->get();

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
     * Submit request for changing organization officers
     */
    public function submitOfficerChange(Request $request)
    {
        try {
            $orgsId = session('orgs_id');
            
            if (!$orgsId) {
                return response()->json([
                    'success' => false,
                    'message' => 'Organization not found'
                ], 403);
            }

            $validated = $request->validate([
                'request_type' => 'required|in:add,remove,update',
                'officer_name' => 'nullable|string|max:255',
                'officer_position' => 'nullable|string|max:100',
                'officer_student_id' => 'nullable|string|max:50',
                'officer_email' => 'nullable|email|max:255',
                'officer_contact' => 'nullable|string|max:50',
                'officer_program' => 'nullable|string|max:100',
                'current_officer_id' => 'nullable|string|max:20',
                'reason' => 'required|string|max:1000',
                'supporting_document' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:10240',
            ]);

            // Additional validation based on request type
            if ($validated['request_type'] === 'add' || $validated['request_type'] === 'update') {
                if (empty($validated['officer_name']) || empty($validated['officer_position'])) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Officer name and position are required for add/update requests'
                    ], 422);
                }
            }

            if ($validated['request_type'] === 'remove' || $validated['request_type'] === 'update') {
                if (empty($validated['current_officer_id'])) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Current officer selection is required for remove/update requests'
                    ], 422);
                }
            }

            // Get organization info
            $organization = DB::table('organization_applications')
                ->where('orgsync_organization_id', $orgsId)
                ->first();

            // Get organization details for college
            $orgDetails = DB::table('organization_details')
                ->where('orgs_id', $orgsId)
                ->first();

            // Handle file upload
            $documentPath = null;
            if ($request->hasFile('supporting_document')) {
                $documentPath = $request->file('supporting_document')
                    ->store('concern_documents', 'public');
            }

            // Generate request ID
            $requestSeq = DB::table('concern_requests')->max('id') + 1;
            $requestId = 'CR' . str_pad($requestSeq, 6, '0', STR_PAD_LEFT);

            // Insert concern request with signatory fields
            DB::table('concern_requests')->insert([
                'request_id' => $requestId,
                'orgs_id' => $orgsId,
                'organization_name' => $organization->organization_name ?? 'Unknown',
                'college' => $orgDetails->orgs_college ?? $orgDetails->orgs_type ?? null,
                'concern_type' => 'officer_change',
                'request_type' => $validated['request_type'],
                'officer_name' => $validated['officer_name'] ?? null,
                'officer_position' => $validated['officer_position'] ?? null,
                'officer_student_id' => $validated['officer_student_id'] ?? null,
                'officer_email' => $validated['officer_email'] ?? null,
                'officer_contact' => $validated['officer_contact'] ?? null,
                'officer_program' => $validated['officer_program'] ?? null,
                'current_officer_id' => $validated['current_officer_id'] ?? null,
                'reason' => $validated['reason'],
                'supporting_document' => $documentPath,
                'status' => 'pending',
                'adviser_status' => 'pending',
                'dean_status' => 'pending',
                'sas_status' => 'pending',
                'campus_director_status' => 'pending',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            Log::info('Officer change request submitted', [
                'request_id' => $requestId,
                'orgs_id' => $orgsId,
                'type' => $validated['request_type']
            ]);

            // Create an org_letters entry and signatory routing using SignatoryRoutingService so routing follows organization type
            try {
                $orgLetter = \App\Models\OrgLetter::create([
                    'orgs_id' => $orgsId,
                    'document_type' => 'Officer Change Request - ' . $requestId,
                    'document_category' => 'concern',
                    'original_file_path' => $documentPath,
                    'status' => 'pending',
                    'doc_created_at' => now(),
                    'concern_request_id' => $requestId,
                    'remarks' => 'concern_request_id:' . $requestId
                ]);

                $routingService = new \App\Services\SignatoryRoutingService();
                $routingService->createRoutingForDocument($orgLetter->document_id, (object)[
                    'organization_name' => $organization->organization_name ?? null,
                    'orgs_id' => $orgsId,
                    'organization_type' => $orgDetails->orgs_type ?? null,
                    'college_id' => $orgDetails->college_id ?? null
                ], 'officer_change');
            } catch (\Exception $e) {
                Log::warning('Failed to create org letter/routing for concern request: ' . $e->getMessage());
            }

            return response()->json([
                'success' => true,
                'message' => 'Officer change request submitted successfully. It will follow the standard signatory routing for this organization.',
                'request_id' => $requestId
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Error submitting officer change request: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to submit request: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Submit request for changing organization adviser
     */
    public function submitAdviserChange(Request $request)
    {
        try {
            $orgsId = session('orgs_id');
            
            if (!$orgsId) {
                return response()->json([
                    'success' => false,
                    'message' => 'Organization not found'
                ], 403);
            }

            $validated = $request->validate([
                'current_adviser_name' => 'required|string|max:255',
                'new_adviser_name' => 'required|string|max:255',
                'new_adviser_email' => 'required|email|max:255',
                'new_adviser_department' => 'nullable|string|max:100',
                'new_adviser_contact' => 'nullable|string|max:50',
                'reason' => 'required|string|max:1000',
                'resignation_letter' => 'required|file|mimes:pdf,doc,docx|max:10240',
                'supporting_document' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:10240',
            ]);

            // Get organization info
            $organization = DB::table('organization_applications')
                ->where('orgsync_organization_id', $orgsId)
                ->first();

            // Get organization details for college
            $orgDetails = DB::table('organization_details')
                ->where('orgs_id', $orgsId)
                ->first();

            // Handle resignation letter upload (required)
            $resignationLetterPath = null;
            if ($request->hasFile('resignation_letter')) {
                $resignationLetterPath = $request->file('resignation_letter')
                    ->store('concern_documents/resignation_letters', 'public');
            }

            // Handle optional supporting document
            $documentPath = null;
            if ($request->hasFile('supporting_document')) {
                $documentPath = $request->file('supporting_document')
                    ->store('concern_documents', 'public');
            }

            // Generate request ID
            $requestSeq = DB::table('concern_requests')->max('id') + 1;
            $requestId = 'CR' . str_pad($requestSeq, 6, '0', STR_PAD_LEFT);

            // Insert concern request with signatory fields
            DB::table('concern_requests')->insert([
                'request_id' => $requestId,
                'orgs_id' => $orgsId,
                'organization_name' => $organization->organization_name ?? 'Unknown',
                'college' => $orgDetails->orgs_college ?? $orgDetails->orgs_type ?? null,
                'concern_type' => 'adviser_change',
                'current_adviser_name' => $validated['current_adviser_name'],
                'new_adviser_name' => $validated['new_adviser_name'],
                'new_adviser_email' => $validated['new_adviser_email'],
                'new_adviser_department' => $validated['new_adviser_department'] ?? null,
                'new_adviser_contact' => $validated['new_adviser_contact'] ?? null,
                'reason' => $validated['reason'],
                'resignation_letter' => $resignationLetterPath,
                'supporting_document' => $documentPath,
                'status' => 'pending',
                'adviser_status' => 'pending',
                'dean_status' => 'pending',
                'sas_status' => 'pending',
                'campus_director_status' => 'pending',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            Log::info('Adviser change request submitted', [
                'request_id' => $requestId,
                'orgs_id' => $orgsId
            ]);

            // Create an org_letters entry and signatory routing using SignatoryRoutingService so routing follows organization type
            try {
                $primaryDoc = $resignationLetterPath ?: $documentPath;
                $orgLetter = \App\Models\OrgLetter::create([
                    'orgs_id' => $orgsId,
                    'document_type' => 'Adviser Change Request - ' . $requestId,
                    'document_category' => 'concern',
                    'original_file_path' => $primaryDoc,
                    'status' => 'pending',
                    'doc_created_at' => now(),
                    'concern_request_id' => $requestId,
                    'remarks' => 'concern_request_id:' . $requestId
                ]);

                $routingService = new \App\Services\SignatoryRoutingService();
                $routingService->createRoutingForDocument($orgLetter->document_id, (object)[
                    'organization_name' => $organization->organization_name ?? null,
                    'orgs_id' => $orgsId,
                    'organization_type' => $orgDetails->orgs_type ?? null,
                    'college_id' => $orgDetails->college_id ?? null
                ], 'adviser_change');
            } catch (\Exception $e) {
                Log::warning('Failed to create org letter/routing for concern request: ' . $e->getMessage());
            }

            return response()->json([
                'success' => true,
                'message' => 'Adviser change request submitted successfully. It will follow the standard signatory routing for this organization.',
                'request_id' => $requestId
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Error submitting adviser change request: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to submit request: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Approve or reject a concern request (for signatories)
     */
    public function processRequest(Request $request, $requestId)
    {
        try {
            $userRole = strtolower(session('user_role', ''));
            $action = $request->input('action'); // 'approve' or 'reject'
            $remarks = $request->input('remarks', '');

            $concernRequest = DB::table('concern_requests')
                ->where('request_id', $requestId)
                ->first();

            if (!$concernRequest) {
                return response()->json([
                    'success' => false,
                    'message' => 'Request not found'
                ], 404);
            }

            // Try to process via new signatory routing flow (returns null to fall back to legacy sequence)
            $routingResult = $this->processRoutingStep($requestId, $action, $remarks);
            if (is_array($routingResult)) {
                if (isset($routingResult['status'])) {
                    return response()->json(['success' => $routingResult['success'], 'message' => $routingResult['message']], $routingResult['status']);
                }
                return response()->json(['success' => $routingResult['success'], 'message' => $routingResult['message']]);
            }

            // Fallback legacy approval sequence mapping (Adviser -> Dean -> SAS -> Campus Director)
            $statusField = null;
            $approvedAtField = null;
            $remarksField = null;

            if (in_array($userRole, ['adviser', 'faculty_adviser'])) {
                $statusField = 'adviser_status';
                $approvedAtField = 'adviser_approved_at';
                $remarksField = 'adviser_remarks';
            } elseif (in_array($userRole, ['dean', 'college_dean'])) {
                // Check if adviser approved first
                if ($concernRequest->adviser_status !== 'approved') {
                    return response()->json([
                        'success' => false,
                        'message' => 'Adviser approval is required first'
                    ], 400);
                }
                $statusField = 'dean_status';
                $approvedAtField = 'dean_approved_at';
                $remarksField = 'dean_remarks';
            } elseif (in_array($userRole, ['sas', 'sas_admin', 'sas_staff'])) {
                // Check if dean approved first
                if ($concernRequest->dean_status !== 'approved') {
                    return response()->json([
                        'success' => false,
                        'message' => 'Dean approval is required first'
                    ], 400);
                }
                $statusField = 'sas_status';
                $approvedAtField = 'sas_approved_at';
                $remarksField = 'sas_remarks';
            } elseif (in_array($userRole, ['director', 'campus_director'])) {
                // Check if SAS approved first
                if ($concernRequest->sas_status !== 'approved') {
                    return response()->json([
                        'success' => false,
                        'message' => 'SAS approval is required first'
                    ], 400);
                }
                $statusField = 'campus_director_status';
                $approvedAtField = 'campus_director_approved_at';
                $remarksField = 'campus_director_remarks';
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized to process this request'
                ], 403);
            }

            // Update the signatory status
            $updateData = [
                $statusField => $newStatus,
                $approvedAtField => now(),
                $remarksField => $remarks,
                'updated_at' => now()
            ];

            // If rejected, update overall status
            if ($action === 'reject') {
                $updateData['status'] = 'rejected';
            }

            // If campus director approves, mark as fully approved
            if ($statusField === 'campus_director_status' && $action === 'approve') {
                $updateData['status'] = 'approved';
                $updateData['reviewed_at'] = now();
                $updateData['reviewed_by'] = session('user_name', 'System');
            }

            DB::table('concern_requests')
                ->where('request_id', $requestId)
                ->update($updateData);

            // If fully approved, process the change
            if ($statusField === 'campus_director_status' && $action === 'approve') {
                $this->processFinalApproval($concernRequest);
            }

            Log::info('Concern request processed', [
                'request_id' => $requestId,
                'action' => $action,
                'by_role' => $userRole
            ]);

            return response()->json([
                'success' => true,
                'message' => $action === 'approve' 
                    ? 'Request approved successfully' 
                    : 'Request rejected'
            ]);

        } catch (\Exception $e) {
            Log::error('Error processing concern request: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to process request: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Process final approval - update officers/adviser
     */
    private function processFinalApproval($concernRequest)
    {
        if ($concernRequest->concern_type === 'officer_change') {
            $this->processOfficerChange($concernRequest);
        } elseif ($concernRequest->concern_type === 'adviser_change') {
            $this->processAdviserChange($concernRequest);
        }
    }

    /**
     * Process routing step using SignatoryRoutingService for concern requests if present
     * Returns an array response (success or error) to be returned directly from controller, or null to continue fallback
     */
    private function processRoutingStep($requestId, $action, $remarks)
    {
        try {
            // Prefer explicit column link if present
            $orgLetter = DB::table('org_letters')
                ->where('concern_request_id', $requestId)
                ->first();
            if (!$orgLetter) {
                // Legacy fallback: look up by remarks pattern
                $orgLetter = DB::table('org_letters')
                    ->where('remarks', 'like', '%concern_request_id:' . $requestId . "%")
                    ->first();
            }

            if (!$orgLetter) {
                return null; // no routing entry, caller should use fallback
            }

            $routingService = new \App\Services\SignatoryRoutingService();
            $documentId = $orgLetter->document_id;
            $currentStep = $routingService->getCurrentPendingSignatory($documentId);

            if (!$currentStep) {
                return ['success' => false, 'message' => 'No pending signatory step for this request', 'status' => 400];
            }

            // Map session user role to expected signatory role
            $userRole = strtolower(session('user_role', ''));
            $roleMap = [
                'adviser' => 'Adviser',
                'faculty_adviser' => 'Adviser',
                'dean' => 'College Dean',
                'college_dean' => 'College Dean',
                'sas' => 'SAS',
                'sas_admin' => 'SAS',
                'sas_staff' => 'SAS',
                'director' => 'Campus Director',
                'campus_director' => 'Campus Director'
            ];

            $expectedRole = $currentStep->signatory_role;
            $userId = session('user_id');
            $authorized = false;

            if ($currentStep->signatory_user_id) {
                $authorized = ($currentStep->signatory_user_id === $userId);
            } else {
                $mapped = $roleMap[$userRole] ?? null;
                $authorized = $mapped && strcasecmp($mapped, $expectedRole) === 0;
            }

            if (!$authorized) {
                return ['success' => false, 'message' => 'Unauthorized to process this request', 'status' => 403];
            }

            if ($action === 'approve') {
                $ok = $routingService->approveCurrentStep($documentId, $userId, $remarks);
            } else {
                $ok = $routingService->rejectCurrentStep($documentId, $userId, $remarks);
            }

            if (!$ok) {
                return ['success' => false, 'message' => 'Failed to ' . $action . ' the request', 'status' => 500];
            }

            // Update concern request role-specific fields
            $roleToField = [
                'Adviser' => ['field' => 'adviser_status', 'at' => 'adviser_approved_at', 'remarks' => 'adviser_remarks'],
                'College Dean' => ['field' => 'dean_status', 'at' => 'dean_approved_at', 'remarks' => 'dean_remarks'],
                'SAS' => ['field' => 'sas_status', 'at' => 'sas_approved_at', 'remarks' => 'sas_remarks'],
                'Campus Director' => ['field' => 'campus_director_status', 'at' => 'campus_director_approved_at', 'remarks' => 'campus_director_remarks']
            ];

            $fields = $roleToField[$expectedRole] ?? null;

            if ($fields) {
                $update = [
                    $fields['field'] => ($action === 'approve' ? 'approved' : 'rejected'),
                    $fields['at'] => now(),
                    $fields['remarks'] => $remarks,
                    'updated_at' => now()
                ];
                if ($action === 'reject') {
                    $update['status'] = 'rejected';
                }

                DB::table('concern_requests')->where('request_id', $requestId)->update($update);
            }

            // If fully approved now, mark and process final approval
            $remaining = \App\Models\SignatoryRouting::where('document_id', $documentId)->where('status', '!=', 'approved')->count();
            if ($remaining === 0 && $action === 'approve') {
                DB::table('concern_requests')->where('request_id', $requestId)->update(['status' => 'approved', 'reviewed_at' => now(), 'reviewed_by' => session('user_name', 'System')]);
                $concernRequest = DB::table('concern_requests')->where('request_id', $requestId)->first();
                $this->processFinalApproval($concernRequest);
            }

            return ['success' => true, 'message' => $action === 'approve' ? 'Request approved successfully' : 'Request rejected'];

        } catch (\Exception $e) {
            Log::error('Error processing routing step: ' . $e->getMessage());
            return ['success' => false, 'message' => 'Failed to process routing step: ' . $e->getMessage(), 'status' => 500];
        }
    }

    /**
     * Process officer change after full approval
     */
    private function processOfficerChange($concernRequest)
    {
        try {
            $orgsId = $concernRequest->orgs_id;
            
            // Get organization details
            $orgDetails = DB::table('organization_details')
                ->where('orgs_id', $orgsId)
                ->first();

            if ($concernRequest->request_type === 'remove' && $concernRequest->current_officer_id) {
                // Remove the officer
                DB::table('orgsofficers')
                    ->where('orgs_id', $orgsId)
                    ->where('id', $concernRequest->current_officer_id)
                    ->delete();

                Log::info('Officer removed', [
                    'orgs_id' => $orgsId,
                    'officer_id' => $concernRequest->current_officer_id
                ]);
            } elseif ($concernRequest->request_type === 'add') {
                // Generate officer detail ID
                $offiDetSeq = DB::table('orgsofficers_details')->max('id') + 1;
                $offiDetId = 'OFD' . str_pad($offiDetSeq, 5, '0', STR_PAD_LEFT);

                // Insert officer details
                DB::table('orgsofficers_details')->insert([
                    'offi_det_id' => $offiDetId,
                    'stud_id_number' => $concernRequest->officer_student_id ?? 'NEW-' . time(),
                    'offi_det_college' => $orgDetails->orgs_college ?? $orgDetails->orgs_type ?? 'Unknown',
                    'offi_det_program' => $concernRequest->officer_program,
                    'offi_det_position' => $concernRequest->officer_position,
                    'offi_det_contact' => $concernRequest->officer_contact,
                    'offi_det_email' => $concernRequest->officer_email,
                    'offi_det_created_at' => now(),
                    'offi_det_updated_at' => now()
                ]);

                // Insert officer record
                DB::table('orgsofficers')->insert([
                    'stud_id_number' => $concernRequest->officer_student_id ?? 'NEW-' . time(),
                    'orgs_id' => $orgsId,
                    'offi_det_id' => $offiDetId,
                    'orgs_details_id' => $orgDetails->orgs_details_id,
                    'stud_full_name' => $concernRequest->officer_name,
                    'stud_created_at' => now(),
                    'stud_updated_at' => now()
                ]);

                Log::info('Officer added', [
                    'orgs_id' => $orgsId,
                    'officer_name' => $concernRequest->officer_name
                ]);
            } elseif ($concernRequest->request_type === 'update' && $concernRequest->current_officer_id) {
                // Remove old officer first
                DB::table('orgsofficers')
                    ->where('orgs_id', $orgsId)
                    ->where('id', $concernRequest->current_officer_id)
                    ->delete();

                // Add new officer
                $offiDetSeq = DB::table('orgsofficers_details')->max('id') + 1;
                $offiDetId = 'OFD' . str_pad($offiDetSeq, 5, '0', STR_PAD_LEFT);

                DB::table('orgsofficers_details')->insert([
                    'offi_det_id' => $offiDetId,
                    'stud_id_number' => $concernRequest->officer_student_id ?? 'NEW-' . time(),
                    'offi_det_college' => $orgDetails->orgs_college ?? $orgDetails->orgs_type ?? 'Unknown',
                    'offi_det_program' => $concernRequest->officer_program,
                    'offi_det_position' => $concernRequest->officer_position,
                    'offi_det_contact' => $concernRequest->officer_contact,
                    'offi_det_email' => $concernRequest->officer_email,
                    'offi_det_created_at' => now(),
                    'offi_det_updated_at' => now()
                ]);

                DB::table('orgsofficers')->insert([
                    'stud_id_number' => $concernRequest->officer_student_id ?? 'NEW-' . time(),
                    'orgs_id' => $orgsId,
                    'offi_det_id' => $offiDetId,
                    'orgs_details_id' => $orgDetails->orgs_details_id,
                    'stud_full_name' => $concernRequest->officer_name,
                    'stud_created_at' => now(),
                    'stud_updated_at' => now()
                ]);

                Log::info('Officer updated/replaced', [
                    'orgs_id' => $orgsId,
                    'old_officer_id' => $concernRequest->current_officer_id,
                    'new_officer_name' => $concernRequest->officer_name
                ]);
            }
        } catch (\Exception $e) {
            Log::error('Error processing officer change: ' . $e->getMessage());
        }
    }

    /**
     * Process adviser change after full approval - send invitation to new adviser
     */
    private function processAdviserChange($concernRequest)
    {
        try {
            $orgsId = $concernRequest->orgs_id;

            // Update organization details with new adviser name
            DB::table('organization_details')
                ->where('orgs_id', $orgsId)
                ->update([
                    'orgs_adviser' => $concernRequest->new_adviser_name,
                    'orgs_updated_at' => now()
                ]);

            // Also update organization_applications if exists
            DB::table('organization_applications')
                ->where('orgsync_organization_id', $orgsId)
                ->update([
                    'adviser_name' => $concernRequest->new_adviser_name,
                    'adviser_email' => $concernRequest->new_adviser_email,
                    'updated_at' => now()
                ]);

            // Send invitation email to new adviser
            $this->sendAdviserInvitation($concernRequest);

            Log::info('Adviser change processed', [
                'orgs_id' => $orgsId,
                'new_adviser' => $concernRequest->new_adviser_name,
                'new_adviser_email' => $concernRequest->new_adviser_email
            ]);

        } catch (\Exception $e) {
            Log::error('Error processing adviser change: ' . $e->getMessage());
        }
    }

    /**
     * Send invitation email to new adviser
     */
    private function sendAdviserInvitation($concernRequest)
    {
        try {
            // Get organization info
            $organization = DB::table('organization_applications')
                ->where('orgsync_organization_id', $concernRequest->orgs_id)
                ->first();

            // Generate invitation token
            $invitationToken = bin2hex(random_bytes(32));
            $expiresAt = now()->addDays(7);

            // Store invitation (you may need to create an invitations table)
            // For now, we'll use a simple approach
            $inviteLink = url('/adviser/register?token=' . $invitationToken . '&email=' . urlencode($concernRequest->new_adviser_email));

            // Send email
            Mail::send([], [], function ($message) use ($concernRequest, $organization, $inviteLink) {
                $message->to($concernRequest->new_adviser_email, $concernRequest->new_adviser_name)
                    ->subject('Invitation to be Faculty Adviser - ' . ($organization->organization_name ?? 'Organization'))
                    ->html("
                        <h2>Faculty Adviser Invitation</h2>
                        <p>Dear {$concernRequest->new_adviser_name},</p>
                        <p>You have been invited to become the Faculty Adviser for <strong>" . ($organization->organization_name ?? 'an organization') . "</strong> on OrgSync+.</p>
                        <p>Please click the link below to create your adviser account:</p>
                        <p><a href='{$inviteLink}' style='background: #7c3aed; color: white; padding: 12px 24px; text-decoration: none; border-radius: 8px; display: inline-block;'>Create Adviser Account</a></p>
                        <p>This invitation expires in 7 days.</p>
                        <p>If you did not expect this invitation, please ignore this email.</p>
                        <p>Best regards,<br>OrgSync+ Team</p>
                    ");
            });

            Log::info('Adviser invitation email sent', [
                'to' => $concernRequest->new_adviser_email
            ]);

        } catch (\Exception $e) {
            Log::error('Error sending adviser invitation: ' . $e->getMessage());
        }
    }
}
