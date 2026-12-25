<x-layouts.app title="Edit Course">
    <section>
        <div>
            <h1>Edit Course</h1>
            <p>Update the course details.</p>
        </div>

        <form action="{{ route('courses.update', $course) }}" method="POST">
            @csrf
            @method('PUT')

            @include('course._form')

            <div>
                <button
                    type="submit"
                >
                    Update Course
                </button>
                <a
                    href="{{ route('courses.show', $course) }}"
                >
                    Cancel
                </a>
            </div>
        </form>
    </section>
</x-layouts.app>