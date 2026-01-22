<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class College extends Model
{
    use HasFactory;

    protected $table = 'colleges';
    protected $primaryKey = 'college_id';
    public $incrementing = false;

    protected $fillable = [
        'college_id',
        'college_code',
        'college_name',
        'college_description',
        'dean_email',
        'dean_name',
        'dean_user_id',
        'college_dean_id',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * College codes mapping (ID => Code)
     */
    const COLLEGES = [
        1 => 'CAS',
        2 => 'COE',
        3 => 'CME',
        4 => 'COT',
        5 => 'COED',
        6 => 'CCICT',
    ];

    /**
     * Organization type enum values
     * These are the valid values for orgs_type/organization_type columns
     */
    const ORG_TYPES = [
        'NOT_AFFILIATED' => 'Not Affiliated',
        'CAS' => 'CAS',
        'COE' => 'COE',
        'CME' => 'CME',
        'COT' => 'COT',
        'COED' => 'COED',
        'CCICT' => 'CCICT',
    ];

    /**
     * College full names mapping
     */
    const COLLEGE_NAMES = [
        'CAS' => 'College of Arts and Sciences',
        'COE' => 'College of Engineering',
        'CME' => 'College of Management and Entrepreneurship',
        'COT' => 'College of Technology',
        'COED' => 'College of Education',
        'CCICT' => 'College of Computer, Information and Communications Technology',
    ];

    /**
     * Get all valid organization type values for enum
     */
    public static function getOrgTypeValues(): array
    {
        return array_values(self::ORG_TYPES);
    }

    /**
     * Get college-affiliated type values only
     */
    public static function getCollegeTypeCodes(): array
    {
        return ['CAS', 'COE', 'CME', 'COT', 'COED', 'CCICT'];
    }

    /**
     * Check if an organization type is valid enum value
     */
    public static function isValidOrgType(?string $type): bool
    {
        if (empty($type)) {
            return false;
        }
        return in_array($type, self::getOrgTypeValues());
    }

    /**
     * Get organizations affiliated with this college
     */
    public function organizations()
    {
        return $this->hasMany(Organization::class, 'college_id', 'college_id');
    }

    /**
     * Get organization details affiliated with this college
     */
    public function organizationDetails()
    {
        return $this->hasMany(OrganizationDetail::class, 'college_id', 'college_id');
    }

    /**
     * Get organization applications affiliated with this college
     */
    public function organizationApplications()
    {
        return $this->hasMany(OrganizationApplication::class, 'college_id', 'college_id');
    }

    /**
     * Get the dean user
     */
    public function dean()
    {
        return $this->belongsTo(User::class, 'dean_user_id', 'user_id');
    }

    /**
     * Get the college dean user (via college_dean_id)
     */
    public function collegeDean()
    {
        return $this->belongsTo(User::class, 'college_dean_id', 'user_id');
    }

    /**
     * Get the assigned dean for this college (checks both fields)
     */
    public function getAssignedDean(): ?User
    {
        // First check college_dean_id, then fall back to dean_user_id
        if ($this->college_dean_id) {
            return User::where('user_id', $this->college_dean_id)
                ->where('account_status', 'active')
                ->first();
        }
        
        if ($this->dean_user_id) {
            return User::where('user_id', $this->dean_user_id)
                ->where('account_status', 'active')
                ->first();
        }
        
        // Fallback: Find dean by department matching college name/code
        return User::whereIn('user_role', ['College Dean', 'college_dean', 'college dean'])
            ->where('account_status', 'active')
            ->where(function($q) {
                $q->where('department', $this->college_code)
                  ->orWhere('department', $this->college_name);
            })
            ->first();
    }

    /**
     * Get college by dean user ID
     */
    public static function getByDeanUserId(string $userId): ?self
    {
        return static::where('college_dean_id', $userId)
            ->orWhere('dean_user_id', $userId)
            ->first();
    }

    /**
     * Get college by code
     */
    public static function getByCode(string $code): ?self
    {
        return static::where('college_code', strtoupper($code))->first();
    }

    /**
     * Get college ID by code
     */
    public static function getIdByCode(string $code): ?int
    {
        $college = static::getByCode($code);
        return $college ? $college->college_id : null;
    }

    /**
     * Get college code by ID
     */
    public static function getCodeById(int $id): ?string
    {
        return self::COLLEGES[$id] ?? null;
    }

    /**
     * Check if organization type indicates departmental (affiliated to a college)
     */
    public static function isAffiliatedType(?string $type): bool
    {
        if (empty($type)) {
            return false;
        }

        $type = strtoupper(trim($type));
        
        // Check if it's a college code (valid enum value)
        return in_array($type, self::getCollegeTypeCodes());
    }

    /**
     * Check if organization type indicates unified (not affiliated)
     */
    public static function isUnifiedType(?string $type): bool
    {
        if (empty($type)) {
            return true; // Default to unified if no type
        }

        return strtoupper(trim($type)) === 'NOT AFFILIATED';
    }

    /**
     * Get display name for organization type
     * Returns college code for departmental, 'Not Affiliated' for unified
     */
    public static function getDisplayType(?string $type, ?int $collegeId = null): string
    {
        // If we have a college_id, get the code
        if ($collegeId) {
            return self::getCodeById($collegeId) ?? 'Not Affiliated';
        }

        // Check if the type is a valid college code
        if ($type && in_array(strtoupper($type), self::getCollegeTypeCodes())) {
            return strtoupper($type);
        }

        return 'Not Affiliated';
    }

    /**
     * Get organization type from college ID
     */
    public static function getOrgTypeFromCollegeId(?int $collegeId): string
    {
        if (!$collegeId) {
            return 'Not Affiliated';
        }
        return self::getCodeById($collegeId) ?? 'Not Affiliated';
    }

    /**
     * Get college ID from organization type
     */
    public static function getCollegeIdFromOrgType(?string $type): ?int
    {
        if (empty($type) || !self::isAffiliatedType($type)) {
            return null;
        }
        
        $flipped = array_flip(self::COLLEGES);
        return $flipped[strtoupper($type)] ?? null;
    }

    /**
     * Get the full college name for an organization type
     */
    public static function getCollegeName(?string $type): ?string
    {
        if (empty($type) || !self::isAffiliatedType($type)) {
            return null;
        }
        
        return self::COLLEGE_NAMES[strtoupper($type)] ?? null;
    }
}
