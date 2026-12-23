@props(['action'])

<form
    action="{{ $action }}"
    method="POST"
    class="inline-block"
    onsubmit="return confirm('Are you sure you want to delete this student?')"
>
    @csrf
    @method('DELETE')

    <button
        type="submit"
        class="rounded-md bg-red-600 px-4 py-2 text-sm font-medium text-white cursor-pointer hover:bg-red-700 transition"
    >
        Delete
    </button>
</form>
