<x-layouts.app title="Student Details">
    <section>
        <div>
            <h1>Student Details</h1>

            <div>
                <a
                    href="{{ route('students.edit', $student) }}"
                >
                    Edit Student
                </a>
                <a
                    href="{{ route('students.index') }}"
                >
                    Back to Students
                </a>
            </div>
        </div>

        <dl>
            <div>
                <dt>ID</dt>
                <dd>{{ $student->id }}</dd>
            </div>
            <div>
                <dt>Name</dt>
                <dd>{{ $student->name }}</dd>
            </div>
            <div>
                <dt>Email</dt>
                <dd>{{ $student->email }}</dd>
            </div>
            <div>
                <dt>Phone</dt>
                <dd>{{ $student->phone }}</dd>
            </div>
            <div>
                <dt>Address</dt>
                <dd>{{ $student->address }}</dd>
            </div>
            <div>
                <dt>Date of Birth</dt>
                <dd>{{ $student->date_of_birth?->format('d M Y') }}</dd>
            </div>
            <div>
                <dt>Age</dt>
                <dd>{{ $student->age ?? 'Not available' }}</dd>
            </div>
        </dl>
    </section>
</x-layouts.app>