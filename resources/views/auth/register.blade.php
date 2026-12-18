<x-layouts.app title="Register">

    <x-page-header title="Create an account" description="Register to manage your own tasks" />

    <div class="mx-auto w-full max-w-md rounded-lg border border-gray-200 bg-white p-5 shadow-sm sm:p-6 md:p-8">
        <form action="{{ route('register') }}" method="POST">
            @csrf

            <x-form.input label="Name" name="name" />
            <x-form.input label="Email" name="email" type="email" />
            <x-form.input label="Password" name="password" type="password" />
            <x-form.input label="Confirm Password" name="password_confirmation" type="password" />

            <x-button type="submit">Register</x-button>
            <a href="{{ route('login') }}" class="ml-2 inline-flex rounded-md bg-gray-200 px-4 py-2.5 text-sm font-semibold text-gray-800 hover:bg-gray-300">I already have an account</a>
        </form>
    </div>

</x-layouts.app>