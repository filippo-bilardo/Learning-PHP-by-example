# Capitolo 06 — Gestione delle sessioni nelle applicazioni web

## La persistenza dei dati tra richieste

**Stato:** indice del capitolo da sviluppare.

Il capitolo introduce le sessioni PHP per conservare dati fra richieste dello
stesso browser. Riprende il login del capitolo 04 e i controlli del capitolo 05,
permettendo all'utente autenticato di visitare più pagine riservate senza
reinviare ogni volta le credenziali.

## Obiettivi di apprendimento

- Comprendere perché le variabili ordinarie non conservano lo stato fra richieste.
- Distinguere cookie nel browser, identificativo di sessione e dati sul server.
- Avviare o riprendere una sessione e usare `$_SESSION`.
- Leggere, aggiornare ed eliminare dati mantenuti tra più pagine.
- Collegare la verifica delle credenziali alla protezione delle pagine riservate.
- Implementare logout e scadenza, distinguendo le operazioni necessarie.
- Verificare isolamento fra utenti, accessi diretti e comportamento dopo l'uscita.
- Distinguere lo stato temporaneo di una sessione dai dati da conservare
  stabilmente in file o database.

## Prerequisiti

- [Sintassi e costrutti di base](03-Sintassi_e_costrutti_di_base/README.md):
  array associativi, condizioni, `isset()`, `??` e superglobali.
- [Accesso a pagina riservata](04-Accesso_a_pagina_riservata.md): ricezione
  delle credenziali e verifica nel backend.
- [Form validation](05-Form_validation.md): controlli sui dati ricevuti e
  messaggi di errore.
- Ciclo richiesta-risposta HTTP, cookie ed esecuzione di una pagina PHP.

## Indice delle guide previste

| N. | Guida | Argomenti e risultato atteso |
|---|---|---|
| 01 | HTTP e il problema dello stato | Richieste indipendenti e durata delle variabili ordinarie. Capire quali dati devono restare disponibili passando da una pagina all'altra. |
| 02 | Le forme di persistenza nelle applicazioni web | Confrontare parametri, campi nascosti, cookie, sessioni, file e database per posizione, durata e fiducia nei dati. Distinguere stato temporaneo e memorizzazione durevole. |
| 03 | Come funziona una sessione PHP | Identificativo di sessione, cookie nel browser e dati gestiti dal server. Seguire il percorso fra prima richiesta, risposta e richieste successive. |
| 04 | Avviare e riprendere la sessione | `session_start()`, esito dell'avvio e collocazione prima dell'output. Riconoscere il problema degli header già inviati. |
| 05 | Usare la superglobale $_SESSION | Scrivere, leggere e aggiornare elementi di `$_SESSION`; valori predefiniti con `??`, controlli con `isset()` e rimozione di una chiave con `unset()`. |
| 06 | Condividere dati fra più pagine | Contatore di visite, nome e preferenze temporanee. Riprendere la sessione su ogni pagina che deve leggerne i dati. |
| 07 | Collegare login e sessione | Validare i campi, verificare le credenziali, rigenerare l'identificativo dopo l'accesso e registrare i dati minimi dell'utente autenticato, senza conservare la password. |
| 08 | Proteggere le pagine riservate | Verificare lo stato di autenticazione su ogni richiesta; distinguere autenticazione e autorizzazione. Usare redirect ed `exit` prima di generare contenuto riservato. |
| 09 | Realizzare il logout | Differenze tra cancellare elementi di `$_SESSION`, svuotare l'array, eliminare i dati della sessione e rimuovere il cookie. Verificare che un nuovo accesso diretto sia negato. |
| 10 | Durata e scadenza | Cookie, inattività, durata massima applicativa e pulizia dei dati sul server. Comprendere perché chiusura del browser e garbage collection non sono un controllo affidabile della scadenza applicativa. |
| 11 | Configurazione e sicurezza essenziale | HTTPS, opzioni `Secure`, `HttpOnly` e `SameSite`, `session.use_strict_mode`, identificativo nei cookie e rigenerazione. Introdurre CSRF nei form che modificano lo stato, incluso il logout. |
| 12 | Errori comuni e prove di isolamento | Avvio omesso o tardivo, chiavi mancanti, sessione non ripresa, cookie rifiutati e logout incompleto. Provare due contesti browser separati senza confondere le schede dello stesso profilo con utenti diversi. |

