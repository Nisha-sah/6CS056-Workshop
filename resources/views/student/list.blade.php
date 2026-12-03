
<x-layouts.app title="Students">

    <h1>Students</h1>

    <a href="{{ route('students.create') }}" class="btn">
        Create Student
    </a>

    {{-- Step 3.5: Search input --}}
    <div>
        <input
            type="text"
            id="student-search"
            placeholder="Search students..."
        >
    </div>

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

        {{-- Step 3.4: Students loaded using Fetch API --}}
        <tbody id="student-table-body">
            {{-- JavaScript will add student rows here --}}
        </tbody>
    </table>

    {{-- Step 3.6: Pagination controls --}}
    <div>
        <button type="button" id="student-previous" disabled>
            Previous
        </button>

        <span id="student-page">Page 1</span>

        <button type="button" id="student-next" disabled>
            Next
        </button>
    </div>

</x-layouts.app>
