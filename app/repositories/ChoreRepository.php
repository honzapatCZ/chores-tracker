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
            SELECT c.*, cat.name as category_name, u.username as created_by_username
            FROM chores c
            LEFT JOIN categories cat ON c.category_id = cat.id
            LEFT JOIN users u ON c.created_by = u.id
            WHERE c.id = ?
        ", [$id]);
        
        if (!$data) {
            return null;
        }

        return $this->createChoreFromData($data);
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
                  cat.name as category_name,
                  u.username as created_by_username
                  FROM chores c
                  LEFT JOIN categories cat ON c.category_id = cat.id
                  LEFT JOIN users u ON c.created_by = u.id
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
            return $this->createChoreFromData($data);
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
     * Counts chores.
     */
    public function count(): int
    {
        $result = $this->db->fetch('SELECT COUNT(*) as count FROM chores');
        return (int) ($result['count'] ?? 0);
    }

    /**
     * Helper method to create Chore from database row with associated objects.
     */
    private function createChoreFromData(array $data): Chore
    {
        $chore = new Chore($data);
        
        if ($chore->category_id) {
            $chore->category = new Category(['id' => $chore->category_id, 'name' => $data['category_name']]);
        }

        if ($chore->created_by) {
            $chore->createdByUser = new User(['id' => $chore->created_by, 'username' => $data['created_by_username']]);
        }

        return $chore;
    }
}