<?php
namespace App\Repositories;

/**
 * Interface pro všechny repozitáře.
 * Definuje základní CRUD operace.
 */
interface RepositoryInterface
{
    /**
     * Najde entitu podle ID.
     */
    public function find($id);

    /**
     * Najde všechny entity.
     */
    public function getAll();

    /**
     * Vytvoří novou entitu.
     */
    public function create(array $data);

    /**
     * Aktualizuje existující entitu.
     */
    public function update($id, array $data);

    /**
     * Odstraní entitu.
     */
    public function delete($id);

    /**
     * Zjistí počet entit.
     */
    public function count();
}
