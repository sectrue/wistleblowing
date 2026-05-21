# 003 - MVP roadmap

## Fase 1 - Fondamenta
- Skeleton Laravel 12.
- Migration iniziali.
- Enum, model, factory minime.
- Test isolamento tenant e accesso segnalante.

## Fase 2 - Autenticazione backoffice
- Installare Sanctum e Spatie Permission.
- Seeder ruoli: `super_admin`, `tenant_admin`, `case_manager`, `auditor`.
- Middleware tenant resolution.
- Policy base per report, allegati, audit.

## Fase 3 - Portale segnalante
- Form creazione segnalazione con rate limit.
- Upload allegati privati.
- Generazione `public_code` e secret one-time.
- Consultazione pratica via codice + secret.
- Messaggi protetti.

## Fase 4 - Backoffice case management
- Dashboard e lista filtrabile.
- Dettaglio pratica.
- Cambio stato con eventi.
- Note interne e messaggi verso segnalante.
- Download allegati autorizzato.

## Fase 5 - Compliance hardening
- Audit trail completo.
- Retention e archiviazione.
- Cifratura campi sensibili.
- Logging redatto.
- Backup/storage S3.

## Fase 6 - Quality gate
- Test policy e tenant safety.
- Test rate limit pubblico.
- Test allegati non pubblici.
- Test transizioni stato.
