# Capitolo 07 — Login con PHP e MySQL

## Account nel database, PDO e sessioni

Sostituisci le credenziali fisse del capitolo 06 con account in MySQL. Parti da schema e dati di prova, poi collega form, ricerca parametrizzata, verifica dell’hash e accesso a pagine riservate.

## Obiettivi

- Distinguere gli account del sito da quello che PHP usa per il database.
- Progettare una tabella con username univoco e generare hash di password.
- Interrogare MySQL con PDO e distinguere credenziali errate da errori operativi.
- Usare la sessione per leggere il profilo e applicare la revoca di accesso.

## Prerequisiti e ambiente

- [Validazione dei form](../05-Form_validation/01-perche_validare_un_form.md)
- [Gestione delle sessioni](../06-Gestione_delle_sessioni_nelle_applicazioni_web/README.md)
- [Ambiente Codespaces con MySQL](../../.devcontainer/README.md)
- PHP 8.3, un browser e un ambiente di laboratorio. Per il capitolo 07 occorrono MySQL e il driver `pdo_mysql`.

## Guide

| Guida | Risultato atteso |
|---|---|
| [01 — Dal login dimostrativo agli account nel database](01-dal_login_dimostrativo_agli_account.md) | Separare form, controlli, archivio degli utenti e stato autenticato. Rappresentare il percorso browser → PHP → MySQL → PHP → risposta |
| [02 — Richiami SQL per il login](02-richiami_sql.md) | Tabelle, righe, tipi, chiave primaria, vincolo `UNIQUE` e selezione con `WHERE`. Distinguere assenza di risultati ed errore della query |
| [03 — Preparare l’ambiente MySQL](03-preparare_ambiente_mysql.md) | Database di laboratorio, client, importazione degli script e account applicativo. Individuare host, porta e nome del database senza usare l'account root nell'applicazione |
| [04 — Progettare la tabella utenti](04-progettare_la_tabella_utenti.md) | `id`, `username`, `password_hash`, stato dell'account e data di creazione. Definire lunghezze, vincoli e regole di confronto degli username |
| [05 — Preparare gli utenti di prova e gli hash](05-preparare_utenti_e_hash.md) | Generare gli hash con `password_hash()` e `PASSWORD_DEFAULT`, prevedere uno spazio adeguato nel campo e inserire account di prova. Distinguere hash, cifratura e password originale |
| [06 — Collegarsi a MySQL con PDO](06-connessione_pdo.md) | DSN, `charset=utf8mb4`, credenziali di collegamento, opzioni e gestione degli errori. Conservare la configurazione riservata fuori dalla cartella pubblica |
| [07 — Ricevere e validare il form di login](07-ricevere_e_validare_il_form.md) | Riprendere i controlli del capitolo 05: metodo POST, chiavi mancanti, stringhe, campi vuoti e limiti. Non modificare la password con normalizzazioni automatiche |
| [08 — Cercare l’utente con una query parametrizzata](08-query_parametrizzata.md) | `prepare()`, placeholder, `execute()` e `fetch()`. Cercare per username mantenendo separati istruzione SQL e dati ricevuti |
| [09 — Verificare password e stato dell’account](09-verificare_password_e_stato.md) | Confrontare la password ricevuta con l'hash tramite `password_verify()`. Gestire account assente, password errata e account non attivo con un messaggio di accesso non riuscito |
| [10 — Completare il login e la navigazione](10-completare_login_e_navigazione.md) | Rigenerare l'identificativo dopo l'accesso, memorizzare in sessione i dati minimi dell'utente e usare redirect ed `exit`. Escludere password e hash dai dati mantenuti per la navigazione |
| [11 — Proteggere le pagine e mostrare il profilo](11-proteggere_le_pagine_e_il_profilo.md) | Verificare l'accesso su ogni pagina e usare l'identificativo autenticato per leggere i dati del profilo. Distinguere identificazione dell'utente e autorizzazione alle risorse |
| [12 — Logout e gestione degli errori](12-logout_e_gestione_degli_errori.md) | Riutilizzare la procedura del capitolo 06. Distinguere credenziali errate, database non raggiungibile ed errori di configurazione; conservare i dettagli tecnici nei log riservati |
| [13 — Organizzare un esempio completo](13-organizzare_esempio_completo.md) | Preparazione del database, configurazione, form, verifica, pagine protette e logout. Documentare importazione, dati di prova e avvio nei diversi ambienti |
| [14 — Verifiche e problemi frequenti](14-verifiche_e_problemi_frequenti.md) | Password in chiaro, query costruite concatenando input, hash ricalcolato e confrontato come testo, username duplicati e output prima dei redirect. Provare richieste alterate e accessi diretti |

## Laboratori e autovalutazione

- [Esempi eseguibili e procedura di avvio](esempi/README.md)
- [Esercizi e attività di sintesi](esercizi/README.md)
- [Soluzioni degli esercizi](soluzioni/README.md)
- [Quiz di 30 domande](quiz/README.md) e [soluzioni commentate](quiz/soluzioni.md)

---

[Capitolo precedente — Gestione delle sessioni](../06-Gestione_delle_sessioni_nelle_applicazioni_web/README.md) · [Indice del corso](../README.md)
