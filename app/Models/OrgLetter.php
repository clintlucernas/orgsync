<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class OrgLetter extends Model
{
    protected $table = 'org_letters';
    protected $primaryKey = 'document_id';

    protected $fillable = [
        'orgs_id', // Changed from organization_id
        'event_id',
        'document_type',
        'document_category',
        'original_file_path',
        'signed_file_path',
        'status',
        'remarks',
        'doc_created_at',
        'doc_signed_at'
    ];

    protected $casts = [
        'doc_created_at' => 'datetime',
        'doc_signed_at' => 'datetime',
    ];

    /**
     * Relationship to organization
     */
    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class, 'orgs_id', 'orgs_id');
    }

    /**
     * Relationship to organization application (for backwards compatibility)
     */
    public function organizationApplication(): BelongsTo
    {
        return $this->belongsTo(OrganizationApplication::class, 'orgs_id', 'orgsync_organization_id');
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class, 'event_id');
    }

    public function routings(): HasMany
    {
        return $this->hasMany(SignatoryRouting::class, 'document_id', 'document_id');
    }

    /**
     * Relationship to letter approval steps (new routing system)
     */
    public function approvalSteps(): HasMany
    {
        return $this->hasMany(LetterApprovalStep::class, 'letter_request_id', 'document_id');
    }

    public function currentSignatory()
    {
        return $this->routings()
            ->where('status', 'pending')
            ->orderBy('sequence_order')
            ->first();
    }

    /**
     * Get the current pending approval step (new routing system)
     */
    public function currentApprovalStep()
    {
        return $this->approvalSteps()
            ->where('status', 'pending')
            ->orderBy('step_order')
            ->first();
    }

    public function isFullySigned(): bool
    {
        return $this->routings()->where('status', '!=', 'approved')->count() === 0;
    }

    /**
     * Check if all approval steps are completed (new routing system)
     */
    public function isFullyApproved(): bool
    {
        // If no approval steps exist, fall back to old routing system
        if ($this->approvalSteps()->count() === 0) {
            return $this->isFullySigned();
        }

        return $this->approvalSteps()->where('status', '!=', 'approved')->count() === 0;
    }

    /**
     * Get approval progress percentage
     */
    public function getApprovalProgressAttribute(): float
    {
        $totalSteps = $this->approvalSteps()->count();
        
        if ($totalSteps === 0) {
            return 0;
        }

        $approvedSteps = $this->approvalSteps()->where('status', 'approved')->count();
        
        return ($approvedSteps / $totalSteps) * 100;
    }
}
