<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\View;
use App\Core\Auth;

/**
 * AuthController
 *
 * Handles authentication operations including login, logout, and registration.
 * Extends base Controller for CSRF protection and input sanitization.
 */
class AuthController extends Controller
{
    /**
     * Display login page
     *
     * Redirects to dashboard if user is already logged in.
     * Renders login form with CSRF token.
     *
     * @return void
     */
    public function loginPage()
    {
        if (isset($_SESSION['user_id'])) {
            header('Location: /dashboard');
            exit;
        }

        View::render('auth/login', [
            'title' => 'Přihlášení'
        ]);
    }

    /**
     * Process login form submission
     *
     * Validates CSRF token, sanitizes input, and authenticates user.
     * On success, redirects to dashboard. On failure, shows error message.
     *
     * @return void
     */
    public function login()
    {
        if (!$this->validateCsrfToken()) {
            View::addFlashMessage('danger', 'Neplatný CSRF token.');
            header('Location: /login');
            exit;
        }

        $email = $this->sanitize($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($email) || empty($password)) {
            View::addFlashMessage('danger', 'Vyplňte všechna pole.');
            header('Location: /login');
            exit;
        }

        if (Auth::login($email, $password)) {
            View::addFlashMessage('success', 'Přihlášení úspěšné!');
            header('Location: /dashboard');
            exit;
        } else {
            View::addFlashMessage('danger', 'Neplatné přihlašovací údaje.');
            header('Location: /login');
            exit;
        }
    }


    /**
     * Process logout request
     *
     * Destroys user session and redirects to homepage.
     *
     * @return void
     */
    public function logout()
    {
        Auth::logout();
        View::addFlashMessage('success', 'Odhlášení úspěšné.');
        header('Location: /');
        exit;
    }
}