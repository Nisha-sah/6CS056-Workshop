<x-layouts.app title="Course Details">
    <h1 class="text-2xl font-semibold text-gray-900">Course Details</h1>

    <section class="mt-6 rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6">
        <dl class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <div class="rounded-md bg-gray-50 p-4">
                <dt class="text-sm font-medium text-gray-500">ID</dt>
                <dd class="mt-1 text-base font-semibold text-gray-900">{{ $course->id }}</dd>
            </div>
            <div class="rounded-md bg-gray-50 p-4">
                <dt class="text-sm font-medium text-gray-500">Name</dt>
                <dd class="mt-1 text-base font-semibold text-gray-900">{{ $course->name }}</dd>
            </div>
            <div class="rounded-md bg-gray-50 p-4">
                <dt class="text-sm font-medium text-gray-500">Duration</dt>
                <dd class="mt-1 text-base font-semibold text-gray-900">{{ $course->duration }} weeks</dd>
            </div>
            <div class="rounded-md bg-gray-50 p-4">
                <dt class="text-sm font-medium text-gray-500">Fee</dt>
                <dd class="mt-1 text-base font-semibold text-gray-900">{{ number_format($course->fee, 2) }}</dd>
            </div>
            <div class="rounded-md bg-gray-50 p-4">
                <dt class="text-sm font-medium text-gray-500">Difficulty</dt>
                <dd class="mt-1 text-base font-semibold text-gray-900">{{ $course->difficulty }}</dd>
            </div>
            <div class="rounded-md bg-gray-50 p-4">
                <dt class="text-sm font-medium text-gray-500">Active</dt>
                <dd class="mt-1 text-base font-semibold text-gray-900">{{ $course->is_active ? 'Yes' : 'No' }}</dd>
            </div>
            <div class="rounded-md bg-gray-50 p-4 md:col-span-2">
                <dt class="text-sm font-medium text-gray-500">Description</dt>
                <dd class="mt-1 whitespace-pre-line break-words text-base text-gray-900">{{ $course->description }}</dd>
            </div>
        </dl>

        <div class="mt-6 flex flex-col gap-3 border-t border-gray-200 pt-6 sm:flex-row">
            <a
                href="{{ route('courses.edit', $course) }}"
                class="inline-flex min-h-11 w-full items-center justify-center rounded-md bg-blue-600 px-4 py-2 font-medium text-white hover:bg-blue-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600 sm:w-auto"
            >Edit Course</a>
            <a
                href="{{ route('courses.index') }}"
                class="inline-flex min-h-11 w-full items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-gray-700 hover:bg-gray-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-gray-500 sm:w-auto"
            >Back to Courses</a>
        </div>
    </section>
</x-layouts.app>