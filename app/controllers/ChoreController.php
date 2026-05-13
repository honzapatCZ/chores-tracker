<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\View;
use App\Models\Chore;
use App\Repositories\ChoreRepository;
use App\Repositories\ChoreAssignmentRepository;
use App\Repositories\UserRepository;
use App\Repositories\CategoryRepository;

/**
 * Chore Controller - manages chore operations
 * 
 * Handles chore listing, creation, editing, deletion, and user chore assignments.
 * Uses Dependency Injection for repositories.
 * 
 * @package App\Controllers
 * @version 1.0
 */
class ChoreController extends Controller
{
    private ChoreRepository $choreRepository;
    private ChoreAssignmentRepository $choreAssignmentRepository;
    private UserRepository $userRepository;
    private CategoryRepository $categoryRepository;

    /**
     * Constructor with dependency injection.
     * 
     * @param ChoreRepository $choreRepository Repository for chore operations
     * @param ChoreAssignmentRepository $choreAssignmentRepository Repository for chore assignments
     * @param UserRepository $userRepository Repository for user operations
     * @param CategoryRepository $categoryRepository Repository for category operations
     */
    public function __construct(
        ChoreRepository $choreRepository,
        ChoreAssignmentRepository $choreAssignmentRepository,
        UserRepository $userRepository,
        CategoryRepository $categoryRepository
    ) {
        parent::__construct();
        $this->choreRepository = $choreRepository;
        $this->choreAssignmentRepository = $choreAssignmentRepository;
        $this->userRepository = $userRepository;
        $this->categoryRepository = $categoryRepository;
    }

    public function list()
    {
        $this->requireAuth();

        $search = $this->sanitize($_GET['search'] ?? '');
        $categoryId = (int) ($_GET['category'] ?? 0);
        $status = $this->sanitize($_GET['status'] ?? '');
        $showInactive = isset($_GET['inactive']) && $_GET['inactive'] == '1' && \App\Core\Auth::isManager();

        // Use Builder Pattern for filters
        $filters = \App\Builders\ChoreFilterBuilder::create()
            ->withSearch($search)
            ->withCategory($categoryId)
            ->withInactive($showInactive)
            ->build();

        $chores = $this->choreRepository->getAll($filters);

        // Load categories for filter
        $categories = $this->categoryRepository->getAll();

        // Load active assignments for the current user (to show Take/Complete buttons)
        $choreIds = array_map(function ($chore) {
            return $chore->id;
        }, $chores);
        
        // Nahrazení getActiveAssignmentsForUser
        $userActiveAssignments = [];
        if (!empty($choreIds)) {
            $userActiveAssignments = $this->choreAssignmentRepository->getAll([
                'user_id' => $_SESSION['user_id'],
                'status' => 'in_progress',
                'chore_id' => $choreIds
            ]);
        }
        $userActiveChoreIds = array_map(function ($assignment) {
            return $assignment->chore_id;
        }, $userActiveAssignments);

        // Load statistics for the bottom section - business logic in controller
        $statsData = $this->calculateChoreListStats($showInactive);

        View::render('chores/list', [
            'title' => 'Seznam úkolů',
            'chores' => $chores,
            'categories' => $categories,
            'filters' => [
                'search' => $search,
                'category' => $categoryId,
                'status' => $status,
                'inactive' => $showInactive
            ],
            'userActiveChoreIds' => $userActiveChoreIds,
            'totalChores' => $statsData['total_chores'],
            'availableChores' => $statsData['available_chores'],
            'avgPoints' => $statsData['avg_points'],
            'totalCategories' => $statsData['total_categories']
        ]);
    }

