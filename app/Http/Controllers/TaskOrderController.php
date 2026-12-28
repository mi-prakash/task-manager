<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TaskOrderController extends Controller
{
    /**
     * Update the priority of tasks based on their new order.
     */
    public function __invoke(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'project_id' => ['present', 'nullable', 'integer', 'exists:projects,id'],
            'task_ids' => ['required', 'array', 'min:1'],
            'task_ids.*' => ['required', 'integer', 'distinct', 'exists:tasks,id'],
        ]);

        $projectId = isset($validated['project_id'])
            ? (int) $validated['project_id']
            : null;

        $taskIds = array_map('intval', $validated['task_ids']);

        DB::transaction(function () use ($projectId, $taskIds): void {
            $existingIds = Task::query()
                ->where('project_id', $projectId)
                ->orderBy('priority')
                ->orderBy('id')
                ->lockForUpdate()
                ->pluck('id')
                ->map(fn ($id) => (int) $id)
                ->all();

            // Ensure the submitted order contains every task in this project.
            $submittedIds = $taskIds;
            $expectedIds = $existingIds;

            sort($submittedIds);
            sort($expectedIds);

            if ($submittedIds !== $expectedIds) {
                throw ValidationException::withMessages([
                    'task_ids' => 'The submitted task order is invalid. Please refresh and try again.',
                ]);
            }

            foreach ($taskIds as $index => $taskId) {
                Task::query()
                    ->whereKey($taskId)
                    ->update([
                        'priority' => $index + 1,
                    ]);
            }
        });

        return response()->json([
            'message' => 'Task priorities updated successfully.',
        ]);
    }
}
