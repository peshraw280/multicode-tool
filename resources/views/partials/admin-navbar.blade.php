<style>
    .admin-nav {
        background: linear-gradient(120deg, #0b1f33 0%, #123857 100%);
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        box-shadow: 0 8px 24px rgba(5, 16, 26, 0.24);
    }
    .admin-brand-mark {
        width: 34px;
        height: 34px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, #f59e0b, #fbbf24);
        color: #0b1f33;
        font-weight: 800;
        box-shadow: 0 8px 20px rgba(245, 158, 11, 0.35);
    }
    .admin-nav .navbar-brand {
        color: #f8fafc;
    }
    .admin-nav .navbar-brand:hover {
        color: #ffffff;
    }
    .admin-nav-link {
        color: rgba(241, 245, 249, 0.88);
        font-weight: 600;
    }
    .admin-nav-link:hover {
        color: #ffffff;
    }
</style>

<nav class="navbar navbar-expand-lg admin-nav sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="{{ route('admin.plan-requests.index') }}">
            <span class="admin-brand-mark">A</span>
            <span>Multi Code Tool Admin</span>
        </a>

        <button class="navbar-toggler border border-light-subtle" type="button" data-bs-toggle="collapse" data-bs-target="#adminNavbar" aria-controls="adminNavbar" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="adminNavbar">
            <ul class="navbar-nav ms-auto me-3">
                @auth
                    @if (auth()->user()->is_admin)
                        <li class="nav-item">
                            <a class="nav-link admin-nav-link" href="{{ route('admin.plan-requests.index') }}">Plan Requests</a>
                        </li>
                    @endif
                @endauth
            </ul>

            <div class="d-flex gap-2">
                @auth
                    @if (auth()->user()->is_admin)
                        <a href="{{ route('home') }}" class="btn btn-outline-light btn-sm rounded-pill px-3">User App</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn btn-light btn-sm rounded-pill px-3">Sign Out</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm rounded-pill px-3">User Sign In</a>
                    @endif
                @else
                    <a href="{{ route('admin.login') }}" class="btn btn-light btn-sm rounded-pill px-3">Admin Sign In</a>
                    <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm rounded-pill px-3">User Sign In</a>
                @endauth
            </div>
        </div>
    </div>
</nav>
