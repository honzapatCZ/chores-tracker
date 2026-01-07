<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\View;

class DashboardController extends Controller
{
    public function index()
    {
        $this->requireAuth();

        $userId = $_SESSION['user_id'];
        $user = $_SESSION['user'];

        $userModel = new \App\Models\User();
        $choreModel = new \App\Models\Chore();


        // Načíst statistiky
        $stats = $userModel->getProfileStats($userId);

        // Načíst aktuální úkoly
        // Načíst aktuální úkoly
        $allChores = $choreModel->getUserChores($userId);
        $currentChores = array_filter($allChores, function ($c) {
            return in_array($c['status'], ['pending', 'in_progress']) &&
                ($c['due_date'] === null || $c['due_date'] >= date('Y-m-d'));
        });
        // Sort and limit
        $currentChores = array_slice($currentChores, 0, 5);

        // Načíst žebříček
        $leaderboard = $userModel->getLeaderboard(10);

        View::render('dashboard/index', [
            'title' => 'Dashboard',
            'user' => $user,
            'stats' => $stats,
            'currentChores' => $currentChores,
            'leaderboard' => $leaderboard
        ]);
    }
}