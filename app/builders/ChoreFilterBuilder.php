<?php

namespace App\Builders;

/**
 * ChoreFilterBuilder
 * 
 * Builder Pattern implementation for chore filter arrays.
 * Provides fluent interface for building complex filter conditions.
 */
class ChoreFilterBuilder implements BuilderInterface
{
    /**
     * @var array Filter conditions
     */
    private array $filters = [];

    /**
     * Create a new builder instance
     * 
     * @return self
     */
    public static function create(): self
    {
        return new self();
    }

    /**
     * Add search filter
     * 
     * @param string $search Search term for title/description
     * @return self
     */
    public function withSearch(string $search): self
    {
        if (!empty($search)) {
            $this->filters['search'] = $search;
        }
        return $this;
    }

    /**
     * Add category filter
     * 
     * @param int $categoryId Category ID
     * @return self
     */
    public function withCategory(int $categoryId): self
    {
        if ($categoryId > 0) {
            $this->filters['category_id'] = $categoryId;
        }
        return $this;
    }

    /**
     * Add inactive filter
     * 
     * @param bool $showInactive Whether to show inactive chores
     * @return self
     */
    public function withInactive(bool $showInactive): self
    {
        if (!$showInactive) {
            $this->filters['is_active'] = true;
        }
        return $this;
    }

    /**
     * Add limit filter
     * 
     * @param int $limit Maximum number of results
     * @return self
     */
    public function withLimit(int $limit): self
    {
        if ($limit > 0) {
            $this->filters['limit'] = $limit;
        }
        return $this;
    }

    /**
     * Add offset filter
     * 
     * @param int $offset Number of results to skip
     * @return self
     */
    public function withOffset(int $offset): self
    {
        if ($offset >= 0) {
            $this->filters['offset'] = $offset;
        }
        return $this;
    }

    /**
     * Build and return the filter array
     * 
     * @return array Complete filter conditions
     */
    public function build(): array
    {
        return $this->filters;
    }

    /**
     * Reset the builder to initial state
     * 
     * @return self
     */
    public function reset(): self
    {
        $this->filters = [];
        return $this;
    }
}
