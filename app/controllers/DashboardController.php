<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\View;
use App\Repositories\UserRepository;
use App\Repositories\ChoreRepository;
use App\Repositories\UserChoreRepository;

class DashboardController extends Controller
{
    private $userRepository;
    private $choreRepository;
    private $userChoreRepository;

    public function __construct()
    {
        parent::__construct();
        $this->userRepository = new UserRepository();
        $this->choreRepository = new ChoreRepository();
        $this->userChoreRepository = new UserChoreRepository();
    }

    public function index()
    {
        $this->requireAuth();

        $userId = $_SESSION['user_id'];
        $user = $_SESSION['user'];

        // Načíst statistiky
        $currentUser = $this->userRepository->find($userId);
        
        // Počítání úkolů podle statusu
        $choreStats = $this->userChoreRepository->countByStatus($userId);
        $stats = [
            'total_points' => $currentUser->points,
            'in_progress_count' => $choreStats['in_progress'],
            'completed_count' => $choreStats['completed'],
            'rejected_count' => $choreStats['rejected']
        ];

        // Načíst aktuální úkoly
        $currentChores = $this->userChoreRepository->getUserChores($userId, 'in_progress');
        $currentChores = array_slice($currentChores, 0, 5);

        // Načíst žebříček
        $leaderboard = $this->userRepository->getLeaderboard(10);

        View::render('dashboard/index', [
            'title' => 'Dashboard',
            'user' => $user,
            'stats' => $stats,
            'currentChores' => $currentChores,
            'leaderboard' => $leaderboard
        ]);
    }
}