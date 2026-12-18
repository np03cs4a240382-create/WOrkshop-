<x-layouts.app title="Register">
    <div class="flex min-h-[60vh] items-center justify-center py-8">
        <section class="w-full max-w-md rounded-lg border border-gray-200 bg-white p-5 shadow-sm sm:p-8">
            <div class="mb-6">
                <h1 class="text-2xl font-semibold tracking-tight text-gray-900">Create an Account</h1>
                <p class="mt-1 text-sm text-gray-600">Register to access the training institute system.</p>
            </div>

            <form action="{{ route('register.store') }}" method="POST" class="space-y-5">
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

                <button
                    type="submit"
                    class="inline-flex w-full cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white transition-colors hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                >
                    Register
                </button>
            </form>

            <p class="mt-6 text-center text-sm text-gray-600">
                Already have an account?
                <a href="{{ route('login') }}" class="font-medium text-blue-700 underline hover:text-blue-900">
                    Log In
                </a>
            </p>
        </section>
    </div>
</x-layouts.app>
