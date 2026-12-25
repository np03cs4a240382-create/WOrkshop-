<x-layouts.app title="Students">
    <section id="student-list" data-endpoint="{{ route('students.data') }}">
        <div>
            <div>
                <h1>Students</h1>
                <p>Search and manage students across the institute.</p>
            </div>

            <a
                href="{{ route('students.create') }}"
            >
                Create Student
            </a>
        </div>

        <div>
            <div>
                <label for="student-search">Search Students</label>
                <input
                    type="search"
                    id="student-search"
                    placeholder="Search students..."
                    autocomplete="off"
                >
            </div>

            <p id="student-load-error" role="alert" hidden></p>

            <div>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody id="student-table-body"></tbody>
                </table>
            </div>

            <div id="student-pagination">
                <button
                    type="button"
                    id="student-previous"
                    disabled
                >
                    Previous
                </button>
                <span id="student-page">Page 1</span>
                <button
                    type="button"
                    id="student-next"
                    disabled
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
            cell.textContent = value ?? '';

            return cell;
        }

        function createStudentActionLink(studentId, label, action) {
            const link = document.createElement('a');
            link.href = `/students/${encodeURIComponent(studentId)}${action}`;
            link.textContent = label;

            return link;
        }

        function buildStudentRow(student) {
            const row = document.createElement('tr');
            row.append(
                createStudentCell(student.id),
                createStudentCell(student.name),
                createStudentCell(student.email),
                createStudentCell(student.phone)
            );

            const actions = document.createElement('td');
            const actionGroup = document.createElement('div');
            actionGroup.append(
                createStudentActionLink(student.id, 'View', ''),
                createStudentActionLink(student.id, 'Edit', '/edit')
            );

            const form = document.createElement('form');
            form.action = `/students/${encodeURIComponent(student.id)}`;
            form.method = 'POST';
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