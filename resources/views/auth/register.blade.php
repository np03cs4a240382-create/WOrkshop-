<x-layouts.app title="Register">
    <h1>Create an Account</h1>

    <form action="{{ route('register.store') }}" method="POST">
        @csrf

        <x-form-input name="name" label="Name" autocomplete="name" />
        <x-form-input name="email" label="Email" type="email" autocomplete="email" />
        <x-form-input name="password" label="Password" type="password" autocomplete="new-password" />
        <x-form-input
            name="password_confirmation"
            label="Confirm Password"
            type="password"
            autocomplete="new-password"
        />

        <button type="submit">Register</button>
    </form>

    <p>
        Already have an account?
        <a href="{{ route('login') }}">Log In</a>
    </p>
</x-layouts.app>
