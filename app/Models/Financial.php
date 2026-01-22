<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Financial extends Model
{
    protected $table = 'financials';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'org_id', 'profit', 'expense', 'total_money', 'created_at'
    ];
}
