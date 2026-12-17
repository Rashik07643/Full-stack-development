<x-layouts.app title="Create Course">
    <h1 class="text-3xl font-bold text-gray-900 mb-6">Create Course</h1>

    <div class="max-w-3xl mx-auto bg-white rounded-xl shadow-sm border border-gray-200 p-6 sm:p-8">
    <form action="{{ route('courses.store') }}" method="POST">
        @csrf

        <x-courses.form submit-label="Create Course" />
    </form>

    <p class="mt-6 pt-4 border-t border-gray-200">
        <a class="text-blue-600 hover:text-blue-800 font-medium hover:underline" href="{{ route('courses.index') }}">Back to Courses</a>
    </p>
    </div>
</x-layouts.app>