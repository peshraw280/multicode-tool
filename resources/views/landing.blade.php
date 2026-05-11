<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Preview QR codes instantly, pick a plan with clear limits, and continue into the dashboard with a guided signup flow.">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Multi Code Tool - Preview First, Then Save and Scale</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    @include('partials.typography-head')
    <link href="{{ asset('css/redesign.css') }}" rel="stylesheet">
    <style>
        :root {
            --ink: #0f2438;
            --muted: #5a6f84;
            --line: rgba(15, 36, 56, 0.12);
            --brand: #0f766e;
            --brand-deep: #124563;
            --panel: rgba(255, 255, 255, 0.92);
            --hero-start: rgba(18, 69, 99, 0.98);
            --hero-end: rgba(15, 118, 110, 0.96);
        }

        body.landing-page {
            font-family: "Manrope", sans-serif;
            color: var(--ink);
            min-height: 100vh;
            background:
                radial-gradient(circle at 8% 8%, rgba(245, 158, 11, 0.2) 0%, transparent 34%),
                radial-gradient(circle at 92% 0, rgba(15, 118, 110, 0.18) 0%, transparent 30%),
                linear-gradient(145deg, #fffaf3 0%, #f5fbfc 48%, #edf6f8 100%);
        }

        @include('partials.typography-styles')

        .shell {
            width: min(1180px, calc(100% - 24px));
            margin-inline: auto;
            padding: 20px 0 44px;
        }

        .section {
            border: 1px solid var(--line);
            border-radius: 24px;
            background: var(--panel);
            box-shadow: 0 20px 45px rgba(15, 36, 56, 0.09);
        }

        .hero {
            position: relative;
            overflow: hidden;
            border-radius: 28px;
            padding: 38px 34px;
            background:
                radial-gradient(circle at 88% 12%, rgba(245, 158, 11, 0.22) 0%, transparent 38%),
                linear-gradient(145deg, var(--hero-start) 0%, var(--hero-end) 100%);
            color: #f4fbff;
        }

        .hero::after {
            content: "";
            position: absolute;
            inset: auto -80px -120px auto;
            width: 320px;
            height: 320px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.2) 0%, rgba(255, 255, 255, 0) 72%);
        }

        .hero-kicker {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 0.76rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            padding: 7px 11px;
            border-radius: 999px;
            border: 1px solid rgba(255, 255, 255, 0.25);
            background: rgba(255, 255, 255, 0.12);
        }

        .hero h1 {
            font-family: "Sora", sans-serif;
            font-size: clamp(2rem, 5vw, 3.25rem);
            line-height: 1.02;
            margin: 14px 0 14px;
            letter-spacing: -0.02em;
            max-width: 680px;
        }

        .hero p {
            max-width: 650px;
            color: rgba(244, 251, 255, 0.9);
        }

        .hero .btn {
            border-radius: 999px;
            font-weight: 700;
            padding: 11px 18px;
        }

        .trust-chips {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 16px;
        }

        .trust-chip {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 0.8rem;
            border-radius: 999px;
            padding: 6px 10px;
            border: 1px solid rgba(255, 255, 255, 0.24);
            background: rgba(255, 255, 255, 0.12);
        }

        .proof-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 10px;
            margin-top: 22px;
        }

        .proof-card {
            border: 1px solid rgba(255, 255, 255, 0.16);
            border-radius: 18px;
            background: rgba(8, 32, 48, 0.24);
            padding: 14px;
            min-height: 100%;
        }

        .proof-card h3 {
            font-size: 1rem;
            margin-bottom: 6px;
        }

        .proof-card p {
            margin-bottom: 0;
            font-size: 0.92rem;
            color: rgba(244, 251, 255, 0.78);
        }

        .hero-stats {
            position: relative;
            z-index: 1;
            border: 1px solid rgba(255, 255, 255, 0.25);
            border-radius: 18px;
            background: rgba(255, 255, 255, 0.1);
            padding: 16px;
        }

        .hero-stats-head {
            margin-bottom: 12px;
        }

        .hero-stats-head small {
            display: block;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: rgba(255, 255, 255, 0.74);
        }

        .hero-stat {
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 14px;
            background: rgba(8, 32, 48, 0.24);
            padding: 12px;
            height: 100%;
        }

        .hero-stat strong {
            display: block;
            color: #fff0cb;
            font-size: 1.25rem;
        }

        .hero-note {
            margin-top: 12px;
            border-radius: 14px;
            padding: 12px;
            background: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.18);
        }

        .hero-note p {
            margin: 6px 0 0;
            font-size: 0.92rem;
            color: rgba(244, 251, 255, 0.88);
        }

        .head {
            margin-bottom: 14px;
        }

        .eyebrow {
            font-size: 0.77rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            font-weight: 700;
            color: var(--brand);
        }

        .head h2 {
            font-family: "Sora", sans-serif;
            font-size: clamp(1.45rem, 3vw, 2.05rem);
            margin: 6px 0 0;
        }

        .head p {
            margin: 8px 0 0;
            color: var(--muted);
            max-width: 720px;
        }

        .box {
            border: 1px solid var(--line);
            border-radius: 18px;
            background: #fff;
            padding: 18px;
            height: 100%;
        }

        .quick-helper {
            color: var(--muted);
            font-size: 0.92rem;
            margin-bottom: 16px;
        }

        .onboard-preview {
            min-height: 420px;
            background: linear-gradient(135deg, #f5fbfc 0%, #edf6f8 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            border-radius: 20px;
            position: relative;
        }

        .iphone-frame {
            position: relative;
            width: 280px;
            height: 580px;
            background: #000;
            border-radius: 38px;
            padding: 12px;
            box-shadow: 
                0 20px 60px rgba(15, 36, 56, 0.25),
                inset 0 0 0 8px rgba(0, 0, 0, 0.8),
                inset 0 0 0 1px rgba(255, 255, 255, 0.1);
            overflow: hidden;
            flex-shrink: 0;
            transition: transform 0.1s ease-out;
            will-change: transform;
        }

        .iphone-frame::before {
            content: "";
            position: absolute;
            top: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 150px;
            height: 26px;
            background: #000;
            border-radius: 0 0 24px 24px;
            z-index: 10;
            box-shadow: inset 0 -2px 4px rgba(0, 0, 0, 0.8);
        }

        .iphone-display {
            width: 100%;
            height: 100%;
            background: #f5fbfc;
            border-radius: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            position: relative;
        }

        .iphone-display.with-content {
            background: linear-gradient(180deg, #ffffff 0%, #f8fcfd 100%);
        }

        .iphone-content {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            padding: 20px;
            box-sizing: border-box;
            overflow-y: auto;
        }

        .iphone-content::-webkit-scrollbar {
            width: 4px;
        }

        .iphone-content::-webkit-scrollbar-track {
            background: transparent;
        }

        .iphone-content::-webkit-scrollbar-thumb {
            background: rgba(15, 36, 56, 0.2);
            border-radius: 2px;
        }

        .onboard-preview canvas {
            max-width: 100%;
            max-height: 100%;
            width: auto;
            height: auto;
            display: block;
        }

        .preview-empty {
            text-align: center;
            color: var(--muted);
            max-width: 220px;
            padding: 40px 20px;
        }

        .preview-empty strong {
            display: block;
            font-size: 1rem;
            margin-bottom: 8px;
            color: var(--ink);
        }

        .preview-empty p {
            font-size: 0.9rem;
            line-height: 1.4;
        }

        .result-meta {
            border-radius: 14px;
            border: 1px solid rgba(15, 36, 56, 0.08);
            background: linear-gradient(180deg, #ffffff 0%, #f7fbfc 100%);
            padding: 14px;
        }

        .result-meta h3 {
            margin-bottom: 6px;
            font-size: 1rem;
        }

        .next-step-copy {
            color: var(--muted);
            margin-bottom: 12px;
        }

        .next-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .plan-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 10px;
        }

        .plan-choice {
            position: relative;
            border: 1px solid var(--line);
            border-radius: 16px;
            background: #fff;
            padding: 14px;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .plan-choice input {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }

        .plan-choice:hover {
            border-color: rgba(15, 118, 110, 0.55);
            box-shadow: 0 9px 20px rgba(15, 36, 56, 0.08);
        }

        .plan-choice.active {
            border-color: transparent;
            background: linear-gradient(140deg, rgba(18, 69, 99, 0.98) 0%, rgba(15, 118, 110, 0.98) 100%);
            color: #f1faff;
            box-shadow: 0 12px 24px rgba(15, 36, 56, 0.16);
        }

        .plan-choice .price {
            font-weight: 800;
            color: var(--brand);
            font-size: 1.1rem;
        }

        .plan-choice.active .price,
        .plan-choice.active .plan-choice-meta,
        .plan-choice.active .plan-choice-period {
            color: #f4fbff;
        }

        .plan-choice-tag {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 9px;
            border-radius: 999px;
            font-size: 0.75rem;
            font-weight: 700;
            background: rgba(15, 118, 110, 0.1);
            color: var(--brand);
            margin-top: 8px;
        }

        .plan-choice.active .plan-choice-tag {
            background: rgba(255, 255, 255, 0.16);
            color: #fff;
        }

        .plan-choice-period,
        .plan-choice-meta {
            font-size: 0.82rem;
            color: var(--muted);
        }

        .signup-note {
            border-radius: 14px;
        }

        .mini-card {
            border: 1px solid var(--line);
            border-radius: 16px;
            background: #fff;
            padding: 16px;
            height: 100%;
        }

        .mini-card p:last-child,
        .plan-card p:last-child,
        .staff-card p:last-child {
            margin-bottom: 0;
        }

        .plan-card {
            position: relative;
            border: 1px solid var(--line);
            border-radius: 20px;
            background: #fff;
            padding: 20px;
            height: 100%;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .plan-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 16px 30px rgba(15, 36, 56, 0.09);
        }

        .plan-card.featured {
            border-color: rgba(15, 118, 110, 0.26);
            box-shadow: 0 16px 34px rgba(15, 118, 110, 0.12);
        }

        .plan-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 10px;
            border-radius: 999px;
            background: rgba(15, 118, 110, 0.1);
            color: var(--brand);
            font-size: 0.75rem;
            font-weight: 700;
            margin-bottom: 12px;
        }

        .plan-price {
            font-size: 1.35rem;
            font-weight: 800;
            color: var(--brand-deep);
        }

        .plan-period {
            font-size: 0.88rem;
            color: var(--muted);
        }

        .fact-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 10px;
            border-radius: 999px;
            background: #f3f9fb;
            border: 1px solid rgba(15, 36, 56, 0.08);
            font-size: 0.8rem;
            color: #335266;
        }

        .plan-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 18px;
        }

        .staff-card {
            border: 1px solid var(--line);
            border-radius: 18px;
            background: #fff;
            padding: 18px;
            height: 100%;
        }

        .staff-avatar {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #f97316, #fbbf24);
            color: #102a43;
            font-weight: 800;
            font-size: 1.05rem;
            margin-bottom: 14px;
        }

        .staff-role {
            color: var(--brand);
            font-weight: 700;
            margin-bottom: 8px;
        }

        .staff-contact {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 0.9rem;
            margin-right: 12px;
            color: var(--brand-deep);
        }

        .footer-note {
            text-align: center;
            color: #5d7084;
            font-size: 0.9rem;
            margin-top: 18px;
        }

        .reveal {
            opacity: 0;
            transform: translateY(14px);
            transition: opacity 0.6s ease, transform 0.6s ease;
        }

        .reveal.in-view {
            opacity: 1;
            transform: translateY(0);
        }

        @media (max-width: 991.98px) {
            .shell {
                width: min(1180px, calc(100% - 12px));
                padding-top: 14px;
            }

            .hero {
                padding: 28px 18px;
            }

            .proof-grid,
            .plan-grid {
                grid-template-columns: 1fr;
            }

            .iphone-frame {
                width: 240px;
                height: 500px;
            }

            .onboard-preview {
                min-height: 360px;
                padding: 16px;
            }
        }

        @media (max-width: 576px) {
            .iphone-frame {
                width: 220px;
                height: 460px;
                padding: 10px;
            }

            .iphone-display {
                border-radius: 28px;
            }

            .iphone-frame::before {
                width: 120px;
                height: 22px;
            }

            .preview-empty {
                padding: 30px 16px;
            }

            .preview-empty strong {
                font-size: 0.95rem;
            }

            .onboard-preview {
                min-height: 320px;
                padding: 12px;
            }
        }
    </style>
