<?php
namespace App\Repositories;

use App\Core\Database;

/**
 * Repozitář pro kategorie úkolů.
 * Zajišťuje veškerý přístup k datům pro kategorie.
 */
class CategoryRepository implements RepositoryInterface
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    /**
     * Najde kategorii podle ID.
     */
    public function find($id)
    {
        return $this->db->fetch("SELECT * FROM categories WHERE id = ?", [$id]);
    }

    /**
     * Získá všechny kategorie.
     */
    public function getAll()
    {
        return $this->db->fetchAll("SELECT * FROM categories ORDER BY name ASC");
    }

    /**
     * Vytvoří novou kategorii.
     */
    public function create(array $data)
    {
        return $this->db->insert('categories', $data);
    }

    /**
     * Aktualizuje kategorii.
     */
    public function update($id, array $data)
    {
        return $this->db->update('categories', $data, 'id = :id', ['id' => $id]);
    }

    /**
     * Odstraní kategorii.
     */
    public function delete($id)
    {
        return $this->db->delete('categories', 'id = ?', [$id]);
    }

    /**
     * Zjistí počet kategorií.
     */
    public function count()
    {
        $result = $this->db->query('SELECT COUNT(*) as count FROM categories');
        return $result[0]['count'] ?? 0;
    }
}