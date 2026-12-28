import 'bootstrap';
import 'bootstrap/dist/css/bootstrap.min.css';
import Sortable from 'sortablejs';

document.addEventListener('DOMContentLoaded', () => {
    const taskList = document.getElementById('task-list');

    if (!taskList || taskList.dataset.reorderEnabled !== 'true') {
        return;
    }

    const projectId = taskList.dataset.projectId;
    const reorderUrl = taskList.dataset.reorderUrl;
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

    Sortable.create(taskList, {
        animation: 150,
        handle: '.drag-handle',
        ghostClass: 'sortable-ghost',
        chosenClass: 'sortable-chosen',

        onEnd: async () => {
            const taskIds = Array.from(taskList.children)
                .map((task) => Number(task.dataset.taskId));

            try {
                const response = await fetch(reorderUrl, {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    body: JSON.stringify({
                        project_id: projectId === ''
                            ? null
                            : Number(projectId),
                        task_ids: taskIds,
                    }),
                });

                if (!response.ok) {
                    throw new Error('Unable to save task order.');
                }

                taskList.querySelectorAll('.task-priority')
                    .forEach((element, index) => {
                        element.textContent = `#${index + 1}`;
                    });

            } catch (error) {
                alert(`${error.message} The page will reload.`);
                window.location.reload();
            }
        },
    });
});