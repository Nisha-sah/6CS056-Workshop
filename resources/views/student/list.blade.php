
<x-layouts.app title="Students">

    <h1>Students</h1>

    <!-- Create Student Button -->
    <a href="{{ route('students.create') }}" class="btn">
        Create Student
    </a>

    <!-- Step 3.5: Student Search Input -->
    <div class="form-group">
        <label for="student-search">Search Students</label>
        <input
            type="search"
            id="student-search"
            placeholder="Search by name, email, or phone..."
        >
    </div>

    <!-- Students Table -->
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Actions</th>
            </tr>
        </thead>

        <!-- Step 3.4: Student Table Body -->
        <tbody id="student-table-body">
            <tr>
                <td colspan="5">Loading students...</td>
            </tr>
        </tbody>
    </table>

    <!-- Step 3.6: Pagination Controls -->
    <div id="student-pagination">

        <button
            type="button"
            id="student-previous"
            disabled
        >
            Previous
        </button>

        <span id="student-page">Page 1</span>

        <button
            type="button"
            id="student-next"
            disabled
        >
            Next
        </button>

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
                    <tr>
                        <td colspan="5">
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
                    <tr>
                        <td colspan="5">No students found.</td>
                    </tr>
                `;
            }

            return students.map(student => `
                <tr>
                    <td>${escapeHTML(student.id)}</td>
                    <td>${escapeHTML(student.name)}</td>
                    <td>${escapeHTML(student.email)}</td>
                    <td>${escapeHTML(student.phone)}</td>
                    <td>
                        <a href="/students/${encodeURIComponent(student.id)}">
                            View
                        </a>

                        <a href="/students/${encodeURIComponent(student.id)}/edit">
                            Edit
                        </a>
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
