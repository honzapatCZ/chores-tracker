<?php
return [
    // Database
    'db_host' => getenv('DB_HOST') ?: 'db',
    'db_name' => getenv('DB_NAME') ?: 'chores_tracker',
    'db_user' => getenv('DB_USER') ?: 'chores_user',
    'db_password' => getenv('DB_PASSWORD') ?: 'user_password',

    // Application
    'app_env' => getenv('APP_ENV') ?: 'development',
    'app_url' => getenv('APP_URL') ?: 'http://localhost:8082',
    'app_name' => 'Chores Tracker',

    // Uploads
    'upload_dir' => getenv('PUBLIC_PATH') ? getenv('PUBLIC_PATH') . '/uploads' : __DIR__ . '/../public/uploads',
    'upload_max_size' => 5 * 1024 * 1024, // 5MB
    'upload_allowed_types' => [
        'image/jpeg',
        'image/png',
        'image/gif',
        'application/pdf'
    ],

    // Security
    'bcrypt_cost' => 12,

    // Features
    'enable_sse' => true,
    'enable_api' => false,
    'points_multiplier' => 1.0,
];
