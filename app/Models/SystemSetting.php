<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class SystemSetting extends Model
{
    protected $fillable = [
        'key',
        'value',
        'type',
        'description',
        'updated_by',
    ];

    /**
     * Get a setting value by key
     */
    public static function get(string $key, $default = null)
    {
        $setting = Cache::remember("system_setting_{$key}", 60, function () use ($key) {
            return static::where('key', $key)->first();
        });

        if (!$setting) {
            return $default;
        }

        return static::castValue($setting->value, $setting->type);
    }

    /**
     * Set a setting value by key
     */
    public static function set(string $key, $value, ?string $updatedBy = null): bool
    {
        $setting = static::where('key', $key)->first();

        if (!$setting) {
            // Create the setting if it doesn't exist
            $setting = new static();
            $setting->key = $key;
            $setting->type = is_bool($value) || in_array($value, ['0', '1', 'true', 'false']) ? 'boolean' : 'string';
            $setting->description = 'Auto-created setting';
        }

        $setting->value = is_array($value) ? json_encode($value) : (string) $value;
        $setting->updated_by = $updatedBy;
        $setting->save();

        // Clear cache
        Cache::forget("system_setting_{$key}");

        return true;
    }

    /**
     * Check if maintenance mode is enabled
     */
    public static function isMaintenanceMode(): bool
    {
        return (bool) static::get('maintenance_mode', false);
    }

    /**
     * Get maintenance message
     */
    public static function getMaintenanceMessage(): string
    {
        return static::get('maintenance_message', 'OrgSync+ is currently on Maintenance for a better usage and convenience of the students. Thank You.');
    }

    /**
     * Toggle maintenance mode
     */
    public static function toggleMaintenanceMode(bool $enabled, ?string $updatedBy = null): bool
    {
        return static::set('maintenance_mode', $enabled ? '1' : '0', $updatedBy);
    }

    /**
     * Update maintenance message
     */
    public static function updateMaintenanceMessage(string $message, ?string $updatedBy = null): bool
    {
        return static::set('maintenance_message', $message, $updatedBy);
    }

    /**
     * Cast value based on type
     */
    protected static function castValue($value, string $type)
    {
        return match ($type) {
            'boolean' => (bool) $value,
            'integer' => (int) $value,
            'json' => json_decode($value, true),
            default => $value,
        };
    }
}
