<x-layouts.app title="Edit Course">
    <h1 class="text-3xl font-bold text-gray-900 mb-6">Edit Course</h1>

    <div class="max-w-3xl mx-auto bg-white rounded-xl shadow-sm border border-gray-200 p-6 sm:p-8">
    <form
        action="{{ route('courses.update', $course) }}"
        method="POST"
    >
        @csrf
        @method('PUT')

        <x-courses.form
            :course="$course"
            submit-label="Update Course"
        />
    </form>

    <p class="mt-6 pt-4 border-t border-gray-200">
        <a class="text-blue-600 hover:text-blue-800 font-medium hover:underline" href="{{ route('courses.show', $course) }}">
            Back to Course Details
        </a>
    </p>
    </div>
</x-layouts.app>