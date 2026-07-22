# Project Memory

Memoria operativa del progetto. Usala come primo file da leggere quando si riprende il lavoro.

## Identita del progetto

Applicazione SaaS multi-tenant per gestione segnalazioni whistleblowing in contesto italiano/UE.

Riferimenti normativi principali:
- D.Lgs. 24/2023.
- Direttiva UE 2019/1937.
- Linee guida ANAC.
- Indicazioni Garante Privacy su canali interni, riservatezza e protezione dati.

Principio guida: il sistema deve proteggere segnalante, segnalato e soggetti coinvolti, evitando email/PEC come canale principale e usando comunicazioni protette dentro la piattaforma.

## Stack attuale

- Laravel 12.
- Blade per UI MVP.
- MySQL 8.4 via Docker Compose.
- Laravel Sanctum.
- Spatie Laravel Permission.
- Storage Laravel locale privato, predisposto per S3.
- Test con PHPUnit.

Ambiente locale:
- URL app: `http://localhost:8000`.
- Tenant demo: `acme`.
- Portale demo: `http://localhost:8000/portal/acme`.
- Docker context: Docker Desktop / WSL2.

## Repository

GitHub:
- `https://github.com/sectrue/wistleblowing`

Branch principale:
- `main`

Autore Git locale:
- `sectrue <marco@sectrue.com>`

## Stato implementativo

### Completato

- Base Laravel 12 e Docker Compose.
- Migration iniziali.
- Model principali.
- Enum principali.
- Factory minime.
- Multi-tenant con `tenant_id`.
- Ruoli iniziali:
  - `super_admin`
  - `tenant_admin`
  - `case_manager`
  - `auditor`
- Middleware backoffice `tenant.context`.
- Policy base per report, allegati e audit log.
- API portale segnalante.
- UI Blade portale segnalante MVP.
- Backoffice case management MVP.
- File `/tasks` con architettura, schema DB, roadmap, security model, UI roadmap e progress log.

### UI portale pubblico

Pagine attuali:
- Home/selezione tenant: `resources/views/portal/home.blade.php`.
- Form nuova segnalazione: `resources/views/portal/create.blade.php`.
- Conferma codice pratica + secret: `resources/views/portal/confirmation.blade.php`.
- Accesso pratica: `resources/views/portal/access.blade.php`.
- Dettaglio pratica e messaggi: `resources/views/portal/case.blade.php`.
- Layout comune: `resources/views/layouts/portal.blade.php`.

Controller UI:
- `app/Http/Controllers/Portal/PortalUiController.php`.

Controller API:
- `app/Http/Controllers/Portal/PublicReportController.php`.

Service centrale:
- `app/Services/Portal/ReporterPortalService.php`.

## Decisioni importanti

### Segnalante

Il segnalante non ha un normale account utente.

Accesso pratica:
- `public_code`
- `secret`

Il secret e mostrato una sola volta e salvato solo come hash.

### Anonima vs nominativa

La UI consente segnalazioni anonime e nominative.

La scelta e coerente con il modello normativo: il canale anonimo deve essere disponibile, ma la segnalazione nominativa puo esistere se i dati identificativi sono trattati con riservatezza e minimizzazione.

Nella UI:
- default su anonima;
- campi identificativi visibili solo se si sceglie nominativa;
- dati identificativi separati in `reporter_sensitive_data`.

### Privacy e sicurezza

- Non esporre ID interni nel portale pubblico.
- Allegati non pubblici.
- Download allegati solo tramite controller autorizzato in futuro.
- Ogni accesso rilevante alla pratica va tracciato.
- Query backoffice sempre tenant-safe.
- Dati sensibili il piu possibile separati dai dati operativi.
- Predisposizione cifratura campi sensibili da fare in hardening.

## Tabelle principali

- `tenants`
- `tenant_settings`
- `tenant_users`
- `users`
- `reports`
- `report_categories`
- `report_messages`
- `report_attachments`
- `report_events`
- `audit_logs`
- `personal_access_tokens`
- tabelle Spatie Permission

## Stati report

- `received`
- `in_review`
- `waiting_for_reporter`
- `under_investigation`
- `closed`
- `archived`

## Rotte principali

