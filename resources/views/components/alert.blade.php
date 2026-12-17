@if (session('success'))
    <div class="mb-4 rounded-lg border border-green-200 bg-green-50
                px-4 py-3 text-sm text-green-800" role="alert">
        {{ session('success') }}
    </div>
@endif

@if ($errors->any())
    <div class="mb-4 rounded-lg border border-red-200 bg-red-50
                px-4 py-3 text-sm text-red-800" role="alert">

        <p class="font-semibold">
            Please correct the following errors:
        </p>

        <ul class="mt-2 list-disc space-y-1 pl-5">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif