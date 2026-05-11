<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\View;
use App\Models\Chore;
use App\Repositories\ChoreRepository;
use App\Repositories\UserChoreRepository;
use App\Repositories\UserRepository;
use App\Repositories\CategoryRepository;

class ChoreController extends Controller
{
    private $choreRepository;
    private $userChoreRepository;
    private $userRepository;
    private $categoryRepository;

    public function __construct()
    {
        parent::__construct();
        $this->choreRepository = new ChoreRepository();
        $this->userChoreRepository = new UserChoreRepository();
        $this->userRepository = new UserRepository();
        $this->categoryRepository = new CategoryRepository();
    }

    public function list()
    {
        $this->requireAuth();

        $search = $this->sanitize($_GET['search'] ?? '');
        $categoryId = (int)($_GET['category'] ?? 0);
        $status = $this->sanitize($_GET['status'] ?? '');
        $showInactive = isset($_GET['inactive']) && $_GET['inactive'] == '1' && \App\Core\Auth::isManager();

        $chores = $this->choreRepository->getAll();
        
        // Filtrování
        if ($search) {
            $chores = $this->choreRepository->search($search);
        }
        
        if ($categoryId > 0) {
            $chores = $this->choreRepository->getByCategory($categoryId);
        }

        // Načíst kategorie pro filtr
        $categories = $this->categoryRepository->getAll();

        // Načíst aktivní přiřazení pro aktuálního uživatele (pro zobrazení tlačítek Take/Complete)
        $choreIds = array_map(function($chore) { return $chore->id; }, $chores);
        $userActiveAssignments = $this->choreRepository->getActiveAssignmentsForUser($_SESSION['user_id'], $choreIds);
        $userActiveChoreIds = array_column($userActiveAssignments, 'chore_id');

        // Načíst statistiky pro spodní část
        $statsData = $this->choreRepository->getStatistics(['include_inactive' => $showInactive]);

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

        $chores = $this->choreRepository->getUserChores($userId, $status);

        // Fetch user points
        $user = $this->userRepository->find($userId);
        $totalPoints = $user->points ?? 0;

        // Calculate stats for the view
        $allUserChores = $this->choreRepository->getUserChores($userId); // All chores to calculate properly
        $stats = [
            'in_progress' => 0,
            'completed' => 0,
            'total' => count($allUserChores)
        ];

        $potentialPoints = 0;
        foreach ($allUserChores as $chore) {
            // getUserChores now returns UserChore models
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

        // Načíst úkol
        $chore = $this->choreRepository->find($choreId);

        if (!$chore || (!$chore->is_active && !\App\Core\Auth::isManager())) {
            View::addFlashMessage('danger', 'Úkol nenalezen.');
            header('Location: /chores');
            exit;
        }

        // Kontrola přiřazení (pouze aktivní)
        $assigned = $this->choreRepository->getAssignment($choreId, $userId, 'in_progress');

        // Načíst aktivitu (historie a probíhající)
        $activity = $this->choreRepository->getChoreActivity($choreId);

        // Načíst statistiky
        $stats = $this->choreRepository->getStats($choreId);

        // Načíst podobné úkoly (podle kategorie)
        $similar_chores = $this->choreRepository->getAll(['category_id' => $chore->category_id, 'limit' => 3]);
        // Odfiltrovat aktuální úkol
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
        $assignmentData = $this->choreRepository->getAssignment($choreId, $userId, 'in_progress');

        // neni prirazeno, zkusim priradit
        if (!$assignmentData) {
            $assignmentId = $this->userChoreRepository->assign($userId, $choreId);
            $userChore = $this->userChoreRepository->find($assignmentId);
        } else {
            $userChore = $this->userChoreRepository->find($assignmentData['id']);
        }

        if (!$userChore) {
            View::addFlashMessage('danger', 'Nelze dokončit tento úkol.');
            header('Location: /chores/' . $choreId);
            exit;
        }

        // Použití State Patternu skrze model
        if ($userChore->complete()) {
            // Aktualizace bodů v session (pro okamžité zobrazení v UI)
            $_SESSION['user']['points'] += $userChore->points;
            View::addFlashMessage('success', "Úkol dokončen! Získali jste {$userChore->points} bodů.");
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

        $assignmentData = $this->choreRepository->getAssignment($choreId, $userId, 'in_progress');

        if (!$assignmentData) {
            View::addFlashMessage('danger', 'Tento úkol nemáte přiřazen.');
            header('Location: /chores/' . $choreId);
            exit;
        }

        $userChore = $this->userChoreRepository->find($assignmentData['id']);

        if ($userChore && $userChore->reject()) {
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

        $categoryId = $_POST['category_id'] ?? '';
        $data = [
            'title' => $this->sanitize($_POST['title'] ?? ''),
            'description' => $_POST['description'] ?? '', // wysiwyg
            'points' => intval($_POST['points'] ?? 10),
            'category_id' => $categoryId !== '' ? intval($categoryId) : null,
            'frequency' => $this->sanitize($_POST['frequency'] ?? 'once'),
            'estimated_time' => intval($_POST['estimated_time'] ?? 30),
            'created_by' => $_SESSION['user_id']
        ];

        // validace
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

        // cekuj jestli uz ma
        $existing = $this->choreRepository->getAssignment($choreId, $userId, 'in_progress');
        if ($existing) {
            View::addFlashMessage('warning', 'Tento úkol již máte rozpracovaný.');
            header('Location: /chores/' . $choreId);
            exit;
        }

        // prirad sobe
        // in_progress = dila na tom
        $assignmentId = $this->userChoreRepository->assign($userId, $choreId);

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
        $data = [
            'title' => $this->sanitize($_POST['title'] ?? ''),
            'description' => $_POST['description'] ?? '',
            'points' => intval($_POST['points'] ?? 10),
            'category_id' => intval($_POST['category_id'] ?? null),
            'frequency' => $this->sanitize($_POST['frequency'] ?? 'once'),
            'estimated_time' => intval($_POST['estimated_time'] ?? 30),
            'is_active' => isset($_POST['is_active']) ? 1 : 0
        ];

        if (empty($data['title'])) {
            View::addFlashMessage('danger', 'Název úkolu je povinný.');
            header('Location: /chores/' . $choreId . '/edit');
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

        // existuje vubec?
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
        $this->choreRepository->update($choreId, ['is_active' => $newStatus]);

        $message = $newStatus ? 'Úkol byl aktivován.' : 'Úkol byl deaktivován.';
        View::addFlashMessage('success', $message);
        header('Location: /chores/' . $choreId);
        exit;
    }
}