@extends('layouts.portal')

@section('content')
    <div class="panel">
        <div class="header-row">
            <div>
                <h1 style="margin:0;font-size:22px;">Pratica {{ $report->public_code }}</h1>
                <div class="hint">Aperta il {{ optional($report->reported_at)->format('d/m/Y H:i') }}</div>
            </div>
            <span class="badge">{{ $report->status->value }}</span>
        </div>

        @if (session('status'))
            <div class="alert ok spacer">{{ session('status') }}</div>
        @endif
        @if ($errors->has('body'))
            <div class="alert error spacer" role="alert" aria-live="assertive">Messaggio non inviato. Verifica il contenuto.</div>
        @endif

        <div class="spacer">
            <label>Oggetto</label>
            <div class="code-box">{{ $report->subject ?: 'Non indicato' }}</div>
        </div>

        <div class="spacer">
            <label>Descrizione iniziale</label>
            <div class="timeline-item">{{ $report->description }}</div>
        </div>

        <div class="spacer">
            <label>Messaggi</label>
            <div class="timeline">
                @forelse ($report->messages as $message)
                    <div class="timeline-item">
                        <div class="meta">
                            {{ $message->direction->value }} - {{ optional($message->created_at)->format('d/m/Y H:i') }}
                        </div>
                        <div>{{ $message->body }}</div>
                    </div>
                @empty
                    <div class="timeline-item">
                        Nessun messaggio disponibile.
                    </div>
                @endforelse
            </div>
        </div>

        <div class="spacer">
            <form method="POST" action="{{ route('portal.ui.messages.store', ['tenant' => $tenant->slug, 'publicCode' => $report->public_code]) }}">
                @csrf
                <label for="body">Invia un messaggio ai gestori</label>
                <textarea id="body" name="body" minlength="2" maxlength="10000" required @class(['is-invalid' => $errors->has('body')])>{{ old('body') }}</textarea>
                @error('body')
                    <div class="field-error">{{ $message }}</div>
                @enderror
                <div class="actions">
                    <button class="btn" type="submit">Invia messaggio</button>
                    <a class="btn secondary" href="{{ route('portal.ui.access.form', ['tenant' => $tenant->slug]) }}">Cambia pratica</a>
                </div>
            </form>
        </div>
    </div>
@endsection

