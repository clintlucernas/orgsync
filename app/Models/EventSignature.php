<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EventSignature extends Model
{
    protected $table = 'event_signatures';

    protected $fillable = [
        'event_document_id',
        'event_id',
        'signatory_role',
        'signatory_user_id',
        'signatory_name',
        'signatory_email',
        'signature_status',
        'signature_data',
        'signature_image_path',
        'signing_order',
        'comments',
        'signed_at',
    ];

    protected $casts = [
        'signed_at' => 'datetime',
        'signing_order' => 'integer',
    ];

    /**
     * Relationships
     */
    public function document()
    {
        return $this->belongsTo(EventDocument::class, 'event_document_id', 'id');
    }

    public function event()
    {
        return $this->belongsTo(Event::class, 'event_id', 'event_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'signatory_user_id', 'user_id');
    }

    /**
     * Get human-readable role name
     */
    public function getRoleName(): string
    {
        return match($this->signatory_role) {
            'adviser' => 'Adviser',
            'college_dean' => 'College Dean',
            'campus_director' => 'Campus Director',
            'sas' => 'SAS Administrator',
            default => ucfirst(str_replace('_', ' ', $this->signatory_role))
        };
    }

    /**
     * Check if signature is pending
     */
    public function isPending(): bool
    {
        return $this->signature_status === 'pending';
    }

    /**
     * Check if signature is signed
     */
    public function isSigned(): bool
    {
        return $this->signature_status === 'signed';
    }
}
