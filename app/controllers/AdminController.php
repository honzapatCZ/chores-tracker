<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\View;
use App\Models\User;
use App\Repositories\UserRepository;

/**
 * Admin Controller - manages admin operations
 * 
 * Handles user management, role changes, and system administration.
 * Uses Dependency Injection for repositories.
 * 
 * @package App\Controllers
 * @version 1.0
 */
class AdminController extends Controller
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

    public function users()
    {
        $this->requireRole('admin');

        $search = $this->sanitize($_GET['search'] ?? '');
        $role = $this->sanitize($_GET['role'] ?? '');
        $status = $this->sanitize($_GET['status'] ?? '');
        $page = intval($_GET['page'] ?? 1);
        $perPage = 10;

        // Simple manual filtering and pagination
        $filters = [];
        if ($role) {
            $filters['role'] = $role;
        }
        if ($status === 'active') {
            $filters['is_active'] = 1;
        } elseif ($status === 'inactive') {
            $filters['is_active'] = 0;
        }

        $allUsers = $this->userRepository->getAll($filters);

        // Apply search filter manually
        if ($search) {
            $allUsers = array_filter($allUsers, function ($u) use ($search) {
                return stripos($u->username, $search) !== false || stripos($u->email, $search) !== false;
            });
        }

        $totalUsers = count($allUsers);
        $totalPages = ceil($totalUsers / $perPage);
        $page = max(1, min($page, $totalPages ?: 1));
        $offset = ($page - 1) * $perPage;

        $pagedUsers = array_slice($allUsers, $offset, $perPage);

        // Stats for summary
        $activeCount = 0;
        $totalPoints = 0;
        foreach ($allUsers as $u) {
            if ($u->is_active)
                $activeCount++;
            $totalPoints += $u->points;
        }

        View::render('admin/users', [
            'title' => 'Správa uživatelů',
            'users' => $pagedUsers,
            'search' => $search,
            'role' => $role,
            'status' => $status,
            'current_page' => $page,
            'total_pages' => $totalPages,
            'total_users' => $totalUsers,
            'active_users' => $activeCount,
            'inactive_users' => $totalUsers - $activeCount,
            'total_points' => $totalPoints,
            'query_string' => "&search=$search&role=$role&status=$status"
        ]);
    }

    public function editUser($params)
    {
        $this->requireRole('admin');

        $userId = $params['id'];
        $user = $this->userRepository->find($userId);

        if (!$user) {
            View::addFlashMessage('danger', 'Uživatel nenalezen.');
            header('Location: /admin/users');
            exit;
        }

        $userStats = $this->userRepository->getProfileStats($userId);

        View::render('admin/edit_user', [
            'title' => 'Editovat uživatele',
            'user' => $user,
            'user_stats' => $userStats
        ]);
    }

    public function updateUser($params)
    {
        $this->requireRole('admin');

        if (!$this->validateCsrfToken()) {
            View::addFlashMessage('danger', 'Neplatný CSRF token.');
            header('Location: /admin/users/' . $params['id'] . '/edit');
            exit;
        }

        $userId = $params['id'];
        $data = [
            'email' => $this->sanitize($_POST['email'] ?? ''),
            'username' => $this->sanitize($_POST['username'] ?? ''),
            'role' => $this->sanitize($_POST['role'] ?? 'user'),
            'points' => intval($_POST['points'] ?? 0),
            'is_active' => isset($_POST['is_active']) ? 1 : 0
        ];

        // Kontrola duplicit (kromě aktuálního uživatele)
        // Check email
        $existingEmail = $this->userRepository->findByEmail($data['email']);
        if ($existingEmail && $existingEmail->id != $userId) {
            View::addFlashMessage('danger', 'Uživatel s tímto emailem již existuje.');
            header('Location: /admin/users/' . $userId . '/edit');
            exit;
        }

        // Check username
        $existingUsername = $this->userRepository->findByUsername($data['username']);
        if ($existingUsername && $existingUsername->id != $userId) {
            View::addFlashMessage('danger', 'Uživatel s tímto uživatelským jménem již existuje.');
            header('Location: /admin/users/' . $userId . '/edit');
            exit;
        }

        // Heslo
        if (!empty($_POST['password'])) {
            $data['password_hash'] = password_hash($_POST['password'], PASSWORD_BCRYPT);
        }

        // Apply changes to user model
        $user = $this->userRepository->find($userId);
        foreach ($data as $key => $value) {
            $setter = 'set' . str_replace('_', '', ucwords($key, '_'));
            if (method_exists($user, $setter)) {
                $user->$setter($value);
            }
        }
        $this->userRepository->update($user);

        View::addFlashMessage('success', 'Uživatel byl úspěšně aktualizován.');
        header('Location: /admin/users');
        exit;
    }

    public function createUser()
    {
        $this->requireRole('admin');

        if (!$this->validateCsrfToken()) {
            View::addFlashMessage('danger', 'Neplatný CSRF token.');
            header('Location: /admin/users');
            exit;
        }

        $data = [
            'username' => $this->sanitize($_POST['username'] ?? ''),
            'email' => $this->sanitize($_POST['email'] ?? ''),
            'password_hash' => password_hash($_POST['password'] ?? '', PASSWORD_BCRYPT),
            'role' => $this->sanitize($_POST['role'] ?? 'user'),
            'points' => intval($_POST['points'] ?? 0),
            'is_active' => isset($_POST['is_active']) ? 1 : 0
        ];

        // Check duplicates
        if ($this->userRepository->findByUsername($data['username'])) {
            View::addFlashMessage('danger', 'Uživatelské jméno již existuje.');
            header('Location: /admin/users');
            exit;
        }
        if ($this->userRepository->findByEmail($data['email'])) {
            View::addFlashMessage('danger', 'Email již existuje.');
            header('Location: /admin/users');
            exit;
        }

        $user = new User($data);
        $this->userRepository->create($user);
        View::addFlashMessage('success', 'Uživatel byl úspěšně vytvořen.');
        header('Location: /admin/users');
        exit;
    }

    public function toggleUserStatus($params)
    {
        $this->requireRole('admin');

        header('Content-Type: application/json');

        if (!$this->validateCsrfToken()) {
            echo json_encode(['success' => false, 'error' => 'Neplatný CSRF token.']);
            exit;
        }

        $userId = $params['id'];
        $isActive = $_POST['is_active'] === 'true' ? 1 : 0;

        $user = $this->userRepository->find($userId);
        $user->setActive($isActive);
        $this->userRepository->update($user);

        echo json_encode(['success' => true]);
        exit;
    }


    public function deleteUser($params)
    {
        $this->requireRole('admin');

        $userId = $params['id'];

        // Check if AJAX
        $isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest'
            || isset($_POST['csrf_token']); // The frontend fetch sends CSRF in FormData, making it look like a regular POST but JS expects JSON

        // For simplicity, let's look at what the frontend does. It uses fetch and expects JSON.

        if (!$this->validateCsrfToken()) {
            if ($isAjax) {
                header('Content-Type: application/json');
                echo json_encode(['success' => false, 'error' => 'Neplatný CSRF token.']);
                exit;
            }
            View::addFlashMessage('danger', 'Neplatný CSRF token.');
            header('Location: /admin/users');
            exit;
        }

        if ($userId == $_SESSION['user_id']) {
            if ($isAjax) {
                header('Content-Type: application/json');
                echo json_encode(['success' => false, 'error' => 'Nemůžete smazat svůj vlastní účet.']);
                exit;
            }
            View::addFlashMessage('danger', 'Nemůžete smazat svůj vlastní účet.');
            header('Location: /admin/users');
            exit;
        }

        $this->userRepository->delete($userId);

        if ($isAjax) {
            header('Content-Type: application/json');
            echo json_encode(['success' => true]);
            exit;
        }

        View::addFlashMessage('success', 'Uživatel byl úspěšně smazán.');
        header('Location: /admin/users');
        exit;
    }
}