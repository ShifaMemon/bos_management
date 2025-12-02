<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Carbon\Carbon;
use DB;
use Exception;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Throwable;

class ProjectController extends Controller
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
    public function store(Request $request)
    {
        $request->validate([
            'title'      => 'required|string',
            'client'     => 'required|string',
            'start_date' => 'required|date',
            'end_date'   => 'required|date',
            'status'     => 'required|in:pending,in_progress,completed',
        ]);
        try {
            DB::beginTransaction();
            $project = Project::create([
                "user_id"    => auth()->user()->id ?? 0,
                "title"      => $request->title,
                "client"     => $request->client,
                "start_date" => Carbon::parse($request->start_date)->format('y-m-d'),
                "end_date"   => Carbon::parse($request->end_date)->format('y-m-d'),
                "status"     => $request->status,
            ]);
            DB::commit();
            return response()->json([$project, 'message' => 'success'], 201);
        } catch (Exception | Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage()], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Project $project)
    {
        $this->authorize('view', $project);
        $project->load('tasks');
        return response()->json($project, 201);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Project $project)
    {
        $this->authorize('update', $project);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Project $project)
    {
        $this->authorize('delete', Project::class);
    }

}
