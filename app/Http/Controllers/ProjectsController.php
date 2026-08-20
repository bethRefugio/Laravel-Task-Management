<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;
use App\Models\Task;
use Illuminate\Support\Facades\DB;

class ProjectsController extends Controller
{

    public function insert(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'color' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
        ]);

        Project::createProject($validatedData);

        // Redirect to the home index page after creating a new project
        return redirect()->route('home.index');
    }


    public function update(Request $request, $id)
    {
        $project = Project::find($id);

        if (!$project) {
            // If project not found, abort with 404 error
            abort(404, 'Project not found.');
        }

        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'color' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
        ]);

        $project->updateProject($validatedData);

        // Redirect or show a message indicating successful update
        return redirect()->route('home.index');
    }


    public function delete($id)
    {
        $project = Project::find($id);

        if (!$project) {
            // If project not found, abort with 404 error
            abort(404, 'Project not found.');
        }

        DB::transaction(function () use ($project): void {
            Task::where('project', $project->id)->delete();
            $project->delete();
        });

        // Redirect or show a message indicating successful deletion
        return redirect()->route('home.index');
    }
}
