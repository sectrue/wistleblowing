<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Backoffice whistleblowing' }}</title>
    <style>
        :root {
            --bg: #eef2f5;
            --surface: #ffffff;
            --surface-alt: #f7f9fb;
            --text: #172331;
            --muted: #60707f;
            --line: #d4dde5;
            --accent: #0e6b8f;
            --accent-dark: #084b64;
            --danger: #a33a32;
            --ok: #16623b;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: "Segoe UI", "Helvetica Neue", Arial, sans-serif;
            background: var(--bg);
            color: var(--text);
        }
        .app {
            display: grid;
            grid-template-columns: 230px 1fr;
            min-height: 100vh;
        }
        .sidebar {
            background: #182838;
            color: #f4f7fa;
            padding: 18px;
        }
        .brand { font-weight: 800; font-size: 15px; margin-bottom: 4px; }
        .tenant { color: #b7c6d3; font-size: 13px; margin-bottom: 18px; }
        .nav { display: grid; gap: 6px; }
        .nav a, .logout-button {
            color: #edf4f8;
            text-decoration: none;
            border: 1px solid transparent;
            background: transparent;
            border-radius: 8px;
            padding: 9px 10px;
            font: inherit;
            text-align: left;
            cursor: pointer;
        }
        .nav a:hover, .logout-button:hover { background: rgba(255,255,255,0.08); }
        .main { padding: 22px; }
        .topbar {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            align-items: center;
            margin-bottom: 16px;
        }
        h1 { margin: 0; font-size: 24px; }
        h2 { margin: 0 0 10px; font-size: 18px; }
        .muted { color: var(--muted); font-size: 13px; }
        .panel {
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: 8px;
            padding: 16px;
            margin-bottom: 14px;
            box-shadow: 0 6px 18px rgba(10, 25, 40, 0.04);
        }
        .grid { display: grid; grid-template-columns: 1fr; gap: 12px; }
        @media (min-width: 860px) {
            .grid.cols-3 { grid-template-columns: repeat(3, 1fr); }
            .grid.cols-2 { grid-template-columns: repeat(2, 1fr); }
        }
        table { width: 100%; border-collapse: collapse; font-size: 14px; }
        th, td { padding: 10px 8px; border-bottom: 1px solid var(--line); text-align: left; vertical-align: top; }
        th { color: var(--muted); font-size: 12px; text-transform: uppercase; letter-spacing: 0; }
        input, select, textarea {
            width: 100%;
            border: 1px solid #c7d1da;
            border-radius: 8px;
            padding: 9px 10px;
            font-size: 14px;
            background: #fff;
        }
        textarea { min-height: 100px; resize: vertical; }
        label { display: block; font-size: 13px; font-weight: 700; margin-bottom: 6px; }
        .actions { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 10px; }
        .btn {
            border: 1px solid transparent;
            border-radius: 8px;
            padding: 9px 12px;
            background: var(--accent);
            color: #fff;
            font-weight: 700;
            font-size: 14px;
            text-decoration: none;
            cursor: pointer;
        }
        .btn.secondary { background: #fff; color: var(--text); border-color: #bac6cf; }
        .badge {
            display: inline-flex;
            padding: 4px 8px;
            border-radius: 999px;
            background: #e4f2f8;
            color: var(--accent-dark);
            font-size: 12px;
            font-weight: 800;
        }
        .alert {
            border-radius: 8px;
            padding: 10px 12px;
            margin-bottom: 12px;
            border: 1px solid #b9e2c8;
            background: #e8f8ee;
            color: var(--ok);
            font-size: 14px;
        }
        .error { color: var(--danger); font-size: 12px; margin-top: 5px; }
        .message {
            border: 1px solid var(--line);
            border-radius: 8px;
            padding: 10px;
            background: var(--surface-alt);
            margin-bottom: 8px;
        }
        .sensitive {
            border: 1px solid #ead4a2;
            background: #fff9eb;
            border-radius: 8px;
            padding: 12px;
        }
        @media (max-width: 760px) {
            .app { grid-template-columns: 1fr; }
            .sidebar { position: static; }
            .topbar { align-items: flex-start; flex-direction: column; }
            .main { padding: 14px; }
            table { font-size: 13px; }
        }
    </style>
</head>
<body>
<div class="app">
    <aside class="sidebar">
        <div class="brand">Backoffice</div>
        <div class="tenant">{{ $tenant->name ?? 'Tenant' }}</div>
        @isset($tenant)
            <nav class="nav">
                <a href="{{ route('backoffice.dashboard', ['tenant' => $tenant->slug]) }}">Dashboard</a>
                <a href="{{ route('backoffice.reports.index', ['tenant' => $tenant->slug]) }}">Segnalazioni</a>
                <form method="POST" action="{{ route('backoffice.logout') }}">
                    @csrf
                    <button class="logout-button" type="submit">Logout</button>
                </form>
            </nav>
        @endisset
    </aside>
    <main class="main">
        @yield('content')
    </main>
</div>
</body>
</html>

