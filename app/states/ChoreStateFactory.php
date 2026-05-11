<?php
namespace App\States;

/**
 * Továrna na stavy (Factory Pattern).
 * Spravuje vytváření a vrácení správných stavů.
 */
class ChoreStateFactory
{
    /**
     * Vytvoří stav podle jména.
     */
    public static function create($stateName)
    {
        switch ($stateName) {
            case 'in_progress':
                return new InProgressState();
            case 'completed':
                return new CompletedState();
            case 'rejected':
                return new RejectedState();
            default:
                return new InProgressState();
        }
    }

    /**
     * Vrací všechny dostupné stavy.
     */
    public static function getAll()
    {
        return [
            'in_progress' => new InProgressState(),
            'completed' => new CompletedState(),
            'rejected' => new RejectedState()
        ];
    }
}
