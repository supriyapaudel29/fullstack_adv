@extends('components.layouts.app')

@section('title', 'Edit Course')

@section('content')

    <x-navbar />

    <div class="max-w-3xl mx-auto px-4 py-8 sm:px-6">

        <div class="mb-6">
            <h1 class="text-3xl font-bold text-gray-800">
                Edit Course
            </h1>

            <p class="mt-2 text-sm text-gray-500">
                Update the course information below.
            </p>
        </div>

        <x-alert />

        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8">

            <form action="{{ route('courses.update', $course) }}" method="POST">

                @csrf
                @method('PUT')

                @include('course._form')

                <div class="mt-6 flex flex-col gap-3 sm:flex-row">

                    <button
                        type="submit"
                        class="rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700 cursor-pointer"
                    >
                        Update Course
                    </button>

                    <a
                        href="{{ route('courses.index') }}"
                        class="rounded-lg border border-gray-300 px-5 py-2.5 text-center text-sm font-semibold text-gray-700 transition hover:bg-gray-100"
                    >
                        Back to Courses
                    </a>

                </div>

            </form>

        </div>

    </div>

    <x-footer />

@endsection
