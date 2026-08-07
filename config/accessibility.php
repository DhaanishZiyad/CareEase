<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Adaptive Mode
    |--------------------------------------------------------------------------
    |
    | When enabled, the app will dispatch UI events in response to detected
    | struggle signals, offering users accessibility assistance in real time.
    | When disabled, events are still recorded to the database, but no UI
    | response is triggered.
    |
    */

    'adaptive_mode_enabled' => env('ADAPTIVE_MODE_ENABLED', true),

    /*
    |--------------------------------------------------------------------------
    | Struggle Detection Thresholds
    |--------------------------------------------------------------------------
    |
    | These values control when a struggle signal is fired on the frontend.
    | Tune these without touching JavaScript.
    |
    | error_threshold      - Number of failed submissions before firing
    | idle_timeout_ms      - Milliseconds of inactivity before firing
    | back_nav_threshold   - Number of back-navigations before firing
    |
    */

    'thresholds' => [
        'error_threshold'    => env('STRUGGLE_ERROR_THRESHOLD', 2),
        'idle_timeout_ms'    => env('STRUGGLE_IDLE_TIMEOUT_MS', 15000),
        'back_nav_threshold' => env('STRUGGLE_BACK_NAV_THRESHOLD', 3),
    ],

];
