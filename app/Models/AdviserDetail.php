<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdviserDetail extends Model
{
    protected $table = 'adviser_details';
    protected $primaryKey = 'id';
    public $timestamps = false;

    const CREATED_AT = 'adv_created_at';
    const UPDATED_AT = 'adv_updated_at';

    protected $fillable = [
        'id',
        'adviser_id',
        'adv_first_name',
        'adv_last_name',
        'adv_email',
        'adv_contact_number',
        'adv_department',
        'adv_position',
        'adv_created_at',
        'adv_updated_at',
    ];

    /**
     * Relationship to adviser
     */
    public function adviser()
    {
        return $this->belongsTo(Adviser::class, 'adviser_id', 'adviser_id');
    }
}
