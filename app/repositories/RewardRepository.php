<?php
namespace App\Repositories;

use App\Core\Database;
use App\Models\Reward;
use App\Models\User;

/**
 * Repository for rewards.
 * Handles all data access for rewards.
 * 
 * @implements IRepository<Reward>
 */
class RewardRepository implements IRepository
{
    private Database $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    /**
     * Finds a reward by ID with associated objects.
     */
    public function find(int $id): ?Reward
    {
        $data = $this->db->fetch("
            SELECT r.*, u.username as created_by_username 
            FROM rewards r 
            LEFT JOIN users u ON r.created_by = u.id 
            WHERE r.id = ?", [$id]);
        
        if (!$data) {
            return null;
        }

        $reward = new Reward($data);
        
        if ($reward->created_by) {
            $reward->createdByUser = new User(['id' => $reward->created_by, 'username' => $data['created_by_username']]);
        }

        return $reward;
    }

    /**
     * Gets all rewards with associated objects.
     *
     * @param array<string, mixed> $filters
     * @return array<int, Reward>
     */
    public function getAll(array $filters = []): array
    {
        $query = "SELECT r.*, u.username as created_by_username 
                  FROM rewards r 
                  LEFT JOIN users u ON r.created_by = u.id 
                  WHERE 1=1";
        $params = [];

        if (isset($filters['is_active'])) {
            $query .= " AND r.is_active = ?";
            $params[] = $filters['is_active'] ? 1 : 0;
        }

        $query .= " ORDER BY r.created_at DESC";
        
        $results = $this->db->fetchAll($query, $params);
        
        return array_map(function($data) {
            $reward = new Reward($data);
            
            if ($reward->created_by) {
                $reward->createdByUser = new User(['id' => $reward->created_by, 'username' => $data['created_by_username']]);
            }

            return $reward;
        }, $results);
    }

    /**
     * Creates a new reward.
     */
    public function create(object $reward): int
    {
        $data = $reward->toArray();
        return $this->db->insert('rewards', $data);
    }

    /**
     * Updates a reward.
     */
    public function update(object $reward): bool
    {
        $data = $reward->toArray();
        return $this->db->update('rewards', $data, 'id = :id', ['id' => $reward->id]);
    }

    /**
     * Deletes a reward.
     */
    public function delete(int $id): bool
    {
        return (bool) $this->db->delete('rewards', 'id = ?', [$id]);
    }

    /**
     * Counts rewards.
     */
    public function count(): int
    {
        $result = $this->db->fetch('SELECT COUNT(*) as count FROM rewards');
        return (int) ($result['count'] ?? 0);
    }
}
