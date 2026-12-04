<x-layouts.app title="Courses">
    <h1>Courses</h1>

    <a href="{{ route('courses.create') }}" class="btn">
        Create Course
    </a>

    {{-- Workshop 5: Course search --}}
    <div class="form-group">
        <label for="course-search">Search Courses</label>

        <input
            type="search"
            id="course-search"
            placeholder="Search by course name..."
            autocomplete="off"
        >
    </div>

    <p id="course-search-error" role="alert" hidden></p>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Duration</th>
                <th>Fee</th>
                <th>Difficulty</th>
                <th>Active</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody id="course-results">
            @forelse($courses as $course)
                <tr>
                    <td>{{ $course->id }}</td>
                    <td>{{ $course->name }}</td>
                    <td>{{ $course->duration }} weeks</td>
                    <td>{{ number_format($course->fee, 2) }}</td>
                    <td>{{ $course->difficulty }}</td>
                    <td>{{ $course->is_active ? 'Yes' : 'No' }}</td>
                    <td>
                        <a href="{{ route('courses.show', $course) }}">
                            View
                        </a>

                        <a href="{{ route('courses.edit', $course) }}">
                            Edit
                        </a>

                        <x-delete-form
                            :action="route('courses.destroy', $course)"
                        />
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">No courses found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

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
                        <tr>
                            <td colspan="7">No courses found.</td>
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
                <tr>
                    <td>${id}</td>
                    <td>${escapeHtml(course.name)}</td>
                    <td>${escapeHtml(course.duration)} weeks</td>
                    <td>${Number(course.fee).toLocaleString('en-US', {
                        minimumFractionDigits: 2,
                        maximumFractionDigits: 2
                    })}</td>
                    <td>${escapeHtml(course.difficulty)}</td>
                    <td>${course.is_active ? 'Yes' : 'No'}</td>

                    <td>
                        <a href="/courses/${id}">View</a>

                        <a href="/courses/${id}/edit">Edit</a>

                        <form
                            action="/courses/${id}"
                            method="POST"
                            class="inline-form"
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

                            <button type="submit" class="btn">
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