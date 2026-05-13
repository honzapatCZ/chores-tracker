<?php
namespace App\Models;

/**
 * Model for chores - business logic.
 * Data access is via ChoreRepository and ChoreAssignmentRepository.
 */
class Chore
{
    public ?int $id = null;
    public string $title = '';
    public string $description = '';
    public int $points = 0;
    public ?int $category_id = null;
    public ?int $created_by = null;
    public int $is_active = 1;
    public ?string $created_at = null;
    public ?string $updated_at = null;
    public string $frequency = 'once';
    public int $estimated_time = 0;

    // Associated objects (loaded by repository)
    public ?Category $category = null;
    public ?User $createdByUser = null;

    // Computed properties (loaded by repository for display)
    public ?string $last_completed_at = null;
    public ?string $in_progress_user = null;

    /**
     * @param array<string, mixed> $data
     */
    public function __construct(array $data = [])
    {
        if (!empty($data)) {
            $this->id = isset($data['id']) ? (int) $data['id'] : null;
            $this->title = $data['title'] ?? '';
            $this->description = $data['description'] ?? '';
            $this->points = (int) ($data['points'] ?? 0);
            $this->category_id = isset($data['category_id']) ? (int) $data['category_id'] : null;
            $this->created_by = isset($data['created_by']) ? (int) $data['created_by'] : null;
            $this->is_active = (int) ($data['is_active'] ?? 1);
            $this->created_at = $data['created_at'] ?? null;
            $this->updated_at = $data['updated_at'] ?? null;
            $this->frequency = $data['frequency'] ?? 'once';
            $this->estimated_time = (int) ($data['estimated_time'] ?? 0);
            $this->last_completed_at = $data['last_completed_at'] ?? null;
            $this->in_progress_user = $data['in_progress_user'] ?? null;
        }
    }

    /**
     * Calculates potential points from chores.
     */
    public function calculatePotentialPoints(array $chores): int
    {
        $total = 0;
        foreach ($chores as $chore) {
            $status = is_array($chore) ? ($chore['status'] ?? '') : ($chore->status ?? '');
            $points = is_array($chore) ? ($chore['points'] ?? 0) : ($chore->points ?? 0);
            if ($status === 'in_progress') {
                $total += $points;
            }
        }
        return $total;
    }

    /**
     * Gets statistics from results.
     *
     * @return array<string, int>
     */
    public function calculateStats(array $chores): array
    {
        $stats = [
            'in_progress' => 0,
            'completed' => 0,
            'total' => count($chores)
        ];

        foreach ($chores as $chore) {
            $status = is_array($chore) ? ($chore['status'] ?? '') : ($chore->status ?? '');
            if ($status === 'in_progress') {
                $stats['in_progress']++;
            } elseif ($status === 'completed') {
                $stats['completed']++;
            }
        }

        return $stats;
    }

    /**
     * Checks if chore is active.
     */
    public function isActive(): bool
    {
        return (bool) $this->is_active;
    }

    /**
     * Gets category name (from associated category object).
     */
    public function getCategoryName(): ?string
    {
        return $this->category ? $this->category->name : null;
    }

    /**
     * Gets category color (from associated category object).
     */
    public function getCategoryColor(): ?string
    {
        return $this->category ? $this->category->color : null;
    }

    /**
     * Gets created by username (from associated user object).
     */
    public function getCreatedByName(): ?string
    {
        return $this->createdByUser ? $this->createdByUser->username : null;
    }
    
    // Setters
    public function setTitle(string $title): void { $this->title = $title; }
    public function setDescription(string $description): void { $this->description = $description; }
    public function setPoints(int $points): void { $this->points = $points; }
    public function setCategoryId(?int $categoryId): void { $this->category_id = $categoryId; }
    public function setFrequency(string $frequency): void { $this->frequency = $frequency; }
    public function setEstimatedTime(int $time): void { $this->estimated_time = $time; }
    public function setIsActive(int $isActive): void { $this->is_active = $isActive; }

    /**
     * Gets data as an array for the view.
     * Only includes columns from chores table.
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'points' => $this->points,
            'category_id' => $this->category_id,
            'created_by' => $this->created_by,
            'is_active' => $this->is_active,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'frequency' => $this->frequency,
            'estimated_time' => $this->estimated_time
        ];
    }

    /**
     * Magic getter for Twig template access.
     * Allows accessing properties via getter methods.
     * 
     * @param string $name Property name
     * @return mixed Property value
     */
    public function __get(string $name)
    {
        $method = 'get' . str_replace('_', '', ucwords($name, '_'));
        if (method_exists($this, $method)) {
            return $this->$method();
        }
        
        // Fallback to direct property access
        return $this->$name ?? null;
    }
}