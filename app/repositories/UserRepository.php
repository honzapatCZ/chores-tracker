<?php
namespace App\Repositories;

use App\Core\Database;
use App\Models\User;

/**
 * Repository for users.
 * Handles all data access for users.
 * 
 * @implements IRepository<User>
 */
class UserRepository implements IRepository
{
    private Database $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    /**
     * Finds a user by ID.
     */
    public function find(int $id): ?User
    {
        $data = $this->db->fetch("SELECT * FROM users WHERE id = ?", [$id]);
        return $data ? new User($data) : null;
    }

    /**
     * Gets all users with optional filters.
     *
     * @param array<string, mixed> $filters
     * @return array<int, User>
     */
    public function getAll(array $filters = []): array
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

        $results = $this->db->fetchAll($query, $params);
        return array_map(function($data) { return new User($data); }, $results);
    }

    /**
     * Creates a new user.
     */
    public function create(object $user): int
    {
        $data = $user->toArray();
        return $this->db->insert('users', $data);
    }

    /**
     * Updates a user.
     */
    public function update(object $user): bool
    {
        $data = $user->toArray();
        return $this->db->update('users', $data, 'id = :id', ['id' => $user->id]);
    }

    /**
     * Deletes a user.
     */
    public function delete(int $id): bool
    {
        return (bool) $this->db->delete('users', 'id = ?', [$id]);
    }

    /**
     * Counts users.
     */
    public function count(): int
    {
        $result = $this->db->fetch('SELECT COUNT(*) as count FROM users');
        return (int) ($result['count'] ?? 0);
    }

    /**
     * Finds a user by email.
     */
    public function findByEmail(string $email): ?User
    {
        $data = $this->db->fetch("SELECT * FROM users WHERE email = ?", [$email]);
        return $data ? new User($data) : null;
    }

    /**
     * Finds a user by username.
     */
    public function findByUsername(string $username): ?User
    {
        $data = $this->db->fetch("SELECT * FROM users WHERE username = ?", [$username]);
        return $data ? new User($data) : null;
    }

    /**
     * Gets leaderboard users.
     *
     * @return array<int, User>
     */
    public function getLeaderboard(int $limit = 10): array
    {
        $results = $this->db->fetchAll(
            "SELECT id, username, points, profile_image FROM users WHERE is_active = 1 ORDER BY points DESC LIMIT " . intval($limit)
        );
        return array_map(function($data) { return new User($data); }, $results);
    }

    /**
     * Gets profile statistics.
     */
    public function getProfileStats(int $userId): ?array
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
     * Gets recent achievements.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getRecentAchievements(int $userId, int $limit = 5): array
    {
        return $this->db->fetchAll("
            SELECT c.title, uc.completed_at
            FROM user_chores uc
            JOIN chores c ON uc.chore_id = c.id
            WHERE uc.user_id = ? AND uc.status = 'completed'
            ORDER BY uc.completed_at DESC
            LIMIT " . intval($limit),
            [$userId]
        );
    }

    /**
     * Gets favorite categories.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getFavoriteCategories(int $userId, int $limit = 5): array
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
     * Increments user points.
     */
    public function incrementPoints(int $userId, int $amount): bool
    {
        return (bool) $this->db->query(
            "UPDATE users SET points = points + ? WHERE id = ?",
            [$amount, $userId]
        );
    }
}
