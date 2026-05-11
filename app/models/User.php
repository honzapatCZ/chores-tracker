<?php
namespace App\Models;

/**
 * User Model - Represents a user entity with business logic.
 * DATA ACCESS is handled by UserRepository, NOT this class.
 */
class User
{
    private $id;
    private $email;
    private $username;
    private $password_hash;
    private $role; // 'user', 'manager', 'admin'
    private $points;
    private $created_at;
    private $is_active;
    private $profile_image;

    public function __construct($data = [])
    {
        $this->id = $data['id'] ?? null;
        $this->email = $data['email'] ?? '';
        $this->username = $data['username'] ?? '';
        $this->password_hash = $data['password_hash'] ?? '';
        $this->role = $data['role'] ?? 'user';
        $this->points = $data['points'] ?? 0;
        $this->created_at = $data['created_at'] ?? null;
        $this->is_active = $data['is_active'] ?? true;
        $this->profile_image = $data['profile_image'] ?? null;
    }

    // Getters
    public function getId() { return $this->id; }
    public function getEmail() { return $this->email; }
    public function getUsername() { return $this->username; }
    public function getRole() { return $this->role; }
    public function getPoints() { return $this->points; }
    public function getCreatedAt() { return $this->created_at; }
    public function isActive() { return $this->is_active; }
    public function getProfileImage() { return $this->profile_image; }

    // Setters
    public function setEmail($email) { $this->email = $email; }
    public function setUsername($username) { $this->username = $username; }
    public function setRole($role) { $this->role = $role; }
    public function setPoints($points) { $this->points = $points; }
    public function setActive($active) { $this->is_active = $active; }
    public function setProfileImage($image) { $this->profile_image = $image; }

    // Business Logic
    public function addPoints($amount)
    {
        $this->points += $amount;
    }

    public function deductPoints($amount)
    {
        if ($this->points >= $amount) {
            $this->points -= $amount;
            return true;
        }
        return false;
    }

    public function hasEnoughPoints($requiredPoints)
    {
        return $this->points >= $requiredPoints;
    }

    public function isManager()
    {
        return $this->role === 'manager' || $this->role === 'admin';
    }

    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isRegularUser()
    {
        return $this->role === 'user';
    }

    public function toArray()
    {
        return [
            'id' => $this->id,
            'email' => $this->email,
            'username' => $this->username,
            'role' => $this->role,
            'points' => $this->points,
            'is_active' => $this->is_active,
            'profile_image' => $this->profile_image,
            'created_at' => $this->created_at
        ];
    }
}