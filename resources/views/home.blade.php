<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Multi Code Tool Pro v2</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- PWA Meta Tags -->
    <meta name="theme-color" content="#102a43">
    <link rel="manifest" href="{{ asset("manifest.json") }}">
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    @include('partials.typography-head')
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- JsBarcode -->
    <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.5/dist/JsBarcode.all.min.js"></script>
    <!-- qr-code-styling -->
    <script type="text/javascript" src="https://unpkg.com/qr-code-styling@1.6.0-rc.1/lib/qr-code-styling.js"></script>
    <!-- html5-qrcode scanner -->
    <script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
    <!-- jsPDF for PDF export -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <!-- JSZip for batch export -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <!-- FileSaver for downloads -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/FileSaver.js/2.0.5/FileSaver.min.js"></script>
    <style>
        :root {
            --ink: #102a43;
            --accent: #185a62;
            --gold: #b08d57;
            --gold-soft: #d9be8a;
            --primary-gradient: linear-gradient(135deg, #102a43 0%, #185a62 100%);
            --bg-gradient: linear-gradient(140deg, #fdf9f3 0%, #f3f8fa 55%, #edf4f4 100%);
            --success-gradient: linear-gradient(135deg, #2f855a 0%, #276749 100%);
            --page-zoom-scale: 0.92;
        }
        
        body {
            font-family: 'Manrope', sans-serif;
            background:
                radial-gradient(circle at 8% 8%, #fff4de 0%, transparent 40%),
                radial-gradient(circle at 82% 0%, #d7edf0 0%, transparent 45%),
                var(--bg-gradient);
            min-height: 100vh;
            padding: 0 0 30px;
            color: var(--ink);
        }
        .home-page-shell {
            margin-top: 20px;
            padding: 0 20px;
        }
        @media (min-width: 992px) {
            body {
                zoom: var(--page-zoom-scale);
            }
        }
        .main-card {
            border: 1px solid rgba(16, 42, 67, 0.08);
            border-radius: 24px;
            box-shadow: 0 20px 40px rgba(16, 42, 67, 0.12);
            overflow: hidden;
            background: rgba(255, 255, 255, 0.95);
        }
        .header-gradient {
            background: var(--primary-gradient);
            color: white;
            padding: 30px;
            text-align: center;
        }
        .header-gradient h1 {
            font-family: 'Sora', sans-serif;
            letter-spacing: -0.01em;
            font-weight: 800;
        }
        .dashboard-workspace {
            display: grid;
            grid-template-columns: minmax(220px, 248px) minmax(0, 1fr);
            gap: 18px;
            padding: 18px 20px 28px;
        }
        .dashboard-sidebar-card {
            border: 1px solid rgba(16, 42, 67, 0.12);
            border-radius: 18px;
            background: linear-gradient(180deg, #ffffff 0%, #f6fbfc 100%);
            box-shadow: 0 14px 28px rgba(16, 42, 67, 0.1);
            padding: 14px;
            position: sticky;
            top: 88px;
            max-height: calc(100vh - 108px);
            overflow: auto;
        }
        .dashboard-sidebar {
            align-self: start;
        }
        .dashboard-sidebar-kicker {
            margin: 0;
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #4f6378;
            font-weight: 700;
        }
        .dashboard-sidebar-title {
            margin: 4px 0 0;
            font-family: 'Sora', sans-serif;
            font-size: 1.1rem;
            color: #163a52;
        }
        .dashboard-sidebar-copy {
            margin: 2px 0 0;
            font-size: 0.84rem;
            color: #5c7085;
        }
        .dashboard-plan-summary {
            margin-top: 12px;
            border: 1px solid rgba(16, 42, 67, 0.1);
            border-radius: 14px;
            background: linear-gradient(135deg, rgba(16, 42, 67, 0.9) 0%, rgba(15, 118, 110, 0.9) 100%);
            color: #e8f8fa;
            padding: 12px;
        }
        .dashboard-plan-summary small {
            display: block;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: rgba(232, 248, 250, 0.75);
            margin-bottom: 2px;
        }
        .dashboard-plan-summary strong {
            display: block;
            font-size: 1rem;
        }
        .dashboard-content .tab-content {
            padding: 0;
        }
        .dashboard-content .tab-pane {
            border: 1px solid rgba(16, 42, 67, 0.1);
            border-radius: 20px;
            background: rgba(255, 255, 255, 0.94);
            box-shadow: 0 16px 30px rgba(16, 42, 67, 0.08);
            padding: 24px;
        }
        #modeTabs {
            display: flex;
            flex-direction: column;
            gap: 8px;
            padding: 12px 0 0;
        }
        #modeTabs .nav-item {
            width: 100%;
        }
        #modeTabs .nav-link {
            display: flex;
            align-items: center;
            width: 100%;
            border: 1px solid rgba(16, 42, 67, 0.18);
            border-radius: 12px;
            background: linear-gradient(180deg, #ffffff 0%, #f3f8fa 100%);
            padding: 10px 12px;
            font-size: 0.84rem;
            font-weight: 700;
            letter-spacing: 0.015em;
            color: #1f3d53;
            box-shadow: 0 4px 10px rgba(16, 42, 67, 0.06);
            margin: 0;
            text-align: left;
        }
        #modeTabs .nav-link:hover:not(.active):not(.disabled) {
            border-color: rgba(16, 42, 67, 0.28);
            background: linear-gradient(180deg, #ffffff 0%, #edf5f7 100%);
        }
        #modeTabs .nav-link.active {
            border-color: transparent;
            background: linear-gradient(135deg, #102a43 0%, #0f766e 100%);
            color: #ffffff;
            box-shadow: 0 10px 22px rgba(15, 118, 110, 0.28);
            transform: translateY(-1px);
        }
        #modeTabs .nav-link.disabled {
            opacity: 0.45;
            filter: saturate(0.2);
        }
        #modeTabs .feature-icon {
            margin-right: 8px;
        }
        .dashboard-content #output-container {
            margin-top: 18px;
        }
        .quick-start {
            margin: 18px 20px 0;
            border: 1px solid rgba(16, 42, 67, 0.08);
            border-radius: 16px;
            background: #f7fbfb;
            padding: 18px 20px;
        }
        .quick-start-step {
            border: 1px solid rgba(16, 42, 67, 0.08);
            border-radius: 12px;
            background: #fff;
            padding: 12px;
            height: 100%;
        }
        .quick-start-step strong {
            display: block;
            color: var(--accent);
            margin-bottom: 4px;
        }
        .menu-template-preview {
            border: 1px solid rgba(16, 42, 67, 0.14);
            border-radius: 16px;
            overflow: hidden;
            background: #fff8ef;
            color: #102a43;
            box-shadow: 0 10px 24px rgba(16, 42, 67, 0.08);
        }
        .menu-template-header {
            background: #0f766e;
            color: #ffffff;
            padding: 14px 16px;
        }
        .menu-template-header h5 {
            margin: 0;
            font-weight: 800;
        }
        .menu-template-header p {
            margin: 4px 0 0;
            opacity: 0.9;
            font-size: 0.9rem;
        }
        .menu-template-image {
            width: 100%;
            max-height: 170px;
            object-fit: cover;
            display: none;
            border-bottom: 1px solid rgba(16, 42, 67, 0.1);
        }
        .menu-template-body {
            padding: 14px 16px;
        }
        .menu-preview-list {
            list-style: none;
            margin: 0;
            padding: 0;
        }
        .menu-preview-list li {
            display: flex;
            justify-content: space-between;
            border-bottom: 1px dashed rgba(16, 42, 67, 0.2);
            padding: 6px 0;
            font-size: 0.92rem;
        }
        .menu-template-footer {
            border-top: 1px solid rgba(16, 42, 67, 0.12);
            padding-top: 10px;
            margin-top: 10px;
            font-size: 0.82rem;
            color: #4b6270;
        }
        .menu-template-chip {
            cursor: pointer;
            border: 1px solid rgba(16, 42, 67, 0.18);
        }
        .menu-template-chip.active {
            border-color: transparent;
            box-shadow: 0 6px 16px rgba(15, 118, 110, 0.26);
        }
        .menu-template-library {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(130px, 1fr));
            gap: 10px;
        }
        .menu-template-card {
            border: 1px solid rgba(16, 42, 67, 0.14);
            border-radius: 12px;
            padding: 8px;
            background: #ffffff;
            cursor: pointer;
            transition: all 0.2s ease;
            text-align: left;
        }
        .menu-template-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 16px rgba(16, 42, 67, 0.12);
        }
        .menu-template-card.active {
            border-color: transparent;
            box-shadow: 0 10px 20px rgba(15, 118, 110, 0.25);
            background: #f2fbfa;
        }
        .menu-template-swatch {
            height: 66px;
            border-radius: 10px;
            margin-bottom: 8px;
            border: 1px solid rgba(16, 42, 67, 0.08);
        }
        .menu-template-card strong {
            display: block;
            font-size: 0.86rem;
            color: #173f4c;
        }
        .menu-template-card span {
            display: block;
            font-size: 0.72rem;
            color: #5b7186;
        }
        .menu-item-builder {
            border: 1px solid rgba(16, 42, 67, 0.14);
            border-radius: 14px;
            background: #f8fbfb;
            padding: 12px;
        }
        .menu-item-row {
            border: 1px solid rgba(16, 42, 67, 0.12);
            border-radius: 12px;
            padding: 10px;
            background: #ffffff;
            margin-bottom: 10px;
        }
        .menu-item-row.dragging {
            opacity: 0.55;
        }
        .menu-item-row.drag-over {
            border-color: #0f766e;
            box-shadow: 0 0 0 2px rgba(15, 118, 110, 0.14);
        }
        .menu-item-grab {
            cursor: move;
            font-size: 1.05rem;
            color: #4b6270;
        }
        .menu-row-actions {
            display: flex;
            gap: 6px;
            justify-content: flex-end;
        }
        .menu-row-actions .btn {
            padding: 4px 8px;
        }
        .menu-item-empty {
            border: 1px dashed rgba(16, 42, 67, 0.2);
            border-radius: 10px;
            padding: 10px;
            text-align: center;
            color: #64748b;
            font-size: 0.88rem;
            background: #fff;
        }
        .menu-actions-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(170px, 1fr));
            gap: 10px;
        }
        .menu-hosted-url {
            font-size: 0.8rem;
            color: #4b6270;
            word-break: break-all;
            padding: 8px 10px;
            border-radius: 10px;
            background: #f6fbfc;
            border: 1px solid rgba(16, 42, 67, 0.12);
        }
        .menu-card-download {
            margin-top: 12px;
            text-align: left;
        }
        .menu-poster-preview {
            width: 100%;
            border-radius: 14px;
            border: 1px solid rgba(16, 42, 67, 0.14);
            box-shadow: 0 10px 24px rgba(16, 42, 67, 0.12);
        }
        #output-container {
            margin: 40px auto;
            text-align: center;
            background: #f4f8f8;
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
            max-width: 550px;
        }
        .qr-live-preview-col {
            margin-top: 8px;
        }
        .phone-preview-panel {
            border: 1px solid rgba(16, 42, 67, 0.1);
            border-radius: 22px;
            background:
                radial-gradient(circle at top right, rgba(218, 193, 148, 0.18), transparent 42%),
                linear-gradient(155deg, #fdf8ef 0%, #f4f8fc 56%, #edf5f7 100%);
            box-shadow: 0 16px 30px rgba(16, 42, 67, 0.12);
            padding: 16px;
        }
        .phone-preview-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
        }
        .phone-preview-heading {
            color: #173f4c;
            font-weight: 700;
            letter-spacing: 0.01em;
        }
        .phone-preview-caption {
            font-size: 0.7rem;
            letter-spacing: 0.09em;
            text-transform: uppercase;
            color: #51677c;
            font-weight: 700;
        }
        .iphone-device {
            position: relative;
            width: 286px;
            margin: 12px auto 0;
            border-radius: 44px;
            padding: 8px;
            background: linear-gradient(145deg, #c5b79f 0%, #8f8473 28%, #d9c7a7 55%, #756c5d 100%);
            box-shadow: 0 20px 36px rgba(16, 42, 67, 0.28);
        }
        .iphone-device::before {
            content: '';
            position: absolute;
            inset: 0;
            border-radius: 44px;
            border: 1px solid rgba(255, 255, 255, 0.28);
            pointer-events: none;
        }
        .iphone-side-btn {
            position: absolute;
            width: 3px;
            background: linear-gradient(180deg, rgba(83, 76, 64, 0.95), rgba(147, 136, 118, 0.9));
            border-radius: 3px;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.28);
        }
        .iphone-side-btn.volume-up {
            left: -3px;
            top: 88px;
            height: 30px;
        }
        .iphone-side-btn.volume-down {
            left: -3px;
            top: 125px;
            height: 56px;
        }
        .iphone-side-btn.action {
            right: -3px;
            top: 120px;
            height: 74px;
        }
        .iphone-bezel {
            background: linear-gradient(165deg, #2f3640 0%, #111316 52%, #252b34 100%);
            border-radius: 36px;
            padding: 6px;
            border: 1px solid rgba(255, 255, 255, 0.18);
            box-shadow: inset 0 1px 1px rgba(255, 255, 255, 0.14);
        }
        .iphone-screen {
            position: relative;
            background: linear-gradient(165deg, #eef4f6 0%, #f7fbfd 100%);
            border-radius: 30px;
            min-height: 500px;
            padding: 18px 14px 16px;
            display: flex;
            flex-direction: column;
            gap: 10px;
            align-items: stretch;
            overflow: hidden;
        }
        .iphone-dynamic-island {
            position: absolute;
            top: 8px;
            left: 50%;
            transform: translateX(-50%);
            width: 124px;
            height: 28px;
            border-radius: 999px;
            background: #040608;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.3);
            z-index: 3;
        }
        .iphone-island-camera {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: radial-gradient(circle at 40% 40%, #4f7ab1 0%, #1e2b38 55%, #080b10 100%);
            border: 1px solid rgba(255, 255, 255, 0.22);
        }
        .iphone-island-speaker {
            width: 36px;
            height: 5px;
            border-radius: 99px;
            background: #1c232b;
            border: 1px solid rgba(255, 255, 255, 0.12);
        }
        .iphone-status-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding: 0 4px;
            font-size: 0.74rem;
            color: #1f3548;
            font-weight: 700;
            letter-spacing: 0.02em;
        }
        .iphone-status-right {
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .iphone-signal {
            display: inline-flex;
            align-items: flex-end;
            gap: 2px;
            height: 12px;
        }
        .iphone-signal i {
            display: block;
            width: 2px;
            border-radius: 2px;
            background: #17384e;
        }
        .iphone-signal i:nth-child(1) { height: 3px; opacity: 0.6; }
        .iphone-signal i:nth-child(2) { height: 5px; opacity: 0.72; }
        .iphone-signal i:nth-child(3) { height: 8px; opacity: 0.85; }
        .iphone-signal i:nth-child(4) { height: 11px; }
        .iphone-battery {
            width: 22px;
            height: 11px;
            border: 1.5px solid #17384e;
            border-radius: 3px;
            padding: 1px;
            position: relative;
        }
        .iphone-battery::after {
            content: '';
            position: absolute;
            right: -3px;
            top: 3px;
            width: 2px;
            height: 4px;
            border-radius: 2px;
            background: #17384e;
        }
        .iphone-battery span {
            display: block;
            width: 74%;
            height: 100%;
            border-radius: 2px;
            background: #2f855a;
        }
        .phone-preview-meta {
            font-size: 12px;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            color: #4b6270;
            text-align: center;
            margin: 0;
            font-weight: 800;
        }
        #live-preview-output {
            flex: 1;
            min-height: 250px;
            background: #ffffff;
            border-radius: 18px;
            border: 1px solid #dbe4eb;
            padding: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow:
                inset 0 1px 8px rgba(16, 42, 67, 0.06),
                0 6px 14px rgba(16, 42, 67, 0.06);
        }
        #live-preview-output canvas,
        #live-preview-output svg {
            max-width: 100%;
            height: auto;
        }
        #live-preview-empty {
            color: #64748b;
            font-size: 0.92rem;
            text-align: center;
            margin: 0;
        }
        .phone-preview-note {
            font-size: 12px;
            color: #64748b;
            text-align: center;
            margin: 0;
        }
        .preview-fake-wrap {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
        }
        .preview-fake-qr {
            width: 208px;
            aspect-ratio: 1 / 1;
            border-radius: 12px;
            background: #ffffff;
            border: 7px solid #0f172a;
            position: relative;
            overflow: hidden;
            box-shadow: 0 12px 22px rgba(16, 42, 67, 0.18);
        }
        .preview-fake-qr::before {
            content: '';
            position: absolute;
            inset: 14px;
            background:
                repeating-linear-gradient(0deg, rgba(15, 23, 42, 0.22) 0 6px, transparent 6px 12px),
                repeating-linear-gradient(90deg, rgba(15, 23, 42, 0.2) 0 6px, transparent 6px 12px);
        }
        .preview-fake-finder {
            position: absolute;
            width: 48px;
            height: 48px;
            border: 6px solid #0f172a;
            background: #ffffff;
            z-index: 1;
        }
        .preview-fake-finder::after {
            content: '';
            position: absolute;
            inset: 9px;
            background: #0f172a;
        }
        .preview-fake-finder.tl { left: 14px; top: 14px; }
        .preview-fake-finder.tr { right: 14px; top: 14px; }
        .preview-fake-finder.bl { left: 14px; bottom: 14px; }
        .preview-fake-label {
            margin: 0;
            font-size: 0.72rem;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            color: #5b7186;
            font-weight: 700;
            text-align: center;
        }
        @media (min-width: 992px) {
            #qr-gen .qr-gen-layout {
                position: relative;
                padding-right: 0;
            }
            #qr-gen .qr-gen-layout.builder-active {
                padding-right: 352px;
            }
            #qr-gen .qr-gen-layout.builder-active .qr-live-preview-col {
                position: fixed;
                top: 88px;
                right: 24px;
                width: 320px;
                max-width: calc(100vw - 48px);
                margin-top: 0;
                z-index: 30;
            }
            #qr-gen .qr-gen-layout.builder-active .qr-live-preview-col .phone-preview-panel {
                position: relative;
            }
        }
        @media (max-width: 576px) {
            .qr-type-card {
                aspect-ratio: auto;
                min-height: 132px;
            }
            .iphone-device {
                width: 100%;
                max-width: 290px;
            }
            .iphone-screen {
                min-height: 470px;
            }
        }
        .form-control, .form-select {
            border-radius: 12px;
            padding: 12px 16px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            border: 1px solid #e2e8f0;
        }
        .btn-primary {
            background: var(--primary-gradient);
            border: none;
            border-radius: 12px;
            padding: 14px;
            font-weight: 600;
            box-shadow: 0 4px 15px rgba(16, 42, 67, 0.25);
            transition: all 0.3s ease;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(16, 42, 67, 0.35);
        }
        .btn-success {
            background: var(--success-gradient);
            border: none;
            border-radius: 12px;
            padding: 14px;
            font-weight: 600;
        }
        #reader {
            width: 100%;
            max-width: 600px;
            margin: 20px auto;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        #logo-preview {
            max-width: 180px;
            max-height: 180px;
            margin: 20px auto;
            display: none;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .gradient-preview {
            width: 100%;
            height: 40px;
            border-radius: 8px;
            margin-top: 8px;
            border: 1px solid #e2e8f0;
        }
        small {
            color: #94a3b8;
        }
        .feature-icon {
            font-size: 1.05rem;
            margin-right: 6px;
        }
        .preset-badge {
            cursor: pointer;
            transition: transform 0.2s ease;
        }
        .preset-badge:hover {
            transform: scale(1.05);
        }
        .history-item {
            cursor: pointer;
            transition: all 0.2s ease;
        }
        .history-item:hover {
            background: #f1f5f9 !important;
        }
        .loading-spinner {
            display: none;
            width: 40px;
            height: 40px;
            border: 4px solid #f3f3f3;
            border-top: 4px solid var(--accent);
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin: 20px auto;
        }
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        .confetti {
            position: fixed;
            width: 10px;
            height: 10px;
            background: #f00;
            opacity: 0;
            z-index: 9999;
        }
        .toast-container {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
        }
        .tooltip-inner {
            max-width: 300px;
        }
        .batch-item {
            background: #f4f8f8;
            border-radius: 8px;
            padding: 12px;
            margin-bottom: 8px;
        }
        .qr-type-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(148px, 1fr));
            gap: 12px;
        }
        .qr-type-btn {
            transition: all 0.24s ease;
        }
        .qr-type-card {
            border: 1px solid rgba(16, 42, 67, 0.14);
            border-radius: 16px;
            aspect-ratio: 1 / 1;
            min-height: 148px;
            background: linear-gradient(160deg, #ffffff 0%, #f7fbfc 100%);
            padding: 14px 12px;
            text-align: left;
            display: flex;
            flex-direction: column;
            gap: 8px;
            box-shadow: 0 10px 20px rgba(16, 42, 67, 0.06);
        }
        .qr-type-card:hover {
            transform: translateY(-2px);
            border-color: rgba(24, 90, 98, 0.36);
            box-shadow: 0 14px 24px rgba(16, 42, 67, 0.12);
        }
        .qr-type-card .type-icon {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.14rem;
            color: #143949;
            background: linear-gradient(145deg, #e8f4f6 0%, #dff0f1 100%);
            border: 1px solid rgba(16, 42, 67, 0.12);
        }
        .qr-type-card .type-title {
            margin: 0;
            font-size: 0.95rem;
            font-weight: 700;
            color: #173f4c;
        }
        .qr-type-card .type-desc {
            margin: 0;
            font-size: 0.78rem;
            color: #5c7085;
            line-height: 1.35;
        }
        .qr-type-btn.active {
            background: linear-gradient(145deg, #12384a 0%, #195f66 100%) !important;
            color: white !important;
            border-color: transparent !important;
            box-shadow: 0 16px 24px rgba(16, 42, 67, 0.24);
        }
        .qr-type-btn.active .type-icon {
            color: #102a43;
            background: linear-gradient(145deg, #f4e7cf 0%, #f7dcb0 100%);
            border-color: rgba(176, 141, 87, 0.55);
        }
        .qr-type-btn.active .type-title,
        .qr-type-btn.active .type-desc {
            color: #ffffff;
        }
        .qr-type-selected-note {
            margin-top: 12px;
            padding: 10px 12px;
            border-radius: 12px;
            background: rgba(24, 90, 98, 0.08);
            border: 1px solid rgba(24, 90, 98, 0.2);
            color: #164754;
            font-size: 0.85rem;
            font-weight: 600;
        }
        #qr-builder-workspace:not(.d-none) {
            display: contents;
        }
        .advanced-option {
            border-left: 3px solid var(--accent);
            padding-left: 15px;
            margin-bottom: 20px;
        }
        .export-options {
            background: #f1f5f9;
            padding: 15px;
            border-radius: 12px;
            margin-top: 20px;
        }
        .progress {
            height: 6px;
            margin-top: 10px;
        }
        .shortcut-key {
            display: inline-block;
            padding: 2px 8px;
            background: #e2e8f0;
            border-radius: 4px;
            font-size: 12px;
            margin: 0 2px;
        }
        .accessibility-highlight:focus {
            outline: 3px solid var(--accent) !important;
            outline-offset: 2px;
        }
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
            background: linear-gradient(135deg, var(--gold), var(--gold-soft));
            color: #fff;
            font-weight: 800;
            box-shadow: 0 8px 20px rgba(176, 141, 87, 0.35);
        }
        .lux-nav-link {
            font-weight: 600;
            color: #173f4c;
        }
        @media (max-width: 991.98px) {
            .home-page-shell {
                margin-top: 14px;
                padding: 0 10px;
            }
            .dashboard-workspace {
                grid-template-columns: 1fr;
                gap: 12px;
                padding: 14px 12px 22px;
            }
            .dashboard-sidebar-card {
                position: static;
            }
            #modeTabs {
                flex-direction: row;
                overflow-x: auto;
                padding-top: 10px;
                padding-bottom: 2px;
            }
            #modeTabs .nav-item {
                width: auto;
                flex: 0 0 auto;
            }
            #modeTabs .nav-link {
                width: auto;
                white-space: nowrap;
                border-radius: 999px;
                padding: 8px 12px;
            }
            .dashboard-content .tab-pane {
                padding: 18px;
            }
        }
    </style>
    <link href="{{ asset('css/redesign.css') }}" rel="stylesheet">
