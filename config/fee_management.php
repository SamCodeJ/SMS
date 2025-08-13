<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Fee Management Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration settings for the comprehensive fee management system
    |
    */

    'default_currency' => env('FEE_CURRENCY', 'NGN'),
    'currency_symbol' => env('FEE_CURRENCY_SYMBOL', '₦'),

    /*
    |--------------------------------------------------------------------------
    | Late Fee Settings
    |--------------------------------------------------------------------------
    */
    'late_fees' => [
        'enabled' => env('LATE_FEES_ENABLED', true),
        'default_rate' => env('LATE_FEE_RATE', 5.0), // Percentage
        'default_grace_days' => env('LATE_FEE_GRACE_DAYS', 7),
        'max_late_fee' => env('MAX_LATE_FEE', null), // Maximum late fee amount
        'calculation_method' => env('LATE_FEE_CALCULATION', 'percentage'), // percentage, fixed, compound
    ],

    /*
    |--------------------------------------------------------------------------
    | Payment Settings
    |--------------------------------------------------------------------------
    */
    'payments' => [
        'allow_partial_payments' => env('ALLOW_PARTIAL_PAYMENTS', true),
        'minimum_payment_amount' => env('MIN_PAYMENT_AMOUNT', 1.00),
        'session_timeout' => env('PAYMENT_SESSION_TIMEOUT', 1800), // 30 minutes
        'receipt_auto_generate' => env('AUTO_GENERATE_RECEIPTS', true),
    ],

    /*
    |--------------------------------------------------------------------------
    | Notification Settings
    |--------------------------------------------------------------------------
    */
    'notifications' => [
        'enabled' => env('FEE_NOTIFICATIONS_ENABLED', true),
        'reminder_frequency_days' => env('REMINDER_FREQUENCY_DAYS', 7),
        'due_date_reminder_days' => env('DUE_DATE_REMINDER_DAYS', 7),
        'escalation_days' => env('NOTIFICATION_ESCALATION_DAYS', 30),
        'channels' => [
            'email' => env('FEE_EMAIL_NOTIFICATIONS', true),
            'sms' => env('FEE_SMS_NOTIFICATIONS', true),
            'push' => env('FEE_PUSH_NOTIFICATIONS', true),
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Academic Access Control
    |--------------------------------------------------------------------------
    */
    'access_control' => [
        'restrict_on_overdue' => env('RESTRICT_ACCESS_ON_OVERDUE', true),
        'grace_period_days' => env('ACCESS_RESTRICTION_GRACE_DAYS', 0),
        'restricted_resources' => [
            'grades' => env('RESTRICT_GRADES_ACCESS', true),
            'results' => env('RESTRICT_RESULTS_ACCESS', true),
            'certificates' => env('RESTRICT_CERTIFICATES_ACCESS', true),
            'timetable' => env('RESTRICT_TIMETABLE_ACCESS', false),
            'library' => env('RESTRICT_LIBRARY_ACCESS', false),
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Payment Gateway Configuration
    |--------------------------------------------------------------------------
    */
    'gateways' => [
        'stripe' => [
            'enabled' => env('STRIPE_ENABLED', false),
            'public_key' => env('STRIPE_PUBLIC_KEY'),
            'secret_key' => env('STRIPE_SECRET_KEY'),
            'webhook_secret' => env('STRIPE_WEBHOOK_SECRET'),
            'currency' => env('STRIPE_CURRENCY', 'ngn'),
        ],
        
        'paypal' => [
            'enabled' => env('PAYPAL_ENABLED', false),
            'client_id' => env('PAYPAL_CLIENT_ID'),
            'client_secret' => env('PAYPAL_CLIENT_SECRET'),
            'sandbox' => env('PAYPAL_SANDBOX', true),
            'currency' => env('PAYPAL_CURRENCY', 'NGN'),
        ],
        
        'flutterwave' => [
            'enabled' => env('FLUTTERWAVE_ENABLED', false),
            'public_key' => env('FLUTTERWAVE_PUBLIC_KEY'),
            'secret_key' => env('FLUTTERWAVE_SECRET_KEY'),
            'encryption_key' => env('FLUTTERWAVE_ENCRYPTION_KEY'),
            'currency' => env('FLUTTERWAVE_CURRENCY', 'NGN'),
        ],
        
        'paystack' => [
            'enabled' => env('PAYSTACK_ENABLED', false),
            'public_key' => env('PAYSTACK_PUBLIC_KEY'),
            'secret_key' => env('PAYSTACK_SECRET_KEY'),
            'currency' => env('PAYSTACK_CURRENCY', 'NGN'),
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Fee Categories
    |--------------------------------------------------------------------------
    */
    'categories' => [
        'academic' => 'Academic Fees',
        'transport' => 'Transport Fees',
        'boarding' => 'Boarding Fees',
        'meals' => 'Meals & Catering',
        'books' => 'Books & Materials',
        'activities' => 'Activities & Sports',
        'technology' => 'Technology Fees',
        'laboratory' => 'Laboratory Fees',
        'library' => 'Library Fees',
        'examination' => 'Examination Fees',
        'miscellaneous' => 'Miscellaneous',
    ],

    /*
    |--------------------------------------------------------------------------
    | Receipt Settings
    |--------------------------------------------------------------------------
    */
    'receipts' => [
        'auto_generate' => env('AUTO_GENERATE_RECEIPTS', true),
        'format' => env('RECEIPT_FORMAT', 'pdf'), // pdf, html
        'numbering_prefix' => env('RECEIPT_PREFIX', 'RCP'),
        'include_school_logo' => env('RECEIPT_INCLUDE_LOGO', true),
        'template' => env('RECEIPT_TEMPLATE', 'default'),
        'storage_path' => env('RECEIPT_STORAGE_PATH', 'receipts'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Reporting Settings
    |--------------------------------------------------------------------------
    */
    'reporting' => [
        'default_date_range' => env('REPORT_DEFAULT_RANGE', 30), // days
        'export_formats' => ['csv', 'excel', 'pdf'],
        'max_export_records' => env('MAX_EXPORT_RECORDS', 10000),
        'cache_reports' => env('CACHE_REPORTS', true),
        'cache_duration' => env('REPORT_CACHE_DURATION', 3600), // seconds
    ],

    /*
    |--------------------------------------------------------------------------
    | Automation Settings
    |--------------------------------------------------------------------------
    */
    'automation' => [
        'auto_assign_fees' => env('AUTO_ASSIGN_FEES', true),
        'auto_calculate_late_fees' => env('AUTO_CALCULATE_LATE_FEES', true),
        'auto_send_reminders' => env('AUTO_SEND_REMINDERS', true),
        'auto_restrict_access' => env('AUTO_RESTRICT_ACCESS', true),
        'background_processing' => env('FEE_BACKGROUND_PROCESSING', true),
    ],

    /*
    |--------------------------------------------------------------------------
    | Security Settings
    |--------------------------------------------------------------------------
    */
    'security' => [
        'encrypt_sensitive_data' => env('ENCRYPT_FEE_DATA', true),
        'audit_trail' => env('FEE_AUDIT_TRAIL', true),
        'require_approval_for_waivers' => env('REQUIRE_WAIVER_APPROVAL', true),
        'require_approval_for_discounts' => env('REQUIRE_DISCOUNT_APPROVAL', false),
        'max_discount_percentage' => env('MAX_DISCOUNT_PERCENTAGE', 100),
        'max_waiver_amount' => env('MAX_WAIVER_AMOUNT', null),
    ],

    /*
    |--------------------------------------------------------------------------
    | Integration Settings
    |--------------------------------------------------------------------------
    */
    'integrations' => [
        'accounting_system' => env('ACCOUNTING_INTEGRATION', null),
        'bank_integration' => env('BANK_INTEGRATION', false),
        'sms_provider' => env('SMS_PROVIDER', 'twilio'),
        'email_provider' => env('EMAIL_PROVIDER', 'smtp'),
        'webhook_notifications' => env('WEBHOOK_NOTIFICATIONS', false),
    ],

    /*
    |--------------------------------------------------------------------------
    | Performance Settings
    |--------------------------------------------------------------------------
    */
    'performance' => [
        'pagination_size' => env('FEE_PAGINATION_SIZE', 20),
        'bulk_operation_limit' => env('BULK_OPERATION_LIMIT', 1000),
        'query_timeout' => env('FEE_QUERY_TIMEOUT', 30),
        'cache_enabled' => env('FEE_CACHE_ENABLED', true),
        'cache_ttl' => env('FEE_CACHE_TTL', 3600),
    ],
]; 