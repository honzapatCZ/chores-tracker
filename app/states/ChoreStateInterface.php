<?php
namespace App\States;

/**
 * Interface pro stavy životního cyklu úkolů přiřazeného uživateli.
 * Definuje chování v různých stavech.
 */
interface ChoreStateInterface
{
    /**
     * Vrací název stavu.
     */
    public function getName();

    /**
     * Vrací popis stavu.
     */
    public function getDescription();

    /**
     * Zjistí, zda je možné úkol dokončit.
     */
    public function canComplete();

    /**
     * Zjistí, zda je možné úkol odmítnout.
     */
    public function canReject();

    /**
     * Zpracuje dokončení úkolu.
     */
    public function complete($choreAssignmentId);

    /**
     * Zpracuje odmítnutí úkolu.
     */
    public function reject($choreAssignmentId);

    /**
     * Vrací CSS třídu pro stylování stavu.
     */
    public function getCssClass();
}
