<?php
namespace App\Models;

/**
 * Category Model - Represents a chore category entity.
 * DATA ACCESS is handled by CategoryRepository, NOT this class.
 */
class Category
{
    public ?int $id = null;
    public string $name = '';
    public string $color = '#6c757d';
    public ?string $created_at = null;

    /**
     * @param array<string, mixed> $data
     */
    public function __construct(array $data = [])
    {
        $this->id = isset($data['id']) ? (int) $data['id'] : null;
        $this->name = $data['name'] ?? '';
        $this->color = $data['color'] ?? '#6c757d';
        $this->created_at = $data['created_at'] ?? null;
    }

    // Getters (for backward compatibility)
    public function getId(): ?int { return $this->id; }
    public function getName(): string { return $this->name; }
    public function getColor(): string { return $this->color; }
    public function getCreatedAt(): ?string { return $this->created_at; }

    // Setters with type hints
    public function setName(string $name): void { $this->name = $name; }
    public function setColor(string $color): void { $this->color = $color; }

    // Business Logic
    public function isValidColor(): bool
    {
        return (bool) preg_match('/^#[0-9a-fA-F]{6}$/', $this->color);
    }

    public function isValidName(): bool
    {
        return !empty($this->name) && strlen($this->name) <= 50;
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'color' => $this->color,
            'created_at' => $this->created_at
        ];
    }
}