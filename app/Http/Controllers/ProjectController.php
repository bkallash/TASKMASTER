<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProjectController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $projects = $user ? $user->projects()->withCount('tasks')->get() : collect();
        return view('dashboard.project.index', compact('projects'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('projects.index')->with('error', 'Unauthorized');
        }

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'accent' => 'nullable|in:red,orange,yellow,green,cyan,blue,indigo,purple',
        ]);

        // Extract tags from description using #tag format
        $descriptionTags = [];
        if (!empty($data['description'])) {
            preg_match_all('/#([A-Za-z0-9_-]+)/', $data['description'], $matches);
            $descriptionTags = $matches[1] ?? [];
        }

        // Map form field 'name' to model field 'title'
        $projectData = [
            'title' => $data['name'],
            'description' => $data['description'] ?? '',
            'color' => $data['accent'] ?? 'red',
            'user_id' => $user->id,
            'tags' => array_values(array_unique($descriptionTags)),
        ];

        $project = Project::create($projectData);

        if ($request->expectsJson()) {
            return response()->json(['project' => $project]);
        }

        return redirect()->route('projects.index')->with('success', 'Project created successfully.');
    }

    public function show(string $project)
    {
        $project = Project::with('tasks')->findOrFail($project);
        return view('dashboard.project.show', compact('project'));
    }

    public function destroy(string $id)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $project = Project::where('id', $id)->where('user_id', $user->id)->firstOrFail();

        $project->delete();

        if (request()->expectsJson()) {
            return response()->json(['deleted' => true]);
        }

        return redirect()->route('projects.index')->with('success', 'Project deleted successfully.');
    }
}
