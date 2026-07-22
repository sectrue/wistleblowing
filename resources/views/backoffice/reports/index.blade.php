@extends('layouts.backoffice')

@section('content')
    <div class="topbar">
        <div>
            <h1>Segnalazioni</h1>
            <div class="muted">Lista tenant-safe delle pratiche.</div>
        </div>
    </div>

    <div class="panel">
        <form method="GET" action="{{ route('backoffice.reports.index', ['tenant' => $tenant->slug]) }}">
            <div class="grid cols-3">
                <div>
                    <label for="q">Cerca</label>
                    <input id="q" name="q" type="search" value="{{ request('q') }}" placeholder="Codice, oggetto, testo">
                </div>
                <div>
                    <label for="status">Stato</label>
                    <select id="status" name="status">
                        <option value="">Tutti</option>
                        @foreach ($statuses as $status)
                            <option value="{{ $status->value }}" @selected(request('status') === $status->value)>{{ $status->value }}</option>
                        @endforeach
                    </select>
                </div>
                <div style="align-self:end;">
                    <button class="btn" type="submit">Filtra</button>
                    <a class="btn secondary" href="{{ route('backoffice.reports.index', ['tenant' => $tenant->slug]) }}">Reset</a>
                </div>
            </div>
        </form>
    </div>

    <div class="panel">
        <table>
            <thead>
                <tr>
                    <th>Codice</th>
                    <th>Oggetto</th>
                    <th>Categoria</th>
                    <th>Stato</th>
                    <th>Segnalante</th>
                    <th>Data</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($reports as $report)
                    <tr>
                        <td>{{ $report->public_code }}</td>
                        <td>{{ $report->subject ?: 'Non indicato' }}</td>
                        <td>{{ $report->category?->name ?: 'Non indicata' }}</td>
                        <td><span class="badge">{{ $report->status->value }}</span></td>
                        <td>{{ $report->reporter_type->value }}</td>
                        <td>{{ optional($report->reported_at)->format('d/m/Y H:i') }}</td>
                        <td><a href="{{ route('backoffice.reports.show', ['tenant' => $tenant->slug, 'report' => $report]) }}">Apri</a></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">Nessuna segnalazione trovata.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div style="margin-top:12px;">{{ $reports->links() }}</div>
    </div>
@endsection

