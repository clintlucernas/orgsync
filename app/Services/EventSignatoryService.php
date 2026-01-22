<?php

namespace App\Services;

use App\Models\Event;
use App\Models\EventDocument;
use App\Models\EventSignature;
use App\Models\User;
use App\Models\Organization;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class EventSignatoryService
{
    /**
     * Initialize signatory workflow for an event
     */
    public function initializeEventSignatures(Event $event): void
    {
        $documents = $event->documents()->where('requires_signature', true)->get();

        foreach ($documents as $document) {
            $this->createSignatoryChain($event, $document);
        }

        // Move event to SAS review
        $event->update(['status' => 'sas_review']);
    }

    /**
     * Create signatory chain for a document
     */
    private function createSignatoryChain(Event $event, EventDocument $document): void
    {
        $signatories = $this->getRequiredSignatories($event);
        $order = 1;

        foreach ($signatories as $signatory) {
            EventSignature::create([
                'event_document_id' => $document->id,
                'event_id' => $event->event_id,
                'signatory_role' => $signatory['role'],
                'signatory_user_id' => $signatory['user_id'] ?? null,
                'signatory_name' => $signatory['name'],
                'signatory_email' => $signatory['email'] ?? null,
                'signature_status' => 'pending',
                'signing_order' => $order++,
            ]);
        }
    }

    /**
     * Get required signatories for an event based on organization type
     * 
     * Routing Flow:
     * - Unified: Adviser -> SAS -> Campus Director
     * - Departmental: Adviser -> College Dean -> SAS -> Campus Director
     */
    private function getRequiredSignatories(Event $event): array
    {
        $signatories = [];
        $organization = $event->organization;
        
        // Determine if organization is departmental
        $isDepartmental = $this->isDepartmentalOrganization($organization);

        // Step 1: Organization Adviser (always first)
        if ($organization) {
            $adviser = $this->getOrganizationAdviser($organization);
            if ($adviser) {
                $signatories[] = [
                    'role' => 'adviser',
                    'user_id' => $adviser->user_id,
                    'name' => $adviser->complete_name,
                    'email' => $adviser->user_email,
                ];
            } else {
                $signatories[] = [
                    'role' => 'adviser',
                    'name' => 'Organization Adviser (Pending)',
                ];
            }
        }

        // Step 2: College Dean (only for departmental organizations)
        if ($isDepartmental) {
            $signatories[] = [
                'role' => 'college_dean',
                'name' => 'College Dean',
            ];
        }

        // Step 3: SAS Staff
        $signatories[] = [
            'role' => 'sas',
            'name' => 'SAS Staff',
        ];

        // Step 4: Campus Director (always last)
        $signatories[] = [
            'role' => 'campus_director',
            'name' => 'Campus Director',
        ];

        return $signatories;
    }

    /**
     * Check if organization is departmental
     */
    private function isDepartmentalOrganization($organization): bool
    {
        if (!$organization) {
            return false;
        }

        $orgType = $organization->organization_type ?? 
                   ($organization->organizationDetail->orgs_type ?? null);
        
        if (!$orgType) {
            return false;
        }

        return in_array(strtolower($orgType), ['departmental', 'academic', 'college-based']);
    }

    /**
     * Get organization's adviser
     */
    private function getOrganizationAdviser(Organization $organization): ?User
    {
        return User::where('orgs_id', $organization->orgs_id)
            ->where('user_role', 'adviser')
            ->first();
    }

    /**
     * Process signatory approval/rejection
     */
    public function processSignature(EventSignature $signature, string $action, ?string $signatureData = null, ?string $comments = null): bool
    {
        try {
            DB::beginTransaction();

            if ($action === 'approve') {
                $signature->update([
                    'signature_status' => 'signed',
                    'signature_data' => $signatureData,
                    'signed_at' => now(),
                    'comments' => $comments,
                ]);

                // Check if document has all signatures
                $document = $signature->document;
                $pendingCount = $document->signatures()->where('signature_status', 'pending')->count();
                
                if ($pendingCount === 0) {
                    $document->update(['signature_completed' => true]);
                    
                    // Generate signed PDF here if needed
                    $this->generateSignedDocument($document);
                }

                // Move event to next stage
                $this->advanceEventStatus($signature->event);

            } else {
                // Rejection
                $signature->update([
                    'signature_status' => 'declined',
                    'comments' => $comments,
                ]);

                $signature->event->update([
                    'status' => 'rejected',
                    'rejection_reason' => "Rejected by {$signature->getRoleName()}: {$comments}",
                ]);
            }

            DB::commit();
            return true;

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to process signature: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Advance event status to next signatory stage
     */
    private function advanceEventStatus(Event $event): void
    {
        // Get next pending signature
        $nextSignature = $event->signatures()
            ->where('signature_status', 'pending')
            ->orderBy('signing_order')
            ->first();

        if (!$nextSignature) {
            // All signatures completed
            $event->update([
                'status' => 'approved',
                'approved_at' => now(),
            ]);
        } else {
            // Move to next signatory review
            $statusMap = [
                'sas' => 'sas_review',
                'adviser' => 'adviser_review',
                'college_dean' => 'dean_review',
                'campus_director' => 'director_review',
            ];

            $newStatus = $statusMap[$nextSignature->signatory_role] ?? $event->status;
            $event->update(['status' => $newStatus]);
        }
    }

    /**
     * Generate signed PDF document with all signatures
     */
    private function generateSignedDocument(EventDocument $document): void
    {
        // TODO: Implement PDF signature overlay
        // This will use a PDF library to overlay signatures on the document
        // For now, we'll just log that it's ready
        Log::info('Document ready for signature overlay', [
            'document_id' => $document->id,
            'event_id' => $document->event_id,
        ]);
    }

    /**
     * Check if user can sign a specific signature
     */
    public function canUserSign(EventSignature $signature, string $userId, string $userRole): bool
    {
        // Signature must be pending
        if ($signature->signature_status !== 'pending') {
            return false;
        }

        // Check role match
        $roleMapping = [
            'sas' => ['sas', 'co-sas'],
            'adviser' => ['adviser'],
            'college_dean' => ['college dean'],
            'campus_director' => ['campus director'],
        ];

        $allowedRoles = $roleMapping[$signature->signatory_role] ?? [];
        if (!in_array(strtolower($userRole), $allowedRoles)) {
            return false;
        }

        // If specific user assigned, check user ID
        if ($signature->signatory_user_id && $signature->signatory_user_id !== $userId) {
            return false;
        }

        // Check if it's this signatory's turn (previous signatures must be completed)
        $previousSignatures = EventSignature::where('event_document_id', $signature->event_document_id)
            ->where('signing_order', '<', $signature->signing_order)
            ->where('signature_status', '!=', 'signed')
            ->count();

        return $previousSignatures === 0;
    }
}
