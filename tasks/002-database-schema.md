# 002 - Database schema

## Tabelle principali

### tenants
- `id`: PK interno.
- `uuid`: identificatore pubblico interno ai sistemi.
- `name`: nome organizzazione.
- `slug`: slug per routing pubblico/backoffice.
- `is_active`: abilita/disabilita tenant.
- timestamps.

### tenant_settings
- `tenant_id`: FK unique.
- `public_portal_enabled`: abilita canale pubblico.
- `allow_anonymous_reports`: consente segnalazioni anonime.
- `retention_days`: base per retention futura.
- `contact_email`: contatto amministrativo, non canale principale di segnalazione.
- `settings`: JSON per opzioni tenant.
- timestamps.

### users
Tabella standard Laravel estesa solo quanto basta per backoffice. Gli utenti sono operatori, non segnalanti.

### tenant_users
- `tenant_id`, `user_id`: membership tenant.
- `role`: ruolo applicativo iniziale, poi sincronizzabile con Spatie Permission.
- `is_active`.
- timestamps.
- unique su `tenant_id`, `user_id`.

### report_categories
- `tenant_id`: FK nullable per categorie globali o tenant-specific.
- `name`, `slug`, `description`.
- `is_active`.
- timestamps.

### reports
- `tenant_id`: FK obbligatoria.
- `report_category_id`: FK nullable.
- `public_code`: codice pratica pubblico, unique.
- `access_secret_hash`: hash del secret/token, mai salvare il secret in chiaro.
- `status`: enum stato pratica.
- `reporter_type`: anonymous o identified.
- `reported_at`.
- `last_reporter_access_at`, `last_manager_access_at`.
- `subject`: sintesi operativa.
- `description`: contenuto segnalazione, predisposto a cifratura.
- `reporter_sensitive_data`: JSON per dati nominativi cifrabili.
- `involved_sensitive_data`: JSON per soggetti coinvolti cifrabili.
- timestamps, soft deletes.

### report_messages
- `report_id`, `tenant_id`.
- `direction`: reporter_to_manager o manager_to_reporter.
- `user_id`: nullable, solo messaggi backoffice.
- `body`: contenuto messaggio.
- `read_at`.
- timestamps.

### report_attachments
- `report_id`, `tenant_id`.
- `uploaded_by_user_id`: nullable.
- `uploaded_by_reporter`: boolean.
- `visibility`: reporter, managers, internal.
- `disk`, `path`, `original_name`, `mime_type`, `size`.
- `checksum`: per integrita futura.
- timestamps.

### report_events
- `report_id`, `tenant_id`.
- `user_id`: nullable.
- `event_type`.
- `from_status`, `to_status`.
- `metadata`: JSON.
- timestamps.

### audit_logs
- `tenant_id`: nullable per eventi super_admin.
- `user_id`: nullable.
- `auditable_type`, `auditable_id`.
- `action`.
- `ip_address`, `user_agent`.
- `metadata`.
- timestamps.

## Indici critici
- `tenants.slug` unique.
- `reports.public_code` unique.
- `reports.tenant_id, status`.
- `reports.tenant_id, reported_at`.
- `report_messages.tenant_id, report_id`.
- `report_attachments.tenant_id, report_id`.
- `audit_logs.tenant_id, created_at`.

## Scelte privacy
- Gli ID interni non sono necessari al portale pubblico.
- Il secret e salvato solo come hash.
- I dati identificativi del segnalante sono separati da campi operativi.
- Le colonne sensibili saranno candidate a cast cifrato Laravel o value object dedicati.
