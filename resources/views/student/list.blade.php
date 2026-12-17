<x-layouts.app title="Students">
    <h1 class="mb-6 text-3xl font-bold text-gray-900">Students</h1>

    <p>
        <a href="{{ route('students.create') }}"
           class="inline-flex items-center justify-center rounded-md px-4 py-2 text-sm font-medium cursor-pointer transition bg-blue-600 text-white hover:bg-blue-700">
            Add Student
        </a>
    </p>

    {{-- Workshop 5: Student search --}}
    <div class="my-6 space-y-2">
        <label class="block text-sm font-semibold text-gray-700" for="student-search">Search Students</label>

        <input
            type="search"
            class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200"
            id="student-search"
            placeholder="Search by name, email or phone..."
            autocomplete="off"
        >
    </div>

    <p id="student-error" class="mb-4 rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700" role="alert" hidden></p>

    <div class="overflow-x-auto rounded-xl border border-gray-200 bg-white shadow-sm">
    <table class="w-full border-collapse text-left text-sm">
        <thead class="bg-gray-100 text-xs uppercase tracking-wide text-gray-600">
            <tr class="border-b border-gray-200 last:border-0 hover:bg-gray-50">
                <th class="whitespace-nowrap px-4 py-4 font-semibold">ID</th>
                <th class="whitespace-nowrap px-4 py-4 font-semibold">Name</th>
                <th class="whitespace-nowrap px-4 py-4 font-semibold">Email</th>
                <th class="whitespace-nowrap px-4 py-4 font-semibold">Phone</th>
                <th class="whitespace-nowrap px-4 py-4 font-semibold">Actions</th>
            </tr>
        </thead>

        <tbody id="student-table-body">
            <tr>
                <td colspan="5" class="px-4 py-10 text-center text-gray-500">
                    Loading students...
                </td>
            </tr>
        </tbody>
    </table>
    </div>

    {{-- Workshop 5: Pagination controls --}}
    <div id="student-pagination" class="mt-6 flex flex-wrap items-center justify-center gap-4">
        <button
            type="button"
            id="student-previous"
            class="inline-flex items-center justify-center rounded-md px-4 py-2 text-sm font-medium cursor-pointer transition bg-blue-600 text-white hover:bg-blue-700 disabled:opacity-50 disabled:cursor-not-allowed"
            disabled
        >
            Previous
        </button>

        <span id="student-page" class="text-sm font-medium text-gray-600">Page 1</span>

        <button
            type="button"
            id="student-next"
            class="inline-flex items-center justify-center rounded-md px-4 py-2 text-sm font-medium cursor-pointer transition bg-blue-600 text-white hover:bg-blue-700 disabled:opacity-50 disabled:cursor-not-allowed"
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
                    <tr class="border-b border-gray-200 last:border-0 hover:bg-gray-50">
                        <td colspan="5" class="px-4 py-10 text-center text-gray-500">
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
                    <tr class="border-b border-gray-200 last:border-0 hover:bg-gray-50">
                        <td class="px-4 py-4 align-middle text-gray-700">${id}</td>

                        <td class="px-4 py-4 align-middle text-gray-700">${escapeHtml(student.name)}</td>

                        <td class="px-4 py-4 align-middle text-gray-700">${escapeHtml(student.email)}</td>

                        <td class="px-4 py-4 align-middle text-gray-700">${escapeHtml(student.phone)}</td>

                        <td class="px-4 py-4 align-middle text-gray-700">
                            <div class="flex flex-wrap items-center gap-2">
                                <a
                                    href="/students/${id}"
                                    class="inline-flex items-center justify-center rounded-md px-4 py-2 text-sm font-medium cursor-pointer transition bg-gray-200 text-gray-700 hover:bg-gray-300"
                                >
                                    View
                                </a>

                                <a
                                    href="/students/${id}/edit"
                                    class="inline-flex items-center justify-center rounded-md px-4 py-2 text-sm font-medium cursor-pointer transition bg-blue-600 text-white hover:bg-blue-700"
                                >
                                    Edit
                                </a>

                                <form
                                    action="/students/${id}"
                                    method="POST"
                                    class="inline-flex"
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
                                        class="inline-flex items-center justify-center rounded-md px-4 py-2 text-sm font-medium cursor-pointer transition bg-red-600 text-white hover:bg-red-700"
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