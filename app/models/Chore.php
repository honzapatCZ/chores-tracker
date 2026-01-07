<?php
namespace App\Models;

use App\Core\Database;

class Chore
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function find($id)
    {
        return $this->db->fetch("
            SELECT c.*, u.username as created_by_name
            FROM chores c
            LEFT JOIN users u ON c.created_by = u.id
            WHERE c.id = ?
        ", [$id]);
    }

    public function create($data)
    {
        return $this->db->insert('chores', $data);
    }

    public function update($id, $data)
    {
        return $this->db->update('chores', $data, 'id = :id', ['id' => $id]);
    }

    public function delete($id)
    {
        return $this->db->delete('chores', 'id = ?', [$id]);
    }

    public function getAll($filters = [])
    {
        $query = "SELECT c.*, u.username as created_by_name,
                  (SELECT MAX(completed_at) FROM user_chores WHERE chore_id = c.id AND status = 'completed') as last_completed_at,
                  (SELECT u2.username FROM user_chores uc2 JOIN users u2 ON uc2.user_id = u2.id WHERE uc2.chore_id = c.id AND uc2.status = 'in_progress' LIMIT 1) as in_progress_user
                  FROM chores c 
                  LEFT JOIN users u ON c.created_by = u.id 
                  WHERE 1=1";

        $params = [];

        if (!(isset($filters['include_inactive']) && $filters['include_inactive'])) {
            $query .= " AND c.is_active = 1";
        }

        if (isset($filters['category']) && $filters['category']) {
            $query .= " AND c.category = ?";
            $params[] = $filters['category'];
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

    public function assign($choreId, $userId)
    {
        $data = [
            'user_id' => $userId,
            'chore_id' => $choreId,
            'status' => 'in_progress'
        ];

        return $this->db->insert('user_chores', $data);
    }

    public function getUserChores($userId, $status = null)
    {
        $query = "SELECT uc.*, c.id as chore_id, c.title, c.description, c.points, c.category
                  FROM user_chores uc
                  JOIN chores c ON uc.chore_id = c.id
                  WHERE uc.user_id = ?";

        $params = [$userId];

        if ($status) {
            $query .= " AND uc.status = ?";
            $params[] = $status;
        }

        $query .= " ORDER BY uc.assigned_at DESC";

        return $this->db->fetchAll($query, $params);
    }

    public function complete($assignmentId)
    {
        $data = [
            'status' => 'completed',
            'completed_at' => date('Y-m-d H:i:s')
        ];

        return $this->db->update('user_chores', $data, 'id = :id', ['id' => $assignmentId]);
    }

    public function getCategories()
    {
        $result = $this->db->fetchAll("
            SELECT DISTINCT category 
            FROM chores 
            WHERE category IS NOT NULL 
            AND category != ''
            ORDER BY category
        ");

        return array_column($result, 'category');
    }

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

    public function getActiveAssignmentsForUser($userId, $choreIds)
    {
        if (empty($choreIds))
            return [];

        $placeholders = implode(',', array_fill(0, count($choreIds), '?'));
        return $this->db->fetchAll("
            SELECT chore_id 
            FROM user_chores 
            WHERE user_id = ? 
            AND status = 'in_progress' 
            AND chore_id IN ($placeholders)
        ", array_merge([$userId], $choreIds));
    }

    public function getListStats($filters = [])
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
}