<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Task;
use Carbon\Carbon;
use DB;
use Exception;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Throwable;

class TaskController extends Controller
{
    use AuthorizesRequests;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Project $project)
    {
        // Authorize the user based on a policy
        $this->authorize('createTask', [Project::class, $project]);

        // Validate the request data (Laravel automatically handles the validation failure)
        $validate_data = $request->validate([
            'title'         => 'required|string',
            'deadline'      => 'required|date',
            'assigned_user' => 'required|exists:users,id',
            'status'        => 'required|in:pending,in_progress,completed',
        ]);

        try {
            // Begin a database transaction
            DB::beginTransaction();

            // Create the task
            $task = Task::create([
                'title'         => $request->title,
                'deadline'      => Carbon::parse($request->deadline)->format('Y-m-d'), // Correct date format
                'assigned_user' => $request->assigned_user,
                'status'        => $request->status,
                'project_id'    => $project->id, // Correct the typo from $poject to $project
            ]);

            // Dispatch the job to send an email notification
            dispatch(new \App\Jobs\SendTaskEmailNotification($task));

            // Commit the transaction
            DB::commit();

            // Return success response with the task data
            return response()->json([
                'data'    => $task,
                'message' => 'Task created successfully.',
            ], 201);

        } catch (Exception | Throwable $th) {
            // Rollback the transaction in case of error
            DB::rollBack();

            // Return error response with the exception message
            return response()->json([
                'message' => $th->getMessage(),
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Task $task)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Task $task)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Task $task)
    {
        //
    }
}
