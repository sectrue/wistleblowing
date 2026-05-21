# 004 - Security model

## Attori
- Segnalante: non autenticato come utente, accede solo con codice pratica + secret.
- Tenant user: operatore backoffice associato a uno o piu tenant.
- Super admin: amministrazione piattaforma, fuori dai casi ordinari.

## Tenant isolation
- Ogni tabella operativa contiene `tenant_id`.
- Ogni query backoffice usa scope tenant-aware o policy.
- Le route pubbliche risolvono il tenant da slug/dominio e non da ID.

## Accesso segnalante
- `public_code` identifica la pratica pubblicamente.
- Il secret viene mostrato una sola volta e salvato solo come hash.
- Ogni accesso aggiorna `last_reporter_access_at` e crea audit/evento.
- Rate limit su creazione e consultazione.

## Allegati
- Storage privato, non web-accessible.
- Download solo via controller autorizzato.
- Metadati tracciati in `report_attachments`.
- Predisposizione per antivirus/scansione asincrona.

## Audit
- Tracciare accessi, download, cambio stato, messaggi, note interne.
- Audit append-only a livello applicativo.
- Metadata con IP/user-agent, minimizzando dati sensibili.

## Privacy by design
- Separazione dati operativi e dati sensibili.
- Cifratura futura dei JSON sensibili e allegati.
- Minimizzazione log ed error reporting.
- Retention configurabile per tenant.
