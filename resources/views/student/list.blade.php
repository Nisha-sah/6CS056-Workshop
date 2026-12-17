
<x-layouts.app title="Students">
    <div class="space-y-6">
        <header class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h1 class="text-2xl font-semibold text-gray-900">Students</h1>
                <p class="mt-1 text-sm text-gray-600">View and manage student records.</p>
            </div>
            <a
                href="{{ route('students.create') }}"
                class="inline-flex min-h-11 w-full items-center justify-center rounded-md bg-blue-600 px-4 py-2 font-medium text-white hover:bg-blue-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600 sm:w-auto"
            >
                Add Student
            </a>
        </header>

        <section class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
            <!-- Step 3.5: Student Search Input -->
            <div class="border-b border-gray-200 p-4">
                <label for="student-search" class="mb-1 block text-sm font-medium text-gray-700">
                    Search Students
                </label>
                <input
                    type="search"
                    id="student-search"
                    placeholder="Search by name, email, or phone..."
                    class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500 sm:max-w-sm"
                >
            </div>

            <!-- Students Table -->
            <div class="overflow-x-auto">
                <table class="w-full min-w-[600px] text-left text-sm">
                    <thead class="bg-gray-50 text-gray-600">
                        <tr>
                            <th class="whitespace-nowrap px-4 py-3 font-medium">ID</th>
                            <th class="whitespace-nowrap px-4 py-3 font-medium">Name</th>
                            <th class="whitespace-nowrap px-4 py-3 font-medium">Email</th>
                            <th class="whitespace-nowrap px-4 py-3 font-medium">Phone</th>
                            <th class="whitespace-nowrap px-4 py-3 font-medium">Actions</th>
                        </tr>
                    </thead>

                    <!-- Step 3.4: Student Table Body -->
                    <tbody id="student-table-body" class="divide-y divide-gray-200">
                        <tr class="border-b border-gray-200">
                            <td colspan="5" class="px-4 py-6 text-center text-sm text-gray-500">Loading students...</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Step 3.6: Pagination Controls -->
            <div id="student-pagination" class="flex flex-col gap-3 border-t border-gray-200 p-4 sm:flex-row sm:items-center sm:justify-between">
                <button
                    type="button"
                    id="student-previous"
                    class="inline-flex min-h-10 w-full cursor-pointer items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 disabled:cursor-not-allowed disabled:opacity-50 sm:w-auto"
                    disabled
                >
                    Previous
                </button>

                <span id="student-page" class="text-center text-sm text-gray-600">Page 1</span>

                <button
                    type="button"
                    id="student-next"
                    class="inline-flex min-h-10 w-full cursor-pointer items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 disabled:cursor-not-allowed disabled:opacity-50 sm:w-auto"
                    disabled
                >
                    Next
                </button>
            </div>
        </section>
    </div>

    <!-- Student JavaScript -->
    <script>

        // Step 3.7: Global JavaScript State

        let currentStudentPage = 1;
        let lastStudentPage = 1;
        let studentController = null;


        // Step 3.12: Search Timeout Variable

        let studentSearchTimeout;


        // Helper: Escape HTML values safely

        function escapeHTML(value) {
            return String(value ?? '').replace(/[&<>"']/g, function (char) {
                return {
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    '"': '&quot;',
                    "'": '&#039;'
                }[char];
            });
        }


        // Step 3.8 and 3.13: Load Students using Fetch API and AbortController

        async function loadStudents(page = 1) {

            const searchInput = document.querySelector('#student-search');
            const studentTableBody = document.querySelector('#student-table-body');

            const search = searchInput.value;

            const params = new URLSearchParams({
                search: search,
                page: page
            });

            try {

                // Step 3.13: Cancel the previous request

                if (studentController) {
                    studentController.abort();
                }

                // Create a new AbortController

                studentController = new AbortController();


                // Send request to Laravel

                const response = await fetch(
                    `/students/data?${params.toString()}`,
                    {
                        signal: studentController.signal,
                        headers: {
                            'Accept': 'application/json'
                        }
                    }
                );

                if (!response.ok) {
                    throw new Error(`Server error: ${response.status}`);
                }

                const data = await response.json();

                if (!data.students || !Array.isArray(data.students)) {
                    throw new Error('Invalid server response');
                }

                currentStudentPage = data.current_page;
                lastStudentPage = data.last_page;

                studentTableBody.innerHTML = renderStudents(data.students);

                updateStudentPagination(
                    currentStudentPage,
                    lastStudentPage
                );

            } catch (error) {

                // Handle cancelled requests

                if (error.name === 'AbortError') {
                    console.log('Previous student request cancelled.');
                    return;
                }

                // Handle other errors

                console.error('Student loading error:', error);

                studentTableBody.innerHTML = `
                    <tr class="border-b border-gray-200">
                        <td colspan="5" class="px-4 py-6 text-center text-sm text-red-600">
                            Unable to load students. Please try again.
                        </td>
                    </tr>
                `;
            }
        }


        // Render Student Records

        function renderStudents(students) {

            if (students.length === 0) {
                return `
                    <tr class="border-b border-gray-200">
                        <td colspan="5" class="px-4 py-6 text-center text-sm text-gray-500">No students found.</td>
                    </tr>
                `;
            }

            return students.map(student => `
                <tr class="border-b border-gray-200 hover:bg-gray-50">
                    <td class="whitespace-nowrap px-4 py-3 text-gray-700">${escapeHTML(student.id)}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-gray-700">${escapeHTML(student.name)}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-gray-700">${escapeHTML(student.email)}</td>
                    <td class="whitespace-nowrap px-4 py-3 text-gray-700">${escapeHTML(student.phone)}</td>
                    <td class="whitespace-nowrap px-4 py-3">
                        <div class="flex items-center gap-3">
                        <a href="/students/${encodeURIComponent(student.id)}" class="font-medium text-blue-700 hover:text-blue-900">
                            View
                        </a>

                        <a href="/students/${encodeURIComponent(student.id)}/edit" class="font-medium text-blue-700 hover:text-blue-900">
                            Edit
                        </a>
                        </div>
                    </td>
                </tr>
            `).join('');
        }


        // Update Pagination Controls

        function updateStudentPagination(currentPage, lastPage) {

            const previousButton = document.querySelector('#student-previous');
            const nextButton = document.querySelector('#student-next');
            const pageLabel = document.querySelector('#student-page');

            previousButton.disabled = currentPage === 1;
            nextButton.disabled = currentPage === lastPage;

            pageLabel.textContent = `Page ${currentPage}`;
        }


        // Step 3.9: Load Students When Page Opens

        document.addEventListener('DOMContentLoaded', function () {

            loadStudents(1);

        });


        // Step 3.10: Next Button Event Listener

        document.querySelector('#student-next').addEventListener('click', function () {

            if (currentStudentPage < lastStudentPage) {

                loadStudents(currentStudentPage + 1);

            }

        });


        // Step 3.11: Previous Button Event Listener

        document.querySelector('#student-previous').addEventListener('click', function () {

            if (currentStudentPage > 1) {

                loadStudents(currentStudentPage - 1);

            }

        });


        // Step 3.12: Debounced Student Search

        document.querySelector('#student-search').addEventListener('input', function () {

            clearTimeout(studentSearchTimeout);

            studentSearchTimeout = setTimeout(function () {

                loadStudents(1);

            }, 300);

        });

    </script>

</x-layouts.app>
