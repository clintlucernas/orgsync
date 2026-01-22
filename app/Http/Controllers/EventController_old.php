<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\EventDocument;
use App\Models\EventSignature;
use App\Services\EventSignatoryService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class EventController extends Controller
{
    protected $signatoryService;

    public function __construct(EventSignatoryService $signatoryService)
    {
        $this->signatoryService = $signatoryService;
    }

    /**
     * Display events list for student organization
     */
    public function index()
    {
        $orgsId = session('organization_id');
        
        if (!$orgsId) {
            return redirect()->route('login')->with('error', 'Please log in as a student organization.');
        }

        $events = Event::where('orgs_id', $orgsId)
            ->with(['documents', 'signatures'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('student-organization.events.index', compact('events'));
    }

    /**
     * Show create event form
     */
    public function create()
    {
        $orgsId = session('organization_id');
        
        if (!$orgsId) {
            return redirect()->route('login')->with('error', 'Please log in as a student organization.');
        }

        return view('student-organization.events.create');
    }

    /**
     * Store new event
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'event_name' => 'required|string|max:255',
            'event_type' => 'required|in:inside,outside',
            'venue_location' => 'required|string|max:255',
            'short_description' => 'required|string',
            'department_type' => 'nullable|in:departmental,general',
            'date_started' => 'required|date',
            'date_ended' => 'required|date|after_or_equal:date_started',
            'is_sdg_aligned' => 'required|boolean',
            'sdg_icons' => 'nullable|array',
            'sdg_icons.*' => 'integer|min:1|max:17',
            
            // Inside event documents
            'letter_of_intent' => 'required_if:event_type,inside|file|mimes:pdf,doc,docx|max:10240',
            'program_flow' => 'required_if:event_type,inside|file|mimes:pdf,doc,docx|max:10240',
            'other_documents_inside' => 'nullable|array',
            'other_documents_inside.*' => 'file|mimes:pdf,doc,docx,jpg,jpeg,png|max:10240',
            
            // Outside event documents
            'outside_letter_of_intent' => 'required_if:event_type,outside|file|mimes:pdf,doc,docx|max:10240',
            'outside_event_form' => 'required_if:event_type,outside|file|mimes:pdf,doc,docx|max:10240',
            'adviser_letter' => 'required_if:event_type,outside|file|mimes:pdf,doc,docx|max:10240',
            'participants_list' => 'required_if:event_type,outside|file|mimes:pdf,doc,docx,xlsx|max:10240',
            'director_letter' => 'required_if:event_type,outside|file|mimes:pdf,doc,docx|max:10240',
            'other_documents_outside' => 'nullable|array',
            'other_documents_outside.*' => 'file|mimes:pdf,doc,docx,jpg,jpeg,png|max:10240',
        ]);

        $orgsId = session('organization_id');
        
        if (!$orgsId) {
            return back()->with('error', 'Session expired. Please log in again.');
        }

        try {
            DB::beginTransaction();

            // Create event
            $event = Event::create([
                'orgs_id' => $orgsId,
                'event_name' => $validated['event_name'],
                'event_type' => $validated['event_type'],
                'venue_location' => $validated['venue_location'],
                'short_description' => $validated['short_description'],
                'department_type' => $validated['department_type'] ?? null,
                'date_started' => $validated['date_started'],
                'date_ended' => $validated['date_ended'],
                'is_sdg_aligned' => $validated['is_sdg_aligned'],
                'sdg_icons' => $validated['sdg_icons'] ?? null,
                'status' => 'draft',
            ]);

            // Upload and store documents based on event type
            if ($validated['event_type'] === 'inside') {
                $this->storeInsideEventDocuments($event, $request);
            } else {
                $this->storeOutsideEventDocuments($event, $request);
            }

            // Submit event and initialize signatory routing
            $event->update([
                'status' => 'submitted',
                'submitted_at' => now(),
            ]);

            // Initialize signatory workflow
            $this->signatoryService->initializeEventSignatures($event);

            DB::commit();

            Log::info('Event created successfully', [
                'event_id' => $event->event_id,
                'organization' => $orgsId,
                'event_type' => $event->event_type
            ]);

            return redirect()->route('student-organization.events.show', $event->event_id)
                ->with('success', 'Event created successfully and submitted for approval!');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to create event: ' . $e->getMessage());
            
            return back()->withInput()
                ->with('error', 'Failed to create event: ' . $e->getMessage());
        }
    }

    /**
     * Store inside event documents
     */
    private function storeInsideEventDocuments(Event $event, Request $request)
    {
        // Letter of Intent
        if ($request->hasFile('letter_of_intent')) {
            $this->uploadDocument($event, $request->file('letter_of_intent'), 'letter_of_intent', true);
        }

        // Program Flow
        if ($request->hasFile('program_flow')) {
            $this->uploadDocument($event, $request->file('program_flow'), 'program_flow', true);
        }

        // Other documents
        if ($request->hasFile('other_documents_inside')) {
            foreach ($request->file('other_documents_inside') as $file) {
                $this->uploadDocument($event, $file, 'other', false);
            }
        }
    }

    /**
     * Store outside event documents
     */
    private function storeOutsideEventDocuments(Event $event, Request $request)
    {
        // Letter of Intent
        if ($request->hasFile('outside_letter_of_intent')) {
            $this->uploadDocument($event, $request->file('outside_letter_of_intent'), 'letter_of_intent', true);
        }

        // Outside Event Form
        if ($request->hasFile('outside_event_form')) {
            $this->uploadDocument($event, $request->file('outside_event_form'), 'outside_event_form', true);
        }

        // Letter from Adviser
        if ($request->hasFile('adviser_letter')) {
            $this->uploadDocument($event, $request->file('adviser_letter'), 'adviser_letter', true);
        }

        // List of Participants
        if ($request->hasFile('participants_list')) {
            $this->uploadDocument($event, $request->file('participants_list'), 'participants_list', false);
        }

        // Letter for Campus Director
        if ($request->hasFile('director_letter')) {
            $this->uploadDocument($event, $request->file('director_letter'), 'director_letter', true);
        }

        // Other documents
        if ($request->hasFile('other_documents_outside')) {
            foreach ($request->file('other_documents_outside') as $file) {
                $this->uploadDocument($event, $file, 'other', false);
            }
        }
    }

    /**
     * Upload and store document
     */
    private function uploadDocument(Event $event, $file, string $documentType, bool $requiresSignature)
    {
        $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
        $filePath = $file->storeAs('event_documents/' . $event->event_id, $filename, 'public');

        EventDocument::create([
            'event_id' => $event->event_id,
            'document_type' => $documentType,
            'document_name' => $file->getClientOriginalName(),
            'file_path' => $filePath,
            'original_filename' => $file->getClientOriginalName(),
            'file_size' => $file->getSize(),
            'requires_signature' => $requiresSignature,
        ]);
    }

    /**
     * Show event details
     */
    public function show($eventId)
    {
        $event = Event::with(['documents.signatures', 'organization'])
            ->findOrFail($eventId);

        // Check access
        if (!$this->canAccessEvent($event)) {
            return redirect()->back()->with('error', 'Unauthorized access.');
        }

        return view('student-organization.events.show', compact('event'));
    }

    /**
     * Check if current user can access the event
     */
    private function canAccessEvent(Event $event): bool
    {
        $userRole = session('user_role');
        $orgsId = session('organization_id');

        // Student organization can access their own events
        if ($orgsId && $event->orgs_id === $orgsId) {
            return true;
        }

        // SAS, Adviser, Dean, Director can access events in their review queue
        if (in_array(strtolower($userRole), ['sas', 'co-sas', 'adviser', 'college dean', 'campus director'])) {
            return true;
        }

        return false;
    }

    /**
     * Download event document
     */
    public function downloadDocument($documentId)
    {
        $document = EventDocument::findOrFail($documentId);
        $event = $document->event;

        if (!$this->canAccessEvent($event)) {
            abort(403, 'Unauthorized access.');
        }

        // If document is fully signed, download the signed version
        if ($document->isFullySigned() && $document->signed_file_path) {
            $filePath = Storage::disk('public')->path($document->signed_file_path);
        } else {
            $filePath = Storage::disk('public')->path($document->file_path);
        }

        if (!file_exists($filePath)) {
            abort(404, 'File not found.');
        }

        return response()->download($filePath, $document->original_filename);
    }
}
