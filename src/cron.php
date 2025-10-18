<?php
/**
 * Background Cron Job - Auto-complete old orders
 * 
 * This script should be run periodically (e.g., every minute)
 * to automatically complete orders that have been active too long
 * 
 * Usage: php cron.php
 */

require_once __DIR__ . '/Database.php';
require_once __DIR__ . '/models/Order.php';
require_once __DIR__ . '/services/OrderService.php';

// Load configuration
$config = require __DIR__ . '/config.php';

// Initialize service
$orderService = new OrderService($config);

// Auto-complete old orders
try {
    $count = $orderService->autoCompleteOldOrders();
    
    $message = date('Y-m-d H:i:s') . " - Auto-completed {$count} orders\n";
    echo $message;
    
    // Log to file
    file_put_contents(__DIR__ . '/../logs/cron.log', $message, FILE_APPEND);
    
} catch (Exception $e) {
    $error = date('Y-m-d H:i:s') . " - Error: " . $e->getMessage() . "\n";
    echo $error;
    file_put_contents(__DIR__ . '/../logs/cron.log', $error, FILE_APPEND);
}

