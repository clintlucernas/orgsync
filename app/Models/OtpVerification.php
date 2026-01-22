<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class OtpVerification extends Model
{
    use HasFactory;

    protected $fillable = [
        'phone_number',
        'otp_code',
        'expires_at',
        'is_verified',
        'is_used',
        'attempts',
        'session_id',
        'ip_address'
    ];

    protected $casts = [
        'expires_at' => 'datetime',
        'is_verified' => 'boolean',
        'is_used' => 'boolean'
    ];

    /**
     * Generate a new OTP for the given phone number
     */
    public static function generateOtp($phoneNumber, $sessionId = null, $ipAddress = null)
    {
        // Invalidate any existing OTPs for this phone number
        self::where('phone_number', $phoneNumber)
            ->where('is_used', false)
            ->update(['is_used' => true]);

        // Generate 6-digit OTP
        $otpCode = str_pad(mt_rand(100000, 999999), 6, '0', STR_PAD_LEFT);

        // Create new OTP record
        return self::create([
            'phone_number' => $phoneNumber,
            'otp_code' => $otpCode,
            'expires_at' => Carbon::now()->addMinutes(10), // 10-minute expiration
            'session_id' => $sessionId,
            'ip_address' => $ipAddress
        ]);
    }

    /**
     * Verify OTP code for the given phone number
     */
    public static function verifyOtp($phoneNumber, $otpCode)
    {
        $otp = self::where('phone_number', $phoneNumber)
                   ->where('otp_code', $otpCode)
                   ->where('is_used', false)
                   ->where('is_verified', false)
                   ->where('expires_at', '>', Carbon::now())
                   ->first();

        if ($otp) {
            $otp->update([
                'is_verified' => true,
                'is_used' => true
            ]);
            return true;
        }

        // Increment attempts for failed verification
        self::where('phone_number', $phoneNumber)
            ->where('is_used', false)
            ->increment('attempts');

        return false;
    }

    /**
     * Check if phone number is verified
     */
    public static function isPhoneVerified($phoneNumber)
    {
        return self::where('phone_number', $phoneNumber)
                   ->where('is_verified', true)
                   ->where('expires_at', '>', Carbon::now()->subHours(24)) // Valid for 24 hours
                   ->exists();
    }

    /**
     * Clean up expired OTPs
     */
    public static function cleanupExpired()
    {
        return self::where('expires_at', '<', Carbon::now()->subHours(1))
                   ->delete();
    }

    /**
     * Check if can send new OTP (rate limiting)
     */
    public static function canSendOtp($phoneNumber)
    {
        $lastOtp = self::where('phone_number', $phoneNumber)
                       ->orderBy('created_at', 'desc')
                       ->first();

        if (!$lastOtp) {
            return true;
        }

        // Allow new OTP if last one was created more than 1 minute ago
        return $lastOtp->created_at->addMinute() < Carbon::now();
    }

    /**
     * Get remaining time for next OTP
     */
    public static function getRemainingTime($phoneNumber)
    {
        $lastOtp = self::where('phone_number', $phoneNumber)
                       ->orderBy('created_at', 'desc')
                       ->first();

        if (!$lastOtp) {
            return 0;
        }

        $nextAllowed = $lastOtp->created_at->addMinute();
        $now = Carbon::now();

        if ($nextAllowed > $now) {
            return $nextAllowed->diffInSeconds($now);
        }

        return 0;
    }
}