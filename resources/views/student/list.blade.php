<x-layouts.app title="Students">
    <h1>Students</h1>

    <p>
        <a href="{{ route('students.create') }}"
           class="btn btn-primary">
            Add Student
        </a>
    </p>

    {{-- Workshop 5: Student search --}}
    <div class="form-group">
        <label for="student-search">Search Students</label>

        <input
            type="search"
            id="student-search"
            placeholder="Search by name, email or phone..."
            autocomplete="off"
        >
    </div>

    <p id="student-error" role="alert" hidden></p>

    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody id="student-table-body">
            {{-- Students will be loaded using Fetch API --}}
        </tbody>
    </table>

    {{-- Workshop 5: Pagination controls --}}
    <div id="student-pagination">
        <button
            type="button"
            id="student-previous"
            class="btn"
            disabled
        >
            Previous
        </button>

        <span id="student-page">Page 1</span>

        <button
            type="button"
            id="student-next"
            class="btn"
            disabled
        >
            Next
        </button>
    </div>

    <script>
        const studentSearch =
            document.querySelector('#student-search');

        const studentTableBody =
            document.querySelector('#student-table-body');

        const studentError =
            document.querySelector('#student-error');

        const previousButton =
            document.querySelector('#student-previous');

        const nextButton =
            document.querySelector('#student-next');

        const pageLabel =
            document.querySelector('#student-page');

        let currentStudentPage = 1;
        let lastStudentPage = 1;
        let studentController = null;
        let studentSearchTimeout;

        // Escape database values before rendering.
        function escapeHtml(value) {
            const element = document.createElement('div');

            element.textContent = String(value ?? '');

            return element.innerHTML
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;');
        }

        // Load student data from Laravel.
        async function loadStudents(page = 1) {
            if (studentController) {
                studentController.abort();
            }

            const controller = new AbortController();
            studentController = controller;

            studentError.hidden = true;

            previousButton.disabled = true;
            nextButton.disabled = true;

            const params = new URLSearchParams({
                search: studentSearch.value,
                page: page
            });

            try {
                const response = await fetch(
                    `{{ route('students.data') }}?${params.toString()}`,
                    {
                        signal: controller.signal,
                        headers: {
                            'Accept': 'application/json'
                        }
                    }
                );

                if (!response.ok) {
                    throw new Error(
                        `HTTP error: ${response.status}`
                    );
                }

                const data = await response.json();

                if (controller.signal.aborted) {
                    return;
                }

                studentTableBody.innerHTML =
                    renderStudents(data);

                currentStudentPage = data.current_page;
                lastStudentPage = data.last_page;

                updateStudentPagination(
                    currentStudentPage,
                    lastStudentPage
                );

            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                console.error('Student loading failed:', error);

                studentError.textContent =
                    'Unable to load students. Please try again.';

                studentError.hidden = false;

                updateStudentPagination(
                    currentStudentPage,
                    lastStudentPage
                );
            }
        }

        // Convert student records into HTML table rows.
        function renderStudents(data) {
            if (data.students.length === 0) {
                return `
                    <tr>
                        <td colspan="5">
                            No students found.
                        </td>
                    </tr>
                `;
            }

            const csrfToken = document
                .querySelector('meta[name="csrf-token"]')
                .getAttribute('content');

            let studentTableRows = '';

            data.students.forEach(student => {
                const id = Number(student.id);

                studentTableRows += `
                    <tr>
                        <td>${id}</td>

                        <td>${escapeHtml(student.name)}</td>

                        <td>${escapeHtml(student.email)}</td>

                        <td>${escapeHtml(student.phone)}</td>

                        <td>
                            <div class="actions">
                                <a
                                    href="/students/${id}"
                                    class="btn btn-secondary"
                                >
                                    View
                                </a>

                                <a
                                    href="/students/${id}/edit"
                                    class="btn btn-primary"
                                >
                                    Edit
                                </a>

                                <form
                                    action="/students/${id}"
                                    method="POST"
                                    class="inline-form"
                                    onsubmit="return confirm('Are you sure you want to delete this student?')"
                                >
                                    <input
                                        type="hidden"
                                        name="_token"
                                        value="${escapeHtml(csrfToken)}"
                                    >

                                    <input
                                        type="hidden"
                                        name="_method"
                                        value="DELETE"
                                    >

                                    <button
                                        type="submit"
                                        class="btn"
                                    >
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                `;
            });

            return studentTableRows;
        }

        // Update pagination controls.
        function updateStudentPagination(
            currentStudentPage,
            lastStudentPage
        ) {
            previousButton.disabled =
                currentStudentPage <= 1;

            nextButton.disabled =
                currentStudentPage >= lastStudentPage;

            pageLabel.textContent =
                `Page ${currentStudentPage} of ${lastStudentPage}`;
        }

        // Load the first page when the view opens.
        document.addEventListener('DOMContentLoaded', function () {
            loadStudents(1);
        });

        // Next page.
        nextButton.addEventListener('click', function () {
            if (currentStudentPage < lastStudentPage) {
                loadStudents(currentStudentPage + 1);
            }
        });

        // Previous page.
        previousButton.addEventListener('click', function () {
            if (currentStudentPage > 1) {
                loadStudents(currentStudentPage - 1);
            }
        });

        // Debounced student search.
        studentSearch.addEventListener('input', function () {
            clearTimeout(studentSearchTimeout);

            if (studentController) {
                studentController.abort();
            }

            previousButton.disabled = true;
            nextButton.disabled = true;

            studentSearchTimeout = setTimeout(function () {
                loadStudents(1);
            }, 300);
        });
    </script>
</x-layouts.app>