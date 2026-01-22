<?php

namespace App\Services;

use App\Models\Event;
use App\Models\OrgLetter;
use App\Models\LetterApprovalStep;

class LetterRoutingService
{
    /**
     * Build the letter approval routing steps based on organization type and event type.
     * 
     * Routing logic:
     * - Unified Inside: student -> adviser -> sas -> campus_director
     * - Unified Outside: student -> adviser -> dean_cot (Chief of Security) -> sas -> campus_director
     * - Departmental Inside: student -> adviser -> college_dean -> sas -> campus_director
     * - Departmental Outside: student -> adviser -> college_dean -> dean_cot (Chief of Security) -> sas -> campus_director
     * 
     * @param Event $event The event associated with the letter
     * @return array Array of approver roles in sequence order
     */
    public function buildLetterRouting(Event $event): array
    {
        // Get organization type from the event's organization
        $orgType = $this->getOrganizationType($event);
        
        // Get event type (inside/outside)
        $evType = $this->getEventType($event);
        $isOutside = $evType === 'outside';
        
        // Normalize org type - check if departmental
        $isDepartmental = in_array(strtolower($orgType), ['departmental', 'academic', 'college-based']);
        
        $steps = [];
        
        // Step 1: Always start with student and adviser
        $steps[] = 'student';
        $steps[] = 'adviser';
        
        if ($isOutside) {
            // ========== OUTSIDE EVENTS ==========
            if ($isDepartmental) {
                // departmental outside:
                // student -> adviser -> college dean -> dean_cot (Chief of Security) -> SAS -> Campus Director
                $steps[] = 'college_dean';
                $steps[] = 'dean_cot'; // Dean of College of Technology (Chief of Security)
                $steps[] = 'sas';
                $steps[] = 'campus_director';
            } else {
                // unified outside:
                // student -> adviser -> dean_cot (Chief of Security) -> SAS -> Campus Director
                $steps[] = 'dean_cot'; // Dean of College of Technology (Chief of Security)
                $steps[] = 'sas';
                $steps[] = 'campus_director';
            }
        } else {
            // ========== INSIDE/NORMAL EVENTS ==========
            if ($isDepartmental) {
                // departmental:
                // student -> adviser -> college dean -> SAS -> Campus Director
                $steps[] = 'college_dean';
                $steps[] = 'sas';
                $steps[] = 'campus_director';
            } else {
                // unified:
                // student -> adviser -> SAS -> Campus Director
                $steps[] = 'sas';
                $steps[] = 'campus_director';
            }
        }
        
        return $steps;
    }
    
    /**
     * Create letter approval steps for a given letter request.
     * 
     * @param OrgLetter $letter The letter to create approval steps for
     * @param Event $event The event associated with the letter
     * @return void
     */
    public function createApprovalSteps(OrgLetter $letter, Event $event): void
    {
        $routingSteps = $this->buildLetterRouting($event);
        
        foreach ($routingSteps as $order => $role) {
            LetterApprovalStep::create([
                'letter_request_id' => $letter->document_id,
                'step_order' => $order + 1,
                'approver_role' => $role,
                'status' => 'pending',
            ]);
        }
    }
    
    /**
     * Get the next pending approval step for a letter.
     * 
     * @param OrgLetter $letter
     * @return LetterApprovalStep|null
     */
    public function getNextPendingStep(OrgLetter $letter): ?LetterApprovalStep
    {
        return $letter->approvalSteps()
            ->where('status', 'pending')
            ->orderBy('step_order')
            ->first();
    }
    
    /**
     * Approve a step and move to the next one.
     * 
     * @param LetterApprovalStep $step
     * @param int $userId The user ID who is approving
     * @param string|null $comments Optional comments
     * @return bool
     */
    public function approveStep(LetterApprovalStep $step, int $userId, ?string $comments = null): bool
    {
        $step->update([
            'status' => 'approved',
            'approved_by' => $userId,
            'approved_at' => now(),
            'comments' => $comments,
        ]);
        
        // Check if all steps are approved
        $letter = $step->letter;
        if ($this->allStepsApproved($letter)) {
            $letter->update([
                'status' => 'completed',
                'doc_signed_at' => now(),
            ]);
        } else {
            $letter->update([
                'status' => 'in_progress',
            ]);
        }
        
        return true;
    }
    
    /**
     * Reject a step and update the letter status.
     * 
     * @param LetterApprovalStep $step
     * @param int $userId The user ID who is rejecting
     * @param string $comments Rejection reason
     * @return bool
     */
    public function rejectStep(LetterApprovalStep $step, int $userId, string $comments): bool
    {
        $step->update([
            'status' => 'rejected',
            'approved_by' => $userId,
            'approved_at' => now(),
            'comments' => $comments,
        ]);
        
        $step->letter->update([
            'status' => 'rejected',
            'remarks' => $comments,
        ]);
        
        return true;
    }
    
    /**
     * Check if all approval steps are approved.
     * 
     * @param OrgLetter $letter
     * @return bool
     */
    public function allStepsApproved(OrgLetter $letter): bool
    {
        return $letter->approvalSteps()
            ->where('status', '!=', 'approved')
            ->count() === 0;
    }
    
    /**
     * Get organization type from the event.
     * 
     * @param Event $event
     * @return string
     */
    protected function getOrganizationType(Event $event): string
    {
        // Try to get from organization application
        if ($event->organization && $event->organization->organization_type) {
            return $event->organization->organization_type;
        }
        
        // Try to get from old organization structure via organizationDetail
        if ($event->organizationOld && $event->organizationOld->organizationDetail) {
            return $event->organizationOld->organizationDetail->orgs_type ?? 'independent';
        }
        
        // Default to unified
        return 'unified';
    }
    
    /**
     * Get event type (inside/outside) from the event.
     * 
     * @param Event $event
     * @return string
     */
    protected function getEventType(Event $event): string
    {
        // Check if the event has event_type field
        if ($event->event_type) {
            return strtolower($event->event_type);
        }
        
        // Default to inside
        return 'inside';
    }
    
    /**
     * Get the current step number and total steps for display.
     * 
     * @param OrgLetter $letter
     * @return array ['current' => int, 'total' => int]
     */
    public function getProgress(OrgLetter $letter): array
    {
        $totalSteps = $letter->approvalSteps()->count();
        $approvedSteps = $letter->approvalSteps()->where('status', 'approved')->count();
        
        return [
            'current' => $approvedSteps,
            'total' => $totalSteps,
            'percentage' => $totalSteps > 0 ? ($approvedSteps / $totalSteps) * 100 : 0,
        ];
    }
}
