<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sentry Helmet')</title>

    {{-- Firebase --}}
    <script src="https://www.gstatic.com/firebasejs/8.10.1/firebase-app.js"></script>
    <script src="https://www.gstatic.com/firebasejs/8.10.1/firebase-database.js"></script>

    {{-- Leaflet --}}
    <link
        rel="stylesheet"
        href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
        integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY="
        crossorigin=""
    />

    <style>
        * { margin:0; padding:0; box-sizing:border-box; }

        body {
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            background: radial-gradient(circle at top, #4f46e5 0, #312e81 40%, #1f2933 100%);
            color:#e5e7eb;
            min-height:100vh;
            padding:32px 16px;
        }


        .shell {
            max-width:1320px;
            margin:0 auto;
            background:linear-gradient(135deg,rgba(148,163,253,.15),rgba(236,72,153,.08));
            border-radius:32px;
            padding:2px;
            box-shadow:0 24px 80px rgba(0,0,0,.8);
        }

        .container {
            border-radius:30px;
            background:radial-gradient(circle at top,#111827 0,#020617 55%,#020617 100%);
            padding:28px 26px 30px;
        }

        .topbar {
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-bottom:26px;
        }

        .brand {
            display:flex;
            align-items:center;
            gap:10px;
        }

        .brand-logo {
            width:34px; height:34px;
            border-radius:12px;
            background:linear-gradient(135deg,#6366f1,#a855f7);
            display:flex;
            align-items:center;
            justify-content:center;
            font-weight:800;
            font-size:18px;
            color:#f9fafb;
        }

        .brand-text { display:flex; flex-direction:column; }

        .brand-title {
            font-size:18px;
            font-weight:700;
            letter-spacing:.06em;
        }

        .brand-sub {
            font-size:11px;
            color:#9ca3af;
        }

        .top-actions {
            display:flex;
            align-items:center;
            gap:12px;
        }

        .pill-badge {
            padding:4px 10px;
            border-radius:999px;
            border:1px solid rgba(148,163,253,.35);
            font-size:11px;
            color:#a5b4fc;
            background:rgba(15,23,42,.85);
        }

        .primary-btn {
            padding:8px 16px;
            border-radius:999px;
            border:none;
            background:linear-gradient(135deg,#6366f1,#a855f7);
            color:#f9fafb;
            font-size:12px;
            font-weight:600;
            cursor:pointer;
            box-shadow:0 12px 30px rgba(79,70,229,.45);
            display:flex;
            align-items:center;
            gap:6px;
        }

        .primary-btn span.icon { font-size:14px; }

        .hero {
            text-align:left;
            margin-bottom:26px;
        }

        .hero-eyebrow {
            font-size:11px;
            text-transform:uppercase;
            letter-spacing:.22em;
            color:#818cf8;
            margin-bottom:8px;
        }

        .hero-title {
            font-size:28px;
            line-height:1.2;
            font-weight:800;
            color:#f9fafb;
            max-width:540px;
        }

        .hero-sub {
            margin-top:10px;
            font-size:13px;
            color:#9ca3af;
            max-width:480px;
        }

        .header-links {
            margin-top:18px;
            display:flex;
            gap:8px;
        }

        .nav-pill {
            padding:6px 12px;
            border-radius:999px;
            border:1px solid transparent;
            font-size:11px;
            font-weight:600;
            text-decoration:none;
            color:#9ca3af;
            background:rgba(15,23,42,.8);
        }

        .nav-pill.active {
            color:#f9fafb;
            border-color:#6366f1;
            background:radial-gradient(circle at top left,#4f46e5,#7c3aed);
            box-shadow:0 8px 22px rgba(79,70,229,.55);
        }

        .grid {
            margin-top:26px;
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(260px,1fr));
            gap:18px;
        }

        .card {
            position:relative;
            overflow:hidden;
            border-radius:18px;
            background:radial-gradient(circle at top left,#111827,#020617 55%);
            border:1px solid rgba(148,163,253,.24);
            padding:18px 18px 16px;
            box-shadow:0 18px 40px rgba(15,23,42,.9);
            transition:.25s transform, .25s box-shadow, .25s border-color;
        }
        .card::before {
            content:"";
            position:absolute;
            inset:-40%;
            background:radial-gradient(circle at top left,rgba(129,140,248,.2),transparent 55%);
            opacity:0;
            transition:.35s opacity;
            pointer-events:none;   /* tambahkan ini */
        }
        .card:hover {
            transform:translateY(-4px);
            border-color:rgba(129,140,248,.6);
            box-shadow:0 24px 60px rgba(15,23,42,1);
        }

        .card:hover::before { opacity:1; }

        .card-title {
            font-size:13px;
            font-weight:600;
            color:#e5e7eb;
            margin-bottom:10px;
            display:flex;
            align-items:center;
            gap:8px;
        }

        .card-icon {
            width:26px; height:26px;
            border-radius:10px;
            background:linear-gradient(135deg,#4f46e5,#a855f7);
            display:flex;
            align-items:center;
            justify-content:center;
            font-size:14px;
        }

        .sensor-value {
            font-size:24px;
            font-weight:700;
            color:#c7d2fe;
            margin:8px 0;
        }

        .sensor-unit { font-size:11px; color:#9ca3af; }

        .status-badge {
            display:inline-block;
            padding:7px 14px;
            border-radius:999px;
            font-weight:600;
            font-size:.8em;
            margin-top:8px;
        }

        .status-active { background:#22c55e33; color:#4ade80; border:1px solid #22c55e55; }
        .status-inactive { background:#ef444433; color:#fca5a5; border:1px solid #ef444455; }
        .status-locked { background:#f9731633; color:#fed7aa; border:1px solid #f9731655; }
        .status-unlocked { background:#0ea5e933; color:#93c5fd; border:1px solid #0ea5e955; }

        .button-group { display:flex; gap:10px; margin-top:15px; }

        .btn {
            flex:1;
            padding:10px 16px;
            border:none;
            border-radius:10px;
            font-size:.85em;
            font-weight:600;
            cursor:pointer;
            transition:.2s transform,.2s box-shadow,.2s background;
            text-transform:uppercase;
            letter-spacing:.05em;
        }

        .btn-lock {
            background:linear-gradient(135deg,#f97316,#ea580c);
            color:#fff;
            box-shadow:0 8px 20px rgba(248,113,113,.5);
        }

        .btn-unlock {
            background:linear-gradient(135deg,#0ea5e9,#6366f1);
            color:#fff;
            box-shadow:0 8px 20px rgba(56,189,248,.45);
        }

        .btn:hover { transform:translateY(-1px); }
        .btn:active { transform:translateY(0); box-shadow:none; }

        .info-text { font-size:11px; color:#9ca3af; margin-top:8px; line-height:1.5; }

        .location-card { grid-column:1 / -1; }

        .map-container {
            width:100%;
            height:260px;
            border-radius:14px;
            margin-top:12px;
            overflow:hidden;
            border:1px solid rgba(148,163,253,.3);
        }

        .status-indicator {
            display:inline-block;
            width:11px; height:11px;
            border-radius:50%;
            margin-right:6px;
            animation:pulse 2s infinite;
        }

        .status-online { background:#4ade80; }
        .status-offline { background:#f97373; }

        .alert {
            padding:10px 15px;
            border-radius:10px;
            margin-bottom:15px;
            display:none;
            font-size:.85em;
            border:1px solid transparent;
        }

        .alert-success { background:#16a34a33; color:#bbf7d0; border-color:#16a34a77; display:block; }
        .alert-error { background:#ef444433; color:#fecaca; border-color:#ef444477; display:block; }

        .footer {
            margin-top:26px;
            font-size:11px;
            color:#6b7280;
            text-align:right;
        }

        .pagination {
            display:inline-flex;
            gap:4px;
            margin:10px 0 4px;
            list-style:none;
            padding-left:0;
        }

        .page-item .page-link {
            padding:4px 8px;
            border-radius:6px;
            border:1px solid rgba(55,65,81,.8);
            background:#020617;
            color:#e5e7eb;
            font-size:11px;
        }

        .page-item.active .page-link {
            background:#6366f1;
            border-color:#6366f1;
            color:#f9fafb;
        }

        .page-item.disabled .page-link {
            color:#4b5563;
        }

        @keyframes pulse { 0%,100%{opacity:1} 50%{opacity:.5} }

        @media(max-width:768px){
            .container { padding:20px 18px 24px; }
            .hero-title{font-size:22px;}
            .topbar { flex-direction:column; align-items:flex-start; gap:10px; }
        }
    </style>

    <link rel="icon" type="image/png" href="{{ asset('images/helmet-icon.png') }}">

    @stack('head')
</head>
<body>
<div class="shell">
    <div class="container">
        <div class="topbar">
            <div class="brand">
                <div class="brand-logo">
                    <img src="{{ asset('images/helmet-icon.png') }}"
                        alt="Helmet" style="width:20px;height:20px;border-radius:6px;">
                </div>

                <div class="brand-text">
                    <span class="brand-title">Sentry Helmet</span>
                    <span class="brand-sub">AI‑Powered Safety Monitor</span>
                </div>
            </div>
            <div class="top-actions">
                <div class="pill-badge">Realtime • Firebase + MySQL</div>
                <button class="primary-btn">
                    <span class="icon">●</span>
                    Live Dashboard
                </button>
            </div>
        </div>

        <div class="hero">
            <div class="hero-eyebrow">Helmet Monitoring Dashboard</div>
            <h1 class="hero-title">
                @yield('header_title', 'Sentry Helmet Dashboard')
            </h1>
            <p class="hero-sub">
                @yield('header_subtitle', 'Real-time helmet monitoring')
            </p>

            <div class="header-links">
                <a href="{{ route('dashboard') }}"
                   class="nav-pill {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    🧭 Dashboard
                </a>
                <a href="{{ route('logs.index') }}"
                   class="nav-pill {{ request()->routeIs('logs.index') ? 'active' : '' }}">
                    📜 Logs MySQL
                </a>
            </div>
        </div>

        @yield('content')

        <div class="footer">
            © 2025 Sentry Helmet • Malang, East Java
        </div>
    </div>
</div>

<script
    src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
    integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo="
    crossorigin="">
</script>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

@stack('scripts')
</body>
</html>
