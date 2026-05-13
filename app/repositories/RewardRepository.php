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
            SELECT r.* FROM rewards r WHERE r.id = ?", [$id]);
        
        if (!$data) {
            return null;
        }

        $reward = new Reward($data);
        
        // Load associated user (created by)
        if ($reward->created_by) {
            $userData = $this->db->fetch(
                'SELECT * FROM users WHERE id = ?',
                [$reward->created_by]
            );
            if ($userData) {
                $reward->createdByUser = new User($userData);
            }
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
        $results = $this->db->fetchAll("
            SELECT r.* FROM rewards r ORDER BY r.created_at DESC");
        
        return array_map(function($data) {
            $reward = new Reward($data);
            
            // Load associated user (created by)
            if ($reward->created_by) {
                $userData = $this->db->fetch(
                    'SELECT * FROM users WHERE id = ?',
                    [$reward->created_by]
                );
                if ($userData) {
                    $reward->createdByUser = new User($userData);
                }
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
     * Counts active rewards.
     */
    public function count(): int
    {
        $result = $this->db->fetch('SELECT COUNT(*) as count FROM rewards WHERE is_active = 1');
        return (int) ($result['count'] ?? 0);
    }

    /**
     * Gets active rewards with associated objects.
     *
     * @return array<int, Reward>
     */
    public function getActive(): array
    {
        $results = $this->db->fetchAll("
            SELECT r.* FROM rewards r
            WHERE r.is_active = 1
            ORDER BY r.created_at DESC");
        
        return array_map(function($data) {
            $reward = new Reward($data);
            
            // Load associated user (created by)
            if ($reward->created_by) {
                $userData = $this->db->fetch(
                    'SELECT * FROM users WHERE id = ?',
                    [$reward->created_by]
                );
                if ($userData) {
                    $reward->createdByUser = new User($userData);
                }
            }

            return $reward;
        }, $results);
    }
    
    /**
     * Activates a reward.
     */
    public function activate(int $id): bool
    {
        return (bool) $this->db->update('rewards', ['is_active' => 1], 'id = :id', ['id' => $id]);
    }

    /**
     * Deactivates a reward.
     */
    public function deactivate(int $id): bool
    {
        return (bool) $this->db->update('rewards', ['is_active' => 0], 'id = :id', ['id' => $id]);
    }
}
