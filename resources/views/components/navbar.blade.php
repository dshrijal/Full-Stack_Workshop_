<nav>
    <a href="{{ url('/') }}">Home</a> |
    @auth
        <a href="{{ route('courses.index') }}">Courses</a> |
        <a href="{{ route('students.index') }}">Students</a> |
        <span>{{ auth()->user()->name }} ({{ auth()->user()->role }})</span>
        <form method="POST" action="{{ route('logout') }}" style="display:inline;">
            @csrf
            <button type="submit">Log Out</button>
        </form>
    @endauth
    @guest
        <a href="{{ route('register') }}">Register</a> |
        <a href="{{ route('login') }}">Login</a>
    @endguest
</nav>
