<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    // Display all projects
    public function index()
    {
        $projects = Project::all()->map(function ($project) {
            return [
                'id' => $project->id,
                'title' => $project->title,
                'location' => $project->location,
                'country' => $project->country,
                'country_code' => $project->country_code,
                'year' => (string) $project->year,
                'status' => $project->status,
                'description' => $project->description,
                'result' => $project->result,
                'coordinates' => [
                    (float) $project->latitude,
                    (float) $project->longitude,
                ],
            ];
        });

        return view('project', compact('projects'));
    }

    // Store a new project
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'country' => 'required|string|max:255',
            'country_code' => ['nullable', 'string', 'size:2'],
            'year' => 'required|integer',
            'status' => 'required|string',
            'description' => 'required|string',
            'result' => 'required|string',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
        ]);

        $project = Project::create($validated);

        return response()->json([
            'message' => 'Project created successfully.',
            'id' => $project->id,
        ]);
    }

    // Update an existing project
    public function update(Request $request, Project $project)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'country' => 'required|string|max:255',
            'country_code' => ['nullable', 'string', 'size:2'],
            'year' => 'required|integer',
            'status' => 'required|string',
            'description' => 'required|string',
            'result' => 'required|string',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
        ]);

        $project->update($validated);

        return response()->json([
            'message' => 'Project updated successfully.',
        ]);
    }

    // Delete a project
    public function destroy(Project $project)
    {
        $project->delete();

        return redirect()->route('project')
            ->with('success', 'Project deleted successfully!');
    }
}
