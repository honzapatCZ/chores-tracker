<?php

namespace App\Builders;

/**
 * BuilderInterface
 * 
 * Interface for builder classes implementing the Builder Pattern.
 * Defines the contract for building complex objects step by step.
 */
interface BuilderInterface
{
    /**
     * Build and return the final object
     * 
     * @return mixed The built object
     */
    public function build();

    /**
     * Reset the builder to initial state
     * 
     * @return self
     */
    public function reset();
}
