<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Sign In</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    @include('partials.typography-head')
    <style>
        :root {
            --ink: #dbeafe;
            --accent: #60a5fa;
            --gold: #f59e0b;
            --surface: rgba(11, 31, 51, 0.88);
        }
        body {
            font-family: "Manrope", sans-serif;
            min-height: 100vh;
            background:
                radial-gradient(circle at 15% 10%, rgba(37, 99, 235, 0.35) 0%, transparent 42%),
                radial-gradient(circle at 85% 0%, rgba(30, 64, 175, 0.3) 0%, transparent 45%),
                linear-gradient(140deg, #061426 0%, #0b1f33 55%, #123857 100%);
            color: var(--ink);
        }
        @include('partials.typography-styles')
        .auth-card {
            border: 1px solid rgba(147, 197, 253, 0.25);
            border-radius: 22px;
            background: var(--surface);
            backdrop-filter: blur(8px);
            box-shadow: 0 24px 48px rgba(0, 0, 0, 0.4);
        }
        .btn-premium {
            background: linear-gradient(135deg, #2563eb 0%, #0ea5e9 100%);
            color: #f8fafc;
            border: 0;
            border-radius: 999px;
            font-weight: 700;
            padding: 11px 18px;
        }
        .btn-premium:hover {
            color: #fff;
            opacity: 0.95;
        }
        .form-control {
            border-radius: 12px;
            border-color: rgba(147, 197, 253, 0.28);
            background: rgba(15, 39, 63, 0.65);
            color: #f8fafc;
            padding: 11px 14px;
        }
        .form-control:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 0.2rem rgba(96, 165, 250, 0.28);
            background: rgba(15, 39, 63, 0.82);
            color: #f8fafc;
        }
        .form-label {
            color: #cbd5e1;
        }
        a {
            color: var(--accent);
            text-decoration: none;
        }
        a:hover {
            text-decoration: underline;
        }
    </style>
    <link href="{{ asset('css/redesign.css') }}" rel="stylesheet">
</head>
<body class="redesign">
    @include('partials.admin-navbar')

    <div class="container py-5">
        <div class="row justify-content-center align-items-center" style="min-height: calc(100vh - 3rem);">
            <div class="col-md-6 col-lg-5">
                <div class="auth-card p-4 p-md-5">
                    <p class="text-uppercase small fw-bold mb-2" style="letter-spacing: .12em; color: var(--gold);">Admin Portal</p>
                    <h1 class="display-font mb-3" style="font-size: 2.3rem;">Admin Sign In</h1>

                    @if ($errors->any())
                        <div class="alert alert-danger py-2">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('admin.login.attempt') }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Admin Email</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <div class="form-check mb-4">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember">
                            <label class="form-check-label" for="remember">Remember me</label>
                        </div>
                        <button class="btn btn-premium w-100" type="submit">Access Admin</button>
                    </form>

                    <div class="mt-3 text-center">
                        <a href="{{ route('login') }}">User Sign In</a>
                    </div>
                    <div class="mt-2 text-center">
                        <a href="{{ route('landing') }}">Back to landing</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
