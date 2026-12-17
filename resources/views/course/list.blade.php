
<x-layouts.app title="Courses">
    <div class="space-y-6">
        <header class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h1 class="text-2xl font-semibold text-gray-900">Courses</h1>
                <p class="mt-1 text-sm text-gray-600">Browse courses and manage their details.</p>
            </div>
            <a
                href="{{ route('courses.create') }}"
                class="inline-flex min-h-11 w-full items-center justify-center rounded-md bg-blue-600 px-4 py-2 font-medium text-white hover:bg-blue-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600 sm:w-auto"
            >
                Add Course
            </a>
        </header>

        <section class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
            <!-- Step 2.1: Search Input -->
            <div class="border-b border-gray-200 p-4">
                <label for="course-search" class="mb-1 block text-sm font-medium text-gray-700">
                    Search Courses
                </label>
                <input
                    type="search"
                    id="course-search"
                    placeholder="Search by course name..."
                    class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500 sm:max-w-sm"
                >
            </div>

            <!-- Courses Table -->
            <div class="overflow-x-auto">
                <table class="w-full min-w-[700px] text-left text-sm">
                    <thead class="bg-gray-50 text-gray-600">
                        <tr>
                            <th class="whitespace-nowrap px-4 py-3 font-medium">ID</th>
                            <th class="whitespace-nowrap px-4 py-3 font-medium">Name</th>
                            <th class="whitespace-nowrap px-4 py-3 font-medium">Duration</th>
                            <th class="whitespace-nowrap px-4 py-3 font-medium">Fee</th>
                            <th class="whitespace-nowrap px-4 py-3 font-medium">Difficulty</th>
                            <th class="whitespace-nowrap px-4 py-3 font-medium">Active</th>
                            <th class="whitespace-nowrap px-4 py-3 font-medium">Actions</th>
                        </tr>
                    </thead>

                    <tbody id="course-results" class="divide-y divide-gray-200">
                        @forelse($courses as $course)
                            <tr class="border-b border-gray-200 hover:bg-gray-50">
                                <td class="whitespace-nowrap px-4 py-3 text-gray-700">{{ $course->id }}</td>
                                <td class="whitespace-nowrap px-4 py-3 text-gray-700">{{ $course->name }}</td>
                                <td class="whitespace-nowrap px-4 py-3 text-gray-700">{{ $course->duration }} weeks</td>
                                <td class="whitespace-nowrap px-4 py-3 text-gray-700">{{ number_format($course->fee, 2) }}</td>
                                <td class="whitespace-nowrap px-4 py-3 text-gray-700">{{ $course->difficulty }}</td>
                                <td class="whitespace-nowrap px-4 py-3 text-gray-700">{{ $course->is_active ? 'Yes' : 'No' }}</td>
                                <td class="whitespace-nowrap px-4 py-3">
                                    <div class="flex items-center gap-3">
                                        <a
                                            href="{{ route('courses.show', $course) }}"
                                            class="font-medium text-blue-700 hover:text-blue-900"
                                        >View</a>
                                        <a
                                            href="{{ route('courses.edit', $course) }}"
                                            class="font-medium text-blue-700 hover:text-blue-900"
                                        >Edit</a>
                                        <x-delete-form :action="route('courses.destroy', $course)" />
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-6 text-center text-sm text-gray-500">No courses found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    <!-- Course Search JavaScript -->
    <script>

        const searchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');

        // Step 2.6: Store search timeout
        let searchTimeout;

        // Step 2.7: Store AbortController
        let courseController = null;

        // Step 2.4: Search Courses using Fetch API
        async function searchCourses(search) {

            // Step 2.7: Cancel previous request
            if (courseController) {
                courseController.abort();
            }

            // Create a new AbortController
            courseController = new AbortController();

            const params = new URLSearchParams({
                search: search
            });

            try {

                // Send Fetch request
                const response = await fetch(
                    `/courses/search?${params.toString()}`,
                    {
                        signal: courseController.signal,
                        headers: {
                            'Accept': 'application/json'
                        }
                    }
                );

                // Step 2.8: Check HTTP response
                if (!response.ok) {
                    throw new Error(
                        `Server error: ${response.status}`
                    );
                }

                // Convert response into JSON
                const courses = await response.json();

                // Step 2.8: Validate response
                if (!Array.isArray(courses)) {
                    throw new Error('Invalid server response');
                }

                // Display message if no courses found
                if (courses.length === 0) {
                    courseResults.innerHTML = `
                        <tr>
                            <td colspan="7">No courses found.</td>
                        </tr>
                    `;
                    return;
                }

                // Display search results
                courseResults.innerHTML = courses
                    .map(course => buildTableRow(course))
                    .join('');

            } catch (error) {

                // Handle cancelled requests
                if (error.name === 'AbortError') {
                    console.log('Previous search request cancelled.');
                    return;
                }

                // Step 2.8: Handle other errors
                console.error('Course search error:', error);

                courseResults.innerHTML = `
                    <tr>
                        <td colspan="7">
                            Unable to load courses. Please try again.
                        </td>
                    </tr>
                `;
            }
        }

        // Build Course Table Row
        function buildTableRow(course) {

            const csrfToken = document.querySelector(
                'meta[name="csrf-token"]'
            )?.getAttribute('content');

            return `
                <tr class="border-b border-gray-200 hover:bg-gray-50">
                    <td class="whitespace-nowrap px-4 py-3 text-gray-700">${course.id}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-gray-700">${course.name}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-gray-700">${course.duration} weeks</td>
                    <td class="whitespace-nowrap px-4 py-3 text-gray-700">${Number(course.fee).toFixed(2)}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-gray-700">${course.difficulty}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-gray-700">${course.is_active ? 'Yes' : 'No'}</td>
                    <td class="whitespace-nowrap px-4 py-3">
                        <div class="flex items-center gap-3">
                        <a href="/courses/${course.id}" class="font-medium text-blue-700 hover:text-blue-900">View</a>
                        <a href="/courses/${course.id}/edit" class="font-medium text-blue-700 hover:text-blue-900">Edit</a>

                        <form action="/courses/${course.id}" method="POST" class="inline-block"
                            onsubmit="return confirm('Are you sure you want to delete this course?')">

                            <input type="hidden" name="_token" value="${csrfToken}">
                            <input type="hidden" name="_method" value="DELETE">

                            <button type="submit" class="inline-flex min-h-9 cursor-pointer items-center justify-center rounded-md bg-red-600 px-3 py-1.5 text-sm font-medium text-white hover:bg-red-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-600">
                                Delete
                            </button>
                        </form>
                        </div>
                    </td>
                </tr>
            `;
        }

        // Step 2.6: Implement Debouncing
        searchInput.addEventListener('input', function () {

            // Clear previous timeout
            clearTimeout(searchTimeout);

            // Get search value
            const search = this.value;

            // Wait 300 milliseconds before searching
            searchTimeout = setTimeout(function () {
                searchCourses(search);
            }, 300);

        });

    </script>

</x-layouts.app>
