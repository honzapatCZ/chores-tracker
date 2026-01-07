<?php
use App\Core\Router;

$router = new Router();

// Public routes
$router->add('/', 'HomeController', 'index', 'GET');
$router->add('/login', 'AuthController', 'loginPage', 'GET');
$router->add('/login', 'AuthController', 'login', 'POST');
// Register removed
$router->add('/logout', 'AuthController', 'logout', 'GET');

// Protected routes - User
$router->add('/dashboard', 'DashboardController', 'index', 'GET');
$router->add('/chores', 'ChoreController', 'list', 'GET');
$router->add('/chores/my', 'ChoreController', 'myChores', 'GET');
// Manager chores actions
$router->add('/chores/create', 'ChoreController', 'createPage', 'GET');
$router->add('/chores/create', 'ChoreController', 'create', 'POST');

$router->add('/chores/{id}', 'ChoreController', 'show', 'GET');
$router->add('/chores/{id}/take', 'ChoreController', 'take', 'POST'); // Self-assign
$router->add('/chores/{id}/complete', 'ChoreController', 'complete', 'POST');
$router->add('/chores/{id}/edit', 'ChoreController', 'editPage', 'GET');
$router->add('/chores/{id}/edit', 'ChoreController', 'update', 'POST');
$router->add('/chores/{id}/toggle-active', 'ChoreController', 'toggleActive', 'POST');
$router->add('/chores/{id}/delete', 'ChoreController', 'delete', 'POST');
$router->add('/profile', 'UserController', 'profile', 'GET');
$router->add('/profile/edit', 'UserController', 'editProfile', 'POST');
$router->add('/leaderboard', 'LeaderboardController', 'index', 'GET');

// Protected routes - Manager
// User management moved to Admin

// Protected routes - Admin
// Dashboard/Stats removed
$router->add('/admin/users', 'AdminController', 'users', 'GET');
$router->add('/admin/users/create', 'AdminController', 'createUser', 'POST');
$router->add('/admin/users/{id}/edit', 'AdminController', 'editUser', 'GET');
$router->add('/admin/users/{id}/edit', 'AdminController', 'updateUser', 'POST');
$router->add('/admin/users/{id}/toggle-status', 'AdminController', 'toggleUserStatus', 'POST');
$router->add('/admin/users/{id}/reset-password', 'AdminController', 'resetPassword', 'POST');
$router->add('/admin/users/{id}/delete', 'AdminController', 'deleteUser', 'POST');

// API routes
$router->add('/api/chores', 'ApiController', 'getChores', 'GET');
$router->add('/api/chores/{id}', 'ApiController', 'getChore', 'GET');
$router->add('/api/users/{id}/stats', 'ApiController', 'getUserStats', 'GET');
$router->add('/api/stats/public', 'ApiController', 'getPublicStats', 'GET'); // New public stats

// SSE endpoint
$router->add('/sse', 'SseController', 'stream', 'GET');

// 404 fallback
$router->add('/{any}', 'HomeController', 'notFound', 'GET');

return $router;