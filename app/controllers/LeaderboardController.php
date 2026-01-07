<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\View;

class LeaderboardController extends Controller
{
    public function index()
    {
        $userModel = new \App\Models\User();

        // Fetch top 50 users for the dedicated page
        $leaderboard = $userModel->getLeaderboard(50);

        View::render('leaderboard/index', [
            'title' => 'Žebříček pracantů',
            'leaderboard' => $leaderboard
        ]);
    }
}
