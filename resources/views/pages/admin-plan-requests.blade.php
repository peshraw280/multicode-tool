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
            --ink: #dbeafe;
            --panel: #0e2237;
            --line: rgba(147, 197, 253, 0.2);
        }
        body {
            font-family: "Manrope", sans-serif;
            color: var(--ink);
            background:
                radial-gradient(circle at 15% 10%, rgba(37, 99, 235, 0.3) 0%, transparent 38%),
                radial-gradient(circle at 85% 0%, rgba(30, 64, 175, 0.3) 0%, transparent 44%),
                linear-gradient(140deg, #061426 0%, #0b1f33 55%, #123857 100%);
            min-height: 100vh;
        }
        @include('partials.typography-styles')
        .admin-card {
            background: rgba(14, 34, 55, 0.86);
            border: 1px solid var(--line);
            box-shadow: 0 24px 48px rgba(0, 0, 0, 0.35);
        }
        .table {
            color: #dbeafe;
        }
        .table > :not(caption) > * > * {
            border-color: var(--line);
        }
        .table thead th {
            color: #bfdbfe;
        }
        code {
            color: #93c5fd;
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
    </style>
    <link href="{{ asset('css/redesign.css') }}" rel="stylesheet">
</head>
<body class="redesign">
    @include('partials.admin-navbar')

    @php($databaseAvailable = $databaseAvailable ?? true)
    @php($paymentMethods = $paymentMethods ?? [])

    <main class="container py-5">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">{{ $errors->first() }}</div>
        @endif

        @if (!$databaseAvailable)
            <div class="alert alert-warning">Plan request data is temporarily unavailable because the database connection is down.</div>
        @endif

        <div class="admin-card rounded-4 p-4 p-lg-5">
            <h1 class="display-font mb-3">{{ $title }}</h1>
            @if ($databaseAvailable)
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>User</th>
                                <th>From</th>
                                <th>To</th>
                                <th>Amount</th>
                                <th>Bank</th>
                                <th>Code</th>
                                <th>Reference</th>
                                <th>Status</th>
                                <th>Review</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($requests as $requestItem)
                                <tr>
                                    <td>#{{ $requestItem->id }}</td>
                                    <td>
                                        <div>{{ $requestItem->user?->name }}</div>
                                        <div class="small text-muted">{{ $requestItem->user?->email }}</div>
                                    </td>
                                    <td>{{ \App\Support\PlanCatalog::details($requestItem->current_plan)['label'] }}</td>
                                    <td>{{ \App\Support\PlanCatalog::details($requestItem->target_plan)['label'] }}</td>
                                    <td>{{ number_format($requestItem->amount) }} {{ $requestItem->currency }}</td>
                                    <td>{{ $paymentMethods[$requestItem->payment_method] ?? $requestItem->payment_method ?? '-' }}</td>
                                    <td><code>{{ $requestItem->payment_code ?? '-' }}</code></td>
                                    <td><code>{{ $requestItem->reference }}</code></td>
                                    <td><span class="status-pill status-{{ $requestItem->status }}">{{ str_replace('_', ' ', $requestItem->status) }}</span></td>
                                    <td style="min-width: 280px;">
                                        @if ($requestItem->status === 'pending_review')
                                            <form method="POST" action="{{ route('admin.plan-requests.approve', $requestItem) }}" class="mb-2">
                                                @csrf
                                                <button class="btn btn-sm btn-success" type="submit">Approve</button>
                                            </form>
                                            <form method="POST" action="{{ route('admin.plan-requests.reject', $requestItem) }}">
                                                @csrf
                                                <textarea name="rejected_reason" class="form-control form-control-sm mb-2" rows="2" placeholder="Reason for rejection" required></textarea>
                                                <button class="btn btn-sm btn-outline-danger" type="submit">Reject</button>
                                            </form>
                                        @else
                                            <span class="text-muted small">No action</span>
                                        @endif
                                        @if (!empty($requestItem->receipt_path))
                                            <div class="d-flex flex-wrap gap-2 mt-2">
                                                <a class="btn btn-sm btn-outline-info" href="{{ route('billing.requests.receipt.view', $requestItem) }}" target="_blank" rel="noopener noreferrer">Preview Receipt</a>
                                                <a class="btn btn-sm btn-outline-secondary" href="{{ route('billing.requests.receipt.download', $requestItem) }}">Download</a>
                                            </div>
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
            @else
                <p class="mb-0 text-light-emphasis">Try again after MySQL is running.</p>
            @endif
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
