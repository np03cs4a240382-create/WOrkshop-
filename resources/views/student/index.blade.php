<x-layouts.app title="Students">
    <section id="student-list" data-endpoint="{{ route('students.data') }}" class="space-y-6">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h1 class="text-2xl font-semibold tracking-tight text-gray-900">Students</h1>
                <p class="mt-1 text-sm text-gray-600">Search and manage students across the institute.</p>
            </div>

            <a
                href="{{ route('students.create') }}"
                class="inline-flex w-full items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white transition-colors hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 sm:w-auto"
            >
                Create Student
            </a>
        </div>

        <div class="space-y-4 rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6">
            <div class="max-w-sm space-y-1">
                <label for="student-search" class="block text-sm font-medium text-gray-700">Search Students</label>
                <input
                    type="search"
                    id="student-search"
                    placeholder="Search students..."
                    autocomplete="off"
                    class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 shadow-sm placeholder:text-gray-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/30"
                >
            </div>

            <p id="student-load-error" class="text-sm text-red-600" role="alert" hidden></p>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[600px] divide-y divide-gray-200">
                    <thead class="bg-gray-50 text-left text-xs font-semibold uppercase tracking-wide text-gray-600">
                        <tr>
                            <th class="whitespace-nowrap px-4 py-3">ID</th>
                            <th class="whitespace-nowrap px-4 py-3">Name</th>
                            <th class="whitespace-nowrap px-4 py-3">Email</th>
                            <th class="whitespace-nowrap px-4 py-3">Phone</th>
                            <th class="whitespace-nowrap px-4 py-3">Actions</th>
                        </tr>
                    </thead>

                    <tbody id="student-table-body" class="divide-y divide-gray-100"></tbody>
                </table>
            </div>

            <div id="student-pagination" class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <button
                    type="button"
                    id="student-previous"
                    disabled
                    class="inline-flex w-full cursor-pointer items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 transition-colors hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50 sm:w-auto"
                >
                    Previous
                </button>
                <span id="student-page" class="text-center text-sm text-gray-600">Page 1</span>
                <button
                    type="button"
                    id="student-next"
                    disabled
                    class="inline-flex w-full cursor-pointer items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 transition-colors hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50 sm:w-auto"
                >
                    Next
                </button>
            </div>
        </div>
    </section>

    <script>
        const studentList = document.querySelector('#student-list');
        const studentSearch = document.querySelector('#student-search');
        const studentTableBody = document.querySelector('#student-table-body');
        const studentLoadError = document.querySelector('#student-load-error');
        const studentPreviousButton = document.querySelector('#student-previous');
        const studentNextButton = document.querySelector('#student-next');
        const studentPageLabel = document.querySelector('#student-page');
        const studentCsrfToken = @json(csrf_token());
        let currentStudentPage = 1;
        let lastStudentPage = 1;
        let studentController = null;
        let studentSearchTimeout;

        function createStudentCell(value) {
            const cell = document.createElement('td');
            cell.className = 'whitespace-nowrap px-4 py-3 text-sm text-gray-700';
            cell.textContent = value ?? '';

            return cell;
        }

        function createStudentActionLink(studentId, label, action) {
            const link = document.createElement('a');
            link.href = `/students/${encodeURIComponent(studentId)}${action}`;
            link.className = 'font-medium text-blue-700 underline underline-offset-2 hover:text-blue-900';
            link.textContent = label;

            return link;
        }

        function buildStudentRow(student) {
            const row = document.createElement('tr');
            row.className = 'transition-colors hover:bg-gray-50';
            row.append(
                createStudentCell(student.id),
                createStudentCell(student.name),
                createStudentCell(student.email),
                createStudentCell(student.phone)
            );

            const actions = document.createElement('td');
            actions.className = 'whitespace-nowrap px-4 py-3 text-sm';
            const actionGroup = document.createElement('div');
            actionGroup.className = 'flex items-center gap-3';
            actionGroup.append(
                createStudentActionLink(student.id, 'View', ''),
                createStudentActionLink(student.id, 'Edit', '/edit')
            );

            const form = document.createElement('form');
            form.action = `/students/${encodeURIComponent(student.id)}`;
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
            csrfInput.value = studentCsrfToken;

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

        function renderStudents(students) {
            if (students.length === 0) {
                const row = document.createElement('tr');
                const cell = createStudentCell('No students found.');
                cell.className = 'px-4 py-6 text-center text-sm text-gray-500';
                cell.colSpan = 5;
                row.append(cell);
                studentTableBody.replaceChildren(row);

                return;
            }

            studentTableBody.replaceChildren(...students.map(buildStudentRow));
        }

        function updateStudentPagination(currentPage, lastPage) {
            studentPreviousButton.disabled = currentPage === 1;
            studentNextButton.disabled = currentPage === lastPage;
            studentPageLabel.textContent = `Page ${currentPage}`;
        }

        async function loadStudents(page = 1) {
            studentController?.abort();
            studentController = new AbortController();

            const query = new URLSearchParams({
                search: studentSearch.value,
                page: String(page),
            });

            try {
                const response = await fetch(`${studentList.dataset.endpoint}?${query}`, {
                    headers: { Accept: 'application/json' },
                    signal: studentController.signal,
                });

                if (!response.ok) {
                    throw new Error('Student data request failed.');
                }

                const data = await response.json();
                renderStudents(data.students);
                currentStudentPage = data.current_page;
                lastStudentPage = data.last_page;
                updateStudentPagination(currentStudentPage, lastStudentPage);
                studentLoadError.hidden = true;
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                studentLoadError.textContent = 'Unable to load students. Please try again.';
                studentLoadError.hidden = false;
            }
        }

        studentPreviousButton.addEventListener('click', () => {
            if (currentStudentPage > 1) {
                loadStudents(currentStudentPage - 1);
            }
        });

        studentNextButton.addEventListener('click', () => {
            if (currentStudentPage < lastStudentPage) {
                loadStudents(currentStudentPage + 1);
            }
        });

        studentSearch.addEventListener('input', () => {
            clearTimeout(studentSearchTimeout);
            studentSearchTimeout = setTimeout(() => loadStudents(1), 300);
        });

        document.addEventListener('DOMContentLoaded', () => loadStudents(1));
    </script>
</x-layouts.app>