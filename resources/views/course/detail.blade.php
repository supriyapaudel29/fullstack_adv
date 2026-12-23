@extends('components.layouts.app')

@section('title', 'Course Details')

@section('content')

    <x-navbar />

    <div class="mx-auto w-full max-w-4xl px-4 py-8 sm:px-6">

        {{-- Page Heading --}}
        <div class="mb-6">
            <h1 class="text-3xl font-bold text-gray-800">
                Course Details
            </h1>

            <p class="mt-2 text-sm text-gray-500">
                View complete information about this course.
            </p>
        </div>

        <x-alert />

        {{-- Course Information Card --}}
        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">

            <div class="border-b border-gray-200 bg-gray-50 px-6 py-5">
                <h2 class="text-xl font-semibold text-gray-800">
                    {{ $course->name }}
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    Course ID: {{ $course->id }}
                </p>
            </div>

            <div class="divide-y divide-gray-100">

                <div class="grid grid-cols-1 gap-2 px-6 py-4 sm:grid-cols-3">
                    <p class="text-sm font-semibold text-gray-600">Description</p>
                    <p class="text-sm text-gray-800 sm:col-span-2">
                        {{ $course->description ?: 'No description available.' }}
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-2 px-6 py-4 sm:grid-cols-3">
                    <p class="text-sm font-semibold text-gray-600">Duration</p>
                    <p class="text-sm text-gray-800 sm:col-span-2">
                        {{ $course->duration }} days
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-2 px-6 py-4 sm:grid-cols-3">
                    <p class="text-sm font-semibold text-gray-600">Fee</p>
                    <p class="text-sm text-gray-800 sm:col-span-2">
                        Rs. {{ $course->fee }}
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-2 px-6 py-4 sm:grid-cols-3">
                    <p class="text-sm font-semibold text-gray-600">Difficulty</p>
                    <p class="text-sm text-gray-800 sm:col-span-2">
                        {{ $course->difficulty }}
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-2 px-6 py-4 sm:grid-cols-3">
                    <p class="text-sm font-semibold text-gray-600">Status</p>

                    <p class="sm:col-span-2">

                        @if ($course->is_active)
                            <span class="inline-block rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">
                                Active
                            </span>
                        @else
                            <span class="inline-block rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-700">
                                Inactive
                            </span>
                        @endif

                    </p>
                </div>

            </div>

            {{-- Action Buttons --}}
            <div class="flex flex-col gap-3 border-t border-gray-200 bg-gray-50 px-6 py-5 sm:flex-row">

                <a
                    href="{{ route('courses.edit', $course) }}"
                    class="rounded-lg bg-blue-600 px-5 py-2.5 text-center text-sm font-semibold text-white transition hover:bg-blue-700"
                >
                    Edit Course
                </a>

                <a
                    href="{{ route('courses.index') }}"
                    class="rounded-lg border border-gray-300 px-5 py-2.5 text-center text-sm font-semibold text-gray-700 transition hover:bg-gray-100"
                >
                    Back to Courses
                </a>

            </div>

        </div>

    </div>

    <x-footer />

@endsection
