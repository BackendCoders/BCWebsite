<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'indexnow' => [
        'key' => env('INDEXNOW_KEY', '8f3b92a1c4e74d6b95e2f183709acbc4'),
    ],

    'ga4' => [
        'measurement_id' => env('GA4_MEASUREMENT_ID', 'G-T5Y8JWD332'),
        'gtm_id' => env('GTM_CONTAINER_ID', 'GTM-WLWCJJ7N'),
    ],

    'google_business' => [
        'review_url' => env('GOOGLE_REVIEW_URL', 'https://g.page/r/CV9oD5gxne7gEBM/review'),
        'maps_cid_url' => env('GOOGLE_MAPS_CID_URL', 'https://maps.google.com/maps?cid=16208064945283098719'),
        'legal_name' => env('BUSINESS_LEGAL_NAME'),
    ],

];
