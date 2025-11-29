<nav style="background:#f8f9fa;padding:10px;border-bottom:1px solid #ddd;">
    <div class="container">
        <a href="{{ route('home') }}">Home</a>
        @auth
            @if(auth()->user()->isAdmin())
                | <a href="{{ route('admin.dashboard') }}">Admin Dashboard</a>
            @endif
            | <form method="POST" action="{{ route('logout') }}" style="display:inline">@csrf<button type="submit">Logout</button></form>
        @else
            | <a href="{{ route('login') }}">Login</a>
        @endauth
    </div>
</nav>
