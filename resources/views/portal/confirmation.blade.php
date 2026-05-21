@extends('layouts.portal')

@section('content')
    <div class="panel">
        <div class="header-row">
            <h1 style="margin:0;font-size:22px;">Segnalazione registrata</h1>
            <span class="badge">{{ $report->status->value }}</span>
        </div>

        <p class="hint" style="margin-top:8px;">
            Conserva questi dati in modo sicuro. Il secret viene mostrato una sola volta.
        </p>

        <div class="spacer">
            <label>Codice pratica</label>
            <div class="code-box">{{ $report->public_code }}</div>
        </div>

        <div class="spacer">
            <label>Secret</label>
            @if ($secret)
                <div class="code-box">{{ $secret }}</div>
            @else
                <div class="alert warn">Il secret non e piu disponibile in chiaro. Usa quello salvato al primo accesso.</div>
            @endif
        </div>

        <div class="actions">
            <button class="btn secondary" type="button" onclick="window.print()">Stampa</button>
            <a class="btn" href="{{ route('portal.ui.access.form', ['tenant' => $tenant->slug]) }}">Accedi alla pratica</a>
        </div>
    </div>
@endsection

