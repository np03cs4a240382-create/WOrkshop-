<x-layouts.app title="All Tasks">

    <x-page-header
        title="All Tasks"
        description="Manage and track your tasks">
        <a href="{{ route('tasks.create') }}"
            class="inline-flex cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">
            + Create Task
        </a>
    </x-page-header>

    @if(session('success'))
    <x-alert>
        {{ session('success') }}
    </x-alert>
    @endif

    <div class="mb-5">
        <label for="task-search" class="mb-2 block text-sm font-medium text-gray-700">Search Tasks</label>
        <input type="search" id="task-search" class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2.5 text-sm shadow-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500/30"
            placeholder="Search by task title...">
    </div>

    <div class="mb-5 rounded-lg border border-gray-200 bg-white shadow-sm">

        <div class="overflow-x-auto">

            <table class="w-full min-w-[600px] text-sm">

                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="border-b border-gray-200 px-4 py-3 text-left font-semibold">Task</th>
                        <th class="border-b border-gray-200 px-4 py-3 text-left font-semibold">Status</th>
                        <th class="border-b border-gray-200 px-4 py-3 text-left font-semibold">Due Date</th>
                        <th class="border-b border-gray-200 px-4 py-3 text-left font-semibold">Actions</th>
                    </tr>
                </thead>

                <tbody id="task-results"></tbody>

            </table>

        </div>

    </div>
    <div id="task-pagination" class="flex flex-wrap items-center gap-3">
        <button type="button" id="task-previous" class="cursor-pointer rounded-md bg-gray-200 px-4 py-2 text-sm font-semibold text-gray-800 disabled:cursor-not-allowed disabled:opacity-50" disabled>
            Previous
        </button>
        <span id="task-page" class="text-sm text-gray-600">Page 1</span>
        <button type="button" id="task-next" class="cursor-pointer rounded-md bg-gray-200 px-4 py-2 text-sm font-semibold text-gray-800 disabled:cursor-not-allowed disabled:opacity-50" disabled>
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
                tableBody.innerHTML = '<tr><td colspan="4" class="px-4 py-10 text-center text-gray-500">No tasks found.</td></tr>';
                return;
            }

            tableBody.innerHTML = data.tasks.map(task => `
                <tr>
                    <td class="border-b border-gray-100 px-4 py-3 whitespace-nowrap"><strong>${escapeHtml(task.title)}</strong></td>
                    <td class="border-b border-gray-100 px-4 py-3"><span class="inline-block rounded-full bg-blue-100 px-2 py-1 text-xs font-semibold text-blue-700">${escapeHtml(statusLabel(task.status))}</span></td>
                    <td class="border-b border-gray-100 px-4 py-3 whitespace-nowrap">${task.due_date ? escapeHtml(task.due_date) : 'Not set'}</td>
                    <td class="border-b border-gray-100 px-4 py-3">
                        <div class="flex flex-wrap gap-2">
                            <a href="/tasks/${task.id}" class="inline-flex rounded-md border border-gray-300 bg-white px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">View</a>
                            <a href="/tasks/${task.id}/edit" class="inline-flex rounded-md bg-gray-200 px-3 py-2 text-sm font-medium text-gray-800 hover:bg-gray-300">Edit</a>
                            <form action="/tasks/${task.id}" method="POST" onsubmit="return confirm('Delete this task?')">
                                <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="cursor-pointer rounded-md bg-red-100 px-3 py-2 text-sm font-medium text-red-700 hover:bg-red-200">Delete</button>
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
                    '<tr><td colspan="4" class="px-4 py-10 text-center text-red-600">Unable to load tasks. Please try again.</td></tr>';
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