<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Services\SignatureManagementService;

class EventSignatureController extends Controller
{
    protected $signatureService;

    public function __construct(SignatureManagementService $signatureService)
    {
        $this->signatureService = $signatureService;
    }
    /**
     * List events pending signature for current user's role
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $role = $this->mapUserRoleToSignatoryRole($user);
        
        if (!$role) {
            abort(403, 'You do not have signatory permissions');
        }

        $query = Event::with('organization')->where('overall_status', 'pending');

        // Filter based on role
        switch($role) {
            case 'sas':
                $query->where('sas_status', 'pending');
                break;
            case 'adviser':
                // Adviser can only see events from their organizations
                $orgIds = $user->adviserOrganizations->pluck('orgs_id');
                $query->whereIn('organization_id', $orgIds)
                      ->where('sas_status', 'approved')
                      ->where('adviser_status', 'pending');
                break;
            case 'dean':
                $query->where('sas_status', 'approved')
                      ->where('adviser_status', 'approved')
                      ->where('dean_status', 'pending');
                break;
            case 'director':
                $query->where('sas_status', 'approved')
                      ->where('adviser_status', 'approved')
                      ->where(function($q) {
                          // Dean approved or not required
                          $q->where('dean_status', 'approved')
                            ->orWhereHas('organization.organizationDetail', function($q2) {
                                $q2->where('department_type', '!=', 'departmental');
                            });
                      })
                      ->where('campus_director_status', 'pending');
                break;
        }

        $events = $query->orderBy('created_at', 'asc')->get();

        $viewPath = $this->getViewPathForRole($role);
        return view($viewPath, compact('events', 'role'));
    }

    /**
     * Show event details for signature
     */
    public function show(Event $event, Request $request)
    {
        $user = Auth::user();
        $role = $this->mapUserRoleToSignatoryRole($user);

        if (!$role || !$event->canUserSign($user)) {
            abort(403, 'You cannot sign this event');
        }

        $viewPath = $this->getShowViewPathForRole($role);
        return view($viewPath, compact('event', 'role'));
    }

    /**
     * Approve and sign event
     */
    public function sign(Event $event, Request $request)
    {
        $user = Auth::user();
        $role = $this->mapUserRoleToSignatoryRole($user);

        if (!$role || !$event->canUserSign($user)) {
            return back()->with('error', 'You cannot sign this event');
        }

        $request->validate([
            'remarks' => 'nullable|string|max:500',
            'signature_data' => 'nullable|string', // Base64 encoded signature from pad
            'signature_file' => 'nullable|file|mimes:png|max:2048', // Uploaded PNG signature
        ]);

        // Validate signature requirement for non-SAS roles
        $signatoryRoleMap = [
            'sas' => 'sas',
            'adviser' => 'adviser',
            'dean' => 'college_dean',
            'director' => 'campus_director'
        ];
        $signatoryRole = $signatoryRoleMap[$role] ?? $role;

        // SAS doesn't require signature (watermark only)
        if ($role !== 'sas' && !$request->filled('signature_data') && !$request->hasFile('signature_file')) {
            return back()->with('error', 'Please provide a signature (draw or upload)');
        }

        try {
            if ($role === 'sas') {
                // Use SignatureManagementService for SAS (watermark only)
                $result = $this->signatureService->processSasApproval(
                    $event->event_id,
                    $user->id,
                    $user->name ?? 'SAS Dean',
                    $request->input('remarks')
                );
            } else {
                // Use SignatureManagementService for other roles (with signature)
                $result = $this->signatureService->processSignatureApproval(
                    $event->event_id,
                    $signatoryRole,
                    $user->id,
                    $user->name ?? ucfirst(str_replace('_', ' ', $signatoryRole)),
                    $request->input('signature_data'),
                    $request->file('signature_file'),
                    $request->input('remarks')
                );
            }

            if (!$result['success']) {
                return back()->with('error', $result['message']);
            }

            // Also update the Event model for backward compatibility
            DB::beginTransaction();
            
            switch($role) {
                case 'sas':
                    $event->sas_status = 'approved';
                    $event->sas_approved_at = now();
                    $event->sas_remarks = $request->input('remarks');
                    break;
                case 'adviser':
                    $event->adviser_status = 'approved';
                    $event->adviser_approved_at = now();
                    $event->adviser_remarks = $request->input('remarks');
                    break;
                case 'dean':
                    $event->dean_status = 'approved';
                    $event->dean_approved_at = now();
                    $event->dean_remarks = $request->input('remarks');
                    break;
                case 'director':
                    $event->campus_director_status = 'approved';
                    $event->campus_director_approved_at = now();
                    $event->campus_director_remarks = $request->input('remarks');
                    
                    // If director approves, event is fully approved
                    if ($event->allSignaturesCompleted()) {
                        $event->overall_status = 'approved';
                        $event->final_approved_at = now();
                    }
                    break;
            }

            $event->save();
            DB::commit();

            // Check if event is now fully approved
            $message = 'Event approved successfully';
            if ($result['is_fully_approved'] ?? false) {
                $message = 'Event is now fully approved. All signatures have been applied to documents.';
            }

            return redirect()->route("events.signatures.{$role}.index")
                ->with('success', $message);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Event signature failed: " . $e->getMessage());
            return back()->with('error', 'Failed to sign event. Please try again.');
        }
    }

