<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EventPostReport extends Model
{
    protected $table = 'event_post_reports';
    
    protected $fillable = [
        'event_id',
        'orgs_id',
        'achievements',
        'awards_won',
        'participants_count',
        'event_summary',
        'challenges_faced',
        'recommendations',
        'certificates_path',
        'photos_path',
        'submission_status',
        'submitted_at',
    ];

    protected $casts = [
        'submitted_at' => 'datetime',
        'participants_count' => 'integer',
    ];

    /**
     * Get the event associated with this post report.
     */
    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class, 'event_id', 'event_id');
    }

    /**
     * Get the organization associated with this post report.
     */
    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class, 'orgs_id', 'orgs_id');
    }
}
