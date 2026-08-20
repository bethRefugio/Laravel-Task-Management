<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\Request;

class HomeController extends Controller
{

    public function index(Request $request)
    {
        $projects = Project::getAllProjects();
        $projectFilter = $request->input('projectFilter', 'all');
        $statusFilter = $request->string('statusFilter', 'all')->toString();
        $projectId = ctype_digit((string) $projectFilter) ? (int) $projectFilter : null;

        $tasks = Task::getAllTasksWithFilters([
            'project' => $projectId > 0 ? $projectId : null,
            'is_completed' => in_array($statusFilter, ['completed', 'incomplete'], true)
                ? (int) ($statusFilter === 'completed')
                : null,
        ]);

        return view('home.home', compact('projects', 'tasks', 'projectFilter', 'statusFilter'));
    }
}
