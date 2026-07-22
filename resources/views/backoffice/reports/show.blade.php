@extends('layouts.backoffice')

@section('content')
    <div class="topbar">
        <div>
            <h1>Pratica {{ $report->public_code }}</h1>
            <div class="muted">Ultimo accesso gestore: {{ optional($report->last_manager_access_at)->format('d/m/Y H:i') ?: 'non registrato' }}</div>
        </div>
        <a class="btn secondary" href="{{ route('backoffice.reports.index', ['tenant' => $tenant->slug]) }}">Torna alla lista</a>
    </div>

    @if (session('status'))
        <div class="alert">{{ session('status') }}</div>
    @endif

    <div class="grid cols-2">
        <section class="panel">
            <h2>Dati operativi</h2>
            <p><strong>Stato:</strong> <span class="badge">{{ $report->status->value }}</span></p>
            <p><strong>Tipo segnalante:</strong> {{ $report->reporter_type->value }}</p>
            <p><strong>Categoria:</strong> {{ $report->category?->name ?: 'Non indicata' }}</p>
            <p><strong>Oggetto:</strong> {{ $report->subject ?: 'Non indicato' }}</p>
            <p><strong>Data:</strong> {{ optional($report->reported_at)->format('d/m/Y H:i') }}</p>
        </section>

        <section class="panel">
            <h2>Cambio stato</h2>
            @can('update', $report)
                <form method="POST" action="{{ route('backoffice.reports.status', ['tenant' => $tenant->slug, 'report' => $report]) }}">
                    @csrf
                    @method('PATCH')
                    <label for="status">Nuovo stato</label>
                    <select id="status" name="status" required>
                        @foreach ($statuses as $status)
                            <option value="{{ $status->value }}" @selected($report->status === $status)>{{ $status->value }}</option>
                        @endforeach
                    </select>
                    @error('status')<div class="error">{{ $message }}</div>@enderror

                    <label for="reason" style="margin-top:10px;">Motivazione</label>
                    <textarea id="reason" name="reason">{{ old('reason') }}</textarea>
                    @error('reason')<div class="error">{{ $message }}</div>@enderror

                    <div class="actions">
                        <button class="btn" type="submit">Aggiorna stato</button>
                    </div>
                </form>
            @else
                <div class="muted">Il tuo ruolo consente la consultazione, non la modifica dello stato.</div>
            @endcan
        </section>
    </div>

    <section class="panel">
        <h2>Descrizione</h2>
        <p style="white-space:pre-wrap;">{{ $report->description }}</p>
    </section>

    @if ($report->reporter_sensitive_data || $report->involved_sensitive_data)
        <section class="panel">
            <h2>Dati sensibili</h2>
            <div class="sensitive">
                @if ($report->reporter_sensitive_data)
                    <p><strong>Dati segnalante:</strong></p>
                    <pre style="white-space:pre-wrap;margin:0 0 10px;">{{ json_encode($report->reporter_sensitive_data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                @endif
                @if ($report->involved_sensitive_data)
                    <p><strong>Soggetti coinvolti:</strong></p>
                    <pre style="white-space:pre-wrap;margin:0;">{{ json_encode($report->involved_sensitive_data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                @endif
            </div>
        </section>
    @endif

    <div class="grid cols-2">
        <section class="panel">
            <h2>Messaggi e note</h2>
            @forelse ($report->messages as $message)
                <div class="message">
                    <div class="muted">
                        {{ $message->direction->value }}
                        @if ($message->user)
                            - {{ $message->user->name }}
                        @endif
                        - {{ optional($message->created_at)->format('d/m/Y H:i') }}
                    </div>
                    <div style="white-space:pre-wrap;margin-top:5px;">{{ $message->body }}</div>
                </div>
            @empty
                <div class="muted">Nessun messaggio o nota interna.</div>
            @endforelse
        </section>

        <section class="panel">
            <h2>Azioni comunicazione</h2>
            @can('update', $report)
                <form method="POST" action="{{ route('backoffice.reports.messages.store', ['tenant' => $tenant->slug, 'report' => $report]) }}">
                    @csrf
                    <label for="message_body">Messaggio al segnalante</label>
                    <textarea id="message_body" name="body">{{ old('body') }}</textarea>
                    <div class="actions">
                        <button class="btn" type="submit">Invia al segnalante</button>
                    </div>
                </form>

                <form method="POST" action="{{ route('backoffice.reports.notes.store', ['tenant' => $tenant->slug, 'report' => $report]) }}" style="margin-top:16px;">
                    @csrf
                    <label for="note_body">Nota interna</label>
                    <textarea id="note_body" name="body"></textarea>
                    <div class="actions">
                        <button class="btn secondary" type="submit">Salva nota interna</button>
                    </div>
                </form>
            @else
                <div class="muted">Il tuo ruolo non consente l'invio di messaggi o note.</div>
            @endcan
        </section>
    </div>

    <div class="grid cols-2">
        <section class="panel">
            <h2>Allegati</h2>
            @forelse ($report->attachments as $attachment)
                <div class="message">
                    <strong>{{ $attachment->original_name }}</strong>
                    <div class="muted">{{ $attachment->mime_type ?: 'tipo non indicato' }} - {{ $attachment->size }} byte - {{ $attachment->visibility->value }}</div>
                </div>
            @empty
                <div class="muted">Nessun allegato disponibile.</div>
            @endforelse
        </section>

        <section class="panel">
            <h2>Audit pratica</h2>
            @forelse ($report->events->sortByDesc('created_at') as $event)
                <div class="message">
                    <div><strong>{{ $event->event_type->value }}</strong></div>
                    <div class="muted">
                        {{ optional($event->created_at)->format('d/m/Y H:i') }}
                        @if ($event->user)
                            - {{ $event->user->name }}
                        @endif
                    </div>
                    @if ($event->from_status || $event->to_status)
                        <div class="muted">Da {{ $event->from_status?->value ?: '-' }} a {{ $event->to_status?->value ?: '-' }}</div>
                    @endif
                </div>
            @empty
                <div class="muted">Nessun evento registrato.</div>
            @endforelse
        </section>
    </div>
@endsection

