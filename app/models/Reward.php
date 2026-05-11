<?php
namespace App\Models;

/**
 * Reward Model - Represents a reward entity with business logic.
 * DATA ACCESS is handled by RewardRepository, NOT this class.
 */
class Reward
{
    private $id;
    private $title;
    private $description;
    private $cost_points;
    private $is_active;
    private $created_by;
    private $created_at;
    private $created_by_name; // for display purposes

    public function __construct($data = [])
    {
        $this->id = $data['id'] ?? null;
        $this->title = $data['title'] ?? '';
        $this->description = $data['description'] ?? '';
        $this->cost_points = $data['cost_points'] ?? 0;
        $this->is_active = $data['is_active'] ?? true;
        $this->created_by = $data['created_by'] ?? null;
        $this->created_at = $data['created_at'] ?? null;
        $this->created_by_name = $data['created_by_name'] ?? '';
    }

    // Getters
    public function getId() { return $this->id; }
    public function getTitle() { return $this->title; }
    public function getDescription() { return $this->description; }
    public function getCostPoints() { return $this->cost_points; }
    public function isActive() { return $this->is_active; }
    public function getCreatedBy() { return $this->created_by; }
    public function getCreatedAt() { return $this->created_at; }
    public function getCreatedByName() { return $this->created_by_name; }

    // Setters
    public function setTitle($title) { $this->title = $title; }
    public function setDescription($description) { $this->description = $description; }
    public function setCostPoints($points) { $this->cost_points = $points; }
    public function setActive($active) { $this->is_active = $active; }
    public function setCreatedBy($userId) { $this->created_by = $userId; }

    // Business Logic
    public function isValidTitle()
    {
        return !empty($this->title) && strlen($this->title) <= 255;
    }

    public function isValidCost()
    {
        return $this->cost_points > 0;
    }

    public function activate()
    {
        $this->is_active = true;
    }

    public function deactivate()
    {
        $this->is_active = false;
    }

    public function toArray()
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'cost_points' => $this->cost_points,
            'is_active' => $this->is_active,
            'created_by' => $this->created_by,
            'created_by_name' => $this->created_by_name,
            'created_at' => $this->created_at
        ];
    }
}