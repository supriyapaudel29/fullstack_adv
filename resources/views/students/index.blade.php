@extends('components.layouts.app')

@section('title', 'Students List')

@section('content')

    <x-navbar />

    <h1>Students List</h1>

    <x-alert />

    <a href="{{ route('students.create') }}">Add New Student</a>

    <br><br>

    {{-- Student Search --}}
    <div class="form-group">
        <label for="student-search">Search Students</label>

        <input
            type="search"
            id="student-search"
            placeholder="Search students..."
        >
    </div>

    <br>

    {{-- Student Table --}}
    <table border="1" cellpadding="10">

        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Address</th>
                <th>Date of Birth</th>
                <th>Age</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody id="student-table-body">
            {{-- Students will be loaded using Fetch API --}}
        </tbody>

    </table>

    <br>

    {{-- Student Pagination --}}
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
                        <td colspan="8">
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
                        <td colspan="8">No students found.</td>
                    </tr>
                `;
            }

            // Create table rows
            data.students.forEach(student => {

                studentTableRows += `
                    <tr>
                        <td>${student.id}</td>
                        <td>${student.name}</td>
                        <td>${student.email}</td>
                        <td>${student.phone}</td>
                        <td>${student.address ?? ''}</td>
                        <td>${student.date_of_birth ?? ''}</td>
                        <td>${calculateAge(student.date_of_birth)}</td>

                        <td>
                            <a href="/students/${student.id}/edit">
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
