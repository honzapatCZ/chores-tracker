<?php
namespace App\Models;

use App\States\ChoreStateFactory;

/**
 * Model pro přiřazené úkoly (user_chores).
 * Business logika - data access je v UserChoreRepository.
 */
class UserChore
{
    public $id;
    public $user_id;
    public $chore_id;
    public $status;
    public $assigned_at;
    public $completed_at;
    public $rating;

    public function __construct($data = [])
    {
        if (!empty($data)) {
            $this->id = $data['id'] ?? null;
            $this->user_id = $data['user_id'] ?? null;
            $this->chore_id = $data['chore_id'] ?? null;
            $this->status = $data['status'] ?? 'in_progress';
            $this->assigned_at = $data['assigned_at'] ?? null;
            $this->completed_at = $data['completed_at'] ?? null;
            $this->rating = $data['rating'] ?? null;
        }
    }

    /**
     * Vrací aktuální stav úkolu.
     */
    public function getState()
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
     * Získá data jako pole pro předání do view.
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
            'rating' => $this->rating
        ];
    }
}
