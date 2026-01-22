<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class OrgEvent extends Model
{
    use HasFactory;

    protected $table = 'org_events';
    protected $primaryKey = 'event_id';

    public $timestamps = true;

    protected $fillable = [
        'event_name',
        'orgs_id',
        'award_earned',
        'is_sdg_event',
        'is_collab_sao',
        'submission_late_count'
    ];
}
