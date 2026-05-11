<?php
namespace App\Repositories;

use App\Core\Database;
use App\Models\User;

/**
 * Repozitář pro uživatele.
 * Zajišťuje veškerý přístup k datům pro uživatele.
 */
class UserRepository implements RepositoryInterface
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    /**
     * Najde uživatele podle ID.
     */
    public function find($id)
    {
        return $this->db->fetch("SELECT * FROM users WHERE id = ?", [$id]);
    }

    /**
     * Najde všechny uživatele s filtry.
     */
    public function getAll($filters = [])
    {
        $query = "SELECT * FROM users WHERE 1=1";
        $params = [];

        if (isset($filters['role'])) {
            $query .= " AND role = ?";
            $params[] = $filters['role'];
        }

        if (isset($filters['is_active'])) {
            $query .= " AND is_active = ?";
            $params[] = $filters['is_active'] ? 1 : 0;
        }

        $query .= " ORDER BY created_at DESC";

        return $this->db->fetchAll($query, $params);
    }

    /**
     * Vytvoří nového uživatele.
     */
    public function create(array $data)
    {
        return $this->db->insert('users', $data);
    }

    /**
     * Aktualizuje uživatele.
     */
    public function update($id, array $data)
    {
        return $this->db->update('users', $data, 'id = :id', ['id' => $id]);
    }

    /**
     * Odstraní uživatele.
     */
    public function delete($id)
    {
        return $this->db->delete('users', 'id = ?', [$id]);
    }

    /**
     * Zjistí počet uživatelů.
     */
    public function count()
    {
        $result = $this->db->query('SELECT COUNT(*) as count FROM users');
        return $result[0]['count'] ?? 0;
    }

    /**
     * Najde uživatele podle emailu.
     */
    public function findByEmail($email)
    {
        return $this->db->fetch("SELECT * FROM users WHERE email = ?", [$email]);
    }

    /**
     * Najde uživatele podle jména.
     */
    public function findByUsername($username)
    {
        return $this->db->fetch("SELECT * FROM users WHERE username = ?", [$username]);
    }

    /**
     * Získá uživatele s nejvíce body.
     */
    public function getLeaderboard($limit = 10)
    {
        return $this->db->fetchAll(
            "SELECT id, username, points, profile_image FROM users WHERE is_active = 1 ORDER BY points DESC LIMIT " . intval($limit)
        );
    }

    /**
     * Získá statistiky profilu.
     */
    public function getProfileStats($userId)
    {
        return $this->db->fetch("
            SELECT 
                COUNT(uc.id) as total_chores,
                SUM(CASE WHEN uc.status = 'completed' THEN 1 ELSE 0 END) as completed_chores,
                SUM(CASE WHEN uc.status = 'in_progress' THEN 1 ELSE 0 END) as in_progress_chores,
                SUM(CASE WHEN uc.status = 'rejected' THEN 1 ELSE 0 END) as rejected_chores
            FROM user_chores uc
            WHERE uc.user_id = ?
        ", [$userId]);
    }

    /**
     * Získá nedávné úspěchy.
     */
    public function getRecentAchievements($userId, $limit = 5)
    {
        return $this->db->fetchAll("
            SELECT c.title, uc.completed_at, uc.rating
            FROM user_chores uc
            JOIN chores c ON uc.chore_id = c.id
            WHERE uc.user_id = ? AND uc.status = 'completed'
            ORDER BY uc.completed_at DESC
            LIMIT " . intval($limit),
            [$userId]
        );
    }

    /**
     * Získá oblíbené kategorie.
     */
    public function getFavoriteCategories($userId, $limit = 5)
    {
        return $this->db->fetchAll("
            SELECT cat.name, COUNT(uc.id) as chore_count
            FROM user_chores uc
            JOIN chores c ON uc.chore_id = c.id
            JOIN categories cat ON c.category_id = cat.id
            WHERE uc.user_id = ? AND uc.status = 'completed'
            GROUP BY cat.id
            ORDER BY chore_count DESC
            LIMIT " . intval($limit),
            [$userId]
        );
    }

    /**
     * Přidá body uživateli.
     */
    public function incrementPoints($userId, $amount)
    {
        return $this->db->query(
            "UPDATE users SET points = points + ? WHERE id = ?",
            [$amount, $userId]
        );
    }
}
