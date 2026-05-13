<?php
namespace App\States;

use App\Repositories\ChoreAssignmentRepository;
use App\Repositories\UserRepository;

/**
 * In Progress State - chore is assigned and user is working on it
 * 
 * State for chores that are currently being worked on by a user.
 * Uses Dependency Injection for repositories.
 * 
 * @package App\States
 * @version 1.0
 */
class InProgressState implements ChoreStateInterface
{
    private ChoreAssignmentRepository $choreAssignmentRepository;
    private UserRepository $userRepository;

    /**
     * Constructor with dependency injection.
     * 
     * @param ChoreAssignmentRepository $choreAssignmentRepository Repository for chore assignments
     * @param UserRepository $userRepository Repository for user operations
     */
    public function __construct(
        ChoreAssignmentRepository $choreAssignmentRepository,
        UserRepository $userRepository
    ) {
        $this->choreAssignmentRepository = $choreAssignmentRepository;
        $this->userRepository = $userRepository;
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
            $this->userRepository->incrementPoints($assignment->user_id, $assignment->getPoints());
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