    /**
     * Reject event
     */
    public function reject(Event $event, Request $request)
    {
        $user = Auth::user();
        $role = $this->mapUserRoleToSignatoryRole($user);

        if (!$role || !$event->canUserSign($user)) {
            return back()->with('error', 'You cannot reject this event');
        }

        $request->validate([
            'remarks' => 'required|string|max:500',
        ]);

        // Map role to signatory role
        $signatoryRoleMap = [
            'sas' => 'sas',
            'adviser' => 'adviser',
            'dean' => 'college_dean',
            'director' => 'campus_director'
        ];
        $signatoryRole = $signatoryRoleMap[$role] ?? $role;

        try {
            // Use SignatureManagementService for rejection
            $result = $this->signatureService->rejectApproval(
                $event->event_id,
                $signatoryRole,
                $user->id,
                $user->name ?? ucfirst(str_replace('_', ' ', $signatoryRole)),
                $request->input('remarks')
            );

            if (!$result['success']) {
                return back()->with('error', $result['message']);
            }

            // Also update the Event model for backward compatibility
            DB::beginTransaction();

            switch($role) {
                case 'sas':
                    $event->sas_status = 'rejected';
                    $event->sas_approved_at = now();
                    $event->sas_remarks = $request->input('remarks');
                    break;
                case 'adviser':
                    $event->adviser_status = 'rejected';
                    $event->adviser_approved_at = now();
                    $event->adviser_remarks = $request->input('remarks');
                    break;
                case 'dean':
                    $event->dean_status = 'rejected';
                    $event->dean_approved_at = now();
                    $event->dean_remarks = $request->input('remarks');
                    break;
                case 'director':
                    $event->campus_director_status = 'rejected';
                    $event->campus_director_approved_at = now();
                    $event->campus_director_remarks = $request->input('remarks');
                    break;
            }

            // Set overall status to rejected
            $event->overall_status = 'rejected';
            $event->save();

            DB::commit();

            return redirect()->route("events.signatures.{$role}.index")
                ->with('success', 'Event rejected');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Event rejection failed: " . $e->getMessage());
            return back()->with('error', 'Failed to reject event. Please try again.');
        }
    }

    /**
     * Get signature status for an event (AJAX endpoint)
     */
    public function getSignatureStatus(Request $request, $eventId)
    {
        $status = $this->signatureService->getEventSignatureStatus($eventId);
        
        return response()->json([
            'success' => true,
            'data' => $status
        ]);
    }

    /**
     * Universal approval endpoint (for AJAX calls)
     */
    public function approveEvent(Request $request)
    {
        $request->validate([
            'event_id' => 'required',
            'signatory_role' => 'required|in:sas,adviser,college_dean,campus_director',
            'signature_data' => 'nullable|string',
            'signature_file' => 'nullable|file|mimes:png|max:2048',
            'remarks' => 'nullable|string|max:1000'
        ]);

        $userId = session('user_id') ?? Auth::id();
        $userName = session('user_name') ?? (Auth::user()->name ?? 'Unknown');
        $role = $request->input('signatory_role');

        // Validate signature for non-SAS roles
        if ($role !== 'sas' && !$request->filled('signature_data') && !$request->hasFile('signature_file')) {
            return response()->json([
                'success' => false,
                'message' => 'Please provide a signature (draw or upload)'
            ], 422);
        }

        if ($role === 'sas') {
            $result = $this->signatureService->processSasApproval(
                $request->event_id,
                $userId,
                $userName,
                $request->remarks
            );
        } else {
            $result = $this->signatureService->processSignatureApproval(
                $request->event_id,
                $role,
                $userId,
                $userName,
                $request->input('signature_data'),
                $request->file('signature_file'),
                $request->remarks
            );
        }

        return response()->json($result);
    }

    /**
     * Universal rejection endpoint (for AJAX calls)
     */
    public function rejectEventAjax(Request $request)
    {
        $request->validate([
            'event_id' => 'required',
            'signatory_role' => 'required|in:sas,adviser,college_dean,campus_director',
            'reason' => 'required|string|max:1000'
        ]);

        $userId = session('user_id') ?? Auth::id();
        $userName = session('user_name') ?? (Auth::user()->name ?? 'Unknown');

        $result = $this->signatureService->rejectApproval(
            $request->event_id,
            $request->signatory_role,
            $userId,
            $userName,
            $request->reason
        );

        return response()->json($result);
    }

    /**
     * Map user role to signatory role
     */
    private function mapUserRoleToSignatoryRole($user): ?string
    {
        if ($user->hasRole('sas_staff') || $user->hasRole('co_sas_staff')) {
            return 'sas';
        }
        if ($user->hasRole('adviser')) {
            return 'adviser';
        }
        if ($user->hasRole('dean') || $user->hasRole('college_dean')) {
            return 'dean';
        }
        if ($user->hasRole('director') || $user->hasRole('campus_director') || $user->hasRole('cd')) {
            return 'director';
        }
        return null;
    }

    /**
     * Get view path for role's event list
     */
    private function getViewPathForRole($role): string
    {
        return match($role) {
            'sas' => 'sas.events.index',
            'adviser' => 'adviser.events.index',
            'dean' => 'dean.events.index',
            'director' => 'director.events.index',
            default => 'events.signatures.index'
        };
    }

    /**
     * Get view path for role's event detail
     */
    private function getShowViewPathForRole($role): string
    {
        return match($role) {
            'sas' => 'sas.events.show',
            'adviser' => 'adviser.events.show',
            'dean' => 'dean.events.show',
            'director' => 'director.events.show',
            default => 'events.signatures.show'
        };
    }
}
