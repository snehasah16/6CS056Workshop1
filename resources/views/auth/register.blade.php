
<x-layouts.app title="Register">

    <div class="form-container">

        <h1>Create an Account</h1>

        <form method="POST" action="{{ route('register.submit') }}">
            @csrf

            <x-form-input
                name="name"
                label="Full Name"
                type="text"
                :value="old('name')"
                required
            />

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

            <x-form-input
                name="password_confirmation"
                label="Confirm Password"
                type="password"
                required
            />

            <button type="submit">Register</button>
        </form>

        <p>
            Already have an account?
            <a href="{{ route('login') }}">Login here</a>
        </p>

    </div>

</x-layouts.app>