Portale UI:
- `GET /portal/{tenant:slug}`
- `POST /portal/{tenant:slug}/submit`
- `GET /portal/{tenant:slug}/confirmation/{publicCode}`
- `GET /portal/{tenant:slug}/access`
- `POST /portal/{tenant:slug}/access`
- `GET /portal/{tenant:slug}/reports/{publicCode}`
- `POST /portal/{tenant:slug}/reports/{publicCode}/messages`

Portale API:
- `POST /portal/{tenant:slug}/reports`
- `POST /portal/{tenant:slug}/reports/access`
- `POST /portal/{tenant:slug}/reports/messages`

Backoffice placeholder:
- `GET /backoffice/ping`

Backoffice UI:
- `GET /backoffice/login`
- `POST /backoffice/login`
- `POST /backoffice/logout`
- `GET /backoffice/{tenant:slug}`
- `GET /backoffice/{tenant:slug}/reports`
- `GET /backoffice/{tenant:slug}/reports/{report}`
- `PATCH /backoffice/{tenant:slug}/reports/{report}/status`
- `POST /backoffice/{tenant:slug}/reports/{report}/messages`
- `POST /backoffice/{tenant:slug}/reports/{report}/notes`

Demo backoffice:
- URL: `http://localhost:8000/backoffice/login`
- Tenant: `acme`
- Email: `case.manager@acme.test`
- Password: `password`

## Test attuali

Test feature:
- `BackofficeTenantMiddlewareTest`
- `PublicPortalReportFlowTest`
- `ReporterAccessTest`
- `ReportPolicyTest`
- `RolesSeederTest`
- `TenantIsolationTest`
- `BackofficeCaseManagementTest`

Ultimo risultato noto:
- `12 passed`
- `37 assertions`

Comando:
```bash
docker compose run --rm app php artisan test --compact
```

Seeder demo backoffice:
```bash
docker compose exec app php artisan db:seed --class="Database\Seeders\DemoBackofficeSeeder" --force
```

## Comandi utili

Avvio:
```bash
docker compose up -d
```

Migration:
```bash
docker compose exec app php artisan migrate --force
```

Pulizia cache:
```bash
docker compose exec app php artisan optimize:clear
```

Test:
```bash
docker compose run --rm app php artisan test --compact
```

Creazione tenant demo `acme`, se manca:
```bash
docker compose exec mysql mysql -uwhistleblowing -psecret -D whistleblowing -e "INSERT INTO tenants (uuid,name,slug,is_active,created_at,updated_at) SELECT UUID(),'ACME S.p.A.','acme',1,NOW(),NOW() WHERE NOT EXISTS (SELECT 1 FROM tenants WHERE slug='acme'); INSERT INTO tenant_settings (tenant_id,public_portal_enabled,allow_anonymous_reports,retention_days,contact_email,settings,created_at,updated_at) SELECT t.id,1,1,1825,'compliance@acme.test',NULL,NOW(),NOW() FROM tenants t WHERE t.slug='acme' AND NOT EXISTS (SELECT 1 FROM tenant_settings ts WHERE ts.tenant_id=t.id);"
```

## Roadmap prossima

### Subito

Completare rifinitura UI portale pubblico:
- empty/error states su home e conferma;
- microcopy finale;
- eventuali test HTTP per view Blade principali;
- aggiornare `tasks/000-progress-log.md`.

### Dopo

Completare la seconda parte della Fase 4:
- download allegati autorizzato;
- audit log UI dedicata;
- filtri piu ricchi;
- gestione categorie backoffice;
- miglioramento seed demo con segnalazioni realistiche.

### Hardening successivo

- Cifratura dati sensibili.
- Retention.
- Audit esteso.
- Download allegati autorizzato.
- Policy piu granulari.
- Rate limit e protezioni anti-abuso piu robuste.

## Note operative

- Il repository puo essere in stato dirty dopo modifiche UI: controllare sempre `git status --short`.
- Evitare commit di `.env`, `vendor`, storage runtime, log, sessioni, compiled views.
- `.env.example` e impostato su MySQL Docker.
- L'app puo essere percepita lenta al primo hit per Docker Desktop/WSL2 e bind mount da `C:\`.
- Prima di pushare, eseguire test e verificare `http://localhost:8000/portal/acme`.
