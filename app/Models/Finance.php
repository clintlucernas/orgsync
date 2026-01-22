<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Finance extends Model
{
    protected $table = 'finance';
    protected $primaryKey = 'finance_id';
    public $incrementing = false;
    protected $keyType = 'string';
    
    const CREATED_AT = 'fin_created_at';
    const UPDATED_AT = 'fin_updated_at';

    protected $fillable = [
        'finance_id',
        'event_id',
        'orgs_id',
        'total_expenses',
        'total_income',
        'fin_status',
        'fin_remarks'
    ];

    protected $casts = [
        'total_expenses' => 'decimal:2',
        'total_income' => 'decimal:2',
        'net_amount' => 'decimal:2',
    ];

    // Relationships
    public function event()
    {
        return $this->belongsTo(Event::class, 'event_id', 'event_id');
    }

    public function organization()
    {
        return $this->belongsTo(Organization::class, 'orgs_id', 'orgs_id');
    }

    public function details()
    {
        return $this->hasMany(FinanceDetail::class, 'finance_id', 'finance_id');
    }

    // Helper methods
    public function getStatusBadgeClass()
    {
        return match($this->fin_status) {
            'DRAFT' => 'badge-secondary',
            'SUBMITTED' => 'badge-success',
            'ARCHIVED' => 'badge-info',
            default => 'badge-secondary'
        };
    }

    public function getStatusLabel()
    {
        return match($this->fin_status) {
            'DRAFT' => 'Draft',
            'SUBMITTED' => 'Submitted',
            'ARCHIVED' => 'Archived',
            default => $this->fin_status
        };
    }
}
