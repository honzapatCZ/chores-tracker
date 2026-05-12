<?php
namespace App\Models;

use App\States\ChoreStateFactory;
use App\States\ChoreStateInterface;

/**
 * Model pro přiřazené úkoly (user_chores).
 * Business logika - data access je v ChoreAssignmentRepository.
 */
class ChoreAssignment
{
    public ?int $id = null;
    public ?int $user_id = null;
    public ?int $chore_id = null;
    public string $status = 'in_progress';
    public ?string $assigned_at = null;
    public ?string $completed_at = null;
    public string $title = '';
    public string $description = '';
    public int $points = 0;
    public ?string $category_name = null;
    public ?string $username = null;
    public ?string $profile_image = null;

    /**
     * @param array<string, mixed> $data
     */
    public function __construct(array $data = [])
    {
        if (!empty($data)) {
            $this->id = isset($data['id']) ? (int) $data['id'] : null;
            $this->user_id = isset($data['user_id']) ? (int) $data['user_id'] : null;
            $this->chore_id = isset($data['chore_id']) ? (int) $data['chore_id'] : null;
            $this->status = $data['status'] ?? 'in_progress';
            $this->assigned_at = $data['assigned_at'] ?? null;
            $this->completed_at = $data['completed_at'] ?? null;
            $this->title = $data['title'] ?? '';
            $this->description = $data['description'] ?? '';
            $this->points = (int) ($data['points'] ?? 0);
            $this->category_name = $data['category_name'] ?? null;
            $this->username = $data['username'] ?? null;
            $this->profile_image = $data['profile_image'] ?? null;
        }
    }

    /**
     * Vrací aktuální stav úkolu.
     */
    public function getState(): ?ChoreStateInterface
    {
        return ChoreStateFactory::create($this->status);
    }

    /**
     * Zkontroluje, zda lze úkol dokončit.
     */
    public function canComplete(): bool
    {
        $state = $this->getState();
        return $state ? $state->canComplete() : false;
    }

    /**
     * Zkontroluje, zda lze úkol odmítnout.
     */
    public function canReject(): bool
    {
        $state = $this->getState();
        return $state ? $state->canReject() : false;
    }

    /**
     * Dokončí úkol pomocí State Pattern.
     */
    public function complete(): bool
    {
        if (!$this->canComplete()) {
            return false;
        }

        $state = $this->getState();
        return $state ? $state->complete($this->id) : false;
    }

    /**
     * Odmítne úkol pomocí State Pattern.
     */
    public function reject(): bool
    {
        if (!$this->canReject()) {
            return false;
        }

        $state = $this->getState();
        return $state ? $state->reject($this->id) : false;
    }

    /**
     * Získá data jako pole pro předání do view.
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'chore_id' => $this->chore_id,
            'status' => $this->status,
            'assigned_at' => $this->assigned_at,
            'completed_at' => $this->completed_at,
            'title' => $this->title,
            'description' => $this->description,
            'points' => $this->points,
            'category_name' => $this->category_name,
            'username' => $this->username,
            'profile_image' => $this->profile_image
        ];
    }
}