    public function myChores()
    {
        $this->requireAuth();

        $userId = $_SESSION['user_id'];
        $status = $this->sanitize($_GET['status'] ?? '');

        $chores = $this->choreAssignmentRepository->getAll([
    'user_id' => $userId,
    'status' => $status ?: null
]);

        // Fetch user points
        $user = $this->userRepository->find($userId);
        $totalPoints = $user->points ?? 0;

        // Calculate stats for the view
        $allChoreAssignments = $this->choreAssignmentRepository->getAll(['user_id' => $userId]); // All chores to calculate properly
        $stats = [
            'in_progress' => 0,
            'completed' => 0,
            'total' => count($allChoreAssignments)
        ];

        $potentialPoints = 0;
        foreach ($allChoreAssignments as $chore) {
            // getChoreAssignments now returns ChoreAssignment models
            if ($chore->status === 'in_progress') {
                $stats['in_progress']++;
                $potentialPoints += $chore->points;
            } elseif ($chore->status === 'completed') {
                $stats['completed']++;
            }
        }

        View::render('chores/my', [
            'title' => 'Moje úkoly',
            'chores' => $chores,
            'status' => $status,
            'stats' => $stats,
            'totalPoints' => $totalPoints,
            'potentialPoints' => $potentialPoints
        ]);
    }

    public function show($params)
    {
        $this->requireAuth();

        $choreId = $params['id'];
        $userId = $_SESSION['user_id'];

        // Load chore
        $chore = $this->choreRepository->find($choreId);

        if (!$chore || (!$chore->is_active && !\App\Core\Auth::isManager())) {
            View::addFlashMessage('danger', 'Úkol nenalezen.');
            header('Location: /chores');
            exit;
        }

        // Check assignment (only active)
        $assignments = $this->choreAssignmentRepository->getAll([
    'chore_id' => $choreId,
    'user_id' => $userId,
    'status' => 'in_progress'
]);
$assigned = !empty($assignments) ? $assignments[0] : null;

        // Load activity (history and in progress)
        $activity = $this->choreAssignmentRepository->getAll(['chore_id' => $choreId]);

        // Load statistics - business logic in controller
        $stats = $this->calculateChoreStats($choreId);

        // Load similar chores (by category)
        $similar_chores = $this->choreRepository->getAll(['category_id' => $chore->category_id, 'limit' => 3]);
        // Filter out current chore
        $similar_chores = array_filter($similar_chores, function ($c) use ($choreId) {
            return $c->id != $choreId;
        });

        View::render('chores/show', [
            'title' => $chore->title,
            'chore' => $chore,
            'assigned' => $assigned,
            'activity' => $activity,
            'stats' => $stats,
            'similar_chores' => $similar_chores
        ]);
    }

    public function complete($params)
    {
        $this->requireAuth();

        if (!$this->validateCsrfToken()) {
            View::addFlashMessage('danger', 'Neplatný CSRF token.');
            header('Location: /chores/' . $params['id']);
            exit;
        }

        $choreId = $params['id'];
        $userId = $_SESSION['user_id'];

        // fetch assignment
        $assignments = $this->choreAssignmentRepository->getAll([
            'chore_id' => $choreId,
            'user_id' => $userId,
            'status' => 'in_progress'
        ]);
        $choreAssignment = !empty($assignments) ? $assignments[0] : null;

        // not assigned, try to assign - business logic in controller
        if (!$choreAssignment) {
            $assignmentId = $this->assignChoreToUser($userId, $choreId);
            $choreAssignment = $this->choreAssignmentRepository->find($assignmentId);
        }

        if (!$choreAssignment) {
            View::addFlashMessage('danger', 'Nelze dokončit tento úkol.');
            header('Location: /chores/' . $choreId);
            exit;
        }

        // Use State Pattern through model
        if ($choreAssignment->complete()) {
            // Update points in session (for immediate UI update)
            $_SESSION['user']['points'] += $choreAssignment->getPoints();
            View::addFlashMessage('success', "Úkol dokončen! Získali jste {$choreAssignment->getPoints()} bodů.");
        } else {
            View::addFlashMessage('danger', 'Tento úkol nelze v aktuálním stavu dokončit.');
        }

        header('Location: /chores/' . $choreId);
        exit;
    }

