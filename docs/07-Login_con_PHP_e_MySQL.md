# Capitolo 07 — Login con PHP e MySQL

**Stato:** indice del capitolo da sviluppare.

Il capitolo estende il login dei capitoli precedenti usando una tabella MySQL
per conservare gli account. Il percorso integra validazione del form, accesso
ai dati con PDO, verifica delle password e sessione dell'utente autenticato.

## Obiettivi di apprendimento

- Distinguere le credenziali di collegamento al database dagli account del sito.
- Progettare una tabella utenti con identificativo e username univoco.
- Conservare hash delle password e verificarli con le funzioni PHP dedicate.
- Collegare PHP a MySQL e cercare un utente con una query parametrizzata.
- Gestire campi non validi, account assente, password errata e account disabilitato.
- Avviare lo stato autenticato soltanto dopo il completamento dei controlli.
- Proteggere le pagine e leggere i dati relativi all'utente autenticato.
- Diagnosticare gli errori senza mostrare credenziali o dettagli del database.

## Prerequisiti e ambiente

- [Accesso a pagina riservata](04-Accesso_a_pagina_riservata.md): flusso del login.
- [Form validation](05-Form_validation.md): metodo, presenza, tipo e contenuto
  dei dati ricevuti.
- [Gestione delle sessioni](06-Gestione_delle_sessioni_nelle_applicazioni_web.md):
  `$_SESSION`, protezione delle pagine, rigenerazione dell'identificativo e logout.
- Nozioni essenziali di tabelle, chiavi, `CREATE TABLE`, `INSERT` e
  `SELECT ... WHERE`, richiamate nelle prime guide del capitolo.
- PHP con PDO e driver `pdo_mysql`, database MySQL e un account di laboratorio
  autorizzato alle operazioni richieste.

L'[ambiente Codespaces del corso](../.devcontainer/README.md) offre PHP e
MySQL. Su Web4Student e XAMPP verificare i parametri effettivi dell'ambiente.
Le operazioni PDO necessarie saranno introdotte nel capitolo, senza richiedere
prima lo studio completo della programmazione a oggetti. L'accesso ai database
sarà poi approfondito nel percorso successivo.

## Indice delle guide previste

| N. | Guida | Argomenti e risultato atteso |
|---|---|---|
| 01 | Dal login dimostrativo agli account nel database | Separare form, controlli, archivio degli utenti e stato autenticato. Rappresentare il percorso browser → PHP → MySQL → PHP → risposta. |
| 02 | Richiami SQL per il login | Tabelle, righe, tipi, chiave primaria, vincolo `UNIQUE` e selezione con `WHERE`. Distinguere assenza di risultati ed errore della query. |
| 03 | Preparare l'ambiente MySQL | Database di laboratorio, client, importazione degli script e account applicativo. Individuare host, porta e nome del database senza usare l'account root nell'applicazione. |
| 04 | Progettare la tabella utenti | `id`, `username`, `password_hash`, stato dell'account e data di creazione. Definire lunghezze, vincoli e regole di confronto degli username. |
| 05 | Preparare gli utenti di prova e gli hash | Generare gli hash con `password_hash()` e `PASSWORD_DEFAULT`, prevedere uno spazio adeguato nel campo e inserire account di prova. Distinguere hash, cifratura e password originale. |
| 06 | Collegarsi a MySQL con PDO | DSN, `charset=utf8mb4`, credenziali di collegamento, opzioni e gestione degli errori. Conservare la configurazione riservata fuori dalla cartella pubblica. |
| 07 | Ricevere e validare il form di login | Riprendere i controlli del capitolo 05: metodo POST, chiavi mancanti, stringhe, campi vuoti e limiti. Non modificare la password con normalizzazioni automatiche. |
| 08 | Cercare l'utente con una query parametrizzata | `prepare()`, placeholder, `execute()` e `fetch()`. Cercare per username mantenendo separati istruzione SQL e dati ricevuti. |
| 09 | Verificare password e stato dell'account | Confrontare la password ricevuta con l'hash tramite `password_verify()`. Gestire account assente, password errata e account non attivo con un messaggio di accesso non riuscito. |
| 10 | Completare il login e la navigazione | Rigenerare l'identificativo dopo l'accesso, memorizzare in sessione i dati minimi dell'utente e usare redirect ed `exit`. Escludere password e hash dai dati mantenuti per la navigazione. |
| 11 | Proteggere le pagine e mostrare il profilo | Verificare l'accesso su ogni pagina e usare l'identificativo autenticato per leggere i dati del profilo. Distinguere identificazione dell'utente e autorizzazione alle risorse. |
| 12 | Logout e gestione degli errori | Riutilizzare la procedura del capitolo 06. Distinguere credenziali errate, database non raggiungibile ed errori di configurazione; conservare i dettagli tecnici nei log riservati. |
| 13 | Organizzare un esempio completo | Preparazione del database, configurazione, form, verifica, pagine protette e logout. Documentare importazione, dati di prova e avvio nei diversi ambienti. |
| 14 | Verifiche e problemi frequenti | Password in chiaro, query costruite concatenando input, hash ricalcolato e confrontato come testo, username duplicati e output prima dei redirect. Provare richieste alterate e accessi diretti. |

