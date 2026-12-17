
<nav class="bg-gray-900 text-white px-6 py-4">

    <div class="flex flex-col items-center justify-between gap-4 md:flex-row">

        <!-- Application Name -->
        <h1 class="text-xl font-bold">
            Training Institute
        </h1>

        <!-- Navigation Links -->
        <div class="flex w-full flex-col items-stretch gap-2 md:w-auto md:flex-row md:items-center md:gap-4">

            <a href="{{ route('dashboard') }}"
               class="w-full rounded-md px-3 py-3 text-center hover:bg-gray-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white md:w-auto md:py-2">
                Dashboard
            </a>

            <a href="{{ route('courses.index') }}"
               class="w-full rounded-md px-3 py-3 text-center hover:bg-gray-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white md:w-auto md:py-2">
                Courses
            </a>

            <a href="{{ route('students.index') }}"
               class="w-full rounded-md px-3 py-3 text-center hover:bg-gray-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white md:w-auto md:py-2">
                Students
            </a>

            <!-- Logout -->
            <form method="POST" action="{{ route('logout') }}" class="w-full md:w-auto">
                @csrf

                <button type="submit"
                        class="inline-flex min-h-10 w-full cursor-pointer items-center justify-center rounded-md border border-gray-600 px-3 py-2 text-sm font-medium text-white hover:bg-gray-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white md:w-auto">
                    Logout
                </button>
            </form>

        </div>

    </div>

</nav>
