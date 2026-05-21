@extends('layouts.portal')

@section('content')
    <div class="panel">
        <div class="header-row">
            <h1 style="margin:0;font-size:22px;">Nuova segnalazione</h1>
            <span class="badge">canale interno</span>
        </div>
        <p class="hint" style="margin-top:8px;">
            Compila i campi richiesti. Al termine riceverai un codice pratica e un secret per seguire gli aggiornamenti.
        </p>

        @if ($errors->any())
            <div class="alert error">
                Verifica i dati inseriti e riprova.
            </div>
        @endif

        <form method="POST" action="{{ route('portal.ui.store', ['tenant' => $tenant->slug]) }}" enctype="multipart/form-data">
            @csrf
            <div class="grid cols-2">
                <div>
                    <label for="reporter_type">Tipo segnalazione</label>
                    <select id="reporter_type" name="reporter_type" required>
                        <option value="anonymous" @selected(old('reporter_type') === 'anonymous')>Anonima</option>
                        <option value="identified" @selected(old('reporter_type') === 'identified')>Nominativa</option>
                    </select>
                </div>
                <div>
                    <label for="category_slug">Categoria</label>
                    <select id="category_slug" name="category_slug">
                        <option value="">Seleziona una categoria</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->slug }}" @selected(old('category_slug') === $category->slug)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="spacer">
                <label for="subject">Oggetto</label>
                <input id="subject" name="subject" type="text" maxlength="255" value="{{ old('subject') }}">
            </div>

            <div class="spacer">
                <label for="description">Descrizione</label>
                <textarea id="description" name="description" minlength="20" maxlength="20000" required>{{ old('description') }}</textarea>
                <div class="hint">Inserisci fatti, periodo, persone coinvolte e elementi utili all'analisi.</div>
            </div>

            <div class="grid cols-2 spacer">
                <div>
                    <label for="reporter_name">Nome segnalante (se nominativa)</label>
                    <input id="reporter_name" name="reporter[name]" type="text" maxlength="255" value="{{ old('reporter.name') }}">
                </div>
                <div>
                    <label for="reporter_email">Email segnalante (se nominativa)</label>
                    <input id="reporter_email" name="reporter[email]" type="email" maxlength="255" value="{{ old('reporter.email') }}">
                </div>
            </div>

            <div class="spacer">
                <label for="reporter_phone">Telefono segnalante (opzionale)</label>
                <input id="reporter_phone" name="reporter[phone]" type="text" maxlength="40" value="{{ old('reporter.phone') }}">
            </div>

            <div class="spacer">
                <label for="attachments">Allegati</label>
                <input id="attachments" name="attachments[]" type="file" multiple>
                <div class="hint">Massimo 5 file, 10MB ciascuno. Formati: pdf, doc, docx, png, jpg, jpeg, txt, zip.</div>
            </div>

            <div class="actions">
                <button class="btn" type="submit">Invia segnalazione</button>
                <a class="btn secondary" href="{{ route('portal.ui.access.form', ['tenant' => $tenant->slug]) }}">Ho gia un codice pratica</a>
            </div>
        </form>
    </div>
@endsection

