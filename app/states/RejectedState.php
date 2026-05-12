<?php
namespace App\States;

/**
 * Stav: Úkol odmítnut (rejected).
 * Uživatel odmítl úkol nebo jej nedokončil včas.
 */
class RejectedState implements ChoreStateInterface
{
    public function __construct()
    {
        // No dependencies needed - rejected state is terminal
    }

    /**
     * Vrací název stavu.
     */
    public function getName()
    {
        return 'Odmítnut';
    }

    /**
     * Vrací popis stavu.
     */
    public function getDescription()
    {
        return 'Uživatel odmítl úkol a neobdržel žádné body';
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
        // Cannot complete a rejected chore
        return false;
    }

    /**
     * Zpracuje odmítnutí úkolu.
     */
    public function reject($choreAssignmentId)
    {
        // Already rejected, do nothing
        return false;
    }

    /**
     * Vrací CSS třídu pro stylování stavu.
     */
    public function getCssClass()
    {
        return 'badge-danger';
    }
}