</head>
<body class="redesign">
    @include('partials.navbar')
    <div class="home-page-shell">
        @php($user = auth()->user())

        @if (session('success'))
            <div class="alert alert-success mb-4">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger mb-4">
                {{ $errors->first() }}
            </div>
        @endif

        @if (!($databaseAvailable ?? true))
            <div class="alert alert-warning mb-4">
                Some data is temporarily unavailable because the database connection is down.
            </div>
        @endif

        <div class="main-card">
                    <div class="header-gradient">
                        <h1 class="mb-2"><i class="bi bi-qr-code-scan"></i> Multi Code Tool Pro v2</h1>
                    </div>

                    <div class="quick-start" id="quick-start-panel">
                        <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
                            <div>
                                <p class="mb-1 text-uppercase small fw-bold" style="letter-spacing: .08em; color: var(--accent);">Quick Start</p>
                                <p class="mb-0 text-muted">New here? Follow these steps to generate your first code.</p>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <span class="badge text-bg-light border">Plan: {{ $plan['label'] ?? 'Current' }}</span>
                                <button type="button" class="btn btn-sm btn-outline-secondary" id="quick-start-dismiss">Hide</button>
                            </div>
                        </div>
                        <div class="row g-2">
                            <div class="col-md-4">
                                <div class="quick-start-step">
                                    <strong>1. Choose Type</strong>
                                    Pick a type card first: URL, WiFi, Contact, WhatsApp, Phone, Location, App, SMS, Email, or Text.
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="quick-start-step">
                                    <strong>2. Customize Design</strong>
                                    Set colors, dots, corners, and add your logo for branding.
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="quick-start-step">
                                    <strong>3. Export and Save</strong>
                                    Generate, download in your format, and store it in My QR Codes.
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="dashboard-workspace">
                        <aside class="dashboard-sidebar">
                            <div class="dashboard-sidebar-card">
                                <p class="dashboard-sidebar-kicker">Navigation</p>
                                <h2 class="dashboard-sidebar-title">Workspace</h2>
                                <p class="dashboard-sidebar-copy">Switch between generation, analytics, account, and billing.</p>

                                <ul class="nav" id="modeTabs" role="tablist">
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link active" id="qr-gen-tab" data-bs-toggle="tab" data-bs-target="#qr-gen">
                                            <i class="bi bi-plus-square feature-icon"></i> Create QR Code
                                        </button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="analyze-tab" data-bs-toggle="tab" data-bs-target="#analyze">
                                            <i class="bi bi-graph-up-arrow feature-icon"></i> Analyze
                                        </button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="history-tab" data-bs-toggle="tab" data-bs-target="#history">
                                            <i class="bi bi-collection feature-icon"></i> My QR Codes
                                        </button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="my-account-tab" data-bs-toggle="tab" data-bs-target="#my-account">
                                            <i class="bi bi-person-circle feature-icon"></i> My Account
                                        </button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="dashboard-billing-tab" data-bs-toggle="tab" data-bs-target="#dashboard-billing">
                                            <i class="bi bi-receipt-cutoff feature-icon"></i> Billing
                                        </button>
                                    </li>
                                </ul>

                                <div class="dashboard-plan-summary">
                                    <small>Plan</small>
                                    <strong>{{ $plan['label'] ?? 'Current' }}</strong>
                                    <small class="mt-2">Total Saved</small>
                                    <strong>{{ (int) ($user?->total_saved_codes ?? 0) }}</strong>
                                </div>
                            </div>
                        </aside>

                        <div class="dashboard-content">
                            <div class="tab-content">
                        <!-- QR Generator Tab -->
                        <div class="tab-pane fade show active" id="qr-gen">
                            <div class="row g-4 qr-gen-layout">
                                <!-- QR Type Selection -->
                                <div class="col-12">
                                    <label class="form-label fw-semibold">Choose QR Type</label>
                                    <p class="text-muted mb-2">Select a card first, then complete the details below.</p>
                                    <div class="qr-type-grid mb-2">
                                        <button type="button" class="qr-type-btn qr-type-card" data-type="url">
                                            <span class="type-icon"><i class="bi bi-link-45deg"></i></span>
                                            <p class="type-title">Website URL</p>
                                            <p class="type-desc">Open site, store, booking, or landing pages.</p>
                                        </button>
                                        <button type="button" class="qr-type-btn qr-type-card" data-type="wifi">
                                            <span class="type-icon"><i class="bi bi-wifi"></i></span>
                                            <p class="type-title">WiFi Access</p>
                                            <p class="type-desc">Connect guests to WiFi instantly.</p>
                                        </button>
                                        <button type="button" class="qr-type-btn qr-type-card" data-type="vcard">
                                            <span class="type-icon"><i class="bi bi-person-vcard"></i></span>
                                            <p class="type-title">Contact Card</p>
                                            <p class="type-desc">Save phone, email, and company in one tap.</p>
                                        </button>
                                        <button type="button" class="qr-type-btn qr-type-card" data-type="whatsapp">
                                            <span class="type-icon"><i class="bi bi-whatsapp"></i></span>
                                            <p class="type-title">WhatsApp Chat</p>
                                            <p class="type-desc">Start support or sales chat fast.</p>
                                        </button>
                                        <button type="button" class="qr-type-btn qr-type-card" data-type="phone">
                                            <span class="type-icon"><i class="bi bi-telephone"></i></span>
                                            <p class="type-title">Phone Call</p>
                                            <p class="type-desc">Open dialer with your number ready.</p>
                                        </button>
                                        <button type="button" class="qr-type-btn qr-type-card" data-type="location">
                                            <span class="type-icon"><i class="bi bi-geo-alt"></i></span>
                                            <p class="type-title">Location</p>
                                            <p class="type-desc">Guide people to your shop or office.</p>
                                        </button>
                                        <button type="button" class="qr-type-btn qr-type-card" data-type="app">
                                            <span class="type-icon"><i class="bi bi-phone"></i></span>
                                            <p class="type-title">App Download</p>
                                            <p class="type-desc">Send users directly to your app link.</p>
                                        </button>
                                        <button type="button" class="qr-type-btn qr-type-card" data-type="sms">
                                            <span class="type-icon"><i class="bi bi-chat-text"></i></span>
                                            <p class="type-title">SMS Message</p>
                                            <p class="type-desc">Pre-fill SMS with number and message.</p>
                                        </button>
                                        <button type="button" class="qr-type-btn qr-type-card" data-type="email">
                                            <span class="type-icon"><i class="bi bi-envelope"></i></span>
                                            <p class="type-title">Email</p>
                                            <p class="type-desc">Open compose with subject and body.</p>
                                        </button>
                                        <button type="button" class="qr-type-btn qr-type-card" data-type="text">
                                            <span class="type-icon"><i class="bi bi-text-paragraph"></i></span>
                                            <p class="type-title">Plain Text</p>
                                            <p class="type-desc">Share notes, instructions, or codes.</p>
                                        </button>
                                    </div>
                                    <div class="qr-type-selected-note d-none" id="qr-type-selected-note"></div>
                                </div>

                                <div id="qr-builder-workspace" class="d-none">
                                <!-- Dynamic Content Fields -->
                                <div id="qr-content-fields">
                                    <!-- Default URL field -->
                                    <div class="col-12 qr-field d-none" data-type="url">
                                        <label class="form-label fw-semibold">Website URL</label>
                                        <input type="url" id="qr-url" class="form-control form-control-lg"
                                               placeholder="https://example.com">
                                    </div>
                                    <!-- WiFi fields (hidden by default) -->
                                    <div class="col-12 qr-field d-none" data-type="wifi">
                                        <div class="row g-3">
                                            <div class="col-md-6">
                                                <label class="form-label fw-semibold">SSID (Network Name)</label>
                                                <input type="text" id="wifi-ssid" class="form-control" placeholder="MyWiFi">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label fw-semibold">Password</label>
                                                <input type="password" id="wifi-password" class="form-control" placeholder="Password">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label fw-semibold">Encryption</label>
                                                <select id="wifi-encryption" class="form-select">
                                                    <option value="WPA">WPA/WPA2</option>
                                                    <option value="WEP">WEP</option>
                                                    <option value="nopass">None</option>
                                                </select>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label fw-semibold">Hidden Network</label>
                                                <select id="wifi-hidden" class="form-select">
                                                    <option value="false">No</option>
                                                    <option value="true">Yes</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- vCard fields (hidden by default) -->
                                    <div class="col-12 qr-field d-none" data-type="vcard">
                                        <div class="row g-3">
                                            <div class="col-md-6">
                                                <label class="form-label fw-semibold">First Name</label>
                                                <input type="text" id="vcard-firstname" class="form-control">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label fw-semibold">Last Name</label>
                                                <input type="text" id="vcard-lastname" class="form-control">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label fw-semibold">Phone</label>
                                                <input type="tel" id="vcard-phone" class="form-control">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label fw-semibold">Email</label>
                                                <input type="email" id="vcard-email" class="form-control">
                                            </div>
                                            <div class="col-12">
                                                <label class="form-label fw-semibold">Organization</label>
                                                <input type="text" id="vcard-org" class="form-control">
                                            </div>
                                            <div class="col-12">
                                                <label class="form-label fw-semibold">Website</label>
                                                <input type="url" id="vcard-website" class="form-control">
                                            </div>
                                        </div>
                                    </div>
                                    <!-- SMS fields (hidden by default) -->
                                    <div class="col-12 qr-field d-none" data-type="sms">
                                        <div class="row g-3">
                                            <div class="col-md-6">
                                                <label class="form-label fw-semibold">Phone Number</label>
                                                <input type="tel" id="sms-phone" class="form-control" placeholder="+1234567890">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label fw-semibold">Message</label>
                                                <textarea id="sms-message" class="form-control" rows="2" placeholder="Your message"></textarea>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- WhatsApp fields (hidden by default) -->
                                    <div class="col-12 qr-field d-none" data-type="whatsapp">
                                        <div class="row g-3">
                                            <div class="col-md-6">
                                                <label class="form-label fw-semibold">WhatsApp Number</label>
                                                <input type="tel" id="whatsapp-number" class="form-control" placeholder="+1234567890">
                                                <small class="text-muted">Add country code, example: +1 555 123 4567</small>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label fw-semibold">Prefilled Message (optional)</label>
                                                <textarea id="whatsapp-message" class="form-control" rows="2" placeholder="Hi, I need help with..."></textarea>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Phone call fields (hidden by default) -->
                                    <div class="col-12 qr-field d-none" data-type="phone">
                                        <label class="form-label fw-semibold">Phone Number</label>
                                        <input type="tel" id="phone-number" class="form-control form-control-lg" placeholder="+1234567890">
                                        <small class="text-muted">This opens the phone dialer directly.</small>
                                    </div>
                                    <!-- Location fields (hidden by default) -->
                                    <div class="col-12 qr-field d-none" data-type="location">
                                        <div class="row g-3">
                                            <div class="col-md-6">
                                                <label class="form-label fw-semibold">Google Maps URL</label>
                                                <input type="url" id="location-map-url" class="form-control" placeholder="https://maps.google.com/...">
                                                <small class="text-muted">Fastest option. Paste your map pin link.</small>
                                            </div>
                                            <div class="col-md-3">
                                                <label class="form-label fw-semibold">Latitude</label>
                                                <input type="text" id="location-lat" class="form-control" placeholder="25.2048">
                                            </div>
                                            <div class="col-md-3">
                                                <label class="form-label fw-semibold">Longitude</label>
                                                <input type="text" id="location-lng" class="form-control" placeholder="55.2708">
                                            </div>
                                            <div class="col-12">
                                                <label class="form-label fw-semibold">Place Label (optional)</label>
                                                <input type="text" id="location-label" class="form-control" placeholder="Main Branch">
                                            </div>
                                        </div>
                                    </div>
                                    <!-- App link fields (hidden by default) -->
                                    <div class="col-12 qr-field d-none" data-type="app">
                                        <div class="row g-3">
                                            <div class="col-md-8">
                                                <label class="form-label fw-semibold">App Link</label>
                                                <input type="url" id="app-url" class="form-control" placeholder="https://apps.apple.com/... or https://play.google.com/...">
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label fw-semibold">App Name (optional)</label>
                                                <input type="text" id="app-name" class="form-control" placeholder="MyApp">
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Email fields (hidden by default) -->
                                    <div class="col-12 qr-field d-none" data-type="email">
                                        <div class="row g-3">
                                            <div class="col-md-6">
                                                <label class="form-label fw-semibold">Email Address</label>
                                                <input type="email" id="email-to" class="form-control" placeholder="recipient@example.com">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label fw-semibold">Subject</label>
                                                <input type="text" id="email-subject" class="form-control" placeholder="Subject">
                                            </div>
                                            <div class="col-12">
                                                <label class="form-label fw-semibold">Body</label>
                                                <textarea id="email-body" class="form-control" rows="3" placeholder="Email body"></textarea>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Text field (hidden by default) -->
                                    <div class="col-12 qr-field d-none" data-type="text">
                                        <label class="form-label fw-semibold">Text Content</label>
                                        <textarea id="qr-text" class="form-control form-control-lg" 
                                                  rows="4" placeholder="Enter any text..."></textarea>
                                        <small class="text-muted">Max 4000 characters for best results</small>
                                    </div>
                                    <!-- Restaurant Menu fields (hidden by default) -->
                                    <div class="col-12 qr-field d-none" data-type="restaurant-menu">
                                        <div class="row g-3">
                                            <div class="col-md-6">
                                                <label class="form-label fw-semibold">Restaurant Name</label>
                                                <input type="text" id="menu-restaurant-name" class="form-control" placeholder="Sunset Grill">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label fw-semibold">Menu Subtitle</label>
                                                <input type="text" id="menu-subtitle" class="form-control" placeholder="Fresh Food • Family Style">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label fw-semibold">Menu URL (optional)</label>
                                                <input type="url" id="menu-url" class="form-control" placeholder="https://example.com/menu">
                                                <small class="text-muted">If added, scanner opens this page directly.</small>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label fw-semibold">Template</label>
                                                <select id="menu-template" class="form-select">
                                                    <option value="classic">Classic</option>
                                                    <option value="modern">Modern</option>
                                                    <option value="elegant">Elegant</option>
                                                    <option value="italian">Italian Bistro</option>
                                                    <option value="burger">Burger Bar</option>
                                                    <option value="cafe">Cafe</option>
                                                    <option value="sushi">Sushi House</option>
                                                    <option value="bbq">BBQ Grill</option>
                                                    <option value="vegan">Vegan Kitchen</option>
                                                    <option value="dessert">Dessert Studio</option>
                                                    <option value="seafood">Seafood House</option>
                                                    <option value="street-food">Street Food</option>
                                                </select>
                                            </div>
                                            <div class="col-12">
                                                <div class="d-flex justify-content-between align-items-center mb-2">
                                                    <label class="form-label fw-semibold mb-0">Menu Items Builder</label>
                                                    <div class="d-flex gap-2">
                                                        <button type="button" class="btn btn-sm btn-outline-primary" id="menu-add-item">
                                                            <i class="bi bi-plus-lg"></i> Add Item
                                                        </button>
                                                        <button type="button" class="btn btn-sm btn-outline-secondary" id="menu-fill-sample">
                                                            Use Template Items
                                                        </button>
                                                    </div>
                                                </div>
                                                <div class="menu-item-builder">
                                                    <div id="menu-item-list"></div>
                                                    <div id="menu-item-empty" class="menu-item-empty">No menu items yet. Add your first item.</div>
                                                </div>
                                                <small class="text-muted">Drag rows to reorder. Use move buttons for quick adjustments.</small>
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label fw-semibold">Contact</label>
                                                <input type="text" id="menu-contact" class="form-control" placeholder="+1 555 123 9999">
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label fw-semibold">Address / Note</label>
                                                <input type="text" id="menu-address" class="form-control" placeholder="Main St, Downtown">
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label fw-semibold">Opening Hours</label>
                                                <input type="text" id="menu-hours" class="form-control" placeholder="Daily 11:00 - 22:00">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label fw-semibold">Cover Image (upload)</label>
                                                <input type="file" id="menu-image-file" class="form-control" accept="image/*">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label fw-semibold">Cover Image URL</label>
                                                <input type="url" id="menu-image-url" class="form-control" placeholder="https://example.com/dish.jpg">
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label fw-semibold">Primary Color</label>
                                                <input type="color" id="menu-primary-color" class="form-control form-control-color w-100" value="#0f766e">
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label fw-semibold">Background Color</label>
                                                <input type="color" id="menu-bg-color" class="form-control form-control-color w-100" value="#fff8ef">
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label fw-semibold">Text Color</label>
                                                <input type="color" id="menu-text-color" class="form-control form-control-color w-100" value="#102a43">
                                            </div>
                                            <div class="col-12">
                                                <label class="form-label fw-semibold">Customer Actions</label>
                                                <div class="menu-actions-grid">
                                                    <div>
                                                        <label class="small text-muted">Order URL</label>
                                                        <input type="url" id="menu-action-order" class="form-control" placeholder="https://example.com/order">
                                                    </div>
                                                    <div>
                                                        <label class="small text-muted">WhatsApp</label>
                                                        <input type="text" id="menu-action-whatsapp" class="form-control" placeholder="+1 555 000 1111">
                                                    </div>
                                                    <div>
                                                        <label class="small text-muted">Instagram</label>
                                                        <input type="text" id="menu-action-instagram" class="form-control" placeholder="@myrestaurant">
                                                    </div>
                                                    <div>
                                                        <label class="small text-muted">Website</label>
                                                        <input type="url" id="menu-action-website" class="form-control" placeholder="https://myrestaurant.com">
                                                    </div>
                                                    <div>
                                                        <label class="small text-muted">Map URL</label>
                                                        <input type="url" id="menu-action-map" class="form-control" placeholder="https://maps.google.com/...">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <div class="form-check form-switch">
                                                    <input class="form-check-input" type="checkbox" role="switch" id="menu-hosted-page" checked>
                                                    <label class="form-check-label fw-semibold" for="menu-hosted-page">Use Hosted Menu Page</label>
                                                </div>
                                                <small class="text-muted d-block mt-1">When enabled, QR opens your hosted mobile menu page with actions and categories.</small>
                                                <div id="menu-hosted-url" class="menu-hosted-url mt-2">Hosted URL will appear here after details are filled.</div>
                                            </div>
                                            <div class="col-12">
                                                <label class="form-label fw-semibold">Quick Templates</label>
                                                <div class="d-flex flex-wrap gap-2">
                                                    <span class="badge menu-template-chip text-bg-light" data-menu-preset="classic">Classic</span>
                                                    <span class="badge menu-template-chip text-bg-light" data-menu-preset="modern">Modern</span>
                                                    <span class="badge menu-template-chip text-bg-light" data-menu-preset="elegant">Elegant</span>
                                                    <span class="badge menu-template-chip text-bg-light" data-menu-preset="italian">Italian</span>
                                                    <span class="badge menu-template-chip text-bg-light" data-menu-preset="burger">Burger</span>
                                                    <span class="badge menu-template-chip text-bg-light" data-menu-preset="cafe">Cafe</span>
                                                    <span class="badge menu-template-chip text-bg-light" data-menu-preset="sushi">Sushi</span>
                                                    <span class="badge menu-template-chip text-bg-light" data-menu-preset="bbq">BBQ</span>
                                                    <span class="badge menu-template-chip text-bg-light" data-menu-preset="vegan">Vegan</span>
                                                    <span class="badge menu-template-chip text-bg-light" data-menu-preset="dessert">Dessert</span>
                                                    <span class="badge menu-template-chip text-bg-light" data-menu-preset="seafood">Seafood</span>
                                                    <span class="badge menu-template-chip text-bg-light" data-menu-preset="street-food">Street Food</span>
                                                </div>
                                                <small class="text-muted d-block mt-1">Template applies color palette and starter menu when fields are empty.</small>
                                            </div>
                                            <div class="col-12">
                                                <label class="form-label fw-semibold">Template Library</label>
                                                <div class="menu-template-library" id="menu-template-library">
                                                    <button type="button" class="menu-template-card" data-menu-preset="classic">
                                                        <div class="menu-template-swatch" style="background:linear-gradient(140deg,#0f766e,#fff8ef)"></div>
                                                        <strong>Classic</strong><span>General Menu</span>
                                                    </button>
                                                    <button type="button" class="menu-template-card" data-menu-preset="modern">
                                                        <div class="menu-template-swatch" style="background:linear-gradient(140deg,#1d4ed8,#eff6ff)"></div>
                                                        <strong>Modern</strong><span>Contemporary</span>
                                                    </button>
                                                    <button type="button" class="menu-template-card" data-menu-preset="elegant">
                                                        <div class="menu-template-swatch" style="background:linear-gradient(140deg,#7c2d12,#fff7ed)"></div>
                                                        <strong>Elegant</strong><span>Fine Dining</span>
                                                    </button>
                                                    <button type="button" class="menu-template-card" data-menu-preset="italian">
                                                        <div class="menu-template-swatch" style="background:linear-gradient(140deg,#b91c1c,#fff6f5)"></div>
                                                        <strong>Italian</strong><span>Bistro</span>
                                                    </button>
                                                    <button type="button" class="menu-template-card" data-menu-preset="burger">
                                                        <div class="menu-template-swatch" style="background:linear-gradient(140deg,#92400e,#fff7ed)"></div>
                                                        <strong>Burger</strong><span>Fast Casual</span>
                                                    </button>
                                                    <button type="button" class="menu-template-card" data-menu-preset="cafe">
                                                        <div class="menu-template-swatch" style="background:linear-gradient(140deg,#6f4e37,#f8f4ef)"></div>
                                                        <strong>Cafe</strong><span>Brunch</span>
                                                    </button>
                                                    <button type="button" class="menu-template-card" data-menu-preset="sushi">
                                                        <div class="menu-template-swatch" style="background:linear-gradient(140deg,#0f766e,#f2fcfb)"></div>
                                                        <strong>Sushi</strong><span>Japanese</span>
                                                    </button>
                                                    <button type="button" class="menu-template-card" data-menu-preset="bbq">
                                                        <div class="menu-template-swatch" style="background:linear-gradient(140deg,#9a3412,#fff3e8)"></div>
                                                        <strong>BBQ</strong><span>Smoked Grill</span>
                                                    </button>
                                                    <button type="button" class="menu-template-card" data-menu-preset="vegan">
                                                        <div class="menu-template-swatch" style="background:linear-gradient(140deg,#166534,#f1fdf4)"></div>
                                                        <strong>Vegan</strong><span>Plant-Based</span>
                                                    </button>
                                                    <button type="button" class="menu-template-card" data-menu-preset="dessert">
                                                        <div class="menu-template-swatch" style="background:linear-gradient(140deg,#be185d,#fff1f7)"></div>
                                                        <strong>Dessert</strong><span>Sweet Bar</span>
                                                    </button>
                                                    <button type="button" class="menu-template-card" data-menu-preset="seafood">
                                                        <div class="menu-template-swatch" style="background:linear-gradient(140deg,#0e7490,#ecfeff)"></div>
                                                        <strong>Seafood</strong><span>Coastal</span>
                                                    </button>
                                                    <button type="button" class="menu-template-card" data-menu-preset="street-food">
                                                        <div class="menu-template-swatch" style="background:linear-gradient(140deg,#c2410c,#fff7ed)"></div>
                                                        <strong>Street Food</strong><span>Quick Bites</span>
                                                    </button>
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <div class="menu-template-preview" id="menu-template-preview">
                                                    <div class="menu-template-header" id="menu-template-header">
                                                        <h5 id="menu-preview-name">Restaurant Name</h5>
                                                        <p id="menu-preview-subtitle">Menu subtitle</p>
                                                    </div>
                                                    <img id="menu-preview-image" class="menu-template-image" alt="Menu Cover Preview">
                                                    <div class="menu-template-body" id="menu-template-body">
                                                        <ul class="menu-preview-list" id="menu-preview-list">
                                                            <li><span>Item name</span><strong>$0.00</strong></li>
                                                            <li><span>Item name</span><strong>$0.00</strong></li>
                                                        </ul>
                                                        <div class="menu-template-footer" id="menu-preview-footer">
                                                            Add contact and address
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12 qr-live-preview-col">
                                    <div class="phone-preview-panel" id="preview-panel">
                                        <div class="phone-preview-header">
                                            <p class="phone-preview-heading mb-0">iPhone Live Preview</p>
                                            <span class="phone-preview-caption">Real Device Frame</span>
                                        </div>
                                        <div class="iphone-device">
                                            <span class="iphone-side-btn volume-up" aria-hidden="true"></span>
                                            <span class="iphone-side-btn volume-down" aria-hidden="true"></span>
                                            <span class="iphone-side-btn action" aria-hidden="true"></span>
                                            <div class="iphone-bezel">
                                                <div class="iphone-screen">
                                                    <div class="iphone-dynamic-island" aria-hidden="true">
                                                        <span class="iphone-island-speaker"></span>
                                                        <span class="iphone-island-camera"></span>
                                                    </div>
                                                    <div class="iphone-status-row" aria-hidden="true">
                                                        <span>9:41</span>
                                                        <div class="iphone-status-right">
                                                            <span>5G</span>
                                                            <span class="iphone-signal"><i></i><i></i><i></i><i></i></span>
                                                            <span class="iphone-battery"><span></span></span>
                                                        </div>
                                                    </div>
                                                    <p class="phone-preview-meta" id="live-preview-meta">IPHONE PREVIEW • URL</p>
                                                <div id="live-preview-output">
                                                    <p id="live-preview-empty">Start typing to preview your QR here.</p>
                                                </div>
                                                <p class="phone-preview-note">Updates instantly before final generate.</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Styling Presets -->
                                <div class="col-12 advanced-option">
                                    <label class="form-label fw-semibold">Style Presets <i class="bi bi-info-circle" 
                                    data-bs-toggle="tooltip" title="Quickly apply beautiful color combinations"></i></label>
                                <div class="d-flex flex-wrap gap-2">
                                    <span class="badge bg-primary preset-badge" data-preset="default">Default</span>
                                        <span class="badge bg-gradient preset-badge" style="background:linear-gradient(135deg,#ff6b6b,#ee5a52)">Red</span>
                                        <span class="badge bg-gradient preset-badge" style="background:linear-gradient(135deg,#48dbfb,#0abde3)">Blue</span>
                                        <span class="badge bg-gradient preset-badge" style="background:linear-gradient(135deg,#1dd1a1,#10ac84)">Green</span>
                                        <span class="badge bg-gradient preset-badge" style="background:linear-gradient(135deg,#feca57,#ff9f43)">Orange</span>
                                        <span class="badge bg-gradient preset-badge" style="background:linear-gradient(135deg,#ff9ff3,#f368e0)">Pink</span>
                                        <span class="badge bg-gradient preset-badge" style="background:linear-gradient(135deg,#a29bfe,#6c5ce7)">Purple</span>
                                    <span class="badge bg-gradient preset-badge" style="background:linear-gradient(135deg,#00cec9,#00b894)">Turquoise</span>
                                    <span class="badge bg-light text-dark preset-badge">Minimal</span>
                                </div>
                                <small id="color-plan-note" class="text-muted d-block mt-2 d-none">Starter plan is black-only. Upgrade to Growth or Scale for colors.</small>
                            </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Data Dots Style</label>
                                    <select id="dot-style" class="form-select">
                                        <option value="square">Square</option>
                                        <option value="dots">Circle Dots</option>
                                        <option value="rounded">Rounded</option>
                                        <option value="extra-rounded" selected>Extra Rounded</option>
                                        <option value="classy">Classy</option>
                                        <option value="classy-rounded">Classy Rounded</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Corner Squares Style</label>
                                    <select id="corner-style" class="form-select">
                                        <option value="square" selected>Square</option>
                                        <option value="dot">Dot</option>
                                        <option value="extra-rounded">Extra Rounded</option>
                                    </select>
                                </div>

                                <div class="col-12">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="use-gradient" checked>
                                        <label class="form-check-label fw-semibold" for="use-gradient">
                                            Use Gradient for Data Dots (multi-color)
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Gradient Start</label>
                                    <input type="color" id="gradient-start" class="form-control form-control-color w-100" value="#102a43">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Gradient Middle</label>
                                    <input type="color" id="gradient-middle" class="form-control form-control-color w-100" value="#185a62">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Gradient End</label>
                                    <input type="color" id="gradient-end" class="form-control form-control-color w-100" value="#b08d57">
                                </div>
                                <div class="col-12">
                                    <div id="gradient-preview" class="gradient-preview"></div>
                                </div>

                                <div class="col-12">
                                    <label class="form-label fw-semibold">Corner Elements Color (separate)</label>
                                    <input type="color" id="corners-color" class="form-control form-control-color w-100" value="#4c1d95">
                                </div>

                                <div class="col-12">
                                    <label class="form-label fw-semibold">Logo</label>
                                    <div class="input-group">
                                        <input type="file" id="logo-file" class="form-control" accept="image/*">
                                        <button class="btn btn-outline-secondary" type="button" id="clear-logo">
                                            <i class="bi bi-x-circle"></i> Clear
                                        </button>
                                    </div>
                                    <small class="d-block mt-2">Transparent PNG recommended &bull; Max 2MB</small>
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-semibold">Or Logo URL</label>
                                    <input type="url" id="logo-url" class="form-control" placeholder="https://example.com/logo.png">
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-semibold">Logo Size: <span id="logo-size-value">30</span>%</label>
                                    <input type="range" class="form-range" id="logo-size" min="5" max="60" value="30" step="1">
                                    <small>Up to 60% â€“ keep below 50% for best scan reliability</small>
                                </div>
                                <div class="col-12 text-center">
                                    <img id="logo-preview" alt="Logo Preview">
                                </div>

                                <!-- Advanced Options -->
                                <div class="col-12 advanced-option">
                                    <label class="form-label fw-semibold">Advanced Options <i class="bi bi-gear"></i></label>
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label class="form-label">Error Correction</label>
                                            <select id="error-correction" class="form-select">
                                                <option value="L">Low (7%)</option>
                                                <option value="M">Medium (15%)</option>
                                                <option value="Q">Quartile (25%)</option>
                                                <option value="H" selected>High (30%)</option>
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Margin</label>
                                            <input type="range" class="form-range" id="margin-size" min="0" max="50" value="20">
                                            <small>Size: <span id="margin-value">20</span>px</small>
                                        </div>
                                        <div class="col-12">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" id="hide-bg-dots" checked>
                                                <label class="form-check-label">
                                                    Hide background dots behind logo
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                </div>
                            </div>

                            <div id="qr-builder-actions" class="d-none">
                                <div class="loading-spinner" id="qr-loading"></div>
                                <div class="d-grid gap-2 mt-4">
                                    <button class="btn btn-primary btn-lg" id="generate-qr">
                                        <i class="bi bi-magic"></i> Generate Advanced QR Code
                                    </button>
                                    <button class="btn btn-outline-secondary btn-lg d-none" id="analyze-qr">
                                        <i class="bi bi-search"></i> Analyze QR Code
                                    </button>
                                </div>

                                <!-- Export Options -->
                                <div class="export-options d-none" id="export-options">
                                    <h6 class="fw-semibold mb-3"><i class="bi bi-download"></i> Export Options</h6>
                                    <div class="d-flex flex-wrap gap-2">
                                        <button class="btn btn-success" id="download-qr-png">
                                            <i class="bi bi-filetype-png"></i> PNG
                                        </button>
                                        <button class="btn btn-outline-success" id="download-qr-svg">
                                            <i class="bi bi-filetype-svg"></i> SVG
                                        </button>
                                        <button class="btn btn-outline-success" id="download-qr-jpg">
                                            <i class="bi bi-filetype-jpg"></i> JPG
                                        </button>
                                        <button class="btn btn-outline-success" id="download-qr-pdf">
                                            <i class="bi bi-filetype-pdf"></i> PDF
                                        </button>
                                        <button class="btn btn-outline-primary" id="copy-qr-clipboard">
                                            <i class="bi bi-clipboard"></i> Copy Image
                                        </button>
                                        <button class="btn btn-outline-info" id="share-qr">
                                            <i class="bi bi-share"></i> Share
                                        </button>
                                        <button class="btn btn-outline-warning" id="save-preset">
                                            <i class="bi bi-bookmark"></i> Save Preset
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Analyze Tab -->
                        <div class="tab-pane fade" id="analyze">
                            <div class="row g-4">
                                <div class="col-12">
                                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                                        <div>
                                            <h5 class="mb-1">QR Usage Analytics</h5>
                                            <p class="text-muted mb-0">Details for every generated/scanned code in your history.</p>
                                        </div>
                                        <button type="button" class="btn btn-outline-primary btn-sm" id="analysis-refresh">
                                            <i class="bi bi-arrow-clockwise"></i> Refresh
                                        </button>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-lg-3">
                                    <div class="quick-start-step">
                                        <strong>Total Saved Codes</strong>
                                        <span id="analysis-total-codes">0</span>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-lg-3">
                                    <div class="quick-start-step">
                                        <strong>Total Scans</strong>
                                        <span id="analysis-total-scans">0</span>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-lg-3">
                                    <div class="quick-start-step">
                                        <strong>Unique Scans</strong>
                                        <span id="analysis-unique-scans">0</span>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-lg-3">
                                    <div class="quick-start-step">
                                        <strong>Last Activity</strong>
                                        <span id="analysis-last-activity">-</span>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-lg-3">
                                    <div class="quick-start-step">
                                        <strong>Active Codes</strong>
                                        <span id="analysis-active-codes">0</span>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-lg-3">
                                    <div class="quick-start-step">
                                        <strong>Archived Codes</strong>
                                        <span id="analysis-archived-codes">0</span>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-lg-3">
                                    <div class="quick-start-step">
                                        <strong>Average Payload</strong>
                                        <span id="analysis-average-size">0 chars</span>
                                    </div>
                                </div>
                                <div class="col-sm-6 col-lg-3">
                                    <div class="quick-start-step">
                                        <strong>Avg Scans / Code</strong>
                                        <span id="analysis-average-scans">0</span>
                                    </div>
                                </div>
                                <div class="col-lg-5">
                                    <div class="card h-100">
                                        <div class="card-body">
                                            <h6 class="fw-semibold mb-3">Usage By Type</h6>
                                            <div id="analysis-type-breakdown" class="small text-muted">No usage data yet.</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-7">
                                    <div class="card h-100">
                                        <div class="card-body">
                                            <h6 class="fw-semibold mb-3">Recommendations</h6>
                                            <ul class="mb-0" id="analysis-recommendations">
                                                <li>Generate a code to begin analytics.</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="card h-100">
                                        <div class="card-body">
                                            <h6 class="fw-semibold mb-3">Daily Trend (14 Days)</h6>
                                            <div id="analysis-daily-trend" class="small text-muted">No scan trend data yet.</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="card h-100">
                                        <div class="card-body">
                                            <h6 class="fw-semibold mb-3">Top Active QRs</h6>
                                            <div id="analysis-top-codes" class="small text-muted">No top code data yet.</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="card h-100">
                                        <div class="card-body">
                                            <h6 class="fw-semibold mb-3">Device Breakdown</h6>
                                            <div id="analysis-device-breakdown" class="small text-muted">No device data yet.</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="card h-100">
                                        <div class="card-body">
                                            <div class="d-flex justify-content-between align-items-center mb-3">
                                                <h6 class="fw-semibold mb-0">Location Summary</h6>
                                                <button type="button" class="btn btn-sm btn-outline-secondary" id="analysis-export-csv">
                                                    <i class="bi bi-filetype-csv"></i> Export CSV
                                                </button>
                                            </div>
                                            <div id="analysis-location-breakdown" class="small text-muted">No location data yet.</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="card">
                                        <div class="card-body">
                                            <h6 class="fw-semibold mb-3">Detailed Activity</h6>
                                            <div id="analysis-detail-list" class="list-group"></div>
                                            <p id="analysis-empty" class="text-muted mb-0">No code activity to analyze yet.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Barcode Generator Tab -->
                        <div class="tab-pane fade" id="barcode-gen">
                            <div class="row g-4">
                                <div class="col-12">
                                    <label class="form-label fw-semibold">Data</label>
                                    <input type="text" id="barcode-text" class="form-control form-control-lg" 
                                           placeholder="123456789012" required>
                                    <div class="invalid-feedback" id="barcode-error"></div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Format</label>
                                    <select id="barcode-format" class="form-select">
                                        <option value="CODE128" selected>CODE128 (most flexible)</option>
                                        <option value="EAN13">EAN-13</option>
                                        <option value="EAN8">EAN-8</option>
                                        <option value="UPC">UPC-A</option>
                                        <option value="CODE39">CODE39</option>
                                        <option value="ITF14">ITF-14</option>
                                        <option value="MSI">MSI</option>
                                        <option value="pharmacode">Pharmacode</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Size</label>
                                    <div class="row g-2">
                                        <div class="col-6">
                                            <label class="small">Width</label>
                                            <input type="range" class="form-range" id="barcode-width" min="1" max="5" step="0.5" value="3">
                                            <small><span id="width-value">3</span>px</small>
                                        </div>
                                        <div class="col-6">
                                            <label class="small">Height</label>
                                            <input type="range" class="form-range" id="barcode-height" min="20" max="200" value="120">
                                            <small><span id="height-value">120</span>px</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="show-text" checked>
                                        <label class="form-check-label">
                                            Display value text
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Color</label>
                                    <input type="color" id="barcode-color" class="form-control form-control-color w-100" value="#1e293b">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Background</label>
                                    <input type="color" id="barcode-bg" class="form-control form-control-color w-100" value="#ffffff">
                                </div>
                            </div>
                            
                            <div class="loading-spinner" id="barcode-loading"></div>
                            <button class="btn btn-primary btn-lg w-100 mt-4" id="generate-barcode">
                                <i class="bi bi-upc-scan"></i> Generate Barcode
                            </button>
                            
                            <div class="export-options d-none" id="barcode-export">
                                <h6 class="fw-semibold mb-3"><i class="bi bi-download"></i> Export</h6>
                                <div class="d-flex flex-wrap gap-2">
                                    <button class="btn btn-success" id="download-barcode-png">
                                        <i class="bi bi-filetype-png"></i> PNG
                                    </button>
                                    <button class="btn btn-outline-success" id="download-barcode-svg">
                                        <i class="bi bi-filetype-svg"></i> SVG
                                    </button>
                                    <button class="btn btn-outline-primary" id="copy-barcode-clipboard">
                                        <i class="bi bi-clipboard"></i> Copy
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Scanner Tab -->
                        <div class="tab-pane fade" id="scanner">
                            <div class="row g-4">
                                <div class="col-12">
                                    <div class="alert alert-info">
                                        <i class="bi bi-info-circle"></i> Point your camera at any QR code or barcode to scan instantly. 
                                        Supports both front and rear cameras.
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Scan Type</label>
                                    <select id="scan-type" class="form-select">
                                        <option value="both">Both QR & Barcodes</option>
                                        <option value="qr">QR Codes Only</option>
                                        <option value="barcode">Barcodes Only</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Camera</label>
                                    <select id="camera-select" class="form-select">
                                        <option value="auto">Auto-select</option>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="text-center my-4">
                                <button class="btn btn-primary btn-lg" id="start-scan">
                                    <i class="bi bi-camera"></i> Start Scanner
                                </button>
                                <button class="btn btn-danger btn-lg d-none" id="stop-scan">
                                    <i class="bi bi-stop-circle"></i> Stop Scanner
                                </button>
                                <button class="btn btn-outline-secondary btn-lg" id="upload-scan">
                                    <i class="bi bi-upload"></i> Upload Image
                                </button>
                            </div>
                            
                            <div id="reader"></div>
                            <div id="scan-progress" class="progress d-none">
                                <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar"></div>
                            </div>
                            
                            <div id="scan-result" class="mt-4 p-4 bg-light rounded-3">
                                <h5 class="fw-bold mb-3"><i class="bi bi-search"></i> Scan Results</h5>
                                <div id="result-content"></div>
                                <div id="result-actions" class="mt-3 d-none">
                                    <button class="btn btn-sm btn-outline-primary" id="copy-result">
                                        <i class="bi bi-clipboard"></i> Copy
                                    </button>
                                    <button class="btn btn-sm btn-outline-success" id="save-result">
                                        <i class="bi bi-save"></i> Save to History
                                    </button>
                                    <button class="btn btn-sm btn-outline-info" id="analyze-result">
                                        <i class="bi bi-graph-up"></i> Analyze
                                    </button>
                                </div>
                            </div>
                            
                            <div class="mt-4">
                                <h6 class="fw-semibold">Scan History</h6>
                                <div id="scan-history" class="list-group">
                                    <!-- Scan history will be populated here -->
                                </div>
                            </div>
                        </div>

                        <!-- Batch Generator Tab -->
                        <div class="tab-pane fade" id="batch">
                            <div class="row g-4">
                                <div class="col-12">
                                    <div class="alert alert-warning">
                                        <i class="bi bi-lightbulb"></i> Generate multiple QR codes at once. Upload a CSV file or enter data manually.
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Input Method</label>
                                    <select id="batch-method" class="form-select">
                                        <option value="manual">Manual Entry</option>
                                        <option value="csv">CSV Upload</option>
                                        <option value="text">Text List</option>
                                    </select>
                                </div>
                                
                                <div class="col-12 batch-section" id="batch-manual">
                                    <label class="form-label fw-semibold">Add Items</label>
                                    <div class="input-group mb-3">
                                        <input type="text" id="batch-item-input" class="form-control" 
                                               placeholder="Enter URL, text, or data">
                                        <button class="btn btn-primary" id="add-batch-item">
                                            <i class="bi bi-plus-circle"></i> Add
                                        </button>
                                    </div>
                                    <div id="batch-items-list">
                                        <!-- Batch items will be added here -->
                                    </div>
                                </div>
                                
                                <div class="col-12 batch-section d-none" id="batch-csv">
                                    <label class="form-label fw-semibold">Upload CSV File</label>
                                    <input type="file" id="csv-file" class="form-control" accept=".csv">
                                    <small class="text-muted">CSV format: first column contains data, optional second column for filenames</small>
                                    <div class="mt-3" id="csv-preview"></div>
                                </div>
                                
                                <div class="col-12 batch-section d-none" id="batch-text">
                                    <label class="form-label fw-semibold">Enter List (one per line)</label>
                                    <textarea id="batch-text-input" class="form-control" rows="6" 
                                              placeholder="https://example.com/page1
