<?php

namespace App\Builders;

/**
 * IBuilder
 * 
 * Interface for builder classes implementing the Builder Pattern.
 * Defines the contract for building complex objects step by step.
 */
interface IBuilder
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
