<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\View;

class AdminController extends Controller
{

    public function users()
    {
        $this->requireRole('admin');

        $search = $this->sanitize($_GET['search'] ?? '');
        $role = $this->sanitize($_GET['role'] ?? '');

        $userModel = new \App\Models\User();
        $users = $userModel->getAll([
            'search' => $search,
            'role' => $role
        ]);

        View::render('admin/users', [
            'title' => 'Správa uživatelů',
            'users' => $users,
            'search' => $search,
            'role' => $role
        ]);
    }

    public function editUser($params)
    {
        $this->requireRole('admin');

        $userId = $params['id'];
        $userModel = new \App\Models\User();
        $user = $userModel->find($userId);

        if (!$user) {
            View::addFlashMessage('danger', 'Uživatel nenalezen.');
            header('Location: /admin/users');
            exit;
        }

        View::render('admin/edit_user', [
            'title' => 'Editovat uživatele',
            'user' => $user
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
        $userModel = new \App\Models\User();

        // Check email
        $existingEmail = $userModel->findByEmail($data['email']);
        if ($existingEmail && $existingEmail['id'] != $userId) {
            View::addFlashMessage('danger', 'Uživatel s tímto emailem již existuje.');
            header('Location: /admin/users/' . $userId . '/edit');
            exit;
        }

        // Check username
        $existingUsername = $userModel->findByUsername($data['username']);
        if ($existingUsername && $existingUsername['id'] != $userId) {
            View::addFlashMessage('danger', 'Uživatel s tímto uživatelským jménem již existuje.');
            header('Location: /admin/users/' . $userId . '/edit');
            exit;
        }



        // Heslo
        if (!empty($_POST['password'])) {
            $data['password_hash'] = password_hash($_POST['password'], PASSWORD_BCRYPT);
        }

        $userModel->update($userId, $data);

        View::addFlashMessage('success', 'Uživatel byl úspěšně aktualizován.');
        header('Location: /admin/users');
        exit;
    }

    public function deleteUser($params)
    {
        $this->requireRole('admin');

        if (!$this->validateCsrfToken()) {
            View::addFlashMessage('danger', 'Neplatný CSRF token.');
            header('Location: /admin/users');
            exit;
        }

        $userId = $params['id'];

        // Nelze smazat sám sebe
        if ($userId == $_SESSION['user_id']) {
            View::addFlashMessage('danger', 'Nemůžete smazat svůj vlastní účet.');
            header('Location: /admin/users');
            exit;
        }

        $userModel = new \App\Models\User();
        $userModel->delete($userId);

        View::addFlashMessage('success', 'Uživatel byl úspěšně smazán.');
        header('Location: /admin/users');
        exit;
    }
}