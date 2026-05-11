<?php
namespace App\Models;

/**
 * Reward Model - Represents a reward entity with business logic.
 * DATA ACCESS is handled by RewardRepository, NOT this class.
 */
class Reward
{
    public ?int $id = null;
    public string $title = '';
    public string $description = '';
    public int $cost_points = 0;
    public bool $is_active = true;
    public ?int $created_by = null;
    public ?string $created_at = null;
    public string $created_by_name = ''; // for display purposes

    /**
     * @param array<string, mixed> $data
     */
    public function __construct(array $data = [])
    {
        $this->id = isset($data['id']) ? (int) $data['id'] : null;
        $this->title = $data['title'] ?? '';
        $this->description = $data['description'] ?? '';
        $this->cost_points = (int) ($data['cost_points'] ?? 0);
        $this->is_active = (bool) ($data['is_active'] ?? true);
        $this->created_by = isset($data['created_by']) ? (int) $data['created_by'] : null;
        $this->created_at = $data['created_at'] ?? null;
        $this->created_by_name = $data['created_by_name'] ?? '';
    }

    // Getters (for backward compatibility)
    public function getId(): ?int { return $this->id; }
    public function getTitle(): string { return $this->title; }
    public function getDescription(): string { return $this->description; }
    public function getCostPoints(): int { return $this->cost_points; }
    public function isActive(): bool { return $this->is_active; }
    public function getCreatedBy(): ?int { return $this->created_by; }
    public function getCreatedAt(): ?string { return $this->created_at; }
    public function getCreatedByName(): string { return $this->created_by_name; }

    // Setters with type hints
    public function setTitle(string $title): void { $this->title = $title; }
    public function setDescription(string $description): void { $this->description = $description; }
    public function setCostPoints(int $points): void { $this->cost_points = $points; }
    public function setActive(bool $active): void { $this->is_active = $active; }
    public function setCreatedBy(?int $userId): void { $this->created_by = $userId; }

    // Business Logic
    public function isValidTitle(): bool
    {
        return !empty($this->title) && strlen($this->title) <= 255;
    }

    public function isValidCost(): bool
    {
        return $this->cost_points > 0;
    }

    public function activate(): void
    {
        $this->is_active = true;
    }

    public function deactivate(): void
    {
        $this->is_active = false;
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'cost_points' => $this->cost_points,
            'is_active' => $this->is_active,
            'created_by' => $this->created_by,
            'created_at' => $this->created_at
        ];
    }
}