https://example.com/page2
Product ID: 001
Product ID: 002"></textarea>
                                </div>
                                
                                <div class="col-12">
                                    <label class="form-label fw-semibold">Output Settings</label>
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label class="form-label">File Format</label>
                                            <select id="batch-format" class="form-select">
                                                <option value="png">PNG</option>
                                                <option value="svg">SVG</option>
                                                <option value="pdf">PDF (Multi-page)</option>
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Naming</label>
                                            <select id="batch-naming" class="form-select">
                                                <option value="auto">Auto (data-based)</option>
                                                <option value="sequential">Sequential (1,2,3...)</option>
                                                <option value="custom">Custom Prefix</option>
                                            </select>
                                        </div>
                                        <div class="col-12 d-none" id="custom-prefix-container">
                                            <input type="text" id="custom-prefix" class="form-control" placeholder="qrcode_">
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="col-12">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="batch-apply-style" checked>
                                        <label class="form-check-label">
                                            Apply current styling to all codes
                                        </label>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="loading-spinner" id="batch-loading"></div>
                            <div class="d-grid gap-2 mt-4">
                                <button class="btn btn-primary btn-lg" id="generate-batch">
                                    <i class="bi bi-gear"></i> Generate Batch
                                </button>
                                <button class="btn btn-success btn-lg d-none" id="download-batch">
                                    <i class="bi bi-download"></i> Download All as ZIP
                                </button>
                            </div>
                            
                            <div class="mt-4" id="batch-preview">
                                <!-- Batch preview will be shown here -->
                            </div>
                        </div>

                        <!-- History Tab -->
                        <div class="tab-pane fade" id="history">
                            <div class="row g-4">
                                <div class="col-12">
                                    <div class="alert alert-info">
                                        <i class="bi bi-database"></i> All generated and scanned codes are synced with your account history.
                                        Use filters to find exactly what you need.
                                    </div>
                                </div>
                                
                                <div class="col-md-3">
                                    <label class="form-label fw-semibold">Filter by Type</label>
                                    <select id="history-filter" class="form-select">
                                        <option value="all">All</option>
                                        <option value="qr">QR</option>
                                        <option value="barcode">Barcode</option>
                                        <option value="scanned">Scanned</option>
                                        <option value="url">URL QR</option>
                                        <option value="wifi">WiFi QR</option>
                                        <option value="vcard">Contact QR</option>
                                        <option value="whatsapp">WhatsApp QR</option>
                                        <option value="phone">Phone QR</option>
                                        <option value="location">Location QR</option>
                                        <option value="app">App Link QR</option>
                                        <option value="sms">SMS QR</option>
                                        <option value="email">Email QR</option>
                                        <option value="text">Text QR</option>
                                    </select>
                                </div>
                                
                                <div class="col-md-3">
                                    <label class="form-label fw-semibold">Status</label>
                                    <select id="history-status-filter" class="form-select">
                                        <option value="all">All</option>
                                        <option value="active">Active</option>
                                        <option value="archived">Archived</option>
                                    </select>
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label fw-semibold">Date From</label>
                                    <input type="date" id="history-date-from" class="form-control">
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label fw-semibold">Date To</label>
                                    <input type="date" id="history-date-to" class="form-control">
                                </div>
                                
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Search</label>
                                    <input type="text" id="history-search" class="form-control" placeholder="Name or content...">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Sort by</label>
                                    <select id="history-sort" class="form-select">
                                        <option value="newest">Newest First</option>
                                        <option value="oldest">Oldest First</option>
                                        <option value="name">Name</option>
                                        <option value="type">Type</option>
                                        <option value="scans">Most Scanned</option>
                                    </select>
                                </div>
                                
                                <div class="col-12">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <h5 class="mb-0">My QR Codes <span id="history-count" class="badge bg-primary">0</span></h5>
                                        <div class="d-flex gap-2 flex-wrap justify-content-end">
                                            <button class="btn btn-sm btn-outline-danger" id="clear-history">
                                                <i class="bi bi-trash"></i> Clear All
                                            </button>
                                            <button class="btn btn-sm btn-outline-primary" id="export-history">
                                                <i class="bi bi-download"></i> Export JSON
                                            </button>
                                            <button class="btn btn-sm btn-outline-secondary" id="export-history-csv">
                                                <i class="bi bi-filetype-csv"></i> Export CSV
                                            </button>
                                        </div>
                                    </div>

                                    <div class="border rounded-3 p-2 mb-3 d-flex flex-wrap gap-2 align-items-center" id="history-bulk-actions">
                                        <button type="button" class="btn btn-sm btn-outline-dark" id="history-select-all">
                                            <i class="bi bi-check2-square"></i> Select Visible
                                        </button>
                                        <button type="button" class="btn btn-sm btn-outline-danger" id="history-delete-selected">
                                            <i class="bi bi-trash"></i> Delete Selected
                                        </button>
                                        <button type="button" class="btn btn-sm btn-outline-warning" id="history-archive-selected">
                                            <i class="bi bi-archive"></i> Archive Selected
                                        </button>
                                        <button type="button" class="btn btn-sm btn-outline-success" id="history-unarchive-selected">
                                            <i class="bi bi-arrow-counterclockwise"></i> Unarchive Selected
                                        </button>
                                        <button type="button" class="btn btn-sm btn-outline-primary" id="history-export-selected">
                                            <i class="bi bi-download"></i> Export Selected
                                        </button>
                                        <small class="text-muted ms-auto">Selected: <span id="history-selected-count">0</span></small>
                                    </div>
                                    
                                    <div id="history-list" class="list-group">
                                        <!-- History items will be populated here -->
                                    </div>
                                    
                                    <div class="text-center mt-4" id="empty-history">
                                        <i class="bi bi-clock-history" style="font-size: 3rem; color: #cbd5e1;"></i>
                                        <p class="mt-2 text-muted">No saved codes yet. Generate one in Create QR Code.</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="tab-pane fade" id="my-account">
                            <div class="row g-4">
                                <div class="col-lg-7">
                                    <div class="card">
                                        <div class="card-body">
                                            <h5 class="fw-semibold mb-3">Personal Information</h5>
                                            <form method="POST" action="{{ route('account.profile.update') }}">
                                                @csrf
                                                <div class="row g-3">
                                                    <div class="col-md-6">
                                                        <label class="form-label fw-semibold">Full Name</label>
                                                        <input type="text" name="name" class="form-control" value="{{ old('name', $user?->name) }}" required>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label fw-semibold">Email</label>
                                                        <input type="email" name="email" class="form-control" value="{{ old('email', $user?->email) }}" required>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label fw-semibold">Phone</label>
                                                        <input type="text" name="phone" class="form-control" value="{{ old('phone', $user?->phone) }}">
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label fw-semibold">Job Title</label>
                                                        <input type="text" name="job_title" class="form-control" value="{{ old('job_title', $user?->job_title) }}">
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label fw-semibold">Country</label>
                                                        <input type="text" name="country" class="form-control" value="{{ old('country', $user?->country) }}">
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label fw-semibold">City</label>
                                                        <input type="text" name="city" class="form-control" value="{{ old('city', $user?->city) }}">
                                                    </div>
                                                    <div class="col-12">
                                                        <label class="form-label fw-semibold">Address</label>
                                                        <input type="text" name="address_line" class="form-control" value="{{ old('address_line', $user?->address_line) }}">
                                                    </div>
                                                </div>
                                                <button type="submit" class="btn btn-primary mt-3">Save Account Info</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-5">
                                    <div class="card mb-4">
                                        <div class="card-body">
                                            <h6 class="fw-semibold mb-3">Account Summary</h6>
                                            <p class="mb-2"><strong>Current Plan:</strong> {{ $plan['label'] ?? 'Current' }}</p>
                                            <p class="mb-2"><strong>Total Saved Codes:</strong> {{ (int) ($user?->total_saved_codes ?? 0) }}</p>
                                            <p class="mb-0"><strong>Plan Access:</strong> {{ $plan['feature_access'] ?? 'N/A' }}</p>
                                        </div>
                                    </div>
                                    <div class="card">
                                        <div class="card-body">
                                            <h6 class="fw-semibold mb-3">Change Password</h6>
                                            <form method="POST" action="{{ route('account.password.update') }}">
                                                @csrf
                                                <div class="mb-3">
                                                    <label class="form-label fw-semibold">Current Password</label>
                                                    <input type="password" name="current_password" class="form-control" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label fw-semibold">New Password</label>
                                                    <input type="password" name="password" class="form-control" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label fw-semibold">Confirm New Password</label>
                                                    <input type="password" name="password_confirmation" class="form-control" required>
                                                </div>
                                                <button type="submit" class="btn btn-outline-primary">Update Password</button>
                                            </form>
                                        </div>
                                    </div>
                                    <div class="card mt-4">
                                        <div class="card-body">
                                            <h6 class="fw-semibold mb-3">Security Preferences</h6>
                                            <form method="POST" action="{{ route('account.security.update') }}">
                                                @csrf
                                                <div class="form-check mb-2">
                                                    <input class="form-check-input" type="checkbox" id="security_login_alerts" name="security_login_alerts" value="1" @checked(old('security_login_alerts', $user?->security_login_alerts ?? true))>
                                                    <label class="form-check-label" for="security_login_alerts">Email me on every new login</label>
                                                </div>
                                                <div class="form-check mb-3">
                                                    <input class="form-check-input" type="checkbox" id="security_new_device_alerts" name="security_new_device_alerts" value="1" @checked(old('security_new_device_alerts', $user?->security_new_device_alerts ?? true))>
                                                    <label class="form-check-label" for="security_new_device_alerts">Alert when login is from a new device</label>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label fw-semibold">Auto Logout Timeout</label>
                                                    <select class="form-select" name="security_auto_logout_minutes">
                                                        <option value="0" @selected((int) old('security_auto_logout_minutes', $user?->security_auto_logout_minutes ?? 0) === 0)>Never</option>
                                                        <option value="15" @selected((int) old('security_auto_logout_minutes', $user?->security_auto_logout_minutes ?? 0) === 15)>15 minutes</option>
                                                        <option value="30" @selected((int) old('security_auto_logout_minutes', $user?->security_auto_logout_minutes ?? 0) === 30)>30 minutes</option>
                                                        <option value="60" @selected((int) old('security_auto_logout_minutes', $user?->security_auto_logout_minutes ?? 0) === 60)>1 hour</option>
                                                        <option value="120" @selected((int) old('security_auto_logout_minutes', $user?->security_auto_logout_minutes ?? 0) === 120)>2 hours</option>
                                                    </select>
                                                </div>
                                                <button type="submit" class="btn btn-outline-dark">Save Security Settings</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="tab-pane fade" id="dashboard-billing">
                            <div class="row g-4">
                                <div class="col-lg-7">
                                    <div class="card">
                                        <div class="card-body">
                                            <h5 class="fw-semibold mb-3">Billing Profile</h5>
                                            <form method="POST" action="{{ route('billing.profile.update') }}">
                                                @csrf
                                                <div class="row g-3">
                                                    <div class="col-md-6">
                                                        <label class="form-label fw-semibold">Billing Type</label>
                                                        <select id="billing-type" name="billing_type" class="form-select">
                                                            <option value="personal" @selected(old('billing_type', $user?->billing_type ?? 'personal') === 'personal')>Personal</option>
                                                            <option value="company" @selected(old('billing_type', $user?->billing_type) === 'company')>Company</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label fw-semibold">Billing Email</label>
                                                        <input type="email" name="billing_email" class="form-control" value="{{ old('billing_email', $user?->billing_email ?? $user?->email) }}">
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label fw-semibold">Full Name</label>
                                                        <input type="text" name="billing_full_name" class="form-control" value="{{ old('billing_full_name', $user?->billing_full_name ?? $user?->name) }}">
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label fw-semibold">Phone</label>
                                                        <input type="text" name="billing_phone" class="form-control" value="{{ old('billing_phone', $user?->billing_phone ?? $user?->phone) }}">
                                                    </div>
                                                    <div class="col-md-6 billing-company-field">
                                                        <label class="form-label fw-semibold">Company Name</label>
                                                        <input type="text" name="billing_company_name" class="form-control" value="{{ old('billing_company_name', $user?->billing_company_name) }}">
                                                    </div>
                                                    <div class="col-md-6 billing-company-field">
                                                        <label class="form-label fw-semibold">Tax ID</label>
                                                        <input type="text" name="billing_tax_id" class="form-control" value="{{ old('billing_tax_id', $user?->billing_tax_id) }}">
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label fw-semibold">Country</label>
                                                        <input type="text" name="billing_country" class="form-control" value="{{ old('billing_country', $user?->billing_country) }}">
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label fw-semibold">City</label>
                                                        <input type="text" name="billing_city" class="form-control" value="{{ old('billing_city', $user?->billing_city) }}">
                                                    </div>
                                                    <div class="col-md-8">
                                                        <label class="form-label fw-semibold">Billing Address</label>
                                                        <input type="text" name="billing_address" class="form-control" value="{{ old('billing_address', $user?->billing_address) }}">
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label class="form-label fw-semibold">Postal Code</label>
                                                        <input type="text" name="billing_postal_code" class="form-control" value="{{ old('billing_postal_code', $user?->billing_postal_code) }}">
                                                    </div>
                                                </div>
                                                <button type="submit" class="btn btn-primary mt-3">Save Billing Info</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-5">
                                    <div class="card mb-3">
                                        <div class="card-body">
                                            <h6 class="fw-semibold mb-3">Plan and Payments</h6>
                                            <p class="mb-1"><strong>Current Plan:</strong> {{ $plan['label'] ?? 'Current' }}</p>
                                            <p class="mb-2"><strong>Monthly:</strong> {{ $plan['monthly_amount_label'] ?? '-' }}</p>
                                            <p class="text-muted small mb-3">For request creation, receipt uploads, and full tracking, open billing manager.</p>
                                            <a href="{{ route('billing.index') }}" class="btn btn-outline-primary w-100">Open Billing Manager</a>
                                        </div>
                                    </div>
                                    <div class="card">
                                        <div class="card-body">
                                            <h6 class="fw-semibold mb-3">Recent Billing Requests</h6>
                                            @php($requestRows = $billingRequests ?? collect())
                                            @if ($requestRows->isEmpty())
                                                <p class="text-muted mb-0">No billing requests yet.</p>
                                            @else
                                                <div class="list-group list-group-flush">
                                                    @foreach ($requestRows as $requestItem)
                                                        <div class="list-group-item px-0">
                                                            <div class="d-flex justify-content-between align-items-center">
                                                                <div>
                                                                    <div class="fw-semibold small">{{ strtoupper($requestItem->reference) }}</div>
                                                                    <div class="small text-muted">
                                                                        {{ \App\Support\PlanCatalog::details($requestItem->current_plan)['label'] }}
                                                                        →
                                                                        {{ \App\Support\PlanCatalog::details($requestItem->target_plan)['label'] }}
                                                                    </div>
                                                                </div>
                                                                <span class="badge text-bg-light text-uppercase">{{ str_replace('_', ' ', $requestItem->status) }}</span>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div id="output-container" class="d-none mx-auto">
                        <div id="output"></div>
                        <div class="mt-3" id="output-info"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Toast Container -->
    <div class="toast-container"></div>

    <!-- Modal for QR Analysis -->
    <div class="modal fade" id="analysisModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-graph-up"></i> QR Code Analysis</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div id="analysis-content"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal for Settings -->
    <div class="modal fade" id="settingsModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-gear"></i> Settings</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Maximum History Items</label>
                        <input type="range" class="form-range" id="max-history" min="10" max="500" value="100">
                        <small>Keep <span id="max-history-value">100</span> items in history</small>
                    </div>
                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="auto-save" checked>
                            <label class="form-check-label">
                                Auto-save to history
                            </label>
                        </div>
                    </div>
                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="enable-shortcuts" checked>
                            <label class="form-check-label">
                                Enable keyboard shortcuts
                            </label>
                        </div>
                    </div>
                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="enable-sounds">
                            <label class="form-check-label">
                                Enable sound effects
                            </label>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Default Export Format</label>
                        <select id="default-format" class="form-select">
                            <option value="png">PNG</option>
                            <option value="svg">SVG</option>
                            <option value="jpg">JPG</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Save</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Main application object
        const MultiCodeTool = {
            // State
            qrCode: null,
            livePreviewQrCode: null,
            livePreviewTimer: null,
            scanner: null,
            currentLogoImage: null,
            currentMenuImage: null,
            menuPosterDataUrl: null,
            menuItems: [],
            menuDraggedIndex: null,
            menuPublicToken: '',
            activeQrType: '',
            history: [],
            selectedHistoryIds: new Set(),
            visibleHistoryIds: [],
            autoLogoutMinutes: {{ (int) ($user?->security_auto_logout_minutes ?? 0) }},
            autoLogoutTimer: null,
            plan: @json($plan),
            settings: {
                maxHistory: 100,
                autoSave: true,
                enableShortcuts: true,
                enableSounds: false,
                defaultFormat: 'png'
            },
            undoStack: [],
            redoStack: [],
            currentBatch: [],
            
            // Initialize
            init() {
                this.loadSettings();
                this.loadHistory().then(() => {
                    this.updateHistoryDisplay();
                    this.updateAnalyticsDisplay();
                });
                this.setupQuickStart();
                this.applyPlanRestrictions();
                this.setupEventListeners();
                this.setupTooltips();
                this.setupAccessibility();
                this.setupPWA();
                this.updateGradientPreview();
                this.setupQRTypeButtons();
                this.applyPendingQuickQrDraft();
                this.setupMenuBuilder();
                this.applyMenuTemplatePreset('classic');
                this.updateMenuTemplatePreview();
                this.detectCameras();
                this.renderLivePreview();
                this.setupBillingTypeVisibility();
                this.setupAutoLogout();
                
                // Set initial tab
                this.activateTabFromHash();
                window.addEventListener('hashchange', () => this.activateTabFromHash());
                
                console.log('Multi Code Tool Pro v2 initialized');
            },

            setupQuickStart() {
                const panel = document.getElementById('quick-start-panel');
                const dismissBtn = document.getElementById('quick-start-dismiss');
                if (!panel || !dismissBtn) {
                    return;
                }

                const dismissed = localStorage.getItem('multicode_quickstart_dismissed') === '1';
                const existingHistoryRaw = localStorage.getItem('multicode_history');
                let existingHistory = [];
                if (existingHistoryRaw) {
                    try {
                        existingHistory = JSON.parse(existingHistoryRaw);
                    } catch (_error) {
                        existingHistory = [];
                    }
                }
                const hasHistory = Array.isArray(existingHistory) && existingHistory.length > 0;

                if (dismissed || hasHistory) {
                    panel.classList.add('d-none');
                    return;
                }

                dismissBtn.addEventListener('click', () => {
                    localStorage.setItem('multicode_quickstart_dismissed', '1');
                    panel.classList.add('d-none');
                });
            },

            applyPendingQuickQrDraft() {
                let rawDraft = null;

                try {
                    rawDraft = sessionStorage.getItem('multicode_pending_quick_qr');
                } catch (_error) {
                    return;
                }

                if (!rawDraft) {
                    return;
                }

                let draft = null;

                try {
                    draft = JSON.parse(rawDraft);
                } catch (_error) {
                    sessionStorage.removeItem('multicode_pending_quick_qr');
                    return;
                }

                const supportedTypes = {
                    url: 'qr-url',
                    text: 'qr-text',
                    email: 'email-to',
                    sms: 'sms-phone',
                };

                const type = draft?.type;
                const value = String(draft?.value ?? '').trim();
                const fieldId = supportedTypes[type];

                if (!type || !value || !fieldId) {
                    sessionStorage.removeItem('multicode_pending_quick_qr');
                    return;
                }

                const typeButton = document.querySelector(`.qr-type-btn[data-type="${type}"]`);
                const field = document.getElementById(fieldId);

                if (!typeButton || !field) {
                    sessionStorage.removeItem('multicode_pending_quick_qr');
                    return;
                }

                this.switchQRType(typeButton);
                field.value = value;
                this.queueLivePreviewRender();

                sessionStorage.removeItem('multicode_pending_quick_qr');
                this.showToast(`${draft.label || 'QR'} draft loaded from landing preview`, 'success');
            },

            setupBillingTypeVisibility() {
                const typeSelect = document.getElementById('billing-type');
                if (!typeSelect) {
                    return;
                }

                const updateVisibility = () => {
                    const isCompany = typeSelect.value === 'company';
                    document.querySelectorAll('.billing-company-field').forEach((field) => {
                        field.classList.toggle('d-none', !isCompany);
                    });
                };

                updateVisibility();
                typeSelect.addEventListener('change', updateVisibility);
            },

            setupAutoLogout() {
                const minutes = Number(this.autoLogoutMinutes || 0);
                if (!Number.isFinite(minutes) || minutes <= 0) {
                    return;
                }

                const logoutForm = document.querySelector('form[action="{{ route('logout') }}"]');
                const timeoutMs = minutes * 60 * 1000;

                const resetTimer = () => {
                    if (this.autoLogoutTimer) {
                        window.clearTimeout(this.autoLogoutTimer);
                    }

                    this.autoLogoutTimer = window.setTimeout(() => {
                        this.showToast('Session timeout reached. Signing out...', 'warning');
                        window.setTimeout(() => {
                            if (logoutForm) {
                                logoutForm.submit();
                                return;
                            }
                            window.location.href = '{{ route('login') }}';
                        }, 900);
                    }, timeoutMs);
                };

                ['mousemove', 'keydown', 'click', 'scroll', 'touchstart'].forEach((eventName) => {
                    document.addEventListener(eventName, resetTimer);
                });

                resetTimer();
            },

            activateTabFromHash() {
                const hash = (window.location.hash || '').replace('#', '').trim();
                const target = hash
                    ? document.querySelector(`[data-bs-target="#${hash}"]`)
                    : null;

                if (target) {
                    bootstrap.Tab.getOrCreateInstance(target).show();
                    return;
                }

                const defaultTarget = document.querySelector('[data-bs-target="#qr-gen"]');
                if (defaultTarget) {
                    bootstrap.Tab.getOrCreateInstance(defaultTarget).show();
                }
            },
            
            // Load settings from localStorage
            loadSettings() {
                const saved = localStorage.getItem('multicode_settings');
                if (saved) {
                    this.settings = { ...this.settings, ...JSON.parse(saved) };
                }
                document.getElementById('max-history').value = this.settings.maxHistory;
                document.getElementById('max-history-value').textContent = this.settings.maxHistory;
                document.getElementById('auto-save').checked = this.settings.autoSave;
                document.getElementById('enable-shortcuts').checked = this.settings.enableShortcuts;
                document.getElementById('enable-sounds').checked = this.settings.enableSounds;
                document.getElementById('default-format').value = this.settings.defaultFormat;
            },
            
            // Save settings to localStorage
            saveSettings() {
                localStorage.setItem('multicode_settings', JSON.stringify(this.settings));
            },
            
            getCsrfToken() {
                const token = document.querySelector('meta[name="csrf-token"]');
                return token ? token.getAttribute('content') : '';
            },

            normalizeHistoryItem(item) {
                const dataValue = typeof item?.data === 'string' ? item.data : '';
                const typeValue = typeof item?.type === 'string' ? item.type : 'qr';

                return {
                    id: item.id || `${Date.now()}-${Math.random().toString(36).slice(2, 10)}`,
                    serverId: item.serverId || null,
                    type: typeValue,
                    data: dataValue,
                    name: item.name || `${typeValue.toUpperCase()} Record`,
                    timestamp: item.timestamp || new Date().toISOString(),
                    settings: item.settings || null,
                    isArchived: Boolean(item.isArchived),
                    scanCount: Number.isFinite(Number(item.scanCount)) ? Number(item.scanCount) : 0,
                    uniqueScanCount: Number.isFinite(Number(item.uniqueScanCount)) ? Number(item.uniqueScanCount) : 0,
                    lastScannedAt: item.lastScannedAt || null,
                    publicToken: item.publicToken || null,
                };
            },

            mapServerHistoryRow(row) {
                const settings = row.settings || {};

                return this.normalizeHistoryItem({
                    id: `server-${row.id}`,
                    serverId: row.id,
                    type: row.type || 'qr',
                    data: row.content || '',
                    name: settings.name || `${(row.type || 'qr').toUpperCase()} Record`,
                    timestamp: row.created_at || new Date().toISOString(),
                    settings: settings,
                    isArchived: Boolean(row.is_archived),
                    scanCount: Number(row.scan_count || 0),
                    uniqueScanCount: Number(row.unique_scan_count || 0),
                    lastScannedAt: row.last_scanned_at || null,
                    publicToken: row.public_token || settings?.menu?.publicToken || null
                });
            },

            getHistoryCategory(item) {
                const baseType = String(item?.type || '').toLowerCase();
                if (baseType === 'qr') {
                    const qrType = String(item?.settings?.qrType || '').toLowerCase();
                    return qrType || 'qr';
                }

                return baseType || 'unknown';
            },

            async updateAnalyticsDisplay() {
                const totalEl = document.getElementById('analysis-total-codes');
                const totalScansEl = document.getElementById('analysis-total-scans');
                const uniqueScansEl = document.getElementById('analysis-unique-scans');
                const avgSizeEl = document.getElementById('analysis-average-size');
                const avgScansEl = document.getElementById('analysis-average-scans');
                const activeCodesEl = document.getElementById('analysis-active-codes');
                const archivedCodesEl = document.getElementById('analysis-archived-codes');
                const lastEl = document.getElementById('analysis-last-activity');
                const typeEl = document.getElementById('analysis-type-breakdown');
                const recommendationsEl = document.getElementById('analysis-recommendations');
                const detailList = document.getElementById('analysis-detail-list');
                const emptyEl = document.getElementById('analysis-empty');
                const trendEl = document.getElementById('analysis-daily-trend');
                const topEl = document.getElementById('analysis-top-codes');
                const deviceEl = document.getElementById('analysis-device-breakdown');
                const locationEl = document.getElementById('analysis-location-breakdown');

                if (!totalEl || !totalScansEl || !uniqueScansEl || !avgSizeEl || !lastEl || !typeEl || !recommendationsEl || !detailList || !emptyEl || !trendEl || !topEl || !deviceEl || !locationEl || !avgScansEl || !activeCodesEl || !archivedCodesEl) {
                    return;
                }

                const records = [...this.history].sort((a, b) => new Date(b.timestamp) - new Date(a.timestamp));
                const total = records.length;
                const totalChars = records.reduce((sum, item) => sum + (item.data || '').length, 0);
                const averageChars = total ? Math.round(totalChars / total) : 0;
                const lastTimestamp = records[0]?.timestamp ? new Date(records[0].timestamp).toLocaleString() : '-';

                totalEl.textContent = total.toString();
                avgSizeEl.textContent = `${averageChars} chars`;
                lastEl.textContent = lastTimestamp;
                totalScansEl.textContent = records.reduce((sum, item) => sum + Number(item.scanCount || 0), 0).toString();
                uniqueScansEl.textContent = records.reduce((sum, item) => sum + Number(item.uniqueScanCount || 0), 0).toString();
                avgScansEl.textContent = total > 0
                    ? (records.reduce((sum, item) => sum + Number(item.scanCount || 0), 0) / total).toFixed(1)
                    : '0';
                activeCodesEl.textContent = records.filter((item) => !item.isArchived).length.toString();
                archivedCodesEl.textContent = records.filter((item) => item.isArchived).length.toString();

                const categoryCounts = {};
                records.forEach((item) => {
                    const category = this.getHistoryCategory(item);
                    categoryCounts[category] = (categoryCounts[category] || 0) + 1;
                });
                const categoryRows = Object.entries(categoryCounts).sort((a, b) => b[1] - a[1]);
                typeEl.innerHTML = categoryRows.length > 0
                    ? categoryRows.map(([category, count]) => {
                        const percentage = Math.round((count / total) * 100);
                        return `
                            <div class="mb-2">
                                <div class="d-flex justify-content-between">
                                    <span class="text-uppercase">${category}</span>
                                    <strong>${count}</strong>
                                </div>
                                <div class="progress">
                                    <div class="progress-bar" role="progressbar" style="width: ${percentage}%">${percentage}%</div>
                                </div>
                            </div>
                        `;
                    }).join('')
                    : 'No usage data yet.';

                let analyticsPayload = null;
                try {
                    analyticsPayload = await this.apiRequest('/qr-analytics');
                } catch (_error) {
                    analyticsPayload = null;
                }

                const serverTotals = analyticsPayload?.totals || null;
                if (serverTotals) {
                    totalScansEl.textContent = String(serverTotals.total_scans ?? 0);
                    uniqueScansEl.textContent = String(serverTotals.unique_scans ?? 0);
                    avgScansEl.textContent = String(serverTotals.average_scans_per_code ?? 0);
                    activeCodesEl.textContent = String(serverTotals.active_codes ?? 0);
                    archivedCodesEl.textContent = String(serverTotals.archived_codes ?? 0);
                    if (serverTotals.last_activity) {
                        lastEl.textContent = new Date(serverTotals.last_activity).toLocaleString();
                    }
                }

                const trendRows = analyticsPayload?.daily_trend || [];
                trendEl.innerHTML = trendRows.length > 0
                    ? trendRows.map((row) => `
                        <div class="mb-2">
                            <div class="d-flex justify-content-between small">
                                <span>${row.label || row.date}</span>
                                <strong>${row.count}</strong>
                            </div>
                            <div class="progress">
                                <div class="progress-bar bg-info" style="width: ${Math.min(100, Number(row.count || 0) * 10)}%"></div>
                            </div>
                        </div>
                    `).join('')
                    : '<span class="text-muted">No scan trend data yet.</span>';

                const topRows = analyticsPayload?.top_codes || [];
                topEl.innerHTML = topRows.length > 0
                    ? topRows.map((row) => `
                        <div class="d-flex justify-content-between align-items-center border-bottom py-2">
                            <div>
                                <div class="fw-semibold">${row.name || 'Untitled'}</div>
                                <small class="text-muted text-uppercase">${row.type || 'qr'}</small>
                            </div>
                            <div class="text-end">
                                <div class="fw-semibold">${row.scan_count || 0} scans</div>
                                <small class="text-muted">${row.unique_scan_count || 0} unique</small>
                            </div>
                        </div>
                    `).join('')
                    : '<span class="text-muted">No top code data yet.</span>';

                const deviceRows = analyticsPayload?.device_breakdown || [];
                deviceEl.innerHTML = deviceRows.length > 0
                    ? deviceRows.map((row) => `
                        <div class="d-flex justify-content-between py-1 border-bottom">
                            <span class="text-uppercase">${row.device || 'unknown'}</span>
                            <strong>${row.count || 0}</strong>
                        </div>
                    `).join('')
                    : '<span class="text-muted">No device data yet.</span>';

                const locationRows = analyticsPayload?.location_breakdown || [];
                locationEl.innerHTML = locationRows.length > 0
                    ? locationRows.map((row) => `
                        <div class="d-flex justify-content-between py-1 border-bottom">
                            <span>${row.country || 'Unknown'}</span>
                            <strong>${row.count || 0}</strong>
                        </div>
                    `).join('')
                    : '<span class="text-muted">No location data yet.</span>';

                const recommendations = [];
                const veryLongPayloads = records.filter((item) => (item.data || '').length > 300).length;
                if (veryLongPayloads > 0) {
                    recommendations.push(`You have ${veryLongPayloads} long payloads. Consider shorter URLs for faster scanning.`);
                }
                const nonHttpsLinks = records.filter((item) => {
                    const category = this.getHistoryCategory(item);
                    return category === 'url' && String(item.data || '').startsWith('http://');
                }).length;
                if (nonHttpsLinks > 0) {
                    recommendations.push(`${nonHttpsLinks} URL QR codes use non-HTTPS links. HTTPS is recommended.`);
                }
                if ((serverTotals?.archived_codes || 0) > 0) {
                    recommendations.push(`You have ${serverTotals.archived_codes} archived codes. Unarchive top performers when needed.`);
                }
                if (recommendations.length === 0) {
                    recommendations.push('Your current QR usage looks healthy. Keep tracking from this Analyze tab.');
                }
                recommendationsEl.innerHTML = recommendations.map((item) => `<li>${item}</li>`).join('');

                const maxRows = 15;
                detailList.innerHTML = records.slice(0, maxRows).map((item) => {
                    const category = this.getHistoryCategory(item);
                    const preview = (item.data || '').replace(/</g, '&lt;').replace(/>/g, '&gt;');
                    const compactPreview = preview.length > 120 ? `${preview.slice(0, 120)}...` : preview;
                    return `
                        <div class="list-group-item">
                            <div class="d-flex justify-content-between align-items-start gap-3">
                                <div>
                                    <div class="fw-semibold">${item.name || 'Untitled Code'} ${item.isArchived ? '<span class="badge bg-secondary ms-1">ARCHIVED</span>' : ''}</div>
                                    <div class="small text-muted">${new Date(item.timestamp).toLocaleString()} | ${category.toUpperCase()} | ${(item.data || '').length} chars | ${item.scanCount || 0} scans</div>
                                    <div class="small mt-1">${compactPreview || '-'}</div>
                                </div>
                                <button type="button" class="btn btn-sm btn-outline-info analyze-history-item" data-id="${item.id}">
                                    Analyze
                                </button>
                            </div>
                        </div>
                    `;
                }).join('');

                if (!total) {
                    detailList.innerHTML = '';
                    emptyEl.classList.remove('d-none');
                    return;
                }

                emptyEl.classList.add('d-none');
            },

            async apiRequest(url, options = {}) {
                const headers = {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    ...options.headers
                };

                const response = await fetch(url, { ...options, headers });
                let payload = null;

                try {
                    payload = await response.json();
                } catch (_error) {
                    payload = null;
                }

                if (!response.ok) {
                    const message = payload?.message || `Request failed (${response.status})`;
                    throw new Error(message);
                }

                return payload;
            },

            canUseFeature(feature) {
                const planKey = (this.plan?.key || 'gold').toLowerCase();
                const matrix = {
                    gold: {
                        qr: true,
                        barcode: false,
                        scanner: false,
                        batch: false
                    },
                    bronze: {
                        qr: true,
                        barcode: true,
                        scanner: false,
                        batch: false
                    },
                    platinum: {
                        qr: true,
                        barcode: true,
                        scanner: true,
                        batch: true
                    }
                };

                return Boolean(matrix[planKey]?.[feature]);
            },

            disableTab(tabId, paneId, reason) {
                const tab = document.getElementById(tabId);
                const pane = document.querySelector(paneId);
                if (!tab) return;

                tab.classList.add('disabled');
                tab.setAttribute('aria-disabled', 'true');
                tab.setAttribute('tabindex', '-1');
                tab.setAttribute('title', reason);

                if (pane) {
                    pane.classList.add('d-none');
                }
            },

            applyPlanRestrictions() {
                const planLabel = this.plan?.label || 'Current';
                const notAvailable = `${planLabel} plan: upgrade to access this feature.`;

                if (!this.canUseFeature('barcode')) {
                    this.disableTab('barcode-gen-tab', '#barcode-gen', notAvailable);
                }

                if (!this.canUseFeature('scanner')) {
                    this.disableTab('scanner-tab', '#scanner', notAvailable);
                }

                if (!this.canUseFeature('batch')) {
                    this.disableTab('batch-tab', '#batch', notAvailable);
                }

                this.applyColorRestrictions();
            },

            applyColorRestrictions() {
                const isGold = (this.plan?.key || 'gold').toLowerCase() === 'gold';
                if (!isGold) {
                    return;
                }

                const colorInputIds = ['gradient-start', 'gradient-middle', 'gradient-end', 'corners-color'];
                colorInputIds.forEach((id) => {
                    const input = document.getElementById(id);
                    if (!input) return;
                    input.value = '#000000';
                    input.setAttribute('disabled', 'disabled');
                });

                const gradientToggle = document.getElementById('use-gradient');
                if (gradientToggle) {
                    gradientToggle.checked = false;
                    gradientToggle.setAttribute('disabled', 'disabled');
                }

                document.querySelectorAll('.preset-badge').forEach((badge) => {
                    badge.style.pointerEvents = 'none';
                    badge.style.opacity = '0.45';
                });

                const colorNote = document.getElementById('color-plan-note');
                if (colorNote) {
                    colorNote.classList.remove('d-none');
                }

                this.updateGradientPreview();
            },

            // Load history from API (fallback to localStorage)
            async loadHistory() {
                try {
                    const planMax = Number.isInteger(this.plan?.max_history_fetch)
                        ? this.plan.max_history_fetch
                        : 100;
                    const payload = await this.apiRequest(`/qr-history?limit=${planMax}`);
                    const rows = Array.isArray(payload?.data) ? payload.data : [];
                    this.history = rows.map((row) => this.mapServerHistoryRow(row));
                    this.selectedHistoryIds.clear();
                    this.saveHistory();
                    return;
                } catch (error) {
                    console.warn('Failed to load server history, using local cache:', error.message);
                }

                const saved = localStorage.getItem('multicode_history');
                if (saved) {
                    try {
                        const parsed = JSON.parse(saved);
                        this.history = Array.isArray(parsed)
                            ? parsed.map((item) => this.normalizeHistoryItem(item))
                            : [];
                    } catch (_error) {
                        this.history = [];
                    }
                }
                this.selectedHistoryIds.clear();
            },
            
            // Save history to localStorage
            saveHistory() {
                localStorage.setItem('multicode_history', JSON.stringify(this.history));
            },

            async saveHistoryToServer(item) {
                const payload = {
                    type: item.type,
                    content: item.data,
                    settings: {
                        name: item.name || null,
                        ...(item.settings || {})
                    }
                };

                try {
                    const response = await this.apiRequest('/save-qr', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': this.getCsrfToken()
                        },
                        body: JSON.stringify(payload)
                    });

                    if (response?.id) {
                        return response.id;
                    }
                } catch (error) {
                    throw error;
                }

                throw new Error('Could not save this item.');
            },
            
            // Add item to history
            async addToHistory(item) {
                const normalized = this.normalizeHistoryItem({
                    ...item,
                    timestamp: new Date().toISOString()
                });

                try {
                    const serverId = await this.saveHistoryToServer(normalized);
                    normalized.serverId = serverId;
                    normalized.id = `server-${serverId}`;

                    const exists = this.history.some((entry) => Number(entry.serverId) === Number(serverId));
                    if (!exists) {
                        this.history.unshift(normalized);
                        this.saveHistory();
                        this.updateHistoryDisplay();
                        this.updateAnalyticsDisplay();
                    }

                    this.showToast('Added to history', 'success');
                } catch (error) {
                    console.warn('Failed to save history to server:', error.message);
                    this.showToast(error.message, 'warning');
                }
            },
            
            // Update history display
            updateHistoryDisplay() {
                const historyList = document.getElementById('history-list');
                const emptyHistory = document.getElementById('empty-history');
                const historyCount = document.getElementById('history-count');
                const filterField = document.getElementById('history-filter');
                const statusField = document.getElementById('history-status-filter');
                const dateFromField = document.getElementById('history-date-from');
                const dateToField = document.getElementById('history-date-to');
                const sortField = document.getElementById('history-sort');
                const searchField = document.getElementById('history-search');
                const selectedCount = document.getElementById('history-selected-count');
                if (!historyList || !emptyHistory || !historyCount || !filterField || !statusField || !dateFromField || !dateToField || !sortField || !searchField || !selectedCount) {
                    return;
                }
                
                if (this.history.length === 0) {
                    historyList.innerHTML = '';
                    emptyHistory.classList.remove('d-none');
                    historyCount.textContent = '0';
                    this.selectedHistoryIds.clear();
                    selectedCount.textContent = '0';
                    return;
                }
                
                historyCount.textContent = this.history.length.toString();
                
                // Filter and sort
                const filter = filterField.value;
                const status = statusField.value;
                const dateFrom = dateFromField.value;
                const dateTo = dateToField.value;
                const sort = sortField.value;
                const search = searchField.value.trim().toLowerCase();
                
                let filtered = [...this.history];
                if (filter !== 'all') {
                    filtered = filtered.filter((item) => {
                        const baseType = String(item.type || '').toLowerCase();
                        const category = this.getHistoryCategory(item);

                        if (filter === 'qr') {
                            return baseType === 'qr';
                        }

                        if (['barcode', 'scanned'].includes(filter)) {
                            return baseType === filter;
                        }

                        return category === filter;
                    });
                }

                if (status !== 'all') {
                    filtered = filtered.filter((item) => {
                        if (status === 'archived') return Boolean(item.isArchived);
                        return !item.isArchived;
                    });
                }

                if (dateFrom) {
                    const from = new Date(`${dateFrom}T00:00:00`);
                    filtered = filtered.filter((item) => new Date(item.timestamp) >= from);
                }
                if (dateTo) {
                    const to = new Date(`${dateTo}T23:59:59`);
                    filtered = filtered.filter((item) => new Date(item.timestamp) <= to);
                }

                if (search) {
                    filtered = filtered.filter((item) => {
                        const name = String(item.name || '').toLowerCase();
                        const data = String(item.data || '').toLowerCase();
                        return name.includes(search) || data.includes(search);
                    });
                }
                
                // Sort
                filtered.sort((a, b) => {
                    switch(sort) {
                        case 'oldest':
                            return new Date(a.timestamp) - new Date(b.timestamp);
                        case 'name':
                            return (a.name || '').localeCompare(b.name || '');
                        case 'type':
                            return a.type.localeCompare(b.type);
                        case 'scans':
                            return Number(b.scanCount || 0) - Number(a.scanCount || 0);
                        default: // newest
                            return new Date(b.timestamp) - new Date(a.timestamp);
                    }
                });

                this.visibleHistoryIds = filtered.map((item) => String(item.id));
                this.selectedHistoryIds = new Set(
                    [...this.selectedHistoryIds].filter((id) => this.history.some((item) => String(item.id) === String(id)))
                );

                if (filtered.length === 0) {
                    historyList.innerHTML = '';
                    emptyHistory.classList.remove('d-none');
                    selectedCount.textContent = this.selectedHistoryIds.size.toString();
                    return;
                }
                
                // Render
                emptyHistory.classList.add('d-none');
                historyList.innerHTML = filtered.map(item => `
                    <div class="list-group-item history-item" data-id="${item.id}">
                        <div class="d-flex justify-content-between align-items-start gap-2">
                            <div class="d-flex gap-2">
                                <input type="checkbox" class="form-check-input history-select-item mt-1" data-id="${item.id}" ${this.selectedHistoryIds.has(String(item.id)) ? 'checked' : ''}>
                                <div>
                                    <h6 class="mb-1">
                                        <i class="bi ${item.type === 'qr' ? 'bi-qr-code' : 'bi-upc-scan'}"></i>
                                        ${item.name || item.data.substring(0, 50)}${item.data.length > 50 ? '...' : ''}
                                    </h6>
                                    <small class="text-muted d-block">
                                        ${new Date(item.timestamp).toLocaleString()} &bull; 
                                        ${this.getHistoryCategory(item).toUpperCase()}
                                        ${item.isArchived ? '&bull; ARCHIVED' : ''}
                                    </small>
                                    <small class="text-muted d-block">Scans: ${item.scanCount || 0} • Unique: ${item.uniqueScanCount || 0}</small>
                                </div>
                            </div>
                            <div>
                                <div class="btn-group btn-group-sm">
                                <button class="btn btn-outline-primary view-history" title="View">
                                    <i class="bi bi-eye"></i>
                                </button>
                                <button class="btn btn-outline-success download-history" title="Download">
                                    <i class="bi bi-download"></i>
                                </button>
                                <button class="btn btn-outline-info duplicate-history" title="Duplicate">
                                    <i class="bi bi-files"></i>
                                </button>
                                <button class="btn btn-outline-warning archive-history" title="${item.isArchived ? 'Unarchive' : 'Archive'}">
                                    <i class="bi ${item.isArchived ? 'bi-box-arrow-up' : 'bi-archive'}"></i>
                                </button>
                                <button class="btn btn-outline-danger delete-history" title="Delete">
                                    <i class="bi bi-trash"></i>
                                </button>
                                </div>
                            </div>
                        </div>
                    </div>
                `).join('');
                selectedCount.textContent = this.selectedHistoryIds.size.toString();
            },
            
            // Setup event listeners
            setupEventListeners() {
                // Logo handling
                document.getElementById('logo-file').addEventListener('change', (e) => {
                    this.handleLogoUpload(e);
                });
                
                document.getElementById('clear-logo').addEventListener('click', () => {
                    this.clearLogo();
                });
                
                document.getElementById('logo-url').addEventListener('input', (e) => {
                    this.handleLogoURL(e);
                });

                // Restaurant menu image handling
                document.getElementById('menu-image-file').addEventListener('change', (e) => {
                    this.handleMenuImageUpload(e);
                });

                document.getElementById('menu-image-url').addEventListener('input', (e) => {
                    this.handleMenuImageURL(e);
                });

                // Restaurant menu template chips
                document.querySelectorAll('.menu-template-chip').forEach((chip) => {
                    chip.addEventListener('click', (e) => {
                        this.applyMenuTemplatePreset(e.currentTarget.getAttribute('data-menu-preset'));
                    });
                });
                document.querySelectorAll('.menu-template-card').forEach((card) => {
                    card.addEventListener('click', (e) => {
                        this.applyMenuTemplatePreset(e.currentTarget.getAttribute('data-menu-preset'));
                    });
                });
                document.getElementById('menu-template').addEventListener('change', (e) => {
                    this.applyMenuTemplatePreset(e.target.value);
                });
                document.getElementById('menu-hosted-page').addEventListener('change', () => {
                    this.menuPublicToken = '';
                    this.updateMenuTemplatePreview();
                    this.queueLivePreviewRender();
                });
                
                // Logo size slider
                document.getElementById('logo-size').addEventListener('input', (e) => {
                    document.getElementById('logo-size-value').textContent = e.target.value;
                    this.queueLivePreviewRender();
                });
                
                // Gradient preview
                ['gradient-start', 'gradient-middle', 'gradient-end'].forEach(id => {
                    document.getElementById(id).addEventListener('input', () => {
                        this.updateGradientPreview();
                    });
                });
                
                // Margin slider
                document.getElementById('margin-size').addEventListener('input', (e) => {
                    document.getElementById('margin-value').textContent = e.target.value;
                    this.queueLivePreviewRender();
                });
                
                // Barcode sliders
                document.getElementById('barcode-width').addEventListener('input', (e) => {
                    document.getElementById('width-value').textContent = e.target.value;
                });
                
                document.getElementById('barcode-height').addEventListener('input', (e) => {
                    document.getElementById('height-value').textContent = e.target.value;
                });
                
                // Preset badges
                document.querySelectorAll('.preset-badge').forEach(badge => {
                    badge.addEventListener('click', (e) => {
                        this.applyPreset(e.target);
                    });
                });
                
                // QR Type buttons
                document.querySelectorAll('.qr-type-btn').forEach(btn => {
                    btn.addEventListener('click', (e) => {
                        e.preventDefault();
                        this.switchQRType(e.currentTarget);
                    });
                });
                
                // Generate QR
                document.getElementById('generate-qr').addEventListener('click', () => {
                    this.generateQR();
                });
                
                // Generate Barcode
                document.getElementById('generate-barcode').addEventListener('click', () => {
                    this.generateBarcode();
                });
                
                // Scanner
                document.getElementById('start-scan').addEventListener('click', () => {
                    this.startScanner();
                });
                
                document.getElementById('stop-scan').addEventListener('click', () => {
                    this.stopScanner();
                });
                
                document.getElementById('upload-scan').addEventListener('click', () => {
                    this.uploadImageToScan();
                });
                
                // Batch
                document.getElementById('add-batch-item').addEventListener('click', () => {
                    this.addBatchItem();
                });
                
                document.getElementById('batch-method').addEventListener('change', (e) => {
                    this.switchBatchMethod(e.target.value);
                });
                
                document.getElementById('generate-batch').addEventListener('click', () => {
                    this.generateBatch();
                });
                
                document.getElementById('batch-naming').addEventListener('change', (e) => {
                    this.toggleCustomPrefix(e.target.value);
                });
                
                // CSV upload
                document.getElementById('csv-file').addEventListener('change', (e) => {
                    this.handleCSVUpload(e);
                });
                
                // History
                document.getElementById('clear-history').addEventListener('click', () => {
                    this.clearHistory();
                });
                
                document.getElementById('export-history').addEventListener('click', () => {
                    this.exportHistory();
                });
                document.getElementById('export-history-csv').addEventListener('click', () => {
                    this.exportHistoryCsv();
                });
                
                document.getElementById('history-filter').addEventListener('change', () => {
                    this.updateHistoryDisplay();
                });
                document.getElementById('history-status-filter').addEventListener('change', () => {
                    this.updateHistoryDisplay();
                });
                document.getElementById('history-date-from').addEventListener('change', () => {
                    this.updateHistoryDisplay();
                });
                document.getElementById('history-date-to').addEventListener('change', () => {
                    this.updateHistoryDisplay();
                });
                
                document.getElementById('history-sort').addEventListener('change', () => {
                    this.updateHistoryDisplay();
                });

                document.getElementById('history-search').addEventListener('input', () => {
                    this.updateHistoryDisplay();
                });

                document.getElementById('history-list').addEventListener('click', (e) => {
                    this.handleHistoryListClick(e);
                });
                document.getElementById('history-list').addEventListener('change', (e) => {
                    if (!e.target.classList.contains('history-select-item')) return;
                    this.handleHistorySelectionChange(e.target);
                });
                document.getElementById('history-select-all').addEventListener('click', () => {
                    this.toggleSelectVisibleHistory();
                });
                document.getElementById('history-delete-selected').addEventListener('click', () => {
                    this.bulkDeleteSelectedHistory();
                });
                document.getElementById('history-archive-selected').addEventListener('click', () => {
                    this.bulkArchiveSelectedHistory(true);
                });
                document.getElementById('history-unarchive-selected').addEventListener('click', () => {
                    this.bulkArchiveSelectedHistory(false);
                });
                document.getElementById('history-export-selected').addEventListener('click', () => {
                    this.exportSelectedHistory();
                });

                document.getElementById('analysis-refresh').addEventListener('click', () => {
                    this.updateAnalyticsDisplay();
                });
                document.getElementById('analysis-export-csv').addEventListener('click', () => {
                    this.exportHistoryCsv();
                });

                document.getElementById('analysis-detail-list').addEventListener('click', (e) => {
                    const button = e.target.closest('.analyze-history-item');
                    if (!button) return;
                    const itemId = button.getAttribute('data-id');
                    const item = this.history.find((entry) => String(entry.id) === String(itemId));
                    if (item) {
                        this.analyzeQR(item.data || '');
                    }
                });

                document.getElementById('output-info').addEventListener('click', (e) => {
                    const target = e.target.closest('#download-menu-poster');
                    if (!target) return;
                    this.downloadMenuPoster();
                });
                
                // Export buttons
                document.getElementById('download-qr-png').addEventListener('click', () => {
                    this.downloadQR('png');
                });
                
                document.getElementById('download-qr-svg').addEventListener('click', () => {
                    this.downloadQR('svg');
                });
                
                document.getElementById('download-qr-jpg').addEventListener('click', () => {
                    this.downloadQR('jpg');
                });
                
                document.getElementById('download-qr-pdf').addEventListener('click', () => {
                    this.downloadQR('pdf');
                });
                
                document.getElementById('copy-qr-clipboard').addEventListener('click', () => {
                    this.copyToClipboard();
                });
                
                // Settings
                document.getElementById('max-history').addEventListener('input', (e) => {
                    document.getElementById('max-history-value').textContent = e.target.value;
                    this.settings.maxHistory = parseInt(e.target.value);
                    this.saveSettings();
                });
                
                // Keyboard shortcuts
                document.addEventListener('keydown', (e) => {
                    if (!this.settings.enableShortcuts) return;
                    
                    if (e.ctrlKey || e.metaKey) {
                        switch(e.key) {
                            case 'Enter':
                                e.preventDefault();
                                this.generateQR();
                                break;
                            case 's':
                                e.preventDefault();
                                this.downloadQR(this.settings.defaultFormat);
                                break;
                            case 'z':
                                if (!e.shiftKey) this.undo();
                                else this.redo();
                                break;
                        }
                    }
                    
                    // Tab navigation for accessibility
                    if (e.key === 'Tab') {
                        document.querySelectorAll('.accessibility-highlight').forEach(el => {
                            el.classList.remove('accessibility-highlight');
                        });
                        if (document.activeElement) {
                            document.activeElement.classList.add('accessibility-highlight');
                        }
                    }
                });
                
                // Tab change events
                document.querySelectorAll('[data-bs-toggle="tab"]').forEach(tab => {
                    tab.addEventListener('shown.bs.tab', (e) => {
                        const target = e.target.getAttribute('data-bs-target').replace('#', '');
                        if (target) {
                            history.replaceState(null, '', `#${target}`);
                        }
                        this.showTab(target);
                    });
                });

                // Live preview listeners for QR inputs and style controls
                document.querySelectorAll('#qr-gen input, #qr-gen select, #qr-gen textarea').forEach((field) => {
                    if (field.id === 'logo-file' || field.id === 'menu-image-file') {
                        return;
                    }
                    field.addEventListener('input', () => {
                        this.queueLivePreviewRender();
                        this.updateMenuTemplatePreview();
                    });
                    if (field.tagName === 'SELECT' || field.type === 'checkbox') {
                        field.addEventListener('change', () => {
                            this.queueLivePreviewRender();
                            this.updateMenuTemplatePreview();
                        });
                    }
                });
            },

            handleHistoryListClick(e) {
                const button = e.target.closest('button');
                if (!button) return;

                const row = button.closest('.history-item');
                if (!row) return;

                const itemId = row.getAttribute('data-id');
                if (!itemId) return;

                if (button.classList.contains('delete-history')) {
                    this.deleteHistoryItem(itemId);
                    return;
                }

                const item = this.history.find((entry) => String(entry.id) === String(itemId));
                if (!item) return;

                if (button.classList.contains('view-history')) {
                    this.viewHistoryItem(item);
                    return;
                }

                if (button.classList.contains('download-history')) {
                    this.downloadHistoryItem(item);
                    return;
                }

                if (button.classList.contains('duplicate-history')) {
                    this.duplicateHistoryItem(item);
                    return;
                }

                if (button.classList.contains('archive-history')) {
                    this.toggleArchiveHistoryItem(item);
                }
            },

            handleHistorySelectionChange(input) {
                const itemId = input.getAttribute('data-id');
                if (!itemId) return;
                if (input.checked) {
                    this.selectedHistoryIds.add(String(itemId));
                } else {
                    this.selectedHistoryIds.delete(String(itemId));
                }
                const selectedCount = document.getElementById('history-selected-count');
                if (selectedCount) {
                    selectedCount.textContent = this.selectedHistoryIds.size.toString();
                }
            },

            viewHistoryItem(item) {
                this.showToast(`Type: ${item.type.toUpperCase()} | ${item.data.substring(0, 60)}${item.data.length > 60 ? '...' : ''}`, 'info');
            },

            downloadHistoryItem(item) {
                const fileContent = `${item.data || ''}`;
                const safeName = (item.name || 'history-item')
                    .toLowerCase()
                    .replace(/[^a-z0-9]+/g, '_')
                    .replace(/^_+|_+$/g, '');
                const blob = new Blob([fileContent], { type: 'text/plain;charset=utf-8' });
                saveAs(blob, `${safeName || 'history-item'}.txt`);
                this.showToast('History item downloaded', 'success');
            },

            async deleteHistoryItem(itemId) {
                const index = this.history.findIndex((entry) => String(entry.id) === String(itemId));
                if (index === -1) return;

                const target = this.history[index];
                const confirmed = confirm('Delete this history item?');
                if (!confirmed) return;

                this.history.splice(index, 1);
                this.selectedHistoryIds.delete(String(itemId));
                this.saveHistory();
                this.updateHistoryDisplay();
                this.updateAnalyticsDisplay();

                if (target.serverId) {
                    try {
                        await this.apiRequest(`/qr-history/${target.serverId}`, {
                            method: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': this.getCsrfToken()
                            }
                        });
                    } catch (error) {
                        this.showToast(`Deleted locally, but server delete failed: ${error.message}`, 'warning');
                        return;
                    }
                }

                this.showToast('History item deleted', 'success');
            },

            async duplicateHistoryItem(item) {
                if (!item) return;

                if (item.serverId) {
                    try {
                        const payload = await this.apiRequest(`/qr-history/${item.serverId}/duplicate`, {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': this.getCsrfToken()
                            }
                        });
                        if (payload?.data) {
                            this.history.unshift(this.mapServerHistoryRow(payload.data));
                            this.saveHistory();
                            this.updateHistoryDisplay();
                            this.updateAnalyticsDisplay();
                            this.showToast('History item duplicated', 'success');
                            return;
                        }
                    } catch (error) {
                        this.showToast(`Duplicate failed: ${error.message}`, 'warning');
                        return;
                    }
                }

                const duplicate = this.normalizeHistoryItem({
                    ...item,
                    id: `${Date.now()}-${Math.random().toString(36).slice(2, 10)}`,
                    serverId: null,
                    name: `${item.name || 'QR Record'} (Copy)`,
                    isArchived: false,
                    scanCount: 0,
                    uniqueScanCount: 0,
                    lastScannedAt: null,
                    timestamp: new Date().toISOString(),
                });
                this.history.unshift(duplicate);
                this.saveHistory();
                this.updateHistoryDisplay();
                this.updateAnalyticsDisplay();
                this.showToast('Local duplicate created', 'info');
            },

            async toggleArchiveHistoryItem(item, forceValue = null) {
                if (!item) return;
                const archived = forceValue === null ? !Boolean(item.isArchived) : Boolean(forceValue);
                item.isArchived = archived;
                this.saveHistory();
                this.updateHistoryDisplay();
                this.updateAnalyticsDisplay();

                if (!item.serverId) {
                    return;
                }

                try {
                    await this.apiRequest(`/qr-history/${item.serverId}/archive`, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': this.getCsrfToken(),
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({ archived })
                    });
                } catch (error) {
                    item.isArchived = !archived;
                    this.saveHistory();
                    this.updateHistoryDisplay();
                    this.updateAnalyticsDisplay();
                    this.showToast(`Archive update failed: ${error.message}`, 'warning');
                    return;
                }

                this.showToast(archived ? 'Item archived' : 'Item unarchived', 'success');
            },

            toggleSelectVisibleHistory() {
                const visible = Array.isArray(this.visibleHistoryIds) ? this.visibleHistoryIds : [];
                const allSelected = visible.length > 0 && visible.every((id) => this.selectedHistoryIds.has(String(id)));

                if (allSelected) {
                    visible.forEach((id) => this.selectedHistoryIds.delete(String(id)));
                } else {
                    visible.forEach((id) => this.selectedHistoryIds.add(String(id)));
                }

                this.updateHistoryDisplay();
            },

            getSelectedHistoryItems() {
                const selected = [...this.selectedHistoryIds];
                return this.history.filter((item) => selected.includes(String(item.id)));
            },

            async bulkDeleteSelectedHistory() {
                const selectedItems = this.getSelectedHistoryItems();
                if (selectedItems.length === 0) {
                    this.showToast('Select items first', 'warning');
                    return;
                }
                const confirmed = confirm(`Delete ${selectedItems.length} selected item(s)?`);
                if (!confirmed) return;

                const selectedIdSet = new Set(selectedItems.map((item) => String(item.id)));
                this.history = this.history.filter((item) => !selectedIdSet.has(String(item.id)));
                this.selectedHistoryIds.clear();
                this.saveHistory();
                this.updateHistoryDisplay();
                this.updateAnalyticsDisplay();

                const serverIds = selectedItems
                    .map((item) => item.serverId)
                    .filter((value) => Number.isInteger(Number(value)))
                    .map((value) => Number(value));

                if (serverIds.length > 0) {
                    try {
                        await this.apiRequest('/qr-history/bulk-delete', {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': this.getCsrfToken(),
                                'Content-Type': 'application/json'
                            },
                            body: JSON.stringify({ ids: serverIds })
                        });
                    } catch (error) {
                        this.showToast(`Deleted locally, server bulk delete failed: ${error.message}`, 'warning');
                        return;
                    }
                }

                this.showToast('Selected items deleted', 'success');
            },

            async bulkArchiveSelectedHistory(archived) {
                const selectedItems = this.getSelectedHistoryItems();
                if (selectedItems.length === 0) {
                    this.showToast('Select items first', 'warning');
                    return;
                }
                await Promise.all(selectedItems.map((item) => this.toggleArchiveHistoryItem(item, archived)));
            },

            exportSelectedHistory() {
                const selectedItems = this.getSelectedHistoryItems();
                if (selectedItems.length === 0) {
                    this.showToast('Select items first', 'warning');
                    return;
                }
                const dataBlob = new Blob([JSON.stringify(selectedItems, null, 2)], { type: 'application/json' });
                saveAs(dataBlob, 'multicode_history_selected.json');
                this.showToast('Selected history exported', 'success');
            },

            exportHistoryCsv() {
                const params = new URLSearchParams();
                const typeValue = document.getElementById('history-filter').value;
                const statusValue = document.getElementById('history-status-filter').value;
                const searchValue = document.getElementById('history-search').value.trim();
                const dateFrom = document.getElementById('history-date-from').value;
                const dateTo = document.getElementById('history-date-to').value;
                if (typeValue && typeValue !== 'all') params.set('type', typeValue);
                if (statusValue && statusValue !== 'all') params.set('status', statusValue);
                if (searchValue) params.set('search', searchValue);
                if (dateFrom) params.set('date_from', dateFrom);
                if (dateTo) params.set('date_to', dateTo);
                const query = params.toString();
                window.location.href = query ? `/qr-history/export/csv?${query}` : '/qr-history/export/csv';
            },
            
            // Setup tooltips
            setupTooltips() {
                const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
                tooltipTriggerList.map(function (tooltipTriggerEl) {
                    return new bootstrap.Tooltip(tooltipTriggerEl);
                });
            },
            
            // Setup accessibility features
            setupAccessibility() {
                // Add ARIA labels
                document.querySelectorAll('button').forEach(btn => {
                    if (!btn.hasAttribute('aria-label')) {
                        const text = btn.textContent.trim();
                        const icon = btn.querySelector('i');
                        if (text || icon) {
                            btn.setAttribute('aria-label', text || icon.className);
                        }
                    }
                });
                
                // Ensure form inputs have labels
                document.querySelectorAll('input, select, textarea').forEach(input => {
                    if (!input.id) return;
                    const label = document.querySelector(`label[for="${input.id}"]`);
                    if (label) {
                        input.setAttribute('aria-labelledby', label.id || input.id + '-label');
                    }
                });
            },
            
            // Setup PWA
            setupPWA() {
                if ('serviceWorker' in navigator) {
                    navigator.serviceWorker.register('sw.js').catch(console.error);
                }
                
                let deferredPrompt;
                const installBtn = document.getElementById('install-pwa');
                
                window.addEventListener('beforeinstallprompt', (e) => {
                    e.preventDefault();
                    deferredPrompt = e;
                    installBtn.style.display = 'inline';
                    installBtn.addEventListener('click', () => {
                        deferredPrompt.prompt();
                        deferredPrompt.userChoice.then((choiceResult) => {
                            if (choiceResult.outcome === 'accepted') {
                                installBtn.style.display = 'none';
                            }
                            deferredPrompt = null;
                        });
                    });
                });
            },
            
            // Update gradient preview
            updateGradientPreview() {
                const start = document.getElementById('gradient-start').value;
                const middle = document.getElementById('gradient-middle').value;
                const end = document.getElementById('gradient-end').value;
                document.getElementById('gradient-preview').style.background = 
                    `linear-gradient(to right, ${start}, ${middle}, ${end})`;
                this.queueLivePreviewRender();
            },
            
            // Handle logo upload
            handleLogoUpload(e) {
                const file = e.target.files[0];
                const preview = document.getElementById('logo-preview');
                
                if (!file) return;
                
                // Validate file size (2MB max)
                if (file.size > 2 * 1024 * 1024) {
                    this.showToast('Logo must be less than 2MB', 'error');
                    return;
                }
                
                const reader = new FileReader();
                reader.onload = (event) => {
                    this.currentLogoImage = event.target.result;
                    preview.src = this.currentLogoImage;
                    preview.style.display = "block";
                    this.queueLivePreviewRender();
                    this.showToast('Logo uploaded', 'success');
                };
                reader.readAsDataURL(file);
            },
            
            // Clear logo
            clearLogo() {
                this.currentLogoImage = null;
                document.getElementById('logo-file').value = '';
                document.getElementById('logo-url').value = '';
                document.getElementById('logo-preview').style.display = 'none';
                this.queueLivePreviewRender();
                this.showToast('Logo cleared', 'info');
            },
            
            // Handle logo URL
            handleLogoURL(e) {
                const url = e.target.value.trim();
                const preview = document.getElementById('logo-preview');
                
                if (!url) {
                    if (!document.getElementById('logo-file').files.length) {
                        this.currentLogoImage = null;
                        preview.style.display = 'none';
                    }
                    this.queueLivePreviewRender();
                    return;
                }
                
                this.currentLogoImage = url;
                preview.src = url;
                preview.style.display = 'block';
                this.queueLivePreviewRender();
                preview.onerror = () => {
                    preview.style.display = 'none';
                    this.showToast('Invalid image URL', 'error');
                };
            },

            createMenuItemObject(item = {}) {
                return {
                    name: String(item.name || '').trim(),
                    price: String(item.price || '').trim(),
                    description: String(item.description || '').trim(),
                    category: String(item.category || 'General').trim(),
                    tags: String(item.tags || '').trim(),
                    image: String(item.image || '').trim(),
                };
            },

            parseMenuItems(rawSource) {
                if (!rawSource) {
                    return [];
                }

                if (Array.isArray(rawSource)) {
                    return rawSource
                        .map((entry) => {
                            if (typeof entry === 'string') {
                                const parts = entry.split('|');
                                return this.createMenuItemObject({
                                    name: (parts[0] || '').trim(),
                                    price: (parts[1] || '').trim(),
                                });
                            }
                            return this.createMenuItemObject(entry);
                        })
                        .filter((entry) => entry.name.length > 0);
                }

                return String(rawSource)
                    .split('\n')
                    .map((line) => line.trim())
                    .filter((line) => line.length > 0)
                    .map((line) => {
                        const parts = line.split('|');
                        return this.createMenuItemObject({
                            name: (parts[0] || '').trim(),
                            price: (parts[1] || '').trim(),
                        });
                    })
                    .filter((item) => item.name.length > 0);
            },

            setupMenuBuilder() {
                const list = document.getElementById('menu-item-list');
                const addBtn = document.getElementById('menu-add-item');
                const fillBtn = document.getElementById('menu-fill-sample');
                if (!list || !addBtn || !fillBtn) {
                    return;
                }

                addBtn.addEventListener('click', () => {
                    this.addMenuItem();
                });

                fillBtn.addEventListener('click', () => {
                    const template = document.getElementById('menu-template').value || 'classic';
                    this.applyMenuTemplatePreset(template, { forceItems: true });
                });

                list.addEventListener('input', (e) => {
                    const row = e.target.closest('.menu-item-row');
                    if (!row) return;
                    const index = Number(row.getAttribute('data-index'));
                    if (!Number.isInteger(index) || !this.menuItems[index]) return;
                    const key = e.target.getAttribute('data-field');
                    if (!key) return;
                    this.menuItems[index][key] = String(e.target.value || '');
                    this.updateMenuTemplatePreview();
                    this.queueLivePreviewRender();
                });

                list.addEventListener('click', (e) => {
                    const row = e.target.closest('.menu-item-row');
                    if (!row) return;
                    const index = Number(row.getAttribute('data-index'));
                    if (!Number.isInteger(index)) return;

                    if (e.target.closest('.menu-item-remove')) {
                        this.removeMenuItem(index);
                        return;
                    }
                    if (e.target.closest('.menu-item-up')) {
                        this.moveMenuItem(index, -1);
                        return;
                    }
                    if (e.target.closest('.menu-item-down')) {
                        this.moveMenuItem(index, 1);
                    }
                });

                list.addEventListener('dragstart', (e) => {
                    const row = e.target.closest('.menu-item-row');
                    if (!row) return;
                    this.menuDraggedIndex = Number(row.getAttribute('data-index'));
                    row.classList.add('dragging');
                });

                list.addEventListener('dragend', (e) => {
                    const row = e.target.closest('.menu-item-row');
                    if (row) {
                        row.classList.remove('dragging');
                    }
                    this.menuDraggedIndex = null;
                    list.querySelectorAll('.menu-item-row').forEach((item) => item.classList.remove('drag-over'));
                });

                list.addEventListener('dragover', (e) => {
                    e.preventDefault();
                    const row = e.target.closest('.menu-item-row');
                    if (!row) return;
                    list.querySelectorAll('.menu-item-row').forEach((item) => item.classList.remove('drag-over'));
                    row.classList.add('drag-over');
                });

                list.addEventListener('drop', (e) => {
                    e.preventDefault();
                    const row = e.target.closest('.menu-item-row');
                    if (!row) return;
                    const dropIndex = Number(row.getAttribute('data-index'));
                    const dragIndex = this.menuDraggedIndex;
                    if (!Number.isInteger(dropIndex) || !Number.isInteger(dragIndex) || dropIndex === dragIndex) return;

                    const items = [...this.menuItems];
                    const [dragged] = items.splice(dragIndex, 1);
                    items.splice(dropIndex, 0, dragged);
                    this.menuItems = items;
                    this.renderMenuItemBuilder();
                    this.updateMenuTemplatePreview();
                    this.queueLivePreviewRender();
                });

                this.setMenuItems([]);
            },

            setMenuItems(items = []) {
                this.menuItems = this.parseMenuItems(items);
                this.renderMenuItemBuilder();
            },

            addMenuItem(item = {}) {
                this.menuItems.push(this.createMenuItemObject(item));
                this.renderMenuItemBuilder();
                this.updateMenuTemplatePreview();
                this.queueLivePreviewRender();
            },

            removeMenuItem(index) {
                if (!Number.isInteger(index) || index < 0 || index >= this.menuItems.length) {
                    return;
                }
                this.menuItems.splice(index, 1);
                this.renderMenuItemBuilder();
                this.updateMenuTemplatePreview();
                this.queueLivePreviewRender();
            },

            moveMenuItem(index, direction) {
                const target = index + direction;
                if (
                    !Number.isInteger(index)
                    || !Number.isInteger(target)
                    || index < 0
                    || target < 0
                    || index >= this.menuItems.length
                    || target >= this.menuItems.length
                ) {
                    return;
                }
                const items = [...this.menuItems];
                [items[index], items[target]] = [items[target], items[index]];
                this.menuItems = items;
                this.renderMenuItemBuilder();
                this.updateMenuTemplatePreview();
                this.queueLivePreviewRender();
            },

            renderMenuItemBuilder() {
                const list = document.getElementById('menu-item-list');
                const empty = document.getElementById('menu-item-empty');
                if (!list || !empty) {
                    return;
                }

                if (!Array.isArray(this.menuItems) || this.menuItems.length === 0) {
                    list.innerHTML = '';
                    empty.classList.remove('d-none');
                    return;
                }

                empty.classList.add('d-none');
                list.innerHTML = this.menuItems.map((item, index) => `
                    <div class="menu-item-row" data-index="${index}" draggable="true">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <div class="d-flex align-items-center gap-2">
                                <span class="menu-item-grab" title="Drag to reorder"><i class="bi bi-grip-vertical"></i></span>
                                <strong class="small text-uppercase text-muted">Item ${index + 1}</strong>
                            </div>
                            <div class="menu-row-actions">
                                <button type="button" class="btn btn-sm btn-outline-secondary menu-item-up" title="Move Up"><i class="bi bi-arrow-up"></i></button>
                                <button type="button" class="btn btn-sm btn-outline-secondary menu-item-down" title="Move Down"><i class="bi bi-arrow-down"></i></button>
                                <button type="button" class="btn btn-sm btn-outline-danger menu-item-remove" title="Remove"><i class="bi bi-trash"></i></button>
                            </div>
                        </div>
                        <div class="row g-2">
                            <div class="col-md-5">
                                <label class="small text-muted">Item Name</label>
                                <input type="text" class="form-control form-control-sm" data-field="name" value="${item.name || ''}" placeholder="Dish name">
                            </div>
                            <div class="col-md-2">
                                <label class="small text-muted">Price</label>
                                <input type="text" class="form-control form-control-sm" data-field="price" value="${item.price || ''}" placeholder="9.99">
                            </div>
                            <div class="col-md-5">
                                <label class="small text-muted">Category</label>
                                <input type="text" class="form-control form-control-sm" data-field="category" value="${item.category || ''}" placeholder="Main Course">
                            </div>
                            <div class="col-md-8">
                                <label class="small text-muted">Description</label>
                                <input type="text" class="form-control form-control-sm" data-field="description" value="${item.description || ''}" placeholder="Short description">
                            </div>
                            <div class="col-md-4">
                                <label class="small text-muted">Tags</label>
                                <input type="text" class="form-control form-control-sm" data-field="tags" value="${item.tags || ''}" placeholder="spicy, vegan">
                            </div>
                            <div class="col-12">
                                <label class="small text-muted">Image URL (optional)</label>
                                <input type="url" class="form-control form-control-sm" data-field="image" value="${item.image || ''}" placeholder="https://example.com/item.jpg">
                            </div>
                        </div>
                    </div>
                `).join('');
            },

            encodeMenuPayload(payload) {
                const json = JSON.stringify(payload || {});
                const bytes = new TextEncoder().encode(json);
                let binary = '';
                bytes.forEach((byte) => {
                    binary += String.fromCharCode(byte);
                });
                return btoa(binary).replace(/\+/g, '-').replace(/\//g, '_').replace(/=+$/g, '');
            },

            normalizeUrl(urlValue) {
                const value = String(urlValue || '').trim();
                if (!value) {
                    return '';
                }
                if (/^https?:\/\//i.test(value)) {
                    return value;
                }
                return `https://${value}`;
            },

            getRestaurantMenuDetails(validate = true) {
                const restaurantName = document.getElementById('menu-restaurant-name').value.trim();
                const subtitle = document.getElementById('menu-subtitle').value.trim();
                const menuUrl = this.normalizeUrl(document.getElementById('menu-url').value.trim());
                const contact = document.getElementById('menu-contact').value.trim();
                const address = document.getElementById('menu-address').value.trim();
                const hours = document.getElementById('menu-hours').value.trim();
                const template = document.getElementById('menu-template').value;
                const primaryColor = document.getElementById('menu-primary-color').value;
                const bgColor = document.getElementById('menu-bg-color').value;
                const textColor = document.getElementById('menu-text-color').value;
                const items = this.parseMenuItems(this.menuItems);
                const hostedEnabled = document.getElementById('menu-hosted-page').checked;
                const coverImage = this.currentMenuImage || this.normalizeUrl(document.getElementById('menu-image-url').value);
                const actions = {
                    orderUrl: this.normalizeUrl(document.getElementById('menu-action-order').value),
                    whatsapp: document.getElementById('menu-action-whatsapp').value.trim(),
                    instagram: document.getElementById('menu-action-instagram').value.trim(),
                    website: this.normalizeUrl(document.getElementById('menu-action-website').value),
                    mapUrl: this.normalizeUrl(document.getElementById('menu-action-map').value),
                };

                if (validate && !restaurantName) {
                    throw new Error('Please enter restaurant name');
                }

                if (validate && items.length === 0 && !menuUrl) {
                    throw new Error('Add menu items or provide menu URL');
                }

                const profile = {
                    restaurantName: restaurantName || 'Restaurant Name',
                    subtitle: subtitle || 'Menu',
                    contact: contact || '',
                    address: address || '',
                    hours: hours || '',
                    template,
                    primaryColor,
                    bgColor,
                    textColor,
                    coverImage: coverImage || '',
                    items,
                    actions,
                };

                let hostedUrl = '';
                let publicToken = '';
                if (hostedEnabled && !menuUrl) {
                    if (!this.menuPublicToken) {
                        this.menuPublicToken = (window.crypto && window.crypto.randomUUID)
                            ? window.crypto.randomUUID().replace(/-/g, '')
                            : `${Date.now()}${Math.random().toString(36).slice(2, 10)}`;
                    }
                    publicToken = this.menuPublicToken;
                    const payload = this.encodeMenuPayload(profile);
                    hostedUrl = `${window.location.origin}/menu/${publicToken}?payload=${payload}`;
                }

                let data = menuUrl || hostedUrl;
                if (!data) {
                    const compactItems = items
                        .slice(0, 12)
                        .map((item) => `${item.name}${item.price ? `(${item.price})` : ''}`)
                        .join(' | ');

                    data = `MENU:${restaurantName};${subtitle};ITEMS:${compactItems};CONTACT:${contact};ADDRESS:${address};`;
                }

                return {
                    data,
                    details: {
                        restaurantName: restaurantName || 'Restaurant Name',
                        subtitle: subtitle || 'Menu',
                        menuUrl,
                        contact: contact || '',
                        address: address || '',
                        hours: hours || '',
                        template,
                        primaryColor,
                        bgColor,
                        textColor,
                        items,
                        actions,
                        profile,
                        coverImage: coverImage || '',
                        hostedEnabled,
                        hostedUrl,
                        publicToken
                    }
                };
            },

            applyMenuTemplatePreset(preset, options = {}) {
                const presets = {
                    classic: {
                        primary: '#0f766e',
                        bg: '#fff8ef',
                        text: '#102a43',
                        name: 'Sunset Grill',
                        subtitle: 'Fresh Food • Family Style',
                        items: ['Margherita Pizza | 8.99', 'Chicken Alfredo | 11.50', 'Grilled Salmon | 14.00'],
                        contact: '+1 555 123 9999',
                        address: 'Main St, Downtown',
                        hours: 'Daily 11:00 - 22:00',
                    },
                    modern: {
                        primary: '#1d4ed8',
                        bg: '#eff6ff',
                        text: '#0f172a',
                        name: 'Metro Kitchen',
                        subtitle: 'Fast • Fresh • Urban',
                        items: ['Smash Burger | 10.50', 'Spicy Fries | 4.50', 'Cold Brew Latte | 5.00'],
                        contact: '+1 555 278 2211',
                        address: '5th Avenue, Midtown',
                        hours: 'Mon-Sat 10:00 - 23:00',
                    },
                    elegant: {
                        primary: '#7c2d12',
                        bg: '#fff7ed',
                        text: '#3b2415',
                        name: 'Royal Dining',
                        subtitle: 'Fine Selection Menu',
                        items: ['Truffle Risotto | 18.00', 'Herb Lamb Chop | 26.00', 'Chocolate Torte | 9.50'],
                        contact: '+1 555 804 6700',
                        address: 'Grand Plaza, Floor 2',
                        hours: 'Daily 17:00 - 00:00',
                    },
                    italian: {
                        primary: '#b91c1c',
                        bg: '#fff6f5',
                        text: '#3b0a0a',
                        name: 'Little Roma Bistro',
                        subtitle: 'Authentic Italian Kitchen',
                        items: ['Bruschetta Classica | 6.50', 'Penne Arrabbiata | 12.00', 'Tiramisu | 7.00'],
                        contact: '+1 555 459 7766',
                        address: 'Roma Street, West End',
                        hours: 'Daily 12:00 - 23:00',
                    },
                    burger: {
                        primary: '#92400e',
                        bg: '#fff7ed',
                        text: '#3f2a1f',
                        name: 'Stacked Burger Bar',
                        subtitle: 'Handmade Burgers & Sides',
                        items: ['Classic Beef Burger | 9.50', 'Loaded Wedges | 5.50', 'Vanilla Shake | 4.75'],
                        contact: '+1 555 660 0909',
                        address: 'River Mall Food Hall',
                        hours: 'Daily 11:00 - 00:00',
                    },
                    cafe: {
                        primary: '#6f4e37',
                        bg: '#f8f4ef',
                        text: '#2c2219',
                        name: 'Morning Bloom Cafe',
                        subtitle: 'Coffee • Brunch • Bakery',
                        items: ['Avocado Toast | 7.90', 'Cappuccino | 3.80', 'Almond Croissant | 3.50'],
                        contact: '+1 555 803 4410',
                        address: 'Maple Corner, Block A',
                        hours: 'Daily 07:00 - 19:00',
                    },
                    sushi: {
                        primary: '#0f766e',
                        bg: '#f2fcfb',
                        text: '#0f172a',
                        name: 'Sora Sushi House',
                        subtitle: 'Japanese Signature Rolls',
                        items: ['Salmon Nigiri (4pc) | 9.00', 'Dragon Roll | 12.50', 'Miso Soup | 3.00'],
                        contact: '+1 555 211 3331',
                        address: 'Harbor Street, Unit 8',
                        hours: 'Daily 12:00 - 23:30',
                    },
                    bbq: {
                        primary: '#9a3412',
                        bg: '#fff3e8',
                        text: '#3b1f10',
                        name: 'Pitmaster BBQ',
                        subtitle: 'Slow Smoked Daily',
                        items: ['Brisket Plate | 16.00', 'BBQ Chicken Sandwich | 11.00', 'Cornbread | 3.50'],
                        contact: '+1 555 730 5210',
                        address: 'Old Market Road',
                        hours: 'Wed-Mon 13:00 - 23:00',
                    },
                    vegan: {
                        primary: '#166534',
                        bg: '#f1fdf4',
                        text: '#102a1b',
                        name: 'Green Roots Kitchen',
                        subtitle: 'Plant-Based Favorites',
                        items: ['Falafel Bowl | 10.50', 'Vegan Burrito | 9.80', 'Matcha Chia Pudding | 5.40'],
                        contact: '+1 555 620 1182',
                        address: 'Oak Street, Suite 3',
                        hours: 'Daily 10:00 - 21:00',
                    },
                    dessert: {
                        primary: '#be185d',
                        bg: '#fff1f7',
                        text: '#4a1432',
                        name: 'Sweet Lab',
                        subtitle: 'Cakes • Ice Cream • Treats',
                        items: ['Strawberry Cheesecake | 6.50', 'Chocolate Brownie | 4.20', 'Gelato Trio | 7.40'],
                        contact: '+1 555 905 4477',
                        address: 'Sunset Walk, Kiosk 12',
                        hours: 'Daily 11:00 - 23:00',
                    },
                    seafood: {
                        primary: '#0e7490',
                        bg: '#ecfeff',
                        text: '#083344',
                        name: 'Blue Tide Seafood',
                        subtitle: 'Ocean Fresh Daily',
                        items: ['Lemon Shrimp Skillet | 15.90', 'Sea Bass Fillet | 19.00', 'Crab Cake Sliders | 10.50'],
                        contact: '+1 555 884 1188',
                        address: 'Harbor Lane, Pier 2',
                        hours: 'Daily 12:00 - 22:30',
                    },
                    'street-food': {
                        primary: '#c2410c',
                        bg: '#fff7ed',
                        text: '#431407',
                        name: 'Street Bites Co.',
                        subtitle: 'Fast Global Flavors',
                        items: ['Chicken Tacos (3) | 8.00', 'Korean Corn Dog | 5.50', 'Mango Lemonade | 3.90'],
                        contact: '+1 555 448 0101',
                        address: 'Downtown Night Market',
                        hours: 'Daily 16:00 - 01:00',
                    }
                };

                const config = presets[preset] || presets.classic;
                const forceItems = Boolean(options.forceItems);
                const nameInput = document.getElementById('menu-restaurant-name');
                const subtitleInput = document.getElementById('menu-subtitle');
                const contactInput = document.getElementById('menu-contact');
                const addressInput = document.getElementById('menu-address');
                const hoursInput = document.getElementById('menu-hours');
                const actionOrder = document.getElementById('menu-action-order');
                const actionWhatsapp = document.getElementById('menu-action-whatsapp');
                const actionInstagram = document.getElementById('menu-action-instagram');
                const actionWebsite = document.getElementById('menu-action-website');
                const actionMap = document.getElementById('menu-action-map');

                const hasCustomContent = Boolean(
                    (nameInput?.value || '').trim() ||
                    (subtitleInput?.value || '').trim() ||
                    (contactInput?.value || '').trim() ||
                    (addressInput?.value || '').trim() ||
                    (hoursInput?.value || '').trim() ||
                    (actionOrder?.value || '').trim() ||
                    (actionWhatsapp?.value || '').trim() ||
                    (actionInstagram?.value || '').trim() ||
                    (actionWebsite?.value || '').trim() ||
                    (actionMap?.value || '').trim() ||
                    this.menuItems.some((item) => item.name || item.price || item.description || item.tags)
                );

                document.getElementById('menu-template').value = preset;
                document.getElementById('menu-primary-color').value = config.primary;
                document.getElementById('menu-bg-color').value = config.bg;
                document.getElementById('menu-text-color').value = config.text;
                this.menuPublicToken = '';

                if (!hasCustomContent) {
                    nameInput.value = config.name;
                    subtitleInput.value = config.subtitle;
                    contactInput.value = config.contact;
                    addressInput.value = config.address;
                    hoursInput.value = config.hours || '';
                    actionOrder.value = '';
                    actionWhatsapp.value = config.contact;
                    actionInstagram.value = '';
                    actionWebsite.value = '';
                    actionMap.value = '';
                    this.setMenuItems(this.parseMenuItems(config.items || []));
                } else if (forceItems) {
                    this.setMenuItems(this.parseMenuItems(config.items || []));
                } else if (this.menuItems.length === 0) {
                    this.setMenuItems(this.parseMenuItems(config.items || []));
                }

                document.querySelectorAll('.menu-template-chip').forEach((chip) => {
                    chip.classList.toggle('active', chip.getAttribute('data-menu-preset') === preset);
                });
                document.querySelectorAll('.menu-template-card').forEach((card) => {
                    card.classList.toggle('active', card.getAttribute('data-menu-preset') === preset);
                });

                this.updateMenuTemplatePreview();
                this.queueLivePreviewRender();
            },

            updateMenuTemplatePreview() {
                const panel = document.getElementById('menu-template-preview');
                const hostedUrlBox = document.getElementById('menu-hosted-url');
                if (!panel) {
                    return;
                }

                const details = this.getRestaurantMenuDetails(false).details;
                const nameEl = document.getElementById('menu-preview-name');
                const subtitleEl = document.getElementById('menu-preview-subtitle');
                const headerEl = document.getElementById('menu-template-header');
                const bodyEl = document.getElementById('menu-template-body');
                const listEl = document.getElementById('menu-preview-list');
                const footerEl = document.getElementById('menu-preview-footer');
                const imageEl = document.getElementById('menu-preview-image');

                panel.style.background = details.bgColor;
                panel.style.color = details.textColor;
                headerEl.style.background = details.primaryColor;
                bodyEl.style.color = details.textColor;
                nameEl.textContent = details.restaurantName;
                subtitleEl.textContent = details.subtitle;

                const items = details.items.length > 0
                    ? details.items.slice(0, 6)
                    : [{ name: 'Item name', price: '$0.00' }, { name: 'Item name', price: '$0.00' }];
                listEl.innerHTML = items.map((item) => `
                    <li>
                        <span>${item.name}</span>
                        <strong>${item.price || '-'}</strong>
                    </li>
                `).join('');

                const footerParts = [details.contact, details.address, details.hours].filter(Boolean);
                footerEl.textContent = footerParts.length ? footerParts.join(' • ') : 'Add contact, address, and hours';

                const imageSource = details.coverImage;
                if (imageSource) {
                    imageEl.src = imageSource;
                    imageEl.style.display = 'block';
                } else {
                    imageEl.removeAttribute('src');
                    imageEl.style.display = 'none';
                }

                if (hostedUrlBox) {
                    hostedUrlBox.textContent = details.hostedUrl || 'Hosted URL will appear here after details are filled.';
                }

                document.querySelectorAll('.menu-template-chip').forEach((chip) => {
                    chip.classList.toggle('active', chip.getAttribute('data-menu-preset') === details.template);
                });
                document.querySelectorAll('.menu-template-card').forEach((card) => {
                    card.classList.toggle('active', card.getAttribute('data-menu-preset') === details.template);
                });
            },

            handleMenuImageUpload(e) {
                const file = e.target.files[0];
                if (!file) {
                    return;
                }

                if (file.size > 3 * 1024 * 1024) {
                    this.showToast('Menu image must be less than 3MB', 'error');
                    return;
                }

                const reader = new FileReader();
                reader.onload = (event) => {
                    this.currentMenuImage = event.target.result;
                    document.getElementById('menu-image-url').value = '';
                    this.updateMenuTemplatePreview();
                    this.queueLivePreviewRender();
                    this.showToast('Menu image uploaded', 'success');
                };
                reader.readAsDataURL(file);
            },

            handleMenuImageURL(e) {
                const url = this.normalizeUrl(e.target.value);
                if (!url) {
                    this.currentMenuImage = null;
                    this.updateMenuTemplatePreview();
                    return;
                }

                this.currentMenuImage = url;
                this.updateMenuTemplatePreview();
                this.queueLivePreviewRender();
            },

            async renderRestaurantMenuPoster(details) {
                const canvas = document.createElement('canvas');
                canvas.width = 1100;
                canvas.height = 1500;
                const ctx = canvas.getContext('2d');

                ctx.fillStyle = details.bgColor;
                ctx.fillRect(0, 0, canvas.width, canvas.height);

                ctx.fillStyle = details.primaryColor;
                ctx.fillRect(0, 0, canvas.width, 220);

                ctx.fillStyle = '#ffffff';
                ctx.font = 'bold 62px Manrope';
                ctx.fillText(details.restaurantName, 60, 110);
                ctx.font = '36px Manrope';
                ctx.fillText(details.subtitle, 60, 165);

                let cursorY = 270;
                const imageSource = this.currentMenuImage || this.normalizeUrl(document.getElementById('menu-image-url').value);
                if (imageSource) {
                    try {
                        const image = await this.loadImage(imageSource);
                        const width = canvas.width - 120;
                        const height = 260;
                        ctx.drawImage(image, 60, cursorY, width, height);
                        cursorY += height + 48;
                    } catch (_error) {
                        // Skip image rendering when source blocks canvas draw due CORS.
                    }
                }

                ctx.fillStyle = details.textColor;
                ctx.font = 'bold 48px Manrope';
                ctx.fillText('Menu', 60, cursorY);
                cursorY += 38;

                ctx.strokeStyle = 'rgba(16,42,67,0.18)';
                ctx.lineWidth = 2;
                ctx.beginPath();
                ctx.moveTo(60, cursorY + 12);
                ctx.lineTo(canvas.width - 60, cursorY + 12);
                ctx.stroke();
                cursorY += 42;

                const items = details.items.length > 0
                    ? details.items.slice(0, 12)
                    : [{ name: 'Scan QR for full menu', price: '' }];
                ctx.font = '30px Manrope';
                items.forEach((item) => {
                    ctx.fillStyle = details.textColor;
                    ctx.fillText(item.name, 70, cursorY);
                    ctx.fillText(item.price || '-', canvas.width - 240, cursorY);
                    cursorY += 48;
                });

                const qrCanvas = await this.qrCode.getCanvas();
                const qrSize = 250;
                const qrX = canvas.width - qrSize - 60;
                const qrY = canvas.height - qrSize - 120;
                ctx.drawImage(qrCanvas, qrX, qrY, qrSize, qrSize);

                ctx.fillStyle = details.textColor;
                ctx.font = '26px Manrope';
                ctx.fillText('Scan for menu', qrX - 10, qrY - 16);
                const footer = [details.contact, details.address, details.hours].filter(Boolean).join(' • ');
                if (footer) {
                    ctx.font = '24px Manrope';
                    ctx.fillText(footer, 60, canvas.height - 60);
                }

                const outputInfo = document.getElementById('output-info');
                try {
                    this.menuPosterDataUrl = canvas.toDataURL('image/png');
                } catch (_error) {
                    this.menuPosterDataUrl = null;
                    outputInfo.insertAdjacentHTML('beforeend', `
                        <div class="alert alert-warning mt-3 mb-0">
                            Menu poster preview is blocked by image security policy. Use uploaded image file instead of external URL.
                        </div>
                    `);
                    return;
                }

                outputInfo.insertAdjacentHTML('beforeend', `
                    <div class="menu-card-download">
                        <h6 class="fw-semibold mb-2">Restaurant Menu Template</h6>
                        <img src="${this.menuPosterDataUrl}" alt="Restaurant Menu Poster" class="menu-poster-preview">
                        <button class="btn btn-outline-primary mt-3" id="download-menu-poster">
                            <i class="bi bi-download"></i> Download Menu Poster PNG
                        </button>
                    </div>
                `);
            },

            downloadMenuPoster() {
                if (!this.menuPosterDataUrl) {
                    this.showToast('Generate a restaurant menu first', 'warning');
                    return;
                }
                const link = document.createElement('a');
                link.href = this.menuPosterDataUrl;
                link.download = 'restaurant-menu-template.png';
                link.click();
            },

            loadImage(source) {
                return new Promise((resolve, reject) => {
                    const image = new Image();
                    image.crossOrigin = 'anonymous';
                    image.onload = () => resolve(image);
                    image.onerror = () => reject(new Error('Could not load image'));
                    image.src = source;
                });
            },
            
            // Apply preset
            applyPreset(element) {
                const preset = element.textContent.toLowerCase();
                const colors = {
                    'default': ['#102a43', '#185a62', '#b08d57'],
                    'red': ['#ff6b6b', '#ee5a52', '#ff4757'],
                    'blue': ['#48dbfb', '#0abde3', '#2e86de'],
                    'green': ['#1dd1a1', '#10ac84', '#00b894'],
                    'orange': ['#feca57', '#ff9f43', '#ff9f43'],
                    'pink': ['#ff9ff3', '#f368e0', '#e84393'],
                    'purple': ['#a29bfe', '#6c5ce7', '#5f27cd'],
                    'turquoise': ['#00cec9', '#00b894', '#00a8ff'],
                    'minimal': ['#000000', '#000000', '#000000']
                };
                
                if (colors[preset]) {
                    document.getElementById('gradient-start').value = colors[preset][0];
                    document.getElementById('gradient-middle').value = colors[preset][1];
                    document.getElementById('gradient-end').value = colors[preset][2];
                    
                    if (preset === 'minimal') {
                        document.getElementById('corners-color').value = '#000000';
                        document.getElementById('use-gradient').checked = false;
                    }
                    
                    this.updateGradientPreview();
                    this.queueLivePreviewRender();
                    this.showToast(`Applied ${preset} preset`, 'success');
                }
            },
            
            // Switch QR type
            switchQRType(button) {
                if (!button) return;
                const previousType = this.activeQrType;
                document.querySelectorAll('.qr-type-btn').forEach(btn => {
                    btn.classList.remove('active');
                });
                button.classList.add('active');
                
                const type = button.getAttribute('data-type');
                this.activeQrType = type || '';
                document.querySelectorAll('.qr-field').forEach(field => {
                    field.classList.add('d-none');
                });
                document.querySelectorAll(`.qr-field[data-type="${type}"]`).forEach(field => {
                    field.classList.remove('d-none');
                });
                this.setQrBuilderVisibility(true);
                this.updateSelectedTypeNote(type);
                
                // Update required fields
                const requiredFields = {
                    'url': ['qr-url'],
                    'wifi': ['wifi-ssid'],
                    'vcard': ['vcard-firstname', 'vcard-email'],
                    'whatsapp': ['whatsapp-number'],
                    'phone': ['phone-number'],
                    'app': ['app-url'],
                    'sms': ['sms-phone'],
                    'email': ['email-to'],
                    'text': ['qr-text'],
                    'restaurant-menu': ['menu-restaurant-name']
                };
                
                // Clear previous required attributes
                Object.values(requiredFields)
                    .flat()
                    .forEach((fieldId) => {
                        const field = document.getElementById(fieldId);
                        if (field) {
                            field.removeAttribute('required');
                        }
                    });
                
                // Add required to new fields
                if (requiredFields[type]) {
                    requiredFields[type].forEach(id => {
                        const field = document.getElementById(id);
                        if (field) field.setAttribute('required', 'true');
                    });
                }
                if (type === 'restaurant-menu') {
                    this.updateMenuTemplatePreview();
                }
                if (previousType !== type) {
                    const workspace = document.getElementById('qr-builder-workspace');
                    if (workspace) {
                        workspace.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    }
                }
                this.queueLivePreviewRender();
            },
            
            setQrBuilderVisibility(visible) {
                const workspace = document.getElementById('qr-builder-workspace');
                const actions = document.getElementById('qr-builder-actions');
                const layout = document.querySelector('#qr-gen .qr-gen-layout');
                if (workspace) {
                    workspace.classList.toggle('d-none', !visible);
                }
                if (actions) {
                    actions.classList.toggle('d-none', !visible);
                }
                if (layout) {
                    layout.classList.toggle('builder-active', visible);
                }
            },

            updateSelectedTypeNote(type) {
                const note = document.getElementById('qr-type-selected-note');
                if (!note) {
                    return;
                }
                if (!type) {
                    note.classList.add('d-none');
                    note.textContent = '';
                    return;
                }
                const typeLabels = {
                    url: 'Website URL',
                    wifi: 'WiFi',
                    vcard: 'Contact Card',
                    whatsapp: 'WhatsApp',
                    phone: 'Phone Call',
                    location: 'Location',
                    app: 'App Download',
                    sms: 'SMS',
                    email: 'Email',
                    text: 'Plain Text'
                };
                note.textContent = `Selected: ${typeLabels[type] || type}. Fill in the details and generate your QR.`;
                note.classList.remove('d-none');
            },

            // Setup QR type buttons
            setupQRTypeButtons() {
                const activeButton = document.querySelector('.qr-type-btn.active');
                if (activeButton) {
                    this.switchQRType(activeButton);
                    return;
                }
                document.querySelectorAll('.qr-field').forEach((field) => {
                    field.classList.add('d-none');
                });
                this.setQrBuilderVisibility(false);
                this.updateSelectedTypeNote('');
                this.activeQrType = '';
            },

            queueLivePreviewRender() {
                if (this.livePreviewTimer) {
                    window.clearTimeout(this.livePreviewTimer);
                }
                this.livePreviewTimer = window.setTimeout(() => {
                    this.renderLivePreview();
                }, 120);
            },

            getQRInputData(validate = true) {
                const activeTypeBtn = document.querySelector('.qr-type-btn.active');
                const qrType = activeTypeBtn ? activeTypeBtn.getAttribute('data-type') : '';
                let data = '';
                let details = null;

                if (!qrType) {
                    if (validate) {
                        throw new Error('Please select a QR type first');
                    }
                    return { qrType, data: '', details: null };
                }

                switch (qrType) {
                    case 'url': {
                        data = document.getElementById('qr-url').value.trim();
                        if (validate && !data) throw new Error('Please enter a URL');
                        break;
                    }
                    case 'wifi': {
                        const ssid = document.getElementById('wifi-ssid').value.trim();
                        if (validate && !ssid) throw new Error('Please enter SSID');
                        if (!ssid) return { qrType, data: '' };
                        const password = document.getElementById('wifi-password').value;
                        const encryption = document.getElementById('wifi-encryption').value;
                        const hidden = document.getElementById('wifi-hidden').value;
                        data = `WIFI:S:${ssid};T:${encryption};P:${password};H:${hidden};;`;
                        break;
                    }
                    case 'whatsapp': {
                        const rawNumber = document.getElementById('whatsapp-number').value.trim();
                        const message = document.getElementById('whatsapp-message').value.trim();
                        const waNumber = rawNumber.replace(/[^\d]/g, '');
                        if (validate && !waNumber) throw new Error('Please enter a WhatsApp number');
                        if (validate && waNumber.length < 7) throw new Error('Please enter a valid WhatsApp number');
                        if (!waNumber) return { qrType, data: '' };
                        data = `https://wa.me/${waNumber}${message ? `?text=${encodeURIComponent(message)}` : ''}`;
                        break;
                    }
                    case 'phone': {
                        const phoneNumber = document.getElementById('phone-number').value.trim();
                        const cleaned = phoneNumber.replace(/[^\d+]/g, '');
                        const normalized = cleaned.startsWith('+')
                            ? `+${cleaned.slice(1).replace(/[^\d]/g, '')}`
                            : cleaned.replace(/[^\d]/g, '');
                        if (validate && !normalized) throw new Error('Please enter a phone number');
                        if (validate && normalized.replace(/[^\d]/g, '').length < 7) throw new Error('Please enter a valid phone number');
                        if (!normalized) return { qrType, data: '' };
                        data = `tel:${normalized}`;
                        break;
                    }
                    case 'location': {
                        const mapUrl = this.normalizeUrl(document.getElementById('location-map-url').value.trim());
                        const latRaw = document.getElementById('location-lat').value.trim();
                        const lngRaw = document.getElementById('location-lng').value.trim();
                        const placeLabel = document.getElementById('location-label').value.trim();
                        const lat = Number.parseFloat(latRaw);
                        const lng = Number.parseFloat(lngRaw);

                        if (mapUrl) {
                            data = mapUrl;
                            break;
                        }
                        if (validate && (!Number.isFinite(lat) || !Number.isFinite(lng))) {
                            throw new Error('Please add a maps URL or valid latitude and longitude');
                        }
                        if (!Number.isFinite(lat) || !Number.isFinite(lng)) return { qrType, data: '' };
                        data = `geo:${lat},${lng}${placeLabel ? `?q=${encodeURIComponent(placeLabel)}` : ''}`;
                        break;
                    }
                    case 'app': {
                        const appUrl = this.normalizeUrl(document.getElementById('app-url').value.trim());
                        if (validate && !appUrl) throw new Error('Please enter your app link');
                        if (!appUrl) return { qrType, data: '' };
                        data = appUrl;
                        break;
                    }
                    case 'vcard': {
                        const firstname = document.getElementById('vcard-firstname').value.trim();
                        const lastname = document.getElementById('vcard-lastname').value.trim();
                        const email = document.getElementById('vcard-email').value.trim();
                        const phone = document.getElementById('vcard-phone').value.trim();
                        const org = document.getElementById('vcard-org').value.trim();
                        const website = document.getElementById('vcard-website').value.trim();
                        const hasAnyData = Boolean(firstname || lastname || email || phone || org || website);

                        if (validate && !firstname && !lastname) throw new Error('Please enter at least a name');
                        if (validate && !email) throw new Error('Please enter an email');
                        if (!hasAnyData) return { qrType, data: '' };

                        data = `BEGIN:VCARD\nVERSION:3.0\nN:${lastname};${firstname};;;\n`;
                        if (email) data += `EMAIL:${email}\n`;
                        if (phone) data += `TEL:${phone}\n`;
                        if (org) data += `ORG:${org}\n`;
                        if (website) data += `URL:${website}\n`;
                        data += 'END:VCARD';
                        break;
                    }
                    case 'sms': {
                        const smsPhone = document.getElementById('sms-phone').value.trim();
                        const smsMessage = document.getElementById('sms-message').value.trim();
                        if (validate && !smsPhone) throw new Error('Please enter a phone number');
                        if (!smsPhone) return { qrType, data: '' };
                        data = `SMSTO:${smsPhone}:${smsMessage}`;
                        break;
                    }
                    case 'email': {
                        const emailTo = document.getElementById('email-to').value.trim();
                        const emailSubject = document.getElementById('email-subject').value.trim();
                        const emailBody = document.getElementById('email-body').value.trim();
                        if (validate && !emailTo) throw new Error('Please enter an email address');
                        if (!emailTo) return { qrType, data: '' };
                        data = `MATMSG:TO:${emailTo};SUB:${emailSubject};BODY:${emailBody};;`;
                        break;
                    }
                    case 'text': {
                        data = document.getElementById('qr-text').value.trim();
                        if (validate && !data) throw new Error('Please enter text');
                        break;
                    }
                    case 'restaurant-menu': {
                        const menuPayload = this.getRestaurantMenuDetails(validate);
                        data = menuPayload.data;
                        details = menuPayload.details;
                        break;
                    }
                }

                if (validate && !data) {
                    throw new Error('No data to encode');
                }

                return { qrType, data, details };
            },

            getQRStyleValues() {
                const isGold = (this.plan?.key || 'gold').toLowerCase() === 'gold';
                const useGradient = isGold ? false : document.getElementById('use-gradient').checked;
                const startColor = isGold ? '#000000' : document.getElementById('gradient-start').value;
                const middleColor = isGold ? '#000000' : document.getElementById('gradient-middle').value;
                const endColor = isGold ? '#000000' : document.getElementById('gradient-end').value;
                const cornersColor = isGold ? '#000000' : document.getElementById('corners-color').value;
                const gradient = useGradient ? {
                    type: 'linear',
                    rotation: 0,
                    colorStops: [
                        { offset: 0, color: startColor },
                        { offset: 0.5, color: middleColor },
                        { offset: 1, color: endColor }
                    ]
                } : null;

                return {
                    startColor,
                    middleColor,
                    endColor,
                    cornersColor,
                    gradient
                };
            },

            buildQRCodeOptions(data, config = {}) {
                const width = config.width || 500;
                const height = config.height || 500;
                const imageMargin = Number.isInteger(config.imageMargin) ? config.imageMargin : 20;
                const styleValues = config.styleValues || this.getQRStyleValues();

                return {
                    width: width,
                    height: height,
                    data: data,
                    margin: parseInt(document.getElementById('margin-size').value, 10),
                    image: this.currentLogoImage || undefined,
                    qrOptions: {
                        errorCorrectionLevel: document.getElementById('error-correction').value
                    },
                    dotsOptions: {
                        type: document.getElementById('dot-style').value,
                        ...(styleValues.gradient ? { gradient: styleValues.gradient } : { color: styleValues.startColor })
                    },
                    cornersSquareOptions: {
                        type: document.getElementById('corner-style').value,
                        color: styleValues.cornersColor
                    },
                    cornersDotOptions: {
                        type: 'dot',
                        color: styleValues.cornersColor
                    },
                    backgroundOptions: { color: '#ffffff' },
                    imageOptions: {
                        crossOrigin: 'anonymous',
                        margin: imageMargin,
                        hideBackgroundDots: document.getElementById('hide-bg-dots').checked,
                        imageSize: parseInt(document.getElementById('logo-size').value, 10) / 100
                    }
                };
            },

            renderPreviewPlaceholder(qrType = '') {
                const output = document.getElementById('live-preview-output');
                if (!output) {
                    return;
                }
                const typeLabel = qrType ? qrType.replace('-', ' ').toUpperCase() : 'QR';
                output.innerHTML = `
                    <div class="preview-fake-wrap">
                        <div class="preview-fake-qr" aria-hidden="true">
                            <span class="preview-fake-finder tl"></span>
                            <span class="preview-fake-finder tr"></span>
                            <span class="preview-fake-finder bl"></span>
                        </div>
                        <p class="preview-fake-label">${typeLabel} sample preview • not scannable</p>
                    </div>
                `;
            },

            async renderLivePreview() {
                const output = document.getElementById('live-preview-output');
                const meta = document.getElementById('live-preview-meta');
                if (!output || !meta) {
                    return;
                }

                try {
                    const { qrType, data } = this.getQRInputData(false);
                    if (!qrType) {
                        this.livePreviewQrCode = null;
                        meta.textContent = 'IPHONE PREVIEW';
                        output.innerHTML = '';
                        return;
                    }
                    const qrTypeLabel = qrType.replace('-', ' ').toUpperCase();
                    meta.textContent = `IPHONE PREVIEW • ${qrTypeLabel}`;

                    if (!data) {
                        this.livePreviewQrCode = null;
                        this.renderPreviewPlaceholder(qrType);
                        return;
                    }

                    const options = this.buildQRCodeOptions(data, {
                        width: 208,
                        height: 208,
                        imageMargin: 10
                    });

                    if (!this.livePreviewQrCode) {
                        output.innerHTML = '';
                        this.livePreviewQrCode = new QRCodeStyling(options);
                        await this.livePreviewQrCode.append(output);
                        return;
                    }

                    this.livePreviewQrCode.update(options);
                } catch (_error) {
                    this.livePreviewQrCode = null;
                    this.renderPreviewPlaceholder();
                }
            },
            
            // Generate QR code
            async generateQR() {
                try {
                    // Show loading
                    const loading = document.getElementById('qr-loading');
                    loading.style.display = 'block';
                    
                    const { qrType, data, details } = this.getQRInputData(true);
                    const styleValues = this.getQRStyleValues();
                    
                    // Create QR code
                    this.qrCode = new QRCodeStyling(this.buildQRCodeOptions(data, {
                        width: 500,
                        height: 500,
                        imageMargin: 20,
                        styleValues: styleValues
                    }));
                    
                    // Render QR code
                    const container = document.getElementById('output');
                    container.innerHTML = '';
                    await this.qrCode.append(container);
                    
                    // Show output container
                    document.getElementById('output-container').classList.remove('d-none');
                    document.getElementById('export-options').classList.remove('d-none');
                    this.menuPosterDataUrl = null;
                    const qrTypeLabel = qrType === 'restaurant-menu'
                        ? 'RESTAURANT MENU'
                        : qrType.replace('-', ' ').toUpperCase();
                    
                    // Show info
                    document.getElementById('output-info').innerHTML = `
                        <div class="alert alert-info mt-3">
                            <strong>QR Info:</strong> Type: ${qrTypeLabel} | 
                            Size: 500x500px | Error Correction: ${document.getElementById('error-correction').value} |
                            <button class="btn btn-sm btn-outline-info ms-2" id="analyze-current">
                                <i class="bi bi-graph-up"></i> Analyze
                            </button>
                        </div>
                    `;

                    if (qrType === 'restaurant-menu' && details) {
                        if (details.hostedUrl) {
                            document.getElementById('output-info').insertAdjacentHTML('beforeend', `
                                <div class="alert alert-success mt-2 mb-0">
                                    Hosted Menu URL: <a href="${details.hostedUrl}" target="_blank" rel="noopener">${details.hostedUrl}</a>
                                </div>
                            `);
                        }
                        await this.renderRestaurantMenuPoster(details);
                    }
                    
                    // Add to history if auto-save is enabled
                    if (this.settings.autoSave) {
                        const historySettings = {
                            qrType: qrType,
                            dotStyle: document.getElementById('dot-style').value,
                            cornerStyle: document.getElementById('corner-style').value,
                            colors: {
                                start: styleValues.startColor,
                                middle: styleValues.middleColor,
                                end: styleValues.endColor,
                                corners: styleValues.cornersColor
                            }
                        };

                        if (qrType === 'restaurant-menu' && details) {
                            historySettings.menu = {
                                template: details.template,
                                name: details.restaurantName,
                                itemCount: details.items.length,
                                hostedEnabled: details.hostedEnabled,
                                hostedUrl: details.hostedUrl || '',
                                publicToken: details.publicToken || '',
                                profile: details.profile,
                                actions: details.actions
                            };
                            historySettings.name = `${details.restaurantName} Menu QR`;
                        }

                        this.addToHistory({
                            type: 'qr',
                            data: data,
                            name: (qrType === 'restaurant-menu' && details?.restaurantName)
                                ? `${details.restaurantName} Menu QR`
                                : `${qrTypeLabel} QR Code`,
                            settings: historySettings
                        });
                    }
                    
                    // Show success toast
                    this.showToast('QR code generated successfully!', 'success');
                    this.createConfetti();
                    
                    // Add event listener for analyze button
                    document.getElementById('analyze-current').addEventListener('click', () => {
                        this.analyzeQR(data);
                    });
                    
                } catch (error) {
                    this.showToast(error.message, 'error');
                } finally {
                    document.getElementById('qr-loading').style.display = 'none';
                }
            },
            
            // Generate barcode
            generateBarcode() {
                try {
                    if (!this.canUseFeature('barcode')) {
                        throw new Error('Your current plan does not include barcode.');
                    }

                    const text = document.getElementById('barcode-text').value.trim();
                    const format = document.getElementById('barcode-format').value;
                    
                    if (!text) throw new Error('Please enter data');
                    
                    // Validate barcode formats
                    if (format === 'EAN13' && !/^\d{13}$/.test(text)) {
                        throw new Error('EAN-13 requires exactly 13 digits');
                    }
                    if (format === 'EAN8' && !/^\d{8}$/.test(text)) {
                        throw new Error('EAN-8 requires exactly 8 digits');
                    }
                    if (format === 'UPC' && !/^\d{12}$/.test(text)) {
                        throw new Error('UPC-A requires exactly 12 digits');
                    }
                    
                    // Show loading
                    document.getElementById('barcode-loading').style.display = 'block';
                    
                    // Generate barcode
                    const container = document.getElementById('output');
                    container.innerHTML = `<svg id="barcode-svg"></svg>`;
                    
                    JsBarcode("#barcode-svg", text, {
                        format: format,
                        lineColor: document.getElementById('barcode-color').value,
                        width: parseFloat(document.getElementById('barcode-width').value),
                        height: parseInt(document.getElementById('barcode-height').value),
                        fontSize: 24,
                        background: document.getElementById('barcode-bg').value,
                        displayValue: document.getElementById('show-text').checked
                    });
                    
                    // Show output
                    document.getElementById('output-container').classList.remove('d-none');
                    document.getElementById('export-options').classList.add('d-none');
                    document.getElementById('barcode-export').classList.remove('d-none');
                    
                    // Add to history
                    if (this.settings.autoSave) {
                        this.addToHistory({
                            type: 'barcode',
                            data: text,
                            name: `${format} Barcode`,
                            format: format
                        });
                    }
                    
                    this.showToast('Barcode generated successfully!', 'success');
                    
                } catch (error) {
                    this.showToast(error.message, 'error');
                    document.getElementById('barcode-error').textContent = error.message;
                    document.getElementById('barcode-text').classList.add('is-invalid');
                } finally {
                    document.getElementById('barcode-loading').style.display = 'none';
                }
            },
            
            // Start scanner
            async startScanner() {
                try {
                    if (!this.canUseFeature('scanner')) {
                        throw new Error('Your current plan does not include scanner.');
                    }

                    if (!this.scanner) {
                        this.scanner = new Html5QrcodeScanner("reader", {
                            fps: 15,
                            qrbox: { width: 350, height: 350 },
                            formatsToSupport: this.getSupportedFormats()
                        }, false);
                    }
                    
                    document.getElementById('start-scan').classList.add('d-none');
                    document.getElementById('stop-scan').classList.remove('d-none');
                    document.getElementById('scan-progress').classList.remove('d-none');
                    
                    await this.scanner.render(
                        (decodedText) => {
                            this.handleScanResult(decodedText);
                        },
                        (error) => {
                            console.warn("Scan error:", error);
                        }
                    );
                    
                } catch (error) {
                    this.showToast('Failed to start scanner: ' + error.message, 'error');
                }
            },
            
            // Stop scanner
            stopScanner() {
                if (this.scanner) {
                    this.scanner.clear();
                    this.scanner = null;
                }
                document.getElementById('start-scan').classList.remove('d-none');
                document.getElementById('stop-scan').classList.add('d-none');
                document.getElementById('scan-progress').classList.add('d-none');
                this.showToast('Scanner stopped', 'info');
            },
            
            // Handle scan result
            handleScanResult(decodedText) {
                const resultContent = document.getElementById('result-content');
                const resultActions = document.getElementById('result-actions');
                
                // Format the result
                let formattedResult = decodedText;
                let type = 'unknown';
                
                if (decodedText.startsWith('http')) {
                    type = 'url';
                    formattedResult = `<a href="${decodedText}" target="_blank" class="text-decoration-none">${decodedText}</a>`;
                } else if (decodedText.startsWith('WIFI:')) {
                    type = 'wifi';
                    formattedResult = this.parseWiFiQR(decodedText);
                } else if (decodedText.startsWith('BEGIN:VCARD')) {
                    type = 'vcard';
                    formattedResult = this.parseVCard(decodedText);
                } else if (/^\d{8,13}$/.test(decodedText)) {
                    type = 'barcode';
                    formattedResult = `<strong>Barcode:</strong> ${decodedText}`;
                } else {
                    formattedResult = `<pre class="mb-0">${decodedText}</pre>`;
                }
                
                resultContent.innerHTML = `
                    <div class="alert alert-success">
                        <i class="bi bi-check-circle-fill"></i> <strong>Successfully scanned!</strong>
                        <div class="mt-2">${formattedResult}</div>
                    </div>
                `;
                
                resultActions.classList.remove('d-none');
                
                // Add to scan history
                const scanHistory = document.getElementById('scan-history');
                const historyItem = document.createElement('div');
                historyItem.className = 'list-group-item';
                historyItem.innerHTML = `
                    <small>${new Date().toLocaleTimeString()}</small>
                    <div>${decodedText.substring(0, 50)}${decodedText.length > 50 ? '...' : ''}</div>
                `;
                scanHistory.prepend(historyItem);
                
                // Play sound if enabled
                if (this.settings.enableSounds) {
                    this.playSound('success');
                }
                
                // Auto-open URLs
                if (type === 'url') {
                    setTimeout(() => {
                        if (confirm('Open this link in new tab?')) {
                            window.open(decodedText, '_blank');
                        }
                    }, 1000);
                }
                
                // Add to history
                this.addToHistory({
                    type: 'scanned',
                    data: decodedText,
                    name: `Scanned ${type}`,
                    scanType: type
                });
            },
            
            // Parse WiFi QR
            parseWiFiQR(data) {
                const parts = data.substring(5).split(';');
                const wifi = {};
                parts.forEach(part => {
                    const [key, value] = part.split(':');
                    if (key && value) wifi[key] = value;
                });
                
                return `
                    <strong>WiFi Network:</strong><br>
                    SSID: ${wifi.S || 'Unknown'}<br>
                    Password: ${wifi.P ? '&bull;&bull;&bull;&bull;&bull;&bull;&bull;&bull;' : 'None'}<br>
                    Encryption: ${wifi.T || 'Unknown'}<br>
                    Hidden: ${wifi.H === 'true' ? 'Yes' : 'No'}
                `;
            },
            
            // Parse vCard
            parseVCard(data) {
                const lines = data.split('\n');
                const vcard = {};
                
                lines.forEach(line => {
                    const [key, value] = line.split(':');
                    if (key && value) {
                        vcard[key] = value;
                    }
                });
                
                return `
                    <strong>Contact Card:</strong><br>
                    Name: ${vcard.N || 'Unknown'}<br>
                    Email: ${vcard.EMAIL || 'Unknown'}<br>
                    Phone: ${vcard.TEL || 'Unknown'}<br>
                    Organization: ${vcard.ORG || 'Unknown'}
                `;
            },
            
            // Get supported formats for scanner
            getSupportedFormats() {
                const scanType = document.getElementById('scan-type').value;
                switch(scanType) {
                    case 'qr':
                        return [Html5QrcodeSupportedFormats.QR_CODE];
                    case 'barcode':
                        return [
                            Html5QrcodeSupportedFormats.CODE_128,
                            Html5QrcodeSupportedFormats.EAN_13,
                            Html5QrcodeSupportedFormats.EAN_8,
                            Html5QrcodeSupportedFormats.UPC_A,
                            Html5QrcodeSupportedFormats.UPC_E,
                            Html5QrcodeSupportedFormats.CODE_39
                        ];
                    default:
                        return Html5QrcodeScanner.SUPPORTED_FORMATS;
                }
            },
            
            // Upload image to scan
            uploadImageToScan() {
                const input = document.createElement('input');
                input.type = 'file';
                input.accept = 'image/*';
                
                input.onchange = async (e) => {
                    const file = e.target.files[0];
                    if (!file) return;
                    
                    const reader = new FileReader();
                    reader.onload = async (event) => {
                        try {
                            const imageData = event.target.result;
                            
                            // Create temporary scanner for file decoding
                            const fileScanner = new Html5Qrcode("reader");
                            const decodedText = await fileScanner.scanFile(imageData, false);
                            
                            this.handleScanResult(decodedText);
                            
                        } catch (error) {
                            this.showToast('No QR/barcode found in image', 'error');
                        }
                    };
                    reader.readAsDataURL(file);
                };
                
                input.click();
            },
            
            // Detect available cameras
            async detectCameras() {
                try {
                    const devices = await navigator.mediaDevices.enumerateDevices();
                    const videoDevices = devices.filter(device => device.kind === 'videoinput');
                    
                    const cameraSelect = document.getElementById('camera-select');
                    cameraSelect.innerHTML = '<option value="auto">Auto-select</option>';
                    
                    videoDevices.forEach((device, index) => {
                        const option = document.createElement('option');
                        option.value = device.deviceId;
                        option.text = device.label || `Camera ${index + 1}`;
                        cameraSelect.appendChild(option);
                    });
                    
                } catch (error) {
                    console.warn('Could not enumerate cameras:', error);
                }
            },
            
            // Switch batch method
            switchBatchMethod(method) {
                document.querySelectorAll('.batch-section').forEach(section => {
                    section.classList.add('d-none');
                });
                document.getElementById(`batch-${method}`).classList.remove('d-none');
            },
            
            // Add batch item
            addBatchItem() {
                const input = document.getElementById('batch-item-input');
                const value = input.value.trim();
                
                if (!value) {
                    this.showToast('Please enter a value', 'error');
                    return;
                }
                
                const itemsList = document.getElementById('batch-items-list');
                const itemId = Date.now();
                
                const itemHTML = `
                    <div class="batch-item" data-id="${itemId}">
                        <div class="d-flex justify-content-between align-items-center">
                            <div style="flex: 1; overflow: hidden;">
                                <span class="text-truncate d-block">${value}</span>
                            </div>
                            <div class="btn-group btn-group-sm ms-2">
                                <button class="btn btn-outline-secondary edit-item" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <button class="btn btn-outline-danger remove-item" title="Remove">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                `;
                
                itemsList.insertAdjacentHTML('beforeend', itemHTML);
                this.currentBatch.push({ id: itemId, data: value });
                input.value = '';
                
                // Add event listeners
                const newItem = itemsList.lastElementChild;
                newItem.querySelector('.remove-item').addEventListener('click', () => {
                    this.removeBatchItem(itemId);
                });
                
                newItem.querySelector('.edit-item').addEventListener('click', () => {
                    this.editBatchItem(itemId, value);
                });
                
                this.showToast('Item added to batch', 'success');
            },
            
            // Remove batch item
            removeBatchItem(id) {
                this.currentBatch = this.currentBatch.filter(item => item.id !== id);
                document.querySelector(`.batch-item[data-id="${id}"]`).remove();
            },
            
            // Edit batch item
            editBatchItem(id, currentValue) {
                const newValue = prompt('Edit item:', currentValue);
                if (newValue !== null && newValue.trim()) {
                    const item = this.currentBatch.find(item => item.id === id);
                    if (item) {
                        item.data = newValue.trim();
                        const itemEl = document.querySelector(`.batch-item[data-id="${id}"] span`);
                        itemEl.textContent = newValue.trim();
                    }
                }
            },
            
            // Handle CSV upload
            handleCSVUpload(e) {
                const file = e.target.files[0];
                if (!file) return;
                
                const reader = new FileReader();
                reader.onload = (event) => {
                    const csvData = event.target.result;
                    const lines = csvData.split('\n');
                    const preview = document.getElementById('csv-preview');
                    
                    this.currentBatch = [];
                    let previewHTML = '<div class="list-group">';
                    
                    lines.slice(0, 10).forEach((line, index) => {
                        const parts = line.split(',');
                        if (parts[0] && parts[0].trim()) {
                            const data = parts[0].trim();
                            const name = parts[1] ? parts[1].trim() : `item_${index + 1}`;
                            
                            this.currentBatch.push({ id: index, data, name });
                            previewHTML += `
                                <div class="list-group-item">
                                    <small>${name}:</small> ${data}
                                </div>
                            `;
                        }
                    });
                    
                    previewHTML += '</div>';
                    
                    if (lines.length > 10) {
                        previewHTML += `<div class="mt-2 text-muted">... and ${lines.length - 10} more items</div>`;
                    }
                    
                    preview.innerHTML = previewHTML;
                    this.showToast(`Loaded ${this.currentBatch.length} items from CSV`, 'success');
                };
                
                reader.readAsText(file);
            },
            
            // Toggle custom prefix
            toggleCustomPrefix(value) {
                const container = document.getElementById('custom-prefix-container');
                container.classList.toggle('d-none', value !== 'custom');
            },
            
            // Generate batch
            async generateBatch() {
                try {
                    if (!this.canUseFeature('batch')) {
                        throw new Error('Your current plan does not include batch generation.');
                    }

                    // Get batch data
                    const method = document.getElementById('batch-method').value;
                    let batchData = [];
                    
                    switch(method) {
                        case 'manual':
                            batchData = this.currentBatch;
                            break;
                        case 'csv':
                            batchData = this.currentBatch;
                            break;
                        case 'text':
                            const text = document.getElementById('batch-text-input').value;
                            batchData = text.split('\n')
                                .filter(line => line.trim())
                                .map((line, index) => ({ id: index, data: line.trim() }));
                            break;
                    }
                    
                    if (batchData.length === 0) {
                        throw new Error('No data to generate');
                    }
                    
                    if (batchData.length > 100) {
                        if (!confirm(`You're about to generate ${batchData.length} codes. This may take a while. Continue?`)) {
                            return;
                        }
                    }
                    
                    // Show loading
                    const loading = document.getElementById('batch-loading');
                    loading.style.display = 'block';
                    
                    // Generate naming pattern
                    const naming = document.getElementById('batch-naming').value;
                    const customPrefix = document.getElementById('custom-prefix').value || 'qrcode_';
                    
                    // Generate QR codes
                    const format = document.getElementById('batch-format').value;
                    const applyStyle = document.getElementById('batch-apply-style').checked;
                    
                    const preview = document.getElementById('batch-preview');
                    preview.innerHTML = '<h5>Generating batch...</h5><div class="row" id="batch-results"></div>';
                    
                    const resultsContainer = document.getElementById('batch-results');
                    const generatedFiles = [];
                    
                    for (let i = 0; i < batchData.length; i++) {
                        const item = batchData[i];
                        
                        // Update progress
                        const progress = ((i + 1) / batchData.length) * 100;
                        loading.style.width = `${progress}%`;
                        
                        // Generate QR code
                        const qrCode = new QRCodeStyling({
                            width: 300,
                            height: 300,
                            data: item.data,
                            margin: 10,
                            qrOptions: { errorCorrectionLevel: 'H' }
                        });
                        
                        // Generate file name
                        let fileName;
                        switch(naming) {
                            case 'sequential':
                                fileName = `${i + 1}`;
                                break;
                            case 'custom':
                                fileName = `${customPrefix}${i + 1}`;
                                break;
                            default:
                                fileName = item.data.substring(0, 30).replace(/[^a-z0-9]/gi, '_').toLowerCase();
                        }
                        
                        // Generate QR as canvas
                        const canvas = await qrCode.getCanvas();
                        
                        // Add to preview
                        resultsContainer.innerHTML += `
                            <div class="col-6 col-md-4 col-lg-3 mb-3">
                                <div class="card">
                                    <img src="${canvas.toDataURL()}" class="card-img-top" alt="QR Code">
                                    <div class="card-body p-2">
                                        <small class="text-truncate d-block">${item.data.substring(0, 30)}${item.data.length > 30 ? '...' : ''}</small>
                                        <button class="btn btn-sm btn-outline-primary mt-1 download-single" data-index="${i}">
                                            <i class="bi bi-download"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        `;
                        
                        // Store for batch download
                        generatedFiles.push({
                            name: `${fileName}.${format}`,
                            data: canvas.toDataURL(),
                            canvas: canvas
                        });
                    }
                    
                    // Show download button
                    document.getElementById('download-batch').classList.remove('d-none');
                    
                    // Add event listeners for single downloads
                    document.querySelectorAll('.download-single').forEach(btn => {
                        btn.addEventListener('click', (e) => {
                            const index = parseInt(e.target.closest('button').getAttribute('data-index'));
                            this.downloadSingleBatchItem(generatedFiles[index]);
                        });
                    });
                    
                    // Store generated files for batch download
                    this.generatedBatchFiles = generatedFiles;
                    
                    this.showToast(`Generated ${batchData.length} QR codes`, 'success');
                    
                } catch (error) {
                    this.showToast(error.message, 'error');
                } finally {
                    document.getElementById('batch-loading').style.display = 'none';
                }
            },
            
            // Download single batch item
            downloadSingleBatchItem(file) {
                const link = document.createElement('a');
                link.href = file.data;
                link.download = file.name;
                link.click();
            },
            
            // Download batch as ZIP
            async downloadBatchAsZip() {
                if (!this.generatedBatchFiles || this.generatedBatchFiles.length === 0) {
                    this.showToast('No batch files to download', 'error');
                    return;
                }
                
                try {
                    const zip = new JSZip();
                    
                    // Add each file to zip
                    this.generatedBatchFiles.forEach(file => {
                        const base64Data = file.data.split(',')[1];
                        zip.file(file.name, base64Data, { base64: true });
                    });
                    
                    // Generate and download zip
                    const content = await zip.generateAsync({ type: 'blob' });
                    saveAs(content, 'qrcode_batch.zip');
                    
                    this.showToast('Batch downloaded as ZIP', 'success');
                    
                } catch (error) {
                    this.showToast('Failed to create ZIP: ' + error.message, 'error');
                }
            },
            
            // Show tab
            showTab(tabId) {
                // Stop scanner if leaving scanner tab
                if (tabId !== 'scanner' && this.scanner) {
                    this.stopScanner();
                }
                
                // Update UI based on tab
                switch(tabId) {
                    case 'analyze':
                        this.updateAnalyticsDisplay();
                        break;
                    case 'history':
                        this.updateHistoryDisplay();
                        break;
                    case 'batch':
                        if (this.currentBatch.length === 0) {
                            this.switchBatchMethod('manual');
                        }
                        break;
                }
            },
            
            // Clear history
            async clearHistory() {
                if (confirm('Are you sure you want to clear all history?')) {
                    const serverIds = this.history
                        .filter((item) => item.serverId)
                        .map((item) => item.serverId);

                    this.history = [];
                    this.selectedHistoryIds.clear();
                    this.saveHistory();
                    this.updateHistoryDisplay();
                    this.updateAnalyticsDisplay();

                    if (serverIds.length > 0) {
                        const deletions = await Promise.allSettled(
                            serverIds.map((serverId) => this.apiRequest(`/qr-history/${serverId}`, {
                                method: 'DELETE',
                                headers: {
                                    'X-CSRF-TOKEN': this.getCsrfToken()
                                }
                            }))
                        );

                        const failed = deletions.filter((result) => result.status === 'rejected').length;
                        if (failed > 0) {
                            this.showToast(`History cleared locally. ${failed} server delete(s) failed.`, 'warning');
                            return;
                        }
                    }

                    this.showToast('History cleared', 'info');
                }
            },
            
            // Export history
            exportHistory() {
                const dataStr = JSON.stringify(this.history, null, 2);
                const dataBlob = new Blob([dataStr], { type: 'application/json' });
                saveAs(dataBlob, 'multicode_history.json');
                this.showToast('History exported', 'success');
            },
            
            // Download QR in various formats
            async downloadQR(format) {
                if (!this.qrCode) {
                    this.showToast('No QR code to download', 'error');
                    return;
                }
                
                try {
                    switch(format) {
                        case 'png':
                            this.qrCode.download({ name: 'custom-qr-code', extension: 'png' });
                            break;
                        case 'svg':
                            // Get SVG data (this depends on qr-code-styling library support)
                            const svgData = await this.qrCode.getRawData('svg');
                            const blob = new Blob([svgData], { type: 'image/svg+xml' });
                            saveAs(blob, 'custom-qr-code.svg');
                            break;
                        case 'jpg':
                            const canvas = await this.qrCode.getCanvas();
                            const jpgUrl = canvas.toDataURL('image/jpeg', 0.9);
                            const link = document.createElement('a');
                            link.href = jpgUrl;
                            link.download = 'custom-qr-code.jpg';
                            link.click();
                            break;
                        case 'pdf':
                            const { jsPDF } = window.jspdf;
                            const pdfCanvas = await this.qrCode.getCanvas();
                            const pdf = new jsPDF();
                            const imgData = pdfCanvas.toDataURL('image/png');
                            pdf.addImage(imgData, 'PNG', 10, 10, 180, 180);
                            pdf.save('custom-qr-code.pdf');
                            break;
                    }
                    
                    this.showToast(`QR code downloaded as ${format.toUpperCase()}`, 'success');
                    
                } catch (error) {
                    this.showToast(`Failed to download as ${format}: ${error.message}`, 'error');
                }
            },
            
            // Copy to clipboard
            async copyToClipboard() {
                if (!this.qrCode) {
                    this.showToast('No QR code to copy', 'error');
                    return;
                }
                
                try {
                    const canvas = await this.qrCode.getCanvas();
                    canvas.toBlob(async (blob) => {
                        try {
                            await navigator.clipboard.write([
                                new ClipboardItem({
                                    [blob.type]: blob
                                })
                            ]);
                            this.showToast('QR code copied to clipboard', 'success');
                        } catch (err) {
                            // Fallback for browsers that don't support copying images
                            canvas.toBlob((blob) => {
                                const item = new ClipboardItem({ [blob.type]: blob });
                                navigator.clipboard.write([item]).then(() => {
                                    this.showToast('QR code copied to clipboard', 'success');
                                });
                            });
                        }
                    });
                } catch (error) {
                    this.showToast('Failed to copy to clipboard', 'error');
                }
            },
            
            // Analyze QR code
            analyzeQR(data) {
                const analysisContent = document.getElementById('analysis-content');
                
                // Calculate stats
                const charCount = data.length;
                const byteSize = new Blob([data]).size;
                const qrVersion = this.estimateQRVersion(data);
                const errorCorrection = document.getElementById('error-correction').value;
                
                // Determine content type
                let contentType = 'Unknown';
                if (data.startsWith('http')) contentType = 'URL';
                else if (data.startsWith('WIFI:')) contentType = 'WiFi Configuration';
                else if (data.startsWith('BEGIN:VCARD')) contentType = 'Contact Card (vCard)';
                else if (data.startsWith('TEL:')) contentType = 'Phone Call';
                else if (data.startsWith('MATMSG:')) contentType = 'Email';
                else if (data.startsWith('SMSTO:')) contentType = 'SMS';
                else if (data.includes('wa.me/')) contentType = 'WhatsApp';
                else if (data.startsWith('geo:')) contentType = 'Location';
                else if (data.startsWith('MENU:')) contentType = 'Restaurant Menu';
                else if (/^[\w\s.,!?]+$/.test(data)) contentType = 'Plain Text';
                else if (/^[\d]+$/.test(data)) contentType = 'Numeric';
                
                analysisContent.innerHTML = `
                    <div class="row">
                        <div class="col-md-6">
                            <div class="card mb-3">
                                <div class="card-header"><strong>Content Analysis</strong></div>
                                <div class="card-body">
                                    <p><strong>Type:</strong> ${contentType}</p>
                                    <p><strong>Characters:</strong> ${charCount}</p>
                                    <p><strong>Size:</strong> ${byteSize} bytes</p>
                                    <p><strong>QR Version:</strong> ${qrVersion}</p>
                                    <p><strong>Error Correction:</strong> ${errorCorrection}</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card mb-3">
                                <div class="card-header"><strong>Scan Reliability</strong></div>
                                <div class="card-body">
                                    <div class="mb-2">
                                        <strong>Logo Size:</strong> 
                                        <span class="badge ${parseInt(document.getElementById('logo-size').value) > 40 ? 'bg-warning' : 'bg-success'}">
                                            ${document.getElementById('logo-size').value}%
                                        </span>
                                        ${parseInt(document.getElementById('logo-size').value) > 40 ? '(May affect scanning)' : '(Good)'}
                                    </div>
                                    <div class="mb-2">
                                        <strong>Error Correction:</strong> 
                                        <span class="badge ${errorCorrection === 'H' ? 'bg-success' : 'bg-warning'}">
                                            ${errorCorrection}
                                        </span>
                                        ${errorCorrection === 'H' ? '(Best)' : '(Good)'}
                                    </div>
                                    <div class="mb-2">
                                        <strong>Contrast:</strong> 
                                        <span class="badge bg-success">Good</span>
                                    </div>
                                    <div>
                                        <strong>Estimated Scan Success:</strong> 
                                        <div class="progress mt-1">
                                            <div class="progress-bar bg-success" style="width: 95%">95%</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-header"><strong>Content Preview</strong></div>
                        <div class="card-body">
                            <pre style="max-height: 200px; overflow: auto;">${data}</pre>
                        </div>
                    </div>
                `;
                
                const modal = new bootstrap.Modal(document.getElementById('analysisModal'));
                modal.show();
            },
            
            // Estimate QR version based on data length
            estimateQRVersion(data) {
                const length = data.length;
                if (length <= 25) return '1';
                if (length <= 47) return '2';
                if (length <= 77) return '3';
                if (length <= 114) return '4';
                if (length <= 154) return '5';
                if (length <= 195) return '6';
                if (length <= 224) return '7';
                if (length <= 279) return '8';
                if (length <= 335) return '9';
                return '10+';
            },
            
            // Show toast notification
            showToast(message, type = 'info') {
                const toastContainer = document.querySelector('.toast-container');
                const toastId = 'toast-' + Date.now();
                
                const toastHTML = `
                    <div id="${toastId}" class="toast align-items-center text-bg-${type} border-0" role="alert">
                        <div class="d-flex">
                            <div class="toast-body">
                                <i class="bi ${this.getToastIcon(type)} me-2"></i>
                                ${message}
                            </div>
                            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
                        </div>
                    </div>
                `;
                
                toastContainer.insertAdjacentHTML('beforeend', toastHTML);
                
                const toastEl = document.getElementById(toastId);
                const toast = new bootstrap.Toast(toastEl, {
                    autohide: true,
                    delay: 3000
                });
                
                toast.show();
                
                // Remove after hide
                toastEl.addEventListener('hidden.bs.toast', () => {
                    toastEl.remove();
                });
            },
            
            // Get icon for toast type
            getToastIcon(type) {
                switch(type) {
                    case 'success': return 'bi-check-circle-fill';
                    case 'error': return 'bi-exclamation-triangle-fill';
                    case 'warning': return 'bi-exclamation-circle-fill';
                    case 'info': return 'bi-info-circle-fill';
                    default: return 'bi-info-circle';
                }
            },
            
            // Create confetti effect
            createConfetti() {
                if (!this.settings.enableSounds) return;
                
                const colors = ['#102a43', '#185a62', '#b08d57', '#2f855a', '#f59e0b'];
                
                for (let i = 0; i < 50; i++) {
                    const confetti = document.createElement('div');
                    confetti.className = 'confetti';
                    confetti.style.left = Math.random() * 100 + 'vw';
                    confetti.style.background = colors[Math.floor(Math.random() * colors.length)];
                    confetti.style.opacity = '1';
                    document.body.appendChild(confetti);
                    
                    // Animation
                    const animation = confetti.animate([
                        { 
                            transform: 'translateY(0) rotate(0deg)',
                            opacity: 1 
                        },
                        { 
                            transform: `translateY(${window.innerHeight}px) rotate(${Math.random() * 360}deg)`,
                            opacity: 0 
                        }
                    ], {
                        duration: 1000 + Math.random() * 2000,
                        easing: 'cubic-bezier(0.215, 0.61, 0.355, 1)'
                    });
                    
                    animation.onfinish = () => confetti.remove();
                }
            },
            
            // Play sound
            playSound(type) {
                const audioContext = new (window.AudioContext || window.webkitAudioContext)();
                const oscillator = audioContext.createOscillator();
                const gainNode = audioContext.createGain();
                
                oscillator.connect(gainNode);
                gainNode.connect(audioContext.destination);
                
                switch(type) {
                    case 'success':
                        oscillator.frequency.setValueAtTime(523.25, audioContext.currentTime); // C5
                        oscillator.frequency.setValueAtTime(659.25, audioContext.currentTime + 0.1); // E5
                        oscillator.frequency.setValueAtTime(783.99, audioContext.currentTime + 0.2); // G5
                        gainNode.gain.setValueAtTime(0.3, audioContext.currentTime);
                        gainNode.gain.exponentialRampToValueAtTime(0.01, audioContext.currentTime + 0.5);
                        oscillator.start(audioContext.currentTime);
                        oscillator.stop(audioContext.currentTime + 0.5);
                        break;
                }
            },
            
            // Undo
            undo() {
                if (this.undoStack.length > 0) {
                    const state = this.undoStack.pop();
                    this.redoStack.push(this.getCurrentState());
                    this.restoreState(state);
                    this.showToast('Undo', 'info');
                }
            },
            
            // Redo
            redo() {
                if (this.redoStack.length > 0) {
                    const state = this.redoStack.pop();
                    this.undoStack.push(this.getCurrentState());
                    this.restoreState(state);
                    this.showToast('Redo', 'info');
                }
            },
            
            // Get current state
            getCurrentState() {
                // This would save the current form state
                // Implementation depends on what you want to save
                return {
                    timestamp: Date.now(),
                    // Add form field values here
                };
            },
            
            // Restore state
            restoreState(state) {
                // Restore form fields from state
                console.log('Restoring state:', state);
            }
        };
        
        // Initialize when DOM is loaded
        document.addEventListener('DOMContentLoaded', () => {
            MultiCodeTool.init();
        });
    </script>
    
    <!-- PWA Service Worker Registration -->
    <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => {
                navigator.serviceWorker.register('sw.js').then(registration => {
                    console.log('ServiceWorker registered: ', registration);
                }).catch(registrationError => {
                    console.log('ServiceWorker registration failed: ', registrationError);
                });
            });
        }
    </script>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>


