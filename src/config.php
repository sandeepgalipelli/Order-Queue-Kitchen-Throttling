<?php
/**
 * Application Configuration
 */

return [
    // Database configuration
    'database' => [
        'host' => getenv('DB_HOST') ?: 'mysql',
        'port' => getenv('DB_PORT') ?: '3306',
        'database' => getenv('DB_DATABASE') ?: 'myapp',
        'username' => getenv('DB_USERNAME') ?: 'root',
        'password' => getenv('DB_PASSWORD') ?: 'root_password',
        'charset' => 'utf8mb4',
    ],
    
    // Kitchen configuration
    'kitchen' => [
        'max_active_orders' => (int)(getenv('KITCHEN_CAPACITY') ?: 5),
        'auto_complete_after_seconds' => (int)(getenv('AUTO_COMPLETE_SECONDS') ?: 300), // 5 minutes
        'average_preparation_time' => 15, // minutes per order
    ],
    
    // API configuration
    'api' => [
        'version' => '1.0.0',
        'timezone' => 'UTC',
    ],
];

