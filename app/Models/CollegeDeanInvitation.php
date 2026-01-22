<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CollegeDeanInvitation extends Model
{
    use HasFactory;

    protected $fillable = [
        'token',
        'college',
        'email',
        'expires_at',
        'created_by',
        'used_at',
        'used_by'
    ];

    protected $casts = [
        'expires_at' => 'datetime',
        'used_at' => 'datetime'
    ];

    /**
     * Check if the invitation is expired
     */
    public function isExpired()
    {
        return $this->expires_at->isPast();
    }

    /**
     * Check if the invitation has been used
     */
    public function isUsed()
    {
        return !is_null($this->used_at);
    }

    /**
     * Check if the invitation is valid
     */
    public function isValid()
    {
        return !$this->isExpired() && !$this->isUsed();
    }

    /**
     * Creator relationship
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * User relationship (who used the invitation)
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'used_by');
    }
}
