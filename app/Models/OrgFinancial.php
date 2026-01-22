<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class OrgFinancial extends Model
{
    use HasFactory;

    protected $table = 'org_financials';
    protected $primaryKey = 'id';

    public $timestamps = true;

    protected $fillable = [
        'orgs_id',
        'expense',
        'profit',
        'total_money'
    ];
}
