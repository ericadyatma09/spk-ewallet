<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#fff8f2">
    <title>@yield('title', 'SPK E-Wallet')</title>
    @stack('styles')
    <style>
        :root {
            --app-ink: #2b1733;
            --app-muted: #756b7a;
            --app-plum: #481653;
            --app-pink: #d92ca6;
            --app-line: rgba(58, 31, 65, .12);
            --app-paper: #fff;
            --app-wash: #fbf8fc;
            --app-green: #155b3b;
            --app-shadow: 0 18px 48px rgba(54, 29, 62, .075);
        }
        * { box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body {
            min-height: 100vh;
            margin: 0;
            background:
                radial-gradient(ellipse at 5% 0%, rgba(255, 224, 237, .68), transparent 32rem),
                radial-gradient(ellipse at 100% 12%, rgba(255, 239, 199, .68), transparent 34rem),
                #fbf9fc;
            color: var(--app-ink);
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            line-height: 1.55;
        }
        a { color: var(--app-plum); text-underline-offset: 3px; }
        a:hover { color: var(--app-pink); }
        button, input, select, textarea { font: inherit; }
        .app-frame { min-height: 100vh; }
        .app-topbar { padding: 18px 20px 0; }
        .app-nav {
            display: flex;
            width: min(100%, 1160px);
            min-height: 68px;
            align-items: center;
            justify-content: space-between;
            gap: 22px;
            margin: 0 auto;
            padding: 10px 14px 10px 18px;
            border: 1px solid var(--app-line);
            border-radius: 18px;
            background: rgba(255,255,255,.82);
            box-shadow: 0 10px 30px rgba(54, 29, 62, .055);
            backdrop-filter: blur(12px);
        }
        .app-brand {
            display: inline-flex;
            flex: 0 0 auto;
            align-items: center;
            gap: 10px;
            color: var(--app-plum);
            font-size: 16px;
            font-weight: 850;
            letter-spacing: -.04em;
            text-decoration: none;
        }
        .app-brand-mark {
            display: grid;
            width: 36px;
            height: 36px;
            place-items: center;
            border-radius: 13px;
            background: #f7e4f3;
            color: #a7278d;
            font-size: 17px;
        }
        .app-nav-links, .app-nav-actions { display: flex; align-items: center; gap: 8px; }
        .app-nav-links { flex: 1; justify-content: center; }
        .app-nav a.app-nav-link, .app-nav-actions a {
            display: inline-flex;
            min-height: 38px;
            align-items: center;
            justify-content: center;
            padding: 0 12px;
            border-radius: 11px;
            color: #64566a;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
            transition: background .18s ease, color .18s ease;
        }
        .app-nav a.app-nav-link:hover, .app-nav-actions a:hover { background: #f7edf7; color: var(--app-plum); }
        .app-nav-actions { flex: 0 0 auto; }
        .app-nav-actions a.app-nav-primary {
            background: var(--app-pink);
            color: #fff;
            box-shadow: 0 5px 14px rgba(217,44,166,.17);
        }
        .app-nav-actions a.app-nav-primary:hover { background: #bd218f; color: #fff; }
        .app-nav-user { color: var(--app-muted); font-size: 12px; font-weight: 700; }
        .app-main {
            width: min(100% - 40px, 1120px);
            max-width: none;
            margin: 32px auto 0;
            padding: 0 0 48px;
        }
        .app-footer {
            width: min(100% - 40px, 1120px);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            margin: 0 auto;
            padding: 18px 2px 26px;
            border-top: 1px solid var(--app-line);
            color: #867b89;
            font-size: 11px;
        }
        .app-footer-links { display: flex; flex-wrap: wrap; gap: 16px; }
        .app-footer a { color: #76677c; text-decoration: none; }
        .app-footer a:hover { color: var(--app-pink); }
        .card {
            margin: 0 0 18px;
            padding: clamp(22px, 3.2vw, 34px);
            border: 1px solid var(--app-line);
            border-radius: 20px;
            background: rgba(255,255,255,.94);
            box-shadow: var(--app-shadow);
        }
        h1, h2, h3, h4 { color: var(--app-ink); line-height: 1.16; letter-spacing: -.045em; }
        h1 { margin: 0 0 14px; font-size: clamp(28px, 4vw, 40px); font-weight: 850; }
        h2 { margin: 0 0 12px; font-size: clamp(21px, 3vw, 27px); font-weight: 800; }
        h3 { font-size: 19px; font-weight: 800; }
        p { color: var(--app-muted); }
        .card > p:first-child { margin-top: 0; }
        .card > p:last-child { margin-bottom: 0; }
        label { display: block; margin: 13px 0 6px; color: #4f4155; font-size: 13px; font-weight: 750; }
        input:not([type=checkbox]):not([type=radio]), select, textarea {
            display: block;
            width: 100%;
            min-height: 46px;
            margin: 0 0 14px;
            padding: 11px 13px;
            border: 1px solid rgba(65, 43, 70, .17);
            border-radius: 11px;
            outline: none;
            background: #fff;
            color: var(--app-ink);
            box-shadow: 0 2px 5px rgba(40, 20, 50, .025);
            transition: border-color .18s ease, box-shadow .18s ease;
        }
        textarea { min-height: 100px; resize: vertical; }
        input[type=file] { padding: 9px; background: #fcf9fd; }
        input[type=checkbox], input[type=radio] { width: auto; accent-color: var(--app-pink); }
        input:focus, select:focus, textarea:focus {
            border-color: #c64aa7;
            box-shadow: 0 0 0 4px rgba(217,44,166,.1);
        }
        button {
            display: inline-flex;
            width: 100%;
            min-height: 46px;
            align-items: center;
            justify-content: center;
            margin: 8px 0 12px;
            padding: 11px 17px;
            border: 0;
            border-radius: 11px;
            background: var(--app-plum);
            color: #fff;
            font-size: 13px;
            font-weight: 800;
            cursor: pointer;
            transition: transform .18s ease, background .18s ease, box-shadow .18s ease;
        }
        button:hover { transform: translateY(-1px); background: #63206f; box-shadow: 0 8px 16px rgba(72,22,83,.15); }
        button:focus-visible, a:focus-visible { outline: 3px solid rgba(217,44,166,.5); outline-offset: 3px; }
        form { margin: 0; }
        .error {
            padding: 14px 16px;
            border: 1px solid #f3c4cf;
            border-radius: 12px;
            background: #fff1f3;
            color: #a02a46;
        }
        .success {
            margin: 14px 0;
            padding: 14px 16px;
            border: 1px solid #bfe4d2;
            border-radius: 12px;
            background: #effaf4;
            color: #206445;
        }
        .rating-table, table:not(.rating-table) {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            overflow: hidden;
            border: 1px solid var(--app-line);
            border-radius: 13px;
            background: #fff;
            color: #473b4c;
            font-size: 13px;
        }
        .rating-table th, .rating-table td, table:not(.rating-table) th, table:not(.rating-table) td {
            padding: 12px 13px;
            border-right: 1px solid rgba(58,31,65,.08);
            border-bottom: 1px solid rgba(58,31,65,.08);
            text-align: left;
            vertical-align: middle;
        }
        .rating-table thead th, table:not(.rating-table) thead th {
            background: #f5edf7;
            color: #50315a;
            font-size: 11px;
            font-weight: 850;
            letter-spacing: .04em;
        }
        .rating-table tbody tr:last-child th, .rating-table tbody tr:last-child td,
        table:not(.rating-table) tbody tr:last-child th, table:not(.rating-table) tbody tr:last-child td { border-bottom: 0; }
        .rating-table th:last-child, .rating-table td:last-child,
        table:not(.rating-table) th:last-child, table:not(.rating-table) td:last-child { border-right: 0; }
        .rating-table tbody tr:nth-child(even), table:not(.rating-table) tbody tr:nth-child(even) { background: #fdfbfe; }
        .rating-table tbody tr:hover, table:not(.rating-table) tbody tr:hover { background: #fbf3fb; }
        .rating-table select { min-width: 82px; min-height: 38px; margin: 0; padding: 7px; font-size: 12px; }
        fieldset {
            border: 1px solid var(--app-line) !important;
            border-radius: 13px;
            background: #fdfafe;
        }
        legend { padding: 0 6px; color: #4f4155; font-size: 13px; font-weight: 750; }
        hr { height: 1px; margin: 24px 0; border: 0; background: var(--app-line); }
        .auth-page .app-main { width: min(100% - 32px, 560px); padding-top: 26px; }
        .auth-page .app-main .card { padding: clamp(26px, 6vw, 42px); }
        .auth-page .app-main .card > h1 { text-align: center; }
        .auth-page .app-main .card > p { text-align: center; }
        .auth-page .app-main .card > p:last-child { margin-top: 18px; }
        .rating-page .app-main { width: min(100% - 32px, 1120px); }
        .rating-page .app-main .card:first-child { background: linear-gradient(120deg, #fff 0%, #fff8fc 62%, #fff8e8 100%); }
        .dashboard-page .app-main { width: min(100% - 32px, 900px); padding-top: 14px; }
        .dashboard-page .app-main .card:first-child { background: linear-gradient(120deg, #fff 0%, #fff8fc 64%, #fff8e7 100%); }
        .dashboard-page .app-main .card:first-child > p strong { color: var(--app-plum); }
        .results-page .app-main { width: min(100% - 32px, 920px); padding-top: 14px; }
        .results-page .rating-table tbody tr:first-child td { color: var(--app-plum); font-weight: 850; }
        .thanks-page .app-main { width: min(100% - 32px, 760px); padding-top: 42px; }
        .thanks-page .app-main .card { padding: clamp(28px, 6vw, 52px); text-align: center; }
        .admin-page .app-main { width: min(100% - 32px, 1240px); }
        .admin-page .app-main .card > h2 { padding-bottom: 12px; border-bottom: 1px solid var(--app-line); }
        .admin-page .app-main .card p { line-height: 1.7; }
        .admin-page .app-main table { min-width: 600px; }
        .admin-page .app-main .card > div[style*="overflow"] { border-radius: 13px; }
        .admin-page .app-main a { font-weight: 700; }
        @media (max-width: 760px) {
            .app-topbar { padding: 10px 12px 0; }
            .app-nav { min-height: 58px; flex-wrap: wrap; gap: 7px; padding: 9px 11px; border-radius: 15px; }
            .app-brand { font-size: 14px; }
            .app-brand-mark { width: 32px; height: 32px; }
            .app-nav-links { order: 3; flex: 1 0 100%; justify-content: flex-start; overflow-x: auto; }
            .app-nav a.app-nav-link, .app-nav-actions a { min-height: 34px; padding: 0 9px; font-size: 11px; white-space: nowrap; }
            .app-nav-actions { margin-left: auto; }
            .app-nav-user { display: none; }
            .app-main { width: min(100% - 24px, 1120px); margin-top: 20px; }
            .app-footer { width: min(100% - 24px, 1120px); flex-direction: column; align-items: flex-start; }
            .card { margin-bottom: 13px; border-radius: 16px; }
            .rating-table, table:not(.rating-table) { font-size: 12px; }
            .rating-table th, .rating-table td, table:not(.rating-table) th, table:not(.rating-table) td { padding: 9px; }
            .rating-page .app-main { width: min(100% - 24px, 1120px); }
            .dashboard-page .app-main, .results-page .app-main, .thanks-page .app-main, .auth-page .app-main, .admin-page .app-main { width: min(100% - 24px, 1240px); }
            .admin-page .app-main table { min-width: 560px; }
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { scroll-behavior: auto !important; transition-duration: .01ms !important; }
        }
    </style>
</head>
<body class="@yield('body_class')">
    @if (request()->routeIs('public.home'))
        <div class="container">
            @yield('content')
        </div>
    @else
        <div class="app-frame">
            <header class="app-topbar">
                <nav class="app-nav" aria-label="Navigasi utama">
                    <a class="app-brand" href="{{ route('public.home') }}">
                        <span class="app-brand-mark" aria-hidden="true">✦</span>
                        <span>SPK E-Wallet</span>
                    </a>
                    <div class="app-nav-links">
                        <a class="app-nav-link" href="{{ route('public.home') }}">Beranda</a>
                        <a class="app-nav-link" href="{{ route('ratings.create') }}">Survei</a>
                        <a class="app-nav-link" href="{{ route('public.results') }}">Peringkat</a>
                        @auth
                            @if (auth()->user()->role === 'admin')
                                <a class="app-nav-link" href="{{ route('admin.calculations.index') }}">Perhitungan</a>
                                <a class="app-nav-link" href="{{ route('admin.imports.index') }}">Impor Excel</a>
                            @endif
                        @endauth
                    </div>
                    <div class="app-nav-actions">
                        @auth
                            <span class="app-nav-user">{{ auth()->user()->name }}</span>
                            <a href="{{ route('dashboard') }}">Dashboard</a>
                        @else
                            <a href="{{ route('login') }}">Masuk</a>
                            <a class="app-nav-primary" href="{{ route('ratings.create') }}">Isi survei</a>
                        @endauth
                    </div>
                </nav>
            </header>
            <main class="container app-main">
                @yield('content')
            </main>
            <footer class="app-footer">
                <a class="app-brand" href="{{ route('public.home') }}"><span class="app-brand-mark" aria-hidden="true">✦</span><span>SPK E-Wallet</span></a>
                <div class="app-footer-links">
                    <a href="{{ route('ratings.create') }}">Isi survei</a>
                    <a href="{{ route('public.results') }}">Hasil peringkat</a>
                </div>
                <span>Metode SMART · © {{ date('Y') }}</span>
            </footer>
        </div>
    @endif
</body>
</html>