</head>
<body class="redesign landing-page">
    @php
        $planOptions = $plans ?? [];
        $showSignup = $errors->any() || ($showSignupRequested ?? false);
        $selectedPlanKey = old('plan', $selectedPlanKey ?? 'gold');
        $heroChip = $siteTexts['hero_chip'] ?? 'Preview before signup';
        $heroTitle = $siteTexts['hero_title'] ?? 'Create your first QR in seconds, then keep going without losing the draft.';
        $heroSubtitle = $siteTexts['hero_subtitle'] ?? 'Try the preview first, compare plans with real limits, and continue into the dashboard with a guided signup flow.';
        $offersTitle = $siteTexts['offers_title'] ?? 'Clear pricing with real limits';
        $demoTitle = $siteTexts['demo_title'] ?? 'How the first-time flow works';
        $planMeta = [
            'gold' => ['tag' => 'Start free', 'best_for' => 'Personal use and testing', 'featured' => false],
            'bronze' => ['tag' => 'Most popular', 'best_for' => 'Freelancers and small teams', 'featured' => true],
            'platinum' => ['tag' => 'Unlimited workflow', 'best_for' => 'Teams and high-volume use', 'featured' => false],
        ];
        $typeLabels = [
            'qr' => 'QR codes',
            'barcode' => 'Barcodes',
            'scanned' => 'Scan history',
        ];
        $staffPreview = collect($staffMembers ?? [])->take(3);
        $signupHref = route('landing', ['show_signup' => 1]) . '#start-now';
        $loginQrHref = route('login', ['redirect_to' => 'qr']);
    @endphp

    @include('partials.navbar')

    <main class="shell">
        @if (!($databaseAvailable ?? true))
            <div class="alert alert-warning mb-3">
                Some live content is temporarily unavailable because the database connection is down.
            </div>
        @endif

        <section class="hero reveal">
            <div class="row g-4 align-items-center">
                <div class="col-lg-7">
                    <span class="hero-kicker"><i class="bi bi-shield-check"></i> {{ $heroChip }}</span>
                    <h1>{{ $heroTitle }}</h1>
                    <p>{{ $heroSubtitle }}</p>
                    <div class="d-flex gap-2 flex-wrap mt-3">
                        @auth
                            <a href="{{ route('home') }}#qr-gen" class="btn btn-light">Open QR Builder</a>
                            <a href="{{ route('home') }}" class="btn btn-outline-light">Go to Dashboard</a>
                        @else
                            <a href="#start-now" class="btn btn-light">Try QR Now</a>
                            <a href="{{ $signupHref }}" class="btn btn-outline-light">Open Signup Flow</a>
                        @endauth
                    </div>
                    <div class="trust-chips">
                        <span class="trust-chip"><i class="bi bi-lightning-charge"></i> Preview in seconds</span>
                        <span class="trust-chip"><i class="bi bi-arrow-repeat"></i> Carry draft into dashboard</span>
                        <span class="trust-chip"><i class="bi bi-receipt"></i> Clear billing steps</span>
                    </div>

                    <div class="proof-grid">
                        <div class="proof-card">
                            <h3>Try first</h3>
                            <p>New visitors can preview a real QR before entering the app or creating an account.</p>
                        </div>
                        <div class="proof-card">
                            <h3>Choose with clarity</h3>
                            <p>Plans show saved-item limits, enabled tools, and billing details before commitment.</p>
                        </div>
                        <div class="proof-card">
                            <h3>Continue without friction</h3>
                            <p>Your preview can move into the dashboard so signup feels like progress, not a restart.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="hero-stats">
                        <div class="hero-stats-head">
                            <small>Live platform snapshot</small>
                            <strong>What teams are already doing inside Multi Code Tool</strong>
                        </div>
                        <div class="row g-2">
                            <div class="col-6">
                                <div class="hero-stat">
                                    <strong>{{ number_format((int) ($stats['total_users'] ?? 0)) }}</strong>
                                    <small>Users</small>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="hero-stat">
                                    <strong>{{ number_format((int) ($stats['total_codes'] ?? 0)) }}</strong>
                                    <small>Total Codes</small>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="hero-stat">
                                    <strong>{{ number_format((int) ($stats['code_types'] ?? 0)) }}</strong>
                                    <small>Types Used</small>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="hero-stat">
                                    <strong>{{ number_format((int) ($stats['active_creators'] ?? 0)) }}</strong>
                                    <small>Active Creators</small>
                                </div>
                            </div>
                        </div>
                        <div class="hero-note">
                            <strong>Fast first session</strong>
                            <p>Preview, decide, then save and manage everything from one dashboard.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="section p-4 p-md-5 mt-4 reveal" id="start-now">
            <div class="head">
                <div class="eyebrow">Preview Flow</div>
                <h2>Start with a real QR preview, then continue with the same draft.</h2>
                <p>Your first action should create momentum. Generate a preview, download the sample if you want, and keep the draft when you move into signup or the dashboard.</p>
            </div>

            <div class="row g-3">
                <div class="col-lg-6">
                    <div class="box">
                        <h3 class="h5 mb-2">Quick QR Builder</h3>
                        <p class="quick-helper">Use one of the fastest entry types to test the platform before you commit.</p>
                        <div class="mb-3">
                            <label class="form-label fw-semibold" for="quick-qr-type">Type</label>
                            <select class="form-select" id="quick-qr-type">
                                <option value="url">Website URL</option>
                                <option value="text">Text</option>
                                <option value="email">Email</option>
                                <option value="sms">SMS</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold" for="quick-qr-input" id="quick-qr-input-label">Website URL</label>
                            <textarea class="form-control" id="quick-qr-input" rows="4" placeholder="https://example.com"></textarea>
                            <small class="text-muted" id="quick-qr-help">Example: https://your-site.com/menu</small>
                        </div>
                        <button type="button" class="btn btn-dark" id="quick-generate-btn">Generate Preview</button>
                        <p class="mt-3 mb-0 text-muted d-none" id="quick-plan-hint"></p>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="box">
                        <h3 class="h5 mb-3">Live Preview</h3>
                        <div class="onboard-preview">
                            <div class="iphone-frame">
                                <div class="iphone-display" id="iphone-display">
                                    <div class="iphone-content">
                                        <div class="preview-empty" id="quick-qr-empty">
                                            <strong>Your QR</strong>
                                            <p class="mb-0 mt-1">Generate a preview to see it here</p>
                                        </div>
                                        <canvas id="quick-qr-canvas" class="d-none"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="result-meta mt-3 d-none" id="quick-result-meta">
                            <div class="eyebrow">Preview ready</div>
                            <h3 id="quick-result-title">Website URL ready</h3>
                            <p class="mb-0 text-muted" id="quick-result-copy">Download the sample, then continue with the same draft in signup or the dashboard.</p>
                        </div>
                        <div class="mt-3 d-none" id="quick-next-step">
                            <p class="next-step-copy" id="quick-next-copy"></p>
                            <div class="next-actions">
                                <a href="#" class="btn btn-outline-dark" id="quick-download-btn" download="multicode-preview.png">Download PNG</a>
                                @guest
                                    <button type="button" class="btn btn-dark" id="quick-open-signup">Create Account to Save This QR</button>
                                    <a href="{{ $loginQrHref }}" class="btn btn-outline-dark" id="quick-open-login">I Have an Account</a>
                                @else
                                    <a href="{{ route('home') }}#qr-gen" class="btn btn-dark" id="quick-open-dashboard">Open Dashboard With This QR</a>
                                @endguest
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            @guest
                <div class="box mt-3 {{ $showSignup ? '' : 'd-none' }}" id="quick-signup-wrap">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                        <div>
                            <h3 class="h5 mb-1">Create Account</h3>
                            <p class="mb-0 text-muted small">Choose the plan that matches your usage, then continue into the dashboard.</p>
                        </div>
                        <a href="{{ route('login') }}" class="btn btn-outline-dark btn-sm" id="quick-signin-link">Already have account?</a>
                    </div>

                    <div class="alert alert-success py-2 signup-note d-none" id="quick-signup-note">
                        We will carry your latest landing-page preview into the dashboard after signup.
                    </div>

                    @if ($errors->any())
                        <div class="alert alert-danger py-2">{{ $errors->first() }}</div>
                    @endif

                    <form method="POST" action="{{ route('register.store') }}">
                        @csrf
                        <input type="hidden" name="continue_with_qr" id="continue-with-qr" value="0">
                        <div class="mb-3">
                            <label class="form-label fw-semibold d-block">Plan</label>
                            <div class="plan-grid" id="quick-plan-grid">
                                @foreach ($planOptions as $planKey => $planInfo)
                                    @php
                                        $active = $selectedPlanKey === $planKey;
                                        $savedLimit = is_null($planInfo['max_saved_codes'] ?? null)
                                            ? 'Unlimited saved items'
                                            : (($planInfo['max_saved_codes'] ?? 0) . ' saved items');
                                        $enabledTypes = implode(', ', array_map(
                                            static fn ($type) => $typeLabels[$type] ?? strtoupper($type),
                                            $planInfo['allowed_history_types'] ?? []
                                        ));
                                    @endphp
                                    <label class="plan-choice {{ $active ? 'active' : '' }}" data-plan="{{ $planKey }}">
                                        <input type="radio" name="plan" value="{{ $planKey }}" {{ $active ? 'checked' : '' }}>
                                        <div class="fw-bold">{{ $planInfo['label'] }}</div>
                                        <div class="price">{{ $planInfo['price'] }}</div>
                                        <div class="plan-choice-period mt-1">{{ $planInfo['monthly_amount_label'] }}</div>
                                        <div class="plan-choice-tag">{{ $planMeta[$planKey]['tag'] ?? 'Recommended' }}</div>
                                        <div class="plan-choice-meta mt-2">{{ $savedLimit }}</div>
                                        <div class="plan-choice-meta">{{ $enabledTypes }}</div>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Name</label>
                                <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Password</label>
                                <input type="password" name="password" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Confirm Password</label>
                                <input type="password" name="password_confirmation" class="form-control" required>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-dark mt-3">Create Account</button>
                    </form>
                </div>
            @endguest
        </section>

        <section class="section p-4 p-md-5 mt-4 reveal">
            <div class="head">
                <div class="eyebrow">How It Works</div>
                <h2>{{ $demoTitle }}</h2>
                <p>The goal is simple: your first session should feel useful immediately, not blocked by setup.</p>
            </div>
            <div class="row g-3">
                <div class="col-md-4">
                    <div class="mini-card">
                        <h3 class="h6"><i class="bi bi-1-circle me-2"></i>Preview something real</h3>
                        <p class="text-muted">Generate a live sample for a URL, text note, email address, or SMS flow before signup.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mini-card">
                        <h3 class="h6"><i class="bi bi-2-circle me-2"></i>Choose the right plan</h3>
                        <p class="text-muted">Compare saved-item limits, supported history types, and billing details without guessing.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mini-card">
                        <h3 class="h6"><i class="bi bi-3-circle me-2"></i>Continue in the dashboard</h3>
                        <p class="text-muted">Open the builder with the same draft ready so saving and styling feels like the next step.</p>
                    </div>
                </div>
            </div>
        </section>

<section class="section p-4 p-md-5 mt-4 reveal" id="plans">
    <div class="head">
        <div class="eyebrow">Plans</div>
        <h2>{{ $offersTitle }}</h2>
        <p>Every plan now shows the practical limits that matter during onboarding and daily use.</p>
    </div>

    <div class="row g-3">
        @foreach (['gold', 'bronze', 'platinum'] as $planKey)

            @php
                $plan = $planOptions[$planKey] ?? null;
            @endphp

            @if ($plan)

                @php
                    $isFeatured = $planMeta[$planKey]['featured'] ?? false;

                    $savedLimit = is_null($plan['max_saved_codes'] ?? null)
                        ? 'Unlimited saved items'
                        : (($plan['max_saved_codes'] ?? 0) . ' saved items');

                    $enabledTypes = implode(', ', array_map(
                        function ($type) use ($typeLabels) {
                            return $typeLabels[$type] ?? strtoupper($type);
                        },
                        $plan['allowed_history_types'] ?? []
                    ));

                    $planSignupHref = route('landing', [
                        'plan' => $planKey,
                        'show_signup' => 1
                    ]) . '#start-now';
                @endphp

                <div class="col-md-4">
                    <div class="plan-card {{ $isFeatured ? 'featured' : '' }}">

                        <div class="plan-badge">
                            <i class="bi bi-stars"></i>
                            {{ $planMeta[$planKey]['tag'] ?? 'Plan' }}
                        </div>

                        <h3 class="h5 mb-1">{{ $plan['label'] }}</h3>

                        <div class="plan-price">{{ $plan['price'] }}</div>

                        <div class="plan-period mb-2">
                            {{ $plan['monthly_amount_label'] }}
                        </div>

                        <p class="text-muted mb-3">
                            {{ $plan['description'] }}
                        </p>

                        <p class="small mb-3">
                            <strong>Best for:</strong>
                            {{ $planMeta[$planKey]['best_for'] ?? 'Everyday use' }}
                        </p>

                        <div class="d-flex flex-wrap gap-2">
                            <span class="fact-pill">
                                <i class="bi bi-archive"></i>
                                {{ $savedLimit }}
                            </span>

                            <span class="fact-pill">
                                <i class="bi bi-qr-code"></i>
                                {{ $enabledTypes }}
                            </span>

                            <span class="fact-pill">
                                <i class="bi bi-unlock"></i>
                                {{ $plan['feature_access'] }} access
                            </span>

                            <span class="fact-pill">
                                <i class="bi bi-rocket-takeoff"></i>
                                {{ $plan['future_features'] ? 'Future features included' : 'Current features only' }}
                            </span>
                        </div>

                        <div class="plan-actions">
                            @auth
                                <a href="{{ route('billing.index', ['target_plan' => $planKey]) }}#request-plan"
                                   class="btn btn-dark btn-sm">
                                    Choose This Plan
                                </a>

                                <a href="{{ route('payment.methods', ['plan' => $planKey]) }}"
                                   class="btn btn-outline-dark btn-sm">
                                    Payment Methods
                                </a>
                            @else
                                <a href="{{ $planSignupHref }}"
                                   class="btn btn-dark btn-sm">
                                    Choose This Plan
                                </a>

                                <a href="{{ route('login', ['plan' => $planKey, 'redirect_to' => 'billing']) }}"
                                   class="btn btn-outline-dark btn-sm">
                                    I Have Account
                                </a>

                                <a href="{{ route('payment.methods', ['plan' => $planKey]) }}"
                                   class="btn btn-outline-dark btn-sm">
                                    Payment Methods
                                </a>
                            @endauth
                        </div>

                    </div>
                </div>

            @endif
        @endforeach
    </div>
