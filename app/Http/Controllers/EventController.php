<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class EventController extends Controller
{
    /**
     * Display events for the authenticated organization
     */
    public function index()
    {
        $user = Auth::user();
        
        // Get the organization application ID
        $application = DB::table('organization_applications')
            ->where('orgsync_organization_id', $user->orgs_id)
            ->first();

        if (!$application) {
            return redirect()->route('dashboard.student-organization')
                ->with('error', 'Organization application not found');
        }

        $events = Event::where('organization_id', $application->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('student-organization.events.index', compact('events'));
    }

    /**
     * Show form for creating new event
     */
    public function create()
    {
        return view('student-organization.events.create');
    }

    /**
     * Store a new event
     */
    public function store(Request $request)
    {
        $user = Auth::user();
        
        // Get the organization application  - use explicit column selection to avoid ambiguity
        $application = DB::table('organization_applications')
            ->where('orgsync_organization_id', $user->orgs_id)
            ->select('id as application_id', 'organization_name', 'orgsync_organization_id')
            ->first();

        if (!$application) {
            return back()->with('error', 'Organization application not found');
        }

        // Log for debugging
        \Illuminate\Support\Facades\Log::info('Application lookup result', [
            'application_id' => $application->application_id,
            'orgsync_id' => $application->orgsync_organization_id
        ]);

        // Validate common fields
        $validated = $request->validate([
            'event_name' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'description' => 'required|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'event_type' => 'required|in:inside,outside',
            'is_sdg_aligned' => 'boolean',
            'selected_sdgs' => 'nullable|array',
        ]);

        // Server-side: prevent creating events with start date in the past
        $startDateDt = Carbon::parse($validated['start_date'])->startOfDay();
        if ($startDateDt->lt(Carbon::today())) {
            // If AJAX/JSON expected, return 422 JSON for client handling, else redirect back with errors
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json(['error' => 'Start date cannot be in the past'], 422);
            }
            return back()->withInput()->withErrors(['start_date' => 'Start date cannot be in the past'])->with('error', 'Start date cannot be in the past');
        }

        // Validate event type specific documents
        if ($request->event_type === 'inside') {
            $request->validate([
                'letter_of_intent' => 'required|file|mimes:pdf|max:10240',
                'letter_for_venue' => 'nullable|file|mimes:pdf|max:10240',
            ]);
        } else {
            $request->validate([
                'letter_of_intent' => 'required|file|mimes:pdf|max:10240',
                'outside_event_form' => 'required|file|mimes:pdf|max:10240',
                'letter_for_venue' => 'nullable|file|mimes:pdf|max:10240',
                'letter_for_participation' => 'nullable|file|mimes:pdf|max:10240',
                'recommending_approval' => 'nullable|file|mimes:pdf|max:10240',
            ]);
        }

        try {
            DB::beginTransaction();

            // Log the application ID for debugging
            \Illuminate\Support\Facades\Log::info('Creating event with application ID', [
                'application_id' => $application->application_id,
                'user_orgs_id' => $user->orgs_id
            ]);

            $eventData = [
                'organization_id' => $application->application_id,
                'event_name' => $validated['event_name'],
                'location' => $validated['location'],
                'description' => $validated['description'],
                'start_date' => $validated['start_date'],
                'end_date' => $validated['end_date'],
                'event_type' => $validated['event_type'],
                'is_sdg_aligned' => $request->boolean('is_sdg_aligned'),
                'selected_sdgs' => $request->input('selected_sdgs'),
                'overall_status' => 'pending',
                'sas_status' => 'pending',
                'adviser_status' => 'pending',
                'dean_status' => 'pending',
                'campus_director_status' => 'pending',
            ];

            // Handle file uploads
            if ($request->hasFile('letter_of_intent')) {
                $eventData['letter_of_intent'] = $request->file('letter_of_intent')
                    ->store('event_documents', 'public');
            }

            if ($request->hasFile('letter_for_venue')) {
                $eventData['letter_for_venue'] = $request->file('letter_for_venue')
                    ->store('event_documents', 'public');
            }

            if ($request->hasFile('letter_for_participation')) {
                $eventData['letter_for_participation'] = $request->file('letter_for_participation')
                    ->store('event_documents', 'public');
            }

            if ($request->hasFile('outside_event_form')) {
                $eventData['outside_event_form'] = $request->file('outside_event_form')
                    ->store('event_documents', 'public');
            }

            if ($request->hasFile('recommending_approval')) {
                $eventData['recommending_approval'] = $request->file('recommending_approval')
                    ->store('event_documents', 'public');
            }

            // Handle other documents
            if ($request->hasFile('other_documents')) {
                $otherDocs = [];
                foreach ($request->file('other_documents') as $file) {
                    $otherDocs[] = $file->store('event_documents', 'public');
                }
                $eventData['other_documents'] = json_encode($otherDocs);
            }

            // Use DB insert instead of Event model to avoid column mismatch
            $eventId = DB::table('events')->insertGetId($eventData);

            DB::commit();

            \Illuminate\Support\Facades\Log::info('Event created successfully', [
                'event_id' => $eventId
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Event submitted successfully! Waiting for SAS review.',
                'redirect' => route('organization.events.index')
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            
            // CRITICAL DEBUG - Add detailed logging
            \Illuminate\Support\Facades\Log::error('Event creation FAILED - DETAILED DEBUG', [
                'error_message' => $e->getMessage(),
                'application_id_used' => $application->application_id ?? 'NULL',
                'user_orgs_id' => $user->orgs_id ?? 'NULL',
                'eventData_organization_id' => $eventData['organization_id'] ?? 'NULL'
            ]);
            
            \Illuminate\Support\Facades\Log::error('Event creation failed: ' . $e->getMessage());
            return back()->withInput()
                ->with('error', 'An error occurred while creating the event: ' . $e->getMessage());
        }
    }

    /**
     * Display event details
     */
    public function show(Event $event)
    {
        $user = Auth::user();
        
        // Check if user can access this event
        if (!$this->canAccessEvent($event, $user)) {
            abort(403, 'Unauthorized access to this event');
        }

        return view('student-organization.events.show', compact('event'));
    }

    /**
     * Download event document
     */
    public function downloadDocument(Event $event, $documentType)
    {
        $user = Auth::user();
        
        // Check if user can access this event
        if (!$this->canAccessEvent($event, $user)) {
            abort(403);
        }

        $documentField = match($documentType) {
            'letter_of_intent' => 'letter_of_intent',
            'letter_for_venue' => 'letter_for_venue',
            'letter_for_participation' => 'letter_for_participation',
            'outside_event_form' => 'outside_event_form',
            'recommending_approval' => 'recommending_approval',
            default => null,
        };

        if (!$documentField || !$event->$documentField) {
            abort(404, 'Document not found');
        }

        $filePath = storage_path('app/public/' . $event->$documentField);
        
        if (!file_exists($filePath)) {
            abort(404, 'File not found');
        }

        return response()->download($filePath);
    }

    /**
     * Check if user can access event
     */
    private function canAccessEvent(Event $event, $user): bool
    {
        // Organization owns the event - check via application
        $application = DB::table('organization_applications')
            ->where('orgsync_organization_id', $user->orgs_id)
            ->first();
            
        if ($application && $application->id === $event->organization_id) {
            return true;
        }

        // SAS staff can view all events
        if ($user->hasRole('sas_staff') || $user->hasRole('co_sas_staff')) {
            return true;
        }

        // Adviser can view their organization's events
        if ($user->hasRole('adviser')) {
            $adviserOrgs = $user->adviserOrganizations->pluck('orgs_id');
            if ($adviserOrgs->contains($event->organization_id)) {
                return true;
            }
        }

        // Dean can view departmental events
        if ($user->hasRole('dean') && $event->requiresDeanApproval()) {
            return true;
        }

        // Director can view all events
        if ($user->hasRole('director')) {
            return true;
        }

        return false;
    }
}
