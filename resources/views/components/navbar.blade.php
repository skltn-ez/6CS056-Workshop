<header>
    <strong>Training Institute Management</strong>

    <nav>
        @guest
            <a href="{{ route('register') }}">Register</a>
            <a href="{{ route('login') }}">Login</a>
        @endguest

        @auth
            <a href="{{ route('courses.index') }}">Courses</a>
            <a href="{{ route('students.index') }}">Students</a>
            <span style="margin-right: 20px;">{{ auth()->user()->name }} ({{ auth()->user()->role }})</span>
            <form class="inline" method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn secondary">Log out</button>
            </form>
        @endauth
    </nav>
</header>
