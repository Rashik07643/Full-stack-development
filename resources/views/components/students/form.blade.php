@props([
    'student' => null,
    'submitLabel' => 'Save Student',
])

<x-form-input
    name="name"
    label="Full Name"
    :value="$student?->name ?? ''"
    required
/>

<x-form-input
    name="email"
    label="Email Address"
    type="email"
    :value="$student?->email ?? ''"
    required
/>

<x-form-input
    name="phone"
    label="Phone Number"
    type="tel"
    :value="$student?->phone ?? ''"
    required
/>

<x-form-textarea
    name="address"
    label="Address"
    :value="$student?->address ?? ''"
/>

<x-form-input
    name="date_of_birth"
    label="Date of Birth"
    type="date"
    :value="$student?->date_of_birth?->format('Y-m-d') ?? ''"
/>

<button type="submit" class="inline-flex items-center justify-center rounded-md px-4 py-2 text-sm font-medium cursor-pointer transition bg-blue-600 text-white hover:bg-blue-700">
    {{ $submitLabel }}
</button>