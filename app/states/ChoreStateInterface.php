<?php
namespace App\States;

/**
 * Interface for chore lifecycle states assigned to a user.
 * Defines behavior in different states.
 */
interface ChoreStateInterface
{
    /**
     * Returns the name of the state.
     */
    public function getName();

    /**
     * Returns the description of the state.
     */
    public function getDescription();

    /**
     * Checks if the chore can be completed.
     */
    public function canComplete();

    /**
     * Checks if the chore can be rejected.
     */
    public function canReject();

    /**
     * Processes chore completion.
     */
    public function complete($choreAssignmentId);

    /**
     * Processes chore rejection.
     */
    public function reject($choreAssignmentId);

    /**
     * Returns the CSS class for styling the state.
     */
    public function getCssClass();
}
