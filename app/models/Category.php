<?php
namespace App\Models;

/**
 * Category Model - Represents a chore category entity.
 * DATA ACCESS is handled by CategoryRepository (to be created), NOT this class.
 */
class Category
{
    private $id;
    private $name;
    private $color;
    private $created_at;

    public function __construct($data = [])
    {
        $this->id = $data['id'] ?? null;
        $this->name = $data['name'] ?? '';
        $this->color = $data['color'] ?? '#6c757d';
        $this->created_at = $data['created_at'] ?? null;
    }

    // Getters
    public function getId() { return $this->id; }
    public function getName() { return $this->name; }
    public function getColor() { return $this->color; }
    public function getCreatedAt() { return $this->created_at; }

    // Setters
    public function setName($name) { $this->name = $name; }
    public function setColor($color) { $this->color = $color; }

    // Business Logic
    public function isValidColor()
    {
        return preg_match('/^#[0-9a-fA-F]{6}$/', $this->color);
    }

    public function isValidName()
    {
        return !empty($this->name) && strlen($this->name) <= 50;
    }

    public function toArray()
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'color' => $this->color,
            'created_at' => $this->created_at
        ];
    }
}