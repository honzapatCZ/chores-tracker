<?php
namespace App\Builders;

/**
 * Builder Interface
 * 
 * Defines the contract for builder classes.
 * 
 * @package App\Builders
 * @version 1.0
 */
interface BuilderInterface
{
    /**
     * Builds and returns the final object.
     * 
     * @return mixed The built object
     */
    public function build();
}
