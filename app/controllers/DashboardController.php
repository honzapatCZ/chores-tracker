<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\View;
use App\Repositories\UserRepository;
use App\Repositories\ChoreRepository;
use App\Repositories\ChoreAssignmentRepository;

/**
 * Dashboard Controller - manages dashboard operations
 * 
 * Handles dashboard display with statistics and recent activities.
 * Uses Dependency Injection for repositories.
 * 
 * @package App\Controllers
 * @version 1.0
 */
class DashboardController extends Controller
{
    private UserRepository $userRepository;
    private ChoreRepository $choreRepository;
    private ChoreAssignmentRepository $choreAssignmentRepository;

    /**
     * Constructor with dependency injection.
     * 
     * @param UserRepository $userRepository Repository for user operations
     * @param ChoreRepository $choreRepository Repository for chore operations
     * @param ChoreAssignmentRepository $choreAssignmentRepository Repository for chore assignments
     */
    public function __construct(
        UserRepository $userRepository,
        ChoreRepository $choreRepository,
        ChoreAssignmentRepository $choreAssignmentRepository
    ) {
        parent::__construct();
        $this->userRepository = $userRepository;
        $this->choreRepository = $choreRepository;
        $this->choreAssignmentRepository = $choreAssignmentRepository;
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