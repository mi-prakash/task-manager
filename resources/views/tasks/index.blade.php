@extends('layouts.app')

@section('title', 'My Tasks')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h2 class="fw-bold mb-1">My Tasks</h2>
            <p class="text-secondary mb-0">
                Manage your work and keep everything organized.
            </p>
        </div>

        <a href="{{ route('tasks.create') }}" class="btn btn-primary px-4">
            + Add New Task
        </a>
    </div>

    <div class="app-card p-3 mb-4">
        <form method="GET" action="{{ route('tasks.index') }}"
            class="d-flex flex-wrap align-items-center gap-3">

            <label for="project_id" class="fw-semibold">
                Filter by project:
            </label>

            <select
                name="project_id"
                id="project_id"
                class="form-select"
                style="max-width: 280px;"
                onchange="this.form.submit()"
            >
                <option value="">All Projects</option>

                @foreach ($projects as $project)
                    <option
                        value="{{ $project->id }}"
                        @selected((string) $selectedProjectId === (string) $project->id)
                    >
                        {{ $project->name }}
                    </option>
                @endforeach

                <option
                    value="unassigned"
                    @selected($selectedProjectId === 'unassigned')
                >
                    Unassigned Tasks
                </option>
            </select>
        </form>
    </div>

    <div class="app-card overflow-hidden">
        <div class="d-flex justify-content-between align-items-center p-3 border-bottom">
            <h5 class="fw-bold mb-0">Task List</h5>

            <span class="badge bg-light text-dark">
                {{ $tasks->count() }} {{ Str::plural('task', $tasks->count()) }}
            </span>
        </div>

        @if ($tasks->isNotEmpty())
            <div
                id="task-list"
                data-project-id="{{ $selectedProjectId === 'unassigned' ? '' : $selectedProjectId }}"
                data-reorder-enabled="{{ $selectedProjectId !== null ? 'true' : 'false' }}"
                data-reorder-url="{{ route('tasks.reorder') }}"
            >
                @foreach ($tasks as $task)
                    <div class="task-item" data-task-id="{{ $task->id }}">

                        @if ($selectedProjectId !== null)
                            <span class="drag-handle" title="Drag to reorder">
                                ⠿
                            </span>
                        @else
                            <span
                                class="drag-handle text-light"
                                title="Select a project to reorder"
                            >
                                ⠿
                            </span>
                        @endif

                        <span class="task-priority">
                            #{{ $task->priority }}
                        </span>

                        <div class="flex-grow-1">
                            <div class="task-name">
                                {{ $task->name }}
                            </div>

                            <div class="task-meta">
                                {{ $task->project?->name ?? 'Unassigned' }}
                                &middot;
                                Created {{ $task->created_at->format('M d, Y') }}
                            </div>
                        </div>

                        <div class="d-flex align-items-center gap-2">
                            <a
                                href="{{ route('tasks.edit', $task) }}"
                                class="btn btn-sm btn-outline-secondary"
                            >
                                Edit
                            </a>

                            <form
                                action="{{ route('tasks.destroy', $task) }}"
                                method="POST"
                                onsubmit="return confirm('Are you sure you want to delete this task?')"
                            >
                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    class="btn btn-sm btn-outline-danger"
                                >
                                    Delete
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>

            @if ($selectedProjectId !== null)
                <div class="p-3 bg-light text-secondary small">
                    ↕ Drag tasks using the handle to change their priority.
                </div>
            @else
                <div class="p-3 bg-light text-secondary small">
                    Select a project to enable drag-and-drop task reordering.
                </div>
            @endif
        @else
            <div class="empty-state">
                <h5 class="fw-semibold">No tasks yet</h5>

                <p class="mb-3">
                    Start by creating your first task.
                </p>

                <a href="{{ route('tasks.create') }}" class="btn btn-primary">
                    Create Your First Task
                </a>
            </div>
        @endif
    </div>
@endsection
