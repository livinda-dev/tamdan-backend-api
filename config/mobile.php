<?php
return [
    /*
    |--------------------------------------------------------------------------
    | Authenticate configurations
    |--------------------------------------------------------------------------
    */
    'auth' => [
        'verification' => [
            'max_confirmed_code' => env('APP_MAX_VERIFICATION_CODE', 5),
            'max_requested_code' => env('APP_MAX_REQUESTED_VERIFICATION_CODE', 5),
            'code_length' => env('APP_VERIFICATION_CODE_LENGTH', 6),
            'code_expired' => env('APP_VERIFICATION_CODE_EXPIRED', 5), // in minutes
            'code_expired_months' => env('APP_VERIFICATION_CODE_EXPIRED_MONTHS', 1), // in months
        ],
        'token_expired' => env('APP_TOKEN_EXPIRED', 60),  // in minutes
    ],
];
