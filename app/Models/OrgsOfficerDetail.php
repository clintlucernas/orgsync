<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property string $offi_det_id
 * @property int $seq_id
 * @property string $stud_id_number
 * @property string $offi_det_college
 * @property string|null $offi_det_section
 * @property string|null $offi_det_department
 * @property string|null $offi_det_program
 * @property string|null $offi_det_position
 * @property string|null $offi_det_contact
 * @property string|null $offi_det_email
 * @property string|null $offi_det_cor_path
 * @property string|null $offi_det_signature_path
 * @property \Illuminate\Support\Carbon|null $offi_det_created_at
 * @property \Illuminate\Support\Carbon|null $offi_det_updated_at
 */
class OrgsOfficerDetail extends Model
{
    protected $table = 'orgsofficers_details';
    protected $primaryKey = 'offi_det_id';
    public $incrementing = false;
    protected $keyType = 'string';

    const CREATED_AT = 'offi_det_created_at';
    const UPDATED_AT = 'offi_det_updated_at';

    protected $fillable = [
        'offi_det_id',
        'seq_id',
        'stud_id_number',
        'offi_det_college',
        'offi_det_section',
        'offi_det_department',
        'offi_det_program',
        'offi_det_position',
        'offi_det_contact',
        'offi_det_email',
        'offi_det_cor_path',
        'offi_det_signature_path',
        'offi_det_created_at',
        'offi_det_updated_at',
    ];

    protected function casts(): array
    {
        return [
            'offi_det_created_at' => 'datetime',
            'offi_det_updated_at' => 'datetime',
            'seq_id' => 'integer',
        ];
    }

    /**
     * Relationship to OrgsOfficer
     */
    public function officer()
    {
        return $this->belongsTo(OrgsOfficer::class, 'stud_id_number', 'stud_id_number');
    }
}
