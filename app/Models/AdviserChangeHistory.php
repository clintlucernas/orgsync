<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdviserChangeHistory extends Model
{
    protected $table = 'adviser_change_history';
    protected $primaryKey = 'history_id';
    public $timestamps = false;

    protected $fillable = [
        'history_id',
        'adviser_id',
        'old_first_name',
        'old_last_name',
        'old_email',
        'old_contact_number',
        'old_department',
        'old_position',
        'changed_at',
    ];

    protected $casts = [
        'changed_at' => 'datetime',
    ];

    /**
     * Relationship to adviser
     */
    public function adviser()
    {
        return $this->belongsTo(Adviser::class, 'adviser_id', 'adviser_id');
    }

    /**
     * Record a change to adviser details
     */
    public static function recordChange($adviserId, $oldDetails)
    {
        return self::create([
            'adviser_id' => $adviserId,
            'old_first_name' => $oldDetails['first_name'] ?? null,
            'old_last_name' => $oldDetails['last_name'] ?? null,
            'old_email' => $oldDetails['email'] ?? null,
            'old_contact_number' => $oldDetails['contact_number'] ?? null,
            'old_department' => $oldDetails['department'] ?? null,
            'old_position' => $oldDetails['position'] ?? null,
            'changed_at' => now(),
        ]);
    }
}
