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
    | Study Session Controls
    |--------------------------------------------------------------------------
    |
    | Lets the researcher choose the condition (adaptive or static) and the
    | participant code per browser session via /study/session. The global
    | adaptive_mode_enabled value above is only the default when no condition
    | has been chosen for the session. Set to false to disable these routes.
    |
    */

    'study_control_enabled' => env('STUDY_CONTROL_ENABLED', true),

    /*
    | Participant entry link (/join/P03-adaptive?key=...) and CSV download (/study/export?key=...)
    |
    | study_join_enabled - switch the participant link on or off
    | study_access_key   - secret that every participant link must carry (?key=...). On the live
    |                      site the link stays off until this is set.
    | study_admin_key    - secret for /study/export. The download stays off until this is set.
    | study_demo_email   - the demo account participants are signed in as
    */
    'study_join_enabled' => env('STUDY_JOIN_ENABLED', true),
    'study_access_key'   => env('STUDY_ACCESS_KEY'),
    'study_admin_key'    => env('STUDY_ADMIN_KEY'),
    'study_demo_email'   => env('STUDY_DEMO_EMAIL', 'user@careease.com'),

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
    | dead_tap_threshold   - Taps on non-interactive elements before firing
    | dead_tap_window_ms   - Window (ms) in which dead taps are counted
    | rapid_tap_count      - Taps in one small area before firing
    | rapid_tap_window_ms  - Window (ms) in which rapid taps are counted
    | rapid_tap_radius_px  - Radius (px) that counts as the same area
    |
    */

    'thresholds' => [
        'error_threshold'    => env('STRUGGLE_ERROR_THRESHOLD', 2),
        'idle_timeout_ms'    => env('STRUGGLE_IDLE_TIMEOUT_MS', 15000),
        'back_nav_threshold' => env('STRUGGLE_BACK_NAV_THRESHOLD', 3),
        'dead_tap_threshold'  => env('STRUGGLE_DEAD_TAP_THRESHOLD', 3),
        'dead_tap_window_ms'  => env('STRUGGLE_DEAD_TAP_WINDOW_MS', 10000),
        'rapid_tap_count'     => env('STRUGGLE_RAPID_TAP_COUNT', 3),
        'rapid_tap_window_ms' => env('STRUGGLE_RAPID_TAP_WINDOW_MS', 1500),
        'rapid_tap_radius_px' => env('STRUGGLE_RAPID_TAP_RADIUS_PX', 40),
    ],

];
