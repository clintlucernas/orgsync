<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EventDetail extends Model
{
    protected $table = 'event_details';
    protected $primaryKey = 'event_det_id';
    public $incrementing = false;
    protected $keyType = 'string';
    
    protected $fillable = [
        'event_det_id',
        'orgs_id',
        'ev_name',
        'ev_loc',
        'ev_type', // 'inside' or 'outside'
        'ev_desc',
        'ev_status',
        'ev_created_at',
        'ev_updated_at',
        // Add other fields as needed based on your database schema
    ];

    protected $casts = [
        'ev_created_at' => 'datetime',
        'ev_updated_at' => 'datetime',
    ];

    const CREATED_AT = 'ev_created_at';
    const UPDATED_AT = 'ev_updated_at';

    /**
     * Relationship to organization (old structure)
     */
    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class, 'orgs_id', 'orgs_id');
    }

    /**
     * Relationship to organization details
     */
    public function organizationDetail()
    {
        // Get the organization details through the organization
        return $this->hasOneThrough(
            OrganizationDetail::class,
            Organization::class,
            'orgs_id', // Foreign key on organizations table
            'orgs_id', // Foreign key on organization_details table
            'orgs_id', // Local key on event_details table
            'orgs_id' // Local key on organizations table
        );
    }

    /**
     * Relationship to events (new structure)
     */
    public function events(): HasMany
    {
        return $this->hasMany(Event::class, 'event_det_id', 'event_det_id');
    }

    /**
     * Check if this is an outside event
     */
    public function isOutsideEvent(): bool
    {
        return strtolower($this->ev_type ?? '') === 'outside';
    }

    /**
     * Check if this is an inside event
     */
    public function isInsideEvent(): bool
    {
        return strtolower($this->ev_type ?? 'inside') === 'inside';
    }

    /**
     * Get the organization type for routing
     */
    public function getOrganizationType(): string
    {
        if ($this->organization && $this->organization->organizationDetail) {
            return strtolower($this->organization->organizationDetail->orgs_type ?? 'independent');
        }
        
        return 'independent';
    }

    /**
     * Determine if this event requires dean approval
     */
    public function requiresDeanApproval(): bool
    {
        return $this->getOrganizationType() === 'departmental';
    }

    /**
     * Determine if this event requires chief of security (Dean of COT) approval
     */
    public function requiresChiefOfSecurityApproval(): bool
    {
        return $this->isOutsideEvent();
    }
}
