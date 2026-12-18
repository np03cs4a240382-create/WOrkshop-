<x-layouts.app title="Courses">
    <section class="space-y-6">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h1 class="text-2xl font-semibold tracking-tight text-gray-900">Courses</h1>
                <p class="mt-1 text-sm text-gray-600">View and manage your training courses.</p>
            </div>

            <a
                href="{{ route('courses.create') }}"
                class="inline-flex w-full items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white transition-colors hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 sm:w-auto"
            >
                Create Course
            </a>
        </div>

        <div class="space-y-4 rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6">
            <div class="max-w-sm space-y-1">
                <label for="course-search" class="block text-sm font-medium text-gray-700">Search Courses</label>
                <input
                    type="search"
                    id="course-search"
                    placeholder="Search by course name..."
                    autocomplete="off"
                    class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 shadow-sm placeholder:text-gray-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/30"
                >
            </div>

            <p id="course-search-error" class="text-sm text-red-600" role="alert" hidden></p>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[700px] divide-y divide-gray-200">
                    <thead class="bg-gray-50 text-left text-xs font-semibold uppercase tracking-wide text-gray-600">
                        <tr>
                            <th class="whitespace-nowrap px-4 py-3">ID</th>
                            <th class="whitespace-nowrap px-4 py-3">Name</th>
                            <th class="whitespace-nowrap px-4 py-3">Duration</th>
                            <th class="whitespace-nowrap px-4 py-3">Fee</th>
                            <th class="whitespace-nowrap px-4 py-3">Difficulty</th>
                            <th class="whitespace-nowrap px-4 py-3">Status</th>
                            <th class="whitespace-nowrap px-4 py-3">Actions</th>
                        </tr>
                    </thead>

                    <tbody id="course-results" class="divide-y divide-gray-100">
                        @forelse($courses as $course)
                            <tr class="transition-colors hover:bg-gray-50">
                                <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-700">{{ $course->id }}</td>
                                <td class="whitespace-nowrap px-4 py-3 text-sm font-medium text-gray-900">{{ $course->name }}</td>
                                <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-700">{{ $course->duration }} weeks</td>
                                <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-700">{{ $course->fee }}</td>
                                <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-700">{{ $course->difficulty }}</td>
                                <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-700">{{ $course->is_active ? 'Active' : 'Inactive' }}</td>
                                <td class="whitespace-nowrap px-4 py-3 text-sm">
                                    <div class="flex items-center gap-3">
                                        <a
                                            href="{{ route('courses.show', $course) }}"
                                            class="font-medium text-blue-700 underline underline-offset-2 hover:text-blue-900"
                                        >View</a>
                                        <a
                                            href="{{ route('courses.edit', $course) }}"
                                            class="font-medium text-blue-700 underline underline-offset-2 hover:text-blue-900"
                                        >Edit</a>
                                        <x-delete-form :action="route('courses.destroy', $course)" />
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-6 text-center text-sm text-gray-500">No courses found.</td>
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
            cell.className = 'whitespace-nowrap px-4 py-3 text-sm text-gray-700';
            cell.textContent = value ?? '';

            return cell;
        }

        function createCourseActionLink(courseId, label, action) {
            const link = document.createElement('a');
            link.href = `/courses/${encodeURIComponent(courseId)}${action}`;
            link.className = 'font-medium text-blue-700 underline underline-offset-2 hover:text-blue-900';
            link.textContent = label;

            return link;
        }

        function buildCourseRow(course) {
            const row = document.createElement('tr');
            row.className = 'transition-colors hover:bg-gray-50';
            row.append(
                createCourseCell(course.id),
                createCourseCell(course.name),
                createCourseCell(`${course.duration} weeks`),
                createCourseCell(course.fee),
                createCourseCell(course.difficulty),
                createCourseCell(course.is_active ? 'Active' : 'Inactive')
            );

            const actions = document.createElement('td');
            actions.className = 'whitespace-nowrap px-4 py-3 text-sm';
            const actionGroup = document.createElement('div');
            actionGroup.className = 'flex items-center gap-3';
            actionGroup.append(
                createCourseActionLink(course.id, 'View', ''),
                createCourseActionLink(course.id, 'Edit', '/edit'),
            );

            const form = document.createElement('form');
            form.action = `/courses/${encodeURIComponent(course.id)}`;
            form.method = 'POST';
            form.className = 'inline-flex';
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
            deleteButton.className = 'inline-flex cursor-pointer items-center justify-center rounded-md bg-red-600 px-3 py-2 text-sm font-semibold text-white transition-colors hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2';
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
                cell.className = 'px-4 py-6 text-center text-sm text-gray-500';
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