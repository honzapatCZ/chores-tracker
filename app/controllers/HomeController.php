<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\View;

class HomeController extends Controller
{
    public function index()
    {
        if (isset($_SESSION['user_id'])) {
            header('Location: /dashboard');
            exit;
        }

        $userModel = new \App\Models\User();
        $leaderboard = $userModel->getLeaderboard(5);

        View::render('home/index', [
            'title' => 'Chores Tracker - Domů',
            'leaderboard' => $leaderboard
        ]);
    }

    public function notFound()
    {
        header("HTTP/1.0 404 Not Found");
        View::render('404', [
            'title' => 'Stránka nenalezena'
        ]);
    }
}