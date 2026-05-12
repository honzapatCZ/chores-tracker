<?php
namespace App\Core;

/**
 * Dependency Injection Container
 * 
 * Simple DI Container with automatic dependency resolution via reflection.
 * Supports singleton instances and automatic constructor injection.
 * 
 * @package App\Core
 * @version 1.0
 */
class Container
{
    /**
     * Registered bindings (class => concrete or callback)
     * 
     * @var array<string, mixed>
     */
    private array $bindings = [];

    /**
     * Singleton instances
     * 
     * @var array<string, object>
     */
    private array $instances = [];

    /**
     * Registers a class or callback for dependency resolution.
     * 
     * @param string $abstract The abstract class or interface name
     * @param mixed|null $concrete The concrete implementation or callback
     * @return void
     */
    public function bind(string $abstract, $concrete = null): void
    {
        if ($concrete === null) {
            $concrete = $abstract;
        }
        $this->bindings[$abstract] = $concrete;
    }

    /**
     * Creates or retrieves an instance of the given class.
     * 
     * @param string $abstract The class or interface name
     * @return object The resolved instance
     */
    public function make(string $abstract): object
    {
        // If we already have an instance (singleton), return it
        if (isset($this->instances[$abstract])) {
            return $this->instances[$abstract];
        }

        // Get the concrete implementation
        $concrete = $this->bindings[$abstract] ?? $abstract;

        // If it's a callback, call it
        if (is_callable($concrete)) {
            $instance = $concrete($this);
        } else {
            // Automatic dependency resolution via reflection
            $instance = $this->resolve($concrete);
        }

        // Store as singleton (for Database, Auth, etc.)
        $this->instances[$abstract] = $instance;

        return $instance;
    }

    /**
     * Sets a singleton instance.
     * 
     * @param string $abstract The class or interface name
     * @param object $instance The instance to store
     * @return void
     */
    public function instance(string $abstract, object $instance): void
    {
        $this->instances[$abstract] = $instance;
    }

    /**
     * Resolves a class with automatic dependency injection.
     * 
     * @param string $concrete The class name to resolve
     * @return object The resolved instance
     * @throws \ReflectionException If the class cannot be reflected
     */
    private function resolve(string $concrete): object
    {
        $reflection = new \ReflectionClass($concrete);

        // Get the constructor
        $constructor = $reflection->getConstructor();

        // If no constructor, create instance directly
        if ($constructor === null) {
            return new $concrete();
        }

        // Get constructor parameters
        $parameters = $constructor->getParameters();
        $dependencies = $this->resolveDependencies($parameters);

        // Create instance with dependencies
        return $reflection->newInstanceArgs($dependencies);
    }

    /**
     * Resolves dependencies from constructor parameters.
     * 
     * @param array<\ReflectionParameter> $parameters The constructor parameters
     * @return array<mixed> The resolved dependencies
     */
    private function resolveDependencies(array $parameters): array
    {
        $dependencies = [];

        foreach ($parameters as $parameter) {
            // If parameter has default value, use it
            if ($parameter->isDefaultValueAvailable()) {
                $dependencies[] = $parameter->getDefaultValue();
                continue;
            }

            // Try to resolve the type
            $type = $parameter->getType();
            
            if ($type && !$type->isBuiltin()) {
                // Resolve the dependency recursively
                $dependencies[] = $this->make($type->getName());
            } else {
                // For scalar types, use default value or null
                $dependencies[] = $parameter->isDefaultValueAvailable() 
                    ? $parameter->getDefaultValue() 
                    : null;
            }
        }

        return $dependencies;
    }

    /**
     * Checks if a binding or instance exists.
     * 
     * @param string $abstract The class or interface name
     * @return bool True if exists, false otherwise
     */
    public function has(string $abstract): bool
    {
        return isset($this->bindings[$abstract]) || isset($this->instances[$abstract]);
    }

    /**
     * Clears all instances and bindings.
     * 
     * @return void
     */
    public function flush(): void
    {
        $this->bindings = [];
        $this->instances = [];
    }
}
