# 01 — Dal login dimostrativo agli account nel database

Nel capitolo 06 il programma riconosce un account dimostrativo usando due stringhe definite nel codice. Se il gestore di attività deve servire più studenti, aggiungere una condizione per ciascuno rende il programma dipendente dall'elenco degli account. Una tabella consente di gestire utenti e stato separatamente dalle istruzioni del login.

```mermaid
sequenceDiagram
    participant B as Browser
    participant P as PHP
    participant D as MySQL
    B->>P: POST di login
    P->>P: Controlla token e campi
    P->>D: Cerca la riga per username
    D-->>P: Riga utente oppure nessun risultato
    P->>P: Verifica password e stato
    P-->>B: Errore oppure 303 e nuovo cookie
```

## Due tipi di account

| Account | Esempio | Dove viene verificato |
|---|---|---|
| Connessione al database | `php` nel Codespace | MySQL, quando PDO apre la connessione |
| Accesso al sito | `lab_ada` | PHP, con l'hash della riga utente |

Quando MySQL respinge le credenziali tecniche, l'applicazione non può cercare nemmeno un utente valido. Quando è errata la password di Ada, la connessione funziona e PHP rifiuta quel login. Il laboratorio usa messaggi distinti per i due esiti. La password tecnica è una configurazione del server. La password del sito attraversa il form per il tempo necessario al confronto e l'hash resta nel database.

Confronta i due `index.php` dei laboratori 06 e 07. Entrambi chiamano `mostraLogin()`, che gestisce form e sessione. Cambia la funzione di verifica passata come primo argomento. Una funzione passata in questo modo è detta callback. Qui permette di seguire il flusso comune e concentrarsi sulla fonte dei dati.

---

[Indice del capitolo](README.md) · [Guida successiva](02-richiami_sql.md)
