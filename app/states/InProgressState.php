<?php
namespace App\States;

use App\Repositories\ChoreAssignmentRepository;
use App\Repositories\UserRepository;

/**
 * Stav: Úkol v přiřazení (in_progress).
 * Uživatel právě pracuje na úkolu.
 */
class InProgressState implements ChoreStateInterface
{
    private $choreAssignmentRepository;
    private $userRepository;

    public function __construct()
    {
        $this->choreAssignmentRepository = new ChoreAssignmentRepository();
        $this->userRepository = new UserRepository();
    }

    /**
     * Vrací název stavu.
     */
    public function getName()
    {
        return 'V přiřazení';
    }

    /**
     * Vrací popis stavu.
     */
    public function getDescription()
    {
        return 'Úkol je přiřazen a uživatel na něm pracuje';
    }

    /**
     * Zjistí, zda je možné úkol dokončit.
     */
    public function canComplete()
    {
        return true;
    }

    /**
     * Zjistí, zda je možné úkol odmítnout.
     */
    public function canReject()
    {
        return true;
    }

    /**
     * Zpracuje dokončení úkolu.
     */
    public function complete($choreAssignmentId)
    {
        // Transition to completed state
        $this->choreAssignmentRepository->complete($choreAssignmentId);

        // Get assignment data to add points
        $assignment = $this->choreAssignmentRepository->find($choreAssignmentId);
        if ($assignment) {
            $this->userRepository->incrementPoints($assignment->user_id, $assignment->points);
        }

        return true;
    }

    /**
     * Zpracuje odmítnutí úkolu.
     */
    public function reject($choreAssignmentId)
    {
        // Transition to rejected state
        $this->choreAssignmentRepository->reject($choreAssignmentId);
        return true;
    }

    /**
     * Vrací CSS třídu pro stylování stavu.
     */
    public function getCssClass()
    {
        return 'badge-info';
    }
}
