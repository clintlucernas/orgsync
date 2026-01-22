<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;

class Dean extends Model
{
    use HasFactory;

    protected $table = 'dean';
    protected $primaryKey = 'id';
    public $incrementing = true;

    protected $fillable = [
        'dean_id',
        'user_id',
        'dean_name',
        'dean_email',
        'dean_contact',
        'college_id',
        'college_code',
        'college_name',
        'department',
        'is_active',
        'appointed_at',
        'term_end_at',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'appointed_at' => 'datetime',
        'term_end_at' => 'datetime',
        'college_id' => 'integer',
    ];

    /**
     * College codes mapping
     */
    const COLLEGE_CODES = [
        1 => 'CAS',
        2 => 'COE',
        3 => 'CME',
        4 => 'COT',
        5 => 'COED',
        6 => 'CCICT',
    ];

    /**
     * College full names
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
     * Relationship to user
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    /**
     * Get organizations affiliated with this dean's college
     * Organizations are linked via college_id or orgs_type matching the college_code
     */
    public function organizations()
    {
        return OrganizationDetail::where('college_id', $this->college_id)
            ->orWhere('orgs_type', $this->college_code)
            ->with('organization')
            ->get()
            ->pluck('organization')
            ->filter();
    }

    /**
     * Get organization IDs affiliated with this dean's college
     */
    public function getOrganizationIds(): array
    {
        return OrganizationDetail::where('college_id', $this->college_id)
            ->orWhere('orgs_type', $this->college_code)
            ->pluck('orgs_id')
            ->unique()
            ->toArray();
    }

    /**
     * Get events from affiliated organizations
     */
    public function getAffiliatedEvents()
    {
        $orgIds = $this->getOrganizationIds();
        
        return Event::whereIn('orgs_id', $orgIds)
            ->with(['details', 'organization'])
            ->orderBy('ev_created_at', 'desc')
            ->get();
    }

    /**
     * Find dean by user_id
     */
    public static function findByUserId($userId)
    {
        return static::where('user_id', $userId)
            ->where('is_active', true)
            ->first();
    }

    /**
     * Find dean by email
     */
    public static function findByEmail($email)
    {
        return static::where('dean_email', $email)
            ->where('is_active', true)
            ->first();
    }

    /**
     * Find dean by college code
     */
    public static function findByCollegeCode($collegeCode)
    {
        return static::where('college_code', strtoupper($collegeCode))
            ->where('is_active', true)
            ->first();
    }

    /**
     * Find dean by college ID
     */
    public static function findByCollegeId($collegeId)
    {
        return static::where('college_id', $collegeId)
            ->where('is_active', true)
            ->first();
    }

    /**
     * Get dean for a specific organization
     * Looks up the organization's college and finds the assigned dean
     */
    public static function getDeanForOrganization($orgId)
    {
        // Get organization details
        $orgDetail = OrganizationDetail::where('orgs_id', $orgId)->first();
        
        if (!$orgDetail) {
            return null;
        }

        // First try by college_id
        if ($orgDetail->college_id) {
            $dean = static::findByCollegeId($orgDetail->college_id);
            if ($dean) {
                return $dean;
            }
        }

        // Then try by orgs_type (college code)
        if ($orgDetail->orgs_type && $orgDetail->orgs_type !== 'Not Affiliated') {
            $dean = static::findByCollegeCode($orgDetail->orgs_type);
            if ($dean) {
                return $dean;
            }
        }

        return null;
    }

    /**
     * Get the college full name
     */
    public function getCollegeFullName(): string
    {
        if ($this->college_name) {
            return $this->college_name;
        }
        
        return self::COLLEGE_NAMES[$this->college_code] ?? $this->college_code ?? 'Unknown College';
    }

    /**
     * Check if the organization is affiliated to this dean's college
     */
    public function isOrganizationAffiliated($orgId): bool
    {
        return in_array($orgId, $this->getOrganizationIds());
    }

    /**
     * Scope for active deans
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope for specific college
     */
    public function scopeForCollege($query, $collegeIdOrCode)
    {
        return $query->where(function ($q) use ($collegeIdOrCode) {
            $q->where('college_id', $collegeIdOrCode)
              ->orWhere('college_code', strtoupper($collegeIdOrCode));
        });
    }
}
