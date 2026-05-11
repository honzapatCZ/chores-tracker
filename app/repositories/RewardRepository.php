<?php
namespace App\Repositories;

use App\Core\Database;
use App\Models\Reward;

/**
 * Repozitář pro odměny.
 * Zajišťuje veškerý přístup k datům pro odměny.
 */
class RewardRepository implements RepositoryInterface
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    /**
     * Najde odměnu podle ID.
     */
    public function find($id)
    {
        return $this->db->fetch("
            SELECT r.*, u.username as created_by_name
            FROM rewards r
            LEFT JOIN users u ON r.created_by = u.id
            WHERE r.id = ?", [$id]);
    }

    /**
     * Najde všechny odměny.
     */
    public function getAll()
    {
        return $this->db->fetchAll("
            SELECT r.*, u.username as created_by_name
            FROM rewards r
            LEFT JOIN users u ON r.created_by = u.id
            ORDER BY r.created_at DESC");
    }

    /**
     * Vytvoří novou odměnu.
     */
    public function create(array $data)
    {
        return $this->db->insert('rewards', $data);
    }

    /**
     * Aktualizuje odměnu.
     */
    public function update($id, array $data)
    {
        return $this->db->update('rewards', $data, 'id = :id', ['id' => $id]);
    }

    /**
     * Odstraní odměnu.
     */
    public function delete($id)
    {
        return $this->db->delete('rewards', 'id = ?', [$id]);
    }

    /**
     * Zjistí počet odměn.
     */
    public function count()
    {
        $result = $this->db->query('SELECT COUNT(*) as count FROM rewards WHERE is_active = 1');
        return $result[0]['count'] ?? 0;
    }

    /**
     * Získá aktivní odměny.
     */
    public function getActive()
    {
        return $this->db->fetchAll("
            SELECT r.*, u.username as created_by_name
            FROM rewards r
            LEFT JOIN users u ON r.created_by = u.id
            WHERE r.is_active = 1
            ORDER BY r.created_at DESC");
    }

    /**
     * Aktivuje odměnu.
     */
    public function activate($id)
    {
        return $this->db->update('rewards', ['is_active' => 1], 'id = :id', ['id' => $id]);
    }

    /**
     * Deaktivuje odměnu.
     */
    public function deactivate($id)
    {
        return $this->db->update('rewards', ['is_active' => 0], 'id = :id', ['id' => $id]);
    }
}
