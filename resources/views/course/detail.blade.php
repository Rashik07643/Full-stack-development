<x-layouts.app title="Course Details">

    <h1 class="text-3xl font-bold text-gray-900 mb-6">
        Course Details
    </h1>

    <div class="max-w-3xl mx-auto bg-white rounded-xl shadow-sm border border-gray-200 p-6 sm:p-8">

        <dl class="divide-y divide-gray-200">

            <div class="py-4">
                <dt class="text-sm font-medium text-gray-500">ID</dt>
                <dd class="mt-1 text-gray-900">{{ $course->id }}</dd>
            </div>

            <div class="py-4">
                <dt class="text-sm font-medium text-gray-500">Name</dt>
                <dd class="mt-1 text-gray-900">{{ $course->name }}</dd>
            </div>

            <div class="py-4">
                <dt class="text-sm font-medium text-gray-500">Description</dt>
                <dd class="mt-1 text-gray-900">{{ $course->description }}</dd>
            </div>

            <div class="py-4">
                <dt class="text-sm font-medium text-gray-500">Duration</dt>
                <dd class="mt-1 text-gray-900">{{ $course->duration }} weeks</dd>
            </div>

            <div class="py-4">
                <dt class="text-sm font-medium text-gray-500">Fee</dt>
                <dd class="mt-1 text-gray-900">{{ number_format($course->fee, 2) }}</dd>
            </div>

            <div class="py-4">
                <dt class="text-sm font-medium text-gray-500">Difficulty</dt>
                <dd class="mt-1 text-gray-900">{{ $course->difficulty }}</dd>
            </div>

            <div class="py-4">
                <dt class="text-sm font-medium text-gray-500 mb-2">Status</dt>

                <dd>
                    <span class="inline-flex rounded-full px-3 py-1 text-sm font-medium {{ $course->is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                        {{ $course->is_active ? 'Active' : 'Inactive' }}
                    </span>
                </dd>
            </div>

        </dl>

        <div class="flex flex-wrap gap-3 mt-6 pt-6 border-t border-gray-200">

            <a href="{{ route('courses.edit', $course) }}"
               class="inline-flex items-center rounded-md px-4 py-2 text-sm font-medium bg-blue-600 text-white hover:bg-blue-700 transition">
                Edit Course
            </a>

            <a href="{{ route('courses.index') }}"
               class="inline-flex items-center rounded-md px-4 py-2 text-sm font-medium bg-gray-200 text-gray-700 hover:bg-gray-300 transition">
                Back to Courses
            </a>

        </div>

    </div>

</x-layouts.app>