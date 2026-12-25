<x-layouts.app title="Course Details">
    <section>
        <div>
            <h1>Course Details</h1>

            <div>
                <a
                    href="{{ route('courses.edit', $course) }}"
                >
                    Edit Course
                </a>
                <a
                    href="{{ route('courses.index') }}"
                >
                    Back to Courses
                </a>
            </div>
        </div>

        <dl>
            <div>
                <dt>ID</dt>
                <dd>{{ $course->id }}</dd>
            </div>
            <div>
                <dt>Name</dt>
                <dd>{{ $course->name }}</dd>
            </div>
            <div>
                <dt>Description</dt>
                <dd>{{ $course->description }}</dd>
            </div>
            <div>
                <dt>Duration</dt>
                <dd>{{ $course->duration }} weeks</dd>
            </div>
            <div>
                <dt>Fee</dt>
                <dd>{{ $course->fee }}</dd>
            </div>
            <div>
                <dt>Difficulty</dt>
                <dd>{{ $course->difficulty }}</dd>
            </div>
            <div>
                <dt>Status</dt>
                <dd>{{ $course->is_active ? 'Active' : 'Inactive' }}</dd>
            </div>
        </dl>
    </section>
</x-layouts.app>