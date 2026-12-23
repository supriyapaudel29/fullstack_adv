<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Register</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen flex items-center justify-center bg-gray-100 px-4 py-8">

    <div class="w-full max-w-md rounded-xl bg-white p-8 shadow-lg">

        <div class="mb-8 text-center">
            <h1 class="text-3xl font-bold text-gray-800">
                Create an Account
            </h1>

            <p class="mt-2 text-sm text-gray-500">
                Register to get started.
            </p>
        </div>

        @if ($errors->any())
            <div class="mb-5 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('register') }}" method="POST" class="space-y-5">

            @csrf

            <div>
                <label for="name" class="mb-2 block text-sm font-semibold text-gray-700">
                    Full Name
                </label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name') }}"
                    required
                    class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                    placeholder="Enter your full name"
                >
            </div>

            <div>
                <label for="email" class="mb-2 block text-sm font-semibold text-gray-700">
                    Email Address
                </label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                    placeholder="Enter your email"
                >
            </div>

            <div>
                <label for="password" class="mb-2 block text-sm font-semibold text-gray-700">
                    Password
                </label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    required
                    class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                    placeholder="Create a password"
                >
            </div>

            <div>
                <label for="password_confirmation" class="mb-2 block text-sm font-semibold text-gray-700">
                    Confirm Password
                </label>

                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    required
                    class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                    placeholder="Confirm your password"
                >
            </div>

            <button
                type="submit"
                class="w-full rounded-lg bg-blue-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-blue-700 cursor-pointer"
            >
                Register
            </button>

        </form>

        <p class="mt-6 text-center text-sm text-gray-600">
            Already have an account?

            <a href="{{ route('login') }}" class="font-semibold text-blue-600 hover:text-blue-800">
                Login here
            </a>
        </p>

    </div>

</body>

</html>
