{{-- Usage: <x-search-bar id="search" placeholder="Search tasks..." /> --}}
@props(['id' => 'search', 'placeholder' => 'Search...'])

<input type="text" id="{{ $id }}" class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2.5 text-sm shadow-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500/30"
    placeholder="{{ $placeholder }}" value="{{ request('search') }}">