<?php
namespace App\Models;

use App\Core\Database;

class User
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function find($id)
    {
        return $this->db->fetch("SELECT * FROM users WHERE id = ?", [$id]);
    }

    public function findByEmail($email)
    {
        return $this->db->fetch("SELECT * FROM users WHERE email = ?", [$email]);
    }

    public function findByUsername($username)
    {
        return $this->db->fetch("SELECT * FROM users WHERE username = ?", [$username]);
    }

    public function create($data)
    {
        return $this->db->insert('users', $data);
    }

    public function update($id, $data)
    {
        return $this->db->update('users', $data, 'id = :id', ['id' => $id]);
    }

    public function delete($id)
    {
        return $this->db->delete('users', 'id = ?', [$id]);
    }

    public function getAll($filters = [])
    {
        $query = "SELECT * FROM users WHERE 1=1";
        $params = [];

        if (isset($filters['search']) && $filters['search']) {
            $query .= " AND (username LIKE ? OR email LIKE ?)";
            $params[] = "%{$filters['search']}%";
            $params[] = "%{$filters['search']}%";
        }

        if (!empty($filters['role'])) {
            $query .= " AND role = ?";
            $params[] = $filters['role'];
        }

        if (isset($filters['is_active'])) {
            $query .= " AND is_active = ?";
            $params[] = $filters['is_active'];
        }

        if (isset($filters['sort_by']) && $filters['sort_by'] === 'points') {
            $query .= " ORDER BY points DESC";
        } else {
            $query .= " ORDER BY created_at DESC";
        }

        return $this->db->fetchAll($query, $params);
    }

    public function getStats($userId)
    {
        return $this->db->fetch("
            SELECT 
                COUNT(DISTINCT uc.chore_id) as unique_chores_completed,
                SUM(c.points) as total_points_earned,
                AVG(uc.rating) as average_rating,
                MIN(uc.completed_at) as first_completion,
                MAX(uc.completed_at) as last_completion
            FROM user_chores uc
            JOIN chores c ON uc.chore_id = c.id
            WHERE uc.user_id = ? 
            AND uc.status = 'completed'
        ", [$userId]);
    }

    public function getLeaderboard($limit = 10)
    {
        return $this->db->fetchAll("
            SELECT id, username, points, profile_image,
                   (SELECT COUNT(*) FROM user_chores WHERE user_id = users.id AND status = 'completed') as chores_completed
            FROM users
            WHERE is_active = 1
            ORDER BY points DESC
            LIMIT " . intval($limit) . "
        ");
    }

    public function incrementPoints($userId, $points)
    {
        return $this->db->query(
            "UPDATE users SET points = points + ? WHERE id = ?",
            [$points, $userId]
        );
    }

    public function countByRole($role)
    {
        $result = $this->db->fetch(
            "SELECT COUNT(*) as count FROM users WHERE role = ?",
            [$role]
        );
        return $result['count'];
    }
    public function getManagers()
    {
        return $this->db->fetchAll("SELECT id, username, email FROM users WHERE role IN ('manager', 'admin') AND is_active = 1");
    }

    public function getProfileStats($userId)
    {
        return $this->db->fetch("
            SELECT 
                COUNT(*) as total_chores,
                SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed_chores,
                SUM(CASE WHEN status = 'in_progress' THEN 1 ELSE 0 END) as in_progress_chores,
                AVG(rating) as avg_rating,
                MIN(completed_at) as first_completion,
                MAX(completed_at) as last_completion
            FROM user_chores 
            WHERE user_id = ?
        ", [$userId]);
    }

    public function getRecentAchievements($userId)
    {
        return $this->db->fetchAll("
            SELECT uc.*, c.title, c.points
            FROM user_chores uc
            JOIN chores c ON uc.chore_id = c.id
            WHERE uc.user_id = ? 
            AND uc.status = 'completed'
            ORDER BY uc.completed_at DESC
            LIMIT 5
        ", [$userId]);
    }

    public function getFavoriteCategories($userId)
    {
        return $this->db->fetchAll("
            SELECT c.category, COUNT(*) as count, SUM(c.points) as total_points
            FROM user_chores uc
            JOIN chores c ON uc.chore_id = c.id
            WHERE uc.user_id = ? 
            AND uc.status = 'completed'
            GROUP BY c.category
            ORDER BY count DESC
            LIMIT 5
        ", [$userId]);
    }

    public function getRoleStats($role)
    {
        return $this->db->fetch("
            SELECT 
                COUNT(*) as total_users,
                SUM(points) as total_points,
                AVG(points) as avg_points
            FROM users
            WHERE role = ?
        ", [$role]);
    }
    public function getUserStatsByRole()
    {
        return $this->db->fetchAll("
            SELECT 
                role,
                COUNT(*) as count,
                AVG(points) as avg_points,
                MIN(points) as min_points,
                MAX(points) as max_points
            FROM users
            GROUP BY role
        ");
    }
}