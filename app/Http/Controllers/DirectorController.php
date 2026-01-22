<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Services\EventNotificationService;

class DirectorController extends Controller
{
    /**
     * Event notification service instance
     */
    protected $notificationService;
    
    public function __construct()
    {
        $this->notificationService = new EventNotificationService();
    }
    
    /**
     * Get the session-based user
     */
    private function getSessionUser()
    {
        $user = new \stdClass();
        $user->user_id = session('user_id');
        $user->username = session('username');
        $user->user_role = session('user_role');
        $user->complete_name = session('complete_name');
        $user->department = session('department');
        $user->organization = session('organization');
        $user->user_email = session('user_email');
        $user->signature_pin = null;
        
        // Try to get additional user data from database
        if (session('username')) {
            $dbUser = DB::table('users')
                ->where('username', session('username'))
                ->first();
            
            if ($dbUser) {
                $user->user_id = $dbUser->user_id;
                $user->complete_name = $dbUser->complete_name ?? $user->complete_name;
                $user->department = $dbUser->department ?? $user->department;
                $user->organization = $dbUser->organization ?? $user->organization;
                $user->user_email = $dbUser->user_email ?? $user->user_email;
                $user->signature_pin = $dbUser->signature_pin ?? null;
            } else {
                // For secure credential users, check secure_user_settings table
                $secureSettings = DB::table('secure_user_settings')
                    ->where('username', session('username'))
                    ->first();
                    
                if ($secureSettings) {
                    $user->signature_pin = $secureSettings->signature_pin ?? null;
                }
            }
        }
        
        return $user;
    }

    /**
     * Get all event requests for the campus director
     * Shows events that have been approved by adviser (ONGOING status)
     */
    public function getEventRequests()
    {
        try {
            $user = $this->getSessionUser();
            
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not authenticated'
                ], 401);
            }
            
            Log::info('Director fetching event requests', [
                'user_id' => $user->user_id,
                'username' => $user->username,
                'role' => $user->user_role
            ]);
            
            // Get all events for director to view
            $events = DB::table('events as e')
                ->leftJoin('organization_details as od', 'e.orgs_id', '=', 'od.orgs_id')
                ->select([
                    'e.id',
                    'e.event_name',
                    'e.orgs_id',
                    DB::raw('COALESCE(od.orgs_name, "Unknown Organization") as organization_name'),
                    DB::raw('COALESCE(od.orgs_college, "") as organization_college'),
                    'e.location',
                    'e.start_date',
                    'e.end_date',
                    'e.description',
                    'e.is_sdg_aligned',
                    'e.selected_sdgs',
                    'e.overall_status',
                    'e.adviser_status',
                    'e.sas_status',
                    'e.dean_status',
                    'e.campus_director_status',
                    'e.other_documents as documents',
                    'e.created_at as submitted_at'
                ])
                ->orderBy('e.created_at', 'desc')
                ->get()
                ->map(function ($event) {
                    return [
                        'id' => $event->id,
                        'event_name' => $event->event_name,
                        'organization_name' => $event->organization_name,
                        'organization_college' => $event->organization_college ?? 'N/A',
                        'event_type' => 'inside',
                        'location' => $event->location,
                        'start_date' => $event->start_date ? date('M d, Y', strtotime($event->start_date)) : 'N/A',
                        'end_date' => $event->end_date ? date('M d, Y', strtotime($event->end_date)) : 'N/A',
                        'overall_status' => $event->overall_status ?? 'pending',
                        'status' => $event->overall_status ?? 'pending',
                        'adviser_status' => $event->adviser_status ?? 'pending',
                        'sas_status' => $event->sas_status ?? 'pending',
                        'dean_status' => $event->dean_status ?? 'pending',
                        'campus_director_status' => $event->campus_director_status ?? 'pending',
                        'submitted_at' => $event->submitted_at ? date('M d, Y h:i A', strtotime($event->submitted_at)) : 'N/A',
                    ];
                });

            Log::info('Director events found', ['count' => $events->count()]);

            return response()->json([
                'success' => true,
                'events' => $events
            ]);

        } catch (\Exception $e) {
            Log::error('Error fetching director event requests: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());
            return response()->json([
                'success' => false,
                'message' => 'Error fetching event requests: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get concern requests for Director review (all concerns)
     */
    public function getConcernRequests()
    {
        try {
            $user = $this->getSessionUser();
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not authenticated'
                ], 401);
            }

            $concerns = DB::table('concern_requests')
                ->orderBy('created_at', 'desc')
                ->get();

            return response()->json([
                'success' => true,
                'concerns' => $concerns
            ]);
        } catch (\Exception $e) {
            Log::error('Error fetching concern requests for director: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to load concern requests'
            ], 500);
        }
    }

    /**
     * Process a concern request (approve/reject) by Director
     */
    public function processConcernRequest(Request $request, $requestId)
    {
        try {
            $user = $this->getSessionUser();
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not authenticated'
                ], 401);
            }

            $action = $request->input('action');
            $remarks = $request->input('remarks', '');

            $concern = DB::table('concern_requests')->where('request_id', $requestId)->first();
            if (!$concern) {
                return response()->json(['success' => false, 'message' => 'Request not found'], 404);
            }

            // Director can only act after SAS approval
            if ($concern->sas_status !== 'approved') {
                return response()->json(['success' => false, 'message' => 'SAS approval is required first'], 400);
            }

            $newStatus = $action === 'approve' ? 'approved' : 'rejected';

            $updateData = [
                'campus_director_status' => $newStatus,
                'campus_director_approved_at' => now(),
                'campus_director_remarks' => $remarks,
                'updated_at' => now()
            ];

            if ($action === 'approve') {
                $updateData['status'] = 'approved';
                $updateData['reviewed_at'] = now();
                $updateData['reviewed_by'] = $user->complete_name ?? session('username');
            } else {
                $updateData['status'] = 'rejected';
            }

            DB::table('concern_requests')->where('request_id', $requestId)->update($updateData);

            return response()->json(['success' => true, 'message' => $action === 'approve' ? 'Request approved' : 'Request rejected']);

        } catch (\Exception $e) {
            Log::error('Error processing concern request (director): ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Failed to process request'], 500);
        }
    }

    /**
     * Get event details for director
     */
    public function getEventDetails($eventId)
    {
        try {
            $user = $this->getSessionUser();
            
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not authenticated'
                ], 401);
            }
            
            // Get event from the database
            $event = DB::table('events as e')
                ->leftJoin('organization_details as od', 'e.orgs_id', '=', 'od.orgs_id')
                ->where('e.id', $eventId)
                ->select([
                    'e.id',
                    'e.event_name',
                    'e.orgs_id',
                    DB::raw('COALESCE(od.orgs_name, "Unknown Organization") as organization_name'),
                    DB::raw('COALESCE(od.orgs_type, "") as organization_college'),
                    DB::raw('CASE WHEN LOWER(od.orgs_type) = "not affiliated" THEN "unified" ELSE "departmental" END as organization_type'),
                    'e.location',
                    'e.description',
                    'e.start_date',
                    'e.end_date',
                    'e.is_sdg_aligned',
                    'e.selected_sdgs',
                    'e.overall_status as status',
                    'e.adviser_status',
                    'e.sas_status',
                    'e.dean_status',
                    'e.campus_director_status',
                    'e.event_type',
                    'e.letter_of_intent',
                    'e.letter_for_venue',
                    'e.letter_for_participation',
                    'e.outside_event_form',
                    'e.recommending_approval',
                    'e.other_documents as documents',
                    'e.created_at as submitted_at'
                ])
                ->first();

            if (!$event) {
                return response()->json([
                    'success' => false,
                    'message' => 'Event not found'
                ], 404);
            }

            // Parse other documents (JSON field)
            $otherDocuments = [];
            if ($event->documents) {
                $docs = json_decode($event->documents, true);
                if ($docs) {
                    $otherDocuments = $docs;
                }
            }
            
            // Get documents from event_documents table
            $eventDocuments = DB::table('event_documents')
                ->where('event_id', $eventId)
                ->get();

            // Map database status to frontend status
            $statusMap = [
                'pending' => 'pending',
                'approved' => 'approved',
                'rejected' => 'rejected'
            ];
            $status = $statusMap[$event->status] ?? strtolower($event->status ?? 'pending');
            
            // Determine if org is unified (skips adviser/dean)
            $isUnified = strtolower($event->organization_type ?? '') === 'unified';
            
            return response()->json([
                'success' => true,
                'event' => [
                    'id' => $event->id,
                    'event_name' => $event->event_name,
                    'organization_name' => $event->organization_name,
                    'organization_college' => $event->organization_college ?? 'N/A',
                    'organization_type' => $event->organization_type ?? 'departmental',
                    'is_unified' => $isUnified,
                    'event_type' => $event->event_type ?? 'inside',
                    'location' => $event->location,
                    'description' => $event->description,
                    'start_date' => $event->start_date,
                    'end_date' => $event->end_date,
                    'is_sdg_aligned' => $event->is_sdg_aligned == 1,
                    'selected_sdgs' => json_decode($event->selected_sdgs),
                    'status' => $status,
                    'overall_status' => $event->status ?? 'pending',
                    'adviser_status' => $event->adviser_status ?? 'pending',
                    'sas_status' => $event->sas_status ?? 'pending',
                    'dean_status' => $event->dean_status ?? 'pending',
                    'campus_director_status' => $event->campus_director_status ?? 'pending',
                    'submitted_at' => date('M d, Y h:i A', strtotime($event->submitted_at)),
                    'letter_of_intent' => $event->letter_of_intent ?? null,
                    'letter_for_venue' => $event->letter_for_venue ?? null,
                    'letter_for_participation' => $event->letter_for_participation ?? null,
                    'outside_event_form' => $event->outside_event_form ?? null,
                    'recommending_approval' => $event->recommending_approval ?? null,
                    'other_documents' => $otherDocuments,
                    'event_documents' => $eventDocuments
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Error fetching event details: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to load event details'
            ], 500);
        }
    }

    /**
     * Approve an event as director with PIN verification
     */
    public function approveEvent(Request $request, $eventId)
    {
        try {
            $user = $this->getSessionUser();
            
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not authenticated'
                ], 401);
            }

            // Verify PIN if provided
            $pin = $request->input('pin');
            if ($pin) {
                // Get user PIN - check database first, then secure_user_settings
                $storedPin = null;
                
                $dbUser = DB::table('users')
                    ->where('username', session('username'))
                    ->first();
                
                if ($dbUser && !empty($dbUser->signature_pin)) {
                    $storedPin = $dbUser->signature_pin;
                } else {
                    // Check secure_user_settings for secure credential users (Campus Director, SAS Admin)
                    $secureSettings = DB::table('secure_user_settings')
                        ->where('username', session('username'))
                        ->first();
                    
                    if ($secureSettings && !empty($secureSettings->signature_pin)) {
                        $storedPin = $secureSettings->signature_pin;
                    }
                }
                
                if (empty($storedPin)) {
                    return response()->json([
                        'success' => false,
                        'message' => 'No signature PIN set. Please set up your PIN in Settings first.'
                    ], 400);
                }
                
                if ($storedPin !== $pin) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Invalid PIN. Please try again.'
                    ], 403);
                }
            }

            // Fetch event
            $event = DB::table('events')
                ->where('id', $eventId)
                ->first();
            
            if (!$event) {
                return response()->json([
                    'success' => false,
                    'message' => 'Event not found'
                ], 404);
            }

            $now = now();
            
            // Update event status to approved and LOCK THE DATES
            DB::table('events')
                ->where('id', $eventId)
                ->update([
                    'overall_status' => 'approved',
                    'campus_director_status' => 'approved',
                    'campus_director_approved_at' => $now,
                    'final_approved_at' => $now,
                    'dates_locked' => true,
                    'dates_locked_at' => $now,
                    'updated_at' => $now
                ]);
            
            // Send notifications to all dashboards about the approved event
            $notificationResults = $this->notificationService->sendEventApprovalNotifications(
                $event,
                $user->complete_name ?? 'Campus Director'
            );

            // Log the approval with PIN verification status
            Log::info('Event approved by director', [
                'event_id' => $eventId,
                'event_name' => $event->event_name,
                'approved_by' => $user->complete_name,
                'director_id' => $user->user_id,
                'pin_verified' => !empty($pin),
                'signatory_role' => 'Campus Director',
                'dates_locked' => true,
                'notifications_sent' => $notificationResults['notifications_sent'] ?? 0
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Event approved successfully! Dates are now locked and all stakeholders have been notified.',
                'signatory_role' => 'Campus Director',
                'signatory_name' => $user->complete_name ?? $user->username,
                'dates_locked' => true,
                'notifications_sent' => $notificationResults['notifications_sent'] ?? 0
            ]);

        } catch (\Exception $e) {
            Log::error('Error approving event: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error approving event: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Reject an event as director
     */
    public function rejectEvent(Request $request, $eventId)
    {
        try {
            $user = $this->getSessionUser();
            
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not authenticated'
                ], 401);
            }

            $request->validate([
                'rejection_reason' => 'required|string|max:1000'
            ]);

            // Fetch event
            $event = DB::table('events')
                ->where('id', $eventId)
                ->first();
            
            if (!$event) {
                return response()->json([
                    'success' => false,
                    'message' => 'Event not found'
                ], 404);
            }

            $now = now();
            
            // Update event status to rejected
            DB::table('events')
                ->where('id', $eventId)
                ->update([
                    'overall_status' => 'rejected',
                    'campus_director_status' => 'rejected',
                    'campus_director_remarks' => $request->rejection_reason,
                    'updated_at' => $now
                ]);
            
            // Send rejection notification to the organization
            $notificationResults = $this->notificationService->sendEventRejectionNotification(
                $event,
                $request->rejection_reason,
                $user->complete_name ?? 'Campus Director'
            );

            // Log the rejection
            Log::info('Event rejected by director', [
                'event_id' => $eventId,
                'rejected_by' => $user->complete_name,
                'director_id' => $user->user_id,
                'reason' => $request->rejection_reason,
                'notification_sent' => $notificationResults['success'] ?? false
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Event rejected successfully. The organization has been notified.'
            ]);

        } catch (\Exception $e) {
            Log::error('Error rejecting event: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error rejecting event: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get the current user's PIN status
     */
    public function getPinStatus()
    {
        try {
            $user = $this->getSessionUser();
            
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not authenticated'
                ], 401);
            }
            
            // Check if user exists in database, if not check secure credentials storage
            $dbUser = DB::table('users')
                ->where('username', session('username'))
                ->first();
            
            if ($dbUser) {
                $hasPin = !empty($dbUser->signature_pin);
            } else {
                // For secure credential users (like Campus Director), check secure_user_settings table
                $secureSettings = DB::table('secure_user_settings')
                    ->where('username', session('username'))
                    ->first();
                $hasPin = $secureSettings && !empty($secureSettings->signature_pin);
            }
            
            return response()->json([
                'success' => true,
                'has_pin' => $hasPin
            ]);
            
        } catch (\Exception $e) {
            Log::error('Error checking PIN status: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error checking PIN status'
            ], 500);
        }
    }

    /**
     * Save/Update the user's signature PIN
     */
    public function savePin(Request $request)
    {
        try {
            $user = $this->getSessionUser();
            
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not authenticated'
                ], 401);
            }
            
            $currentPin = $request->input('current_pin');
            $newPin = $request->input('new_pin');
            
            // Validate new PIN format
            if (!preg_match('/^\d{6}$/', $newPin)) {
                return response()->json([
                    'success' => false,
                    'message' => 'New PIN must be exactly 6 digits'
                ], 422);
            }
            
            // Get the database user record
            $dbUser = DB::table('users')
                ->where('username', session('username'))
                ->first();
            
            if ($dbUser) {
                // Regular database user
                // If user already has a PIN, verify the current PIN
                if (!empty($dbUser->signature_pin)) {
                    if (empty($currentPin)) {
                        return response()->json([
                            'success' => false,
                            'message' => 'Current PIN is required to set a new PIN'
                        ], 422);
                    }
                    
                    if ($dbUser->signature_pin !== $currentPin) {
                        return response()->json([
                            'success' => false,
                            'message' => 'Current PIN is incorrect'
                        ], 422);
                    }
                }
                
                // Update the PIN in the database
                DB::table('users')
                    ->where('username', session('username'))
                    ->update([
                        'signature_pin' => $newPin,
                        'user_updated_at' => now()
                    ]);
            } else {
                // Secure credential user (Campus Director, SAS Admin, etc.)
                // Store PIN in secure_user_settings table
                $secureSettings = DB::table('secure_user_settings')
                    ->where('username', session('username'))
                    ->first();
                
                if ($secureSettings) {
                    // Verify current PIN if exists
                    if (!empty($secureSettings->signature_pin)) {
                        if (empty($currentPin)) {
                            return response()->json([
                                'success' => false,
                                'message' => 'Current PIN is required to set a new PIN'
                            ], 422);
                        }
                        
                        if ($secureSettings->signature_pin !== $currentPin) {
                            return response()->json([
                                'success' => false,
                                'message' => 'Current PIN is incorrect'
                            ], 422);
                        }
                    }
                    
                    // Update existing record
                    DB::table('secure_user_settings')
                        ->where('username', session('username'))
                        ->update([
                            'signature_pin' => $newPin,
                            'updated_at' => now()
                        ]);
                } else {
                    // Create new record for secure user
                    DB::table('secure_user_settings')->insert([
                        'username' => session('username'),
                        'user_role' => session('user_role'),
                        'signature_pin' => $newPin,
                        'created_at' => now(),
                        'updated_at' => now()
                    ]);
                }
            }
            
            Log::info('Signature PIN updated for director', [
                'user_id' => $user->user_id,
                'username' => $user->username
            ]);
            
            return response()->json([
                'success' => true,
                'message' => 'Your signature PIN has been saved successfully'
            ]);
            
        } catch (\Exception $e) {
            Log::error('Error saving PIN: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error saving PIN: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Get pending signatures for Campus Director
     * Shows events that have completed previous approval steps (SAS, Adviser, Dean for departmental)
     */
    public function getPendingSignatures()
    {
        try {
            $user = $this->getSessionUser();
            
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not authenticated'
                ], 401);
            }
            
            Log::info('Director fetching pending signatures', [
                'user_id' => $user->user_id,
                'username' => $user->username
            ]);
            
            // Get all events with APPROVED status (approved by SAS)
            // We'll filter in PHP to check signature workflow completion
            $events = DB::table('events as e')
                ->leftJoin('organization_details as od', 'e.orgs_id', '=', 'od.orgs_id')
                ->whereIn('e.overall_status', ['approved', 'pending'])
                ->where('e.sas_status', 'approved') // SAS must have approved
                ->select([
                    'e.id as event_id',
                    'e.event_name',
                    'e.orgs_id',
                    DB::raw('COALESCE(od.orgs_name, "Unknown Organization") as organization_name'),
                    DB::raw('COALESCE(od.orgs_type, "") as organization_college'),
                    DB::raw('COALESCE(od.orgs_type, "Not Affiliated") as org_type'),
                    'e.start_date',
                    'e.end_date',
                    'e.created_at as submitted_at',
                    'e.campus_director_status'
                ])
                ->orderBy('e.created_at', 'desc')
                ->get()
                ->map(function ($event) {
                    // Determine org type (unified or departmental)
                    // orgs_type values: 'Not Affiliated' = unified, others (CAS, COE, etc.) = departmental
                    $orgsType = $event->org_type ?? 'Not Affiliated';
                    $orgType = ($orgsType === 'Not Affiliated' || empty($orgsType)) ? 'unified' : 'departmental';
                    
                    // Get signature statuses
                    $signatures = $this->getEventSignatureStatuses($event->event_id);
                    
                    // Check if event is ready for director signature
                    $isReady = $this->isReadyForDirectorSignature($signatures, $orgType, $event->campus_director_status);
                    
                    return [
                        'event_id' => $event->event_id,
                        'event_name' => $event->event_name,
                        'organization_name' => $event->organization_name,
                        'organization_college' => $event->organization_college,
                        'org_type' => $orgType,
                        'start_date' => $event->start_date,
                        'end_date' => $event->end_date,
                        'submitted_at' => $event->submitted_at,
                        'signatures' => $signatures,
                        'is_ready' => $isReady
                    ];
                })
                ->filter(function ($event) {
                    return $event['is_ready'];
                })
                ->values();
            
            return response()->json([
                'success' => true,
                'events' => $events
            ]);
            
        } catch (\Exception $e) {
            Log::error('Error fetching pending signatures: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to load pending signatures: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Get signature statuses for an event
     */
    private function getEventSignatureStatuses($eventId)
    {
        // First try to get from events table directly (the status columns)
        $event = DB::table('events')
            ->where('id', $eventId)
            ->select(['sas_status', 'adviser_status', 'dean_status', 'campus_director_status'])
            ->first();
        
        if ($event) {
            return [
                'sas' => $event->sas_status === 'approved' ? 'signed' : 'pending',
                'adviser' => $event->adviser_status === 'approved' ? 'signed' : 'pending',
                'college_dean' => $event->dean_status === 'approved' ? 'signed' : 'pending',
                'campus_director' => $event->campus_director_status === 'approved' ? 'signed' : 'pending'
            ];
        }
        
        // Fallback to event_signatures table if exists
        try {
            $signatures = DB::table('event_signatures')
                ->where('event_id', $eventId)
                ->get()
                ->keyBy('signatory_role');
            
            return [
                'sas' => $signatures->get('sas')?->signature_status ?? 'pending',
                'adviser' => $signatures->get('adviser')?->signature_status ?? 'pending',
                'college_dean' => $signatures->get('college_dean')?->signature_status ?? 'pending',
                'campus_director' => $signatures->get('campus_director')?->signature_status ?? 'pending'
            ];
        } catch (\Exception $e) {
            return [
                'sas' => 'pending',
                'adviser' => 'pending',
                'college_dean' => 'pending',
                'campus_director' => 'pending'
            ];
        }
    }
    
    /**
     * Check if event is ready for director signature
     * For unified orgs: event must be APPROVED (SAS approved)
     * For departmental orgs: college dean must have signed
     */
    private function isReadyForDirectorSignature($signatures, $orgType, $campusDirectorStatus = 'pending')
    {
        // Director must not have signed/approved yet
        if ($signatures['campus_director'] === 'signed' || $campusDirectorStatus === 'approved') {
            return false;
        }
        
        // For departmental organizations, College Dean must have signed
        if ($orgType === 'departmental') {
            return $signatures['college_dean'] === 'signed';
        }
        
        // For unified organizations, they just need to be APPROVED (by SAS)
        // No need to check for SAS/Adviser signatures in database since
        // the event status indicates approval
        return true;
    }
    
    /**
     * Get event details for signature modal
     */
    public function getEventSignatureDetails($eventId)
    {
        try {
            $user = $this->getSessionUser();
            
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not authenticated'
                ], 401);
            }
            
            // Get event details including document columns
            $event = DB::table('events as e')
                ->leftJoin('organization_details as od', 'e.orgs_id', '=', 'od.orgs_id')
                ->where('e.id', $eventId)
                ->select([
                    'e.id as event_id',
                    'e.event_name',
                    DB::raw('COALESCE(od.orgs_name, "Unknown Organization") as organization_name'),
                    DB::raw('COALESCE(od.orgs_type, "") as organization_college'),
                    DB::raw('COALESCE(od.orgs_type, "Not Affiliated") as org_type'),
                    'e.start_date',
                    'e.end_date',
                    'e.description',
                    'e.location',
                    'e.letter_of_intent',
                    'e.letter_for_venue',
                    'e.letter_for_participation',
                    'e.outside_event_form',
                    'e.recommending_approval'
                ])
                ->first();
            
            if (!$event) {
                return response()->json([
                    'success' => false,
                    'message' => 'Event not found'
                ], 404);
            }
            
            // Determine org type
            // orgs_type values: 'Not Affiliated' = unified, others (CAS, COE, etc.) = departmental
            $orgsType = $event->org_type ?? 'Not Affiliated';
            $orgType = ($orgsType === 'Not Affiliated' || empty($orgsType)) ? 'unified' : 'departmental';
            
            // Build documents array from event columns
            $documents = [];
            $documentTypes = [
                'letter_of_intent' => 'Letter of Intent',
                'letter_for_venue' => 'Letter for Venue',
                'letter_for_participation' => 'Letter for Participation',
                'outside_event_form' => 'Outside Event Form',
                'recommending_approval' => 'Recommending Approval'
            ];
            
            foreach ($documentTypes as $column => $name) {
                $path = $event->$column ?? null;
                if (!empty($path)) {
                    $documents[] = [
                        'document_type' => $column,
                        'document_name' => $name,
                        'document_path' => asset($path)
                    ];
                }
            }
            
            // Also check event_documents table for any additional documents
            try {
                $additionalDocs = DB::table('event_documents')
                    ->where('event_id', $eventId)
                    ->get();
                    
                foreach ($additionalDocs as $doc) {
                    $documents[] = [
                        'document_type' => $doc->document_type ?? 'other',
                        'document_name' => $doc->document_name ?? 'Document',
                        'document_path' => !empty($doc->document_path) ? asset($doc->document_path) : '#'
                    ];
                }
            } catch (\Exception $e) {
                // Table might not exist, continue without additional docs
            }
            
            // Get signatures with details
            $signaturesRaw = DB::table('event_signatures')
                ->where('event_id', $eventId)
                ->get()
                ->keyBy('signatory_role');
            
            $signatures = [
                'sas' => [
                    'status' => $signaturesRaw->get('sas')?->signature_status ?? 'pending',
                    'name' => $signaturesRaw->get('sas')?->signatory_name ?? null,
                    'signed_at' => $signaturesRaw->get('sas')?->signed_at ?? null
                ],
                'adviser' => [
                    'status' => $signaturesRaw->get('adviser')?->signature_status ?? 'pending',
                    'name' => $signaturesRaw->get('adviser')?->signatory_name ?? null,
                    'signed_at' => $signaturesRaw->get('adviser')?->signed_at ?? null
                ],
                'college_dean' => [
                    'status' => $signaturesRaw->get('college_dean')?->signature_status ?? 'pending',
                    'name' => $signaturesRaw->get('college_dean')?->signatory_name ?? null,
                    'signed_at' => $signaturesRaw->get('college_dean')?->signed_at ?? null
                ],
                'campus_director' => [
                    'status' => $signaturesRaw->get('campus_director')?->signature_status ?? 'pending',
                    'name' => $signaturesRaw->get('campus_director')?->signatory_name ?? null,
                    'signed_at' => $signaturesRaw->get('campus_director')?->signed_at ?? null
                ]
            ];
            
            return response()->json([
                'success' => true,
                'event' => [
                    'event_id' => $event->event_id,
                    'event_name' => $event->event_name,
                    'organization_name' => $event->organization_name,
                    'organization_college' => $event->organization_college,
                    'org_type' => $orgType,
                    'start_date' => $event->start_date ? date('M d, Y', strtotime($event->start_date)) : 'N/A',
                    'location' => $event->location,
                    'description' => $event->description
                ],
                'documents' => $documents,
                'signatures' => $signatures
            ]);
            
        } catch (\Exception $e) {
            Log::error('Error getting event signature details: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to load event details: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Verify director's signature PIN
     */
    public function verifyPin(Request $request)
    {
        try {
            $user = $this->getSessionUser();
            $pin = $request->input('pin');

            // Check if user has set up a PIN
            if (empty($user->signature_pin)) {
                return response()->json([
                    'success' => false,
                    'message' => 'You have not set up a signature PIN yet. Please set up your PIN in your profile settings.'
                ]);
            }

            // Verify PIN
            if ($user->signature_pin !== $pin) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid PIN. Please try again.'
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => 'PIN verified successfully'
            ]);

        } catch (\Exception $e) {
            Log::error('Error verifying director PIN: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to verify PIN'
            ], 500);
        }
    }
    
    /**
     * View document for signing (same as adviser)
     */
    public function viewDocument(Request $request, $eventId, $documentType)
    {
        try {
            $user = $this->getSessionUser();
            
            // Get event from events table
            $event = DB::table('events')
                ->where('id', $eventId)
                ->select([
                    'id',
                    'letter_of_intent',
                    'letter_for_venue',
                    'letter_for_participation',
                    'outside_event_form',
                    'recommending_approval',
                    'other_documents'
                ])
                ->first();

            if (!$event) {
                abort(403, 'Event not found');
            }
            
            // Build documents array from event columns
            $documents = [
                'letter_of_intent' => $event->letter_of_intent,
                'letter_for_venue' => $event->letter_for_venue,
                'letter_for_participation' => $event->letter_for_participation,
                'outside_event_form' => $event->outside_event_form,
                'recommending_approval' => $event->recommending_approval,
                'other_documents' => json_decode($event->other_documents ?? '[]', true) ?? []
            ];

            // Get document path based on type
            $documentPath = null;
            switch ($documentType) {
                case 'letter_of_intent':
                    $documentPath = $documents['letter_of_intent'] ?? null;
                    break;
                case 'letter_for_venue':
                    $documentPath = $documents['letter_for_venue'] ?? null;
                    break;
                case 'letter_for_participation':
                    $documentPath = $documents['letter_for_participation'] ?? null;
                    break;
                case 'outside_event_form':
                    $documentPath = $documents['outside_event_form'] ?? null;
                    break;
                case 'recommending_approval':
                    $documentPath = $documents['recommending_approval'] ?? null;
                    break;
                default:
                    // Check if it's an other_document
                    if (preg_match('/^other_document_(\d+)$/', $documentType, $matches)) {
                        $index = (int)$matches[1];
                        $otherDocs = $documents['other_documents'] ?? [];
                        if (isset($otherDocs[$index])) {
                            $documentPath = $otherDocs[$index];
                        }
                    }
            }

            if (!$documentPath) {
                Log::error('Document path not found', [
                    'event_id' => $eventId,
                    'document_type' => $documentType,
                    'available_docs' => array_keys($documents)
                ]);
                abort(404, 'Document not found');
            }

            // Check if file exists
            if (!\Illuminate\Support\Facades\Storage::disk('public')->exists($documentPath)) {
                Log::error('Document file does not exist', [
                    'path' => $documentPath,
                    'storage_path' => \Illuminate\Support\Facades\Storage::disk('public')->path($documentPath)
                ]);
                abort(404, 'Document file not found');
            }

            // Return the file as a response
            $fullPath = \Illuminate\Support\Facades\Storage::disk('public')->path($documentPath);
            $mimeType = mime_content_type($fullPath) ?: 'application/pdf';
            
            return response()->file($fullPath, [
                'Content-Type' => $mimeType,
                'Content-Disposition' => 'inline; filename="' . basename($documentPath) . '"'
            ]);

        } catch (\Exception $e) {
            Log::error('Error viewing document: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());
            abort(500, 'Failed to load document: ' . $e->getMessage());
        }
    }
    
    /**
     * Approve event with signature (using PIN and signatures array like adviser)
     */
    public function approveEventWithSignature(Request $request, $eventId)
    {
        try {
            $user = $this->getSessionUser();
            
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not authenticated'
                ], 401);
            }
            
            // Verify PIN (same as adviser flow)
            $pin = $request->input('pin');
            $signatures = $request->input('signatures', []);
            
            // Check if user has set up a PIN
            if (empty($user->signature_pin)) {
                return response()->json([
                    'success' => false,
                    'message' => 'You have not set up a signature PIN yet. Please set up your PIN in your profile settings.'
                ]);
            }

            // Verify PIN
            if ($user->signature_pin !== $pin) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid PIN.'
                ]);
            }

            // Validate that signatures were provided
            if (empty($signatures)) {
                return response()->json([
                    'success' => false,
                    'message' => 'No signatures provided. Please sign all documents.'
                ]);
            }
            
            // Get event
            $event = DB::table('events')
                ->where('id', $eventId)
                ->first();
            
            if (!$event) {
                return response()->json([
                    'success' => false,
                    'message' => 'Event not found'
                ], 404);
            }
            
            $remarks = $request->input('remarks', 'Approved and signed by Campus Director');
            $now = now();
            
            // Check if already approved
            if ($event->campus_director_status === 'approved') {
                return response()->json([
                    'success' => false,
                    'message' => 'Event has already been approved by the Campus Director'
                ], 400);
            }
            
            // Parse documents from event columns (same as adviser)
            $documents = [
                'letter_of_intent' => $event->letter_of_intent ?? null,
                'letter_for_venue' => $event->letter_for_venue ?? null,
                'letter_for_participation' => $event->letter_for_participation ?? null,
                'outside_event_form' => $event->outside_event_form ?? null,
                'recommending_approval' => $event->recommending_approval ?? null,
                'other_documents' => json_decode($event->other_documents ?? '[]', true) ?? [],
                'event_type' => $event->event_type ?? 'inside'
            ];
            
            // Prepare documents for signing (using signatures array from frontend like adviser)
            $documentsToSign = [];
            foreach ($signatures as $sig) {
                $docType = $sig['document'] ?? null;
                $documentPath = null;
                
                // Get document path based on type from the parsed documents
                if (isset($documents[$docType])) {
                    $documentPath = $documents[$docType];
                }
                
                if ($documentPath && isset($sig['signature'])) {
                    $documentsToSign[] = [
                        'path' => $documentPath,
                        'signature' => $sig['signature'],
                        'position' => $sig['position'] ?? ['x' => 50, 'y' => 50, 'percentX' => 10, 'percentY' => 10],
                        'type' => $docType
                    ];
                }
            }
            
            // Embed signatures into PDF documents
            $successfullySignedCount = 0;
            $unsignedCount = 0;
            $signedDocuments = [];
            
            if (!empty($documentsToSign)) {
                $pdfSignatureService = new \App\Services\PdfSignatureService();
                $signedDocuments = $pdfSignatureService->embedMultipleSignatures(
                    $documentsToSign,
                    $user->complete_name ?? $user->username,
                    $now->format('M d, Y h:i A')
                );
                
                // Update document paths with signed versions
                foreach ($signedDocuments as $signedDoc) {
                    $docType = $signedDoc['type'];
                    if ($docType && isset($documents[$docType])) {
                        // Update the path to the signed version
                        $documents[$docType] = $signedDoc['signed'];
                        
                        if ($signedDoc['successfully_signed']) {
                            $successfullySignedCount++;
                        } else {
                            $unsignedCount++;
                        }
                    }
                }
            }
            
            // Build update data with individual document columns
            $updateData = [
                'overall_status' => 'approved',
                'campus_director_status' => 'approved',
                'campus_director_approved_at' => $now,
                'campus_director_remarks' => $remarks,
                'final_approved_at' => $now,
                'dates_locked' => true,
                'dates_locked_at' => $now,
                'updated_at' => $now
            ];
            
            // Update individual document columns if they were signed
            foreach ($documents as $docType => $docPath) {
                if (in_array($docType, ['letter_of_intent', 'letter_for_venue', 'letter_for_participation', 'outside_event_form', 'recommending_approval'])) {
                    $updateData[$docType] = $docPath;
                }
            }
            
            // Handle other_documents separately (it's JSON)
            if (isset($documents['other_documents'])) {
                $updateData['other_documents'] = json_encode($documents['other_documents']);
            }
            
            DB::table('events')
                ->where('id', $eventId)
                ->update($updateData);
            
            // Send notifications to all dashboards about the approved event
            $notificationResults = $this->notificationService->sendEventApprovalNotifications(
                $event,
                $user->complete_name ?? 'Campus Director'
            );
            
            Log::info('Event approved with director signature', [
                'event_id' => $eventId,
                'director_id' => $user->user_id,
                'director_name' => $user->complete_name,
                'successfully_signed_count' => $successfullySignedCount,
                'unsigned_count' => $unsignedCount,
                'dates_locked' => true,
                'notifications_sent' => $notificationResults['notifications_sent'] ?? 0
            ]);
            
            return response()->json([
                'success' => true,
                'message' => 'Event approved and signed successfully! Dates are now locked and all stakeholders have been notified.',
                'successfully_signed_count' => $successfullySignedCount,
                'unsigned_count' => $unsignedCount,
                'total_documents' => count($signatures),
                'dates_locked' => true,
                'notifications_sent' => $notificationResults['notifications_sent'] ?? 0
            ]);
            
        } catch (\Exception $e) {
            Log::error('Error approving event with signature: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to approve event: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Reject event from signature modal
     */
    public function rejectEventFromSignature(Request $request, $eventId)
    {
        try {
            $user = $this->getSessionUser();
            
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not authenticated'
                ], 401);
            }
            
            $request->validate([
                'rejection_reason' => 'required|string|min:10|max:1000'
            ]);
            
            // Get event
            $event = DB::table('events')
                ->where('id', $eventId)
                ->first();
            
            if (!$event) {
                return response()->json([
                    'success' => false,
                    'message' => 'Event not found'
                ], 404);
            }
            
            $now = now();
            
            // Create rejection signature record
            $existingSignature = DB::table('event_signatures')
                ->where('event_id', $eventId)
                ->where('signatory_role', 'campus_director')
                ->first();
            
            if ($existingSignature) {
                DB::table('event_signatures')
                    ->where('id', $existingSignature->id)
                    ->update([
                        'signature_status' => 'declined',
                        'signatory_user_id' => $user->user_id,
                        'signatory_name' => $user->complete_name ?? $user->username,
                        'signatory_email' => $user->user_email ?? '',
                        'comments' => $request->rejection_reason,
                        'signed_at' => $now,
                        'updated_at' => $now
                    ]);
            } else {
                DB::table('event_signatures')->insert([
                    'event_id' => $eventId,
                    'event_document_id' => 0,
                    'signatory_role' => 'campus_director',
                    'signatory_user_id' => $user->user_id,
                    'signatory_name' => $user->complete_name ?? $user->username,
                    'signatory_email' => $user->user_email ?? '',
                    'signature_status' => 'declined',
                    'signing_order' => 4,
                    'comments' => $request->rejection_reason,
                    'signed_at' => $now,
                    'created_at' => $now,
                    'updated_at' => $now
                ]);
            }
            
            // Update event status to rejected
            DB::table('events')
                ->where('id', $eventId)
                ->update([
                    'overall_status' => 'rejected',
                    'campus_director_status' => 'rejected',
                    'campus_director_remarks' => $request->rejection_reason,
                    'updated_at' => $now
                ]);
            
            Log::info('Event rejected by director', [
                'event_id' => $eventId,
                'director_id' => $user->user_id,
                'reason' => $request->rejection_reason
            ]);
            
            return response()->json([
                'success' => true,
                'message' => 'Event rejected successfully'
            ]);
            
        } catch (\Exception $e) {
            Log::error('Error rejecting event: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to reject event: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Save signature image from base64 data
     */
    protected function saveSignatureImage($base64Data, $eventId, $role)
    {
        try {
            // Extract the image data from base64
            $imageData = preg_replace('/^data:image\/\w+;base64,/', '', $base64Data);
            $imageData = base64_decode($imageData);
            
            if (!$imageData) {
                Log::warning('Invalid base64 signature data');
                return null;
            }
            
            // Create directory if it doesn't exist
            $directory = public_path('uploads/signatures/' . date('Y/m'));
            if (!is_dir($directory)) {
                mkdir($directory, 0755, true);
            }
            
            // Generate unique filename
            $filename = sprintf('%s_%s_%s_%s.png', $eventId, $role, time(), uniqid());
            $filePath = $directory . '/' . $filename;
            
            // Save the file
            file_put_contents($filePath, $imageData);
            
            // Return the relative path
            $relativePath = 'uploads/signatures/' . date('Y/m') . '/' . $filename;
            
            Log::info('Signature image saved', [
                'event_id' => $eventId,
                'role' => $role,
                'path' => $relativePath
            ]);
            
            return $relativePath;
            
        } catch (\Exception $e) {
            Log::error('Failed to save signature image', [
                'error' => $e->getMessage(),
                'event_id' => $eventId,
                'role' => $role
            ]);
            return null;
        }
    }
}
