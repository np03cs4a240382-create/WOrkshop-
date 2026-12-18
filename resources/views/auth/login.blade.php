<x-layouts.app title="Log in">

    <x-page-header title="Log in" description="Sign in to see your tasks" />

    <div class="mx-auto w-full max-w-md rounded-lg border border-gray-200 bg-white p-5 shadow-sm sm:p-6 md:p-8">
        <form action="{{ route('login') }}" method="POST">
            @csrf

            <x-form.input label="Email" name="email" type="email" />
            <x-form.input label="Password" name="password" type="password" />

            <x-button type="submit">Log in</x-button>
            <a href="{{ route('register') }}" class="ml-2 inline-flex rounded-md bg-gray-200 px-4 py-2.5 text-sm font-semibold text-gray-800 hover:bg-gray-300">Create an account</a>
        </form>
    </div>

</x-layouts.app>