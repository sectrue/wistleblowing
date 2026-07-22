# 000 - Progress log

Registro sintetico delle attivita completate, dei comandi eseguiti e dello stato dei test.

## 2026-05-21 - Fase 1: fondamenta

### Completato
- Creata base Laravel 12 eseguibile via Docker.
- Aggiunta documentazione iniziale in `/tasks`.
- Definite migration iniziali:
  - `tenants`
  - `tenant_settings`
  - `tenant_users`
  - `reports`
  - `report_categories`
  - `report_messages`
  - `report_attachments`
  - `report_events`
  - `audit_logs`
- Definiti enum principali per stati, tipo segnalante, messaggi, allegati, eventi e audit.
- Creati model principali con relazioni e scope tenant-safe.
- Create factory minime.
- Aggiunti test base per isolamento tenant e accesso segnalante via codice + secret.

### File principali
- `composer.json`
- `docker-compose.yml`
- `docker/php/Dockerfile`
- `database/migrations/*`
- `app/Enums/*`
- `app/Models/*`
- `database/factories/*`
- `tests/Feature/TenantIsolationTest.php`
- `tests/Feature/ReporterAccessTest.php`

### Comandi rilevanti
```bash
docker compose run --rm app composer install
docker compose run --rm app php artisan key:generate --ansi
docker compose run --rm app php artisan migrate --force
docker compose run --rm app php artisan test
```

### Esito
- Migration iniziali applicate.
- Test verdi.

## 2026-05-21 - Fase 2: autenticazione backoffice e tenant security

### Completato
- Integrato Laravel Sanctum per autenticazione backoffice/API.
- Integrato Spatie Laravel Permission.
- Creati ruoli iniziali:
  - `super_admin`
  - `tenant_admin`
  - `case_manager`
  - `auditor`
- Aggiunto middleware `tenant.context` per risoluzione tenant da header `X-Tenant-Slug`.
- Aggiunto `TenantContext` runtime per policy tenant-aware.
- Aggiunte policy base:
  - report
  - allegati
  - audit log
- Aggiornato model `User` con Sanctum, Spatie Roles e membership tenant.
- Aggiunta route backoffice protetta `GET /backoffice/ping`.

### File principali
- `app/Http/Middleware/ResolveTenantContext.php`
- `app/Support/TenantContext.php`
- `app/Policies/ReportPolicy.php`
- `app/Policies/ReportAttachmentPolicy.php`
- `app/Policies/AuditLogPolicy.php`
- `app/Providers/AuthServiceProvider.php`
- `app/Enums/SystemRole.php`
- `database/seeders/RolesAndPermissionsSeeder.php`
- `database/migrations/2026_05_21_000004_create_personal_access_tokens_table.php`
- `database/migrations/2026_05_21_000005_create_permission_tables.php`
- `tests/Feature/BackofficeTenantMiddlewareTest.php`
- `tests/Feature/ReportPolicyTest.php`
- `tests/Feature/RolesSeederTest.php`

### Comandi rilevanti
```bash
docker compose run --rm app composer dump-autoload
docker compose run --rm app php artisan migrate:fresh --force
docker compose run --rm app php artisan test
```

### Esito
- Tenant context e policy verificati.
- Ruoli iniziali verificati.
- Test verdi.

## 2026-05-21 - Fase 3: portale segnalante API

### Completato
- Aggiunte rotte pubbliche tenant-based:
  - `POST /portal/{tenant:slug}/reports`
  - `POST /portal/{tenant:slug}/reports/access`
  - `POST /portal/{tenant:slug}/reports/messages`
- Implementato controller pubblico per creazione, accesso e messaggi.
- Implementato service layer `ReporterPortalService`.
- Aggiunte Form Request per validazioni robuste.
- Implementato accesso pratica con `public_code + secret`.
- Secret generato one-time e salvato solo come hash.
- Allegati caricati su storage privato locale, predisposto per astrazione Laravel/S3.
- Eventi pratica registrati su creazione, accesso e messaggi.
- Rate limit applicato al portale pubblico.

### File principali
- `app/Http/Controllers/Portal/PublicReportController.php`
- `app/Services/Portal/ReporterPortalService.php`
- `app/Http/Requests/Portal/StorePublicReportRequest.php`
- `app/Http/Requests/Portal/ReporterAccessRequest.php`
- `app/Http/Requests/Portal/StoreReporterMessageRequest.php`
- `routes/web.php`
- `tests/Feature/PublicPortalReportFlowTest.php`

### Comandi rilevanti
```bash
docker compose run --rm app composer dump-autoload
docker compose run --rm app php artisan test
```

