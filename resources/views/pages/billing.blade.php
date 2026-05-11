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
            --accent: #185a62;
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
        .section-card {
            border: 1px solid rgba(16, 42, 67, 0.08);
            border-radius: 18px;
            background: rgba(255, 255, 255, 0.9);
            box-shadow: 0 12px 28px rgba(16, 42, 67, 0.1);
        }
        .k-label {
            color: #5f7385;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            margin-bottom: 4px;
        }
        .k-value {
            font-weight: 700;
            word-break: break-word;
        }
        .status-pill {
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
        }
        .status-pending_payment { background: #fff3cd; color: #7a5d00; }
        .status-pending_review { background: #d1ecf1; color: #0c5460; }
        .status-approved { background: #d4edda; color: #155724; }
        .status-rejected { background: #f8d7da; color: #721c24; }
        .status-cancelled { background: #e2e3e5; color: #41464b; }
        
        /* Luxurious button styling */
        .btn-sm {
            padding: 0.35rem 0.7rem;
            font-size: 0.8125rem;
            font-weight: 600;
            border-radius: 8px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 2px 8px rgba(16, 42, 67, 0.08);
        }
        
        .btn-sm:hover {
            box-shadow: 0 6px 16px rgba(16, 42, 67, 0.15);
            transform: translateY(-2px);
        }
        
        .btn-sm:active {
            transform: translateY(0);
            box-shadow: 0 2px 4px rgba(16, 42, 67, 0.1);
        }
        
        .btn-outline-primary {
            color: var(--accent);
            border-color: var(--accent);
        }
        
        .btn-outline-primary:hover {
            background-color: var(--accent);
            border-color: var(--accent);
            color: white;
        }
        
        .btn-outline-secondary:hover {
            background-color: #6c757d;
            border-color: #6c757d;
            color: white;
        }
        
        .btn-outline-danger:hover {
            background-color: #dc3545;
            border-color: #dc3545;
            color: white;
        }
    </style>
    <link href="{{ asset('css/redesign.css') }}" rel="stylesheet">
</head>
<body class="redesign">
    @include('partials.navbar')

    @php($databaseAvailable = $databaseAvailable ?? true)
    @php($paymentMethods = $paymentMethods ?? [])
    @php($selectedTargetPlan = old('target_plan', $selectedTargetPlan ?? null))

    <main class="container py-5">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">{{ $errors->first() }}</div>
        @endif

        @if (!$databaseAvailable)
            <div class="alert alert-warning">
                Billing data is temporarily unavailable because the database connection is down. You can refresh this page in a moment.
            </div>
        @endif

        <div class="section-card p-4 p-lg-5 mb-4">
            <h1 class="display-font mb-2">{{ $title }}</h1>
            <p class="mb-0 text-muted">Request a plan update on your existing account and submit transfer receipt for approval.</p>
        </div>

        <div class="section-card p-4 p-lg-5 mb-4">
            <h2 class="h4 mb-3">Current Plan</h2>
            <div class="row g-3">
                <div class="col-md-3">
                    <div class="k-label">Plan</div>
                    <div class="k-value">{{ $currentPlan['label'] }}</div>
                </div>
                <div class="col-md-3">
                    <div class="k-label">Price</div>
                    <div class="k-value">{{ $currentPlan['monthly_amount_label'] }}</div>
                </div>
                <div class="col-md-3">
                    <div class="k-label">Feature Access</div>
                    <div class="k-value">{{ $currentPlan['feature_access'] }}</div>
                </div>
                <div class="col-md-3">
                    <div class="k-label">Capacity</div>
                    <div class="k-value">
                        @if (is_null($currentPlan['max_saved_codes']))
                            Unlimited
                        @else
                            {{ $currentPlan['max_saved_codes'] }} items
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="section-card p-4 p-lg-5 mb-4" id="request-plan">
            <h2 class="h4 mb-3">Request Plan Change</h2>
            <form method="POST" action="{{ route('billing.requests.store') }}">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Target Plan</label>
                        <select name="target_plan" class="form-select" required @disabled(!$databaseAvailable)>
                            @foreach ($plans as $plan)
                                <option value="{{ $plan['key'] }}" @selected($selectedTargetPlan === $plan['key']) @disabled($plan['key'] === $currentPlan['key'])>
                                    {{ $plan['label'] }} - {{ $plan['monthly_amount_label'] }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Bank Option</label>
                        <select name="payment_method" class="form-select" required @disabled(!$databaseAvailable)>
                            <option value="">Select bank option</option>
                            @foreach ($paymentMethods as $methodKey => $methodLabel)
                                <option value="{{ $methodKey }}" @selected(old('payment_method') === $methodKey)>{{ $methodLabel }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Payment Code</label>
                        <input
                            type="text"
                            name="payment_code"
                            class="form-control"
                            placeholder="Enter transfer code / reference code"
                            value="{{ old('payment_code') }}"
                            required
                            @disabled(!$databaseAvailable)
                        >
                    </div>
                    <div class="col-12">
                        <label class="form-label">Note (optional)</label>
                        <textarea name="user_note" class="form-control" rows="3" placeholder="Anything admin should know before review" @disabled(!$databaseAvailable)>{{ old('user_note') }}</textarea>
                    </div>
                </div>
                <button type="submit" class="btn btn-dark mt-3" @disabled(!$databaseAvailable)>Create Request</button>
            </form>
        </div>

        <div class="section-card p-4 p-lg-5">
            <h2 class="h4 mb-3">Recent Requests</h2>
            @if (!$databaseAvailable)
                <p class="mb-0 text-muted">Request history is unavailable until database connection is restored.</p>
            @elseif ($requests->isEmpty())
                <p class="mb-0 text-muted">No plan change requests yet.</p>
            @else
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>From</th>
                                <th>To</th>
                                <th>Amount</th>
                                <th>Bank</th>
                                <th>Code</th>
                                <th>Reference</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($requests as $requestItem)
                                <tr>
                                    <td>#{{ $requestItem->id }}</td>
                                    <td>{{ \App\Support\PlanCatalog::details($requestItem->current_plan)['label'] }}</td>
                                    <td>{{ \App\Support\PlanCatalog::details($requestItem->target_plan)['label'] }}</td>
                                    <td>{{ number_format($requestItem->amount) }} {{ $requestItem->currency }}</td>
                                    <td>{{ $paymentMethods[$requestItem->payment_method] ?? $requestItem->payment_method ?? '-' }}</td>
                                    <td><code>{{ $requestItem->payment_code ?? '-' }}</code></td>
                                    <td><code>{{ $requestItem->reference }}</code></td>
                                    <td><span class="status-pill status-{{ $requestItem->status }}">{{ str_replace('_', ' ', $requestItem->status) }}</span></td>
                                    <td>
                                        @if ($requestItem->status === 'pending_payment')
                                            <form method="POST" action="{{ route('billing.requests.receipt', $requestItem) }}" enctype="multipart/form-data" class="d-flex flex-column gap-2">
                                                @csrf
                                                <input type="file" name="receipt" class="form-control form-control-sm" accept=".jpg,.jpeg,.png,.pdf" required>
                                                <button class="btn btn-sm btn-primary" type="submit">Upload Receipt</button>
                                            </form>
                                        @endif
                                        @if (!empty($requestItem->receipt_path))
                                            <div class="d-flex flex-wrap gap-2 mt-2">
                                                <a class="btn btn-sm btn-outline-primary" href="{{ route('billing.requests.receipt.view', $requestItem) }}" target="_blank" rel="noopener noreferrer">Preview Receipt</a>
                                                <a class="btn btn-sm btn-outline-secondary" href="{{ route('billing.requests.receipt.download', $requestItem) }}">Download</a>
                                            </div>
                                        @endif
                                        @if (in_array($requestItem->status, ['pending_payment', 'pending_review'], true))
                                            <form method="POST" action="{{ route('billing.requests.cancel', $requestItem) }}" class="mt-2">
                                                @csrf
                                                <button class="btn btn-sm btn-outline-danger" type="submit">Cancel</button>
                                            </form>
                                        @endif
                                        @if (!empty($requestItem->rejected_reason))
                                            <div class="small text-danger mt-2">{{ $requestItem->rejected_reason }}</div>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
