
<x-layouts.app title="Courses">

    <h1>Courses</h1>

    <a href="{{ route('courses.create') }}" class="btn">
        Create Course
    </a>

    <!-- Step 2.1: Search Input -->
    <div class="form-group">
        <label for="course-search">Search Courses</label>
        <input
            type="search"
            id="course-search"
            placeholder="Search by course name..."
        >
    </div>

    <!-- Courses Table -->
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Duration</th>
                <th>Fee</th>
                <th>Difficulty</th>
                <th>Active</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody id="course-results">
            @forelse($courses as $course)
                <tr>
                    <td>{{ $course->id }}</td>
                    <td>{{ $course->name }}</td>
                    <td>{{ $course->duration }} weeks</td>
                    <td>{{ number_format($course->fee, 2) }}</td>
                    <td>{{ $course->difficulty }}</td>
                    <td>{{ $course->is_active ? 'Yes' : 'No' }}</td>
                    <td>
                        <a href="{{ route('courses.show', $course) }}">View</a>
                        <a href="{{ route('courses.edit', $course) }}">Edit</a>
                        <x-delete-form :action="route('courses.destroy', $course)" />
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">No courses found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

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
                <tr>
                    <td>${course.id}</td>
                    <td>${course.name}</td>
                    <td>${course.duration} weeks</td>
                    <td>${Number(course.fee).toFixed(2)}</td>
                    <td>${course.difficulty}</td>
                    <td>${course.is_active ? 'Yes' : 'No'}</td>
                    <td>
                        <a href="/courses/${course.id}">View</a>
                        <a href="/courses/${course.id}/edit">Edit</a>

                        <form action="/courses/${course.id}" method="POST"
                            onsubmit="return confirm('Are you sure you want to delete this course?')">

                            <input type="hidden" name="_token" value="${csrfToken}">
                            <input type="hidden" name="_method" value="DELETE">

                            <button type="submit" class="btn">
                                Delete
                            </button>
                        </form>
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