Il comportamento di base e il rapporto fra identificativo, cookie e dati
sono descritti nel [manuale PHP sulle sessioni](https://www.php.net/manual/en/session.examples.basic.php).
Le operazioni di chiusura saranno confrontate con
[session_destroy()](https://www.php.net/manual/en/function.session-destroy.php);
configurazione e rigenerazione seguiranno le
[indicazioni PHP sulla gestione sicura delle sessioni](https://www.php.net/manual/en/features.session.security.management.php).

## Esempio progressivo previsto

Estendere il primo accesso riservato con un piccolo sito composto da:

| Pagina prevista | Responsabilità |
|---|---|
| `login.php` | Presentare il form, validare i campi e verificare le credenziali. Dopo l'accesso riuscito, preparare lo stato autenticato e la navigazione. |
| `riservata.php` | Riprendere la sessione e mostrare il benvenuto soltanto a un utente autenticato. |
| `profilo.php` | Mostrare alcuni dati dimostrativi dello stesso utente, ripetendo il controllo dell'accesso. |
| `logout.php` | Elaborare la richiesta di uscita, eliminare lo stato necessario e rimandare alla pagina pubblica. |

Questi file saranno realizzati durante lo sviluppo del capitolo: la tabella
ne definisce le responsabilità, senza indicare esempi già disponibili.
Le prime prove useranno credenziali di laboratorio e non richiederanno un database.

Il flusso da verificare comprende:

1. Accesso diretto a una pagina riservata prima del login: contenuto non disponibile.
2. Login con dati non validi: errore e assenza di uno stato autenticato.
3. Login corretto: accesso alla prima pagina riservata.
4. Passaggio al profilo: dati dell'utente disponibili nella nuova richiesta.
5. Apertura con un browser o un profilo separato: nessun accesso ereditato.
6. Logout o scadenza applicativa: una nuova richiesta alla pagina riservata
   richiede nuovamente l'accesso.

La sessione conserva lo stato operativo dell'utente; iscrizioni, ordini o altri
dati che devono durare indipendentemente da essa richiedono una persistenza
appropriata, che sarà studiata nei capitoli su file e database.

## Esercizi previsti

| Livello | Attività | Prove di completamento |
|---|---|---|
| Guidato | Creare un contatore di visite in sessione | Incremento fra richieste dello stesso browser e contatore distinto in un profilo separato. |
| Base | Conservare una preferenza fra due pagine | Valore iniziale, modifica, rilettura e cancellazione della singola chiave. |
| Intermedio | Estendere il login con due pagine protette e logout | Accesso negato prima del login, navigazione consentita dopo il login e nuovo accesso negato dopo l'uscita. |
| Sintesi | Aggiungere una scadenza per inattività e verificare due utenti | Dati separati, scadenza riproducibile e controllo dell'accesso su ogni pagina. |

## Verifica e autovalutazione previste

- Quiz di 30 domande con soluzioni separate, quando il capitolo sarà sviluppato.
- Schema del percorso cookie → identificativo → dati della sessione.
- Tabella delle prove prima del login, dopo il login, su un contesto separato,
  dopo il logout e dopo la scadenza.
- Spiegazione del motivo per cui `session_destroy()` da solo non elimina
  automaticamente il cookie né svuota `$_SESSION` nella richiesta corrente.
- Consegna dei sorgenti, URL di prova e descrizione di un errore diagnosticato.

---

[Capitolo precedente: Form validation](05-Form_validation.md) · [Indice del corso](README.md) · [Capitolo successivo: Login con PHP e MySQL](07-Login_con_PHP_e_MySQL.md)
