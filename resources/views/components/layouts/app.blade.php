<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $title ?? 'Task Manager' }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-50 text-gray-900">
    <div class="min-h-screen flex flex-col">
        <x-navigation />
        <main class="flex-1 w-full mx-auto max-w-7xl px-4 py-6 sm:px-6 md:px-8 md:py-10">
            {{ $slot }}
        </main>
        <x-footer />
    </div>
    @stack("scripts")
</body>

</html>