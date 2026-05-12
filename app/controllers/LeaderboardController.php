<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\View;
use App\Repositories\UserRepository;

/**
 * Leaderboard Controller - manages leaderboard operations
 * 
 * Handles leaderboard display and ranking.
 * Uses Dependency Injection for repositories.
 * 
 * @package App\Controllers
 * @version 1.0
 */
class LeaderboardController extends Controller
{
    private UserRepository $userRepository;

    /**
     * Constructor with dependency injection.
     * 
     * @param UserRepository $userRepository Repository for user operations
     */
    public function __construct(UserRepository $userRepository)
    {
        parent::__construct();
        $this->userRepository = $userRepository;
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
