<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Firebase Configuration
    |--------------------------------------------------------------------------
    */
    'firebase' => [
        'database_url' => env('FIREBASE_DATABASE_URL', 'https://monitoring-help-trpl-c-default-rtdb.asia-southeast1.firebasedatabase.app'),
        'device_path' => env('FIREBASE_DEVICE_PATH', '/sensors/device_01'),
        'timeout' => env('FIREBASE_TIMEOUT', 10), // seconds
    ],

    /*
    |--------------------------------------------------------------------------
    | Cache Configuration
    |--------------------------------------------------------------------------
    */
    'cache' => [
        'enabled' => env('MONITORING_CACHE_ENABLED', true),
        'ttl' => env('MONITORING_CACHE_TTL', 5), // seconds
        'key_prefix' => 'monitoring:',
    ],

    /*
    |--------------------------------------------------------------------------
    | Alert Thresholds
    |--------------------------------------------------------------------------
    */
    'thresholds' => [
        'ph' => [
            'min' => env('ALERT_PH_MIN', 6.0),
            'max' => env('ALERT_PH_MAX', 9.0),
            'critical_min' => env('ALERT_PH_CRITICAL_MIN', 5.0),
            'critical_max' => env('ALERT_PH_CRITICAL_MAX', 10.0),
        ],
        'tds' => [
            'warning' => env('ALERT_TDS_WARNING', 600),
            'critical' => env('ALERT_TDS_CRITICAL', 1000),
        ],
        'turbidity' => [
            'warning' => env('ALERT_TURBIDITY_WARNING', 5),
            'critical' => env('ALERT_TURBIDITY_CRITICAL', 10),
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Water Quality Scoring
    |--------------------------------------------------------------------------
    */
    'quality' => [
        'excellent' => [
            'min_score' => 80,
            'label' => 'Excellent',
            'color' => 'green',
        ],
        'good' => [
            'min_score' => 60,
            'label' => 'Good',
            'color' => 'blue',
        ],
        'fair' => [
            'min_score' => 40,
            'label' => 'Fair',
            'color' => 'yellow',
        ],
        'poor' => [
            'min_score' => 0,
            'label' => 'Poor',
            'color' => 'red',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Data Display Configuration
    |--------------------------------------------------------------------------
    */
    'display' => [
        'chart_points' => env('MONITORING_CHART_POINTS', 20),
        'logs_per_page' => env('MONITORING_LOGS_PER_PAGE', 10),
        'refresh_interval' => env('MONITORING_REFRESH_INTERVAL', 3000), // milliseconds
        'logs_refresh_interval' => env('MONITORING_LOGS_REFRESH_INTERVAL', 5000), // milliseconds
    ],

    /*
    |--------------------------------------------------------------------------
    | Database Storage
    |--------------------------------------------------------------------------
    */
    'database' => [
        'enabled' => env('MONITORING_DB_ENABLED', true),
        'retention_days' => env('MONITORING_RETENTION_DAYS', 30), // Keep data for 30 days
    ],

];
