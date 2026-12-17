@props(['action'])
<form
    action="{{ $action }}"
    method="POST"
    class="inline-form inline-block"
    onsubmit="return confirm('Are you sure you want to delete this record?')"
>
    @csrf
    @method('DELETE')
    <button
        type="submit"
        class="inline-flex min-h-9 cursor-pointer items-center justify-center rounded-md bg-red-600 px-3 py-1.5 text-sm font-medium text-white hover:bg-red-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-600"
    >
        Delete
    </button>
</form>