<?php
// API endpoint
session_start();

// Include configuration and autoload
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../vendor/autoload.php';

// Set CORS headers if needed
header('Access-Control-Allow-Origin: ' . $config['app_url']);
header('Access-Control-Allow-Credentials: true');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// Parse request
$requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$requestMethod = $_SERVER['REQUEST_METHOD'];

// Remove /api prefix
$apiPath = substr($requestUri, 4);

// Import router
use App\Core\Router;

$router = new Router();

// API routes
$router->add('/chores', 'ApiController', 'getChores', 'GET');
$router->add('/chores/{id}', 'ApiController', 'getChore', 'GET');
$router->add('/users/{id}/stats', 'ApiController', 'getUserStats', 'GET');
$router->add('/notifications', 'ApiController', 'getNotifications', 'GET');

// Dispatch API route
$router->dispatch($apiPath, $requestMethod);