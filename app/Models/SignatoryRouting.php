<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SignatoryRouting extends Model
{
    protected $table = 'signatory_routing';
    protected $primaryKey = 'routing_id';

    protected $fillable = [
        'document_id',
        'signatory_role',
        'signatory_user_id',
        'sequence_order',
        'status',
        'remarks',
        'notified_at',
        'viewed_at',
        'acted_at',
        'signature_hash',
        'ip_address',
        'signature_image_path'
    ];

    protected $casts = [
        'notified_at' => 'datetime',
        'viewed_at' => 'datetime',
        'acted_at' => 'datetime',
    ];

    public function document(): BelongsTo
    {
        return $this->belongsTo(OrgLetter::class, 'document_id', 'document_id');
    }

    public function signatory(): BelongsTo
    {
        return $this->belongsTo(User::class, 'signatory_user_id', 'user_id');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeForUser($query, $userId)
    {
        return $query->where('signatory_user_id', $userId);
    }
}
