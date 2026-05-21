# 005 - First implementation

## Implementato in questa iterazione
- Base progetto Laravel 12 sorgente.
- Documentazione `/tasks`.
- Migration iniziali.
- Enum principali.
- Model principali.
- Factory minime.
- Test feature per isolamento tenant e accesso pubblico segnalante.

## Da fare subito dopo
- Installare dipendenze con Composer.
- Avviare Docker/PHP runtime.
- Eseguire migration e test.
- Aggiungere middleware tenant resolution.
- Integrare Sanctum e Spatie Permission.

## Comandi previsti
```bash
composer install
php artisan key:generate
php artisan migrate
php artisan test
```

## Nota ambiente
Se PHP/Composer non sono disponibili sull'host, usare Docker Compose o un container Composer/PHP.
