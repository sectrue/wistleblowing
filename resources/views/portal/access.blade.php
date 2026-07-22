@extends('layouts.portal')

@section('content')
    <div class="panel" style="max-width:640px;margin:0 auto;">
        <h1 style="margin:0 0 8px 0;font-size:22px;">Accedi a una pratica</h1>
        <p class="hint">Inserisci codice pratica e secret ricevuti al momento dell'invio.</p>

        @if ($errors->has('access'))
            <div class="alert error" role="alert" aria-live="assertive">{{ $errors->first('access') }}</div>
        @endif

        <form method="POST" action="{{ route('portal.ui.access', ['tenant' => $tenant->slug]) }}">
            @csrf
            <div class="spacer">
                <label for="public_code">Codice pratica</label>
                <input id="public_code" name="public_code" type="text" maxlength="32" required value="{{ old('public_code') }}" @class(['is-invalid' => $errors->has('public_code')])>
                @error('public_code')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>
            <div class="spacer">
                <label for="secret">Secret</label>
                <input id="secret" name="secret" type="password" minlength="16" maxlength="255" required @class(['is-invalid' => $errors->has('secret')])>
                @error('secret')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>
            <div class="actions">
                <button class="btn" type="submit">Apri pratica</button>
                <a class="btn secondary" href="{{ route('portal.ui.create', ['tenant' => $tenant->slug]) }}">Nuova segnalazione</a>
            </div>
        </form>
    </div>
@endsection
