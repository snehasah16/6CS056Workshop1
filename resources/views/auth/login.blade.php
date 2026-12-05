
<x-layouts.app title="Login">

    <div class="form-container">

        <h1>Login</h1>

        <form method="POST" action="{{ route('login.submit') }}">
            @csrf

            <x-form-input
                name="email"
                label="Email Address"
                type="email"
                :value="old('email')"
                required
            />

            <x-form-input
                name="password"
                label="Password"
                type="password"
                required
            />

            <button type="submit">Login</button>
        </form>

        <p>
            Don't have an account?
            <a href="{{ route('register') }}">Register here</a>
        </p>

    </div>

</x-layouts.app>
