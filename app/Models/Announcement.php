<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Announcement extends Model
{
    use HasFactory;

    /**
     * Use default primary key 'id' if it exists (migration uses $table->id())
     */
    // protected $primaryKey = 'ANN_ID'; // legacy - removed in favor of standard schema

    /**
     * Column name mappings (database column => model attribute)
     */
    public const COLUMN_MAP = [
        'title' => 'ANN_TITLE',
        'message' => 'ANN_MESSAGE',
    ];

    protected $fillable = [
        // Prefer modern schema columns
        'title',
        'content',
        'message', // compatibility
        'type', // 'general', 'event', 'important', 'maintenance'
        'priority', // 'low', 'normal', 'high', 'urgent'
        'target_audience', // 'all', 'organizations', 'advisers', 'students', 'staff', 'sas_staff'
        'published_at',
        'expires_at',
        'is_active',
        'is_pinned',
        'is_emergency', // For emergency announcements
        'is_archived', // For soft archive
        'created_by',
        'organization_id', // null for system-wide, set for org-specific
        'attachment_path',
        'visibility_settings',
        'views_count',
        // legacy columns left for mass-assignment if present
        'ANN_TITLE',
        'ANN_MESSAGE',
    ];

    /**
     * Set the title - write to modern 'title' column if available, and to legacy 'ANN_TITLE' for compatibility
     */
    public function setTitleAttribute($value)
    {
        if (\Illuminate\Support\Facades\Schema::hasColumn('announcements', 'title')) {
            $this->attributes['title'] = $value;
        }
        // Keep legacy column in sync if it exists
        if (\Illuminate\Support\Facades\Schema::hasColumn('announcements', 'ANN_TITLE')) {
            $this->attributes['ANN_TITLE'] = $value;
        }
    }

    /**
     * Get the title - prefer modern 'title' column, fall back to legacy 'ANN_TITLE'
     */
    public function getTitleAttribute()
    {
        if (array_key_exists('title', $this->attributes)) {
            return $this->attributes['title'];
        }
        return $this->attributes['ANN_TITLE'] ?? null;
    }

    /**
     * Set the message/content - prefer 'content' and keep legacy 'ANN_MESSAGE' in sync
     */
    public function setMessageAttribute($value)
    {
        if (\Illuminate\Support\Facades\Schema::hasColumn('announcements', 'content')) {
            $this->attributes['content'] = $value;
        }
        if (\Illuminate\Support\Facades\Schema::hasColumn('announcements', 'ANN_MESSAGE')) {
            $this->attributes['ANN_MESSAGE'] = $value;
        }
        // Also set 'message' attribute for compatibility in code that expects it
        $this->attributes['message'] = $value;
    }

    /**
     * Get the message - prefer 'content', fall back to legacy 'ANN_MESSAGE' or 'message'
     */
    public function getMessageAttribute()
    {
        if (array_key_exists('content', $this->attributes)) {
            return $this->attributes['content'];
        }
        if (array_key_exists('message', $this->attributes) && $this->attributes['message']) {
            return $this->attributes['message'];
        }
        return $this->attributes['ANN_MESSAGE'] ?? null;
    }

    protected $casts = [
        'published_at' => 'datetime',
        'expires_at' => 'datetime',
        'is_active' => 'boolean',
        'is_pinned' => 'boolean',
        'is_emergency' => 'boolean',
        'is_archived' => 'boolean',
        'views_count' => 'integer',
        'visibility_settings' => 'array',
    ];

    /**
     * Get the creator of the announcement
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by', 'user_id');
    }

    /**
     * Get the organization if this is an org-specific announcement
     */
    public function organization()
    {
        return $this->belongsTo(OrganizationApplication::class, 'organization_id', 'id');
    }

    /**
     * Scope for active announcements
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true)
                     ->where(function ($q) {
                         $q->whereNull('expires_at')
                           ->orWhere('expires_at', '>', now());
                     });
    }

    /**
     * Scope for published announcements
     */
    public function scopePublished($query)
    {
        return $query->where('published_at', '<=', now());
    }

    /**
     * Scope for pinned announcements first
     */
    public function scopePinnedFirst($query)
    {
        // Check if is_pinned column exists before ordering by it
        if (\Illuminate\Support\Facades\Schema::hasColumn('announcements', 'is_pinned')) {
            return $query->orderByDesc('is_pinned')
                         ->orderByDesc('published_at');
        }
        return $query->orderByDesc('published_at');
    }

    /**
     * Scope by target audience
     */
    public function scopeForAudience($query, $audience)
    {
        return $query->where(function ($q) use ($audience) {
            $q->where('target_audience', 'all')
              ->orWhere('target_audience', $audience);
        });
    }

    /**
     * Get type badge color
     */
    public function getTypeBadgeColor()
    {
        return match($this->type) {
            'important' => '#dc3545',
            'event' => '#667eea',
            'maintenance' => '#ffc107',
            default => '#6c757d',
        };
    }

    /**
     * Get priority badge color
     */
    public function getPriorityBadgeColor()
    {
        return match($this->priority) {
            'urgent' => '#dc3545',
            'high' => '#fd7e14',
            'normal' => '#0d6efd',
            default => '#6c757d',
        };
    }

    /**
     * Check if announcement is new (within last 24 hours)
     */
    public function isNew()
    {
        return $this->published_at && $this->published_at->diffInHours(now()) < 24;
    }

    /**
     * Increment view count
     */
    public function incrementViews()
    {
        $this->increment('views_count');
    }

    /**
     * Get user notifications for this announcement
     */
    public function userNotifications(): HasMany
    {
        return $this->hasMany(UserNotification::class);
    }

    /**
     * Scope for emergency announcements
     */
    public function scopeEmergency($query)
    {
        return $query->where('is_emergency', true);
    }

    /**
     * Check if announcement is expired
     */
    public function isExpired(): bool
    {
        return $this->expires_at && $this->expires_at->isPast();
    }
}
