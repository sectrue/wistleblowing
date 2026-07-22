<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accesso backoffice</title>
    <style>
        body { margin: 0; font-family: "Segoe UI", Arial, sans-serif; background: #edf2f5; color: #172331; }
        .wrap { width: min(430px, 92vw); margin: 56px auto; }
        .panel { background: #fff; border: 1px solid #d5dee5; border-radius: 8px; padding: 18px; box-shadow: 0 8px 22px rgba(10, 25, 40, .05); }
        h1 { margin: 0 0 8px; font-size: 22px; }
        p { margin: 0 0 14px; color: #60707f; font-size: 13px; }
        label { display: block; font-size: 13px; font-weight: 700; margin: 12px 0 6px; }
        input, select { width: 100%; border: 1px solid #c7d1da; border-radius: 8px; padding: 10px; font-size: 14px; }
        button { width: 100%; margin-top: 14px; border: 0; border-radius: 8px; background: #0e6b8f; color: #fff; padding: 10px; font-weight: 800; cursor: pointer; }
        .error { color: #a33a32; font-size: 12px; margin-top: 5px; }
    </style>
</head>
<body>
<div class="wrap">
    <div class="panel">
        <h1>Accesso backoffice</h1>
        <p>Area riservata ai gestori autorizzati.</p>
        <form method="POST" action="{{ route('backoffice.login.store') }}">
            @csrf
            <label for="tenant_slug">Tenant</label>
            <select id="tenant_slug" name="tenant_slug" required>
                @foreach ($tenants as $tenant)
                    <option value="{{ $tenant->slug }}" @selected(old('tenant_slug') === $tenant->slug)>{{ $tenant->name }}</option>
                @endforeach
            </select>
            @error('tenant_slug')<div class="error">{{ $message }}</div>@enderror

            <label for="email">Email</label>
            <input id="email" name="email" type="email" required value="{{ old('email') }}">
            @error('email')<div class="error">{{ $message }}</div>@enderror

            <label for="password">Password</label>
            <input id="password" name="password" type="password" required>
            @error('password')<div class="error">{{ $message }}</div>@enderror

            <button type="submit">Entra</button>
        </form>
    </div>
</div>
</body>
</html>

