<?php

namespace App\Http\Controllers;

use App\Services\ProjectService;
use Illuminate\Http\Request;

class ProjectController extends Controller
{


    public function __construct(protected ProjectService $projectService){}

    public function index()
    {
        $projects = $this->projectService->getAllProjects();
        return response()->json($projects);
    }

    public function show($id)
    {
        $project = $this->projectService->getProjectById($id);
        return response()->json($project);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $project = $this->projectService->createProject($validated);
        return response()->json($project, 201);
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $project = $this->projectService->updateProject($id, $validated);
        return response()->json($project);
    }

    public function destroy($id)
    {
        $this->projectService->deleteProject($id);
        return response()->json(null, 204);
    }

    public function pendingProjects()
    {
        $projects = $this->projectService->getProjectsWithPendingTasks();
        return response()->json($projects);
    }
}
