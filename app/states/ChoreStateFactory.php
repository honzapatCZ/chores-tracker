<?php
namespace App\States;

use App\Core\Container;

/**
 * Factory for chore states (Factory Pattern)
 * 
 * Manages the creation and return of the correct states.
 * Uses DI Container for dependency injection.
 * 
 * @package App\States
 * @version 1.0
 */
class ChoreStateFactory
{
    /**
     * DI Container instance
     * 
     * @var Container|null
     */
    private static ?Container $container = null;

    /**
     * Sets the DI Container for state creation.
     * 
     * @param Container $container The DI Container instance
     * @return void
     */
    public static function setContainer(Container $container): void
    {
        self::$container = $container;
    }

    /**
     * Creates a state by name.
     * 
     * @param string $stateName The state name (in_progress, completed, rejected)
     * @return ChoreStateInterface The created state instance
     */
    public static function create(string $stateName): ChoreStateInterface
    {
        if (self::$container === null) {
            // Fallback to direct instantiation if container is not set
            return self::createWithoutContainer($stateName);
        }

        switch ($stateName) {
            case 'in_progress':
                return self::$container->make(InProgressState::class);
            case 'completed':
                return self::$container->make(CompletedState::class);
            case 'rejected':
                return self::$container->make(RejectedState::class);
            default:
                return self::$container->make(InProgressState::class);
        }
    }

    /**
     * Creates a state without container (fallback).
     * 
     * @param string $stateName The state name
     * @return ChoreStateInterface The created state instance
     */
    private static function createWithoutContainer(string $stateName): ChoreStateInterface
    {
        switch ($stateName) {
            case 'in_progress':
                return new InProgressState();
            case 'completed':
                return new CompletedState();
            case 'rejected':
                return new RejectedState();
            default:
                return new InProgressState();
        }
    }

    /**
     * Returns all available states.
     * 
     * @return array<string, ChoreStateInterface> Array of all state instances
     */
    public static function getAll(): array
    {
        if (self::$container === null) {
            return [
                'in_progress' => new InProgressState(),
                'completed' => new CompletedState(),
                'rejected' => new RejectedState()
            ];
        }

        return [
            'in_progress' => self::$container->make(InProgressState::class),
            'completed' => self::$container->make(CompletedState::class),
            'rejected' => self::$container->make(RejectedState::class)
        ];
    }
}
