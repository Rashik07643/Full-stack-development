<x-layouts.app title="Student Details">

    <h1 class="text-3xl font-bold text-gray-900 mb-6">
        Student Details
    </h1>

    <div class="max-w-3xl mx-auto bg-white rounded-xl shadow-sm border border-gray-200 p-6 sm:p-8">

        <dl class="divide-y divide-gray-200">

            <div class="py-4">
                <dt class="text-sm font-medium text-gray-500">Full Name</dt>
                <dd class="mt-1 text-gray-900">{{ $student->name }}</dd>
            </div>

            <div class="py-4">
                <dt class="text-sm font-medium text-gray-500">Email Address</dt>
                <dd class="mt-1 text-gray-900 break-all">{{ $student->email }}</dd>
            </div>

            <div class="py-4">
                <dt class="text-sm font-medium text-gray-500">Phone Number</dt>
                <dd class="mt-1 text-gray-900">{{ $student->phone }}</dd>
            </div>

            <div class="py-4">
                <dt class="text-sm font-medium text-gray-500">Address</dt>
                <dd class="mt-1 text-gray-900">
                    {{ $student->address ?: 'Not provided' }}
                </dd>
            </div>

            <div class="py-4">
                <dt class="text-sm font-medium text-gray-500">Date of Birth</dt>
                <dd class="mt-1 text-gray-900">
                    {{ $student->date_of_birth?->format('d M Y') ?? 'Not provided' }}
                </dd>
            </div>

            <div class="py-4">
                <dt class="text-sm font-medium text-gray-500">Age</dt>
                <dd class="mt-1 text-gray-900">
                    {{ $student->age ?? 'Not available' }}
                </dd>
            </div>

        </dl>

        <div class="flex flex-wrap items-center gap-3 mt-6 pt-6 border-t border-gray-200">

            <a href="{{ route('students.edit', $student) }}"
               class="inline-flex items-center rounded-md px-4 py-2 text-sm font-medium bg-blue-600 text-white hover:bg-blue-700 transition">
                Edit Student
            </a>

            <a href="{{ route('students.index') }}"
               class="inline-flex items-center rounded-md px-4 py-2 text-sm font-medium bg-gray-200 text-gray-700 hover:bg-gray-300 transition">
                Back to Students
            </a>

            <x-delete-form
                :action="route('students.destroy', $student)"
                message="Are you sure you want to delete this student?"
            />

        </div>

    </div>

</x-layouts.app>