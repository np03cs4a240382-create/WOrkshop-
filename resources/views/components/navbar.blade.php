<nav class="bg-gray-900 text-white">
    <div class="mx-auto flex w-full max-w-7xl flex-col gap-3 px-4 py-4 sm:px-6 md:flex-row md:items-center md:justify-between lg:px-8">
        <a href="/" class="text-lg font-semibold tracking-wide text-white">
            Student Course App
        </a>

        <div class="flex flex-col gap-1 sm:flex-row sm:items-center sm:gap-2">
        @guest
            <a href="{{ route('register') }}"
               class="rounded-md px-3 py-2 text-sm font-medium text-gray-200 transition-colors hover:bg-gray-800 hover:text-white">
                Register
            </a>
            <a href="{{ route('login') }}"
               class="rounded-md px-3 py-2 text-sm font-medium text-gray-200 transition-colors hover:bg-gray-800 hover:text-white">
                Login
            </a>
        @endguest

        @auth
            <a href="{{ route('courses.index') }}"
               class="rounded-md px-3 py-2 text-sm font-medium transition-colors hover:bg-gray-800 hover:text-white {{ request()->routeIs('courses.*') ? 'bg-gray-800 text-white' : 'text-gray-200' }}">
                Courses
            </a>

            <a href="{{ route('students.index') }}"
               class="rounded-md px-3 py-2 text-sm font-medium transition-colors hover:bg-gray-800 hover:text-white {{ request()->routeIs('students.*') ? 'bg-gray-800 text-white' : 'text-gray-200' }}">
                Students
            </a>

            <form action="{{ route('logout') }}" method="POST" class="inline-flex">
                @csrf
                <button type="submit"
                        class="cursor-pointer rounded-md px-3 py-2 text-sm font-medium text-gray-200 transition-colors hover:bg-gray-800 hover:text-white">
                    Log Out
                </button>
            </form>
        @endauth
        </div>
    </div>
</nav>