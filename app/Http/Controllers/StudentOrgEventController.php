<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\OrganizationApplication;
use App\Models\User;
use App\Models\OrgLetter;
use App\Models\SignatoryRouting;
use App\Services\SignatoryRoutingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use App\Mail\EventSubmittedNotification;

class StudentOrgEventController extends Controller
{
    /**
     * Get all events for the authenticated organization
     */
    public function getOrganizationEvents(Request $request)
    {
        try {
            // Use session-based auth since system doesn't use Laravel's built-in auth
            $orgsId = session('orgs_id');
            if (!$orgsId) {
                return response()->json([
                    'success' => false,
                    'message' => 'User organization not found'
                ], 403);
            }

            // Query events for this organization (new events table schema)
            $events = DB::table('events')
                ->where('orgs_id', $orgsId)
                ->select([
                    'id as event_id',
                    'event_name as name',
                    'description',
                    'location',
                    'start_date',
                    'end_date',
                    'is_sdg_aligned',
                    'selected_sdgs',
                    'overall_status as status',
                    'event_type',
                    'letter_of_intent',
                    'letter_for_venue',
                    'letter_for_participation',
                    'outside_event_form',
                    'recommending_approval',
                    'other_documents',
                    'created_at',
                    'updated_at'
                ])
                ->orderBy('created_at', 'desc')
                ->get();

            // Parse JSON fields
            $events = $events->map(function ($event) {
                if ($event->selected_sdgs) {
                    $event->selected_sdgs = json_decode($event->selected_sdgs);
                }
                if (isset($event->other_documents) && $event->other_documents) {
                    $event->other_documents = json_decode($event->other_documents);
                }

                // After submission, events are view-only for student organizations
                // Frontend should hide the Edit button when can_edit is false
                $event->can_edit = false;

                return $event;
            });

            return response()->json([
                'success' => true,
                'events' => $events
            ]);

        } catch (\Exception $e) {
            Log::error('Error fetching organization events: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while fetching events'
            ], 500);
        }
    }

    /**
     * Get details of a specific event
     */
    public function getEventDetails(Request $request, $eventId)
    {
        try {
            // Use session-based auth
            $orgsId = session('orgs_id');
            if (!$orgsId) {
                return response()->json([
                    'success' => false,
                    'message' => 'User organization not found'
                ], 403);
            }

            // Query event (new events table schema) including approval fields
            $event = DB::table('events')
                ->where('id', $eventId)
                ->where('orgs_id', $orgsId)
                ->select([
                    'id as event_id',
                    'event_name as name',
                    'description',
                    'location',
                    'start_date',
                    'end_date',
                    'is_sdg_aligned as sdg_aligned',
                    'selected_sdgs',
                    'overall_status as status',
                    'event_type',
                    'letter_of_intent',
                    'letter_for_venue',
                    'letter_for_participation',
                    'outside_event_form',
                    'recommending_approval',
                    'other_documents',
                    'adviser_status', 'adviser_approved_at', 'adviser_approved_by', 'adviser_remarks',
                    'sas_status', 'sas_approved_at', 'sas_approved_by', 'sas_remarks',
                    'dean_status', 'dean_approved_at', 'dean_approved_by', 'dean_remarks',
                    'campus_director_status', 'campus_director_approved_at', 'campus_director_approved_by', 'campus_director_remarks',
                    'created_at as submitted_at',
                    'updated_at'
                ])
                ->first();

            if (!$event) {
                return response()->json([
                    'success' => false,
                    'message' => 'Event not found'
                ], 404);
            }

            // Format the submitted_at date
            if ($event->submitted_at) {
                $event->submitted_at = date('M d, Y h:i A', strtotime($event->submitted_at));
            }

            // Build approvals array with approver names and timestamps
            $approvals = [];

            // Determine if this event requires Dean approval (departmental organizations only)
            $deanRequired = false;
            try {
                $eventModel = Event::find($eventId);
                if ($eventModel && $eventModel->requiresDeanApproval()) {
                    $deanRequired = true;
                }
            } catch (\Exception $e) {
                Log::warning('Failed to determine dean requirement for event', ['event_id' => $eventId, 'error' => $e->getMessage()]);
            }

            // Build roles in the order they are expected in the workflow
            $roles = [
                'adviser' => ['label' => 'Adviser', 'status_field' => 'adviser_status', 'date_field' => 'adviser_approved_at', 'by_field' => 'adviser_approved_by', 'notes_field' => 'adviser_remarks'],
                'sas' => ['label' => 'SAS', 'status_field' => 'sas_status', 'date_field' => 'sas_approved_at', 'by_field' => 'sas_approved_by', 'notes_field' => 'sas_remarks'],
            ];

            if ($deanRequired) {
                $roles['dean'] = ['label' => 'College Dean', 'status_field' => 'dean_status', 'date_field' => 'dean_approved_at', 'by_field' => 'dean_approved_by', 'notes_field' => 'dean_remarks'];
            }

            $roles['campus_director'] = ['label' => 'Campus Director', 'status_field' => 'campus_director_status', 'date_field' => 'campus_director_approved_at', 'by_field' => 'campus_director_approved_by', 'notes_field' => 'campus_director_remarks'];

            foreach ($roles as $key => $meta) {
                $status = $event->{$meta['status_field']} ?? null;
                $date = $event->{$meta['date_field']} ? date('M d, Y h:i A', strtotime($event->{$meta['date_field']})) : null;
                $byId = $event->{$meta['by_field']} ?? null;
                $byName = null;
                if ($byId) {
                    $user = DB::table('users')->where('user_id', $byId)->first();
                    $byName = $user->complete_name ?? ($user->first_name . ' ' . $user->last_name) ?? null;
                }

                $approvals[] = [
                    'role' => $meta['label'],
                    'status' => $status,
                    'approved_at' => $date,
                    'approved_by' => $byName,
                    'remarks' => $event->{$meta['notes_field']} ?? null
                ];
            }

            // Get document routings and signatory progress
            $documentRoutingsRaw = DB::table('org_letters as l')
                ->where('l.event_id', $eventId)
                ->leftJoin('signatory_routing as r', 'r.document_id', '=', 'l.document_id')
                ->leftJoin('users as u', 'u.user_id', '=', 'r.signatory_user_id')
                ->select('l.document_id', 'l.document_type', 'l.original_file_path', 'l.signed_file_path', 'r.routing_id', 'r.signatory_role', 'r.signatory_user_id', 'u.complete_name as signatory_name', 'r.status as routing_status', 'r.acted_at', 'r.signature_hash')
                ->orderBy('l.document_id')
                ->orderByRaw('r.sequence_order')
                ->get();

            $documentRoutings = [];
            foreach ($documentRoutingsRaw as $row) {
                $docId = $row->document_id;
                if (!isset($documentRoutings[$docId])) {
                    $documentRoutings[$docId] = [
                        'document_id' => $docId,
                        'document_type' => $row->document_type,
                        'original_file_path' => $row->original_file_path,
                        'signatories' => []
                    ];
                }

                if ($row->routing_id) {
                    $documentRoutings[$docId]['signatories'][] = [
                        'routing_id' => $row->routing_id,
                        'role' => $row->signatory_role,
                        'user_id' => $row->signatory_user_id,
                        'user_name' => $row->signatory_name,
                        'status' => $row->routing_status,
                        'acted_at' => $row->acted_at ? date('M d, Y h:i A', strtotime($row->acted_at)) : null,
                        'signature_hash' => $row->signature_hash
                    ];
                }

                // Also attach signed file path (if any) at document level
                $documentRoutings[$docId]['signed_file_path'] = $row->signed_file_path ?? null;
            }

            // Re-index document routings array
            $documentRoutings = array_values($documentRoutings);

            return response()->json([
                'success' => true,
                'event' => $event,
                'approvals' => $approvals,
                'document_routings' => $documentRoutings
            ]);

        } catch (\Exception $e) {
            Log::error('Error fetching event details: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while fetching event details'
            ], 500);
        }
    }

    /**
     * View a document for a specific event
     */
    public function viewDocument(Request $request, $eventId, $documentType)
    {
        try {
            // Use session-based auth
            $orgsId = session('orgs_id');
            if (!$orgsId) {
                return response()->json([
                    'success' => false,
                    'message' => 'User organization not found'
                ], 403);
            }

            // Query event to verify ownership (new events table schema)
            $event = DB::table('events')
                ->where('id', $eventId)
                ->where('orgs_id', $orgsId)
                ->select([
                    'letter_of_intent',
                    'letter_for_venue',
                    'letter_for_participation',
                    'outside_event_form',
                    'recommending_approval',
                    'other_documents'
                ])
                ->first();

            if (!$event) {
                return response()->json([
                    'success' => false,
                    'message' => 'Event not found or you do not have permission to view this event'
                ], 404);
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
            
            // Get the specific document path
            $documentPath = null;
            if (isset($documents[$documentType])) {
                $documentPath = $documents[$documentType];
            } elseif ($documentType === 'other_document' && isset($documents['other_documents'])) {
                // Handle other_documents array
                $index = $request->query('index', 0);
                if (isset($documents['other_documents'][$index])) {
                    $documentPath = $documents['other_documents'][$index];
                }
            }

            if (!$documentPath) {
                return response()->json([
                    'success' => false,
                    'message' => 'Document not found'
                ], 404);
            }

            // Get full file path
            $filePath = Storage::disk('public')->path($documentPath);
            
            if (!file_exists($filePath)) {
                Log::error('Document file not found', [
                    'event_id' => $eventId,
                    'document_type' => $documentType,
                    'path' => $documentPath,
                    'full_path' => $filePath
                ]);
                
                return response()->json([
                    'success' => false,
                    'message' => 'Document file not found on server'
                ], 404);
            }

            // Return the file
            return response()->file($filePath);

        } catch (\Exception $e) {
            Log::error('Error viewing document: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while loading the document'
            ], 500);
        }
    }

    public function create(Request $request)
    {
        try {
            // Log request data for debugging
            Log::info('Event creation request', [
                'has_files' => $request->hasFile('letter_of_intent'),
                'sdg_aligned' => $request->input('sdg_aligned'),
                'event_type' => $request->input('event_type'),
                'all_data' => $request->except(['letter_of_intent', 'letter_for_venue', 'letter_for_participation', 'outside_event_form', 'recommending_approval'])
            ]);

            // Validate request
            $validated = $request->validate([
                'event_name' => 'required|string|max:255',
                'location' => 'required|string|max:255',
                'description' => 'required|string',
                'start_date' => 'required|date',
                'end_date' => 'required|date|after_or_equal:start_date',
                'sdg_aligned' => 'required|in:yes,no',
                'selected_sdgs' => 'required_if:sdg_aligned,yes|nullable|string',
                'event_type' => 'required|in:inside,outside',
                
                // File uploads
                'letter_of_intent' => 'required|file|mimes:pdf,doc,docx|max:20480',
                'letter_for_venue' => 'required_if:event_type,inside|nullable|file|mimes:pdf,doc,docx|max:20480',
                'letter_for_participation' => 'required_if:event_type,inside|nullable|file|mimes:pdf,doc,docx|max:20480',
                'outside_event_form' => 'required_if:event_type,outside|nullable|file|mimes:pdf,doc,docx|max:20480',
                'recommending_approval' => 'required_if:event_type,outside|nullable|file|mimes:pdf,doc,docx|max:20480',
                'other_documents_inside' => 'nullable|array',
                'other_documents_inside.*' => 'file|mimes:pdf,doc,docx,jpg,jpeg,png|max:20480',
                'other_documents_outside' => 'nullable|array',
                'other_documents_outside.*' => 'file|mimes:pdf,doc,docx,jpg,jpeg,png|max:20480',
            ]);

            // Server-side: prevent events with start date in the past
            $startDateDt = Carbon::parse($validated['start_date'])->startOfDay();
            if ($startDateDt->lt(Carbon::today())) {
                return response()->json(['success' => false, 'message' => 'Start date cannot be in the past'], 422);
            }
            // Get organization ID from session (system uses session-based auth)
            $orgsId = session('orgs_id');
            if (!$orgsId) {
                return response()->json([
                    'success' => false,
                    'message' => 'User organization not found'
                ], 403);
            }

            // Server-side: prevent events with start date in the past
            $startDateDt = Carbon::parse($validated['start_date'])->startOfDay();
            if ($startDateDt->lt(Carbon::today())) {
                return response()->json(['success' => false, 'message' => 'Start date cannot be in the past'], 422);
            }

            // Query organization_applications to get the application ID
            $application = DB::table('organization_applications')
                ->where('orgsync_organization_id', $orgsId)
                ->select('id as application_id', 'organization_name', 'orgsync_organization_id')
                ->first();

            if (!$application) {
                return response()->json([
                    'success' => false,
                    'message' => 'Organization application not found'
                ], 403);
            }

            $organizationId = $application->application_id;

            Log::info('Event creation - Organization lookup', [
                'user_orgs_id' => $orgsId,
                'application_id' => $application->application_id,
                'organization_name' => $application->organization_name
            ]);

            DB::beginTransaction();

            // Process file uploads
            $eventData = [
                'organization_id' => $organizationId,
                'event_name' => $validated['event_name'],
                'location' => $validated['location'],
                'description' => $validated['description'],
                'start_date' => $validated['start_date'],
                'end_date' => $validated['end_date'],
                'is_sdg_aligned' => $validated['sdg_aligned'] === 'yes',
                'selected_sdgs' => $validated['sdg_aligned'] === 'yes' ? json_decode($validated['selected_sdgs'], true) : null,
                'event_type' => $validated['event_type'],
            ];

            // Upload required documents
            if ($request->hasFile('letter_of_intent')) {
                $eventData['letter_of_intent'] = $request->file('letter_of_intent')->store('events/documents', 'public');
            }

            if ($validated['event_type'] === 'inside') {
                if ($request->hasFile('letter_for_venue')) {
                    $eventData['letter_for_venue'] = $request->file('letter_for_venue')->store('events/documents', 'public');
                }
                if ($request->hasFile('letter_for_participation')) {
                    $eventData['letter_for_participation'] = $request->file('letter_for_participation')->store('events/documents', 'public');
                }
            } else {
                if ($request->hasFile('outside_event_form')) {
                    $eventData['outside_event_form'] = $request->file('outside_event_form')->store('events/documents', 'public');
                }
                if ($request->hasFile('recommending_approval')) {
                    $eventData['recommending_approval'] = $request->file('recommending_approval')->store('events/documents', 'public');
                }
            }

            // Upload other documents
            $otherDocs = [];
            $docField = $validated['event_type'] === 'inside' ? 'other_documents_inside' : 'other_documents_outside';
            
            if ($request->hasFile($docField)) {
                foreach ($request->file($docField) as $file) {
                    $otherDocs[] = $file->store('events/documents', 'public');
                }
            }
            $eventData['other_documents'] = $otherDocs;

            // Insert into the events table (new unified schema)
            Log::info('Creating event with events table');
            
            $eventId = DB::table('events')->insertGetId([
                'orgs_id' => $orgsId,
                'organization_id' => $organizationId,
                'event_name' => $validated['event_name'],
                'description' => $validated['description'],
                'location' => $validated['location'],
                'start_date' => $validated['start_date'],
                'end_date' => $validated['end_date'],
                'is_sdg_aligned' => $validated['sdg_aligned'] === 'yes' ? 1 : 0,
                'selected_sdgs' => $validated['sdg_aligned'] === 'yes' ? $validated['selected_sdgs'] : null,
                'event_type' => $validated['event_type'],
                'letter_of_intent' => $eventData['letter_of_intent'] ?? null,
                'letter_for_venue' => $eventData['letter_for_venue'] ?? null,
                'letter_for_participation' => $eventData['letter_for_participation'] ?? null,
                'outside_event_form' => $eventData['outside_event_form'] ?? null,
                'recommending_approval' => $eventData['recommending_approval'] ?? null,
                'other_documents' => json_encode($otherDocs),
                'adviser_status' => 'pending',
                'sas_status' => 'pending',
                'dean_status' => 'pending',
                'campus_director_status' => 'pending',
                'overall_status' => 'pending',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            
            Log::info('Event created successfully', [
                'event_id' => $eventId
            ]);

            // Get organization details for scanning and notifications
            $organization = OrganizationApplication::find($organizationId);

            // Scan uploaded documents for signature positions
            $this->scanDocumentsForSignatures($eventId, $eventData, $organization);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Event created successfully and submitted for approval',
                'event_id' => $eventId
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Event creation error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while creating the event: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update an existing event (only for PENDING events)
     */
    public function update(Request $request, $eventId)
    {
        // Editing of submitted events is no longer allowed. Events are view-only after submission.
        // If you need a workflow to request changes, implement a 'request edit' feature instead.
        return response()->json([
            'success' => false,
            'message' => 'Editing is disabled for submitted events. You can view the event details and approval progress.'
        ], 403);
    }

    /**
     * Cancel an event (only for PENDING events)
     */
    public function cancel(Request $request, $eventId)
    {
        try {
            // Use session-based auth
            $orgsId = session('orgs_id');
            if (!$orgsId) {
                return response()->json([
                    'success' => false,
                    'message' => 'User organization not found'
                ], 403);
            }

            // Check if event exists and belongs to this organization (using new events table)
            $event = DB::table('events')
                ->where('id', $eventId)
                ->where('orgs_id', $orgsId)
                ->select(['id', 'overall_status'])
                ->first();

            if (!$event) {
                return response()->json([
                    'success' => false,
                    'message' => 'Event not found or you do not have permission to cancel this event'
                ], 404);
            }

            // Only allow canceling PENDING events
            if (strtoupper($event->overall_status) !== 'PENDING') {
                return response()->json([
                    'success' => false,
                    'message' => 'Only pending events can be cancelled. This event is already in the approval process.'
                ], 403);
            }

            DB::beginTransaction();

            // Update event status to CANCELLED
            // Update events table status to CANCELLED
            DB::table('events')
                ->where('id', $eventId)
                ->update([
                    'overall_status' => 'cancelled',
                    'updated_at' => now(),
                ]);

            Log::info('Event cancelled successfully', [
                'event_id' => $eventId,
                'cancelled_by' => $orgsId
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Event has been cancelled successfully'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Event cancellation error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while cancelling the event: ' . $e->getMessage()
            ], 500);
        }
    }

    private function createDocumentRoutings($event, $eventData, $organization)
    {
        try {
            // Define document mappings
            $documents = [];
            
            // Add Letter of Intent
            if (isset($eventData['letter_of_intent'])) {
                $documents[] = [
                    'type' => 'Letter of Intent',
                    'path' => $eventData['letter_of_intent']
                ];
            }
            
            // Add event-type specific documents
            if ($eventData['event_type'] === 'inside') {
                if (isset($eventData['letter_for_venue'])) {
                    $documents[] = [
                        'type' => 'Letter for Venue',
                        'path' => $eventData['letter_for_venue']
                    ];
                }
                if (isset($eventData['letter_for_participation'])) {
                    $documents[] = [
                        'type' => 'Letter for Participation from Outside',
                        'path' => $eventData['letter_for_participation']
                    ];
                }
            } else {
                if (isset($eventData['outside_event_form'])) {
                    $documents[] = [
                        'type' => 'Outside Event Form',
                        'path' => $eventData['outside_event_form']
                    ];
                }
                if (isset($eventData['recommending_approval'])) {
                    $documents[] = [
                        'type' => 'Recommending Approval for Outside Event',
                        'path' => $eventData['recommending_approval']
                    ];
                }
            }

            // Get signatories in order using SignatoryRoutingService
            $routingService = new SignatoryRoutingService();
            $signatories = $routingService->getSignatorySequence($organization, 'event');

            // Create org_letters and signatory_routing for each document
            foreach ($documents as $doc) {
                // Create document entry
                $orgLetter = OrgLetter::create([
                    'organization_id' => $organization->id,
                    'event_id' => $event->id,
                    'document_type' => $doc['type'],
                    'document_category' => 'event',
                    'original_file_path' => $doc['path'],
                    'status' => 'pending',
                    'doc_created_at' => now()
                ]);

                // Create routing entries for each signatory
                foreach ($signatories as $index => $signatory) {
                    $status = $signatory['sequence'] === 1 ? 'pending' : 'waiting';
                    
                    SignatoryRouting::create([
                        'document_id' => $orgLetter->document_id,
                        'signatory_role' => $signatory['role'],
                        'signatory_user_id' => $signatory['user_id'],
                        'sequence_order' => $signatory['sequence'],
                        'status' => $status,
                        'notified_at' => $signatory['sequence'] === 1 ? now() : null
                    ]);
                }

                Log::info("Created routing for document: {$doc['type']}", [
                    'document_id' => $orgLetter->document_id,
                    'event_id' => $event->id,
                    'organization_type' => $routingService->isDepartmental($organization) ? 'departmental' : 'unified',
                    'routing_flow' => $routingService->getRoutingFlowDescription($routingService->isDepartmental($organization))
                ]);
            }
        } catch (\Exception $e) {
            Log::error('Error creating document routings: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Get signatory sequence - now uses SignatoryRoutingService
     * @deprecated Use SignatoryRoutingService::getSignatorySequence() instead
     */
    private function getSignatorySequence($organization)
    {
        $routingService = new SignatoryRoutingService();
        return $routingService->getSignatorySequence($organization, 'event');
    }

    private function notifyApprovers($event, $organization)
    {
        try {
            // Get adviser email
            $adviserUser = User::where('username', $organization->adviser_username)->first();
            
            // Get SAS staff emails
            $sasStaff = User::whereIn('role', ['SAS Admin', 'Co-SAS Staff'])->get();
            
            // Get College Dean email based on organization's college (only for departmental)
            $routingService = new SignatoryRoutingService();
            $deanUser = null;
            if ($routingService->isDepartmental($organization)) {
                $deanUser = User::where('role', 'College Dean')
                    ->where('college', $organization->college)
                    ->first();
            }
            
            // Get Campus Director email
            $campusDirector = User::where('role', 'Campus Director')->first();

            $recipients = [];
            
            if ($adviserUser) {
                $recipients[] = ['email' => $adviserUser->email, 'role' => 'Adviser'];
            }
            
            foreach ($sasStaff as $sas) {
                $recipients[] = ['email' => $sas->email, 'role' => $sas->role];
            }
            
            if ($deanUser) {
                $recipients[] = ['email' => $deanUser->email, 'role' => 'College Dean'];
            }
            
            if ($campusDirector) {
                $recipients[] = ['email' => $campusDirector->email, 'role' => 'Campus Director'];
            }

            // Send emails
            foreach ($recipients as $recipient) {
                try {
                    Mail::to($recipient['email'])->send(
                        new EventSubmittedNotification($event, $organization, $recipient['role'])
                    );
                } catch (\Exception $e) {
                    Log::error("Failed to send email to {$recipient['email']}: " . $e->getMessage());
                }
            }
        } catch (\Exception $e) {
            Log::error('Error sending event notifications: ' . $e->getMessage());
        }
    }
    
    /**
     * Scan uploaded documents for signature positions upon event creation
     * This enables automatic signature detection for all signatories
     */
    private function scanDocumentsForSignatures($eventId, $eventData, $organization)
    {
        try {
            // Get organization type from the organization details
            $orgType = 'unified'; // default
            if ($organization) {
                $orgDetails = DB::table('organization_details')
                    ->where('orgs_id', $organization->orgsync_organization_id)
                    ->first();
                
                if ($orgDetails && isset($orgDetails->orgs_type)) {
                    $orgType = strtolower($orgDetails->orgs_type) === 'departmental' ? 'departmental' : 'unified';
                }
            }
            
            // Collect all uploaded document paths
            $documents = [];
            if (!empty($eventData['letter_of_intent'])) {
                $documents['letter_of_intent'] = $eventData['letter_of_intent'];
            }
            if (!empty($eventData['letter_for_venue'])) {
                $documents['letter_for_venue'] = $eventData['letter_for_venue'];
            }
            if (!empty($eventData['letter_for_participation'])) {
                $documents['letter_for_participation'] = $eventData['letter_for_participation'];
            }
            if (!empty($eventData['outside_event_form'])) {
                $documents['outside_event_form'] = $eventData['outside_event_form'];
            }
            if (!empty($eventData['recommending_approval'])) {
                $documents['recommending_approval'] = $eventData['recommending_approval'];
            }
            
            if (empty($documents)) {
                Log::info('No documents to scan for event', ['event_id' => $eventId]);
                return;
            }
            
            // Use PdfSignatureService to scan documents
            $pdfSignatureService = new \App\Services\PdfSignatureService();
            $scanResult = $pdfSignatureService->scanEventDocumentsForSignatures($documents, $orgType);
            
            if ($scanResult['success']) {
                // Store signature detection data in the events table
                $event = DB::table('events')
                    ->where('id', $eventId)
                    ->first();
                
                if ($event) {
                    // Get existing other_documents data and add signature metadata
                    $otherDocs = json_decode($event->other_documents ?? '[]', true);
                    if (!is_array($otherDocs)) {
                        $otherDocs = [];
                    }
                    
                    // Store signature metadata in a separate column or append to other_documents
                    // Since signature_metadata is optional, we store it in a structured way
                    $metadataJson = json_encode([
                        'signature_metadata' => $scanResult['signature_data'],
                        'scanned_at' => now()->toDateTimeString(),
                        'files' => $otherDocs
                    ]);
                    
                    DB::table('events')
                        ->where('id', $eventId)
                        ->update([
                            'other_documents' => $metadataJson
                        ]);
                }
                
                Log::info('Document scanning completed for event', [
                    'event_id' => $eventId,
                    'documents_scanned' => count($scanResult['signature_data']),
                    'roles_detected' => $scanResult['roles_detected']
                ]);
            } else {
                Log::warning('Document scanning failed for event', [
                    'event_id' => $eventId,
                    'error' => $scanResult['error'] ?? 'Unknown error'
                ]);
            }
            
        } catch (\Exception $e) {
            // Don't fail event creation if scanning fails
            Log::error('Error scanning documents for signatures', [
                'event_id' => $eventId,
                'error' => $e->getMessage()
            ]);
        }
    }
}
