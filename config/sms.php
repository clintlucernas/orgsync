<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Default SMS Provider
    |--------------------------------------------------------------------------
    |
    | This option controls the default SMS provider that will be used by your
    | application. You may set this to any of the providers defined below.
    |
    | Supported: "google_cloud", "twilio", "semaphore", "vonage", "log"
    |
    */

    'provider' => env('SMS_SERVICE', 'log'),

    /*
    |--------------------------------------------------------------------------
    | SMS Provider Configurations
    |--------------------------------------------------------------------------
    |
    | Here you may configure the SMS providers for your application. You may
    | use multiple providers and switch between them as needed.
    |
    */

    'providers' => [
        'google_cloud' => [
            'project_id' => env('GOOGLE_CLOUD_PROJECT_ID'),
            'key_file' => env('GOOGLE_CLOUD_KEY_FILE'),
            'from' => env('SMS_FROM_NUMBER'),
        ],

        'twilio' => [
            'sid' => env('TWILIO_SID'),
            'token' => env('TWILIO_TOKEN'),
            'from' => env('TWILIO_FROM'),
        ],

        'semaphore' => [
            'api_key' => env('SEMAPHORE_API_KEY'),
            'sender_name' => env('SEMAPHORE_SENDER_NAME', 'OrgSync'),
        ],

        'vonage' => [
            'api_key' => env('VONAGE_API_KEY'),
            'api_secret' => env('VONAGE_API_SECRET'),
            'from' => env('VONAGE_FROM', 'OrgSync'),
        ],

        'log' => [
            // No configuration needed for log provider
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | SMS Message Settings
    |--------------------------------------------------------------------------
    |
    | Configure default settings for SMS messages.
    |
    */

    'message' => [
        'otp_template' => 'Your {app_name} verification code is: {otp_code}. Valid for {expiry_minutes} minutes. Do not share this code.',
        'sender_name' => env('SMS_SENDER_NAME', 'OrgSync'),
        'max_length' => 160, // Standard SMS length
    ],

    /*
    |--------------------------------------------------------------------------
    | Rate Limiting
    |--------------------------------------------------------------------------
    |
    | Configure rate limiting for SMS sending to prevent abuse.
    |
    */

    'rate_limiting' => [
        'enabled' => true,
        'max_attempts' => 5, // Maximum SMS per phone number per hour
        'decay_minutes' => 60, // Rate limit window in minutes
    ],

    /*
    |--------------------------------------------------------------------------
    | Phone Number Validation
    |--------------------------------------------------------------------------
    |
    | Configure phone number validation rules.
    |
    */

    'validation' => [
        'required_country_code' => true,
        'allowed_countries' => ['PH'], // Philippines only, or [] for all countries
        'min_length' => 10,
        'max_length' => 15,
    ],
];