<x-layouts.app title="Create Student">
    <section>
        <div>
            <h1>Create Student</h1>
            <p>Add a student to the training institute.</p>
        </div>

        <form action="{{ route('students.store') }}" method="POST">
            @csrf

            <x-students.form :student="new \App\Models\Student()" />

            <div>
                <button
                    type="submit"
                >
                    Create Student
                </button>
                <a
                    href="{{ route('students.index') }}"
                >
                    Cancel
                </a>
            </div>
        </form>

    </section>
</x-layouts.app>