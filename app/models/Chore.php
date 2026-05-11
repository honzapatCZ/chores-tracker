<?php
namespace App\Models;

/**
 * Model pro úkoly - business logika.
 * Data access je přes ChoreRepository a UserChoreRepository.
 */
class Chore
{
    public $id;
    public $title;
    public $description;
    public $points;
    public $category_id;
    public $created_by;
    public $is_active;
    public $created_at;
    public $updated_at;

    public function __construct($data = [])
    {
        if (!empty($data)) {
            $this->id = $data['id'] ?? null;
            $this->title = $data['title'] ?? '';
            $this->description = $data['description'] ?? '';
            $this->points = $data['points'] ?? 0;
            $this->category_id = $data['category_id'] ?? null;
            $this->created_by = $data['created_by'] ?? null;
            $this->is_active = $data['is_active'] ?? 1;
            $this->created_at = $data['created_at'] ?? null;
            $this->updated_at = $data['updated_at'] ?? null;
        }
    }

    /**
     * Vypočítá potenciální body z úkolů.
     */
    public function calculatePotentialPoints(array $chores): int
    {
        $total = 0;
        foreach ($chores as $chore) {
            if (($chore['status'] ?? '') === 'in_progress') {
                $total += $chore['points'] ?? 0;
            }
        }
        return $total;
    }

    /**
     * Získá statistiky z výsledků.
     */
    public function calculateStats(array $chores): array
    {
        $stats = [
            'in_progress' => 0,
            'completed' => 0,
            'total' => count($chores)
        ];

        foreach ($chores as $chore) {
            if (($chore['status'] ?? '') === 'in_progress') {
                $stats['in_progress']++;
            } elseif (($chore['status'] ?? '') === 'completed') {
                $stats['completed']++;
            }
        }

        return $stats;
    }

    /**
     * Ověří, zda je úkol aktivní.
     */
    public function isActive(): bool
    {
        return (bool) $this->is_active;
    }

    /**
     * Získá data jako pole pro předání do view.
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
            'updated_at' => $this->updated_at
        ];
    }
}