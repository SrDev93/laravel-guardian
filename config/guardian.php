<?php

return [
    'notifications' => [
        'telegram' => [
            'enabled' => false,
            'bot_token' => env('GUARDIAN_TELEGRAM_TOKEN'),
            'chat_id' => env('GUARDIAN_TELEGRAM_CHAT'),
        ],
        'email' => [
            'enabled' => false,
            'to' => env('GUARDIAN_EMAIL_TO', 'admin@example.com'),
        ],
    ],

    'optimize' => [
        'auto_clear_logs' => true,
        'max_log_size_mb' => 100,
    ],

    'security' => [
        'check_permissions' => true,
        'check_env_values' => true,
        'scan_vendor' => true,
    ],
];
