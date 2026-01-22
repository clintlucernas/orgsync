<?php

namespace App\Http\Controllers;

use App\Models\OtpVerification;
use Illuminate\Http\Request;

class TestOtpController extends Controller
{
    /**
     * Test OTP generation and verification (for development only)
     */
    public function testOtp(Request $request)
    {
        if (app()->environment('production')) {
            return response()->json(['error' => 'Not available in production'], 403);
        }

        $phoneNumber = '639123456789'; // Test phone number
        
        try {
            // Generate OTP
            $otp = OtpVerification::generateOtp($phoneNumber, session()->getId(), $request->ip());
            
            return response()->json([
                'success' => true,
                'message' => 'Test OTP generated successfully',
                'data' => [
                    'phone_number' => $phoneNumber,
                    'otp_code' => $otp->otp_code,
                    'expires_at' => $otp->expires_at->format('Y-m-d H:i:s'),
                    'id' => $otp->id
                ]
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error generating OTP: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Test OTP verification (for development only)
     */
    public function testVerify(Request $request)
    {
        if (app()->environment('production')) {
            return response()->json(['error' => 'Not available in production'], 403);
        }

        $phoneNumber = $request->input('phone_number', '639123456789');
        $otpCode = $request->input('otp_code');
        
        if (!$otpCode) {
            return response()->json([
                'success' => false,
                'message' => 'OTP code is required'
            ], 400);
        }
        
        try {
            $isValid = OtpVerification::verifyOtp($phoneNumber, $otpCode);
            
            return response()->json([
                'success' => true,
                'verified' => $isValid,
                'message' => $isValid ? 'OTP verified successfully' : 'Invalid or expired OTP'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error verifying OTP: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Get recent OTPs for testing
     */
    public function getRecentOtps()
    {
        if (app()->environment('production')) {
            return response()->json(['error' => 'Not available in production'], 403);
        }

        $otps = OtpVerification::orderBy('created_at', 'desc')
                              ->take(10)
                              ->get(['id', 'phone_number', 'otp_code', 'expires_at', 'is_verified', 'is_used', 'created_at']);
        
        return response()->json([
            'success' => true,
            'data' => $otps
        ]);
    }
}