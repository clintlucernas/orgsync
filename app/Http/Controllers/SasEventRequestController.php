<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class SasEventRequestController extends Controller
{
    /**
     * Get all event requests for SAS review
     */
    public function index()
    {
        try {
            $events = DB::table('events as e')
                ->leftJoin('organization_details as od', 'e.orgs_id', '=', 'od.orgs_id')
                ->select([
                    'e.id',
                    'e.event_name',
                    'e.orgs_id',
                    DB::raw('COALESCE(od.orgs_name, "Unknown Organization") as organization_name'),
                    DB::raw('COALESCE(od.orgs_type, "Not Affiliated") as org_type'),
                    'e.start_date',
                    'e.end_date',
                    'e.location',
                    'e.description',
                    'e.overall_status',
                    'e.sas_status',
                    'e.adviser_status',
                    'e.dean_status',
                    'e.campus_director_status',
                    'e.created_at',
                    'e.updated_at'
                ])
                ->orderByRaw("CASE WHEN e.sas_status = 'pending' THEN 0 ELSE 1 END")
                ->orderBy('e.created_at', 'desc')
                ->get();

            return response()->json([
                'success' => true,
                'events' => $events
            ]);

        } catch (\Exception $e) {
            Log::error('Error fetching SAS event requests: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch event requests: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get concern requests for SAS review
     */
    public function getConcernRequests()
    {
        try {
            $concerns = DB::table('concern_requests')
                ->orderBy('created_at', 'desc')
                ->get();

            return response()->json([
                'success' => true,
                'concerns' => $concerns
            ]);
        } catch (\Exception $e) {
            Log::error('Error fetching concern requests for SAS: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Failed to load concern requests'], 500);
        }
    }

    /**
     * Process a concern request (approve/reject) by SAS
     */
    public function processConcernRequest(Request $request, $requestId)
    {
        try {
            $user = new \stdClass();
            $user->complete_name = session('complete_name', session('username'));

            $action = $request->input('action');
            $remarks = $request->input('remarks', '');

            $concern = DB::table('concern_requests')->where('request_id', $requestId)->first();
            if (!$concern) {
                return response()->json(['success' => false, 'message' => 'Request not found'], 404);
            }

            // SAS can approve even if adviser/dean pending depending on type; but follow standard: dean should have approved for departmental requests
            $newStatus = $action === 'approve' ? 'approved' : 'rejected';

            $updateData = [
                'sas_status' => $newStatus,
                'sas_approved_at' => now(),
                'sas_remarks' => $remarks,
                'updated_at' => now()
            ];

            if ($action === 'reject') {
                $updateData['status'] = 'rejected';
            }

            DB::table('concern_requests')->where('request_id', $requestId)->update($updateData);

            return response()->json(['success' => true, 'message' => $action === 'approve' ? 'Request approved by SAS' : 'Request rejected by SAS']);

        } catch (\Exception $e) {
            Log::error('Error processing concern request (SAS): ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Failed to process request'], 500);
        }
    }

    /**
     * Get specific event details
     */
    public function show($id)
    {
        try {
            $event = DB::table('events as e')
                ->leftJoin('organization_details as od', 'e.orgs_id', '=', 'od.orgs_id')
                ->where('e.id', $id)
                ->select([
                    'e.id',
                    'e.event_name',
                    'e.orgs_id',
                    DB::raw('COALESCE(od.orgs_name, "Unknown Organization") as organization_name'),
                    DB::raw('COALESCE(od.orgs_type, "Not Affiliated") as org_type'),
                    'e.start_date',
                    'e.end_date',
                    'e.location',
                    'e.description',
                    'e.overall_status',
                    'e.sas_status',
                    'e.adviser_status',
                    'e.dean_status',
                    'e.campus_director_status',
                    'e.letter_of_intent',
                    'e.letter_for_venue',
                    'e.letter_for_participation',
                    'e.outside_event_form',
                    'e.recommending_approval',
                    'e.created_at',
                    'e.updated_at'
                ])
                ->first();

            if (!$event) {
                return response()->json([
                    'success' => false,
                    'message' => 'Event not found'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'event' => $event
            ]);

        } catch (\Exception $e) {
            Log::error('Error fetching event details: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch event details: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Approve an event request
     */
    public function approve(Request $request, $id)
    {
        try {
            $event = DB::table('events')->where('id', $id)->first();

            if (!$event) {
                return response()->json([
                    'success' => false,
                    'message' => 'Event not found'
                ], 404);
            }

            $remarks = $request->input('remarks', 'Approved by SAS');
            $now = now();

            // Update event status
            DB::table('events')
                ->where('id', $id)
                ->update([
                    'sas_status' => 'approved',
                    'sas_approved_at' => $now,
                    'sas_remarks' => $remarks,
                    'updated_at' => $now
                ]);

            // Try to create/update signature record
            try {
                $existingSignature = DB::table('event_signatures')
                    ->where('event_id', $id)
                    ->where('signatory_role', 'sas')
                    ->first();

                $userId = session('user_id', 'SAS_ADMIN');
                $userName = session('complete_name', session('username', 'SAS Admin'));
                $userEmail = session('user_email', '');

                if ($existingSignature) {
                    DB::table('event_signatures')
                        ->where('id', $existingSignature->id)
                        ->update([
                            'signature_status' => 'signed',
                            'signatory_user_id' => $userId,
                            'signatory_name' => $userName,
                            'signatory_email' => $userEmail,
                            'comments' => $remarks,
                            'signed_at' => $now,
                            'updated_at' => $now
                        ]);
                } else {
                    DB::table('event_signatures')->insert([
                        'event_id' => $id,
                        'event_document_id' => null,
                        'signatory_role' => 'sas',
                        'signatory_user_id' => $userId,
                        'signatory_name' => $userName,
                        'signatory_email' => $userEmail,
                        'signature_status' => 'signed',
                        'signing_order' => 1,
                        'comments' => $remarks,
                        'signed_at' => $now,
                        'created_at' => $now,
                        'updated_at' => $now
                    ]);
                }
            } catch (\Exception $e) {
                Log::warning('Could not update event_signatures: ' . $e->getMessage());
            }

            Log::info('SAS approved event', [
                'event_id' => $id,
                'event_name' => $event->event_name,
                'remarks' => $remarks
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Event approved successfully'
            ]);

        } catch (\Exception $e) {
            Log::error('Error approving event: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to approve event: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Reject an event request
     */
    public function reject(Request $request, $id)
    {
        try {
            $event = DB::table('events')->where('id', $id)->first();

            if (!$event) {
                return response()->json([
                    'success' => false,
                    'message' => 'Event not found'
                ], 404);
            }

            $remarks = $request->input('remarks');
            if (!$remarks || strlen(trim($remarks)) < 5) {
                return response()->json([
                    'success' => false,
                    'message' => 'Please provide a reason for rejection'
                ], 400);
            }

            $now = now();

            // Update event status (defensive: only set columns that exist)
            $updateData = [
                'sas_status' => 'rejected',
                'overall_status' => 'rejected',
                'updated_at' => $now
            ];

            if (\Illuminate\Support\Facades\Schema::hasColumn('events', 'sas_rejected_at')) {
                $updateData['sas_rejected_at'] = $now;
            }

            if (\Illuminate\Support\Facades\Schema::hasColumn('events', 'sas_remarks')) {
                $updateData['sas_remarks'] = $remarks;
            }

            DB::table('events')->where('id', $id)->update($updateData);

            // Try to create/update signature record
            try {
                $existingSignature = DB::table('event_signatures')
                    ->where('event_id', $id)
                    ->where('signatory_role', 'sas')
                    ->first();

                $userId = session('user_id', 'SAS_ADMIN');
                $userName = session('complete_name', session('username', 'SAS Admin'));
                $userEmail = session('user_email', '');

                if ($existingSignature) {
                    DB::table('event_signatures')
                        ->where('id', $existingSignature->id)
                        ->update([
                            'signature_status' => 'declined',
                            'signatory_user_id' => $userId,
                            'signatory_name' => $userName,
                            'signatory_email' => $userEmail,
                            'comments' => $remarks,
                            'signed_at' => $now,
                            'updated_at' => $now
                        ]);
                } else {
                    DB::table('event_signatures')->insert([
                        'event_id' => $id,
                        'event_document_id' => null,
                        'signatory_role' => 'sas',
                        'signatory_user_id' => $userId,
                        'signatory_name' => $userName,
                        'signatory_email' => $userEmail,
                        'signature_status' => 'declined',
                        'signing_order' => 1,
                        'comments' => $remarks,
                        'signed_at' => $now,
                        'created_at' => $now,
                        'updated_at' => $now
                    ]);
                }
            } catch (\Exception $e) {
                Log::warning('Could not update event_signatures: ' . $e->getMessage());
            }

            Log::info('SAS rejected event', [
                'event_id' => $id,
                'event_name' => $event->event_name,
                'remarks' => $remarks
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Event rejected'
            ]);

        } catch (\Exception $e) {
            Log::error('Error rejecting event: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to reject event: ' . $e->getMessage()
            ], 500);
        }
    }
}