Le query seguiranno il [manuale PDO sui prepared statement](https://www.php.net/manual/en/pdo.prepared-statements.php).
Per generare e verificare gli hash si useranno rispettivamente
[password_hash()](https://www.php.net/manual/en/function.password-hash.php) e
[password_verify()](https://www.php.net/manual/en/function.password-verify.php):
il login recupera l'hash dell'utente e verifica la password in PHP.

## Database di esempio previsto

| Campo della tabella `utenti` | Scopo e vincoli da sviluppare |
|---|---|
| `id` | Identificativo numerico, chiave primaria. |
| `username` | Nome di accesso obbligatorio e univoco; regole su maiuscole e minuscole dichiarate. |
| `password_hash` | Hash generato da PHP; campo sufficientemente ampio, per esempio `VARCHAR(255)`. |
| `attivo` | Indicazione che permette di escludere dal login un account disabilitato. |
| `creato_il` | Data e ora di creazione dell'account. |

Saranno forniti lo script di creazione e una procedura riproducibile di
popolamento, con almeno due utenti attivi e uno disabilitato. Le password di
laboratorio saranno documentate per le prove; nel database saranno conservati
i relativi hash. La registrazione pubblica degli utenti potrà costituire un
approfondimento successivo.

## Esempio progressivo previsto

| Componente previsto | Responsabilità |
|---|---|
| Script SQL e preparazione dei dati | Creare la tabella e rendere disponibili gli utenti dimostrativi. |
| Configurazione riservata | Definire i parametri di connessione senza esporli nelle risposte web o nel repository con credenziali reali. |
| `login.php` | Mostrare il form, validare i campi, interrogare il database e verificare la password. |
| `riservata.php` e `profilo.php` | Riprendere la sessione, verificare l'accesso e mostrare soltanto i dati consentiti all'utente autenticato. |
| `logout.php` | Terminare l'accesso secondo il flusso già studiato. |

Questi materiali saranno realizzati durante lo sviluppo del capitolo; l'indice
non li presenta come esempi già disponibili.

Il percorso di prova comprende:

1. Login valido per ciascuno dei due utenti attivi e visualizzazione del profilo corretto.
2. Username inesistente, password errata e account disabilitato: accesso negato.
3. Campi mancanti, vuoti o inviati come array: errore gestito prima della query.
4. Input contenente apici o testo simile a SQL: nessuna modifica al significato della query.
5. Accesso diretto senza autenticazione e nuova richiesta dopo il logout: contenuto riservato non disponibile.
6. Collegamento al database non riuscito: risposta applicativa controllata e dettagli diagnostici nei log.

## Esercizi previsti

| Livello | Attività | Prove di completamento |
|---|---|---|
| Guidato | Creare la tabella e un utente con password trasformata in hash | Importazione riuscita, username univoco e verifica della password con PHP. |
| Base | Sostituire le credenziali fisse con la ricerca tramite PDO | Accesso consentito con password corretta e negato con password errata. |
| Intermedio | Gestire più account e lo stato `attivo` | Profilo associato all'utente autenticato e accesso negato all'account disabilitato. |
| Sintesi | Integrare form, database, sessione, pagine protette e logout | Tabella dei casi validi, non validi e dei tentativi di accesso diretto. |

## Verifica e autovalutazione previste

- Quiz di 30 domande con soluzioni separate, quando il capitolo sarà sviluppato.
- Schema del flusso di autenticazione con i punti in cui intervengono PHP e MySQL.
- Consegna dei sorgenti, schema SQL, procedura per i dati di prova e istruzioni di avvio.
- Tabella dei casi verificati e screenshot privi di credenziali reali o dettagli riservati.
- Spiegazione delle differenze fra account MySQL e utente del sito, password
  e hash, query parametrizzata e concatenazione dell'input.

---

[Capitolo precedente: Gestione delle sessioni](06-Gestione_delle_sessioni_nelle_applicazioni_web.md) · [Indice del corso](README.md)
