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

### Ultima verifica
```bash
docker compose run --rm app php artisan test --compact
```

### Risultato
- `12 passed`
- `37 assertions`

## Prossime opzioni

1. Implementare UI MVP del portale segnalante, punti 1-5 di `006-ui-roadmap.md`.
2. Implementare backoffice case management, Fase 4 della roadmap principale.
3. Aggiungere hardening privacy/compliance: cifratura campi sensibili, audit esteso, retention.
