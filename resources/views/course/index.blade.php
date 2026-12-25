<x-layouts.app title="Courses">
    <section>
        <div>
            <div>
                <h1>Courses</h1>
                <p>View and manage your training courses.</p>
            </div>

            <a
                href="{{ route('courses.create') }}"
            >
                Create Course
            </a>
        </div>

        <div>
            <div>
                <label for="course-search">Search Courses</label>
                <input
                    type="search"
                    id="course-search"
                    placeholder="Search by course name..."
                    autocomplete="off"
                >
            </div>

            <p id="course-search-error" role="alert" hidden></p>

            <div>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Duration</th>
                            <th>Fee</th>
                            <th>Difficulty</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody id="course-results">
                        @forelse($courses as $course)
                            <tr>
                                <td>{{ $course->id }}</td>
                                <td>{{ $course->name }}</td>
                                <td>{{ $course->duration }} weeks</td>
                                <td>{{ $course->fee }}</td>
                                <td>{{ $course->difficulty }}</td>
                                <td>{{ $course->is_active ? 'Active' : 'Inactive' }}</td>
                                <td>
                                    <div>
                                        <a
                                            href="{{ route('courses.show', $course) }}"
                                        >View</a>
                                        <a
                                            href="{{ route('courses.edit', $course) }}"
                                        >Edit</a>
                                        <x-delete-form :action="route('courses.destroy', $course)" />
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7">No courses found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <script>
        const courseSearchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');
        const courseSearchError = document.querySelector('#course-search-error');
        const courseCsrfToken = @json(csrf_token());
        let courseSearchTimeout;
        let courseSearchController = null;

        function createCourseCell(value) {
            const cell = document.createElement('td');
            cell.textContent = value ?? '';

            return cell;
        }

        function createCourseActionLink(courseId, label, action) {
            const link = document.createElement('a');
            link.href = `/courses/${encodeURIComponent(courseId)}${action}`;
            link.textContent = label;

            return link;
        }

        function buildCourseRow(course) {
            const row = document.createElement('tr');
            row.append(
                createCourseCell(course.id),
                createCourseCell(course.name),
                createCourseCell(`${course.duration} weeks`),
                createCourseCell(course.fee),
                createCourseCell(course.difficulty),
                createCourseCell(course.is_active ? 'Active' : 'Inactive')
            );

            const actions = document.createElement('td');
            const actionGroup = document.createElement('div');
            actionGroup.append(
                createCourseActionLink(course.id, 'View', ''),
                createCourseActionLink(course.id, 'Edit', '/edit'),
            );

            const form = document.createElement('form');
            form.action = `/courses/${encodeURIComponent(course.id)}`;
            form.method = 'POST';
            form.addEventListener('submit', event => {
                if (!window.confirm('Are you sure you want to delete this record?')) {
                    event.preventDefault();
                }
            });

            const csrfInput = document.createElement('input');
            csrfInput.type = 'hidden';
            csrfInput.name = '_token';
            csrfInput.value = courseCsrfToken;

            const methodInput = document.createElement('input');
            methodInput.type = 'hidden';
            methodInput.name = '_method';
            methodInput.value = 'DELETE';

            const deleteButton = document.createElement('button');
            deleteButton.type = 'submit';
            deleteButton.textContent = 'Delete';

            form.append(csrfInput, methodInput, deleteButton);
            actionGroup.append(form);
            actions.append(actionGroup);
            row.append(actions);

            return row;
        }

        function renderCourses(courses) {
            if (courses.length === 0) {
                const row = document.createElement('tr');
                const cell = createCourseCell('No courses found.');
                cell.colSpan = 7;
                row.append(cell);
                courseResults.replaceChildren(row);

                return;
            }

            courseResults.replaceChildren(...courses.map(buildCourseRow));
        }

        async function searchCourses(search) {
            courseSearchController?.abort();
            courseSearchController = new AbortController();

            const query = new URLSearchParams({ search });

            try {
                const response = await fetch(`{{ route('courses.search') }}?${query}`, {
                    headers: { Accept: 'application/json' },
                    signal: courseSearchController.signal,
                });

                if (!response.ok) {
                    throw new Error('Course search failed.');
                }

                renderCourses(await response.json());
                courseSearchError.hidden = true;
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                courseSearchError.textContent = 'Unable to search courses. Please try again.';
                courseSearchError.hidden = false;
            }
        }

        courseSearchInput.addEventListener('input', () => {
            clearTimeout(courseSearchTimeout);
            courseSearchTimeout = setTimeout(() => {
                searchCourses(courseSearchInput.value);
            }, 300);
        });
    </script>
</x-layouts.app>