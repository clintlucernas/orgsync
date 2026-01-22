<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AccreditationSchedule extends Model
{
    use HasFactory;

    protected $table = 'accreditation_schedules';

    protected $fillable = [
        'academic_year',
        'semester',
        'term_name',
        'start_date',
        'end_date',
        'is_active',
        'allow_new_applications',
        'allow_resubmissions',
        'description',
        'created_by'
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'is_active' => 'boolean',
        'allow_new_applications' => 'boolean',
        'allow_resubmissions' => 'boolean',
    ];

    /**
     * Get the currently active accreditation schedule
     */
    public static function getActive()
    {
        return self::where('is_active', true)
            ->where('start_date', '<=', now())
            ->where('end_date', '>=', now())
            ->first();
    }

    /**
     * Check if accreditation portal is currently open
     */
    public static function isPortalOpen()
    {
        $activeSchedule = self::getActive();
        return $activeSchedule !== null;
    }

    /**
     * Check if new applications are allowed
     */
    public static function canSubmitNewApplication()
    {
        $activeSchedule = self::getActive();
        return $activeSchedule && $activeSchedule->allow_new_applications;
    }

    /**
     * Check if resubmissions are allowed
     */
    public static function canResubmitApplication()
    {
        $activeSchedule = self::getActive();
        return $activeSchedule && $activeSchedule->allow_resubmissions;
    }

    /**
     * Get the current term name
     */
    public static function getCurrentTermName()
    {
        $activeSchedule = self::getActive();
        return $activeSchedule ? $activeSchedule->term_name : 'No Active Term';
    }

    /**
     * Get remaining days until portal closes
     */
    public static function getRemainingDays()
    {
        $activeSchedule = self::getActive();
        if (!$activeSchedule) {
            return 0;
        }
        return (int) now()->diffInDays($activeSchedule->end_date, false);
    }

    /**
     * Relationship: Applications submitted during this schedule
     */
    public function applications()
    {
        return $this->hasMany(OrganizationApplication::class, 'accreditation_schedule_id');
    }

    /**
     * Get all schedules ordered by start date
     */
    public static function getAllOrdered()
    {
        return self::orderBy('start_date', 'desc')->get();
    }

    /**
     * Activate this schedule and deactivate all others
     */
    public function activate()
    {
        // Deactivate all other schedules
        self::where('id', '!=', $this->id)->update(['is_active' => false]);
        
        // Activate this schedule
        $this->is_active = true;
        $this->save();
        
        return $this;
    }

    /**
     * Deactivate this schedule (close the portal)
     */
    public function deactivate()
    {
        $this->is_active = false;
        $this->save();
        
        return $this;
    }

    /**
     * Get status label
     */
    public function getStatusLabelAttribute()
    {
        if (!$this->is_active) {
            return 'Inactive';
        }
        
        $now = now();
        if ($now < $this->start_date) {
            return 'Scheduled';
        } elseif ($now > $this->end_date) {
            return 'Ended';
        } else {
            return 'Active';
        }
    }

    /**
     * Check if this schedule is currently active and within dates
     */
    public function isCurrentlyActive()
    {
        return $this->is_active 
            && now()->gte($this->start_date) 
            && now()->lte($this->end_date);
    }
}
