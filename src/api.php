<?php
/**
 * Restaurant Ordering API - Main Entry Point
 * 
 * This is the main API endpoint that handles all routing
 */

// Set headers
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// Set timezone
date_default_timezone_set('UTC');

// Error handling
error_reporting(E_ALL);
ini_set('display_errors', 0);

set_exception_handler(function ($e) {
    http_response_code(500);
    echo json_encode([
        'error' => true,
        'message' => 'Internal Server Error',
        'details' => $e->getMessage(),
    ]);
});

// Autoload classes
spl_autoload_register(function ($class) {
    $locations = [
        __DIR__ . '/' . $class . '.php',
        __DIR__ . '/models/' . $class . '.php',
        __DIR__ . '/services/' . $class . '.php',
        __DIR__ . '/controllers/' . $class . '.php',
    ];
    
    foreach ($locations as $file) {
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

// Load dependencies
require_once __DIR__ . '/Database.php';
require_once __DIR__ . '/Router.php';

// Load configuration
$config = require __DIR__ . '/config.php';

// Initialize services
$orderService = new OrderService($config);
$orderController = new OrderController($orderService);

// Initialize router
$router = new Router();

// Define routes
$router->get('/health', [$orderController, 'health']);
$router->post('/orders', [$orderController, 'create']);
$router->get('/orders/active', [$orderController, 'listActive']);
$router->get('/orders/{id}', [$orderController, 'show']);
$router->post('/orders/{id}/complete', [$orderController, 'complete']);

// Get request method and URI
$method = $_SERVER['REQUEST_METHOD'];
$uri = $_SERVER['REQUEST_URI'];

// Remove /api/ prefix and query string
$uri = preg_replace('#^/api#', '', parse_url($uri, PHP_URL_PATH));

// Remove trailing slash (except for root)
$uri = rtrim($uri, '/');

// If URI is empty, set to root
if (empty($uri)) {
    $uri = '/';
}

// Dispatch request
$router->dispatch($method, $uri);

