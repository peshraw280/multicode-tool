<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    @include('partials.typography-head')
    <style>
        :root {
            --ink: #102a43;
            --gold: #b08d57;
        }
        body {
            font-family: "Manrope", sans-serif;
            color: var(--ink);
            background:
                radial-gradient(circle at 10% 10%, #fff4de 0%, transparent 40%),
                radial-gradient(circle at 80% 0%, #d7edf0 0%, transparent 45%),
                linear-gradient(140deg, #fdf9f3 0%, #f3f8fa 55%, #edf4f4 100%);
            min-height: 100vh;
        }
        @include('partials.typography-styles')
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
            background: linear-gradient(135deg, var(--gold), #d9be8a);
            color: #fff;
            font-weight: 800;
        }
        .lux-nav-link {
            font-weight: 600;
            color: #173f4c;
        }
    </style>
    <link href="{{ asset('css/redesign.css') }}" rel="stylesheet">
</head>
<body class="redesign">
    @include('partials.navbar')
    <main class="container py-5">
        <div class="p-4 p-lg-5 bg-white rounded-4 border shadow-sm">
            <h1 class="display-font mb-3">{{ $title }}</h1>
            <p class="mb-4">{{ $description }}</p>

            @if (!empty($accountData))
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="p-3 border rounded-3 h-100">
                            <h2 class="h5 mb-3">Profile</h2>
                            <div><strong>Name:</strong> {{ $accountData['user_name'] }}</div>
                            <div><strong>Email:</strong> {{ $accountData['user_email'] }}</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 border rounded-3 h-100">
                            <h2 class="h5 mb-3">Plan</h2>
                            <div><strong>Current Plan:</strong> {{ $accountData['plan']['label'] }}</div>
                            <div><strong>Access:</strong> {{ $accountData['plan']['feature_access'] }}</div>
                            <div><strong>Future Features:</strong> {{ $accountData['plan']['future_features'] ? 'Yes' : 'No' }}</div>
                            <div><strong>Enabled History Types:</strong> {{ implode(', ', $accountData['plan']['allowed_history_types']) }}</div>
                            <div class="small text-muted mt-2">{{ $accountData['plan']['description'] }}</div>
                            <div class="mt-3">
                                <a href="{{ route('billing.index') }}" class="btn btn-sm btn-dark">Manage Plan & Billing</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="p-3 border rounded-3">
                            <h2 class="h5 mb-3">Usage</h2>
                            <div><strong>Total Created (lifetime):</strong> {{ $accountData['used_count'] }}</div>
                            <div><strong>Current Items In History:</strong> {{ $accountData['current_history_count'] }}</div>
                            <div>
                                <strong>Limit:</strong>
                                @if (is_null($accountData['plan']['max_saved_codes']))
                                    Unlimited
                                @else
                                    {{ $accountData['plan']['max_saved_codes'] }}
                                @endif
                            </div>
                            <div>
                                <strong>Remaining:</strong>
                                @if (is_null($accountData['remaining']))
                                    Unlimited
                                @else
                                    {{ $accountData['remaining'] }}
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            @if (!empty($contactData))
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="p-3 border rounded-3 h-100">
                            <h2 class="h5 mb-3">Contact Info</h2>
                            <div><strong>General Support:</strong> {{ $contactData['support_email'] }}</div>
                            <div><strong>Billing & Payments:</strong> {{ $contactData['billing_email'] }}</div>
                            <div><strong>Phone:</strong> {{ $contactData['support_phone'] }}</div>
                            <div><strong>Hours:</strong> {{ $contactData['hours'] }}</div>
                            <div><strong>Target Response:</strong> {{ $contactData['target_response'] }}</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 border rounded-3 h-100">
                            <h2 class="h5 mb-3">What We Need</h2>
                            <p class="text-muted small mb-2">To resolve your issue faster, include:</p>
                            <ul class="mb-0">
                                @foreach ($contactData['required_info'] as $item)
                                    <li>{{ $item }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            @endif

            @if (!empty($contentSections))
                <div class="row g-3">
                    @foreach ($contentSections as $section)
                        <div class="col-md-4">
                            <div class="p-3 border rounded-3 h-100">
                                <h2 class="h5 mb-3">{{ $section['heading'] }}</h2>
                                <ul class="mb-0">
                                    @foreach ($section['items'] as $item)
                                        <li>{{ $item }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
