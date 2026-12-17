@props(['action'])

<form action="{{ $action }}" method="POST" class="inline-flex"
      onsubmit="return confirm('Are you sure you want to delete this record?')">

    @csrf
    @method('DELETE')

    <button type="submit"
            class="inline-flex items-center justify-center
                   rounded-md bg-red-600 px-4 py-2
                   text-sm font-medium text-white
                   hover:bg-red-700 cursor-pointer transition">
        Delete
    </button>

</form>