<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\View;

/**
 * HomeController
 *
 * Handles homepage and 404 error page rendering.
 * Redirects authenticated users to dashboard.
 */
class HomeController extends Controller
{
    /**
     * Display homepage
     *
     * Redirects to dashboard if user is logged in.
     * Otherwise renders homepage with project information.
     *
     * @return void
     */
    public function index()
    {
        if (isset($_SESSION['user_id'])) {
            header('Location: /dashboard');
            exit;
        }

        View::render('home/index', [
            'title' => 'Chores Tracker - Domů'
        ]);
    }

    /**
     * Display 404 Not Found page
     *
     * Sets HTTP 404 status code and renders error page.
     *
     * @return void
     */
    public function notFound()
    {
        header("HTTP/1.0 404 Not Found");
        View::render('404', [
            'title' => 'Stránka nenalezena'
        ]);
    }
}