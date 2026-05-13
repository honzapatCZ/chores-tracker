<?php
namespace App\Repositories;

use App\Core\Database;
use App\Models\Chore;
use App\Models\Category;
use App\Models\User;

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
     * Finds a chore by ID with associated objects.
     */
    public function find(int $id): ?Chore
    {
        $data = $this->db->fetch("
            SELECT c.* FROM chores c WHERE c.id = ?
        ", [$id]);
        
        if (!$data) {
            return null;
        }

        $chore = new Chore($data);
        
        // Load associated category
        if ($chore->category_id) {
            $categoryData = $this->db->fetch(
                'SELECT * FROM categories WHERE id = ?',
                [$chore->category_id]
            );
            if ($categoryData) {
                $chore->category = new Category($categoryData);
            }
        }

        // Load associated user (created by)
        if ($chore->created_by) {
            $userData = $this->db->fetch(
                'SELECT * FROM users WHERE id = ?',
                [$chore->created_by]
            );
            if ($userData) {
                $chore->createdByUser = new User($userData);
            }
        }

        return $chore;
    }

    /**
     * Gets all chores with optional filters and associated objects.
     *
     * @param array<string, mixed> $filters Optional filters
     * @return array<int, Chore> Array of chores
     */
    public function getAll(array $filters = []): array
    {
        $query = "SELECT c.*,
                  (SELECT MAX(completed_at) FROM user_chores WHERE chore_id = c.id AND status = 'completed') as last_completed_at,
                  (SELECT u2.username FROM user_chores uc2 JOIN users u2 ON uc2.user_id = u2.id WHERE uc2.chore_id = c.id AND uc2.status = 'in_progress' LIMIT 1) as in_progress_user
                  FROM chores c WHERE 1=1";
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
            $chore = new Chore($data);
            
            // Load associated category
            if ($chore->category_id) {
                $categoryData = $this->db->fetch(
                    'SELECT * FROM categories WHERE id = ?',
                    [$chore->category_id]
                );
                if ($categoryData) {
                    $chore->category = new Category($categoryData);
                }
            }

            // Load associated user (created by)
            if ($chore->created_by) {
                $userData = $this->db->fetch(
                    'SELECT * FROM users WHERE id = ?',
                    [$chore->created_by]
                );
                if ($userData) {
                    $chore->createdByUser = new User($userData);
                }
            }

            return $chore;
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
     * Gets chore statistics for listing.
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
     * Gets chore statistics by category.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getChoreStatsByCategory(): array
    {
        return $this->db->fetchAll("
            SELECT 
                cat.name as category,
                COUNT(c.id) as count,
                AVG(c.points) as avg_points,
                SUM(c.points) as total_points
            FROM chores c
            JOIN categories cat ON c.category_id = cat.id
            GROUP BY cat.id
            ORDER BY count DESC
        ");
    }
}
