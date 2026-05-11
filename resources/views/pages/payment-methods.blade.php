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
        .pill {
            display: inline-block;
            border-radius: 999px;
            padding: 4px 10px;
            font-size: 12px;
            font-weight: 700;
            background: rgba(24, 90, 98, 0.12);
            color: var(--accent);
        }
    </style>
    <link href="{{ asset('css/redesign.css') }}" rel="stylesheet">
</head>
<body class="redesign">
    @include('partials.navbar')

    @php
        $selectedPlanSignupHref = !empty($selectedPlan)
            ? route('landing', ['plan' => $selectedPlan['key'], 'show_signup' => 1]) . '#start-now'
            : route('landing', ['show_signup' => 1]) . '#start-now';
    @endphp

    <main class="container py-5">
        <div class="section-card p-4 p-lg-5 mb-4">
            <p class="pill mb-2">Finance Setup</p>
            <h1 class="display-font mb-2">{{ $title }}</h1>
            <p class="mb-0 text-muted">Use the bank transfer details below for manual plan payments and verification.</p>
        </div>

        <div class="section-card p-4 p-lg-5 mb-4">
            <h2 class="h4 mb-3">Offer Payment Section</h2>
            @if (!empty($selectedPlan))
                <div class="alert alert-info mb-3">
                    Selected plan: <strong>{{ $selectedPlan['label'] }}</strong>
                    <span class="ms-2 badge bg-light text-dark">{{ $selectedPlan['monthly_amount_label'] }}</span>
                </div>

                @if (($selectedPlan['monthly_amount'] ?? 0) > 0)
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="k-label">Amount To Transfer</div>
                            <div class="k-value">{{ $selectedPlan['monthly_amount_label'] }}</div>
                        </div>
                        <div class="col-md-6">
                            <div class="k-label">Reference To Use</div>
                            <div class="k-value">PLAN-{{ strtoupper($selectedPlan['key']) }}-YOUR-EMAIL</div>
                        </div>
                    </div>
                    <div class="mt-3 d-flex flex-wrap gap-2">
                        <a href="{{ $selectedPlanSignupHref }}" class="btn btn-dark">Start Signup On This Plan</a>
                        <a href="{{ route('login', ['plan' => $selectedPlan['key'], 'redirect_to' => 'billing']) }}" class="btn btn-outline-dark">Already Have Account</a>
                    </div>
                @else
                    <p class="mb-2">This plan is free. No bank transfer needed.</p>
                    <a href="{{ $selectedPlanSignupHref }}" class="btn btn-dark">Create Free Account</a>
                @endif
            @else
                <p class="mb-3">Select an offer first to see exact transfer amount and reference.</p>
                <div class="d-flex flex-wrap gap-2">
                    @foreach ($plans as $plan)
                        <a href="{{ route('payment.methods', ['plan' => $plan['key']]) }}" class="btn btn-outline-dark">
                            {{ $plan['label'] }} ({{ $plan['monthly_amount_label'] }})
                        </a>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="section-card p-4 p-lg-5 mb-4">
            <h2 class="h4 mb-3">Bank Transfer Details</h2>
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="k-label">Account Name</div>
                    <div class="k-value">{{ $bankDetails['account_name'] }}</div>
                </div>
                <div class="col-md-6">
                    <div class="k-label">Bank Name</div>
                    <div class="k-value">{{ $bankDetails['bank_name'] }}</div>
                </div>
                <div class="col-md-6">
                    <div class="k-label">Account Number</div>
                    <div class="k-value">{{ $bankDetails['account_number'] }}</div>
                </div>
                <div class="col-md-6">
                    <div class="k-label">Routing Number (ACH/Wire)</div>
                    <div class="k-value">{{ $bankDetails['routing_number'] }}</div>
                </div>
                <div class="col-md-6">
                    <div class="k-label">IBAN</div>
                    <div class="k-value">{{ $bankDetails['iban'] }}</div>
                </div>
                <div class="col-md-6">
                    <div class="k-label">SWIFT / BIC</div>
                    <div class="k-value">{{ $bankDetails['swift_bic'] }}</div>
                </div>
                <div class="col-md-6">
                    <div class="k-label">Account Type</div>
                    <div class="k-value">{{ $bankDetails['account_type'] }}</div>
                </div>
                <div class="col-md-6">
                    <div class="k-label">Currency</div>
                    <div class="k-value">{{ $bankDetails['currency'] }}</div>
                </div>
                <div class="col-md-6">
                    <div class="k-label">Branch Name</div>
                    <div class="k-value">{{ $bankDetails['branch_name'] }}</div>
                </div>
                <div class="col-md-6">
                    <div class="k-label">Branch Address</div>
                    <div class="k-value">{{ $bankDetails['branch_address'] }}</div>
                </div>
                <div class="col-12">
                    <div class="k-label">Transfer Note / Reference</div>
                    <div class="k-value">{{ $bankDetails['transfer_note'] }}</div>
                </div>
            </div>
        </div>

        <div class="section-card p-4 p-lg-5 mb-4">
            <h2 class="h4 mb-3">Verification Flow</h2>
            <ol class="mb-0">
                <li>Customer sends transfer using the bank details above.</li>
                <li>Customer includes invoice ID or account email in transfer reference.</li>
                <li>Customer emails receipt to <strong>{{ $bankDetails['support_email'] }}</strong>.</li>
                <li>Finance verifies transfer and activates plan access.</li>
                <li>If needed, customer can call <strong>{{ $bankDetails['support_phone'] }}</strong>.</li>
            </ol>
        </div>

        <div class="section-card p-4 p-lg-5">
            <h2 class="h4 mb-3">Recommended Policy</h2>
            <ul class="mb-0">
                @foreach ($recommendations as $item)
                    <li>{{ $item }}</li>
                @endforeach
            </ul>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
