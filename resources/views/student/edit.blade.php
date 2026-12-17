<x-layouts.app title="Edit Student">
    <section class="mx-auto w-full max-w-2xl rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6">
        <h1 class="text-2xl font-semibold text-gray-900">Edit Student</h1>
        <form action="{{ route('students.update', $student) }}" method="POST" class="mt-6">
            @csrf
            @method('PUT')
            @include('student._form', ['student' => $student])
            <div class="mt-6 flex flex-col gap-3 sm:flex-row">
                <button
                    type="submit"
                    class="inline-flex min-h-11 w-full cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-white hover:bg-blue-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600 sm:w-auto"
                >
                    Update Student
                </button>
                <a
                    href="{{ route('students.show', $student) }}"
                    class="inline-flex min-h-11 w-full items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-gray-700 hover:bg-gray-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-gray-500 sm:w-auto"
                >
                    Cancel
                </a>
            </div>
        </form>
    </section>
</x-layouts.app>