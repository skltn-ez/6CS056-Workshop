<header class="bg-gray-900 text-white shadow">
    <div class="mx-auto flex max-w-6xl flex-col gap-3 px-4 py-4 sm:px-6 md:flex-row md:items-center md:justify-between lg:px-8">
        <strong class="text-lg font-bold tracking-tight md:text-xl">Training Institute Management</strong>

        <nav class="flex flex-wrap items-center gap-2 text-sm">
            @guest
                <a href="{{ route('register') }}"
                   class="rounded-md px-3 py-2 font-medium {{ request()->routeIs('register') ? 'bg-gray-700 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}">Register</a>
                <a href="{{ route('login') }}"
                   class="rounded-md px-3 py-2 font-medium {{ request()->routeIs('login') ? 'bg-gray-700 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}">Login</a>
            @endguest

            @auth
                <a href="{{ route('courses.index') }}"
                   class="rounded-md px-3 py-2 font-medium {{ request()->routeIs('courses.*') ? 'bg-gray-700 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}">Courses</a>
                <a href="{{ route('students.index') }}"
                   class="rounded-md px-3 py-2 font-medium {{ request()->routeIs('students.*') ? 'bg-gray-700 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}">Students</a>
                <span class="px-3 py-2 text-gray-400">{{ auth()->user()->name }} ({{ auth()->user()->role }})</span>
                <form class="inline" method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="cursor-pointer rounded-md px-3 py-2 font-medium text-gray-300 hover:bg-gray-700 hover:text-white">Log out</button>
                </form>
            @endauth
        </nav>
    </div>
</header>
