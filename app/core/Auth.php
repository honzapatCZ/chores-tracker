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
                'points' => $user['points']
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

    public static function register($data)
    {
        $db = Database::getInstance();

        // Kontrola duplicit
        $existing = $db->fetch(
            "SELECT id FROM users WHERE email = ? OR username = ?",
            [$data['email'], $data['username']]
        );

        if ($existing) {
            return ['error' => 'Uživatel s tímto emailem nebo uživatelským jménem již existuje.'];
        }

        // Hash hesla
        $data['password_hash'] = password_hash($data['password'], PASSWORD_BCRYPT);
        unset($data['password']);
        unset($data['confirm_password']);

        $data['created_at'] = date('Y-m-d H:i:s');
        $data['role'] = 'user';
        $data['points'] = 0;

        $userId = $db->insert('users', $data);

        if ($userId) {
            // Vytvořit welcome notifikaci
            $db->insert('notifications', [
                'user_id' => $userId,
                'type' => 'system',
                'title' => 'Vítejte v Chores Tracker!',
                'message' => 'Děkujeme za registraci. Začněte plnit úkoly a sbírat body!'
            ]);

            return ['success' => true, 'user_id' => $userId];
        }

        return ['error' => 'Nepodařilo se vytvořit účet.'];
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
        return isset($_SESSION['user']) && $_SESSION['user']['role'] === 'admin';
    }

    public static function isManager()
    {
        return isset($_SESSION['user']) && in_array($_SESSION['user']['role'], ['manager', 'admin']);
    }

    public static function hasRole($role)
    {
        return isset($_SESSION['user']) && $_SESSION['user']['role'] === $role;
    }
}