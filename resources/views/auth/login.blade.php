<x-layouts.app title="Login">

    <h1>Login</h1>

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

        <button type="submit" class="btn">
            Login
        </button>
    </form>

    <p>
        Don't have an account?
        <a href="{{ route('register') }}">Register here</a>
    </p>

</x-layouts.app>