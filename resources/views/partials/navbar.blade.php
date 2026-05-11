@php
    $links = $navLinks ?? collect();
@endphp

<style>
    .glass-nav {
        backdrop-filter: blur(8px);
        background: rgba(255, 255, 255, 0.7);
        border-bottom: 1px solid rgba(16, 42, 67, 0.08);
    }
    .brand-mark {
        width: 34px;
        height: 34px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, #b08d57, #d9be8a);
        color: #fff;
        font-weight: 800;
        box-shadow: 0 8px 20px rgba(176, 141, 87, 0.35);
    }
    .lux-nav-link {
        font-weight: 600;
        color: #173f4c;
    }
    .glass-nav .navbar-toggler {
        border-color: rgba(23, 63, 76, 0.16);
    }
    .glass-nav .navbar-toggler:focus {
        box-shadow: 0 0 0 0.2rem rgba(24, 90, 98, 0.18);
    }
    .glass-nav .navbar-toggler-icon {
        filter: saturate(0.7);
    }
</style>

@php
    $signupHref = route('landing', ['show_signup' => 1]) . '#start-now';
@endphp

<nav class="navbar navbar-expand-lg glass-nav sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="{{ route('landing') }}">
            <span class="brand-mark">M</span>
            <span>Multi Code Tool</span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav ms-auto me-3">
                @foreach ($links as $link)
                    @if ($link->requires_auth && !auth()->check())
                        @continue
                    @endif

                    @php
                        $href = preg_match('/^https?:\/\//i', $link->url) ? $link->url : url($link->url);
                    @endphp
                    <li class="nav-item">
                        <a class="nav-link lux-nav-link" href="{{ $href }}" @if($link->open_in_new_tab) target="_blank" rel="noopener noreferrer" @endif>
                            {{ $link->label }}
                        </a>
                    </li>
                @endforeach
            </ul>

            <div class="d-flex gap-2">
                @auth
                    @if (auth()->user()->is_admin)
                        <a href="{{ route('admin.plan-requests.index') }}" class="btn btn-dark btn-sm rounded-pill px-3">Admin Requests</a>
                        <a href="{{ route('home') }}" class="btn btn-outline-dark btn-sm rounded-pill px-3">User App</a>
                    @else
                        <a href="{{ route('home') }}" class="btn btn-dark btn-sm rounded-pill px-3">Open App</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-outline-dark btn-sm rounded-pill px-3">Sign Out</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline-dark btn-sm rounded-pill px-3">Sign In</a>
                    <a href="{{ route('admin.login') }}" class="btn btn-outline-dark btn-sm rounded-pill px-3">Admin Sign In</a>
                    <a href="{{ $signupHref }}" class="btn btn-dark btn-sm rounded-pill px-3">Sign Up</a>
                @endauth
            </div>
        </div>
    </div>
</nav>
