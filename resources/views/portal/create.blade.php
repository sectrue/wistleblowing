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
        <p class="hint">
            Il canale supporta segnalazioni anonime e nominative. Se scegli la versione nominativa, i dati identificativi sono trattati in modo riservato.
        </p>

        @if ($errors->any())
            <div class="alert error" role="alert" aria-live="assertive">
                Verifica i dati inseriti e riprova.
            </div>
        @endif

        <form method="POST" action="{{ route('portal.ui.store', ['tenant' => $tenant->slug]) }}" enctype="multipart/form-data">
            @csrf
            <div class="grid cols-2">
                <div>
                    <label for="reporter_type">Tipo segnalazione</label>
                    <select id="reporter_type" name="reporter_type" required @class(['is-invalid' => $errors->has('reporter_type')])>
                        <option value="anonymous" @selected(old('reporter_type', 'anonymous') === 'anonymous')>Anonima</option>
                        <option value="identified" @selected(old('reporter_type') === 'identified')>Nominativa</option>
                    </select>
                    @error('reporter_type')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>
                <div>
                    <label for="category_slug">Categoria</label>
                    <select id="category_slug" name="category_slug" @class(['is-invalid' => $errors->has('category_slug')])>
                        <option value="">Seleziona una categoria</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->slug }}" @selected(old('category_slug') === $category->slug)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                    @error('category_slug')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="spacer">
                <label for="subject">Oggetto</label>
                <input id="subject" name="subject" type="text" maxlength="255" value="{{ old('subject') }}" @class(['is-invalid' => $errors->has('subject')])>
                @error('subject')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="spacer">
                <label for="description">Descrizione</label>
                <textarea id="description" name="description" minlength="20" maxlength="20000" required @class(['is-invalid' => $errors->has('description')])>{{ old('description') }}</textarea>
                <div class="hint">Inserisci fatti, periodo, persone coinvolte e elementi utili all'analisi.</div>
                @error('description')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            <div id="identified_fields" class="grid cols-2 spacer">
                <div>
                    <label for="reporter_name">Nome segnalante (se nominativa)</label>
                    <input id="reporter_name" name="reporter[name]" type="text" maxlength="255" value="{{ old('reporter.name') }}" @class(['is-invalid' => $errors->has('reporter.name')])>
                    @error('reporter.name')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>
                <div>
                    <label for="reporter_email">Email segnalante (se nominativa)</label>
                    <input id="reporter_email" name="reporter[email]" type="email" maxlength="255" value="{{ old('reporter.email') }}" @class(['is-invalid' => $errors->has('reporter.email')])>
                    @error('reporter.email')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div id="identified_phone" class="spacer">
                <label for="reporter_phone">Telefono segnalante (opzionale)</label>
                <input id="reporter_phone" name="reporter[phone]" type="text" maxlength="40" value="{{ old('reporter.phone') }}" @class(['is-invalid' => $errors->has('reporter.phone')])>
                @error('reporter.phone')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="spacer">
                <label for="attachments">Allegati</label>
                <input id="attachments" name="attachments[]" type="file" multiple @class(['is-invalid' => $errors->has('attachments') || $errors->has('attachments.*')])>
                <div class="hint">Massimo 5 file, 10MB ciascuno. Formati: pdf, doc, docx, png, jpg, jpeg, txt, zip.</div>
                @error('attachments')
                    <div class="field-error">{{ $message }}</div>
                @enderror
                @error('attachments.*')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="actions">
                <button class="btn" type="submit">Invia segnalazione</button>
                <a class="btn secondary" href="{{ route('portal.ui.access.form', ['tenant' => $tenant->slug]) }}">Ho gia un codice pratica</a>
            </div>
        </form>
    </div>
    <script>
        (function () {
            const typeSelect = document.getElementById('reporter_type');
            const identifiedGroup = document.getElementById('identified_fields');
            const phoneGroup = document.getElementById('identified_phone');

            function syncReporterFields() {
                const isIdentified = typeSelect.value === 'identified';
                identifiedGroup.style.display = isIdentified ? 'grid' : 'none';
                phoneGroup.style.display = isIdentified ? 'block' : 'none';
            }

            typeSelect.addEventListener('change', syncReporterFields);
            syncReporterFields();
        })();
    </script>
@endsection
