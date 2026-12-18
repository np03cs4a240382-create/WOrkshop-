<x-layouts.app title="All Tasks">

    <x-page-header
        title="All Tasks"
        description="Manage and track your tasks">
        <a href="{{ route('tasks.create') }}"
            class="btn btn-primary">
            + Create Task
        </a>
    </x-page-header>

    @if(session('success'))
    <x-alert>
        {{ session('success') }}
    </x-alert>
    @endif

    <div class="form-group">
        <label for="task-search" class="form-label">Search Tasks</label>
        <input type="search" id="task-search" class="form-control"
            placeholder="Search by task title...">
    </div>

    <div class="card">

        <div class="table-wrapper">

            <table>

                <thead>
                    <tr>
                        <th>Task</th>
                        <th>Status</th>
                        <th>Due Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody id="task-results"></tbody>

            </table>

        </div>

    </div>
    <div id="task-pagination" class="actions">
        <button type="button" id="task-previous" class="btn btn-secondary" disabled>
            Previous
        </button>
        <span id="task-page" class="detail-value" style="margin: 0;">Page 1</span>
        <button type="button" id="task-next" class="btn btn-secondary" disabled>
            Next
        </button>
    </div>

    @push('scripts')
    <script>
        let currentTaskPage = 1;
        let lastTaskPage = 1;
        let taskController = null;
        let taskSearchTimeout = null;

        function escapeHtml(value) {
            const element = document.createElement('div');
            element.textContent = value ?? '';
            return element.innerHTML;
        }

        function statusLabel(status) {
            return status.replaceAll('_', ' ').replace(/\b\w/g, letter => letter.toUpper());
        }

        function renderTasks(data) {
            const tableBody = document.querySelector('#task-results');

            if (data.tasks.length === 0) {
                tableBody.innerHTML = '<tr><td colspan="4"><div class="empty-state"><h3>No tasks found</h3></div></td></tr>';
                return;
            }

            tableBody.innerHTML = data.tasks.map(task => `
                <tr>
                    <td><strong>${escapeHtml(task.title)}</strong></td>
                    <td><span class="badge badge-${escapeHtml(task.status)}">${escapeHtml(statusLabel(task.status))}</span></td>
                    <td>${task.due_date ? escapeHtml(task.due_date) : 'Not set'}</td>
                    <td>
                        <div class="actions">
                            <a href="/tasks/${task.id}" class="btn btn-outline">View</a>
                            <a href="/tasks/${task.id}/edit" class="btn btn-secondary">Edit</a>
                            <form action="/tasks/${task.id}" method="POST" onsubmit="return confirm('Delete this task?')">
                                <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="btn btn-danger">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            `).join('');
        }

        function updateTaskPagination() {
            document.querySelector('#task-previous').disabled = currentTaskPage === 1;
            document.querySelector('#task-next').disabled = currentTaskPage === lastTaskPage;
            document.querySelector('#task-page').textContent = `Page ${currentTaskPage}`;
        }

        async function loadTasks(page = 1) {
            const search = document.querySelector('#task-search').value.trim();
            const params = new URLSearchParams({ page: String(page), search });

            if (taskController) {
                taskController.abort();
            }
            taskController = new AbortController();

            try {
                const response = await fetch(`/tasks/data?${params}`, {
                    signal: taskController.signal,
                    headers: { 'Accept': 'application/json' },
                });

                if (!response.ok) {
                    throw new Error(`Request failed with status ${response.status}`);
                }

                const data = await response.json();
                renderTasks(data);
                currentTaskPage = data.current_page;
                lastTaskPage = data.last_page;
                updateTaskPagination();
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }
                document.querySelector('#task-results').innerHTML =
                    '<tr><td colspan="4"><div class="empty-state"><h3>Unable to load tasks</h3><p>Please try again.</p></div></td></tr>';
            }
        }

        document.addEventListener('DOMContentLoaded', () => loadTasks(1));

        document.querySelector('#task-next').addEventListener('click', () => {
            if (currentTaskPage < lastTaskPage) {
                loadTasks(currentTaskPage + 1);
            }
        });

        document.querySelector('#task-previous').addEventListener('click', () => {
            if (currentTaskPage > 1) {
                loadTasks(currentTaskPage - 1);
            }
        });

        document.querySelector('#task-search').addEventListener('input', () => {
            window.clearTimeout(taskSearchTimeout);
            taskSearchTimeout = window.setTimeout(() => loadTasks(1), 300);
        });
    </script>
    @endpush
</x-layouts.app>