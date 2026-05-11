<?php
use App\Core\Router;

$router = new Router();

// verejny routy
$router->add('/', 'HomeController', 'index', 'GET');
$router->add('/login', 'AuthController', 'loginPage', 'GET');
$router->add('/login', 'AuthController', 'login', 'POST');
// reg smazan
$router->add('/logout', 'AuthController', 'logout', 'GET');

// user routy - protected
$router->add('/dashboard', 'DashboardController', 'index', 'GET');
$router->add('/chores', 'ChoreController', 'list', 'GET');
$router->add('/chores/my', 'ChoreController', 'myChores', 'GET');
// manager akce pro chore
$router->add('/chores/create', 'ChoreController', 'createPage', 'GET');
$router->add('/chores/create', 'ChoreController', 'create', 'POST');

$router->add('/chores/{id}', 'ChoreController', 'show', 'GET');
$router->add('/chores/{id}/take', 'ChoreController', 'take', 'POST'); // prirazeni sobe
$router->add('/chores/{id}/complete', 'ChoreController', 'complete', 'POST');
$router->add('/chores/{id}/reject', 'ChoreController', 'reject', 'POST');
$router->add('/chores/{id}/edit', 'ChoreController', 'editPage', 'GET');
$router->add('/chores/{id}/edit', 'ChoreController', 'update', 'POST');
$router->add('/chores/{id}/toggle-active', 'ChoreController', 'toggleActive', 'POST');
$router->add('/chores/{id}/delete', 'ChoreController', 'delete', 'POST');
$router->add('/profile', 'UserController', 'profile', 'GET');
$router->add('/profile/edit', 'UserController', 'editProfile', 'POST');
$router->add('/leaderboard', 'LeaderboardController', 'index', 'GET');

// rewards routy
$router->add('/rewards', 'RewardController', 'list', 'GET');
$router->add('/rewards/create', 'RewardController', 'create', 'GET');
$router->add('/rewards/create', 'RewardController', 'create', 'POST');
$router->add('/rewards/{id}', 'RewardController', 'show', 'GET');
$router->add('/rewards/{id}/claim', 'RewardController', 'claim', 'POST');
$router->add('/rewards/{id}/edit', 'RewardController', 'edit', 'GET');
$router->add('/rewards/{id}/edit', 'RewardController', 'edit', 'POST');
$router->add('/rewards/{id}/delete', 'RewardController', 'delete', 'POST');

// manager routy - protected
// user management je v adminu

// admin routy - protected
// dash a staty pryc
$router->add('/admin/users', 'AdminController', 'users', 'GET');
$router->add('/admin/users/create', 'AdminController', 'createUser', 'POST');
$router->add('/admin/users/{id}/edit', 'AdminController', 'editUser', 'GET');
$router->add('/admin/users/{id}/edit', 'AdminController', 'updateUser', 'POST');
$router->add('/admin/users/{id}/toggle-status', 'AdminController', 'toggleUserStatus', 'POST');
$router->add('/admin/users/{id}/reset-password', 'AdminController', 'resetPassword', 'POST');
$router->add('/admin/users/{id}/delete', 'AdminController', 'deleteUser', 'POST');

// api routy
$router->add('/api/chores', 'ApiController', 'getChores', 'GET');
$router->add('/api/chores/{id}', 'ApiController', 'getChore', 'GET');
$router->add('/api/leaderboard', 'ApiController', 'getPublicStats', 'GET'); // staty verejne
$router->add('/api/{any}', 'ApiController', 'notFound', 'GET'); // staty verejne

// sse tocka
$router->add('/sse', 'SseController', 'stream', 'GET');

// 404
$router->add('/{any}', 'HomeController', 'notFound', 'GET');

return $router;