    public function reject($params)
    {
        $this->requireAuth();

        if (!$this->validateCsrfToken()) {
            View::addFlashMessage('danger', 'Neplatný CSRF token.');
            header('Location: /chores/' . $params['id']);
            exit;
        }

        $choreId = $params['id'];
        $userId = $_SESSION['user_id'];

        $assignments = $this->choreAssignmentRepository->getAll([
    'chore_id' => $choreId,
    'user_id' => $userId,
    'status' => 'in_progress'
]);
$choreAssignment = !empty($assignments) ? $assignments[0] : null;

        if (!$choreAssignment) {
            View::addFlashMessage('danger', 'Tento úkol nemáte přiřazen.');
            header('Location: /chores/' . $choreId);
            exit;
        }

        if ($choreAssignment && $choreAssignment->reject()) {
            View::addFlashMessage('warning', 'Úkol byl odmítnut.');
        } else {
            View::addFlashMessage('danger', 'Úkol se nepodařilo odmítnout.');
        }

        header('Location: /chores/' . $choreId);
        exit;
    }

    public function createPage()
    {
        $this->requireRole('manager');

        $categories = $this->categoryRepository->getAll();

        View::render('chores/create', [
            'title' => 'Vytvořit nový úkol',
            'categories' => $categories
        ]);
    }

    public function create()
    {
        $this->requireRole('manager');

        if (!$this->validateCsrfToken()) {
            View::addFlashMessage('danger', 'Neplatný CSRF token.');
            header('Location: /chores/create');
            exit;
        }

        $categoryId = $this->categoryRepository->findOrCreateByName($_POST['new_category'] ?? '') ?: (int)($_POST['category_id'] ?? 0);
        $data = [
            'title' => $this->sanitize($_POST['title'] ?? ''),
            'description' => $_POST['description'] ?? '', // wysiwyg
            'points' => intval($_POST['points'] ?? 10),
            'category_id' => $categoryId ?: null,
            'frequency' => $this->sanitize($_POST['frequency'] ?? 'once'),
            'estimated_time' => intval($_POST['estimated_time'] ?? 30),
            'created_by' => $_SESSION['user_id']
        ];

        // validation
        if (empty($data['title'])) {
            View::addFlashMessage('danger', 'Název úkolu je povinný.');
            header('Location: /chores/create');
            exit;
        }

        $chore = new Chore($data);
        $choreId = $this->choreRepository->create($chore);

        if ($choreId) {
            View::addFlashMessage('success', 'Úkol byl úspěšně vytvořen.');
            header('Location: /chores/' . $choreId);
            exit;
        } else {
            View::addFlashMessage('danger', 'Nepodařilo se vytvořit úkol.');
            header('Location: /chores/create');
            exit;
        }
    }

    public function take($params)
    {
        $this->requireAuth();

        if (!$this->validateCsrfToken()) {
            View::addFlashMessage('danger', 'Neplatný CSRF token.');
            header('Location: /chores/' . $params['id']);
            exit;
        }

        $choreId = $params['id'];
        $userId = $_SESSION['user_id'];

        $chore = $this->choreRepository->find($choreId);

        if (!$chore || !$chore->is_active) {
            View::addFlashMessage('danger', 'Úkol neexistuje nebo není aktivní.');
            header('Location: /chores');
            exit;
        }

        // Check if already assigned
        $existingAssignments = $this->choreAssignmentRepository->getAll([
            'chore_id' => $choreId,
            'user_id' => $userId,
            'status' => 'in_progress'
        ]);
        $existing = !empty($existingAssignments) ? $existingAssignments[0] : null;
        if ($existing) {
            View::addFlashMessage('warning', 'Tento úkol již máte rozpracovaný.');
            header('Location: /chores/' . $choreId);
            exit;
        }

        // Assign to self - business logic in controller
        // in_progress = working on it
        $assignmentId = $this->assignChoreToUser($userId, $choreId);

        if ($assignmentId) {
            View::addFlashMessage('success', 'Úkol byl úspěšně přijat.');
        } else {
            View::addFlashMessage('danger', 'Nepodařilo se přijmout úkol.');
        }

        header('Location: /chores/' . $choreId);
        exit;
    }


