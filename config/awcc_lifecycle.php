<?php

return [
    'execution_log_path' => env('AWCC_AUTOMATION_EXECUTION_LOG', storage_path('logs/automation-executions.jsonl')),
    'mode' => env('AWCC_LIFECYCLE_MODE', 'simulation'),

    'sim' => [
        'warning_days' => (int) env('AWCC_SIM_WARNING_DAYS', 75),
        'dormant_days' => (int) env('AWCC_SIM_DORMANT_DAYS', 90),
        'grace_days' => (int) env('AWCC_SIM_GRACE_DAYS', 30),
        'activity_import_enabled' => (bool) env('AWCC_SIM_ACTIVITY_IMPORT_ENABLED', false),
        'warnings_enabled' => (bool) env('AWCC_SIM_INACTIVITY_WARNINGS_ENABLED', false),
        'dormant_detection_enabled' => (bool) env('AWCC_SIM_DORMANT_DETECTION_ENABLED', false),
        'automatic_inactivation_enabled' => (bool) env('AWCC_SIM_AUTOMATIC_INACTIVATION_ENABLED', false),
        'authorized_activity_sources' => array_values(array_filter(array_map(
            'trim',
            explode(',', (string) env('AWCC_SIM_AUTHORIZED_ACTIVITY_SOURCES', '')),
        ))),
    ],

    'packages' => [
        'warning_days' => (int) env('AWCC_PACKAGE_WARNING_DAYS', 3),
        'expiration_warnings_enabled' => (bool) env('AWCC_PACKAGE_EXPIRATION_WARNINGS_ENABLED', false),
        'expiration_processing_enabled' => (bool) env('AWCC_PACKAGE_EXPIRATION_PROCESSING_ENABLED', false),
        'automatic_renewal_enabled' => (bool) env('AWCC_PACKAGE_AUTO_RENEWAL_ENABLED', false),
    ],

    'delivery' => [
        'database_notifications_enabled' => (bool) env('AWCC_LIFECYCLE_DATABASE_NOTIFICATIONS_ENABLED', true),
        'email_enabled' => (bool) env('AWCC_LIFECYCLE_EMAIL_ENABLED', false),
        'sms_enabled' => (bool) env('AWCC_LIFECYCLE_SMS_ENABLED', false),
        'sms_provider' => env('AWCC_SMS_PROVIDER', 'disabled'),
        'sms_base_url' => env('AWCC_SMS_BASE_URL'),
        'sms_api_key' => env('AWCC_SMS_API_KEY'),
        'sms_sender_id' => env('AWCC_SMS_SENDER_ID'),
        'sms_delivery_receipts_enabled' => (bool) env('AWCC_SMS_DELIVERY_RECEIPTS_ENABLED', false),
    ],
];
