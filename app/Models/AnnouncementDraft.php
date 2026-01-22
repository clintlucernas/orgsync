<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AnnouncementDraft extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'message',
        'is_emergency',
        'created_by',
        'target_audience',
        'scheduled_at',
        'expires_at',
        'metadata'
    ];

    protected $casts = [
        'is_emergency' => 'boolean',
        'scheduled_at' => 'datetime',
        'expires_at' => 'datetime',
        'metadata' => 'array'
    ];

    /**
     * Convert draft to announcement
     */
    public function toAnnouncement()
    {
        return [
            'title' => $this->title,
            'message' => $this->message,
            'is_emergency' => $this->is_emergency,
            'created_by' => $this->created_by,
            'target_audience' => $this->target_audience,
            'published_at' => $this->scheduled_at,
            'expires_at' => $this->expires_at,
            'is_active' => true
        ];
    }

    /**
     * Get scheduled drafts ready for publishing
     */
    public static function getReadyForPublishing()
    {
        return static::where('scheduled_at', '<=', now())
            ->whereNotNull('scheduled_at')
            ->get();
    }

    /**
     * Get unscheduled drafts
     */
    public static function getUnscheduled()
    {
        return static::whereNull('scheduled_at')->get();
    }

    /**
     * Get scheduled drafts (future)
     */
    public static function getScheduled()
    {
        return static::where('scheduled_at', '>', now())
            ->whereNotNull('scheduled_at')
            ->get();
    }
}
