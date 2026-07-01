<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'LinkedIn Clone')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: -apple-system, system-ui, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background: #f3f2ef;
            min-height: 100vh;
            color: #191919;
        }

        /* ── TOP NAV ── */
        .auth-topbar {
            background: #fff;
            border-bottom: 1px solid #e0dfdc;
            padding: 12px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .auth-topbar-right {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            color: #666;
        }

        /* ── CARD ── */
        .auth-card {
            background: #fff;
            border-radius: 8px;
            border: 1px solid #e0dfdc;
            box-shadow: 0 4px 24px rgba(0,0,0,.08);
            width: 100%;
            max-width: 500px;
            margin: 32px auto;
            overflow: hidden;
        }

        .auth-card-body { padding: 32px 36px 28px; }

        @media (max-width: 576px) {
            .auth-card { margin: 16px; border-radius: 8px; }
            .auth-card-body { padding: 24px 20px 20px; }
        }

        /* ── STEP INDICATOR ── */
        .step-bar {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0;
            padding: 20px 36px 0;
        }

        .step-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 6px;
            flex: 1;
            max-width: 120px;
        }

        .step-circle {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            font-weight: 700;
            border: 2px solid #ccc;
            color: #ccc;
            background: #fff;
            position: relative;
            z-index: 1;
            transition: all .2s;
        }

        .step-circle.done   { background: #0a66c2; border-color: #0a66c2; color: #fff; }
        .step-circle.active { background: #fff; border-color: #0a66c2; color: #0a66c2; }

        .step-label {
            font-size: 11px;
            font-weight: 600;
            color: #aaa;
            white-space: nowrap;
        }
        .step-label.active { color: #0a66c2; }
        .step-label.done   { color: #0a66c2; }

        .step-line {
            flex: 1;
            height: 2px;
            background: #e0dfdc;
            margin-bottom: 22px;
            transition: background .2s;
            max-width: 60px;
        }

        .step-line.done { background: #0a66c2; }

        /* ── FORM FIELDS ── */
        .li-input-wrap {
            position: relative;
            margin-bottom: 16px;
        }

        .li-input {
            width: 100%;
            border: 1.5px solid #b0b0b0;
            border-radius: 4px;
            font-size: 15px;
            padding: 22px 14px 8px;
            color: #191919;
            outline: none;
            background: #fff;
            transition: border-color .15s, box-shadow .15s;
            -webkit-appearance: none;
        }

        .li-input:focus {
            border-color: #0a66c2;
            box-shadow: 0 0 0 2px rgba(10,102,194,.15);
        }

        .li-input.is-invalid { border-color: #cc1016; }
        .li-input.is-invalid:focus { box-shadow: 0 0 0 2px rgba(204,16,22,.15); }

        .li-input-label {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 15px;
            color: #666;
            pointer-events: none;
            transition: all .15s;
            background: transparent;
        }

        .li-input:focus ~ .li-input-label,
        .li-input:not(:placeholder-shown) ~ .li-input-label {
            top: 10px;
            transform: none;
            font-size: 11px;
            font-weight: 600;
            color: #0a66c2;
        }

        .li-input.is-invalid ~ .li-input-label { color: #cc1016; }

        .li-input-icon {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #666;
            cursor: pointer;
            font-size: 18px;
            padding: 0;
        }

        .field-error {
            color: #cc1016;
            font-size: 12px;
            margin-top: -10px;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .field-hint {
            color: #666;
            font-size: 12px;
            margin-top: -10px;
            margin-bottom: 12px;
        }

        /* Password strength */
        .pwd-strength {
            display: flex;
            gap: 4px;
            margin-top: -10px;
            margin-bottom: 12px;
        }

        .pwd-bar {
            flex: 1;
            height: 3px;
            border-radius: 2px;
            background: #e0dfdc;
            transition: background .2s;
        }

        /* Username check badge */
        .username-status {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 18px;
        }

        /* ── BUTTONS ── */
        .btn-li {
            width: 100%;
            border-radius: 24px;
            font-weight: 600;
            font-size: 16px;
            padding: 12px;
            cursor: pointer;
            border: none;
            transition: all .15s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-li-primary { background: #0a66c2; color: #fff; }
        .btn-li-primary:hover { background: #004182; }
        .btn-li-primary:disabled { background: #a9c7e8; cursor: not-allowed; }

        .btn-li-outline {
            background: #fff;
            color: #0a66c2;
            border: 1.5px solid #0a66c2 !important;
        }
        .btn-li-outline:hover { background: #ebf0f8; }

        .btn-google {
            background: #fff;
            color: #191919;
            border: 1.5px solid #b0b0b0 !important;
        }
        .btn-google:hover { background: #f5f5f5; border-color: #888 !important; }

        /* ── DIVIDER ── */
        .auth-or {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #888;
            font-size: 13px;
            margin: 20px 0;
        }
        .auth-or::before, .auth-or::after {
            content: '';
            flex: 1;
            height: 1px;
            background: #e0dfdc;
        }

        /* ── LINKS ── */
        .auth-link { color: #0a66c2; font-weight: 600; text-decoration: none; }
        .auth-link:hover { text-decoration: underline; color: #004182; }

        /* ── VERIFICATION CARD ── */
        .verify-icon-wrap {
            width: 72px;
            height: 72px;
            border-radius: 50%;
            background: linear-gradient(135deg, #e8f0fb, #cce0f5);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 16px;
        }

        .verify-email-badge {
            background: #f3f2ef;
            border: 1px solid #e0dfdc;
            border-radius: 8px;
            padding: 14px 20px;
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 20px 0;
        }

        .code-input-row {
            display: flex;
            gap: 8px;
            justify-content: center;
            margin: 24px 0 8px;
        }

        .code-digit {
            width: 48px;
            height: 56px;
            border: 2px solid #b0b0b0;
            border-radius: 8px;
            text-align: center;
            font-size: 24px;
            font-weight: 700;
            color: #191919;
            outline: none;
            transition: border-color .15s;
            -webkit-appearance: none;
            caret-color: #0a66c2;
        }

        .code-digit:focus { border-color: #0a66c2; box-shadow: 0 0 0 2px rgba(10,102,194,.15); }

        /* ── FOOTER ── */
        .auth-footer {
            text-align: center;
            font-size: 11px;
            color: #888;
            padding: 16px 36px 24px;
            border-top: 1px solid #f3f2ef;
        }
        .auth-footer a { color: #888; text-decoration: none; }
        .auth-footer a:hover { text-decoration: underline; }

        /* ── RESEND TIMER ── */
        .resend-btn {
            background: none;
            border: none;
            color: #0a66c2;
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
            padding: 0;
        }
        .resend-btn:disabled { color: #888; cursor: not-allowed; }
    </style>
    @yield('styles')
</head>
<body>

<!-- Top Bar -->
<div class="auth-topbar">
    <a href="{{ url('/') }}" style="text-decoration:none;">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="36" height="36">
            <path fill="#0a66c2" d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 01-2.063-2.065 2.064 2.064 0 112.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
        </svg>
    </a>
    <div class="auth-topbar-right">
        @yield('topbar_right')
    </div>
</div>

<div class="px-3">
    @yield('content')
</div>

<!-- Footer -->
<div style="text-align:center;font-size:11px;color:#888;padding:24px 16px 32px;line-height:2;">
    <div class="d-flex justify-content-center flex-wrap gap-3">
        <a href="#" style="color:#888;text-decoration:none;">Help Center</a>
        <a href="#" style="color:#888;text-decoration:none;">Privacy &amp; Terms</a>
        <a href="#" style="color:#888;text-decoration:none;">Ad Choices</a>
        <a href="#" style="color:#888;text-decoration:none;">Advertising</a>
        <a href="#" style="color:#888;text-decoration:none;">Business Services</a>
    </div>
    <div style="margin-top:4px;">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="12" height="12" style="margin-right:3px;vertical-align:middle;">
            <path fill="#0a66c2" d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 01-2.063-2.065 2.064 2.064 0 112.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
        </svg>
        LinkedIn Clone &copy; {{ date('Y') }}
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@yield('scripts')
</body>
</html>
