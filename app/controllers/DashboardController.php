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

        // Count chores by status - business logic in controller
        $choreStats = $this->countChoresByStatus($userId);
        $stats = [
            'total_points' => $currentUser->points,
            'in_progress_count' => $choreStats['in_progress'],
            'completed_count' => $choreStats['completed'],
            'rejected_count' => $choreStats['rejected']
        ];

        // Load current chores
        $currentChores = $this->choreAssignmentRepository->getAll([
            'user_id' => $userId,
            'status' => 'in_progress',
            'limit' => 5
        ]);

        // Load leaderboard
        $leaderboard = $this->userRepository->getAll([
            'order_by' => 'points DESC',
            'limit' => 10,
            'is_active' => 1
        ]);

        View::render('dashboard/index', [
            'title' => 'Dashboard',
            'user' => $user,
            'stats' => $stats,
            'currentChores' => $currentChores,
            'leaderboard' => $leaderboard
        ]);
    }

    /**
     * Count chores by status - business logic moved from repository
     *
     * @param int $userId
     * @return array<string, int>
     */
    private function countChoresByStatus(int $userId): array
    {
        $assignments = $this->choreAssignmentRepository->getAll(['user_id' => $userId]);
        
        $stats = [
            'in_progress' => 0,
            'completed' => 0,
            'rejected' => 0
        ];
        
        foreach ($assignments as $assignment) {
            switch ($assignment->status) {
                case 'in_progress':
                    $stats['in_progress']++;
                    break;
                case 'completed':
                    $stats['completed']++;
                    break;
                case 'rejected':
                    $stats['rejected']++;
                    break;
            }
        }
        
        return $stats;
    }
}