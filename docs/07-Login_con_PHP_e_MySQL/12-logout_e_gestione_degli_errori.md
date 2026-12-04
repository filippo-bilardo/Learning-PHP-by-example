# 12 — Logout e gestione degli errori

Il logout segue il flusso del capitolo 06. Avvia la sessione dedicata al MySQL, controlla POST e token, elimina record e cookie, poi risponde con `303`. Il logout non richiede una query, perciò l'utente può uscire anche durante un'interruzione del database.

| Caso | Risposta del laboratorio | Dove cercare la causa |
|---|---|---|
| Password errata oppure account assente o disabilitato | `403`, messaggio generico | Campi e stato dell'account di prova |
| Dati del form fuori formato | `422`, messaggio sul formato | Validazione PHP |
| Token mancante | `403`, messaggio sul modulo | Cookie, sessione e form visualizzato |
| Connessione o query non eseguibile | `503`, servizio indisponibile | Log riservato del server e verifica amministrativa |
| Richiesta GET a `logout.php` | `405` con `Allow: POST` | Usare il form Esci |

## Diagnosticare con dati ridotti

Il laboratorio registra classe dell'eccezione e codice, ad esempio un errore PDO con codice SQLSTATE. Queste informazioni aiutano a distinguere query, configurazione e servizio senza scrivere input, password o hash nel log. Controlla il dettaglio nel terminale con il client MySQL usando un account autorizzato. In un ambiente pubblicato disattiva la visualizzazione PHP degli errori e conserva i log in un percorso riservato. L'errore nel database fa fallire la richiesta prima del rendering protetto. Se la connessione torna disponibile, la normale verifica si ripete alla richiesta successiva.

---

[Guida precedente](11-proteggere_le_pagine_e_il_profilo.md) · [Indice del capitolo](README.md) · [Guida successiva](13-organizzare_esempio_completo.md)
