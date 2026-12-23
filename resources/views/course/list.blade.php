@extends('components.layouts.app')

@section('title', 'Courses')

@section('content')

    <x-navbar />

    <div class="mx-auto w-full max-w-7xl px-4 py-8 sm:px-6 lg:px-8">

        {{-- Page Heading --}}
        <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

            <div>
                <h1 class="text-3xl font-bold text-gray-800">
                    All Courses
                </h1>

                <p class="mt-2 text-sm text-gray-500">
                    View, search and manage all available courses.
                </p>
            </div>

            <a
                href="{{ route('courses.create') }}"
                class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700"
            >
                + Add New Course
            </a>

        </div>

        <x-alert />

        {{-- Course Search --}}
        <div class="mb-6 rounded-xl border border-gray-200 bg-white p-5 shadow-sm">

            <label
                for="course-search"
                class="mb-2 block text-sm font-semibold text-gray-700"
            >
                Search Courses
            </label>

            <input
                type="search"
                id="course-search"
                placeholder="Search by course name..."
                class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm text-gray-800 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100 sm:max-w-md"
            >

        </div>

        {{-- Course Table --}}
        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">

            <div class="overflow-x-auto">

                <table class="w-full min-w-[850px] text-left text-sm">

                    <thead class="bg-gray-100 text-xs uppercase tracking-wider text-gray-600">

                        <tr>
                            <th class="px-5 py-4 font-semibold">ID</th>
                            <th class="px-5 py-4 font-semibold">Name</th>
                            <th class="px-5 py-4 font-semibold">Duration</th>
                            <th class="px-5 py-4 font-semibold">Fee</th>
                            <th class="px-5 py-4 font-semibold">Difficulty</th>
                            <th class="px-5 py-4 font-semibold">Active</th>
                            <th class="px-5 py-4 font-semibold">Actions</th>
                        </tr>

                    </thead>

                    <tbody id="course-results" class="divide-y divide-gray-200">

                        @forelse ($courses as $course)

                            <tr class="transition hover:bg-gray-50">

                                <td class="px-5 py-4 text-gray-600">
                                    {{ $course->id }}
                                </td>

                                <td class="px-5 py-4 font-medium text-gray-800">
                                    {{ $course->name }}
                                </td>

                                <td class="px-5 py-4 text-gray-600">
                                    {{ $course->duration }} days
                                </td>

                                <td class="px-5 py-4 text-gray-600">
                                    Rs. {{ $course->fee }}
                                </td>

                                <td class="px-5 py-4 text-gray-600">
                                    {{ $course->difficulty }}
                                </td>

                                <td class="px-5 py-4">

                                    @if ($course->is_active)
                                        <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-700">
                                            Yes
                                        </span>
                                    @else
                                        <span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-600">
                                            No
                                        </span>
                                    @endif

                                </td>

                                <td class="px-5 py-4">

                                    <div class="flex items-center gap-3">

                                        <a
                                            href="{{ route('courses.show', $course) }}"
                                            class="font-medium text-blue-600 hover:text-blue-800"
                                        >
                                            View
                                        </a>

                                        <a
                                            href="{{ route('courses.edit', $course) }}"
                                            class="font-medium text-indigo-600 hover:text-indigo-800"
                                        >
                                            Edit
                                        </a>

                                        <x-delete-form :action="route('courses.destroy', $course)" />

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="7" class="px-5 py-8 text-center text-gray-500">
                                    No courses found.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

    <x-footer />

    {{-- Course Search JavaScript --}}
    <script>
        const searchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');

        let searchTimeout;
        let courseController = null;

        // Search courses using Fetch API
        async function searchCourses(search) {

            // Abort previous request
            if (courseController) {
                courseController.abort();
            }

            // Create new controller
            courseController = new AbortController();

            // Build search URL
            const params = new URLSearchParams({
                search: search
            });

            const url = `{{ route('courses.search') }}?${params.toString()}`;

            try {
                const response = await fetch(url, {
                    signal: courseController.signal,
                    headers: {
                        'Accept': 'application/json'
                    }
                });

                // Check response status
                if (!response.ok) {
                    throw new Error('Failed to search courses.');
                }

                // Convert response to JSON
                const courses = await response.json();

                // Clear old results
                courseResults.innerHTML = '';

                // Display no results message
                if (courses.length === 0) {
                    courseResults.innerHTML = `
                        <tr>
                            <td colspan="7" class="px-5 py-8 text-center text-gray-500">
                                No courses found.
                            </td>
                        </tr>
                    `;
                    return;
                }

                // Display matching courses
                courses.forEach(course => {
                    courseResults.innerHTML += buildTableRow(course);
                });

            } catch (error) {

                // Ignore cancelled requests
                if (error.name === 'AbortError') {
                    return;
                }

                console.error('Course search error:', error);

                courseResults.innerHTML = `
                    <tr>
                        <td colspan="7" class="px-5 py-8 text-center text-red-600">
                            Unable to load courses. Please try again.
                        </td>
                    </tr>
                `;
            }
        }

        // Build course table row
        function buildTableRow(course) {

            const csrfToken = document.querySelector('meta[name="csrf-token"]')
                ?.getAttribute('content');

            return `
                <tr class="transition hover:bg-gray-50">

                    <td class="px-5 py-4 text-gray-600">${course.id}</td>

                    <td class="px-5 py-4 font-medium text-gray-800">${course.name}</td>

                    <td class="px-5 py-4 text-gray-600">${course.duration} days</td>

                    <td class="px-5 py-4 text-gray-600">
                        Rs. ${Number(course.fee).toFixed(2)}
                    </td>

                    <td class="px-5 py-4 text-gray-600">${course.difficulty}</td>

                    <td class="px-5 py-4">
                        ${course.is_active
                            ? '<span class="rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-700">Yes</span>'
                            : '<span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-600">No</span>'
                        }
                    </td>

                    <td class="px-5 py-4">

                        <div class="flex items-center gap-3">

                            <a
                                href="/courses/${course.id}"
                                class="font-medium text-blue-600 hover:text-blue-800"
                            >
                                View
                            </a>

                            <a
                                href="/courses/${course.id}/edit"
                                class="font-medium text-indigo-600 hover:text-indigo-800"
                            >
                                Edit
                            </a>

                            <form
                                action="/courses/${course.id}"
                                method="POST"
                                class="inline-block"
                                onsubmit="return confirm('Are you sure you want to delete this record?')"
                            >
                                <input
                                    type="hidden"
                                    name="_token"
                                    value="${csrfToken}"
                                >

                                <input
                                    type="hidden"
                                    name="_method"
                                    value="DELETE"
                                >

                                <button
                                    type="submit"
                                    class="rounded-md bg-red-600 px-3 py-1.5 text-xs font-medium text-white transition hover:bg-red-700 cursor-pointer"
                                >
                                    Delete
                                </button>

                            </form>

                        </div>

                    </td>

                </tr>
            `;
        }

        // Debouncing search input
        searchInput.addEventListener('input', function () {

            clearTimeout(searchTimeout);

            searchTimeout = setTimeout(() => {
                searchCourses(this.value);
            }, 300);

        });
    </script>

@endsection
