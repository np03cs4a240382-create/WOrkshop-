<x-layouts.app title="Edit Student">
    <section>
        <div>
            <h1>Edit Student</h1>
            <p>Update the student details.</p>
        </div>

        <form action="{{ route('students.update', $student) }}" method="POST">
            @csrf
            @method('PUT')

            <x-students.form :student="$student" />

            <div>
                <button
                    type="submit"
                >
                    Update Student
                </button>
                <a
                    href="{{ route('students.show', $student) }}"
                >
                    Cancel
                </a>
            </div>
        </form>

    </section>
</x-layouts.app>