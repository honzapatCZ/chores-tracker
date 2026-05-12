<?php
namespace App\Repositories;

/**
 * Generic interface for all repositories.
 * Uses PHPDoc generics for type safety.
 * 
 * @template T The entity type this repository manages
 */
interface IRepository
{
    /**
     * Finds an entity by its ID.
     *
     * @param int $id The entity ID
     * @return T|null The entity or null if not found
     */
    public function find(int $id): ?object;

    /**
     * Gets all entities with optional filters.
     *
     * @param array<string, mixed> $filters Optional filters
     * @return array<int, T> Array of entities
     */
    public function getAll(array $filters = []): array;

    /**
     * Creates a new entity.
     *
     * @param T $entity The entity to create
     * @return int The ID of the created entity
     */
    public function create(object $entity): int;

    /**
     * Updates an existing entity.
     *
     * @param T $entity The entity to update
     * @return bool True if successful
     */
    public function update(object $entity): bool;

    /**
     * Deletes an entity by ID.
     *
     * @param int $id The entity ID to delete
     * @return bool True if successful
     */
    public function delete(int $id): bool;

    /**
     * Counts entities.
     *
     * @return int The count of entities
     */
    public function count(): int;
}

/**
 * Legacy interface alias for backward compatibility.
 * @deprecated Use IRepository instead
 */
interface RepositoryInterface extends IRepository
{
}
