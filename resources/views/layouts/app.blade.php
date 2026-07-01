<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'LinkedIn Clone')</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --li-blue: #0a66c2;
            --li-blue-dark: #004182;
            --li-green: #057642;
            --li-bg: #f3f2ef;
            --li-border: #e0dfdc;
            --li-text: #191919;
            --li-muted: #666666;
            --li-card: #ffffff;
        }

        *,
        *::before,
        *::after {
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, system-ui, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background-color: var(--li-bg);
            color: var(--li-text);
            font-size: 14px;
            line-height: 1.5;
        }

        /* ══════════════════════════════
           NAVBAR
        ══════════════════════════════ */
        .li-navbar {
            background: #fff;
            border-bottom: 1px solid var(--li-border);
            height: 52px;
            position: sticky;
            top: 0;
            z-index: 1030;
            box-shadow: 0 0 0 1px rgba(0, 0, 0, .06);
        }

        .li-search-wrap {
            position: relative;
        }

        .li-search-wrap .search-icon {
            position: absolute;
            left: 10px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--li-muted);
            font-size: 16px;
            pointer-events: none;
        }

        .li-search-bar {
            background: #eef3f8;
            border: 1px solid transparent;
            border-radius: 4px;
            padding: 7px 12px 7px 34px;
            font-size: 14px;
            width: 268px;
            transition: all .15s;
            color: var(--li-text);
        }

        .li-search-bar::placeholder {
            color: #888;
        }

        .li-search-bar:focus {
            outline: none;
            background: #fff;
            border-color: var(--li-blue);
            box-shadow: none;
            width: 300px;
        }

        /* Nav icon buttons */
        .nav-icon-btn {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: rgba(0, 0, 0, .55);
            font-size: 11px;
            font-weight: 400;
            line-height: 1.2;
            padding: 0 10px;
            height: 52px;
            text-decoration: none;
            position: relative;
            border: none;
            background: none;
            cursor: pointer;
            transition: color .12s;
            white-space: nowrap;
        }

        .nav-icon-btn i {
            font-size: 20px;
            margin-bottom: 3px;
            display: block;
        }

        .nav-icon-btn:hover {
            color: rgba(0, 0, 0, .9);
        }

        .nav-icon-btn.active {
            color: rgba(0, 0, 0, .9);
            font-weight: 600;
        }

        .nav-icon-btn.active::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 2px;
            background: rgba(0, 0, 0, .9);
        }

        /* Red notification badge */
        .nav-badge {
            position: absolute;
            top: 6px;
            right: 4px;
            background: #cc1016;
            color: #fff;
            font-size: 10px;
            font-weight: 700;
            min-width: 16px;
            height: 16px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0 4px;
            line-height: 1;
        }

        /* "Me" dropdown toggle */
        .nav-me-btn {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: rgba(0, 0, 0, .55);
            font-size: 11px;
            font-weight: 400;
            padding: 0 10px;
            height: 52px;
            border: none;
            background: none;
            cursor: pointer;
            gap: 2px;
            transition: color .12s;
        }

        .nav-me-btn:hover {
            color: rgba(0, 0, 0, .9);
        }

        .nav-me-btn .me-label {
            display: flex;
            align-items: center;
            gap: 2px;
            font-size: 11px;
        }

        .nav-sep {
            width: 1px;
            height: 24px;
            background: var(--li-border);
            margin: 0 4px;
            align-self: center;
        }

        /* Dropdown */
        .nav-dropdown {
            min-width: 220px;
            border: 1px solid var(--li-border);
            border-radius: 4px;
            box-shadow: 0 4px 24px rgba(0, 0, 0, .15);
            padding: 0;
            overflow: hidden;
        }

        .nav-dropdown .dropdown-item {
            font-size: 14px;
            padding: 10px 16px;
            color: var(--li-text);
        }

        .nav-dropdown .dropdown-item:hover {
            background: #f3f2ef;
        }

        /* ══════════════════════════════
           CARDS
        ══════════════════════════════ */
        .li-card {
            background: var(--li-card);
            border: 1px solid var(--li-border);
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 0 0 1px rgba(0, 0, 0, .04);
        }

        /* ══════════════════════════════
           BUTTONS
        ══════════════════════════════ */
        .btn-li-primary {
            background: var(--li-blue);
            color: #fff !important;
            border: 1.5px solid var(--li-blue);
            border-radius: 24px;
            font-weight: 600;
            padding: 5px 20px;
            font-size: 15px;
            line-height: 1.6;
            cursor: pointer;
            transition: background .15s;
            display: inline-block;
            text-align: center;
            text-decoration: none;
        }

        .btn-li-primary:hover {
            background: var(--li-blue-dark);
            border-color: var(--li-blue-dark);
        }

        .btn-li-outline {
            background: transparent;
            color: var(--li-blue) !important;
            border: 1.5px solid var(--li-blue);
            border-radius: 24px;
            font-weight: 600;
            padding: 5px 20px;
            font-size: 15px;
            line-height: 1.6;
            cursor: pointer;
            transition: background .15s;
            display: inline-block;
            text-align: center;
            text-decoration: none;
        }

        .btn-li-outline:hover {
            background: #ebf0f8;
        }

        .btn-connect {
            background: transparent;
            border: 1.5px solid #666;
            border-radius: 24px;
            color: #666;
            font-weight: 600;
            font-size: 14px;
            padding: 4px 14px;
            cursor: pointer;
            transition: all .15s;
            line-height: 1.5;
        }

        .btn-connect:hover {
            background: #f3f2ef;
            border-color: var(--li-text);
            color: var(--li-text);
        }

        .btn-follow {
            background: transparent;
            border: 1.5px solid var(--li-blue);
            border-radius: 24px;
            color: var(--li-blue);
            font-weight: 600;
            font-size: 14px;
            padding: 4px 14px;
            cursor: pointer;
            transition: background .15s;
        }

        .btn-follow:hover {
            background: #ebf0f8;
        }

        /* ══════════════════════════════
           AVATAR
        ══════════════════════════════ */
        .avatar {
            border-radius: 50%;
            object-fit: cover;
            flex-shrink: 0;
            display: block;
        }

        .avatar-sm {
            width: 32px;
            height: 32px;
        }

        .avatar-md {
            width: 48px;
            height: 48px;
        }

        .avatar-lg {
            width: 56px;
            height: 56px;
        }

        .avatar-xl {
            width: 72px;
            height: 72px;
        }

        .avatar-xxl {
            width: 120px;
            height: 120px;
        }

        /* ══════════════════════════════
           FEED / POSTS
        ══════════════════════════════ */
        .post-card {
            transition: box-shadow .15s;
        }

        .post-card:hover {
            box-shadow: 0 2px 12px rgba(0, 0, 0, .08);
        }

        .post-card .post-actions {
            border-top: 1px solid var(--li-border);
            padding: 2px 4px 4px;
        }

        .post-action-btn {
            color: var(--li-muted);
            background: none;
            border: none;
            border-radius: 4px;
            padding: 8px 4px;
            font-size: 13px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 5px;
            transition: background .12s, color .12s;
            flex: 1;
            justify-content: center;
            cursor: pointer;
            white-space: nowrap;
        }

        .post-action-btn:hover {
            background: #f3f2ef;
            color: var(--li-text);
            border-radius: 4px;
        }

        .post-action-btn i {
            font-size: 19px;
        }

        /* Composer */
        .composer-trigger {
            border: 1px solid #ced4da;
            border-radius: 24px;
            background: #fff;
            color: #666;
            font-size: 14px;
            font-weight: 600;
            padding: 9px 16px;
            text-align: left;
            cursor: pointer;
            transition: background .12s;
            width: 100%;
        }

        .composer-trigger:hover {
            background: #f3f2ef;
        }

        /* ══════════════════════════════
           SIDEBAR PROFILE CARD
        ══════════════════════════════ */
        .sidebar-profile-banner {
            height: 54px;
            background: linear-gradient(120deg, #0873b2 0%, #3192ce 100%);
        }

        .sidebar-stat-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 6px 16px;
            font-size: 12px;
        }

        .sidebar-stat-row:hover {
            background: #f3f2ef;
            cursor: pointer;
        }

        .sidebar-stat-row .label {
            color: var(--li-muted);
        }

        .sidebar-stat-row .value {
            color: var(--li-blue);
            font-weight: 700;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 8px 16px;
            font-size: 13px;
            font-weight: 600;
            color: var(--li-text);
            text-decoration: none;
            transition: background .1s;
        }

        .sidebar-link:hover {
            background: #f3f2ef;
            color: var(--li-text);
        }

        /* ══════════════════════════════
           PROFILE PAGE
        ══════════════════════════════ */
        .profile-banner {
            height: 200px;
            background: linear-gradient(135deg, #0a66c2 0%, #00a0dc 100%);
        }

        /* ══════════════════════════════
           NOTIFICATIONS
        ══════════════════════════════ */
        .notif-item {
            padding: 12px 16px;
            border-bottom: 1px solid var(--li-border);
            display: flex;
            gap: 12px;
            align-items: flex-start;
            transition: background .1s;
            cursor: pointer;
        }

        .notif-item:hover {
            background: #f6f6f4;
        }

        .notif-item.unread {
            background: #eef3f8;
        }

        .notif-item.unread:hover {
            background: #e6eef8;
        }

        /* ══════════════════════════════
           CONNECTION CARD
        ══════════════════════════════ */
        .connection-card {
            border: 1px solid var(--li-border);
            border-radius: 8px;
            overflow: hidden;
            transition: box-shadow .15s;
            background: #fff;
        }

        .connection-card:hover {
            box-shadow: 0 4px 16px rgba(0, 0, 0, .1);
        }

        .connection-card-banner {
            height: 56px;
            background: linear-gradient(120deg, #0873b2, #3db6e7);
        }

        /* ══════════════════════════════
           PREMIUM BADGE
        ══════════════════════════════ */
        .premium-badge {
            display: inline-flex;
            align-items: center;
            background: linear-gradient(135deg, #d4aa2e, #f0c93a);
            color: #3d2e00;
            font-size: 10px;
            font-weight: 700;
            padding: 1px 5px;
            border-radius: 2px;
            text-transform: uppercase;
            letter-spacing: .4px;
        }

        /* ══════════════════════════════
           UTILITIES
        ══════════════════════════════ */
        .text-li-blue {
            color: var(--li-blue) !important;
        }

        .text-li-muted {
            color: var(--li-muted) !important;
        }

        .bg-li-blue {
            background: var(--li-blue) !important;
        }

        .fw-semibold {
            font-weight: 600;
        }

        .fs-13 {
            font-size: 13px;
        }

        .fs-12 {
            font-size: 12px;
        }

        .fs-11 {
            font-size: 11px;
        }

        .li-divider {
            border: none;
            border-top: 1px solid var(--li-border);
            margin: 0;
        }

        a {
            color: inherit;
        }

        a:hover {
            color: inherit;
        }

        /* Scrollbar */
        ::-webkit-scrollbar {
            width: 5px;
            height: 5px;
        }

        ::-webkit-scrollbar-track {
            background: transparent;
        }

        ::-webkit-scrollbar-thumb {
            background: #ccc;
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #aaa;
        }
    </style>
    @yield('styles')
</head>

<body>

    <!-- ===== NAVBAR ===== -->
    <nav class="li-navbar">
        <div class="container-xl h-100 d-flex align-items-center gap-1">

            <!-- Logo -->
            <a href="{{ url('/feed') }}" class="text-decoration-none me-1" style="flex-shrink:0;">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="34" height="34">
                    <path fill="#0a66c2"
                        d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 01-2.063-2.065 2.064 2.064 0 112.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z" />
                </svg>
            </a>

            <!-- Search -->
            <div class="li-search-wrap d-none d-md-block me-2">
                <i class="bi bi-search search-icon"></i>
                <input type="text" class="li-search-bar" placeholder="Search"
                    onkeydown="if(event.key==='Enter')window.location.href='/search?q='+this.value">
            </div>

            <!-- Nav Icons — right side -->
            <div class="d-flex align-items-center ms-auto">

                <a href="{{ url('/feed') }}" class="nav-icon-btn {{ request()->is('feed') ? 'active' : '' }}">
                    <i class="{{ request()->is('feed') ? 'bi bi-house-fill' : 'bi bi-house' }}"></i>
                    <span>Home</span>
                </a>

                <a href="{{ url('/network') }}" class="nav-icon-btn {{ request()->is('network') ? 'active' : '' }}">
                    <i class="{{ request()->is('network') ? 'bi bi-people-fill' : 'bi bi-people' }}"></i>
                    <span>Network</span>
                </a>

                <a href="{{ url('/jobs') }}" class="nav-icon-btn">
                    <i class="bi bi-briefcase"></i>
                    <span>Jobs</span>
                </a>

                <a href="{{ url('/messaging') }}" class="nav-icon-btn {{ request()->is('messaging') ? 'active' : '' }}"
                    style="position:relative;">
                    <i
                        class="{{ request()->is('messaging') ? 'bi bi-chat-square-dots-fill' : 'bi bi-chat-square-dots' }}"></i>
                    <span>Messaging</span>
                    <span class="nav-badge">3</span>
                </a>

                <a href="{{ url('/notifications') }}"
                    class="nav-icon-btn {{ request()->is('notifications') ? 'active' : '' }}"
                    style="position:relative;">
                    <i class="{{ request()->is('notifications') ? 'bi bi-bell-fill' : 'bi bi-bell' }}"></i>
                    <span>Notifications</span>
                    <span class="nav-badge">7</span>
                </a>

                <!-- Divider -->
                <div class="nav-sep d-none d-lg-block"></div>

                <!-- Me Dropdown -->
                <div class="dropdown">
                    <button class="nav-me-btn dropdown-toggle-custom" id="meDropdown" data-bs-toggle="dropdown"
                        aria-expanded="false"
                        style="border:none;background:none;cursor:pointer;display:flex;flex-direction:column;align-items:center;padding:0 10px;height:52px;justify-content:center;gap:2px;color:rgba(0,0,0,.55);">
                        <img src="https://ui-avatars.com/api/?name=John+Doe&background=0a66c2&color=fff&size=64"
                            class="avatar avatar-sm" alt="Me">
                        <span style="font-size:11px;display:flex;align-items:center;gap:1px;">
                            Me&nbsp;<i class="bi bi-caret-down-fill" style="font-size:9px;"></i>
                        </span>
                    </button>

                    <ul class="dropdown-menu dropdown-menu-end nav-dropdown" aria-labelledby="meDropdown">
                        <!-- Mini profile header -->
                        <li class="p-3 pb-2" style="border-bottom:1px solid var(--li-border);">
                            <div class="d-flex gap-2 align-items-center mb-2">
                                <img src="https://ui-avatars.com/api/?name=John+Doe&background=0a66c2&color=fff&size=56"
                                    class="avatar avatar-md" alt="">
                                <div>
                                    <div style="font-size:15px;font-weight:700;color:#191919;">John Doe</div>
                                    <div style="font-size:12px;color:#666;margin-top:1px;">Software Engineer at TechCorp
                                    </div>
                                </div>
                            </div>
                            <a href="{{ url('/profile/me') }}" class="btn-li-outline d-block text-center"
                                style="font-size:14px;padding:4px 12px;">View Profile</a>
                        </li>

                        <li>
                            <hr class="dropdown-divider my-1">
                        </li>

                        <li>
                            <span class="dropdown-item"
                                style="font-size:12px;font-weight:700;color:#666;cursor:default;padding:8px 16px 4px;">
                                Account
                            </span>
                        </li>
                        <li><a class="dropdown-item" href="#"><i class="bi bi-gear me-2 text-li-muted"></i>Settings
                                &amp; Privacy</a></li>
                        <li><a class="dropdown-item" href="#"><i
                                    class="bi bi-question-circle me-2 text-li-muted"></i>Help</a></li>

                        <li>
                            <hr class="dropdown-divider my-1">
                        </li>

                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger">
                                    <i class="bi bi-box-arrow-right me-2"></i>Sign Out
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>

            </div>
        </div>
    </nav>

    <!-- ===== MAIN CONTENT ===== -->
    <main>
        @yield('content')
    </main>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @yield('scripts')
</body>

</html>