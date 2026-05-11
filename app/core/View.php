<?php
namespace App\Core;

use Twig\Loader\FilesystemLoader;
use Twig\Environment;
use Twig\TwigFunction;

class View
{
    private static $twig = null;

    public static function render($template, $data = [])
    {
        if (self::$twig === null) {
            self::initTwig();
        }

        // globaly variables
        $data['currentUser'] = isset($_SESSION['user']) ? $_SESSION['user'] : null;
        $data['isLoggedIn'] = isset($_SESSION['user_id']);
        $data['flashMessages'] = self::getFlashMessages();

        header('Content-Type: text/html; charset=UTF-8');
        echo self::$twig->render($template . '.twig', $data);
    }

    private static function initTwig()
    {
        $loader = new FilesystemLoader('../app/views');
        self::$twig = new Environment($loader, [
            'cache' => '../cache/twig',
            'debug' => true,
            'auto_reload' => true
        ]);

        // custom funcs
        self::$twig->addFunction(new TwigFunction('asset', function ($path) {
            return '/assets/' . $path;
        }));

        self::$twig->addFunction(new TwigFunction('uploads', function ($path) {
            return '/uploads/' . $path;
        }));

        self::$twig->addFunction(new TwigFunction('url', function ($path = '') {
            return BASE_URL . $path;
        }));

        self::$twig->addFunction(new TwigFunction('csrf_token', function () {
            return $_SESSION['csrf_token'] ?? '';
        }));

        self::$twig->addFunction(new TwigFunction('hasRole', function ($role) {
            return isset($_SESSION['user']) && $_SESSION['user']['role'] === $role;
        }));

        self::$twig->addFunction(new TwigFunction('formatDate', function ($date, $format = 'd.m.Y H:i') {
            if (!$date)
                return '';
            $dateTime = new \DateTime($date);
            return $dateTime->format($format);
        }));
    }

    private static function getFlashMessages()
    {
        if (isset($_SESSION['flash_messages'])) {
            $messages = $_SESSION['flash_messages'];
            unset($_SESSION['flash_messages']);
            return $messages;
        }
        return [];
    }

    public static function addFlashMessage($type, $message)
    {
        if (!isset($_SESSION['flash_messages'])) {
            $_SESSION['flash_messages'] = [];
        }
        $_SESSION['flash_messages'][] = [
            'type' => $type,
            'message' => $message
        ];
    }
}