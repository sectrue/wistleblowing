# 006 - UI roadmap

## Obiettivo
Costruire progressivamente l'interfaccia grafica della piattaforma, partendo dal portale pubblico segnalante e arrivando al backoffice operativo, senza anticipare complessita non necessaria per l'MVP.

## Roadmap

1. **Design system MVP**
   Definire layout base, palette sobria, tipografia, stati form, alert, badge stato pratica, pulsanti, tabelle e componenti riusabili Blade.

2. **Portale pubblico segnalante**
   Creare una pagina pubblica per tenant con form guidato: anonima/nominativa, categoria, oggetto, descrizione, allegati, consenso/informativa e invio.

3. **Conferma pratica**
   Mostrare una schermata post-invio con `codice pratica` e `secret` in evidenza, avviso "salvalo ora", pulsante stampa/salva PDF e nessun ID interno.

4. **Accesso pratica segnalante**
   Creare pagina per inserire `codice pratica + secret`, con validazione chiara, rate-limit friendly e messaggi errore non rivelatori.

5. **Area pratica segnalante**
   Mostrare stato, timeline essenziale, messaggi ricevuti/inviati e form per rispondere ai gestori. Allegati visibili solo se esplicitamente destinati al segnalante.

6. **Backoffice shell**
   Creare layout autenticato: sidebar, header tenant, cambio tenant futuro, profilo utente, logout, navigazione verso dashboard, segnalazioni, categorie, audit.

7. **Dashboard backoffice**
   Vista sintetica con contatori per stato, pratiche recenti, pratiche in attesa del segnalante, attivita recenti e filtri rapidi.

8. **Lista segnalazioni**
   Tabella filtrabile per stato, categoria, data, priorita futura e testo. Ogni riga deve mostrare solo dati operativi minimizzati.

9. **Dettaglio segnalazione**
   Pagina centrale del backoffice: stato, descrizione, dati sensibili separati, allegati, timeline eventi, messaggi, note interne e azioni autorizzate.

10. **Cambio stato**
    Componente con transizioni controllate, motivazione opzionale/obbligatoria per chiusura, creazione automatica evento e feedback UI immediato.

11. **Messaggistica protetta**
    Thread conversazione tra gestori e segnalante, con distinzione visiva tra messaggi interni, messaggi al segnalante e risposte ricevute.

12. **Gestione allegati**
    Upload/download da controller autorizzato, elenco allegati con origine, visibilita, dimensione, checksum e stato scansione futura.

13. **Audit trail UI**
    Vista audit filtrabile per pratica/utente/azione/data, leggibile ma non rumorosa, con metadati tecnici collassabili.

14. **Admin tenant**
    Schermate per impostazioni tenant: portale pubblico attivo, anonimato consentito, retention, categorie segnalazione, utenti e ruoli.

15. **Stati vuoti ed errori**
    Disegnare empty state seri e utili: nessuna segnalazione, nessun messaggio, accesso non valido, tenant disabilitato, permessi insufficienti.

16. **Responsive e accessibilita**
    Ottimizzare portale pubblico per mobile, backoffice per desktop/tablet, focus states, contrasto, label esplicite, navigazione tastiera.

17. **Hardening UX privacy**
    Ridurre esposizione dati sensibili: sezioni collassate, warning prima di aprire dati identificativi, niente anteprime allegati pubbliche, copy prudente.

18. **Demo data e percorso QA**
    Seeder demo con tenant, utenti, ruoli e pratiche fittizie; checklist manuale per testare flusso segnalante e backoffice nel browser.

## Primo incremento consigliato
Implementare i punti 1-5 come UI Blade MVP del portale segnalante. Questo rende utilizzabile il flusso gia disponibile via API senza introdurre ancora la complessita del backoffice.
