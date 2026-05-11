<?php
namespace App\Repositories;

use App\Core\Database;
use App\Models\Chore;

/**
 * Repository for chores.
 * Handles all data access for chores.
 * 
 * @implements IRepository<Chore>
 */
class ChoreRepository implements IRepository
{
    private Database $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    /**
     * Finds a chore by ID.
     */
    public function find(int $id): ?Chore
    {
        $data = $this->db->fetch("
            SELECT c.*, u.username as created_by_name, cat.name as category_name, cat.color as category_color
            FROM chores c
            LEFT JOIN users u ON c.created_by = u.id
            LEFT JOIN categories cat ON c.category_id = cat.id
            WHERE c.id = ?
        ", [$id]);
        return $data ? new Chore($data) : null;
    }

    /**
     * Gets all chores with optional filters.
     *
     * @param array<string, mixed> $filters Optional filters
     * @return array<int, Chore> Array of chores
     */
    public function getAll(array $filters = []): array
    {
        $query = "SELECT c.*, u.username as created_by_name, cat.name as category_name, cat.color as category_color,
                  (SELECT MAX(completed_at) FROM user_chores WHERE chore_id = c.id AND status = 'completed') as last_completed_at,
                  (SELECT u2.username FROM user_chores uc2 JOIN users u2 ON uc2.user_id = u2.id WHERE uc2.chore_id = c.id AND uc2.status = 'in_progress' LIMIT 1) as in_progress_user
                  FROM chores c 
                  LEFT JOIN users u ON c.created_by = u.id 
                  LEFT JOIN categories cat ON c.category_id = cat.id
                  WHERE 1=1";

        $params = [];

        if (!(isset($filters['include_inactive']) && $filters['include_inactive'])) {
            $query .= " AND c.is_active = 1";
        }

        if (isset($filters['category_id']) && $filters['category_id']) {
            $query .= " AND c.category_id = ?";
            $params[] = $filters['category_id'];
        }

        if (isset($filters['search']) && $filters['search']) {
            $query .= " AND (c.title LIKE ? OR c.description LIKE ?)";
            $params[] = "%{$filters['search']}%";
            $params[] = "%{$filters['search']}%";
        }

        $query .= " ORDER BY c.created_at DESC";

        if (isset($filters['limit'])) {
            $query .= " LIMIT " . intval($filters['limit']);

            if (isset($filters['offset'])) {
                $query .= " OFFSET " . intval($filters['offset']);
            }
        }

        $results = $this->db->fetchAll($query, $params);
        return array_map(function($data) {
            return new Chore($data);
        }, $results);
    }

    /**
     * Creates a new chore.
     */
    public function create(object $chore): int
    {
        $data = $chore->toArray();
        return $this->db->insert('chores', $data);
    }

    /**
     * Updates a chore.
     */
    public function update(object $chore): bool
    {
        $data = $chore->toArray();
        return $this->db->update('chores', $data, 'id = :id', ['id' => $chore->id]);
    }

    /**
     * Deletes a chore.
     */
    public function delete(int $id): bool
    {
        return (bool) $this->db->delete('chores', 'id = ?', [$id]);
    }

    /**
     * Counts active chores.
     */
    public function count(): int
    {
        $result = $this->db->fetch('SELECT COUNT(*) as count FROM chores WHERE is_active = 1');
        return (int) ($result['count'] ?? 0);
    }

    /**
     * Gets chores by category.
     *
     * @return array<int, Chore>
     */
    public function getByCategory(int $categoryId, bool $includeInactive = false): array
    {
        return $this->getAll([
            'category_id' => $categoryId,
            'include_inactive' => $includeInactive
        ]);
    }

    /**
     * Gets user chores.
     *
     * @return array<int, \App\Models\UserChore>
     */
    public function getUserChores(int $userId, ?string $status = null): array
    {
        $query = "SELECT uc.*, c.id as chore_id, c.title, c.description, c.points, cat.name as category_name
                  FROM user_chores uc
                  JOIN chores c ON uc.chore_id = c.id
                  LEFT JOIN categories cat ON c.category_id = cat.id
                  WHERE uc.user_id = ?";

        $params = [$userId];

        if ($status) {
            $query .= " AND uc.status = ?";
            $params[] = $status;
        }

        $query .= " ORDER BY uc.assigned_at DESC";

        $results = $this->db->fetchAll($query, $params);
        return array_map(function($data) {
            return new \App\Models\UserChore($data);
        }, $results);
    }

    /**
     * Gets chore statistics.
     *
     * @param array<string, mixed> $filters
     * @return array<string, mixed>|null
     */
    public function getStatistics(array $filters = []): ?array
    {
        $query = "SELECT 
                COUNT(*) as total_chores,
                SUM(CASE WHEN is_active = 1 THEN 1 ELSE 0 END) as available_chores,
                AVG(points) as avg_points,
                COUNT(DISTINCT category_id) as total_categories
            FROM chores
            WHERE 1=1";

        if (!(isset($filters['include_inactive']) && $filters['include_inactive'])) {
            $query .= " AND is_active = 1";
        }

        return $this->db->fetch($query);
    }

    /**
     * Searches chores by text.
     *
     * @return array<int, Chore>
     */
    public function search(string $query): array
    {
        $query = trim($query);
        if (strlen($query) < 2) {
            return [];
        }
        $q = '%' . $query . '%';
        $results = $this->db->fetchAll(
            'SELECT c.*, u.username as created_by_name, cat.name as category_name, cat.color as category_color
             FROM chores c 
             LEFT JOIN users u ON c.created_by = u.id
             LEFT JOIN categories cat ON c.category_id = cat.id
             WHERE (c.title LIKE ? OR c.description LIKE ?) AND c.is_active = 1',
            [$q, $q]
        );
        return array_map(function($data) {
            return new Chore($data);
        }, $results);
    }

    /**
     * Gets assignment for a chore and user.
     */
    public function getAssignment(int $choreId, int $userId, ?string $status = null): ?array
    {
        $query = "SELECT * FROM user_chores WHERE chore_id = ? AND user_id = ?";
        $params = [$choreId, $userId];

        if ($status) {
            $query .= " AND status = ?";
            $params[] = $status;
        }

        $query .= " ORDER BY assigned_at DESC LIMIT 1";

        return $this->db->fetch($query, $params);
    }

    /**
     * Gets assignment by ID.
     */
    public function getAssignmentById(int $assignmentId): ?array
    {
        return $this->db->fetch("
            SELECT uc.*, c.title, c.description, c.points, u.username
            FROM user_chores uc
            JOIN chores c ON uc.chore_id = c.id
            JOIN users u ON uc.user_id = u.id
            WHERE uc.id = ?
        ", [$assignmentId]);
    }

    /**
     * Gets completed assignments for a chore.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getCompletedAssignments(int $choreId): array
    {
        return $this->db->fetchAll("
            SELECT uc.*, u.username, u.profile_image
            FROM user_chores uc
            JOIN users u ON uc.user_id = u.id
            WHERE uc.chore_id = ? 
            AND uc.status = 'completed'
            ORDER BY uc.completed_at DESC
        ", [$choreId]);
    }

    /**
     * Gets chore activity.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getChoreActivity(int $choreId): array
    {
        return $this->db->fetchAll("
            SELECT uc.*, u.username, u.profile_image
            FROM user_chores uc
            JOIN users u ON uc.user_id = u.id
            WHERE uc.chore_id = ? 
            ORDER BY uc.assigned_at DESC
        ", [$choreId]);
    }

    /**
     * Gets popular chores.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getPopularChores(int $limit = 5): array
    {
        return $this->db->fetchAll("
            SELECT c.title, COUNT(uc.id) as assignment_count
            FROM chores c
            LEFT JOIN user_chores uc ON c.id = uc.chore_id
            GROUP BY c.id
            ORDER BY assignment_count DESC
            LIMIT " . intval($limit) . "
        ");
    }

    /**
     * Gets chore statistics by category.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getChoreStatsByCategory(): array
    {
        return $this->db->fetchAll("
            SELECT 
                category,
                COUNT(*) as count,
                AVG(points) as avg_points,
                SUM(points) as total_points
            FROM chores
            GROUP BY category
            ORDER BY count DESC
        ");
    }

    /**
     * Gets active assignments for a user.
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
     * Gets chore statistics.
     */
    public function getStats(int $choreId): ?array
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
}
