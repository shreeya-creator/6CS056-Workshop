@php
    $linkClasses = 'rounded-md px-3 py-2 font-medium hover:bg-gray-700';
    $activeClasses = 'bg-gray-700';
@endphp

<nav class="bg-gray-900 text-white">
    <div class="mx-auto flex max-w-6xl flex-col gap-3 px-4 py-3 md:flex-row md:items-center md:justify-between">
        <a href="{{ url('/') }}" class="text-xl font-bold">Training Institute</a>

        <div class="flex flex-col gap-1 md:flex-row md:items-center md:gap-2">
            @guest
                <a href="{{ route('register') }}"
                   class="{{ $linkClasses }} {{ request()->routeIs('register') ? $activeClasses : '' }}">Register</a>
                <a href="{{ route('login') }}"
                   class="{{ $linkClasses }} {{ request()->routeIs('login') ? $activeClasses : '' }}">Login</a>
            @endguest

            @auth
                <a href="{{ route('courses.index') }}"
                   class="{{ $linkClasses }} {{ request()->routeIs('courses.*') ? $activeClasses : '' }}">Courses</a>
                <a href="{{ route('students.index') }}"
                   class="{{ $linkClasses }} {{ request()->routeIs('students.*') ? $activeClasses : '' }}">Students</a>
                <span class="user-name px-3 py-2 text-gray-300">{{ auth()->user()->name }} ({{ auth()->user()->role }})</span>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="{{ $linkClasses }} w-full cursor-pointer text-left">Log Out</button>
                </form>
            @endauth
        </div>
    </div>
</nav>
