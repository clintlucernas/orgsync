<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SasStaff extends Model
{
    protected $table = 'sas_staff';
    protected $primaryKey = 'sas_id';
    public $incrementing = true;
    
    const CREATED_AT = 'created_at';
    const UPDATED_AT = 'updated_at';

    protected $fillable = [
        'user_id',
        'staff_name',
        'staff_email',
        'staff_department',
        'staff_position',
        'staff_contact',
        'created_at',
        'updated_at',
    ];

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    /**
     * Relationship to User
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }
}
