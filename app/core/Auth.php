<?php
namespace App\Core;

use App\Repositories\UserRepository;

class Auth
{
    private static $userRepository = null;

    private static function getUserRepository()
    {
        if (self::$userRepository === null) {
            self::$userRepository = new UserRepository();
        }
        return self::$userRepository;
    }

    public static function login($email, $password)
    {
        $user = self::getUserRepository()->findByEmail($email);

        if ($user && $user['is_active'] && password_verify($password, $user['password_hash'])) {
            // rehash kdyz je old
            if (password_needs_rehash($user['password_hash'], PASSWORD_BCRYPT)) {
                $newHash = password_hash($password, PASSWORD_BCRYPT);
                self::getUserRepository()->update($user['id'], ['password_hash' => $newHash]);
            }

            // save do sess
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user'] = [
                'id' => $user['id'],
                'email' => $user['email'],
                'username' => $user['username'],
                'role' => $user['role'],
                'points' => $user['points'],
                'profile_image' => $user['profile_image']
            ];

            return true;
        }

        return false;
    }

    public static function logout()
    {
        session_destroy();
        session_start();
    }

    public static function check()
    {
        return isset($_SESSION['user_id']);
    }

    public static function user()
    {
        return $_SESSION['user'] ?? null;
    }

    public static function id()
    {
        return $_SESSION['user_id'] ?? null;
    }

    public static function isAdmin()
    {
        return self::hasRole('admin');
    }

    public static function isManager()
    {
        return self::hasRole('manager');
    }

    public static function hasRole($role)
    {
        return isset($_SESSION['user']) && ($_SESSION['user']['role'] === $role || self::isAdmin());
    }
}