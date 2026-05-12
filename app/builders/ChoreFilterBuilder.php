<?php
namespace App\Builders;

/**
 * Chore Filter Builder - builds filter arrays for chore queries
 * 
 * Provides a fluent interface for building complex filter arrays
 * that can be passed to ChoreRepository::getAll().
 * 
 * @package App\Builders
 * @version 1.0
 */
class ChoreFilterBuilder implements BuilderInterface
{
    /**
     * Search term for title and description
     * 
     * @var string
     */
    private string $search = '';

    /**
     * Category ID filter
     * 
     * @var int
     */
    private int $categoryId = 0;

    /**
     * Include inactive chores
     * 
     * @var bool
     */
    private bool $includeInactive = false;

    /**
     * Limit for pagination
     * 
     * @var int|null
     */
    private ?int $limit = null;

    /**
     * Offset for pagination
     * 
     * @var int|null
     */
    private ?int $offset = null;

    /**
     * Creates a new builder instance.
     * 
     * @return self The builder instance
     */
    public static function create(): self
    {
        return new self();
    }

    /**
     * Sets the search term.
     * 
     * @param string $search The search term
     * @return self The builder instance for chaining
     */
    public function withSearch(string $search): self
    {
        $this->search = $search;
        return $this;
    }

    /**
     * Sets the category ID filter.
     * 
     * @param int $categoryId The category ID
     * @return self The builder instance for chaining
     */
    public function withCategory(int $categoryId): self
    {
        $this->categoryId = $categoryId;
        return $this;
    }

    /**
     * Sets whether to include inactive chores.
     * 
     * @param bool $includeInactive Whether to include inactive chores
     * @return self The builder instance for chaining
     */
    public function withInactive(bool $includeInactive): self
    {
        $this->includeInactive = $includeInactive;
        return $this;
    }

    /**
     * Sets the limit for pagination.
     * 
     * @param int $limit The limit
     * @return self The builder instance for chaining
     */
    public function withLimit(int $limit): self
    {
        $this->limit = $limit;
        return $this;
    }

    /**
     * Sets the offset for pagination.
     * 
     * @param int $offset The offset
     * @return self The builder instance for chaining
     */
    public function withOffset(int $offset): self
    {
        $this->offset = $offset;
        return $this;
    }

    /**
     * Builds and returns the filter array.
     * 
     * @return array<string, mixed> The filter array
     */
    public function build(): array
    {
        $filters = [];

        if ($this->search !== '') {
            $filters['search'] = $this->search;
        }

        if ($this->categoryId > 0) {
            $filters['category_id'] = $this->categoryId;
        }

        if ($this->includeInactive) {
            $filters['include_inactive'] = true;
        }

        if ($this->limit !== null) {
            $filters['limit'] = $this->limit;
        }

        if ($this->offset !== null) {
            $filters['offset'] = $this->offset;
        }

        return $filters;
    }

    /**
     * Resets the builder to its initial state.
     * 
     * @return self The builder instance for chaining
     */
    public function reset(): self
    {
        $this->search = '';
        $this->categoryId = 0;
        $this->includeInactive = false;
        $this->limit = null;
        $this->offset = null;
        return $this;
    }
}
