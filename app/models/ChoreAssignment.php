<?php
namespace App\Models;

use App\States\ChoreStateFactory;
use App\States\ChoreStateInterface;

/**
 * Model for assigned chores (user_chores).
 * Business logic - data access is in ChoreAssignmentRepository.
 * 
 * Contains only columns from user_chores table.
 * Related data is accessed via associated objects ($chore, $user).
 */
class ChoreAssignment
{
    // Columns from user_chores table
    public ?int $id = null;
    public ?int $user_id = null;
    public ?int $chore_id = null;
    public string $status = 'in_progress';
    public ?string $assigned_at = null;
    public ?string $completed_at = null;

    // Associated objects (loaded by repository)
    public ?Chore $chore = null;
    public ?User $user = null;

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
        }
    }

    /**
     * Returns the current state of the chore.
     */
    public function getState(): ?ChoreStateInterface
    {
        return ChoreStateFactory::create($this->status);
    }

    /**
     * Checks if the chore can be completed.
     */
    public function canComplete(): bool
    {
        $state = $this->getState();
        return $state ? $state->canComplete() : false;
    }

    /**
     * Checks if the chore can be rejected.
     */
    public function canReject(): bool
    {
        $state = $this->getState();
        return $state ? $state->canReject() : false;
    }

    /**
     * Completes the chore using State Pattern.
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
     * Rejects the chore using State Pattern.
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
     * Gets data as an array for the view.
     * Only includes columns from user_chores table.
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'chore_id' => $this->chore_id,
            'status' => $this->status,
            'assigned_at' => $this->assigned_at,
            'completed_at' => $this->completed_at
        ];
    }

    /**
     * Gets chore title (from associated chore object).
     */
    public function getTitle(): string
    {
        return $this->chore ? $this->chore->title : '';
    }

    /**
     * Gets chore description (from associated chore object).
     */
    public function getDescription(): string
    {
        return $this->chore ? $this->chore->description : '';
    }

    /**
     * Gets chore points (from associated chore object).
     */
    public function getPoints(): int
    {
        return $this->chore ? $this->chore->points : 0;
    }

    /**
     * Gets category name (from associated chore object).
     */
    public function getCategoryName(): ?string
    {
        return $this->chore ? $this->chore->category_name : null;
    }

    /**
     * Gets username (from associated user object).
     */
    public function getUsername(): ?string
    {
        return $this->user ? $this->user->username : null;
    }

    /**
     * Gets profile image (from associated user object).
     */
    public function getProfileImage(): ?string
    {
        return $this->user ? $this->user->profile_image : null;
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
