<?php
namespace App\Repositories;

use App\Core\Database;
use App\Models\UserChore;

/**
 * Repository for user chores (assignments).
 * Handles all data access for user chore assignments.
 * 
 * @implements IRepository<UserChore>
 */
class UserChoreRepository implements IRepository
{
    private Database $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    /**
     * Finds a user chore by ID.
     */
    public function find(int $id): ?UserChore
    {
        $data = $this->db->fetch(
            'SELECT uc.*, c.title, c.description, c.points, cat.name as category_name 
             FROM user_chores uc 
             JOIN chores c ON uc.chore_id = c.id 
             LEFT JOIN categories cat ON c.category_id = cat.id 
             WHERE uc.id = ?',
            [$id]
        );
        return $data ? new UserChore($data) : null;
    }

    /**
     * Gets all user chores.
     *
     * @param array<string, mixed> $filters
     * @return array<int, UserChore>
     */
    public function getAll(array $filters = []): array
    {
        $results = $this->db->fetchAll('SELECT * FROM user_chores ORDER BY assigned_at DESC');
        return array_map(function($data) {
            return new UserChore($data);
        }, $results);
    }

    /**
     * Creates a new user chore.
     */
    public function create(object $userChore): int
    {
        $data = $userChore->toArray();
        return $this->db->insert('user_chores', $data);
    }

    /**
     * Updates a user chore.
     */
    public function update(object $userChore): bool
    {
        $data = $userChore->toArray();
        return $this->db->update('user_chores', $data, 'id = :id', ['id' => $userChore->id]);
    }

    /**
     * Deletes a user chore.
     */
    public function delete(int $id): bool
    {
        return (bool) $this->db->delete('user_chores', 'id = ?', [$id]);
    }

    /**
     * Gets user chores for a user.
     *
     * @return array<int, UserChore>
     */
    public function getUserChores(int $userId, ?string $status = null): array
    {
        if ($status) {
            $result = $this->db->fetchAll(
                'SELECT uc.*, c.title, c.points, cat.name as category_name 
                 FROM user_chores uc 
                 JOIN chores c ON uc.chore_id = c.id 
                 LEFT JOIN categories cat ON c.category_id = cat.id 
                 WHERE uc.user_id = ? AND uc.status = ? 
                 ORDER BY uc.assigned_at DESC',
                [$userId, $status]
            );
        } else {
            $result = $this->db->fetchAll(
                'SELECT uc.*, c.title, c.points, cat.name as category_name 
                 FROM user_chores uc 
                 JOIN chores c ON uc.chore_id = c.id 
                 LEFT JOIN categories cat ON c.category_id = cat.id 
                 WHERE uc.user_id = ? 
                 ORDER BY uc.assigned_at DESC',
                [$userId]
            );
        }
        return array_map(function($data) {
            return new UserChore($data);
        }, $result);
    }

    /**
     * Assigns a chore to a user.
     */
    public function assign(int $userId, int $choreId): int
    {
        $this->db->query(
            'INSERT INTO user_chores (user_id, chore_id, status) VALUES (?, ?, ?)',
            [$userId, $choreId, 'in_progress']
        );
        return (int) $this->db->getConnection()->lastInsertId();
    }

    /**
     * Completes a user chore.
     */
    public function complete(int $userChoreId): bool
    {
        $data = [
            'status' => 'completed',
            'completed_at' => date('Y-m-d H:i:s')
        ];
        return (bool) $this->db->update('user_chores', $data, 'id = :id', ['id' => $userChoreId]);
    }

    /**
     * Rejects a user chore.
     */
    public function reject(int $userChoreId): bool
    {
        $data = [
            'status' => 'rejected'
        ];
        return (bool) $this->db->update('user_chores', $data, 'id = :id', ['id' => $userChoreId]);
    }

    /**
     * Checks if a user has a chore assigned.
     */
    public function hasChore(int $userId, int $choreId): bool
    {
        $result = $this->db->fetch(
            'SELECT id FROM user_chores WHERE user_id = ? AND chore_id = ? AND status = ?',
            [$userId, $choreId, 'in_progress']
        );
        return !empty($result);
    }

    /**
     * Gets count of chores by status for a user.
     *
     * @return array<string, int>
     */
    public function countByStatus(int $userId): array
    {
        $result = $this->db->fetchAll(
            'SELECT status, COUNT(*) as count FROM user_chores WHERE user_id = ? GROUP BY status',
            [$userId]
        );
        
        $counts = [
            'in_progress' => 0,
            'completed' => 0,
            'rejected' => 0
        ];
        
        foreach ($result ?? [] as $row) {
            $counts[$row['status']] = (int) $row['count'];
        }
        
        return $counts;
    }

    /**
     * Counts user chores.
     */
    public function count(): int
    {
        $result = $this->db->fetch('SELECT COUNT(*) as count FROM user_chores');
        return (int) ($result['count'] ?? 0);
    }
}