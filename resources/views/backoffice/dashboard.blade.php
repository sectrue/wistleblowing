@extends('layouts.backoffice')

@section('content')
    <div class="topbar">
        <div>
            <h1>Dashboard</h1>
            <div class="muted">Panoramica segnalazioni per {{ $tenant->name }}</div>
        </div>
        <a class="btn" href="{{ route('backoffice.reports.index', ['tenant' => $tenant->slug]) }}">Apri lista</a>
    </div>

    <div class="grid cols-3">
        @foreach ($counts as $status => $count)
            <div class="panel">
                <div class="muted">{{ $status }}</div>
                <div style="font-size:28px;font-weight:900;margin-top:6px;">{{ $count }}</div>
            </div>
        @endforeach
    </div>

    <div class="panel">
        <h2>Pratiche recenti</h2>
        <table>
            <thead>
                <tr>
                    <th>Codice</th>
                    <th>Oggetto</th>
                    <th>Stato</th>
                    <th>Data</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($recentReports as $report)
                    <tr>
                        <td>{{ $report->public_code }}</td>
                        <td>{{ $report->subject ?: 'Non indicato' }}</td>
                        <td><span class="badge">{{ $report->status->value }}</span></td>
                        <td>{{ optional($report->reported_at)->format('d/m/Y H:i') }}</td>
                        <td><a href="{{ route('backoffice.reports.show', ['tenant' => $tenant->slug, 'report' => $report]) }}">Dettaglio</a></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">Nessuna segnalazione disponibile.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection

