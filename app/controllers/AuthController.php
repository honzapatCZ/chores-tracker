<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\View;
use App\Core\Auth;

class AuthController extends Controller
{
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



    public function logout()
    {
        Auth::logout();
        View::addFlashMessage('success', 'Odhlášení úspěšné.');
        header('Location: /');
        exit;
    }
}