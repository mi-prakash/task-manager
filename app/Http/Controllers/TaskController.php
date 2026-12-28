<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class TaskController extends Controller
{
    /**
     * Display a listing of the tasks.
     */
    public function index(Request $request): View
    {
        $projects = Project::query()
            ->orderBy('name')
            ->get();

        $selectedProjectId = $request->query('project_id');

        $tasks = Task::query()
            ->with('project')
            ->when(
                $selectedProjectId !== null,
                fn ($query) => $selectedProjectId === 'unassigned'
                    ? $query->whereNull('project_id')
                    : $query->where('project_id', $selectedProjectId)
            )
            ->orderBy('priority')
            ->orderBy('id')
            ->get();

        return view('tasks.index', compact(
            'tasks',
            'projects',
            'selectedProjectId'
        ));
    }

    /**
     * Show the form for creating a new task.
     */
    public function create(): View
    {
        $projects = Project::query()
            ->orderBy('name')
            ->get();

        return view('tasks.create', compact('projects'));
    }

    /**
     * Store a newly created task in storage.
     */
    public function store(StoreTaskRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $projectId = isset($validated['project_id'])
            ? (int) $validated['project_id']
            : null;

        DB::transaction(function () use ($validated, $projectId): void {
            $lastPriority = Task::query()
                ->where('project_id', $projectId)
                ->max('priority');

            Task::create([
                'name' => $validated['name'],
                'project_id' => $projectId,
                'priority' => ($lastPriority ?? 0) + 1,
            ]);
        });

        return redirect()
            ->route('tasks.index', $this->projectRedirectParameter($projectId))
            ->with('success', 'Task created successfully.');
    }

    /**
     * Show the form for editing the specified task.
     */
    public function edit(Task $task): View
    {
        $projects = Project::query()
            ->orderBy('name')
            ->get();

        return view('tasks.edit', compact('task', 'projects'));
    }

    /**
     * Update the specified task in storage.
     */
    public function update(UpdateTaskRequest $request, Task $task): RedirectResponse
    {
        $validated = $request->validated();

        $newProjectId = isset($validated['project_id'])
            ? (int) $validated['project_id']
            : null;

        DB::transaction(function () use ($task, $validated, $newProjectId): void {
            $oldProjectId = $task->project_id;

            $task->update([
                'name' => $validated['name'],
                'project_id' => $newProjectId,
            ]);

            if ($oldProjectId !== $newProjectId) {
                $this->normalizePriorities($oldProjectId);

                $lastPriority = Task::query()
                    ->where('project_id', $newProjectId)
                    ->where('id', '!=', $task->id)
                    ->max('priority');

                $task->update([
                    'priority' => ($lastPriority ?? 0) + 1,
                ]);
            }
        });

        return redirect()
            ->route('tasks.index', $this->projectRedirectParameter($newProjectId))
            ->with('success', 'Task updated successfully.');
    }

    /**
     * Remove the specified task from storage.
     */
    public function destroy(Task $task): RedirectResponse
    {
        $projectId = $task->project_id;

        DB::transaction(function () use ($task, $projectId): void {
            $task->delete();

            $this->normalizePriorities($projectId);
        });

        return redirect()
            ->route('tasks.index', $this->projectRedirectParameter($projectId))
            ->with('success', 'Task deleted successfully.');
    }

    /**
     * Reassign consecutive priorities to the tasks in a project.
     */
    private function normalizePriorities(?int $projectId): void
    {
        $tasks = Task::query()
            ->where('project_id', $projectId)
            ->orderBy('priority')
            ->orderBy('id')
            ->get();

        foreach ($tasks as $index => $task) {
            $task->update([
                'priority' => $index + 1,
            ]);
        }
    }

    /**
     * Get the project filter parameter for the redirect.
     *
     * @return array<string, int|string>
     */
    private function projectRedirectParameter(?int $projectId): array
    {
        return $projectId === null
            ? ['project_id' => 'unassigned']
            : ['project_id' => $projectId];
    }
}
