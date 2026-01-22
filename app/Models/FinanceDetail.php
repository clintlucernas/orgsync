<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FinanceDetail extends Model
{
    protected $table = 'finance_details';
    protected $primaryKey = 'fin_det_id';
    
    const CREATED_AT = 'created_at';
    const UPDATED_AT = null;

    protected $fillable = [
        'finance_id',
        'line_type',
        'particulars',
        'or_number',
        'or_date',
        'amount',
        'receipt_path',
        'finance_status'
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'or_date' => 'date',
    ];

    // Relationships
    public function finance()
    {
        return $this->belongsTo(Finance::class, 'finance_id', 'finance_id');
    }

    // Helper methods
    public function getStatusBadgeClass()
    {
        return match($this->finance_status) {
            'PENDING' => 'badge-warning',
            'SUBMITTED' => 'badge-success',
            'LATE_SUBMITTED' => 'badge-danger',
            'OVERDUE' => 'badge-dark',
            default => 'badge-secondary'
        };
    }

    public function getStatusLabel()
    {
        return match($this->finance_status) {
            'PENDING' => 'Pending',
            'SUBMITTED' => 'Submitted',
            'LATE_SUBMITTED' => 'Late Submission',
            'OVERDUE' => 'Overdue',
            default => $this->finance_status
        };
    }

    public function getTypeLabel()
    {
        return $this->line_type === 'EXPENSE' ? 'Expense' : 'Income';
    }

    public function getTypeBadgeClass()
    {
        return $this->line_type === 'EXPENSE' ? 'badge-danger' : 'badge-success';
    }
}
