<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\View;

class ChoreController extends Controller
{
    public function list()
    {
        $this->requireAuth();

        $search = $this->sanitize($_GET['search'] ?? '');
        $category = $this->sanitize($_GET['category'] ?? '');
        $status = $this->sanitize($_GET['status'] ?? '');
        $showInactive = isset($_GET['inactive']) && $_GET['inactive'] == '1' && \App\Core\Auth::isManager();

        $choreModel = new \App\Models\Chore();
        $chores = $choreModel->getAll([
            'search' => $search,
            'category' => $category,
            'include_inactive' => $showInactive
        ]);

        // Načíst kategorie pro filtr
        $categories = $choreModel->getCategories();

        // Načíst aktivní přiřazení pro aktuálního uživatele (pro zobrazení tlačítek Take/Complete)
        $choreIds = array_column($chores, 'id');
        $userActiveAssignments = $choreModel->getActiveAssignmentsForUser($_SESSION['user_id'], $choreIds);
        $userActiveChoreIds = array_column($userActiveAssignments, 'chore_id');

        // Načíst statistiky pro spodní část
        $statsData = $choreModel->getListStats(['include_inactive' => $showInactive]);

        View::render('chores/list', [
            'title' => 'Seznam úkolů',
            'chores' => $chores,
            'categories' => $categories,
            'filters' => [
                'search' => $search,
                'category' => $category,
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

        $choreModel = new \App\Models\Chore();
        $chores = $choreModel->getUserChores($userId, $status);

        // Fetch user points
        $userModel = new \App\Models\User();
        $user = $userModel->find($userId);
        $totalPoints = $user['points'] ?? 0;

        // Calculate stats for the view
        $allUserChores = $choreModel->getUserChores($userId); // All chores to calculate properly
        $stats = [
            'in_progress' => 0,
            'completed' => 0,
            'total' => count($allUserChores)
        ];

        $potentialPoints = 0;
        foreach ($allUserChores as $chore) {
            if ($chore['status'] === 'in_progress') {
                $stats['in_progress']++;
                $potentialPoints += $chore['points'];
            } elseif ($chore['status'] === 'completed') {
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

        // Načíst úkol
        // Načíst úkol
        $choreModel = new \App\Models\Chore();
        $chore = $choreModel->find($choreId);

        if (!$chore || (!$chore['is_active'] && !\App\Core\Auth::isManager())) {
            View::addFlashMessage('danger', 'Úkol nenalezen.');
            header('Location: /chores');
            exit;
        }

        // Kontrola přiřazení (pouze aktivní)
        $assigned = $choreModel->getAssignment($choreId, $userId, 'in_progress');

        // Načíst aktivitu (historie a probíhající)
        $activity = $choreModel->getChoreActivity($choreId);

        // Načíst statistiky
        $stats = $choreModel->getStats($choreId);

        // Načíst podobné úkoly (podle kategorie)
        $similar_chores = $choreModel->getAll(['category' => $chore['category'], 'limit' => 3]);
        // Odfiltrovat aktuální úkol
        $similar_chores = array_filter($similar_chores, function ($c) use ($choreId) {
            return $c['id'] != $choreId;
        });

        View::render('chores/show', [
            'title' => $chore['title'],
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

        $choreModel = new \App\Models\Chore();

        // Find active user assignment
        $assignment = $choreModel->getAssignment($choreId, $userId, 'in_progress');

        // If not assigned, try to assign and complete (convenience for the new flow)
        if (!$assignment) {
            $assignmentId = $choreModel->assign($choreId, $userId);
            $assignment = $choreModel->getAssignmentById($assignmentId);
        }

        if (!$assignment) {
            View::addFlashMessage('danger', 'Nelze dokončit tento úkol.');
            header('Location: /chores/' . $choreId);
            exit;
        }

        $chore = $choreModel->find($choreId);

        // Complete immediately (trust-based)
        $choreModel->complete($assignment['id']);

        // Award Points
        $userModel = new \App\Models\User();
        $userModel->incrementPoints($userId, $chore['points']);
        $_SESSION['user']['points'] += $chore['points'];

        View::addFlashMessage('success', "Úkol dokončen! Získali jste {$chore['points']} bodů.");
        header('Location: /chores/' . $choreId);
        exit;
    }

    public function createPage()
    {
        $this->requireRole('manager');

        $choreModel = new \App\Models\Chore();
        $categories = $choreModel->getCategories();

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

        $data = [
            'title' => $this->sanitize($_POST['title'] ?? ''),
            'description' => $_POST['description'] ?? '', // WYSIWYG obsah
            'points' => intval($_POST['points'] ?? 10),
            'category' => $this->sanitize($_POST['category'] ?? 'general'),
            'frequency' => $this->sanitize($_POST['frequency'] ?? 'once'),
            'estimated_time' => intval($_POST['estimated_time'] ?? 30),
            'created_by' => $_SESSION['user_id']
        ];

        // Validace
        if (empty($data['title'])) {
            View::addFlashMessage('danger', 'Název úkolu je povinný.');
            header('Location: /chores/create');
            exit;
        }

        $choreModel = new \App\Models\Chore();
        $choreId = $choreModel->create($data);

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

        $choreModel = new \App\Models\Chore();
        $chore = $choreModel->find($choreId);

        if (!$chore || !$chore['is_active']) {
            View::addFlashMessage('danger', 'Úkol neexistuje nebo není aktivní.');
            header('Location: /chores');
            exit;
        }

        // Check if already assigned (in progress)
        $existing = $choreModel->getAssignment($choreId, $userId, 'in_progress');
        if ($existing) {
            View::addFlashMessage('warning', 'Tento úkol již máte rozpracovaný.');
            header('Location: /chores/' . $choreId);
            exit;
        }

        // Assign to self
        // Status 'in_progress' means it is currently being worked on
        $assignmentId = $choreModel->assign($choreId, $userId);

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
        $choreModel = new \App\Models\Chore();
        $chore = $choreModel->find($choreId);

        if (!$chore) {
            View::addFlashMessage('danger', 'Úkol nenalezen.');
            header('Location: /chores');
            exit;
        }

        $categories = $choreModel->getCategories();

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
        $data = [
            'title' => $this->sanitize($_POST['title'] ?? ''),
            'description' => $_POST['description'] ?? '',
            'points' => intval($_POST['points'] ?? 10),
            'category' => $this->sanitize($_POST['category'] ?? 'general'),
            'frequency' => $this->sanitize($_POST['frequency'] ?? 'once'),
            'estimated_time' => intval($_POST['estimated_time'] ?? 30),
            'is_active' => isset($_POST['is_active']) ? 1 : 0
        ];

        if (empty($data['title'])) {
            View::addFlashMessage('danger', 'Název úkolu je povinný.');
            header('Location: /chores/' . $choreId . '/edit');
            exit;
        }

        $choreModel = new \App\Models\Chore();
        $choreModel->update($choreId, $data);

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

        $choreModel = new \App\Models\Chore();

        // Kontrola, zda úkol existuje
        $chore = $choreModel->find($choreId);
        if (!$chore) {
            View::addFlashMessage('danger', 'Úkol nenalezen.');
            header('Location: /chores');
            exit;
        }

        $choreModel->delete($choreId);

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
        $choreModel = new \App\Models\Chore();
        $chore = $choreModel->find($choreId);

        if (!$chore) {
            View::addFlashMessage('danger', 'Úkol nenalezen.');
            header('Location: /chores');
            exit;
        }

        $newStatus = $chore['is_active'] ? 0 : 1;
        $choreModel->update($choreId, ['is_active' => $newStatus]);

        $message = $newStatus ? 'Úkol byl aktivován.' : 'Úkol byl deaktivován.';
        View::addFlashMessage('success', $message);
        header('Location: /chores/' . $choreId);
        exit;
    }
}