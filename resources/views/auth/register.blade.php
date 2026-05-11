<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    @include('partials.typography-head')
    <style>
        :root {
            --ink: #102a43;
            --accent: #185a62;
            --gold: #b08d57;
            --surface: rgba(255, 255, 255, 0.86);
        }
        body {
            font-family: "Manrope", sans-serif;
            min-height: 100vh;
            background:
                radial-gradient(circle at 12% 12%, #fff4de 0%, transparent 40%),
                radial-gradient(circle at 86% 0%, #d7edf0 0%, transparent 45%),
                linear-gradient(140deg, #fdf9f3 0%, #f3f8fa 55%, #edf4f4 100%);
            color: var(--ink);
        }
        @include('partials.typography-styles')
        .auth-card {
            border: 1px solid rgba(16, 42, 67, 0.08);
            border-radius: 22px;
            background: var(--surface);
            backdrop-filter: blur(8px);
            box-shadow: 0 24px 48px rgba(16, 42, 67, 0.14);
        }
        .btn-premium {
            background: linear-gradient(135deg, #102a43 0%, #185a62 100%);
            color: #fff;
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
            border-color: rgba(16, 42, 67, 0.2);
            padding: 11px 14px;
        }
        .form-control:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 0.2rem rgba(24, 90, 98, 0.18);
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
    @include('partials.navbar')

    <div class="container py-5">
        <div class="row justify-content-center align-items-center" style="min-height: calc(100vh - 3rem);">
            <div class="col-md-6 col-lg-5">
                <div class="auth-card p-4 p-md-5">
                    <p class="text-uppercase small fw-bold mb-2" style="letter-spacing: .12em; color: var(--gold);">Create Account</p>
                    <h1 class="display-font mb-3" style="font-size: 2.3rem;">Sign Up</h1>

                    @if ($errors->any())
                        <div class="alert alert-danger py-2">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('register.store') }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Name</label>
                            <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Plan</label>
                            <select name="plan" class="form-control" required>
                                @php
                                    $defaultPlan = old('plan', $selectedPlan ?? 'gold');
                                @endphp
                                @foreach ($plans as $planKey => $planInfo)
                                    <option value="{{ $planKey }}" {{ $defaultPlan === $planKey ? 'selected' : '' }}>
                                        {{ $planInfo['label'] }} - {{ $planInfo['price'] }}
                                    </option>
                                @endforeach
                            </select>
                            <small class="text-muted">This plan will set your access and limits automatically.</small>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" required>
                            <small class="text-muted">Minimum 8 characters</small>
                        </div>
                        <div class="mb-4">
                            <label class="form-label">Confirm Password</label>
                            <input type="password" name="password_confirmation" class="form-control" required>
                        </div>
                        <button class="btn btn-premium w-100" type="submit">Create Account</button>
                    </form>

                    <div class="mt-3 text-center">
                        <a href="{{ route('login') }}">Already have an account? Sign In</a>
                    </div>
                    <div class="mt-2 text-center">
                        <a href="{{ route('payment.methods', ['plan' => old('plan', $selectedPlan ?? 'gold')]) }}">Need bank payment instructions for this plan?</a>
                    </div>
                    <div class="mt-2 text-center">
                        <a href="{{ route('landing') }}">Back to landing</a>
                    </div>
                    <div class="mt-2 text-center small">
                        <a href="{{ route('terms') }}">Terms</a>
                        <span class="mx-1">•</span>
                        <a href="{{ route('privacy') }}">Privacy</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
