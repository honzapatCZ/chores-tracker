<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Repositories\ChoreRepository;
use App\Repositories\UserRepository;
use App\Repositories\ChoreAssignmentRepository;

/**
 * API Controller - handles API endpoints
 * 
 * Provides RESTful API for chores, leaderboard, and other operations.
 * Uses Dependency Injection for repositories.
 * 
 * @package App\Controllers
 * @version 1.0
 */
class ApiController extends Controller
{
    private ChoreRepository $choreRepository;
    private UserRepository $userRepository;
    private ChoreAssignmentRepository $choreAssignmentRepository;

    /**
     * Constructor with dependency injection.
     * 
     * @param ChoreRepository $choreRepository Repository for chore operations
     * @param UserRepository $userRepository Repository for user operations
     * @param ChoreAssignmentRepository $choreAssignmentRepository Repository for chore assignments
     */
    public function __construct(
        ChoreRepository $choreRepository,
        UserRepository $userRepository,
        ChoreAssignmentRepository $choreAssignmentRepository
    ) {
        parent::__construct();
        $this->choreRepository = $choreRepository;
        $this->userRepository = $userRepository;
        $this->choreAssignmentRepository = $choreAssignmentRepository;
    }

    public function getChores()
    {
        $search = $this->sanitize($_GET['search'] ?? '');
        $category = $this->sanitize($_GET['category'] ?? '');
        $limit = min(intval($_GET['limit'] ?? 20), 100);
        $offset = intval($_GET['offset'] ?? 0);

        // Use Builder Pattern for filters
        $builder = \App\Builders\ChoreFilterBuilder::create()
            ->withSearch($search)
            ->withLimit($limit)
            ->withOffset($offset);

        if ($category) {
            $builder->withCategory((int) $category);
        }

        $filters = $builder->build();

        $chores = $this->choreRepository->getAll($filters);
        $choresArray = array_map(function($chore) {
            return $chore->toArray();
        }, $chores);

        $this->jsonResponse([
            'success' => true,
            'data' => $choresArray,
            'meta' => [
                'total' => count($chores),
                'limit' => $limit,
                'offset' => $offset
            ]
        ]);
    }

    public function getChore($params)
    {
        $choreId = $params['id'];

        $chore = $this->choreRepository->find($choreId);

        if ($chore && !$chore->is_active) {
            $chore = false;
        }

        if (!$chore) {
            $this->jsonResponse([
                'success' => false,
                'error' => 'Chore not found'
            ], 404);
            return;
        }

        $this->jsonResponse([
            'success' => true,
            'data' => $chore->toArray()
        ]);
    }

    public function getPublicStats()
    {
        $leaderboard = $this->userRepository->getLeaderboard(10);
        $leaderboardArray = array_map(function($user) {
            return $user->toArray();
        }, $leaderboard);

        // You could also add more aggregate stats here if needed,
        // but leaderboard is the main "public" stat requested.

        $this->jsonResponse([
            'success' => true,
            'data' => [
                'leaderboard' => $leaderboardArray
            ]
        ]);
    }

    public function notFound()
    {
        $this->jsonResponse([
            'success' => false,
            'error' => 'Not found'
        ], 404);
    }

    /**
     * POST /api/chores/{id}/take - Take a chore
     * 
     * Assigns a chore to the current user.
     * 
     * @param array<string, mixed> $params Route parameters
     * @return void JSON response
     */
    public function takeChore($params)
    {
        $this->requireAuth();

        $choreId = $params['id'];
        $userId = $_SESSION['user_id'];

        $chore = $this->choreRepository->find($choreId);

        if (!$chore || !$chore->is_active) {
            $this->jsonResponse([
                'success' => false,
                'error' => 'Chore not found or not active'
            ], 404);
            return;
        }

        // Check if already assigned
        $existing = $this->choreAssignmentRepository->getAssignment($choreId, $userId, 'in_progress');
        if ($existing) {
            $this->jsonResponse([
                'success' => false,
                'error' => 'Chore already assigned to you'
            ], 400);
            return;
        }

        // Assign to self
        $assignmentId = $this->choreAssignmentRepository->assign($userId, $choreId);

        if ($assignmentId) {
            $this->jsonResponse([
                'success' => true,
                'message' => 'Chore taken successfully',
                'data' => [
                    'assignment_id' => $assignmentId,
                    'chore_id' => $choreId,
                    'user_id' => $userId
                ]
            ]);
        } else {
            $this->jsonResponse([
                'success' => false,
                'error' => 'Failed to take chore'
            ], 500);
        }
    }

    /**
     * POST /api/chores/{id}/complete - Complete a chore
     * 
     * Marks a chore as completed and awards points to the user.
     * 
     * @param array<string, mixed> $params Route parameters
     * @return void JSON response
     */
    public function completeChore($params)
    {
        $this->requireAuth();

        $choreId = $params['id'];
        $userId = $_SESSION['user_id'];

        // Fetch assignment
        $choreAssignment = $this->choreAssignmentRepository->getAssignment($choreId, $userId, 'in_progress');

        // Not assigned, try to assign
        if (!$choreAssignment) {
            $assignmentId = $this->choreAssignmentRepository->assign($userId, $choreId);
            $choreAssignment = $this->choreAssignmentRepository->find($assignmentId);
        }

        if (!$choreAssignment) {
            $this->jsonResponse([
                'success' => false,
                'error' => 'Cannot complete this chore'
            ], 400);
            return;
        }

        // Use State Pattern through model
        if ($choreAssignment->complete()) {
            // Update points in session (for immediate UI update)
            $_SESSION['user']['points'] += $choreAssignment->points;
            
            $this->jsonResponse([
                'success' => true,
                'message' => 'Chore completed successfully',
                'data' => [
                    'points_earned' => $choreAssignment->points,
                    'total_points' => $_SESSION['user']['points']
                ]
            ]);
        } else {
            $this->jsonResponse([
                'success' => false,
                'error' => 'Cannot complete chore in current state'
            ], 400);
        }
    }

    /**
     * POST /api/chores/{id}/reject - Reject a chore
     * 
     * Marks a chore as rejected by the user.
     * 
     * @param array<string, mixed> $params Route parameters
     * @return void JSON response
     */
    public function rejectChore($params)
    {
        $this->requireAuth();

        $choreId = $params['id'];
        $userId = $_SESSION['user_id'];

        $choreAssignment = $this->choreAssignmentRepository->getAssignment($choreId, $userId, 'in_progress');

        if (!$choreAssignment) {
            $this->jsonResponse([
                'success' => false,
                'error' => 'Chore not assigned to you'
            ], 404);
            return;
        }

        if ($choreAssignment->reject()) {
            $this->jsonResponse([
                'success' => true,
                'message' => 'Chore rejected successfully'
            ]);
        } else {
            $this->jsonResponse([
                'success' => false,
                'error' => 'Failed to reject chore'
            ], 500);
        }
    }
}