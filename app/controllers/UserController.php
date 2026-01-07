<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\View;

class UserController extends Controller
{
    public function profile()
    {
        $this->requireAuth();

        $userId = $_SESSION['user_id'];

        // Načíst uživatele
        $userModel = new \App\Models\User();
        $user = $userModel->find($userId);

        // Načíst statistiky
        $stats = $userModel->getProfileStats($userId);

        // Načíst nedávné úspěchy
        $recentAchievements = $userModel->getRecentAchievements($userId);

        // Načíst oblíbené kategorie
        $favoriteCategories = $userModel->getFavoriteCategories($userId);

        View::render('user/profile', [
            'title' => 'Můj profil',
            'user' => $user,
            'stats' => $stats,
            'recentAchievements' => $recentAchievements,
            'favoriteCategories' => $favoriteCategories
        ]);
    }

    public function editProfile()
    {
        $this->requireAuth();

        if (!$this->validateCsrfToken()) {
            View::addFlashMessage('danger', 'Neplatný CSRF token.');
            header('Location: /profile');
            exit;
        }

        $userId = $_SESSION['user_id'];
        $data = [];

        // Aktualizace emailu
        if (!empty($_POST['email'])) {
            $email = $this->sanitize($_POST['email']);

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                View::addFlashMessage('danger', 'Zadejte platný email.');
                header('Location: /profile');
                exit;
            }

            // Kontrola duplicity
            $userModel = new \App\Models\User();
            // Kontrola duplicity
            $userModel = new \App\Models\User();
            $existingUser = $userModel->findByEmail($email);

            if ($existingUser && $existingUser['id'] != $userId) {
                View::addFlashMessage('danger', 'Tento email je již používán.');
                header('Location: /profile');
                exit;
            }

            $data['email'] = $email;
        }

        // Aktualizace uživatelského jména
        if (!empty($_POST['username'])) {
            $username = $this->sanitize($_POST['username']);

            if (strlen($username) < 3) {
                View::addFlashMessage('danger', 'Uživatelské jméno musí mít alespoň 3 znaky.');
                header('Location: /profile');
                exit;
            }

            // Kontrola duplicity

            $data['username'] = $username;
        }

        // Změna hesla
        if (!empty($_POST['current_password']) && !empty($_POST['new_password'])) {
            $currentPassword = $_POST['current_password'];
            $newPassword = $_POST['new_password'];

            // Načíst aktuální hash
            $userModel = new \App\Models\User();
            $user = $userModel->find($userId);

            if (!password_verify($currentPassword, $user['password_hash'])) {
                View::addFlashMessage('danger', 'Současné heslo je nesprávné.');
                header('Location: /profile');
                exit;
            }

            if (strlen($newPassword) < 6) {
                View::addFlashMessage('danger', 'Nové heslo musí mít alespoň 6 znaků.');
                header('Location: /profile');
                exit;
            }

            $data['password_hash'] = password_hash($newPassword, PASSWORD_BCRYPT);
        }

        // Nahrání profilového obrázku
        if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] === UPLOAD_ERR_OK) {
            $uploadResult = $this->uploadFile($_FILES['profile_image']);

            if (isset($uploadResult['filename'])) {
                // Smazat starý obrázek pokud existuje
                $userModel = new \App\Models\User();
                $oldUser = $userModel->find($userId);
                if ($oldUser['profile_image']) {
                    $oldPath = $this->config['upload_dir'] . '/' . $oldUser['profile_image'];
                    if (file_exists($oldPath)) {
                        unlink($oldPath);
                    }
                }

                $data['profile_image'] = $uploadResult['filename'];
            }
        }

        if (!empty($data)) {
            $userModel = new \App\Models\User();
            $userModel->update($userId, $data);

            // Aktualizovat session
            if (isset($data['username'])) {
                $_SESSION['user']['username'] = $data['username'];
            }
            if (isset($data['email'])) {
                $_SESSION['user']['email'] = $data['email'];
            }
            if (isset($data['profile_image'])) {
                $_SESSION['user']['profile_image'] = $data['profile_image'];
            }

            View::addFlashMessage('success', 'Profil byl úspěšně aktualizován.');
        }

        header('Location: /profile');
        exit;
    }

    public function manage()
    {
        $this->requireRole('manager');

        $search = $this->sanitize($_GET['search'] ?? '');
        $role = $this->sanitize($_GET['role'] ?? '');

        $userModel = new \App\Models\User();
        $users = $userModel->getAll([
            'role' => 'user',
            'search' => $search
        ]);

        // Načíst statistky pro manažera
        $stats = $userModel->getRoleStats('user');

        View::render('user/manage', [
            'title' => 'Správa uživatelů',
            'users' => $users,
            'stats' => $stats,
            'search' => $search,
            'role' => $role
        ]);
    }
}