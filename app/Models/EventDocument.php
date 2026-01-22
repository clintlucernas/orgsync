<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EventDocument extends Model
{
    protected $table = 'event_documents';

    protected $fillable = [
        'event_id',
        'document_type',
        'document_name',
        'file_path',
        'original_filename',
        'file_size',
        'requires_signature',
        'signature_completed',
        'signed_file_path',
    ];

    protected $casts = [
        'requires_signature' => 'boolean',
        'signature_completed' => 'boolean',
        'file_size' => 'integer',
    ];

    /**
     * Relationships
     */
    public function event()
    {
        return $this->belongsTo(Event::class, 'event_id', 'event_id');
    }

    public function signatures()
    {
        return $this->hasMany(EventSignature::class, 'event_document_id', 'id');
    }

    /**
     * Get pending signatures for this document
     */
    public function getPendingSignatures()
    {
        return $this->signatures()->where('signature_status', 'pending')->get();
    }

    /**
     * Check if all required signatures are completed for this document
     */
    public function isFullySigned(): bool
    {
        if (!$this->requires_signature) {
            return true;
        }
        
        $pendingCount = $this->signatures()->where('signature_status', 'pending')->count();
        return $pendingCount === 0 && $this->signatures()->count() > 0;
    }

    /**
     * Get human-readable document type name
     */
    public function getDocumentTypeName(): string
    {
        return match($this->document_type) {
            'letter_of_intent' => 'Letter of Intent',
            'program_flow' => 'Program Flow',
            'outside_event_form' => 'Outside Event Form',
            'adviser_letter' => 'Letter from Adviser',
            'participants_list' => 'List of Participants',
            'director_letter' => 'Letter for Campus Director',
            'other' => 'Other Document',
            default => ucfirst(str_replace('_', ' ', $this->document_type))
        };
    }
}
