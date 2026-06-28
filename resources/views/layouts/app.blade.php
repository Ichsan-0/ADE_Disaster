<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Global Disaster Analytics Dashboard — visualizing worldwide disaster data from EM-DAT database">
    <title>@yield('title', 'Disaster Dashboard') — DisasterIQ</title>

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">

    {{-- Chart.js --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>

    <style>
        /* ══ DESIGN TOKENS ══════════════════════════════════════════════ */
        :root {
            --bg-base:      #0a0e1a;
            --bg-surface:   #111827;
            --bg-card:      #1a2236;
            --bg-card-hover:#1e2a42;
            --border:       rgba(99,130,219,.18);
            --border-glow:  rgba(99,130,219,.40);
            --accent-blue:  #4f8ef7;
            --accent-cyan:  #22d3ee;
            --accent-purple:#a78bfa;
            --accent-rose:  #fb7185;
            --accent-amber: #fbbf24;
            --accent-green: #34d399;
            --text-primary: #f1f5f9;
            --text-secondary:#94a3b8;
            --text-muted:   #475569;
            --radius-sm:    8px;
            --radius-md:    14px;
            --radius-lg:    20px;
            --shadow-card:  0 4px 24px rgba(0,0,0,.4);
            --shadow-glow:  0 0 30px rgba(79,142,247,.12);
        }

        /* ══ RESET & BASE ═══════════════════════════════════════════════ */
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; }
        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg-base);
            color: var(--text-primary);
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* ══ LAYOUT ══════════════════════════════════════════════════════ */
        .layout { display: flex; min-height: 100vh; }

        /* ── Sidebar ───────────────────────────────────────────────────── */
        .sidebar {
            width: 260px;
            flex-shrink: 0;
            background: var(--bg-surface);
            border-right: 1px solid var(--border);
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0; left: 0;
            height: 100vh;
            z-index: 100;
            transition: transform .3s ease;
        }
        .sidebar-logo {
            padding: 28px 24px 24px;
            border-bottom: 1px solid var(--border);
        }
        .sidebar-logo .brand {
            display: flex; align-items: center; gap: 12px;
            text-decoration: none;
        }
        .logo-icon {
            width: 40px; height: 40px;
            background: linear-gradient(135deg, var(--accent-blue), var(--accent-purple));
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 20px;
            box-shadow: 0 4px 12px rgba(79,142,247,.35);
        }
        .brand-text .name { font-size: 18px; font-weight: 700; color: var(--text-primary); letter-spacing: -.3px; }
        .brand-text .sub  { font-size: 11px; color: var(--text-muted); font-weight: 500; letter-spacing: .8px; text-transform: uppercase; }

        .sidebar-nav { padding: 20px 12px; flex: 1; }
        .nav-label {
            font-size: 10px; font-weight: 700; letter-spacing: 1.2px;
            text-transform: uppercase; color: var(--text-muted);
            padding: 0 12px 8px; margin-top: 16px;
        }
        .nav-item {
            display: flex; align-items: center; gap: 12px;
            padding: 11px 12px; border-radius: var(--radius-sm);
            text-decoration: none; color: var(--text-secondary);
            font-size: 14px; font-weight: 500;
            transition: all .2s ease;
            margin-bottom: 2px;
        }
        .nav-item:hover { background: rgba(79,142,247,.1); color: var(--accent-blue); }
        .nav-item.active {
            background: linear-gradient(135deg, rgba(79,142,247,.18), rgba(167,139,250,.1));
            color: var(--accent-blue);
            border: 1px solid rgba(79,142,247,.25);
        }
        .nav-icon { width: 20px; text-align: center; font-size: 16px; }

        .sidebar-footer {
            padding: 16px 24px;
            border-top: 1px solid var(--border);
            font-size: 11px; color: var(--text-muted);
        }
        .sidebar-footer .db-badge {
            display: flex; align-items: center; gap: 8px;
            background: rgba(52,211,153,.08);
            border: 1px solid rgba(52,211,153,.2);
            border-radius: 6px; padding: 8px 12px;
            margin-bottom: 8px;
        }
        .db-dot { width: 7px; height: 7px; border-radius: 50%; background: var(--accent-green);
                  box-shadow: 0 0 6px var(--accent-green); animation: pulse 2s infinite; }
        @keyframes pulse { 0%,100%{ opacity:1 } 50%{ opacity:.4 } }

        /* ── Main Content ──────────────────────────────────────────────── */
        .main {
            margin-left: 260px;
            flex: 1;
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        /* ── Topbar ────────────────────────────────────────────────────── */
        .topbar {
            background: rgba(17,24,39,.8);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--border);
            padding: 0 32px;
            height: 64px;
            display: flex; align-items: center; justify-content: space-between;
            position: sticky; top: 0; z-index: 50;
        }
        .topbar-title h1 { font-size: 18px; font-weight: 700; color: var(--text-primary); }
        .topbar-title p  { font-size: 12px; color: var(--text-muted); }
        .topbar-actions { display: flex; align-items: center; gap: 12px; }
        .badge-live {
            display: flex; align-items: center; gap: 6px;
            background: rgba(52,211,153,.1); border: 1px solid rgba(52,211,153,.25);
            border-radius: 20px; padding: 4px 12px;
            font-size: 12px; font-weight: 600; color: var(--accent-green);
        }

        /* ── Page Content ──────────────────────────────────────────────── */
        .content { padding: 32px; flex: 1; }

        /* ══ CARDS ═══════════════════════════════════════════════════════ */
        .card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: var(--radius-md);
            padding: 24px;
            box-shadow: var(--shadow-card);
            transition: border-color .2s ease, box-shadow .2s ease;
        }
        .card:hover { border-color: var(--border-glow); box-shadow: var(--shadow-glow); }
        .card-title {
            font-size: 13px; font-weight: 600; color: var(--text-secondary);
            text-transform: uppercase; letter-spacing: .7px; margin-bottom: 16px;
            display: flex; align-items: center; gap: 8px;
        }
        .card-title .dot { width: 6px; height: 6px; border-radius: 50%; }

        /* ══ KPI GRID ════════════════════════════════════════════════════ */
        .kpi-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 16px;
            margin-bottom: 28px;
        }
        .kpi-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: var(--radius-md);
            padding: 22px 24px;
            position: relative;
            overflow: hidden;
            transition: all .25s ease;
            cursor: default;
        }
        .kpi-card::before {
            content: '';
            position: absolute; top: 0; left: 0; right: 0;
            height: 2px;
            background: var(--kpi-color, var(--accent-blue));
            border-radius: var(--radius-md) var(--radius-md) 0 0;
        }
        .kpi-card:hover { transform: translateY(-3px); box-shadow: var(--shadow-glow); border-color: var(--border-glow); }
        .kpi-icon {
            width: 44px; height: 44px; border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 22px; margin-bottom: 16px;
            background: var(--kpi-bg, rgba(79,142,247,.12));
        }
        .kpi-value { font-size: 28px; font-weight: 800; color: var(--text-primary); line-height: 1; margin-bottom: 4px; }
        .kpi-label { font-size: 12px; color: var(--text-muted); font-weight: 500; }
        .kpi-sub   { font-size: 11px; color: var(--text-muted); margin-top: 8px; }

        /* ══ CHARTS GRID ══════════════════════════════════════════════════ */
        .charts-row { display: grid; gap: 20px; margin-bottom: 24px; }
        .charts-row-2 { grid-template-columns: 1fr 1fr; }
        .charts-row-3 { grid-template-columns: 2fr 1fr; }
        .chart-wrap { position: relative; }

        /* ══ TABLE ═══════════════════════════════════════════════════════ */
        .data-table { width: 100%; border-collapse: collapse; }
        .data-table th {
            padding: 10px 16px; text-align: left;
            font-size: 11px; font-weight: 700; color: var(--text-muted);
            text-transform: uppercase; letter-spacing: .7px;
            border-bottom: 1px solid var(--border);
        }
        .data-table td {
            padding: 12px 16px; font-size: 13px; color: var(--text-secondary);
            border-bottom: 1px solid rgba(99,130,219,.08);
        }
        .data-table tr:last-child td { border-bottom: none; }
        .data-table tr:hover td { background: rgba(79,142,247,.04); color: var(--text-primary); }
        .rank-badge {
            display: inline-flex; align-items: center; justify-content: center;
            width: 26px; height: 26px; border-radius: 6px;
            font-size: 12px; font-weight: 700;
            background: rgba(79,142,247,.12); color: var(--accent-blue);
        }
        .rank-badge.gold   { background: rgba(251,191,36,.12); color: var(--accent-amber); }
        .rank-badge.silver { background: rgba(148,163,184,.12); color: #94a3b8; }
        .rank-badge.bronze { background: rgba(180,83,9,.12);   color: #d97706; }

        /* ══ TAGS ════════════════════════════════════════════════════════ */
        .tag {
            display: inline-block; padding: 3px 10px; border-radius: 20px;
            font-size: 11px; font-weight: 600; letter-spacing: .3px;
        }
        .tag-natural    { background: rgba(34,211,238,.1); color: var(--accent-cyan); border: 1px solid rgba(34,211,238,.2); }
        .tag-tech       { background: rgba(251,113,133,.1); color: var(--accent-rose); border: 1px solid rgba(251,113,133,.2); }
        .tag-region     { background: rgba(167,139,250,.1); color: var(--accent-purple); border: 1px solid rgba(167,139,250,.2); }

        /* ══ PROGRESS BAR ════════════════════════════════════════════════ */
        .progress-bar-wrap { display: flex; align-items: center; gap: 10px; }
        .progress-bar { flex: 1; height: 6px; background: rgba(99,130,219,.15); border-radius: 3px; overflow: hidden; }
        .progress-bar-fill { height: 100%; border-radius: 3px; transition: width 1s ease; }

        /* ══ SCROLLBAR ═══════════════════════════════════════════════════ */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: var(--bg-base); }
        ::-webkit-scrollbar-thumb { background: var(--border-glow); border-radius: 3px; }

        /* ══ ANIMATIONS ══════════════════════════════════════════════════ */
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(16px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .animate-up { animation: fadeUp .5s ease both; }
        .delay-1 { animation-delay: .1s; }
        .delay-2 { animation-delay: .2s; }
        .delay-3 { animation-delay: .3s; }
        .delay-4 { animation-delay: .4s; }

        /* ══ RESPONSIVE ══════════════════════════════════════════════════ */
        @media (max-width: 1100px) {
            .charts-row-2, .charts-row-3 { grid-template-columns: 1fr; }
        }
        @media (max-width: 768px) {
            .sidebar { transform: translateX(-260px); }
            .main { margin-left: 0; }
            .kpi-grid { grid-template-columns: 1fr 1fr; }
        }

        /* ══ FILTER FORM ══════════════════════════════════════════════════ */
        .filter-row { display: flex; gap: 12px; flex-wrap: wrap; margin-bottom: 20px; }
        .filter-input, .filter-select {
            background: var(--bg-card); border: 1px solid var(--border);
            border-radius: var(--radius-sm); color: var(--text-primary);
            padding: 9px 14px; font-size: 13px; font-family: 'Inter', sans-serif;
            outline: none; transition: border-color .2s;
        }
        .filter-input:focus, .filter-select:focus { border-color: var(--accent-blue); }
        .btn-filter {
            background: linear-gradient(135deg, var(--accent-blue), var(--accent-purple));
            border: none; border-radius: var(--radius-sm);
            color: #fff; padding: 9px 20px; font-size: 13px; font-weight: 600;
            cursor: pointer; font-family: 'Inter', sans-serif;
            transition: opacity .2s;
        }
        .btn-filter:hover { opacity: .85; }

        /* ══ PAGINATION ══════════════════════════════════════════════════ */
        .pagination-wrap { margin-top: 20px; display: flex; justify-content: center; }
        .pagination-wrap nav { display: flex; gap: 4px; align-items: center; }
        .pagination-wrap span, .pagination-wrap a {
            padding: 6px 12px; border-radius: var(--radius-sm);
            font-size: 13px; text-decoration: none;
            background: var(--bg-card); border: 1px solid var(--border);
            color: var(--text-secondary);
        }
        .pagination-wrap a:hover { border-color: var(--accent-blue); color: var(--accent-blue); }
        .pagination-wrap [aria-current="page"] span {
            background: var(--accent-blue); color: #fff; border-color: var(--accent-blue);
        }

        /* number helper */
        .mono { font-family: 'JetBrains Mono', monospace; }
    </style>
    @stack('styles')
</head>
<body>
<div class="layout">
    {{-- ── SIDEBAR ── --}}
    <aside class="sidebar">
        <div class="sidebar-logo">
            <a href="{{ route('dashboard') }}" class="brand">
                <div class="logo-icon">🌍</div>
                <div class="brand-text">
                    <div class="name">DisasterIQ</div>
                    <div class="sub">Analytics Platform</div>
                </div>
            </a>
        </div>

        <nav class="sidebar-nav">
            <div class="nav-label">Main Menu</div>
            <a href="{{ route('dashboard') }}"
               class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <span class="nav-icon">📊</span> Dashboard
            </a>
            <a href="{{ route('events') }}"
               class="nav-item {{ request()->routeIs('events') ? 'active' : '' }}">
                <span class="nav-icon">🗂️</span> Event Data
            </a>

            <div class="nav-label" style="margin-top:24px">Database</div>
            <div class="nav-item" style="cursor:default; opacity:.7;">
                <span class="nav-icon">🗄️</span> fact_event
            </div>
            <div class="nav-item" style="cursor:default; opacity:.7;">
                <span class="nav-icon">🔖</span> ref_disaster
            </div>
            <div class="nav-item" style="cursor:default; opacity:.7;">
                <span class="nav-icon">📍</span> ref_location
            </div>
        </nav>

        <div class="sidebar-footer">
            <div class="db-badge">
                <div class="db-dot"></div>
                <span style="color:#94a3b8; font-size:12px; font-weight:600;">ujian_ade_disaster</span>
            </div>
            <div>Created by Muhammad Ichsan</div>
        </div>
    </aside>

    {{-- ── MAIN ── --}}
    <div class="main">
        <header class="topbar">
            <div class="topbar-title">
                <h1>@yield('page-title', 'Overview')</h1>
                <p>@yield('page-subtitle', 'Global Disaster Intelligence')</p>
            </div>
            <div class="topbar-actions">
                <div class="badge-live">
                    <span style="width:7px;height:7px;border-radius:50%;background:#34d399;box-shadow:0 0 6px #34d399;display:inline-block;animation:pulse 2s infinite;"></span>
                    Live Data
                </div>
                <div style="font-size:12px;color:var(--text-muted);">{{ now()->format('d M Y') }}</div>
            </div>
        </header>

        <main class="content">
            @yield('content')
        </main>
    </div>
</div>
@stack('scripts')
</body>
</html>
