<?php
namespace App\States;

/**
 * Completed State - chore has been successfully completed
 * 
 * Terminal state for chores that have been completed by the user.
 * No dependencies needed as this is a terminal state.
 * 
 * @package App\States
 * @version 1.0
 */
class CompletedState implements ChoreStateInterface
{
    /**
     * Constructor - no dependencies needed for terminal state.
     */
    public function __construct()
    {
        // No dependencies needed - completed state is terminal
    }

    /**
     * Vrací název stavu.
     */
    public function getName()
    {
        return 'Dokončeno';
    }

    /**
     * Vrací popis stavu.
     */
    public function getDescription()
    {
        return 'Úkol byl úspěšně dokončen a uživatel získal body';
    }

    /**
     * Zjistí, zda je možné úkol dokončit.
     */
    public function canComplete()
    {
        return false;
    }

    /**
     * Zjistí, zda je možné úkol odmítnout.
     */
    public function canReject()
    {
        return false;
    }

    /**
     * Zpracuje dokončení úkolu.
     */
    public function complete($choreAssignmentId)
    {
        // Already completed, do nothing
        return false;
    }

    /**
     * Zpracuje odmítnutí úkolu.
     */
    public function reject($choreAssignmentId)
    {
        // Cannot reject an already completed chore
        return false;
    }

    /**
     * Vrací CSS třídu pro stylování stavu.
     */
    public function getCssClass()
    {
        return 'badge-success';
    }
}
