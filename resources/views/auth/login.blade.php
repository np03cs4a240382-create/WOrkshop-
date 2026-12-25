<x-layouts.app title="Log In">
    <div>
        <section>
            <div>
                <h1>Log In</h1>
                <p>Sign in to manage courses and students.</p>
            </div>

            <form action="{{ route('login.store') }}" method="POST">
                @csrf

                <x-form-input name="email" label="Email" type="email" autocomplete="email" />
                <x-form-input name="password" label="Password" type="password" autocomplete="current-password" />

                <button
                    type="submit"
                >
                    Log In
                </button>
            </form>

            <p>
                Don't have an account?
                <a href="{{ route('register') }}">
                    Register
                </a>
            </p>
        </section>
    </div>
</x-layouts.app>
