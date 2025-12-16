<nav class="navbar navbar-dark bg-dark px-4">
    <span class="navbar-brand">User Dashboard</span>
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button class="btn btn-outline-light btn-sm">Logout</button>
    </form>
</nav>


