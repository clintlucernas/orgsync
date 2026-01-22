<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Event extends Model
{
    protected $table = 'events';
    protected $primaryKey = 'id';
    public $incrementing = true;
    protected $keyType = 'int';
    
    const CREATED_AT = 'created_at';
    const UPDATED_AT = 'updated_at';
    
    protected $fillable = [
        'organization_id',
        'event_name',
        'location',
        'description',
        'start_date',
        'end_date',
        'is_sdg_aligned',
        'selected_sdgs',
        'event_type',
        'letter_of_intent',
        'letter_for_venue',
        'letter_for_participation',
        'outside_event_form',
        'recommending_approval',
        'other_documents',
        'adviser_status',
        'adviser_approved_at',
        'adviser_remarks',
        'sas_status',
        'sas_approved_at',
        'sas_remarks',
        'dean_status',
        'dean_approved_at',
        'dean_remarks',
        'campus_director_status',
        'campus_director_approved_at',
        'campus_director_remarks',
        'overall_status',
        'final_approved_at',
        'status',
        'approved_by',
        'approved_at',
        'adviser_signatures',
        'rejected_by',
        'rejected_at',
        'rejection_reason',
    ];

    protected $casts = [
        'is_sdg_aligned' => 'boolean',
        'selected_sdgs' => 'array',
        'other_documents' => 'array',
        'adviser_signatures' => 'array',
        'start_date' => 'date',
        'end_date' => 'date',
        'adviser_approved_at' => 'datetime',
        'sas_approved_at' => 'datetime',
        'dean_approved_at' => 'datetime',
        'campus_director_approved_at' => 'datetime',
        'final_approved_at' => 'datetime',
    ];

    /**
     * Relationships
     */
    public function organization(): BelongsTo
    {
        return $this->belongsTo(OrganizationApplication::class, 'organization_id', 'id');
    }
    
    public function organizationOld(): BelongsTo
    {
        return $this->belongsTo(Organization::class, 'organization_id', 'orgs_id');
    }

    /**
     * Check if event requires college dean approval
     */
    public function requiresDeanApproval(): bool
    {
        return $this->organization && 
               $this->organization->organizationDetail &&
               $this->organization->organizationDetail->department_type === 'departmental';
    }

    /**
     * Get next required signatory role based on current status
     */
    public function getNextSignatoryRole(): ?string
    {
        // Step 1: SAS review must come first
        if ($this->sas_status === 'pending' || $this->sas_status === null) {
            return 'sas';
        }
        
        // If SAS rejected, no further processing
        if ($this->sas_status === 'rejected') {
            return null;
        }
        
        // Step 2: Adviser approval
        if ($this->sas_status === 'approved' && ($this->adviser_status === 'pending' || $this->adviser_status === null)) {
            return 'adviser';
        }
        
        // If adviser rejected, no further processing
        if ($this->adviser_status === 'rejected') {
            return null;
        }
        
        // Step 3: Dean approval (only for departmental organizations)
        if ($this->adviser_status === 'approved' && $this->requiresDeanApproval()) {
            if ($this->dean_status === 'pending' || $this->dean_status === null) {
                return 'dean';
            }
            
            // If dean rejected, no further processing
            if ($this->dean_status === 'rejected') {
                return null;
            }
        }
        
        // Step 4: Campus Director approval (final step)
        // Check all prerequisites are met
        $prerequisitesMet = $this->sas_status === 'approved' && 
                           $this->adviser_status === 'approved' &&
                           (!$this->requiresDeanApproval() || $this->dean_status === 'approved');
        
        if ($prerequisitesMet && ($this->campus_director_status === 'pending' || $this->campus_director_status === null)) {
            return 'director';
        }
        
        return null;
    }

    /**
     * Check if all required signatures are completed
     */
    public function allSignaturesCompleted(): bool
    {
        $requiredApprovals = [
            'sas_status' => 'approved',
            'adviser_status' => 'approved',
            'campus_director_status' => 'approved',
        ];

        if ($this->requiresDeanApproval()) {
            $requiredApprovals['dean_status'] = 'approved';
        }

        foreach ($requiredApprovals as $field => $value) {
            if ($this->$field !== $value) {
                return false;
            }
        }

        return true;
    }

    /**
     * Get current workflow status for display
     */
    public function getCurrentWorkflowStatus(): string
    {
        if ($this->overall_status === 'approved') {
            return 'Approved';
        }

        if ($this->overall_status === 'rejected') {
            return 'Rejected';
        }

        if ($this->overall_status === 'cancelled') {
            return 'Cancelled';
        }

        $nextRole = $this->getNextSignatoryRole();
        
        return match($nextRole) {
            'sas' => 'Pending SAS Review',
            'adviser' => 'Pending Adviser Approval',
            'dean' => 'Pending Dean Approval',
            'director' => 'Pending Director Approval',
            default => 'Pending Review',
        };
    }

    /**
     * Check if user can sign this event
     */
    public function canUserSign($user): bool
    {
        $nextRole = $this->getNextSignatoryRole();
        
        if (!$nextRole) {
            return false;
        }

        // Map user roles to signatory roles
        return match($nextRole) {
            'sas' => $user->hasRole('sas_staff') || $user->hasRole('co_sas_staff'),
            'adviser' => $this->organization && $this->organization->advisers->contains('advisers_id', $user->id),
            'dean' => $user->hasRole('dean') || $user->hasRole('college_dean'),
            'director' => $user->hasRole('director') || $user->hasRole('campus_director') || $user->hasRole('cd'),
            default => false,
        };
    }
}

