<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Whistleblowing SaaS</title>
    <style>
        body {
            margin: 0;
            font-family: "Segoe UI", "Helvetica Neue", Arial, sans-serif;
            background: #f2f5f8;
            color: #182633;
        }
        .wrap {
            width: min(760px, 94vw);
            margin: 44px auto;
        }
        .panel {
            background: #fff;
            border: 1px solid #d6dde4;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 10px 24px rgba(10, 28, 45, 0.06);
        }
        h1 { margin: 0 0 8px 0; font-size: 24px; }
        p { margin: 0 0 12px 0; color: #5a6876; font-size: 14px; }
        label { font-size: 13px; font-weight: 600; display: block; margin-bottom: 6px; }
        .row { display: flex; gap: 10px; flex-wrap: wrap; }
        input {
            flex: 1 1 280px;
            border: 1px solid #c3cdd6;
            border-radius: 8px;
            padding: 10px 12px;
            font-size: 14px;
        }
        button {
            border: 0;
            border-radius: 8px;
            background: #0e6ba8;
            color: #fff;
            font-weight: 600;
            padding: 10px 14px;
            cursor: pointer;
        }
        ul { margin: 14px 0 0 0; padding-left: 18px; }
        li { margin-bottom: 4px; }
        a { color: #0c5f94; text-decoration: none; }
        a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="wrap">
        <div class="panel">
            <h1>Whistleblowing Portal</h1>
            <p>Apri il portale pubblico del tenant usando lo slug aziendale.</p>
            <form onsubmit="event.preventDefault(); window.location.href = '/portal/' + document.getElementById('tenant_slug').value;">
                <label for="tenant_slug">Tenant slug</label>
                <div class="row">
                    <input id="tenant_slug" name="tenant_slug" type="text" placeholder="es. acme" required>
                    <button type="submit">Apri portale</button>
                </div>
            </form>
            @if ($tenants->isNotEmpty())
                <ul>
                    @foreach ($tenants as $tenant)
                        <li><a href="{{ route('portal.ui.create', ['tenant' => $tenant->slug]) }}">{{ $tenant->name }} ({{ $tenant->slug }})</a></li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>
</body>
</html>

