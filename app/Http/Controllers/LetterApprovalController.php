<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\OrgLetter;
use App\Models\LetterApprovalStep;
use App\Services\LetterRoutingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * Example controller showing how to use the LetterRoutingService
 * 
 * This is a reference implementation. You should integrate these methods
 * into your existing controllers as needed.
 */
class LetterApprovalController extends Controller
{
    protected $routingService;

    public function __construct(LetterRoutingService $routingService)
    {
        $this->routingService = $routingService;
    }

    /**
     * Create a new letter request with approval routing
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function createLetterRequest(Request $request)
    {
        $validated = $request->validate([
            'organization_id' => 'required|string',
            'event_id' => 'required|exists:events,id',
            'document_type' => 'required|string',
            'document_category' => 'nullable|string',
            'original_file_path' => 'required|string',
        ]);

        DB::beginTransaction();
        try {
            // Load the event with organization relationships
            $event = Event::with(['organization', 'organizationOld.organizationDetail'])
                ->findOrFail($validated['event_id']);

            // Create the letter
            $letter = OrgLetter::create([
                'organization_id' => $validated['organization_id'],
                'event_id' => $validated['event_id'],
                'document_type' => $validated['document_type'],
                'document_category' => $validated['document_category'] ?? 'event',
                'original_file_path' => $validated['original_file_path'],
                'status' => 'pending',
                'doc_created_at' => now(),
            ]);

            // Create approval steps based on routing logic
            $this->routingService->createApprovalSteps($letter, $event);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Letter request created successfully',
                'data' => [
                    'letter' => $letter,
                    'approval_steps' => $letter->approvalSteps()->orderedByStep()->get(),
                ],
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error creating letter request',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get pending letters for the current user based on their role
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getPendingLettersForUser(Request $request)
    {
        $user = Auth::user();
        
        // Determine user's role for letter approval
        $approverRole = $this->getUserApproverRole($user);
        
        if (!$approverRole) {
            return response()->json([
                'success' => false,
                'message' => 'User does not have letter approval privileges',
            ], 403);
        }

        // Get pending approval steps for this role
        $pendingSteps = LetterApprovalStep::with(['letter.organization', 'letter.event'])
            ->forRole($approverRole)
            ->pending()
            ->orderedByStep()
            ->get()
            ->filter(function ($step) {
                return $step->isActive(); // Only show steps where all previous steps are approved
            });

        return response()->json([
            'success' => true,
            'data' => $pendingSteps,
        ]);
    }

    /**
     * Approve a letter approval step
     * 
     * @param Request $request
     * @param int $stepId
     * @return \Illuminate\Http\JsonResponse
     */
    public function approveStep(Request $request, int $stepId)
    {
        $validated = $request->validate([
            'comments' => 'nullable|string|max:1000',
        ]);

        $user = Auth::user();
        $step = LetterApprovalStep::with('letter')->findOrFail($stepId);

        // Verify user has permission to approve this step
        if (!$this->userCanApproveStep($user, $step)) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to approve this step',
            ], 403);
        }

        // Verify this is the active step
        if (!$step->isActive()) {
            return response()->json([
                'success' => false,
                'message' => 'This step cannot be approved yet. Previous steps must be completed first.',
            ], 400);
        }

        DB::beginTransaction();
        try {
            $this->routingService->approveStep(
                $step,
                $user->user_id,
                $validated['comments'] ?? null
            );

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Step approved successfully',
                'data' => [
                    'step' => $step->fresh(),
                    'letter' => $step->letter->fresh(),
                    'progress' => $this->routingService->getProgress($step->letter),
                ],
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error approving step',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Reject a letter approval step
     * 
     * @param Request $request
     * @param int $stepId
     * @return \Illuminate\Http\JsonResponse
     */
    public function rejectStep(Request $request, int $stepId)
    {
        $validated = $request->validate([
            'comments' => 'required|string|max:1000',
        ]);

        $user = Auth::user();
        $step = LetterApprovalStep::with('letter')->findOrFail($stepId);

        // Verify user has permission to reject this step
        if (!$this->userCanApproveStep($user, $step)) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to reject this step',
            ], 403);
        }

        // Verify this is the active step
        if (!$step->isActive()) {
            return response()->json([
                'success' => false,
                'message' => 'This step cannot be rejected at this time.',
            ], 400);
        }

        DB::beginTransaction();
        try {
            $this->routingService->rejectStep(
                $step,
                $user->user_id,
                $validated['comments']
            );

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Step rejected successfully',
                'data' => [
                    'step' => $step->fresh(),
                    'letter' => $step->letter->fresh(),
                ],
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error rejecting step',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get letter approval status and progress
     * 
     * @param int $letterId
     * @return \Illuminate\Http\JsonResponse
     */
    public function getLetterStatus(int $letterId)
    {
        $letter = OrgLetter::with(['approvalSteps.approver', 'organization', 'event'])
            ->findOrFail($letterId);

        $progress = $this->routingService->getProgress($letter);
        $currentStep = $this->routingService->getNextPendingStep($letter);

        return response()->json([
            'success' => true,
            'data' => [
                'letter' => $letter,
                'progress' => $progress,
                'current_step' => $currentStep,
                'approval_steps' => $letter->approvalSteps()->orderedByStep()->get(),
            ],
        ]);
    }

    /**
     * Determine the user's approver role
     * 
     * @param \App\Models\User $user
     * @return string|null
     */
    protected function getUserApproverRole($user): ?string
    {
        // Map user roles to approver roles
        if ($user->hasRole('sas_staff') || $user->hasRole('co_sas_staff')) {
            return 'sas';
        }
        
        if ($user->hasRole('dean')) {
            return 'college_dean';
        }
        
        if ($user->hasRole('dean_cot')) {
            return 'dean_cot';
        }
        
        if ($user->hasRole('director') || $user->hasRole('campus_director')) {
            return 'campus_director';
        }
        
        if ($user->hasRole('adviser')) {
            return 'adviser';
        }
        
        if ($user->hasRole('student')) {
            return 'student';
        }
        
        return null;
    }

    /**
     * Check if user can approve a specific step
     * 
     * @param \App\Models\User $user
     * @param LetterApprovalStep $step
     * @return bool
     */
    protected function userCanApproveStep($user, LetterApprovalStep $step): bool
    {
        $userRole = $this->getUserApproverRole($user);
        
        if (!$userRole) {
            return false;
        }

        // Special handling for college dean and dean_cot
        if ($step->approver_role === 'dean_cot' && $userRole === 'college_dean') {
            // Check if user is specifically the Dean of COT
            // You may need to add additional logic here to verify the specific college
            return $user->hasRole('dean_cot');
        }

        return $userRole === $step->approver_role;
    }
}
