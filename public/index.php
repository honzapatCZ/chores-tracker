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

// Initialize DI Container
$container = new \App\Core\Container();

// Register singletons
$container->instance(\App\Core\Database::class, \App\Core\Database::getInstance());
$container->instance(\App\Core\Router::class, $container->make(\App\Core\Router::class));

// Register repositories (automatic resolution)
$container->bind(\App\Repositories\UserRepository::class);
$container->bind(\App\Repositories\ChoreRepository::class);
$container->bind(\App\Repositories\ChoreAssignmentRepository::class);
$container->bind(\App\Repositories\CategoryRepository::class);
$container->bind(\App\Repositories\RewardRepository::class);

// Register controllers (automatic resolution)
$container->bind(\App\Controllers\HomeController::class);
$container->bind(\App\Controllers\AuthController::class);
$container->bind(\App\Controllers\ChoreController::class);
$container->bind(\App\Controllers\UserController::class);
$container->bind(\App\Controllers\AdminController::class);
$container->bind(\App\Controllers\RewardController::class);
$container->bind(\App\Controllers\LeaderboardController::class);
$container->bind(\App\Controllers\ApiController::class);
$container->bind(\App\Controllers\SseController::class);
$container->bind(\App\Controllers\DashboardController::class);

// Register states (automatic resolution)
$container->bind(\App\States\InProgressState::class);
$container->bind(\App\States\CompletedState::class);
$container->bind(\App\States\RejectedState::class);

// Set container for ChoreStateFactory
\App\States\ChoreStateFactory::setContainer($container);

// Load routes
$router = require_once __DIR__ . '/../config/routes.php';

// Set container for router
$router->setContainer($container);

// Parse request
$requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$requestMethod = $_SERVER['REQUEST_METHOD'];

// Dispatch route
$router->dispatch($requestUri, $requestMethod);