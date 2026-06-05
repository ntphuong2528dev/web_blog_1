<header class="main-header">
    <div class="header-inner">
        <div class="logo">
            <a href="{{ route('home') }}">
                Tech Pulse Blog
            </a>
        </div>

        <form action="{{ route('client.search') }}" method="GET" class="search-box">
            <input type="text" name="keyword" placeholder="Search...">
        </form>

        <div class="user-area">
            @auth
                @if(Auth::user()->role == 'admin')
                    <a href="{{ route('admin.dashboard') }}">Admin</a>
                @endif

                <a href="{{ route('logout') }}">Logout</a>

                <div class="user-icon">
                    {{ strtoupper(substr(Auth::user()->userName, 0, 1)) }}
                </div>
            @else
                <a href="{{ route('login') }}">Login</a>

                <div class="user-icon">
                    👤
                </div>
            @endauth
        </div>
    </div>
</header>