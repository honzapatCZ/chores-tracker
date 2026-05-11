<?php
namespace App\States;

use App\Repositories\UserChoreRepository;
use App\Repositories\UserRepository;

/**
 * Stav: Úkol v přiřazení (in_progress).
 * Uživatel právě pracuje na úkolu.
 */
class InProgressState implements ChoreStateInterface
{
    private $userChoreRepository;
    private $userRepository;

    public function __construct()
    {
        $this->userChoreRepository = new UserChoreRepository();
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
    public function complete($userChoreId)
    {
        // Přechod na completed stav
        $this->userChoreRepository->complete($userChoreId);
        
        // Získání dat o přiřazení pro přidání bodů
        $assignment = $this->userChoreRepository->find($userChoreId);
        if ($assignment) {
            $this->userRepository->incrementPoints($assignment['user_id'], $assignment['points']);
        }
        
        return true;
    }

    /**
     * Zpracuje odmítnutí úkolu.
     */
    public function reject($userChoreId)
    {
        // Přechod na rejected stav
        $this->userChoreRepository->reject($userChoreId);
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
