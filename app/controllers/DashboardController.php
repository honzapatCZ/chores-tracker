<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\View;
use App\Repositories\UserRepository;
use App\Repositories\ChoreRepository;
use App\Repositories\ChoreAssignmentRepository;

class DashboardController extends Controller
{
    private $userRepository;
    private $choreRepository;
    private $choreAssignmentRepository;

    public function __construct()
    {
        parent::__construct();
        $this->userRepository = new UserRepository();
        $this->choreRepository = new ChoreRepository();
        $this->choreAssignmentRepository = new ChoreAssignmentRepository();
    }

    public function index()
    {
        $this->requireAuth();

        $userId = $_SESSION['user_id'];
        $user = $_SESSION['user'];

        // Load statistics
        $currentUser = $this->userRepository->find($userId);

        // Count chores by status
        $choreStats = $this->choreAssignmentRepository->countByStatus($userId);
        $stats = [
            'total_points' => $currentUser->points,
            'in_progress_count' => $choreStats['in_progress'],
            'completed_count' => $choreStats['completed'],
            'rejected_count' => $choreStats['rejected']
        ];

        // Load current chores
        $currentChores = $this->choreAssignmentRepository->getChoreAssignments($userId, 'in_progress');
        $currentChores = array_slice($currentChores, 0, 5);

        // Load leaderboard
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