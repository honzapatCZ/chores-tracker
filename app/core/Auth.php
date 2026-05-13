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

        if ($user && $user->isActive() && password_verify($password, $user->password_hash)) {
            // Rehash if old
            if (password_needs_rehash($user->password_hash, PASSWORD_BCRYPT)) {
                $newHash = password_hash($password, PASSWORD_BCRYPT);
                $user->setPasswordHash($newHash);
                self::getUserRepository()->update($user);
            }

            // Regenerate session ID to prevent session fixation
            session_regenerate_id(true);

            // Save to session
            $_SESSION['user_id'] = $user->id;
            $_SESSION['user'] = [
                'id' => $user->id,
                'email' => $user->email,
                'username' => $user->username,
                'role' => $user->role,
                'points' => $user->points,
                'profile_image' => $user->profile_image
            ];

            return true;
        }

        return false;
    }

    public static function logout()
    {
        $_SESSION = [];
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }
        session_destroy();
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