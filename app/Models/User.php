<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * @property string $user_id
 * @property string|null $orgs_id
 * @property string|null $personnel_id
 * @property string $complete_name
 * @property string $username
 * @property string $user_email
 * @property string $user_password
 * @property bool $must_change_password
 * @property string $user_role
 * @property string $account_status
 * @property string|null $department
 * @property string|null $permissions
 * @property string|null $approved_by
 * @property string|null $approved_at
 * @property string|null $created_by
 * @property string|null $academic_year
 * @property string|null $system_activation_date
 * @property string|null $last_login_at
 * @property string|null $organization
 * @property \Illuminate\Support\Carbon|null $user_created_at
 * @property \Illuminate\Support\Carbon|null $user_updated_at
 */
class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $primaryKey = 'user_id';
    public $incrementing = false;
    protected $keyType = 'string';

    const CREATED_AT = 'user_created_at';
    const UPDATED_AT = 'user_updated_at';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'user_id',
        'orgs_id',
        'personnel_id',
        'complete_name',
        'username',
        'user_email',
        'user_password',
        'signature_pin',
        'approval_pin',
        'must_change_password',
        'user_role',
        'account_status',
        'department',
        'permissions',
        'approved_by',
        'approved_at',
        'created_by',
        'academic_year',
        'system_activation_date',
        'last_login_at',
        'organization',
        'two_factor_enabled',
        'two_factor_email',
    ];

    /**
     * The attributes that should be hidden for serialization.
     */
    protected $hidden = [
        'user_password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     */
    protected function casts(): array
    {
        return [
            'user_created_at' => 'datetime',
            'user_updated_at' => 'datetime',
            'user_password' => 'hashed',
            'must_change_password' => 'boolean',
            'two_factor_enabled' => 'boolean',
            'permissions' => 'array',
            'approved_at' => 'datetime',
            'system_activation_date' => 'datetime',
            'last_login_at' => 'datetime',
        ];
    }

    /**
     * Override the password attribute for authentication
     */
    public function getAuthPassword()
    {
        return $this->user_password;
    }

    /**
     * Get the name of the unique identifier for the user.
     */
    public function getAuthIdentifierName()
    {
        return 'username';
    }

    /**
     * Get the unique identifier for the user.
     */
    public function getAuthIdentifier()
    {
        return $this->username;
    }

    /**
     * Relationships
     */
    public function organization()
    {
        return $this->belongsTo(Organization::class, 'orgs_id', 'orgs_id');
    }

    public function personnel()
    {
        return $this->belongsTo(Personnel::class, 'personnel_id', 'personnel_id');
    }

    /**
     * Check if user has a specific role
     * This method supports both database roles and session-based roles
     */
    public function hasRole($role)
    {
        // Check if user has the role in their user_role field
        if (isset($this->user_role)) {
            $userRole = strtolower(trim($this->user_role));
            $checkRole = strtolower(trim($role));
            
            // Direct match
            if ($userRole === $checkRole) {
                return true;
            }
            
            // Handle role variants
            $roleMapping = [
                'sas_staff' => ['sas', 'sas_staff', 'co_sas_staff'],
                'co_sas_staff' => ['sas', 'sas_staff', 'co_sas_staff'],
                'sas' => ['sas', 'sas_staff', 'co_sas_staff'],
                'adviser' => ['adviser'],
                'dean' => ['dean', 'college_dean'],
                'college_dean' => ['dean', 'college_dean'],
                'director' => ['director', 'campus_director', 'cd'],
                'campus_director' => ['director', 'campus_director', 'cd'],
                'cd' => ['director', 'campus_director', 'cd'],
            ];
            
            // Check if there's a mapping for the check role
            if (isset($roleMapping[$checkRole])) {
                return in_array($userRole, $roleMapping[$checkRole]);
            }
        }
        
        // Fallback to session-based role check
        if (session()->has('user_role')) {
            $sessionRole = strtolower(trim(session('user_role')));
            $checkRole = strtolower(trim($role));
            
            if ($sessionRole === $checkRole) {
                return true;
            }
            
            // Apply same role mapping for session
            $roleMapping = [
                'sas_staff' => ['sas', 'sas_staff', 'co_sas_staff'],
                'co_sas_staff' => ['sas', 'sas_staff', 'co_sas_staff'],
                'sas' => ['sas', 'sas_staff', 'co_sas_staff'],
                'adviser' => ['adviser'],
                'dean' => ['dean', 'college_dean'],
                'college_dean' => ['dean', 'college_dean'],
                'director' => ['director', 'campus_director', 'cd'],
                'campus_director' => ['director', 'campus_director', 'cd'],
                'cd' => ['director', 'campus_director', 'cd'],
            ];
            
            if (isset($roleMapping[$checkRole])) {
                return in_array($sessionRole, $roleMapping[$checkRole]);
            }
        }
        
        return false;
    }

    /**
     * Relationship to organizations where user is an adviser
     */
    public function adviserOrganizations()
    {
        // If user is an adviser, return their associated organizations
        // This requires a proper relationship setup in the database
        return $this->hasMany(OrganizationApplication::class, 'adviser_id', 'user_id');
    }

    /**
     * Get the user's name attribute (for compatibility)
     */
    public function getNameAttribute()
    {
        return $this->complete_name;
    }
}
