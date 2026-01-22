<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property string $stud_id_number
 * @property string $orgs_id
 * @property string $offi_det_id
 * @property string $orgs_details_id
 * @property string|null $stud_full_name
 * @property \Illuminate\Support\Carbon|null $stud_created_at
 * @property \Illuminate\Support\Carbon|null $stud_updated_at
 */
class OrgsOfficer extends Model
{
    protected $table = 'orgsofficers';
    protected $primaryKey = 'stud_id_number';
    public $incrementing = false;
    protected $keyType = 'string';

    const CREATED_AT = 'stud_created_at';
    const UPDATED_AT = 'stud_updated_at';

    protected $fillable = [
        'stud_id_number',
        'orgs_id',
        'offi_det_id',
        'orgs_details_id',
        'stud_full_name',
        'stud_created_at',
        'stud_updated_at',
    ];

    protected function casts(): array
    {
        return [
            'stud_created_at' => 'datetime',
            'stud_updated_at' => 'datetime',
        ];
    }

    /**
     * Relationship to Organization
     */
    public function organization()
    {
        return $this->belongsTo(Organization::class, 'orgs_id', 'orgs_id');
    }

    /**
     * Relationship to OrganizationDetail
     */
    public function organizationDetail()
    {
        return $this->belongsTo(OrganizationDetail::class, 'orgs_details_id', 'orgs_details_id');
    }

    /**
     * Relationship to OrgsOfficerDetail
     * Note: details are keyed by offi_det_id in the legacy schema
     */
    public function details()
    {
        return $this->belongsTo(OrgsOfficerDetail::class, 'offi_det_id', 'offi_det_id');
    }
}
