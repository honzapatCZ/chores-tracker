<?php
namespace App\Repositories;

use App\Core\Database;
use App\Models\Chore;

/**
 * Repozitář pro úkoly.
 * Zajišťuje veškerý přístup k datům pro úkoly.
 */
class ChoreRepository implements RepositoryInterface
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    /**
     * Najde úkol podle ID.
     */
    public function find($id)
    {
        return $this->db->fetch("
            SELECT c.*, u.username as created_by_name, cat.name as category_name, cat.color as category_color
            FROM chores c
            LEFT JOIN users u ON c.created_by = u.id
            LEFT JOIN categories cat ON c.category_id = cat.id
            WHERE c.id = ?
        ", [$id]);
    }

    /**
     * Najde všechny úkoly s filtry.
     */
    public function getAll($filters = [])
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

        return $this->db->fetchAll($query, $params);
    }

    /**
     * Vytvoří nový úkol.
     */
    public function create(array $data)
    {
        return $this->db->insert('chores', $data);
    }

    /**
     * Aktualizuje úkol.
     */
    public function update($id, array $data)
    {
        return $this->db->update('chores', $data, 'id = :id', ['id' => $id]);
    }

    /**
     * Odstraní úkol.
     */
    public function delete($id)
    {
        return $this->db->delete('chores', 'id = ?', [$id]);
    }

    /**
     * Zjistí počet úkolů.
     */
    public function count()
    {
        $result = $this->db->query('SELECT COUNT(*) as count FROM chores WHERE is_active = 1');
        return $result[0]['count'] ?? 0;
    }

    /**
     * Získá úkoly podle kategorie.
     */
    public function getByCategory($categoryId, $includeInactive = false)
    {
        return $this->getAll([
            'category_id' => $categoryId,
            'include_inactive' => $includeInactive
        ]);
    }

    /**
     * Získá uživatelské úkoly.
     */
    public function getUserChores($userId, $status = null)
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

        return $this->db->fetchAll($query, $params);
    }

    /**
     * Získá statistiky úkolů.
     */
    public function getStatistics($filters = [])
    {
        $query = "SELECT 
                COUNT(*) as total_chores,
                SUM(CASE WHEN is_active = 1 THEN 1 ELSE 0 END) as available_chores,
                AVG(points) as avg_points,
                COUNT(DISTINCT category) as total_categories
            FROM chores
            WHERE 1=1";

        if (!(isset($filters['include_inactive']) && $filters['include_inactive'])) {
            $query .= " AND is_active = 1";
        }

        return $this->db->fetch($query);
    }

    /**
     * Hledá úkoly podle textu.
     */
    public function search($query)
    {
        $query = trim($query);
        if (strlen($query) < 2) {
            return [];
        }
        $q = '%' . $query . '%';
        $result = $this->db->query(
            'SELECT c.*, cat.name as category_name FROM chores c 
             LEFT JOIN categories cat ON c.category_id = cat.id 
             WHERE (c.title LIKE ? OR c.description LIKE ?) AND c.is_active = 1',
            [$q, $q]
        );
        return $result ?? [];
    }

    /**
     * Získá přiřazení úkolu pro uživatele.
     */
    public function getAssignment($choreId, $userId, $status = null)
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
     * Získá přiřazení podle ID.
     */
    public function getAssignmentById($assignmentId)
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
     * Získá dokončená přiřazení úkolu.
     */
    public function getCompletedAssignments($choreId)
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
     * Získá aktivitu úkolu.
     */
    public function getChoreActivity($choreId)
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
     * Získá populární úkoly.
     */
    public function getPopularChores($limit = 5)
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
     * Získá statistiky úkolů podle kategorie.
     */
    public function getChoreStatsByCategory()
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
     * Získá aktivní přiřazení pro uživatele.
     */
    public function getActiveAssignmentsForUser($userId, $choreIds)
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
     * Získá statistiky úkolu.
     */
    public function getStats($choreId)
    {
        return $this->db->fetch("
            SELECT 
                COUNT(*) as total_assignments,
                SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed_count,
                SUM(CASE WHEN status = 'in_progress' THEN 1 ELSE 0 END) as in_progress_count,
                AVG(CASE WHEN status = 'completed' THEN rating ELSE NULL END) as average_rating
            FROM user_chores
            WHERE chore_id = ?
        ", [$choreId]);
    }
}
