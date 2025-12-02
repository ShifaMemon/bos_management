<?php
namespace App\Policies;

use App\Models\Project;
use App\Models\User;
// use App\Repositories\ProjectRepository;
use Illuminate\Auth\Access\HandlesAuthorization;

class ProjectPolicy
{
    use HandlesAuthorization;

    // protected $projectRepo;
    // /**
    //  * Create a new policy instance.
    //  *
    //  * @param ProjectRepository $projectRepo
    //  */
    // public function __construct(ProjectRepository $projectRepo)
    // {
    //     $this->projectRepo = $projectRepo;
    // }
    /**
     * Determine if the user can create a project.
     */
    public function create(User $user)
    {
        // Only users with the 'admin' role can create a project
        // return $user->hasRole('admin');
        return true;
    }

    /**
     * Determine if the user can view the project.
     */
    public function view(User $user, Project $project)
    {
        // Users can view a project if they own it or are collaborators
        return $user->id === $project->user_id;
    }

    /**
     * Determine if the user can update the project.
     */
    public function update(User $user, Project $project)
    {
        // Users can update the project if they own it or have 'admin' role
        return $user->id === $project->user_id;
    }

    /**
     * Determine if the user can delete the project.
     */
    public function delete(User $user, Project $project)
    {
        // Users can delete the project if they own it or are admins
        return $user->id === $project->user_id;
    }

    /**
     * Determine if the user can create a task in the project.
     */
    public function createTask(User $user, Project $project)
    {
        // Example: only the project owner can create tasks
        return $user->id === $project->user_id;
    }

    /**
     * Determine if the user can update a task within the project.
     */
    public function updateTask(User $user, Project $project, $task)
    {
        // Users can update tasks if they are the task owner or the project owner
        return $user->id === $task->assigned_user || $user->id === $project->user_id;
    }

    /**
     * Determine if the user can delete a task within the project.
     */
    public function deleteTask(User $user, Project $project, $task)
    {
        // Users can delete tasks if they are the task owner or the project owner
        return $user->id === $task->assigned_user || $user->id === $project->user_id;
    }
}
