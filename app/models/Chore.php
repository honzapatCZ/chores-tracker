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
    public ?string $created_by_name = null;
    public ?string $category_name = null;
    public ?string $category_color = null;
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
            $this->created_by_name = $data['created_by_name'] ?? null;
            $this->category_name = $data['category_name'] ?? null;
            $this->category_color = $data['category_color'] ?? null;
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
     * Setters with type hints.
     */
    public function setTitle(string $title): void
    {
        $this->title = $title;
    }
    public function setDescription(string $description): void
    {
        $this->description = $description;
    }
    public function setPoints(int $points): void
    {
        $this->points = $points;
    }
    public function setCategoryId(?int $categoryId): void
    {
        $this->category_id = $categoryId;
    }
    public function setFrequency(string $frequency): void
    {
        $this->frequency = $frequency;
    }
    public function setEstimatedTime(int $time): void
    {
        $this->estimated_time = $time;
    }
    public function setIsActive(int $active): void
    {
        $this->is_active = $active;
    }

    /**
     * Gets data as array for view.
     *
     * @return array<string, mixed>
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
}