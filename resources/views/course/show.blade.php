<x-layouts.app title="Course Details">
    <section class="space-y-6">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <h1 class="text-2xl font-semibold tracking-tight text-gray-900">Course Details</h1>

            <div class="flex flex-col gap-3 sm:flex-row">
                <a
                    href="{{ route('courses.edit', $course) }}"
                    class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white transition-colors hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                >
                    Edit Course
                </a>
                <a
                    href="{{ route('courses.index') }}"
                    class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 transition-colors hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                >
                    Back to Courses
                </a>
            </div>
        </div>

        <dl class="grid grid-cols-1 gap-4 rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6 md:grid-cols-2">
            <div>
                <dt class="text-sm font-medium text-gray-500">ID</dt>
                <dd class="mt-1 text-base font-semibold text-gray-900">{{ $course->id }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Name</dt>
                <dd class="mt-1 text-base font-semibold text-gray-900">{{ $course->name }}</dd>
            </div>
            <div class="md:col-span-2">
                <dt class="text-sm font-medium text-gray-500">Description</dt>
                <dd class="mt-1 text-sm text-gray-900">{{ $course->description }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Duration</dt>
                <dd class="mt-1 text-sm text-gray-900">{{ $course->duration }} weeks</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Fee</dt>
                <dd class="mt-1 text-sm text-gray-900">{{ $course->fee }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Difficulty</dt>
                <dd class="mt-1 text-sm text-gray-900">{{ $course->difficulty }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Status</dt>
                <dd class="mt-1 text-sm text-gray-900">{{ $course->is_active ? 'Active' : 'Inactive' }}</dd>
            </div>
        </dl>
    </section>
</x-layouts.app>