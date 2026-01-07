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
        $query = "SELECT c.*, u.username as created_by_name 
                  FROM chores c 
                  LEFT JOIN users u ON c.created_by = u.id 
                  WHERE c.is_active = 1";

        $params = [];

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

    public function assign($choreId, $userId, $assignedBy, $dueDate = null)
    {
        $data = [
            'user_id' => $userId,
            'chore_id' => $choreId,
            'assigned_by' => $assignedBy,
            'status' => 'pending'
        ];

        if ($dueDate) {
            $data['due_date'] = $dueDate;
        }

        return $this->db->insert('user_chores', $data);
    }

    public function getUserChores($userId, $status = null)
    {
        $query = "SELECT uc.*, c.title, c.description, c.points, c.category,
                         u.username as assigned_by_name
                  FROM user_chores uc
                  JOIN chores c ON uc.chore_id = c.id
                  LEFT JOIN users u ON uc.assigned_by = u.id
                  WHERE uc.user_id = ?";

        $params = [$userId];

        if ($status) {
            $query .= " AND uc.status = ?";
            $params[] = $status;
        }

        $query .= " ORDER BY uc.due_date ASC";

        return $this->db->fetchAll($query, $params);
    }

    public function complete($assignmentId, $proofImage = null, $notes = null)
    {
        $data = [
            'status' => 'verified', // Auto-verified
            'completed_at' => date('Y-m-d H:i:s'),
            'verified_at' => date('Y-m-d H:i:s'), // Auto-verified
            'verified_by' => null // System/Auto
        ];

        if ($proofImage) {
            $data['proof_image'] = $proofImage;
        }

        if ($notes) {
            $data['notes'] = $notes;
        }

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
                AVG(rating) as average_rating,
                AVG(TIMESTAMPDIFF(HOUR, assigned_at, completed_at)) as avg_completion_time
            FROM user_chores
            WHERE chore_id = ?
            AND status = 'verified'
        ", [$choreId]);
    }

    public function getAssignment($choreId, $userId)
    {
        return $this->db->fetch("
            SELECT * FROM user_chores 
            WHERE chore_id = ? AND user_id = ?
        ", [$choreId, $userId]);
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
            AND uc.status = 'verified'
            ORDER BY uc.completed_at DESC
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
}