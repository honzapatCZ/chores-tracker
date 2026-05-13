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
     * Increments user points.
     */
    public function incrementPoints(int $userId, int $amount): bool
    {
        return (bool) $this->db->query(
            "UPDATE users SET points = points + ? WHERE id = ?",
            [$amount, $userId]
        );
    }

    /**
     * Begins a database transaction.
     */
    public function beginTransaction(): void
    {
        $this->db->beginTransaction();
    }

    /**
     * Commits a database transaction.
     */
    public function commit(): void
    {
        $this->db->commit();
    }

    /**
     * Rolls back a database transaction.
     */
    public function rollback(): void
    {
        $this->db->rollback();
    }
}
