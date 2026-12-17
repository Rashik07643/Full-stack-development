<x-layouts.app title="Login">

    <div class="max-w-md mx-auto my-8 bg-white rounded-xl shadow-sm border border-gray-200 p-6 sm:p-8">
    <h1 class="text-3xl font-bold text-gray-900 text-center mb-8">Login</h1>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <x-form-input
            name="email"
            label="Email"
            type="email"
            required
        />

        <x-form-input
            name="password"
            label="Password"
            type="password"
            required
        />

        <button type="submit" class="w-full inline-flex items-center justify-center rounded-md px-4 py-2 text-sm font-medium cursor-pointer transition bg-blue-600 text-white hover:bg-blue-700">
            Login
        </button>
    </form>

    <p class="mt-6 text-center text-sm text-gray-600">
        Don't have an account?
        <a class="text-blue-600 font-medium hover:underline" href="{{ route('register') }}">Register here</a>
    </p>

    </div>
</x-layouts.app>