    public function editPage($params)
    {
        $this->requireRole('manager');

        $choreId = $params['id'];
        $chore = $this->choreRepository->find($choreId);

        if (!$chore) {
            View::addFlashMessage('danger', 'Úkol nenalezen.');
            header('Location: /chores');
            exit;
        }

        $categories = $this->categoryRepository->getAll();

        View::render('chores/edit', [
            'title' => 'Upravit úkol',
            'chore' => $chore,
            'categories' => $categories
        ]);
    }

    public function update($params)
    {
        $this->requireRole('manager');

        if (!$this->validateCsrfToken()) {
            View::addFlashMessage('danger', 'Neplatný CSRF token.');
            header('Location: /chores/' . $params['id'] . '/edit');
            exit;
        }

        $choreId = $params['id'];
        $categoryId = $this->categoryRepository->findOrCreateByName($_POST['new_category'] ?? '') ?: (int)($_POST['category_id'] ?? 0);
        $data = [
            'title' => $this->sanitize($_POST['title'] ?? ''),
            'description' => $_POST['description'] ?? '',
            'points' => intval($_POST['points'] ?? 10),
            'category_id' => $categoryId ?: null,
            'frequency' => $this->sanitize($_POST['frequency'] ?? 'once'),
            'estimated_time' => intval($_POST['estimated_time'] ?? 30),
            'is_active' => isset($_POST['is_active']) ? 1 : 0
        ];

        if (empty($data['title'])) {
            View::addFlashMessage('danger', 'Název úkolu je povinný.');
            header('Location: /chores/' . $choreId . '/edit');
            exit;
        }
        $chore = $this->choreRepository->find($choreId);
        if (!$chore) {
            View::addFlashMessage('danger', 'Úkol nenalezen.');
            header('Location: /chores');
            exit;
        }

        $chore->setTitle($data['title']);
        $chore->setDescription($data['description']);
        $chore->setPoints($data['points']);
        $chore->setCategoryId($data['category_id']);
        $chore->setFrequency($data['frequency']);
        $chore->setEstimatedTime($data['estimated_time']);
        $chore->setIsActive($data['is_active']);
        $this->choreRepository->update($chore);

        View::addFlashMessage('success', 'Úkol byl úspěšně aktualizován.');
        header('Location: /chores/' . $choreId);
        exit;
    }
    public function delete($params)
    {
        $this->requireRole('manager');

        if (!$this->validateCsrfToken()) {
            View::addFlashMessage('danger', 'Neplatný CSRF token.');
            header('Location: /chores/' . $params['id'] . '/edit');
            exit;
        }

        $choreId = $params['id'];

        // Check if it exists
        $chore = $this->choreRepository->find($choreId);
        if (!$chore) {
            View::addFlashMessage('danger', 'Úkol nenalezen.');
            header('Location: /chores');
            exit;
        }

        $this->choreRepository->delete($choreId);

        View::addFlashMessage('success', 'Úkol byl úspěšně smazán.');
        header('Location: /chores');
        exit;
    }

    public function toggleActive($params)
    {
        $this->requireRole('manager');

        if (!$this->validateCsrfToken()) {
            View::addFlashMessage('danger', 'Neplatný CSRF token.');
            header('Location: /chores/' . $params['id']);
            exit;
        }

        $choreId = $params['id'];
        $chore = $this->choreRepository->find($choreId);

        if (!$chore) {
            View::addFlashMessage('danger', 'Úkol nenalezen.');
            header('Location: /chores');
            exit;
        }

        $newStatus = $chore->is_active ? 0 : 1;
        $chore->setIsActive($newStatus);
        $this->choreRepository->update($chore);

        $message = $newStatus ? 'Úkol byl aktivován.' : 'Úkol byl deaktivován.';
        View::addFlashMessage('success', $message);
        header('Location: /chores/' . $choreId);
        exit;
    }

