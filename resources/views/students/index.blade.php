@extends('components.layouts.app')

@section('title', 'Students List')

@section('content')

    <x-navbar />

    <div class="mx-auto w-full max-w-7xl px-4 py-8 sm:px-6 lg:px-8">

        {{-- Page Heading --}}
        <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

            <div>
                <h1 class="text-3xl font-bold text-gray-800">
                    Students List
                </h1>

                <p class="mt-2 text-sm text-gray-500">
                    View, search and manage registered students.
                </p>
            </div>

            <a
                href="{{ route('students.create') }}"
                class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700"
            >
                + Add New Student
            </a>

        </div>

        <x-alert />

        {{-- Student Search --}}
        <div class="mb-6 rounded-xl border border-gray-200 bg-white p-5 shadow-sm">

            <label
                for="student-search"
                class="mb-2 block text-sm font-semibold text-gray-700"
            >
                Search Students
            </label>

            <input
                type="search"
                id="student-search"
                placeholder="Search by student name, email or phone..."
                class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm text-gray-800 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100 sm:max-w-md"
            >

        </div>

        {{-- Student Table --}}
        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">

            <div class="overflow-x-auto">

                <table class="w-full min-w-[1000px] text-left text-sm">

                    <thead class="bg-gray-100 text-xs uppercase tracking-wider text-gray-600">

                        <tr>
                            <th class="px-5 py-4 font-semibold">ID</th>
                            <th class="px-5 py-4 font-semibold">Name</th>
                            <th class="px-5 py-4 font-semibold">Email</th>
                            <th class="px-5 py-4 font-semibold">Phone</th>
                            <th class="px-5 py-4 font-semibold">Address</th>
                            <th class="px-5 py-4 font-semibold">Date of Birth</th>
                            <th class="px-5 py-4 font-semibold">Age</th>
                            <th class="px-5 py-4 font-semibold">Actions</th>
                        </tr>

                    </thead>

                    <tbody
                        id="student-table-body"
                        class="divide-y divide-gray-200"
                    >
                        {{-- Students will be loaded using Fetch API --}}
                    </tbody>

                </table>

            </div>

        </div>

        {{-- Student Pagination --}}
        <div
            id="student-pagination"
            class="mt-6 flex flex-col items-center justify-between gap-4 rounded-xl border border-gray-200 bg-white p-4 shadow-sm sm:flex-row"
        >

            <button
                type="button"
                id="student-previous"
                disabled
                class="rounded-lg border border-gray-300 px-5 py-2 text-sm font-medium text-gray-700 transition hover:bg-gray-100 disabled:cursor-not-allowed disabled:opacity-40"
            >
                Previous
            </button>

            <span
                id="student-page"
                class="text-sm font-medium text-gray-600"
            >
                Page 1
            </span>

            <button
                type="button"
                id="student-next"
                disabled
                class="rounded-lg border border-gray-300 px-5 py-2 text-sm font-medium text-gray-700 transition hover:bg-gray-100 disabled:cursor-not-allowed disabled:opacity-40"
            >
                Next
            </button>

        </div>

    </div>

    <x-footer />

    {{-- Student Search and Pagination JavaScript --}}
    <script>

        // Pagination state variables
        let currentStudentPage = 1;
        let lastStudentPage = 1;
        let studentController = null;
        let studentSearchTimeout;

        // Load students using Fetch API
        async function loadStudents(page = 1) {

            const searchInput = document.querySelector('#student-search');
            const studentTableBody = document.querySelector('#student-table-body');

            const search = searchInput.value;

            // Abort previous request
            if (studentController) {
                studentController.abort();
            }

            // Create new AbortController
            studentController = new AbortController();

            // Build request URL
            const params = new URLSearchParams({
                search: search,
                page: page
            });

            const url = `{{ route('students.data') }}?${params.toString()}`;

            try {

                // Send Fetch request
                const response = await fetch(url, {
                    signal: studentController.signal,
                    headers: {
                        'Accept': 'application/json'
                    }
                });

                // Check response status
                if (!response.ok) {
                    throw new Error('Failed to load students.');
                }

                // Convert response to JSON
                const data = await response.json();

                // Render student table
                studentTableBody.innerHTML = renderStudents(data);

                // Update pagination state
                currentStudentPage = data.current_page;
                lastStudentPage = data.last_page;

                // Update pagination controls
                updateStudentPagination(
                    currentStudentPage,
                    lastStudentPage
                );

            } catch (error) {

                // Ignore cancelled requests
                if (error.name === 'AbortError') {
                    return;
                }

                console.error('Student loading error:', error);

                studentTableBody.innerHTML = `
                    <tr>
                        <td colspan="8" class="px-5 py-8 text-center text-red-600">
                            Unable to load students. Please try again.
                        </td>
                    </tr>
                `;
            }
        }

        // Render students
        function renderStudents(data) {

            let studentTableRows = '';

            // Check if students exist
            if (data.students.length === 0) {
                return `
                    <tr>
                        <td colspan="8" class="px-5 py-8 text-center text-gray-500">
                            No students found.
                        </td>
                    </tr>
                `;
            }

            // Create table rows
            data.students.forEach(student => {

                studentTableRows += `
                    <tr class="transition hover:bg-gray-50">

                        <td class="px-5 py-4 text-gray-600">
                            ${student.id}
                        </td>

                        <td class="px-5 py-4 font-medium text-gray-800">
                            ${student.name}
                        </td>

                        <td class="px-5 py-4 text-gray-600">
                            ${student.email}
                        </td>

                        <td class="px-5 py-4 text-gray-600">
                            ${student.phone}
                        </td>

                        <td class="px-5 py-4 text-gray-600">
                            ${student.address ?? ''}
                        </td>

                        <td class="px-5 py-4 text-gray-600">
                            ${student.date_of_birth ?? ''}
                        </td>

                        <td class="px-5 py-4 text-gray-600">
                            ${calculateAge(student.date_of_birth)}
                        </td>

                        <td class="px-5 py-4">
                            <a
                                href="/students/${student.id}/edit"
                                class="font-medium text-indigo-600 hover:text-indigo-800"
                            >
                                Edit
                            </a>
                        </td>

                    </tr>
                `;
            });

            return studentTableRows;
        }

        // Calculate student age
        function calculateAge(dateOfBirth) {

            if (!dateOfBirth) {
                return '';
            }

            const birthDate = new Date(dateOfBirth);
            const today = new Date();

            let age = today.getFullYear() - birthDate.getFullYear();

            const monthDifference = today.getMonth() - birthDate.getMonth();

            if (
                monthDifference < 0 ||
                (monthDifference === 0 && today.getDate() < birthDate.getDate())
            ) {
                age--;
            }

            return age;
        }

        // Update pagination controls
        function updateStudentPagination(currentStudentPage, lastStudentPage) {

            const previousButton = document.querySelector('#student-previous');
            const nextButton = document.querySelector('#student-next');
            const pageLabel = document.querySelector('#student-page');

            // Disable Previous on first page
            previousButton.disabled = currentStudentPage === 1;

            // Disable Next on last page
            nextButton.disabled = currentStudentPage === lastStudentPage;

            // Display page number
            pageLabel.textContent = `Page ${currentStudentPage} of ${lastStudentPage}`;
        }

        // Load first page when page opens
        document.addEventListener('DOMContentLoaded', function () {

            loadStudents(1);

        });

        // Next button
        document.querySelector('#student-next').addEventListener('click', function () {

            if (currentStudentPage < lastStudentPage) {
                loadStudents(currentStudentPage + 1);
            }

        });

        // Previous button
        document.querySelector('#student-previous').addEventListener('click', function () {

            if (currentStudentPage > 1) {
                loadStudents(currentStudentPage - 1);
            }

        });

        // Debounced student search
        document.querySelector('#student-search').addEventListener('input', function () {

            clearTimeout(studentSearchTimeout);

            studentSearchTimeout = setTimeout(() => {
                loadStudents(1);
            }, 300);

        });

    </script>

@endsection
