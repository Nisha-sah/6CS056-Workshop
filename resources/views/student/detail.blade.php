<x-layouts.app title="Student Details">
    <h1 class="text-2xl font-semibold text-gray-900">Student Details</h1>

    <section class="mt-6 rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6">
        <dl class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <div class="rounded-md bg-gray-50 p-4">
                <dt class="text-sm font-medium text-gray-500">ID</dt>
                <dd class="mt-1 text-base font-semibold text-gray-900">{{ $student->id }}</dd>
            </div>
            <div class="rounded-md bg-gray-50 p-4">
                <dt class="text-sm font-medium text-gray-500">Name</dt>
                <dd class="mt-1 text-base font-semibold text-gray-900">{{ $student->name }}</dd>
            </div>
            <div class="rounded-md bg-gray-50 p-4">
                <dt class="text-sm font-medium text-gray-500">Email</dt>
                <dd class="mt-1 break-words text-base font-semibold text-gray-900">{{ $student->email }}</dd>
            </div>
            <div class="rounded-md bg-gray-50 p-4">
                <dt class="text-sm font-medium text-gray-500">Phone</dt>
                <dd class="mt-1 text-base font-semibold text-gray-900">{{ $student->phone }}</dd>
            </div>
            <div class="rounded-md bg-gray-50 p-4">
                <dt class="text-sm font-medium text-gray-500">Date of Birth</dt>
                <dd class="mt-1 text-base font-semibold text-gray-900">{{ $student->date_of_birth?->format('d M Y') }}</dd>
            </div>
            <div class="rounded-md bg-gray-50 p-4">
                <dt class="text-sm font-medium text-gray-500">Age</dt>
                <dd class="mt-1 text-base font-semibold text-gray-900">{{ $student->age ?? 'Not available' }}</dd>
            </div>
            <div class="rounded-md bg-gray-50 p-4 md:col-span-2">
                <dt class="text-sm font-medium text-gray-500">Address</dt>
                <dd class="mt-1 whitespace-pre-line break-words text-base text-gray-900">{{ $student->address ?: 'Not provided' }}</dd>
            </div>
        </dl>

        <div class="mt-6 flex flex-col gap-3 border-t border-gray-200 pt-6 sm:flex-row">
            <a
                href="{{ route('students.edit', $student) }}"
                class="inline-flex min-h-11 w-full items-center justify-center rounded-md bg-blue-600 px-4 py-2 font-medium text-white hover:bg-blue-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600 sm:w-auto"
            >Edit Student</a>
            <a
                href="{{ route('students.index') }}"
                class="inline-flex min-h-11 w-full items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-gray-700 hover:bg-gray-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-gray-500 sm:w-auto"
            >Back to Students</a>
        </div>
    </section>
</x-layouts.app>