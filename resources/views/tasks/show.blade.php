<x-layouts.app title="Task Details">

    <x-page-header
        title="Task Details"
        description="View information about this task">
        <a href="{{ route('tasks.edit', $task) }}"
            class="inline-flex rounded-md bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">
            Edit Task
        </a>
    </x-page-header>

    <div class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm sm:p-6 md:p-8">

        <h2 class="mb-6 text-xl font-bold text-gray-900">{{ $task->title }}</h2>

        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
        <div>
        <div class="mb-1 text-sm text-gray-500">Description</div>

        <div class="mb-5 text-base font-medium text-gray-900">
            {{ $task->description ?? 'No description provided.' }}
        </div>

        <div class="mb-1 text-sm text-gray-500">Status</div>

        <div class="mb-5">
            <span class="inline-block rounded-full bg-blue-100 px-2 py-1 text-xs font-semibold text-blue-700">
                {{ ucfirst(str_replace('_', ' ', $task->status)) }}
            </span>
        </div>

        <div class="mb-1 text-sm text-gray-500">Due Date</div>

        <div class="mb-5 text-base font-medium text-gray-900">
            {{ $task->due_date?->format('M d, Y') ?? 'Not set' }}
        </div>

        <div class="mb-1 text-sm text-gray-500">Created At</div>

        <div class="mb-5 text-base font-medium text-gray-900">
            {{ $task->created_at->format('M d, Y H:i') }}
        </div>

        </div>
        </div>
        <a href="{{ route('tasks.index') }}"
            class="inline-flex rounded-md bg-gray-200 px-4 py-2.5 text-sm font-semibold text-gray-800 hover:bg-gray-300">
            Back to Tasks
        </a>

    </div>

</x-layouts.app>