</section>

        @if ($staffPreview->isNotEmpty())
            <section class="section p-4 p-md-5 mt-4 reveal">
                <div class="head">
                    <div class="eyebrow">Support Team</div>
                    <h2>Real people behind billing, support, and onboarding</h2>
                    <p>If you need help with setup or payment verification, these are the people your customers are most likely to hear from.</p>
                </div>
                <div class="row g-3">
                    @foreach ($staffPreview as $member)
                        @php
                            $initials = collect(explode(' ', trim((string) $member->name)))
                                ->filter()
                                ->map(static fn ($part) => strtoupper(substr($part, 0, 1)))
                                ->take(2)
                                ->implode('');
                        @endphp
                        <div class="col-md-4">
                            <div class="staff-card">
                                <div class="staff-avatar">{{ $initials ?: 'MC' }}</div>
                                <h3 class="h5 mb-1">{{ $member->name }}</h3>
                                @if (!empty($member->role))
                                    <div class="staff-role">{{ $member->role }}</div>
                                @endif
                                @if (!empty($member->bio))
                                    <p class="text-muted mb-3">{{ $member->bio }}</p>
                                @endif
                                <div class="d-flex flex-wrap gap-2">
                                    @if (!empty($member->email))
                                        <span class="staff-contact"><i class="bi bi-envelope"></i> {{ $member->email }}</span>
                                    @endif
                                    @if (!empty($member->phone))
                                        <span class="staff-contact"><i class="bi bi-telephone"></i> {{ $member->phone }}</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

        <section class="section p-4 p-md-5 mt-4 reveal">
            <div class="head">
                <div class="eyebrow">FAQ</div>
                <h2>Common questions</h2>
            </div>
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="mini-card">
                        <h3 class="h6">Can I try before signup?</h3>
                        <p class="text-muted">Yes. Generate a live preview first, then decide whether you want to create an account or continue in the app.</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mini-card">
                        <h3 class="h6">Will I lose my preview when I sign up?</h3>
                        <p class="text-muted">No. If you continue from the preview flow, we keep the draft ready for the QR builder after signup or sign-in.</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mini-card">
                        <h3 class="h6">How do plan limits work?</h3>
                        <p class="text-muted">Each plan shows saved-item limits, enabled history types, and feature access before you choose it.</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mini-card">
                        <h3 class="h6">Can I upgrade later?</h3>
                        <p class="text-muted">Yes. Existing users can request upgrades from billing, and manual payment instructions stay available for each plan.</p>
                    </div>
                </div>
            </div>
        </section>

        <div class="footer-note">
            Multi Code Tool
            <span class="mx-2">|</span>
            <a href="{{ route('terms') }}" class="text-decoration-none">Terms</a>
            <span class="mx-1">-</span>
            <a href="{{ route('privacy') }}" class="text-decoration-none">Privacy</a>
            <span class="mx-1">-</span>
            <a href="{{ route('payment.methods', ['plan' => 'gold']) }}" class="text-decoration-none">Payment Methods</a>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/qrcode@1.5.4/build/qrcode.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const draftStorageKey = 'multicode_pending_quick_qr';
            const revealItems = document.querySelectorAll('.reveal');
            const qrType = document.getElementById('quick-qr-type');
            const qrInput = document.getElementById('quick-qr-input');
            const qrInputLabel = document.getElementById('quick-qr-input-label');
            const qrHelp = document.getElementById('quick-qr-help');
            const qrCanvas = document.getElementById('quick-qr-canvas');
            const qrEmpty = document.getElementById('quick-qr-empty');
            const generateBtn = document.getElementById('quick-generate-btn');
            const nextStep = document.getElementById('quick-next-step');
            const nextCopy = document.getElementById('quick-next-copy');
            const resultMeta = document.getElementById('quick-result-meta');
            const resultTitle = document.getElementById('quick-result-title');
            const resultCopy = document.getElementById('quick-result-copy');
            const planHint = document.getElementById('quick-plan-hint');
            const signupWrap = document.getElementById('quick-signup-wrap');
            const openSignupBtn = document.getElementById('quick-open-signup');
            const openLoginLink = document.getElementById('quick-open-login');
            const openDashboardLink = document.getElementById('quick-open-dashboard');
            const downloadBtn = document.getElementById('quick-download-btn');
            const planGrid = document.getElementById('quick-plan-grid');
            const continueWithQrInput = document.getElementById('continue-with-qr');
            const signupNote = document.getElementById('quick-signup-note');
            const signinLink = document.getElementById('quick-signin-link');
            const guestMode = Boolean(openSignupBtn);

            const typeConfig = {
                url: {
                    label: 'Website URL',
                    placeholder: 'https://example.com',
                    help: 'Example: https://your-site.com/menu',
                    resultCopy: 'We will carry this link into the dashboard so you can style it, save it, and track activity.',
                },
                text: {
                    label: 'Text',
                    placeholder: 'Type any message...',
                    help: 'Use this for notes, instructions, or simple content.',
                    resultCopy: 'This text draft can move straight into the dashboard for saving and reuse.',
                },
                email: {
                    label: 'Email Address',
                    placeholder: 'hello@company.com',
                    help: 'Creates a mail action when scanned.',
                    resultCopy: 'Continue with this email draft if you want to save it and manage future edits.',
                },
                sms: {
                    label: 'Phone Number',
                    placeholder: '+15551234567',
                    help: 'Creates an SMS action for this number.',
                    resultCopy: 'The draft stays ready for the dashboard if you continue with signup or sign-in.',
                },
            };

            let currentDraft = readPendingDraft();

            function readPendingDraft() {
                try {
                    const raw = sessionStorage.getItem(draftStorageKey);
                    return raw ? JSON.parse(raw) : null;
                } catch (_error) {
                    return null;
                }
            }

            function persistDraft(draft) {
                if (!draft) {
                    return;
                }

                try {
                    sessionStorage.setItem(draftStorageKey, JSON.stringify(draft));
                } catch (_error) {
                    // Ignore storage failures and keep the current flow working.
                }
            }

            function syncCarryState() {
                const hasDraft = Boolean(currentDraft);

                if (continueWithQrInput) {
                    continueWithQrInput.value = hasDraft ? '1' : '0';
                }

                if (signupNote) {
                    signupNote.classList.toggle('d-none', !hasDraft);
                }

                if (signinLink) {
                    signinLink.href = hasDraft ? @json($loginQrHref) : @json(route('login'));
                }
            }

            function showSignup() {
                if (!signupWrap) {
                    return;
                }

                signupWrap.classList.remove('d-none');
                signupWrap.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }

            function applyType() {
                if (!qrType || !qrInput || !qrInputLabel || !qrHelp) {
                    return;
                }

                const cfg = typeConfig[qrType.value] || typeConfig.url;
                qrInputLabel.textContent = cfg.label;
                qrInput.placeholder = cfg.placeholder;
                qrHelp.textContent = cfg.help;
            }

            function buildPayload(type, rawValue) {
                const value = rawValue.trim();

                if (!value) {
                    return '';
                }

                if (type === 'url') {
                    return /^https?:\/\//i.test(value) ? value : `https://${value}`;
                }

                if (type === 'email') {
                    return `mailto:${value}`;
                }

                if (type === 'sms') {
                    return `SMSTO:${value}:`;
                }

                return value;
            }

            function suggestPlan(type, payload) {
                if (type === 'sms' || type === 'email') {
                    return 'bronze';
                }

                if (payload.length > 280) {
                    return 'platinum';
                }

                if (payload.length > 120) {
                    return 'bronze';
                }

                return 'gold';
            }

            function syncPlanUI() {
                if (!planGrid) {
                    return;
                }

                planGrid.querySelectorAll('.plan-choice').forEach((choice) => {
                    const radio = choice.querySelector('input[type="radio"]');
                    choice.classList.toggle('active', Boolean(radio && radio.checked));
                });
            }

            function selectSuggestedPlan(key) {
                if (!planGrid) {
                    return;
                }

                const input = planGrid.querySelector(`.plan-choice[data-plan="${key}"] input[type="radio"]`);
                if (input) {
                    input.checked = true;
                    syncPlanUI();
                }
            }

            const observer = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('in-view');
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.16 });

            revealItems.forEach((item) => observer.observe(item));

            applyType();
            syncCarryState();

            qrType?.addEventListener('change', applyType);
            qrInput?.addEventListener('input', () => {
                qrInput.classList.remove('is-invalid');
            });

            if (planGrid) {
                planGrid.querySelectorAll('input[type="radio"]').forEach((input) => {
                    input.addEventListener('change', syncPlanUI);
                });
                syncPlanUI();
            }

            generateBtn?.addEventListener('click', () => {
                const type = qrType?.value || 'url';
                const rawValue = qrInput?.value || '';
                const payload = buildPayload(type, rawValue);

                if (!payload) {
                    qrInput?.classList.add('is-invalid');
                    qrInput?.focus();
                    return;
                }

                const cfg = typeConfig[type] || typeConfig.url;

                QRCode.toCanvas(qrCanvas, payload, {
                    width: 230,
                    margin: 2,
                    color: { dark: '#0f2438', light: '#ffffff' },
                }, (error) => {
                    if (error) {
                        return;
                    }

                    const suggested = suggestPlan(type, payload);

                    currentDraft = {
                        type,
                        value: rawValue.trim(),
                        payload,
                        label: cfg.label,
                        suggestedPlan: suggested,
                    };

                    persistDraft(currentDraft);
                    syncCarryState();

                    const iphoneDisplay = document.getElementById('iphone-display');
                    if (iphoneDisplay) {
                        iphoneDisplay.classList.add('with-content');
                    }

                    qrCanvas?.classList.remove('d-none');
                    qrEmpty?.classList.add('d-none');
                    resultMeta?.classList.remove('d-none');
                    nextStep?.classList.remove('d-none');

                    if (resultTitle) {
                        resultTitle.textContent = `${cfg.label} ready`;
                    }

                    if (resultCopy) {
                        resultCopy.textContent = cfg.resultCopy;
                    }

                    if (nextCopy) {
                        nextCopy.textContent = guestMode
                            ? 'Download the sample now, then create an account to save and manage the same draft in the dashboard.'
                            : 'Download the sample now or open the dashboard with this draft preloaded in the QR builder.';
                    }

                    if (downloadBtn) {
                        downloadBtn.href = qrCanvas.toDataURL('image/png');
                        downloadBtn.download = `multicode-${type}-preview.png`;
                    }

                    const hints = {
                        gold: 'Suggested plan: Starter for quick testing and personal usage.',
                        bronze: 'Suggested plan: Growth for richer workflows and extra capacity.',
                        platinum: 'Suggested plan: Scale for high-volume work and extended history.',
                    };

                    if (planHint) {
                        planHint.textContent = hints[suggested];
                        planHint.classList.remove('d-none');
                    }

                    selectSuggestedPlan(suggested);
                });
            });

            openSignupBtn?.addEventListener('click', () => {
                persistDraft(currentDraft);
                syncCarryState();
                showSignup();
            });

            openLoginLink?.addEventListener('click', () => {
                persistDraft(currentDraft);
            });

            openDashboardLink?.addEventListener('click', () => {
                persistDraft(currentDraft);
            });

            // Parallax scrolling effect for iPhone preview
            const iphoneFrame = document.querySelector('.iphone-frame');
            if (iphoneFrame) {
                window.addEventListener('scroll', () => {
                    const rect = iphoneFrame.getBoundingClientRect();
                    const frameCenter = rect.top + rect.height / 2;
                    const windowCenter = window.innerHeight / 2;
                    const offset = (frameCenter - windowCenter) * 0.15;
                    
                    iphoneFrame.style.transform = `translateY(${offset}px) scale(1)`;
                }, { passive: true });
            }
        });
    </script>
</body>
</html>
