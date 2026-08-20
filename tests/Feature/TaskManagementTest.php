<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_tasks_can_be_created_and_filtered_by_project(): void
    {
        $project = Project::create(['name' => 'Website', 'color' => '#336699']);
        $otherProject = Project::create(['name' => 'Mobile', 'color' => '#993366']);

        $this->post(route('tasks.insert'), [
            'name' => 'Build homepage',
            'project' => $project->id,
        ])->assertRedirect(route('home.index'));

        Task::create(['name' => 'Build app shell', 'project' => $otherProject->id, 'priority' => 1]);

        $this->get(route('home.index', ['projectFilter' => $project->id]))
            ->assertOk()
            ->assertSee('Build homepage')
            ->assertDontSee('Build app shell');
    }

    public function test_reordering_persists_sequential_priorities(): void
    {
        $project = Project::create(['name' => 'Website', 'color' => '#336699']);
        $first = Task::create(['name' => 'First', 'project' => $project->id, 'priority' => 1]);
        $second = Task::create(['name' => 'Second', 'project' => $project->id, 'priority' => 2]);

        $this->postJson(route('tasks.updatePriority'), [
            'taskOrder' => [$second->id, $first->id],
        ])->assertOk()->assertJson(['success' => true]);

        $this->assertSame(1, $second->fresh()->priority);
        $this->assertSame(2, $first->fresh()->priority);
    }
}