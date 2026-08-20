<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;
use App\Models\Project;
use Illuminate\Support\Facades\DB;

class TasksController extends Controller
{

    public function insert(Request $request)
    {
        $validatedData = $request->validate([
            'project' => 'required|exists:projects,id',
            'name' => 'required|string|max:255',
        ]);

        $nextPriority = ((int) Task::where('project', $validatedData['project'])->max('priority')) + 1;
        Task::createTask([
            ...$validatedData,
            'priority' => $nextPriority,
        ]);

        // Redirect to the home index page after creating a new task
        return redirect()->route('home.index');
    }


    public function update(Request $request, $id)
    {
        $task = Task::find($id);

        if (!$task) {
            // If task not found, abort with 404 error
            abort(404, 'Task not found.');
        }

        $validatedData = $request->validate([
            'project' => 'required|exists:projects,id',
            'name' => 'required|string|max:255',
        ]);

        DB::transaction(function () use ($task, $validatedData): void {
            $oldProject = $task->project;
            $task->updateTask($validatedData);

            if ((int) $oldProject !== (int) $validatedData['project']) {
                self::normalizeProjectPriorities($oldProject);
                $task->priority = ((int) Task::where('project', $validatedData['project'])->max('priority')) + 1;
                $task->save();
                self::normalizeProjectPriorities($validatedData['project']);
            }
        });

        // Redirect or show a message indicating successful update
        return redirect()->route('home.index');
    }


    public function delete($id)
    {
        $task = Task::find($id);

        if (!$task) {
            // If task not found, abort with 404 error
            abort(404, 'Task not found.');
        }

        $task->delete();
        self::normalizeProjectPriorities($task->project);

        // Redirect or show a message indicating successful deletion
        return redirect()->route('home.index');
    }


    public function filter(Request $request)
    {
        $filters = $request->only(['project', 'is_completed', 'search']);

        $tasks = Task::getAllTasksWithFilters($filters);

        return view('home.index', compact('tasks'));
    }


    public function toggleCompletion(Request $request, $id)
    {
        $task = Task::find($id);

        if (!$task) {
            // If task not found, return 404 error
            return response()->json(['error' => 'Task not found.'], 404);
        }

        $task->is_completed = !$task->is_completed;
        $task->save();

        // Return the updated status
        return response()->json(['success' => true, 'is_completed' => $task->is_completed]);
    }


    public function updatePriority(Request $request)
    {
        $validated = $request->validate([
            'taskOrder' => 'required|array|min:1',
            'taskOrder.*' => 'integer|distinct|exists:tasks,id',
        ]);

        DB::transaction(function () use ($validated): void {
            $tasks = Task::whereIn('id', $validated['taskOrder'])
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            abort_if($tasks->count() !== count($validated['taskOrder']), 422, 'Invalid task order.');

            foreach ($validated['taskOrder'] as $index => $taskId) {
                $tasks[$taskId]->update(['priority' => $index + 1]);
            }
        });

        return response()->json(['success' => true]);
    }

    private static function normalizeProjectPriorities(int $projectId): void
    {
        Task::where('project', $projectId)
            ->orderBy('priority')
            ->orderBy('id')
            ->get()
            ->each(function (Task $task, int $index): void {
                $task->update(['priority' => $index + 1]);
            });
    }
}
