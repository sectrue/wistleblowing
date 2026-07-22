<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Portale segnalazioni' }}</title>
    <style>
        :root {
            --bg: #f4f6f8;
            --surface: #ffffff;
            --surface-alt: #f8fafc;
            --text: #15222f;
            --muted: #5e6a74;
            --line: #d6dce1;
            --accent: #0e6ba8;
            --accent-soft: #dff0fb;
            --ok: #13643a;
            --ok-soft: #def6e8;
            --warn: #854f00;
            --warn-soft: #fff0d9;
            --danger: #992e2e;
            --danger-soft: #fce3e3;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: "Segoe UI", "Helvetica Neue", Arial, sans-serif;
            color: var(--text);
            background: linear-gradient(180deg, #eef3f7 0%, #f8fafc 100%);
        }
        .shell {
            width: min(980px, 94vw);
            margin: 0 auto;
            padding: 20px 0 36px;
        }
        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 16px;
        }
        .brand {
            font-size: 14px;
            font-weight: 700;
            letter-spacing: 0;
        }
        .brand small {
            display: block;
            font-size: 12px;
            color: var(--muted);
            font-weight: 500;
            margin-top: 2px;
        }
        .panel {
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: 8px;
            padding: 18px;
            box-shadow: 0 8px 24px rgba(11, 34, 50, 0.05);
        }
        .grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 12px;
        }
        @media (min-width: 768px) {
            .grid.cols-2 { grid-template-columns: 1fr 1fr; }
        }
        label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 6px;
        }
        input, select, textarea {
            width: 100%;
            border: 1px solid #c8d1d8;
            border-radius: 8px;
            padding: 10px 12px;
            font-size: 14px;
            background: #fff;
            color: var(--text);
        }
        input:focus, select:focus, textarea:focus, .btn:focus {
            outline: 2px solid #0a5a8d;
            outline-offset: 1px;
        }
        textarea { min-height: 140px; resize: vertical; }
        .hint { font-size: 12px; color: var(--muted); margin-top: 6px; }
        .field-error { font-size: 12px; color: var(--danger); margin-top: 6px; }
        .is-invalid { border-color: #d07070; background: #fff9f9; }
        .actions { display: flex; flex-wrap: wrap; gap: 10px; margin-top: 14px; }
        .btn {
            border: 1px solid transparent;
            border-radius: 8px;
            padding: 10px 14px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            background: var(--accent);
        }
        .btn.secondary {
            color: var(--text);
            background: #fff;
            border-color: #bcc7cf;
        }
        .badge {
            display: inline-flex;
            align-items: center;
            border-radius: 999px;
            padding: 4px 10px;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0;
            text-transform: lowercase;
            background: var(--accent-soft);
            color: #0d4f7c;
        }
        .alert {
            border-radius: 8px;
            border: 1px solid transparent;
            padding: 11px 12px;
            font-size: 14px;
            margin-bottom: 12px;
        }
        .alert.ok { background: var(--ok-soft); color: var(--ok); border-color: #b9e6cc; }
        .alert.warn { background: var(--warn-soft); color: var(--warn); border-color: #f2d8a7; }
        .alert.error { background: var(--danger-soft); color: var(--danger); border-color: #f0b4b4; }
        .timeline { display: grid; gap: 8px; margin-top: 10px; }
        .timeline-item {
            border: 1px solid var(--line);
            background: var(--surface-alt);
            border-radius: 8px;
            padding: 10px 12px;
        }
        .meta { font-size: 12px; color: var(--muted); margin-bottom: 4px; }
        .code-box {
            border: 1px dashed #8eb5cf;
            background: #f2f9ff;
            border-radius: 8px;
            padding: 12px;
            font-family: Consolas, "Courier New", monospace;
            overflow-wrap: anywhere;
            font-size: 14px;
        }
        .header-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }
        .spacer { margin-top: 16px; }
        .sr-only {
            position: absolute;
            width: 1px;
            height: 1px;
            padding: 0;
            margin: -1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            border: 0;
        }
    </style>
</head>
<body>
<div class="shell">
    <div class="topbar">
        <div class="brand">
            Portale Segnalazioni
            <small>{{ $tenant->name }}</small>
        </div>
        <a class="btn secondary" href="{{ route('portal.ui.access.form', ['tenant' => $tenant->slug]) }}">Accedi a una pratica</a>
    </div>
    @yield('content')
</div>
</body>
</html>
