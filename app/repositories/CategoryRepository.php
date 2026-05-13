<?php
namespace App\Repositories;

use App\Core\Database;
use App\Models\Category;

/**
 * Repository for chore categories.
 * Handles all data access for categories.
 * 
 * @implements IRepository<Category>
 */
class CategoryRepository implements IRepository
{
    private Database $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    /**
     * Finds a category by ID.
     */
    public function find(int $id): ?Category
    {
        $data = $this->db->fetch("SELECT * FROM categories WHERE id = ?", [$id]);
        return $data ? new Category($data) : null;
    }

    /**
     * Gets all categories.
     *
     * @param array<string, mixed> $filters
     * @return array<int, Category>
     */
    public function getAll(array $filters = []): array
    {
        $results = $this->db->fetchAll("SELECT * FROM categories ORDER BY name ASC");
        return array_map(function($data) {
            return new Category($data);
        }, $results);
    }

    /**
     * Creates a new category.
     */
    public function create(object $category): int
    {
        $data = $category->toArray();
        return $this->db->insert('categories', $data);
    }

    /**
     * Updates a category.
     */
    public function update(object $category): bool
    {
        $data = $category->toArray();
        return $this->db->update('categories', $data, 'id = :id', ['id' => $category->id]);
    }

    /**
     * Deletes a category.
     */
    public function delete(int $id): bool
    {
        return (bool) $this->db->delete('categories', 'id = ?', [$id]);
    }

    /**
     * Finds a category by name.
     */
    public function findByName(string $name): ?Category
    {
        $data = $this->db->fetch("SELECT * FROM categories WHERE name = ?", [$name]);
        return $data ? new Category($data) : null;
    }

    /**
     * Finds a category by name or creates it if it doesn't exist.
     */
    public function findOrCreateByName(string $name): int
    {
        $category = $this->findByName($name);
        if ($category) {
            return $category->id;
        }

        $category = new Category(['name' => $name]);
        return $this->create($category);
    }

    /**
     * Counts categories.
     */
    public function count(): int
    {
        $result = $this->db->fetch('SELECT COUNT(*) as count FROM categories');
        return (int) ($result['count'] ?? 0);
    }
}