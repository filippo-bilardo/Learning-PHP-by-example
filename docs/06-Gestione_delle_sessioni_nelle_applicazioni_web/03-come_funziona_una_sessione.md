# 03 — Come funziona una sessione PHP

PHP associa a una visita un identificativo casuale. Il browser memorizza normalmente questo valore in un cookie. PHP legge il valore per trovare e deserializzare i dati salvati dal proprio gestore di sessione. Con la configurazione standard il gestore usa file sul server.

```mermaid
sequenceDiagram
    participant B as Browser
    participant P as PHP
    participant S as Archivio sessioni
    B->>P: GET senza cookie
    P->>S: Crea una sessione anonima
    P-->>B: HTML e Set-Cookie
    B->>P: GET con Cookie
    P->>S: Recupera i dati tramite identificativo
    S-->>P: Dati disponibili in $_SESSION
    P-->>B: Pagina generata per la visita
```

## Leggere il percorso con gli strumenti del browser

1. Apri **Network** in un profilo pulito e visita il contatore.
2. Nella prima risposta cerca `Set-Cookie`. Annota nome, percorso e flag del cookie senza copiare il valore.
3. Ricarica e cerca il nome del cookie nelle intestazioni della richiesta o nella scheda **Cookies**.
4. Apri il pannello dei cookie del sito. Confronta il cookie del contatore `CORSODATI06` con quello dell'area riservata `CORSOSESS06`.

Il cookie è soggetto a regole di dominio, percorso, protocollo e scadenza. La visita allo stesso host con un altro browser può creare un altro identificativo. Un record sul server può diventare irraggiungibile dal browser se il cookie scompare. Proteggi l'identificativo come un dato riservato. [Manuale PHP sulle sessioni](https://www.php.net/manual/en/session.examples.basic.php)

---

[Guida precedente](02-forme_di_persistenza.md) · [Indice del capitolo](README.md) · [Guida successiva](04-avviare_e_riprendere_la_sessione.md)
