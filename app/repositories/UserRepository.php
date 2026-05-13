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

        if (isset($filters['email'])) {
            $query .= " AND email = ?";
            $params[] = $filters['email'];
        }

        if (isset($filters['username'])) {
            $query .= " AND username = ?";
            $params[] = $filters['username'];
        }

        // Default ordering, ale umožníme přepsat
        $orderBy = $filters['order_by'] ?? 'created_at DESC';
        $query .= " ORDER BY " . $orderBy;

        // Podpora pro limit a offset
        if (isset($filters['limit'])) {
            $query .= " LIMIT " . intval($filters['limit']);
            
            if (isset($filters['offset'])) {
                $query .= " OFFSET " . intval($filters['offset']);
            }
        }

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