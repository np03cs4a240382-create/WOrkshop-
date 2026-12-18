<x-layouts.app title="Edit Course">
    <section class="mx-auto w-full max-w-2xl rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6">
        <div class="mb-6">
            <h1 class="text-2xl font-semibold tracking-tight text-gray-900">Edit Course</h1>
            <p class="mt-1 text-sm text-gray-600">Update the course details.</p>
        </div>

        <form action="{{ route('courses.update', $course) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            @include('course._form')

            <div class="flex flex-col gap-3 pt-2 sm:flex-row">
                <button
                    type="submit"
                    class="inline-flex w-full cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white transition-colors hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 sm:w-auto"
                >
                    Update Course
                </button>
                <a
                    href="{{ route('courses.show', $course) }}"
                    class="inline-flex w-full items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 transition-colors hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 sm:w-auto"
                >
                    Cancel
                </a>
            </div>
        </form>
    </section>
</x-layouts.app>