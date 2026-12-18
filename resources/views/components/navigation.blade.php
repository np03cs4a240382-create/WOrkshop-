<header class="bg-gray-900 text-white">
    <div class="mx-auto flex w-full max-w-7xl flex-col gap-3 px-4 py-4 md:flex-row md:items-center md:justify-between md:px-6">
        <a href="{{ route('tasks.index') }}" class="text-lg font-bold">Task Manager</a>
        <nav class="flex flex-col gap-2 md:flex-row md:items-center">
        @auth
        <a href="{{ route('tasks.index') }}"
            class="rounded-md px-3 py-2 text-sm font-medium hover:bg-gray-700 {{ request()->routeIs('tasks.index') ? 'bg-gray-700 text-white' : 'text-gray-200' }}">
            Tasks
        </a>

        <a href="{{ route('tasks.create') }}"
            class="rounded-md px-3 py-2 text-sm font-medium hover:bg-gray-700 {{ request()->routeIs('tasks.create') ? 'bg-gray-700 text-white' : 'text-gray-200' }}">
            Create Task
        </a>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="w-full cursor-pointer rounded-md px-3 py-2 text-sm font-medium text-gray-200 hover:bg-gray-700 md:w-auto">Log out</button>
        </form>
        @endauth

        @guest
        <a href="{{ route('login') }}" class="rounded-md px-3 py-2 text-sm font-medium text-gray-200 hover:bg-gray-700">Log in</a>
        <a href="{{ route('register') }}" class="rounded-md px-3 py-2 text-sm font-medium text-gray-200 hover:bg-gray-700">Register</a>
        @endguest
        </nav>
    </div>
</header>