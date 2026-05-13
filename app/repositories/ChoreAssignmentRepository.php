<?php
namespace App\Repositories;

use App\Core\Database;
use App\Models\ChoreAssignment;
use App\Models\Chore;
use App\Models\User;
use App\Models\Category;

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
     * Finds a user chore by ID with associated objects.
     */
    public function find(int $id): ?ChoreAssignment
    {
        $data = $this->db->fetch(
            "SELECT uc.*, 
             c.title as chore_title, c.description as chore_description, c.points as chore_points,
             c.category_id as chore_category_id, c.is_active as chore_is_active,
             u.username as user_username, u.email as user_email, u.points as user_points,
             cat.name as category_name
             FROM user_chores uc
             LEFT JOIN chores c ON uc.chore_id = c.id
             LEFT JOIN users u ON uc.user_id = u.id
             LEFT JOIN categories cat ON c.category_id = cat.id
             WHERE uc.id = ?",
            [$id]
        );
        
        if (!$data) {
            return null;
        }

        return $this->createAssignmentFromData($data);
    }

    /**
     * Gets all user chores with optional filters and associated objects.
     *
     * @param array<string, mixed> $filters
     * @return array<int, ChoreAssignment>
     */
    public function getAll(array $filters = []): array
    {
        $query = "SELECT uc.*, 
                  c.title as chore_title, c.description as chore_description, c.points as chore_points,
                  c.category_id as chore_category_id, c.is_active as chore_is_active,
                  u.username as user_username, u.email as user_email, u.points as user_points,
                  cat.name as category_name
                  FROM user_chores uc
                  LEFT JOIN chores c ON uc.chore_id = c.id
                  LEFT JOIN users u ON uc.user_id = u.id
                  LEFT JOIN categories cat ON c.category_id = cat.id
                  WHERE 1=1";
        $params = [];

        if (isset($filters['user_id'])) {
            $query .= " AND uc.user_id = ?";
            $params[] = $filters['user_id'];
        }

        if (isset($filters['chore_id'])) {
            if (is_array($filters['chore_id']) && !empty($filters['chore_id'])) {
                $placeholders = implode(',', array_fill(0, count($filters['chore_id']), '?'));
                $query .= " AND uc.chore_id IN ($placeholders)";
                $params = array_merge($params, $filters['chore_id']);
            } elseif (!is_array($filters['chore_id'])) {
                $query .= " AND uc.chore_id = ?";
                $params[] = $filters['chore_id'];
            }
        }

        if (isset($filters['status'])) {
            $query .= " AND uc.status = ?";
            $params[] = $filters['status'];
        }

        $query .= " ORDER BY uc.assigned_at DESC";

        $results = $this->db->fetchAll($query, $params);
        
        return array_map(function ($data) {
            return $this->createAssignmentFromData($data);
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
     * Counts user chores.
     */
    public function count(): int
    {
        $result = $this->db->fetch('SELECT COUNT(*) as count FROM user_chores');
        return (int) ($result['count'] ?? 0);
    }

    /**
     * Helper method to create ChoreAssignment from database row with associated objects.
     */
    private function createAssignmentFromData(array $data): ChoreAssignment
    {
        $assignment = new ChoreAssignment($data);
        
        // Load associated chore if data exists
        if ($data['chore_title'] !== null) {
            $assignment->chore = new Chore([
                'id' => $data['chore_id'],
                'title' => $data['chore_title'],
                'description' => $data['chore_description'],
                'points' => $data['chore_points'],
                'category_id' => $data['chore_category_id'],
                'is_active' => $data['chore_is_active']
            ]);
            
            // Load associated category for chore
            if ($data['category_name'] !== null) {
                $assignment->chore->category = new Category([
                    'id' => $data['chore_category_id'],
                    'name' => $data['category_name']
                ]);
            }
        }

        // Load associated user if data exists
        if ($data['user_username'] !== null) {
            $assignment->user = new User([
                'id' => $data['user_id'],
                'username' => $data['user_username'],
                'email' => $data['user_email'],
                'points' => $data['user_points']
            ]);
        }

        return $assignment;
    }
}