<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class OrganizationDetail extends Model
{
    use HasFactory;

    protected $table = 'organization_details';
    protected $primaryKey = 'orgs_details_id';
    public $incrementing = false;
    protected $keyType = 'string';

    const CREATED_AT = 'orgs_created_at';
    const UPDATED_AT = 'orgs_updated_at';

    protected $fillable = [
        'orgs_details_id',
        'orgs_id',
        'orgs_name',
        'orgs_type',
        'orgs_adviser',
        'orgs_status',
        'orgs_founded_year',
        'orgs_desc',
        'orgs_term',
        'orgs_created_at',
        'orgs_updated_at',
        'college_id',
    ];

    protected function casts(): array
    {
        return [
            'orgs_created_at' => 'datetime',
            'orgs_updated_at' => 'datetime',
            'orgs_status' => 'boolean',
            'orgs_founded_year' => 'integer',
            'college_id' => 'integer',
        ];
    }

    /**
     * Relationship to organization
     * OrganizationDetail belongs to Organization via orgs_id
     */
    public function organization()
    {
        return $this->belongsTo(Organization::class, 'orgs_id', 'orgs_id');
    }

    /**
     * Relationship to student
     */
    public function student()
    {
        return $this->belongsTo(User::class, 'stud_id_number', 'user_id');
    }

    /**
     * Relationship to college
     */
    public function college()
    {
        return $this->belongsTo(College::class, 'college_id', 'college_id');
    }

    /**
     * Check if organization is affiliated to a college
     */
    public function isCollegeAffiliated(): bool
    {
        return !empty($this->college_id) || College::isAffiliatedType($this->orgs_type);
    }

    /**
     * Check if organization is NOT affiliated (unified)
     */
    public function isNotAffiliated(): bool
    {
        return !$this->isCollegeAffiliated();
    }

    /**
     * Get display type for organization
     * Returns college code for departmental, 'Not Affiliated' for unified
     */
    public function getDisplayTypeAttribute(): string
    {
        return College::getDisplayType($this->orgs_type, $this->college_id);
    }

    /**
     * Set organization type based on college affiliation
     * Sets orgs_type to valid enum value (college code or 'Not Affiliated')
     */
    public function setOrganizationType(?int $collegeId = null): void
    {
        if ($collegeId) {
            $this->college_id = $collegeId;
            $collegeCode = College::getCodeById($collegeId);
            $this->orgs_type = $collegeCode ?? 'Not Affiliated';
            $this->orgs_college = College::COLLEGE_NAMES[$collegeCode] ?? 'N/A';
        } else {
            $this->college_id = null;
            $this->orgs_type = 'Not Affiliated';
            $this->orgs_college = 'N/A';
        }
    }

    /**
     * Set organization type directly using college code
     */
    public function setOrganizationTypeByCode(?string $collegeCode): void
    {
        if ($collegeCode && College::isAffiliatedType($collegeCode)) {
            $this->orgs_type = strtoupper($collegeCode);
            $this->college_id = College::getCollegeIdFromOrgType($collegeCode);
            $this->orgs_college = College::COLLEGE_NAMES[$this->orgs_type] ?? 'N/A';
        } else {
            $this->orgs_type = 'Not Affiliated';
            $this->college_id = null;
            $this->orgs_college = 'N/A';
        }
    }
}
