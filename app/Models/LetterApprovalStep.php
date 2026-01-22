<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LetterApprovalStep extends Model
{
    protected $table = 'letter_approval_steps';

    protected $fillable = [
        'letter_request_id',
        'step_order',
        'approver_role',
        'status',
        'approved_by',
        'comments',
        'approved_at',
    ];

    protected $casts = [
        'approved_at' => 'datetime',
        'step_order' => 'integer',
    ];

    /**
     * Relationship to the letter/document
     */
    public function letter(): BelongsTo
    {
        return $this->belongsTo(OrgLetter::class, 'letter_request_id', 'document_id');
    }

    /**
     * Relationship to the approver user
     */
    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by', 'user_id');
    }

    /**
     * Scope to get pending steps
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Scope to get approved steps
     */
    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    /**
     * Scope to get rejected steps
     */
    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }

    /**
     * Scope to get steps for a specific role
     */
    public function scopeForRole($query, string $role)
    {
        return $query->where('approver_role', $role);
    }

    /**
     * Scope to order by step order
     */
    public function scopeOrderedByStep($query)
    {
        return $query->orderBy('step_order');
    }

    /**
     * Check if this step is currently active (pending and all previous steps approved)
     */
    public function isActive(): bool
    {
        if ($this->status !== 'pending') {
            return false;
        }

        // Check if all previous steps are approved
        $previousSteps = self::where('letter_request_id', $this->letter_request_id)
            ->where('step_order', '<', $this->step_order)
            ->get();

        foreach ($previousSteps as $step) {
            if ($step->status !== 'approved') {
                return false;
            }
        }

        return true;
    }

    /**
     * Get a human-readable role name
     */
    public function getRoleDisplayNameAttribute(): string
    {
        return match($this->approver_role) {
            'student' => 'Student',
            'adviser' => 'Adviser',
            'college_dean' => 'College Dean',
            'dean_cot' => 'Dean of College of Technology (Chief of Security)',
            'sas' => 'Student Affairs Services',
            'campus_director' => 'Campus Director',
            default => ucwords(str_replace('_', ' ', $this->approver_role)),
        };
    }

    /**
     * Get status badge color for UI
     */
    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'approved' => 'success',
            'rejected' => 'danger',
            'pending' => 'warning',
            default => 'secondary',
        };
    }
}