    private function getOrCreateCategory($existingId, $newCategoryName): ?int
    {
        $newCategoryName = trim($this->sanitize($newCategoryName));

        if (!empty($newCategoryName)) {
            return $this->categoryRepository->findOrCreateByName($newCategoryName);
        }

        return !empty($existingId) ? intval($existingId) : null;
    }

    /**
     * Calculate chore statistics - business logic moved from repository
     *
     * @param int $choreId
     * @return array<string, mixed>
     */
    private function calculateChoreStats(int $choreId): array
    {
        $allAssignments = $this->choreAssignmentRepository->getAll(['chore_id' => $choreId]);
        
        $stats = [
            'total_assignments' => 0,
            'completed_count' => 0,
            'in_progress_count' => 0,
            'rejected_count' => 0,
            'completion_rate' => 0,
            'avg_completion_time' => 0
        ];

        if (empty($allAssignments)) {
            return $stats;
        }

        $stats['total_assignments'] = count($allAssignments);
        
        $completedTimes = [];
        foreach ($allAssignments as $assignment) {
            switch ($assignment->status) {
                case 'completed':
                    $stats['completed_count']++;
                    if ($assignment->completed_at && $assignment->assigned_at) {
                        $completedTime = strtotime($assignment->completed_at) - strtotime($assignment->assigned_at);
                        if ($completedTime > 0) {
                            $completedTimes[] = $completedTime;
                        }
                    }
                    break;
                case 'in_progress':
                    $stats['in_progress_count']++;
                    break;
                case 'rejected':
                    $stats['rejected_count']++;
                    break;
            }
        }

        if ($stats['total_assignments'] > 0) {
            $stats['completion_rate'] = round(($stats['completed_count'] / $stats['total_assignments']) * 100, 1);
        }

        if (!empty($completedTimes)) {
            $stats['avg_completion_time'] = round(array_sum($completedTimes) / count($completedTimes) / 3600, 1); // in hours
        }

        return $stats;
    }

    /**
     * Calculate chore list statistics - business logic moved from repository
     *
     * @param bool $includeInactive
     * @return array<string, mixed>
     */
    private function calculateChoreListStats(bool $includeInactive = false): array
    {
        $filters = [];
        if (!$includeInactive) {
            $filters['is_active'] = 1;
        }
        
        $allChores = $this->choreRepository->getAll($filters);
        $allAssignments = $this->choreAssignmentRepository->getAll();
        
        $stats = [
            'total_chores' => count($allChores),
            'total_assignments' => count($allAssignments),
            'completed_assignments' => 0,
            'in_progress_assignments' => 0,
            'rejected_assignments' => 0,
            'total_points_awarded' => 0
        ];
        
        foreach ($allAssignments as $assignment) {
            switch ($assignment->status) {
                case 'completed':
                    $stats['completed_assignments']++;
                    // Find chore to get points
                    foreach ($allChores as $chore) {
                        if ($chore->id == $assignment->chore_id) {
                            $stats['total_points_awarded'] += $chore->points;
                            break;
                        }
                    }
                    break;
                case 'in_progress':
                    $stats['in_progress_assignments']++;
                    break;
                case 'rejected':
                    $stats['rejected_assignments']++;
                    break;
            }
        }
        
        return $stats;
    }

    /**
     * Assign chore to user - business logic moved from repository
     *
     * @param int $userId
     * @param int $choreId
     * @return int|null Assignment ID
     */
    private function assignChoreToUser(int $userId, int $choreId): ?int
    {
        $assignment = new \App\Models\ChoreAssignment([
            'user_id' => $userId,
            'chore_id' => $choreId,
            'status' => 'in_progress',
            'assigned_at' => date('Y-m-d H:i:s')
        ]);

        return $this->choreAssignmentRepository->create($assignment);
    }
}