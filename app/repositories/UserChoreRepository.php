<?php
namespace App\Repositories;

use App\Core\Database;

/**
 * Repozitář pro přiřazené úkoly (user_chores).
 * Zajišťuje veškerý přístup k datům pro přiřazené úkoly.
 */
class UserChoreRepository implements RepositoryInterface
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    /**
     * Najde přiřazený úkol podle ID.
     */
    public function find($id)
    {
        $result = $this->db->query(
            'SELECT uc.*, c.title, c.description, c.points, cat.name as category_name 
             FROM user_chores uc 
             JOIN chores c ON uc.chore_id = c.id 
             LEFT JOIN categories cat ON c.category_id = cat.id 
             WHERE uc.id = ?',
            [$id]
        );
        return $result[0] ?? null;
    }

    /**
     * Najde všechny přiřazené úkoly.
     */
    public function getAll()
    {
        return $this->db->fetchAll('SELECT * FROM user_chores ORDER BY assigned_at DESC');
    }

    /**
     * Vytvoří nový přiřazený úkol.
     */
    public function create(array $data)
    {
        return $this->db->insert('user_chores', $data);
    }

    /**
     * Aktualizuje přiřazený úkol.
     */
    public function update($id, array $data)
    {
        return $this->db->update('user_chores', $data, 'id = :id', ['id' => $id]);
    }

    /**
     * Odstraní přiřazený úkol.
     */
    public function delete($id)
    {
        return $this->db->delete('user_chores', 'id = ?', [$id]);
    }

    /**
     * Získá přiřazené úkoly pro uživatele.
     */
    public function getUserChores($userId, $status = null)
    {
        if ($status) {
            $result = $this->db->query(
                'SELECT uc.*, c.title, c.points, cat.name as category_name 
                 FROM user_chores uc 
                 JOIN chores c ON uc.chore_id = c.id 
                 LEFT JOIN categories cat ON c.category_id = cat.id 
                 WHERE uc.user_id = ? AND uc.status = ? 
                 ORDER BY uc.assigned_at DESC',
                [$userId, $status]
            );
        } else {
            $result = $this->db->query(
                'SELECT uc.*, c.title, c.points, cat.name as category_name 
                 FROM user_chores uc 
                 JOIN chores c ON uc.chore_id = c.id 
                 LEFT JOIN categories cat ON c.category_id = cat.id 
                 WHERE uc.user_id = ? 
                 ORDER BY uc.assigned_at DESC',
                [$userId]
            );
        }
        return $result ?? [];
    }

    /**
     * Přiřadí úkol uživateli.
     */
    public function assign($userId, $choreId)
    {
        return $this->db->query(
            'INSERT INTO user_chores (user_id, chore_id, status) VALUES (?, ?, ?)',
            [$userId, $choreId, 'in_progress']
        );
    }

    /**
     * Dokončí přiřazený úkol.
     */
    public function complete($userChoreId)
    {
        $data = [
            'status' => 'completed',
            'completed_at' => date('Y-m-d H:i:s')
        ];
        return $this->db->update('user_chores', $data, 'id = :id', ['id' => $userChoreId]);
    }

    /**
     * Odmítne přiřazený úkol.
     */
    public function reject($userChoreId)
    {
        $data = [
            'status' => 'rejected'
        ];
        return $this->db->update('user_chores', $data, 'id = :id', ['id' => $userChoreId]);
    }

    /**
     * Zjistí, zda má uživatel přiřazen daný úkol.
     */
    public function hasChore($userId, $choreId)
    {
        $result = $this->db->query(
            'SELECT id FROM user_chores WHERE user_id = ? AND chore_id = ? AND status = ?',
            [$userId, $choreId, 'in_progress']
        );
        return !empty($result);
    }

    /**
     * Získá počet úkolů v každém stavu pro uživatele.
     */
    public function countByStatus($userId)
    {
        $result = $this->db->query(
            'SELECT status, COUNT(*) as count FROM user_chores WHERE user_id = ? GROUP BY status',
            [$userId]
        );
        
        $counts = [
            'in_progress' => 0,
            'completed' => 0,
            'rejected' => 0
        ];
        
        foreach ($result ?? [] as $row) {
            $counts[$row['status']] = $row['count'];
        }
        
        return $counts;
    }

    /**
     * Zjistí počet přiřazených úkolů.
     */
    public function count()
    {
        $result = $this->db->query('SELECT COUNT(*) as count FROM user_chores');
        return $result[0]['count'] ?? 0;
    }
}