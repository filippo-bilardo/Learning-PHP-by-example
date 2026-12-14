# 02 — Le forme di persistenza nelle applicazioni web

In un gestore di attività ci sono dati con vite diverse. Il filtro del catalogo può essere utile in un segnalibro. L'identità verificata serve per la visita corrente. Le attività assegnate devono essere disponibili alla classe anche domani.

| Meccanismo | Dove rimane il dato | Esempio |
|---|---|---|
| Query string | URL | `?stato=aperte` |
| Campo nascosto | Documento e corpo inviato | Identificativo della scheda da aggiornare |
| Cookie | Browser, con regole di invio | Preferenza di lingua o identificativo di sessione |
| Sessione PHP | Archivio del server associato all'identificativo | Identità e orari di accesso |
| File o database | Memoria durevole del server | Account, attività, eventi da conservare |

## Scegliere in base a chi legge e a quanto dura il dato

Il filtro può stare nell'URL perché lo studente può cambiarlo e condividere il risultato. Il valore di un campo nascosto arriva dal browser e va controllato come qualsiasi altro input. Un cookie può contenere una preferenza innocua. Quando riguarda l'accesso, il server usa l'identificativo per trovare un proprio record e decide a quali pagine l'utente può accedere.

Prova a disegnare la scadenza di tre dati. Dopo un logout la sessione autenticata deve cessare. Dopo la chiusura del browser la preferenza può restare disponibile se l'applicazione la salva con una scadenza esplicita. Un'attività assegnata resta consultabile finché la politica di conservazione dell'applicazione lo prevede. File e database possono anche ospitare sessioni quando usati come archivio temporaneo. La durata dipende dallo scopo e dalle regole dell'applicazione.

---

[Guida precedente](01-http_e_lo_stato.md) · [Indice del capitolo](README.md) · [Guida successiva](03-come_funziona_una_sessione.md)
