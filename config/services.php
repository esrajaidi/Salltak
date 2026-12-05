<?php

return [
    'cart_import' => [
        'searchapi' => [
            'enabled' => env('SHEIN_SEARCHAPI_ENABLED', false),
            'key' => env('SEARCHAPI_KEY'),
            'domain' => env('SHEIN_SEARCHAPI_DOMAIN', 'us.shein.com'),
        ],
        'timeout' => (int) env('CART_IMPORT_TIMEOUT', 12),
        'shein_browser' => [
            'enabled' => filter_var(env('SHEIN_BROWSER_ENABLED', true), FILTER_VALIDATE_BOOL),
            // Never substitute prices from m.shein.com or a guest share for the
            // purchaser's www.shein.com session. Disable only for legacy tests.
            'www_owner_prices_only' => filter_var(env('SHEIN_WWW_OWNER_PRICES_ONLY', false), FILTER_VALIDATE_BOOL),
            'node_binary' => env('SHEIN_BROWSER_NODE', 'node'),
            'headless' => filter_var(env('SHEIN_BROWSER_HEADLESS', true), FILTER_VALIDATE_BOOL),
            'timeout_ms' => (int) env('SHEIN_BROWSER_TIMEOUT_MS', 35000),
            'process_timeout' => (int) env('SHEIN_BROWSER_PROCESS_TIMEOUT', 110),
            // Total budget for all sequential Playwright attempts in one cart import.
            'total_budget_seconds' => (int) env('SHEIN_BROWSER_TOTAL_BUDGET_SECONDS', 75),
            'manual_challenge_wait_ms' => (int) env('SHEIN_BROWSER_MANUAL_CHALLENGE_WAIT_MS', 60000),
            'profile_dir' => env('SHEIN_BROWSER_PROFILE_DIR', storage_path('app/shein-browser-profile')),
        ],
    ],
];
