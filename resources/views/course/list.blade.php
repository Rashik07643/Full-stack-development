<x-layouts.app title="Courses">
    <h1 class="mb-6 text-3xl font-bold text-gray-900">Courses</h1>

    <a href="{{ route('courses.create') }}" class="inline-flex items-center justify-center rounded-md px-4 py-2 text-sm font-medium cursor-pointer transition bg-blue-600 text-white hover:bg-blue-700">
        Create Course
    </a>

    {{-- Workshop 5: Course search --}}
    <div class="my-6 space-y-2">
        <label class="block text-sm font-semibold text-gray-700" for="course-search">Search Courses</label>

        <input
            type="search"
            class="block w-full rounded-lg border border-gray-300 bg-white px-4 py-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200"
            id="course-search"
            placeholder="Search by course name..."
            autocomplete="off"
        >
    </div>

    <p id="course-search-error" class="mb-4 rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700" role="alert" hidden></p>

    <div class="overflow-x-auto rounded-xl border border-gray-200 bg-white shadow-sm">
    <table class="w-full border-collapse text-left text-sm">
        <thead class="bg-gray-100 text-xs uppercase tracking-wide text-gray-600">
            <tr class="border-b border-gray-200 last:border-0 hover:bg-gray-50">
                <th class="whitespace-nowrap px-4 py-4 font-semibold">ID</th>
                <th class="whitespace-nowrap px-4 py-4 font-semibold">Name</th>
                <th class="whitespace-nowrap px-4 py-4 font-semibold">Duration</th>
                <th class="whitespace-nowrap px-4 py-4 font-semibold">Fee</th>
                <th class="whitespace-nowrap px-4 py-4 font-semibold">Difficulty</th>
                <th class="whitespace-nowrap px-4 py-4 font-semibold">Active</th>
                <th class="whitespace-nowrap px-4 py-4 font-semibold">Actions</th>
            </tr>
        </thead>

        <tbody id="course-results">
            @forelse($courses as $course)
                <tr class="border-b border-gray-200 last:border-0 hover:bg-gray-50">
                    <td class="px-4 py-4 align-middle text-gray-700">{{ $course->id }}</td>
                    <td class="px-4 py-4 align-middle text-gray-700">{{ $course->name }}</td>
                    <td class="px-4 py-4 align-middle text-gray-700">{{ $course->duration }} weeks</td>
                    <td class="px-4 py-4 align-middle text-gray-700">{{ number_format($course->fee, 2) }}</td>
                    <td class="px-4 py-4 align-middle text-gray-700">{{ $course->difficulty }}</td>
                    <td class="px-4 py-4 align-middle text-gray-700">{{ $course->is_active ? 'Yes' : 'No' }}</td>
                    <td class="whitespace-nowrap px-4 py-4 align-middle">
                        <a href="{{ route('courses.show', $course) }}" class="inline-flex items-center justify-center rounded-md px-4 py-2 text-sm font-medium cursor-pointer transition bg-gray-200 text-gray-700 hover:bg-gray-300">
                            View
                        </a>

                        <a href="{{ route('courses.edit', $course) }}" class="inline-flex items-center justify-center rounded-md px-4 py-2 text-sm font-medium cursor-pointer transition bg-blue-600 text-white hover:bg-blue-700">
                            Edit
                        </a>

                        <x-delete-form
                            :action="route('courses.destroy', $course)"
                        />
                    </td>
                </tr>
            @empty
                <tr class="border-b border-gray-200 last:border-0 hover:bg-gray-50">
                    <td colspan="7" class="px-4 py-10 text-center text-gray-500">No courses found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    </div>

    <script>
        const searchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');
        const courseError = document.querySelector('#course-search-error');

        let searchTimeout;
        let courseController = null;

        // Escape database values before inserting them into HTML.
        function escapeHtml(value) {
            const element = document.createElement('div');
            element.textContent = String(value ?? '');

            return element.innerHTML
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;');
        }

        // Request matching courses from Laravel.
        async function searchCourses(search) {
            if (courseController) {
                courseController.abort();
            }

            const controller = new AbortController();
            courseController = controller;

            courseError.hidden = true;

            const params = new URLSearchParams({
                search: search
            });

            try {
                const response = await fetch(
                    `{{ route('courses.search') }}?${params.toString()}`,
                    {
                        signal: controller.signal,
                        headers: {
                            'Accept': 'application/json'
                        }
                    }
                );

                if (!response.ok) {
                    throw new Error(`HTTP error: ${response.status}`);
                }

                const courses = await response.json();

                if (controller.signal.aborted) {
                    return;
                }

                if (courses.length === 0) {
                    courseResults.innerHTML = `
                        <tr class="border-b border-gray-200 last:border-0 hover:bg-gray-50">
                            <td colspan="7" class="px-4 py-10 text-center text-gray-500">No courses found.</td>
                        </tr>
                    `;

                    return;
                }

                courseResults.innerHTML = courses
                    .map(course => buildTableRow(course))
                    .join('');

            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                console.error('Course search failed:', error);

                courseError.textContent =
                    'Unable to load courses. Please try again.';

                courseError.hidden = false;
            }
        }

        // Build a table row for each returned course.
        function buildTableRow(course) {
            const csrfToken = document
                .querySelector('meta[name="csrf-token"]')
                .getAttribute('content');

            const id = Number(course.id);

            return `
                <tr class="border-b border-gray-200 last:border-0 hover:bg-gray-50">
                    <td class="px-4 py-4 align-middle text-gray-700">${id}</td>
                    <td class="px-4 py-4 align-middle text-gray-700">${escapeHtml(course.name)}</td>
                    <td class="px-4 py-4 align-middle text-gray-700">${escapeHtml(course.duration)} weeks</td>
                    <td class="px-4 py-4 align-middle text-gray-700">${Number(course.fee).toLocaleString('en-US', {
                        minimumFractionDigits: 2,
                        maximumFractionDigits: 2
                    })}</td>
                    <td class="px-4 py-4 align-middle text-gray-700">${escapeHtml(course.difficulty)}</td>
                    <td class="px-4 py-4 align-middle text-gray-700">${course.is_active ? 'Yes' : 'No'}</td>

                    <td class="whitespace-nowrap px-4 py-4 align-middle">
                        <a href="/courses/${id}" class="inline-flex items-center justify-center rounded-md px-4 py-2 text-sm font-medium cursor-pointer transition bg-gray-200 text-gray-700 hover:bg-gray-300">View</a>

                        <a href="/courses/${id}/edit" class="inline-flex items-center justify-center rounded-md px-4 py-2 text-sm font-medium cursor-pointer transition bg-blue-600 text-white hover:bg-blue-700">Edit</a>

                        <form
                            action="/courses/${id}"
                            method="POST"
                            class="inline-flex"
                            onsubmit="return confirm('Are you sure you want to delete this record?')"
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

                            <button type="submit" class="inline-flex items-center justify-center rounded-md px-4 py-2 text-sm font-medium cursor-pointer transition bg-red-600 text-white hover:bg-red-700">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
            `;
        }

        // Debounced search.
        searchInput.addEventListener('input', function () {
            clearTimeout(searchTimeout);

            if (courseController) {
                courseController.abort();
            }

            const search = this.value;

            searchTimeout = setTimeout(function () {
                searchCourses(search);
            }, 300);
        });
    </script>
</x-layouts.app>