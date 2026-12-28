@extends('layouts.app')

@section('title', 'Edit Task')

@section('content')
    <div class="mb-4">
        <a href="{{ route('tasks.index') }}"
            class="text-decoration-none text-secondary">
            ← Back to Tasks
        </a>
    </div>

    <div class="app-card form-card">
        <h3 class="fw-bold mb-2">Edit Task</h3>
        <p class="text-secondary mb-4">Update your task details.</p>

        <form action="{{ route('tasks.update', $task) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label for="name" class="form-label fw-semibold">Task Name</label>

                <input
                    type="text"
                    name="name"
                    id="name"
                    class="form-control @error('name') is-invalid @enderror"
                    value="{{ old('name', $task->name) }}"
                    maxlength="255"
                    required
                    autofocus
                >

                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label for="project_id" class="form-label fw-semibold">Project</label>

                <select name="project_id" id="project_id"
                    class="form-select @error('project_id') is-invalid @enderror">

                    <option value="">No Project (Unassigned)</option>

                    @foreach ($projects as $project)
                        <option value="{{ $project->id }}"
                            @selected(old('project_id', $task->project_id) == $project->id)>
                            {{ $project->name }}
                        </option>
                    @endforeach
                </select>

                @error('project_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('tasks.index') }}"
                    class="btn btn-light border">
                    Cancel
                </a>

                <button type="submit" class="btn btn-primary px-4">
                    Save Changes
                </button>
            </div>
        </form>
    </div>
@endsection
