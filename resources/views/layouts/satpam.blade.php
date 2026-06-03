<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Satpam App')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    @stack('styles')
    <style>
        :root {
            --satpam-primary: #0d6efd;
            --satpam-bottom-nav-height: 78px;
        }

        .satpam-desktop-navbar {
            background: rgba(15, 23, 42, 0.96);
            backdrop-filter: blur(14px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            box-shadow: 0 10px 28px rgba(15, 23, 42, 0.18);
        }

        .satpam-brand-mark {
            width: 36px;
            height: 36px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            background: linear-gradient(135deg, #0d6efd, #38bdf8);
            color: #ffffff;
            box-shadow: 0 10px 22px rgba(13, 110, 253, 0.28);
        }

        .satpam-desktop-navbar .navbar-nav {
            gap: 0.25rem;
        }

        .satpam-desktop-navbar .nav-link {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            border-radius: 999px;
            padding: 0.55rem 0.9rem;
            color: rgba(255, 255, 255, 0.72);
            transition: all 0.18s ease;
        }

        .satpam-desktop-navbar .nav-link:hover,
        .satpam-desktop-navbar .nav-link.active {
            color: #ffffff;
            background: rgba(255, 255, 255, 0.12);
        }

        .satpam-user-chip {
            border: 1px solid rgba(255, 255, 255, 0.12);
            background: rgba(255, 255, 255, 0.08);
            color: rgba(255, 255, 255, 0.88);
            border-radius: 999px;
            padding: 0.45rem 0.8rem;
            max-width: 190px;
        }

        .mobile-app-header {
            display: none;
        }

        .mobile-bottom-nav {
            display: none;
        }

        .satpam-main {
            min-height: calc(100vh - 56px);
        }

        @media (max-width: 991.98px) {
            body {
                background: #f6f8fb;
            }

            .desktop-satpam-nav {
                display: none;
            }

            .mobile-app-header {
                display: block;
                position: sticky;
                top: 0;
                z-index: 1030;
                background: rgba(255, 255, 255, 0.96);
                backdrop-filter: blur(12px);
                border-bottom: 1px solid #e9ecef;
            }

            .satpam-main {
                padding-top: 1rem;
                padding-bottom: calc(var(--satpam-bottom-nav-height) + 34px);
                min-height: 100vh;
            }

            .mobile-bottom-nav {
                display: block;
                position: fixed;
                left: 0;
                right: 0;
                bottom: 0;
                z-index: 1040;
                background: #ffffff;
                border-top: 1px solid #e5e7eb;
                box-shadow: 0 -10px 28px rgba(15, 23, 42, 0.12);
                padding: 0.55rem 0 max(0.55rem, env(safe-area-inset-bottom));
            }

            .mobile-bottom-nav .nav-grid {
                display: grid;
                grid-template-columns: 1fr 1fr 88px 1fr 1fr;
                align-items: end;
                max-width: 540px;
                margin: 0 auto;
                padding: 0 0.35rem;
            }

            .mobile-bottom-nav .nav-item-link {
                display: flex;
                flex-direction: column;
                align-items: center;
                gap: 0.2rem;
                color: #667085;
                text-decoration: none;
                font-size: 0.72rem;
                line-height: 1.1;
                min-width: 0;
                border: 0;
                background: transparent;
                padding: 0;
                width: 100%;
            }

            .mobile-bottom-nav .nav-item-link i {
                font-size: 1.35rem;
            }

            .mobile-bottom-nav .nav-item-link.active {
                color: var(--satpam-primary);
                font-weight: 700;
            }

            .scan-fab-wrap {
                display: flex;
                justify-content: center;
                transform: translateY(-28px);
            }

            .scan-fab {
                width: 76px;
                height: 62px;
                border-radius: 24px;
                display: flex;
                align-items: center;
                justify-content: center;
                background: linear-gradient(180deg, #38bdf8 0%, #0d6efd 100%);
                color: #ffffff;
                text-decoration: none;
                border: 7px solid #f1f5f9;
                box-shadow: 0 12px 24px rgba(13, 110, 253, 0.34);
            }

            .scan-fab.active {
                background: linear-gradient(180deg, #0d6efd 0%, #084298 100%);
            }

            .scan-fab i {
                font-size: 1.85rem;
            }

            .scanner-card {
                margin-left: -0.25rem;
                margin-right: -0.25rem;
                border-radius: 0.75rem;
            }

            #qr-reader {
                width: 100%;
            }
        }
    </style>
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark satpam-desktop-navbar desktop-satpam-nav sticky-top">
        <div class="container">
            <a class="navbar-brand fw-semibold d-flex align-items-center gap-2" href="{{ route('satpam.dashboard') }}">
                <span class="satpam-brand-mark"><i class="bi bi-shield-check"></i></span>
                <span>Satpam App</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNavbar">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('satpam.dashboard') ? 'active' : '' }}" href="{{ route('satpam.dashboard') }}">
                            <i class="bi bi-house-door-fill"></i>Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('satpam.scan.*') ? 'active' : '' }}" href="{{ route('satpam.scan.index') }}">
                            <i class="bi bi-qr-code-scan"></i>Scan QR
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('satpam.history.*') ? 'active' : '' }}" href="{{ route('satpam.history.index') }}">
                            <i class="bi bi-clock-history"></i>Riwayat
                        </a>
                    </li>
                </ul>
                <div class="d-flex align-items-center gap-2 flex-wrap justify-content-lg-end mt-3 mt-lg-0">
                    <span class="satpam-user-chip small text-truncate">
                        <i class="bi bi-person-badge me-1"></i>{{ auth()->user()?->name }}
                    </span>
                    <form action="{{ route('logout') }}" method="POST" class="mb-0">
                        @csrf
                        <button type="submit" class="btn btn-outline-light btn-sm rounded-pill px-3">
                            <i class="bi bi-box-arrow-right me-1"></i>Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <header class="mobile-app-header">
        <div class="container py-3 d-flex align-items-center justify-content-between">
            <div>
                <div class="fw-bold">Satpam App</div>
                <div class="small text-muted">{{ auth()->user()?->name }}</div>
            </div>
            <form action="{{ route('logout') }}" method="POST" class="mb-0">
                @csrf
                <button type="submit" class="btn btn-outline-danger btn-sm">Logout</button>
            </form>
        </div>
    </header>

    <main class="py-4 satpam-main">
        <div class="container">
            @yield('content')
        </div>
    </main>

    <nav class="mobile-bottom-nav" aria-label="Navigasi satpam">
        <div class="nav-grid">
            <a href="{{ route('satpam.dashboard') }}" class="nav-item-link {{ request()->routeIs('satpam.dashboard') ? 'active' : '' }}">
                <i class="bi bi-house-door-fill"></i>
                <span>Beranda</span>
            </a>

            <a href="{{ route('satpam.history.index') }}" class="nav-item-link {{ request()->routeIs('satpam.history.*') ? 'active' : '' }}">
                <i class="bi bi-clock-history"></i>
                <span>Riwayat</span>
            </a>

            <div class="scan-fab-wrap">
                <a href="{{ route('satpam.scan.index') }}" class="scan-fab {{ request()->routeIs('satpam.scan.*') ? 'active' : '' }}" aria-label="Scan QR">
                    <i class="bi bi-qr-code-scan"></i>
                </a>
            </div>

            <a href="{{ route('profile.edit') }}" class="nav-item-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                <i class="bi bi-person-circle"></i>
                <span>Profil</span>
            </a>

            <form action="{{ route('logout') }}" method="POST" class="mb-0">
                @csrf
                <button type="submit" class="nav-item-link">
                    <i class="bi bi-box-arrow-right"></i>
                    <span>Keluar</span>
                </button>
            </form>
        </div>
    </nav>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
