@extends('components.layouts.app')

@section('title', 'Add Student')

@section('content')

    <x-navbar />

    <div class="max-w-3xl mx-auto px-4 py-8 sm:px-6">

        <div class="mb-6">
            <h1 class="text-3xl font-bold text-gray-800">
                Add New Student
            </h1>

            <p class="mt-2 text-sm text-gray-500">
                Enter the student details below to register a new student.
            </p>
        </div>

        <x-alert />

        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8">

            <form action="{{ route('students.store') }}" method="POST">

                @csrf

                <x-students.form />

                <div class="mt-6 flex flex-col gap-3 sm:flex-row">

                    <button
                        type="submit"
                        class="rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700 cursor-pointer"
                    >
                        Save Student
                    </button>

                    <a
                        href="{{ route('students.index') }}"
                        class="rounded-lg border border-gray-300 px-5 py-2.5 text-center text-sm font-semibold text-gray-700 transition hover:bg-gray-100"
                    >
                        Back to Students List
                    </a>

                </div>

            </form>

        </div>

    </div>

    <x-footer />

@endsection
