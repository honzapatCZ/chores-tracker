<?php

// Start session
session_start();

// Load configuration
$config = require_once __DIR__ . '/../config/config.php';

// Autoload classes
require_once __DIR__ . '/../vendor/autoload.php';

// Define base URL
define('BASE_URL', $config['app_url']);

// Error reporting
if ($config['app_env'] === 'development') {
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', 0);
    ini_set('display_startup_errors', 0);
    error_reporting(0);
}

// Load routes
$router = require_once __DIR__ . '/../config/routes.php';

// Parse request
$requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$requestMethod = $_SERVER['REQUEST_METHOD'];

// Dispatch route
$router->dispatch($requestUri, $requestMethod);