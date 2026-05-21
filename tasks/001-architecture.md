# 001 - Architettura tecnica

## Obiettivo
Costruire una piattaforma SaaS multi-tenant per canali interni di segnalazione whistleblowing, con portale pubblico per il segnalante e backoffice segregato per i gestori del tenant.

## Stack MVP
- Laravel 12 come monolite modulare.
- Blade + Livewire per MVP: meno superficie tecnica rispetto a Inertia/React, validazioni e policy restano server-side, sviluppo piu rapido.
- MySQL/MariaDB in produzione; SQLite in test.
- Laravel Sanctum per autenticazione backoffice/API interne.
- Spatie Laravel Permission per ruoli e permessi.
- Filesystem Laravel con disk locale privato, predisposto a S3.

## Boundaries
- Il segnalante non ha un account utente.
- Il portale pubblico usa `public_code` + secret/token, mai ID interni.
- Il backoffice lavora sempre dentro un tenant risolto.
- Allegati privati, serviti solo da controller autorizzato.
- Audit log append-only per accessi e azioni rilevanti.

## Moduli
- Tenant management: tenant, settings, membership utenti, ruoli.
- Reporting public portal: creazione segnalazione, consultazione stato, messaggi protetti.
- Case management backoffice: dashboard, filtri, dettaglio, stati, note interne, messaggi.
- Attachments: upload privato, metadati, scansione futura, download autorizzato.
- Audit and compliance: eventi pratica, audit log accessi, retention futura.
- Security: tenant isolation, policy, rate limit, validazione, cifratura dati sensibili.

## Flusso segnalazione
1. Il segnalante apre il portale pubblico del tenant.
2. Compila segnalazione anonima o nominativa, categoria, descrizione, allegati.
3. Il sistema genera `public_code` e secret mostrato una sola volta.
4. I gestori del tenant vedono solo le pratiche del proprio tenant.
5. Ogni accesso o modifica produce audit/eventi.
6. Il segnalante rientra con codice pratica e secret per stato e messaggi.

## Principi implementativi
- Separare dati operativi e dati sensibili in colonne distinte e cast cifrabili in seguito.
- Usare enum PHP per stati, direzioni messaggi, tipi evento e visibilita allegati.
- Usare scope `forTenant()` e policy per ogni risorsa backoffice.
- Non esporre path storage o ID incrementali al portale pubblico.
- Service layer per generazione pratica, transizioni stato, messaggistica e audit.

## Prima milestone implementata
- Skeleton Laravel 12 sorgente.
- Migration iniziali.
- Model principali e factory minime.
- Test feature di isolamento tenant e accesso segnalante via codice + secret.
