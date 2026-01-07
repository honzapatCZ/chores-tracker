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

        $choreModel = new \App\Models\Chore();
        $chores = $choreModel->getAll([
            'search' => $search,
            'category' => $category,
        ]);

        // Načíst kategorie pro filtr
        $categories = $choreModel->getCategories();

        View::render('chores/list', [
            'title' => 'Seznam úkolů',
            'chores' => $chores,
            'categories' => $categories,
            'filters' => [
                'search' => $search,
                'category' => $category,
                'status' => $status
            ]
        ]);
    }

    public function myChores()
    {
        $this->requireAuth();

        $userId = $_SESSION['user_id'];
        $status = $this->sanitize($_GET['status'] ?? '');

        $choreModel = new \App\Models\Chore();
        $chores = $choreModel->getUserChores($userId, $status);

        View::render('chores/my', [
            'title' => 'Moje úkoly',
            'chores' => $chores,
            'status' => $status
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

        if (!$chore || !$chore['is_active']) {
            View::addFlashMessage('danger', 'Úkol nenalezen.');
            header('Location: /chores');
            exit;
        }

        // Kontrola přiřazení
        $assigned = $choreModel->getAssignment($choreId, $userId);

        // Načíst hodnocení
        $reviews = $choreModel->getCompletedAssignments($choreId);

        View::render('chores/show', [
            'title' => $chore['title'],
            'chore' => $chore,
            'assigned' => $assigned,
            'reviews' => $reviews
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

        // Find user assignment
        $assignment = $this->db->fetch("
            SELECT * FROM user_chores 
            WHERE chore_id = ? AND user_id = ? AND status IN ('pending', 'in_progress')
        ", [$choreId, $userId]);

        // If not assigned, try to assign and complete (convenience)
        if (!$assignment) {
            $assignmentId = $choreModel->assign($choreId, $userId, $userId);
            $assignment = $choreModel->getAssignmentById($assignmentId);
            // Re-fetch to be safe
        }

        if (!$assignment) {
            View::addFlashMessage('danger', 'Nelze dokončit tento úkol.');
            header('Location: /chores/' . $choreId);
            exit;
        }

        // Nahrání obrázku (optional)
        $proofImage = null;
        if (isset($_FILES['proof_image']) && $_FILES['proof_image']['error'] === UPLOAD_ERR_OK) {
            $uploadResult = $this->uploadFile($_FILES['proof_image']);
            if (isset($uploadResult['filename'])) {
                $proofImage = $uploadResult['filename'];
            }
        }

        $chore = $choreModel->find($choreId);

        // Complete immediately (Verified status)
        $choreModel->complete($assignment['id'], $proofImage, $this->sanitize($_POST['notes'] ?? ''));

        // Award Points
        $userModel = new \App\Models\User();
        $userModel->incrementPoints($userId, $chore['points']);
        $_SESSION['user']['points'] += $chore['points'];

        // Notifications removed as per request

        View::addFlashMessage('success', "Úkol dokončen! Získali jste {$chore['points']} bodů.");
        header('Location: /chores/my');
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

        // Check if already assigned
        $existing = $choreModel->getAssignment($choreId, $userId);
        if ($existing) {
            View::addFlashMessage('warning', 'Tento úkol již máte přiřazen.');
            header('Location: /chores/' . $choreId);
            exit;
        }

        // Assign to self
        // Status 'pending' now means 'in progress/taken'
        $assignmentId = $choreModel->assign($choreId, $userId, $userId);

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
}