<x-layouts.app title="Create Course">
    <section>
        <div>
            <h1>Create Course</h1>
            <p>Add a course to the training institute.</p>
        </div>

        <form action="{{ route('courses.store') }}" method="POST">
            @csrf

            @include('course._form')

            <div>
                <button
                    type="submit"
                >
                    Create Course
                </button>
                <a
                    href="{{ route('courses.index') }}"
                >
                    Cancel
                </a>
            </div>
        </form>
    </section>
</x-layouts.app>