<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\EventSignature;
use App\Services\EventSignatoryService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class EventSignatureController extends Controller
{
    protected $signatoryService;

    public function __construct(EventSignatoryService $signatoryService)
    {
        $this->signatoryService = $signatoryService;
    }

    /**
     * Display events awaiting signature for current user
     */
    public function index()
    {
        $userRole = session('user_role');
        $userId = session('user_id');

        if (!$userRole) {
            return redirect()->route('login')->with('error', 'Please log in.');
        }

        // Map user role to signatory role
        $signatoryRole = $this->mapUserRoleToSignatoryRole($userRole);

        if (!$signatoryRole) {
            return redirect()->back()->with('error', 'You do not have signatory permissions.');
        }

        // Get events with pending signatures for this role
        $events = Event::whereHas('signatures', function ($query) use ($signatoryRole, $userId) {
            $query->where('signatory_role', $signatoryRole)
                  ->where('signature_status', 'pending');
            
            // If specific user assigned, filter by user ID
            if ($userId) {
                $query->where(function ($q) use ($userId) {
                    $q->whereNull('signatory_user_id')
                      ->orWhere('signatory_user_id', $userId);
                });
            }
        })
        ->with(['organization', 'documents', 'signatures'])
        ->orderBy('submitted_at', 'desc')
        ->get();

        $viewPath = $this->getViewPathForRole($userRole);

        return view($viewPath, compact('events'));
    }

    /**
     * Show event details for signature
     */
    public function show($eventId)
    {
        $event = Event::with(['documents.signatures', 'organization'])
            ->findOrFail($eventId);

        $userRole = session('user_role');
        $userId = session('user_id');

        $signatoryRole = $this->mapUserRoleToSignatoryRole($userRole);

        // Get signatures pending for this user
        $pendingSignatures = $event->signatures()
            ->where('signatory_role', $signatoryRole)
            ->where('signature_status', 'pending')
            ->get();

        $viewPath = $this->getShowViewPathForRole($userRole);

        return view($viewPath, compact('event', 'pendingSignatures'));
    }

    /**
     * Sign document (approve)
     */
    public function sign(Request $request, $signatureId)
    {
        $signature = EventSignature::findOrFail($signatureId);
        $userId = session('user_id');
        $userRole = session('user_role');

        // Validate user can sign
        if (!$this->signatoryService->canUserSign($signature, $userId, $userRole)) {
            return response()->json([
                'success' => false,
                'message' => 'You are not authorized to sign this document or it is not your turn yet.'
            ], 403);
        }

        $validated = $request->validate([
            'signature_data' => 'required|string', // Base64 signature image or signature API token
            'comments' => 'nullable|string|max:1000',
        ]);

        $success = $this->signatoryService->processSignature(
            $signature,
            'approve',
            $validated['signature_data'],
            $validated['comments'] ?? null
        );

        if ($success) {
            return response()->json([
                'success' => true,
                'message' => 'Document signed successfully!',
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Failed to sign document. Please try again.'
        ], 500);
    }

    /**
     * Reject/decline signature
     */
    public function reject(Request $request, $signatureId)
    {
        $signature = EventSignature::findOrFail($signatureId);
        $userId = session('user_id');
        $userRole = session('user_role');

        // Validate user can reject
        if (!$this->signatoryService->canUserSign($signature, $userId, $userRole)) {
            return response()->json([
                'success' => false,
                'message' => 'You are not authorized to reject this document.'
            ], 403);
        }

        $validated = $request->validate([
            'comments' => 'required|string|max:1000',
        ]);

        $success = $this->signatoryService->processSignature(
            $signature,
            'reject',
            null,
            $validated['comments']
        );

        if ($success) {
            return response()->json([
                'success' => true,
                'message' => 'Document rejected.',
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Failed to reject document. Please try again.'
        ], 500);
    }

    /**
     * Map user role to signatory role
     */
    private function mapUserRoleToSignatoryRole($userRole): ?string
    {
        $mapping = [
            'sas' => 'sas',
            'co-sas' => 'sas',
            'adviser' => 'adviser',
            'college dean' => 'college_dean',
            'campus director' => 'campus_director',
        ];

        return $mapping[strtolower($userRole)] ?? null;
    }

    /**
     * Get view path based on user role
     */
    private function getViewPathForRole($userRole): string
    {
        $viewMap = [
            'sas' => 'sas.events.index',
            'co-sas' => 'sas.events.index',
            'adviser' => 'adviser.events.index',
            'college dean' => 'dean.events.index',
            'campus director' => 'director.events.index',
        ];

        return $viewMap[strtolower($userRole)] ?? 'events.index';
    }

    /**
     * Get show view path based on user role
     */
    private function getShowViewPathForRole($userRole): string
    {
        $viewMap = [
            'sas' => 'sas.events.show',
            'co-sas' => 'sas.events.show',
            'adviser' => 'adviser.events.show',
            'college dean' => 'dean.events.show',
            'campus director' => 'director.events.show',
        ];

        return $viewMap[strtolower($userRole)] ?? 'events.show';
    }
}
