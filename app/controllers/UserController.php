<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\View;
use App\Repositories\UserRepository;
use App\Repositories\ChoreAssignmentRepository;

/**
 * User Controller - manages user profile and settings
 * 
 * Handles user profile viewing, editing, and avatar management.
 * Uses Dependency Injection for repositories.
 * 
 * @package App\Controllers
 * @version 1.0
 */
class UserController extends Controller
{
    private UserRepository $userRepository;
    private ChoreAssignmentRepository $choreAssignmentRepository;

    /**
     * Constructor with dependency injection.
     * 
     * @param UserRepository $userRepository Repository for user operations
     * @param ChoreAssignmentRepository $choreAssignmentRepository Repository for chore assignments
     */
    public function __construct(
        UserRepository $userRepository,
        ChoreAssignmentRepository $choreAssignmentRepository
    ) {
        parent::__construct();
        $this->userRepository = $userRepository;
        $this->choreAssignmentRepository = $choreAssignmentRepository;
    }

    public function profile()
    {
        $this->requireAuth();

        $userId = $_SESSION['user_id'];

        // Load user
        $user = $this->userRepository->find($userId);

        // Load statistics
        $stats = $this->choreAssignmentRepository->getProfileStats($userId);

        // Load recent achievements
        $recentAchievements = $this->choreAssignmentRepository->getRecentAchievements($userId);

        // Load favorite categories
        $favoriteCategories = $this->choreAssignmentRepository->getFavoriteCategories($userId);

        // Get user rank in leaderboard
        $leaderboard = $this->userRepository->getLeaderboard();
        $rank = 0;
        foreach ($leaderboard as $index => $row) {
            if ($row->id == $userId) {
                $rank = $index + 1;
                break;
            }
        }

        View::render('user/profile', [
            'title' => 'Můj profil',
            'user' => $user,
            'stats' => $stats,
            'recentAchievements' => $recentAchievements,
            'favoriteCategories' => $favoriteCategories,
            'rank' => $rank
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

        // Update email
        if (!empty($_POST['email'])) {
            $email = $this->sanitize($_POST['email']);

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                View::addFlashMessage('danger', 'Zadejte platný email.');
                header('Location: /profile');
                exit;
            }

            // Check for duplicates
            $existingUser = $this->userRepository->findByEmail($email);

            if ($existingUser && $existingUser->id != $userId) {
                View::addFlashMessage('danger', 'Tento email je již používán.');
                header('Location: /profile');
                exit;
            }

            $data['email'] = $email;
        }

        // Update username
        if (!empty($_POST['username'])) {
            $username = $this->sanitize($_POST['username']);

            if (strlen($username) < 3) {
                View::addFlashMessage('danger', 'Uživatelské jméno musí mít alespoň 3 znaky.');
                header('Location: /profile');
                exit;
            }

            $data['username'] = $username;
        }

        // Change password
        if (!empty($_POST['current_password']) && !empty($_POST['new_password'])) {
            $currentPassword = $_POST['current_password'];
            $newPassword = $_POST['new_password'];

            // Load current hash
            $user = $this->userRepository->find($userId);

            if (!password_verify($currentPassword, $user->password_hash)) {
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

        // Upload profile image
        if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] === UPLOAD_ERR_OK) {
            $uploadResult = $this->uploadFile($_FILES['profile_image']);

            if (isset($uploadResult['filename'])) {
                // Delete old image if exists
                $user = $this->userRepository->find($userId);
                if ($user->profile_image) {
                    $oldPath = $this->config['upload_dir'] . '/' . $user->profile_image;
                    if (file_exists($oldPath)) {
                        unlink($oldPath);
                    }
                }

                $data['profile_image'] = $uploadResult['filename'];
            }
        }

        if (!empty($data)) {
            // Apply changes to user model
            $user = $this->userRepository->find($userId);
            foreach ($data as $key => $value) {
                $setter = 'set' . str_replace('_', '', ucwords($key, '_'));
                if (method_exists($user, $setter)) {
                    $user->$setter($value);
                }
            }
            $this->userRepository->update($user);

            // Update session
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

}