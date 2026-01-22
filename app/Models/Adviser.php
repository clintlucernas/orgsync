<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Adviser extends Model
{
    protected $table = 'advisers';
    protected $primaryKey = 'id';
    public $timestamps = true;

    protected $fillable = [
        'user_id',
        'orgs_id',
        'name',
        'email',
    ];

    /**
     * Relationship to organization
     */
    public function organization()
    {
        return $this->belongsTo(Organization::class, 'orgs_id', 'orgs_id');
    }

    /**
     * Relationship to user
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }
}
