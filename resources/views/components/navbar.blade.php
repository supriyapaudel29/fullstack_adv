<nav class="bg-gray-900 text-white shadow-md">
    <div class="max-w-7xl mx-auto px-4 py-4 sm:px-6 lg:px-8">

        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">

            {{-- Application Name --}}
            <a href="{{ route('students.index') }}"
                class="text-xl font-bold tracking-wide hover:text-blue-300 transition">
                Training Institute
            </a>

            {{-- Navigation Links --}}
            <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:gap-3">

                <a href="{{ route('students.index') }}"
                    class="px-3 py-2 rounded-md hover:bg-gray-700 transition
                    {{ request()->routeIs('students.index') ? 'bg-gray-700 text-blue-300' : '' }}">
                    Students
                </a>

                <a href="{{ route('students.create') }}"
                    class="px-3 py-2 rounded-md hover:bg-gray-700 transition
                    {{ request()->routeIs('students.create') ? 'bg-gray-700 text-blue-300' : '' }}">
                    Add Student
                </a>

                <a href="{{ route('courses.index') }}"
                    class="px-3 py-2 rounded-md hover:bg-gray-700 transition
                    {{ request()->routeIs('courses.index') ? 'bg-gray-700 text-blue-300' : '' }}">
                    Courses
                </a>

                <a href="{{ route('courses.create') }}"
                    class="px-3 py-2 rounded-md hover:bg-gray-700 transition
                    {{ request()->routeIs('courses.create') ? 'bg-gray-700 text-blue-300' : '' }}">
                    Add Course
                </a>

            </div>

        </div>

    </div>
</nav>
