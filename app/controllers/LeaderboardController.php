<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\View;
use App\Repositories\UserRepository;

class LeaderboardController extends Controller
{
    private $userRepository;

    public function __construct()
    {
        parent::__construct();
        $this->userRepository = new UserRepository();
    }

    public function index()
    {
        // Fetch top 50 users for the dedicated page
        $leaderboard = $this->userRepository->getLeaderboard(50);

        View::render('leaderboard/index', [
            'title' => 'Žebříček pracantů',
            'leaderboard' => $leaderboard
        ]);
    }
}
