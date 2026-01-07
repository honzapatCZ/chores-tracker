<?php
namespace App\Core;

class Auth
{
    public static function login($email, $password)
    {
        $db = Database::getInstance();

        $user = $db->fetch(
            "SELECT * FROM users WHERE email = ? AND is_active = 1",
            [$email]
        );

        if ($user && password_verify($password, $user['password_hash'])) {
            // Aktualizovat hash pokud je starý
            if (password_needs_rehash($user['password_hash'], PASSWORD_BCRYPT)) {
                $newHash = password_hash($password, PASSWORD_BCRYPT);
                $db->update('users', ['password_hash' => $newHash], 'id = :id', ['id' => $user['id']]);
            }

            // Uložení do session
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