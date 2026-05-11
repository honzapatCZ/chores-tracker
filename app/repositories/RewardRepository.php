<?php
namespace App\Repositories;

use App\Core\Database;
use App\Models\Reward;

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
     * Finds a reward by ID.
     */
    public function find(int $id): ?Reward
    {
        $data = $this->db->fetch("
            SELECT r.*, u.username as created_by_name
            FROM rewards r
            LEFT JOIN users u ON r.created_by = u.id
            WHERE r.id = ?", [$id]);
        return $data ? new Reward($data) : null;
    }

    /**
     * Gets all rewards.
     *
     * @param array<string, mixed> $filters
     * @return array<int, Reward>
     */
    public function getAll(array $filters = []): array
    {
        $results = $this->db->fetchAll("
            SELECT r.*, u.username as created_by_name
            FROM rewards r
            LEFT JOIN users u ON r.created_by = u.id
            ORDER BY r.created_at DESC");
        return array_map(function($data) {
            return new Reward($data);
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
     * Gets active rewards.
     *
     * @return array<int, Reward>
     */
    public function getActive(): array
    {
        $results = $this->db->fetchAll("
            SELECT r.*, u.username as created_by_name
            FROM rewards r
            LEFT JOIN users u ON r.created_by = u.id
            WHERE r.is_active = 1
            ORDER BY r.created_at DESC");
        return array_map(function($data) {
            return new Reward($data);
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
