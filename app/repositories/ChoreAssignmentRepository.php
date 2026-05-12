<?php
namespace App\Repositories;

use App\Core\Database;
use App\Models\ChoreAssignment;

/**
 * Repository for user chores (assignments).
 * Handles all data access for user chore assignments.
 * 
 * @implements IRepository<ChoreAssignment>
 */
class ChoreAssignmentRepository implements IRepository
{
    private Database $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    /**
     * Finds a user chore by ID.
     */
    public function find(int $id): ?ChoreAssignment
    {
        $data = $this->db->fetch(
            'SELECT uc.*, c.title, c.description, c.points, cat.name as category_name 
             FROM user_chores uc 
             JOIN chores c ON uc.chore_id = c.id 
             LEFT JOIN categories cat ON c.category_id = cat.id 
             WHERE uc.id = ?',
            [$id]
        );
        return $data ? new ChoreAssignment($data) : null;
    }

    /**
     * Gets all user chores.
     *
     * @param array<string, mixed> $filters
     * @return array<int, ChoreAssignment>
     */
    public function getAll(array $filters = []): array
    {
        $results = $this->db->fetchAll('SELECT * FROM user_chores ORDER BY assigned_at DESC');
        return array_map(function ($data) {
            return new ChoreAssignment($data);
        }, $results);
    }

    /**
     * Creates a new user chore.
     */
    public function create(object $choreAssignment): int
    {
        $data = $choreAssignment->toArray();
        return $this->db->insert('user_chores', $data);
    }

    /**
     * Updates a user chore.
     */
    public function update(object $choreAssignment): bool
    {
        $data = $choreAssignment->toArray();
        return $this->db->update('user_chores', $data, 'id = :id', ['id' => $choreAssignment->id]);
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
     * @return array<int, ChoreAssignment>
     */
    public function getChoreAssignments(int $userId, ?string $status = null): array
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
        return array_map(function ($data) {
            return new ChoreAssignment($data);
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
    public function complete(int $choreAssignmentId): bool
    {
        $data = [
            'status' => 'completed',
            'completed_at' => date('Y-m-d H:i:s')
        ];
        return (bool) $this->db->update('user_chores', $data, 'id = :id', ['id' => $choreAssignmentId]);
    }

    /**
     * Rejects a user chore.
     */
    public function reject(int $choreAssignmentId): bool
    {
        $data = [
            'status' => 'rejected'
        ];
        return (bool) $this->db->update('user_chores', $data, 'id = :id', ['id' => $choreAssignmentId]);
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
     * Gets assignment for a chore and user.
     */
    public function getAssignment(int $choreId, int $userId, ?string $status = null): ?ChoreAssignment
    {
        $query = "SELECT uc.*, c.title, c.description, c.points, cat.name as category_name
                  FROM user_chores uc
                  JOIN chores c ON uc.chore_id = c.id
                  LEFT JOIN categories cat ON c.category_id = cat.id
                  WHERE uc.chore_id = ? AND uc.user_id = ?";
        $params = [$choreId, $userId];

        if ($status) {
            $query .= " AND uc.status = ?";
            $params[] = $status;
        }

        $query .= " ORDER BY uc.assigned_at DESC LIMIT 1";

        $result = $this->db->fetch($query, $params);
        return $result ? new ChoreAssignment($result) : null;
    }

    /**
     * Gets active assignments for a user across multiple chores.
     *
     * @param array<int> $choreIds
     * @return array<int, array<string, mixed>>
     */
    public function getActiveAssignmentsForUser(int $userId, array $choreIds): array
    {
        if (empty($choreIds)) {
            return [];
        }

        $placeholders = implode(',', array_fill(0, count($choreIds), '?'));
        return $this->db->fetchAll("
            SELECT chore_id 
            FROM user_chores 
            WHERE user_id = ? 
            AND status = 'in_progress' 
            AND chore_id IN ($placeholders)
        ", array_merge([$userId], $choreIds));
    }

    /**
     * Gets profile statistics for a user.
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
     * Gets recent achievements (completed chores).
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
     * Gets favorite categories based on completed chores.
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
     * Gets completed assignments for a chore.
     *
     * @return array<int, ChoreAssignment>
     */
    public function getCompletedAssignments(int $choreId): array
    {
        $results = $this->db->fetchAll("
            SELECT uc.*, u.username, u.profile_image
            FROM user_chores uc
            JOIN users u ON uc.user_id = u.id
            WHERE uc.chore_id = ? 
            AND uc.status = 'completed'
            ORDER BY uc.completed_at DESC
        ", [$choreId]);

        return array_map(function ($data) {
            return new ChoreAssignment($data);
        }, $results);
    }

    /**
     * Gets chore activity (all assignments).
     *
     * @return array<int, ChoreAssignment>
     */
    public function getChoreActivity(int $choreId): array
    {
        $results = $this->db->fetchAll("
            SELECT uc.*, u.username, u.profile_image
            FROM user_chores uc
            JOIN users u ON uc.user_id = u.id
            WHERE uc.chore_id = ? 
            ORDER BY uc.assigned_at DESC
        ", [$choreId]);

        return array_map(function ($data) {
            return new ChoreAssignment($data);
        }, $results);
    }

    /**
     * Gets chore statistics (completion rates).
     */
    public function getChoreStats(int $choreId): ?array
    {
        return $this->db->fetch("
            SELECT 
                COUNT(*) as total_assignments,
                SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed_count,
                SUM(CASE WHEN status = 'in_progress' THEN 1 ELSE 0 END) as in_progress_count
            FROM user_chores
            WHERE chore_id = ?
        ", [$choreId]);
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