### Esito
- Flusso pubblico API verificato:
  - creazione pratica
  - accesso con secret corretto
  - rifiuto con secret errato
  - messaggio segnalante
  - rate limit
- Test verdi.

## Stato corrente

## 2026-07-22 - Fase 4: backoffice case management MVP

### Completato
- Aggiunto login backoffice session-based.
- Aggiunto tenant context per route backoffice browser (`/backoffice/{tenant:slug}`), mantenendo compatibilita con header `X-Tenant-Slug`.
- Implementata dashboard backoffice con contatori per stato e pratiche recenti.
- Implementata lista segnalazioni filtrabile per stato e ricerca testuale.
- Implementato dettaglio segnalazione con:
  - dati operativi;
  - dati sensibili separati;
  - cambio stato;
  - messaggi verso segnalante;
  - note interne;
  - allegati in sola lettura;
  - timeline eventi pratica.
- Centralizzata logica operativa in `CaseManagementService`.
- Aggiunti audit/eventi per vista gestore, cambio stato, messaggi e note.
- Aggiunto seeder demo backoffice.
- Aggiunti test feature backoffice.

### File principali
- `app/Http/Controllers/Backoffice/AuthController.php`
- `app/Http/Controllers/Backoffice/DashboardController.php`
- `app/Http/Controllers/Backoffice/ReportController.php`
- `app/Http/Requests/Backoffice/UpdateReportStatusRequest.php`
- `app/Http/Requests/Backoffice/StoreBackofficeMessageRequest.php`
- `app/Http/Requests/Backoffice/StoreInternalNoteRequest.php`
- `app/Services/Backoffice/CaseManagementService.php`
- `resources/views/layouts/backoffice.blade.php`
- `resources/views/backoffice/auth/login.blade.php`
- `resources/views/backoffice/dashboard.blade.php`
- `resources/views/backoffice/reports/index.blade.php`
- `resources/views/backoffice/reports/show.blade.php`
- `database/seeders/DemoBackofficeSeeder.php`
- `tests/Feature/BackofficeCaseManagementTest.php`
- `routes/web.php`

### Comandi rilevanti
```bash
docker compose run --rm app composer dump-autoload
docker compose run --rm app php artisan test --compact
docker compose exec app composer dump-autoload
docker compose exec app php artisan optimize:clear
docker compose exec app php artisan db:seed --class="Database\Seeders\DemoBackofficeSeeder" --force
```

### Esito
- Login backoffice disponibile su `http://localhost:8000/backoffice/login`.
- Credenziali demo:
  - tenant `acme`
  - email `case.manager@acme.test`
  - password `password`
- Test backoffice aggiunti e suite verde.

## 2026-07-22 - UI portale pubblico e memoria progetto

### Completato
- Implementata UI Blade MVP del portale segnalante per tenant.
- Aggiunte pagine:
  - home/selezione tenant;
  - nuova segnalazione;
  - conferma codice pratica + secret;
  - accesso pratica;
  - dettaglio pratica con messaggi.
- Rifinita UX/compliance del portale:
  - default segnalazione anonima;
  - campi identificativi nascosti finche non si sceglie nominativa;
  - errori campo-per-campo;
  - focus visibile;
  - alert accessibili;
  - microcopy privacy/riservatezza.
- Creato file memoria progetto `PROJECT_MEMORY.md`.
- Verificato runtime Docker attivo:
  - `wistleblowing-app-1`
  - `wistleblowing-mysql-1`
- Verificato portale demo `http://localhost:8000/portal/acme`.

### File principali
- `PROJECT_MEMORY.md`
- `resources/views/layouts/portal.blade.php`
- `resources/views/portal/home.blade.php`
- `resources/views/portal/create.blade.php`
- `resources/views/portal/confirmation.blade.php`
- `resources/views/portal/access.blade.php`
- `resources/views/portal/case.blade.php`
- `app/Http/Controllers/Portal/PortalUiController.php`

### Comandi rilevanti
```bash
docker compose ps
docker compose run --rm app php artisan test --compact
```

### Esito
- UI portale pubblico navigabile.
- Docker runtime attivo.
- Prossimo blocco consigliato: Fase 4 backoffice case management.

## Stato corrente

### Ultima verifica
```bash
docker compose run --rm app php artisan test --compact
```

### Risultato
- `12 passed`
- `37 assertions`

## Prossime opzioni

1. Implementare backoffice case management, Fase 4 della roadmap principale.
2. Aggiungere hardening privacy/compliance: cifratura campi sensibili, audit esteso, retention.
3. Estendere UI/test del backoffice e completare quality gate.
