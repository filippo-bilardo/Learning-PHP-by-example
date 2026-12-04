# Capitolo 06 — Gestione delle sessioni nelle applicazioni web

## La persistenza dei dati tra richieste

Estendi il primo accesso riservato per conservare l’identità dell’utente durante la navigazione. Parti da un contatore e da una preferenza temporanea, poi segui l’intero ciclo di accesso, dalle credenziali al logout.

## Obiettivi

- Seguire cookie, identificativo e dati lungo il ciclo richiesta-risposta.
- Avviare una sessione e condividere dati fra più file con `$_SESSION`.
- Proteggere ogni pagina, rinnovare l’identificativo al login e terminare l’accesso.
- Verificare scadenza, logout e isolamento fra profili browser.

## Prerequisiti e ambiente

- [Ripasso dei form HTML](../03-Sintassi_e_costrutti_di_base/05-form_html5.md)
- [Accesso a una pagina riservata](../04-Accesso_a_pagina_riservata/01-il_problema_dell_accesso_riservato.md)
- [Validazione dei form](../05-Form_validation/01-perche_validare_un_form.md)
- PHP 8.3, un browser e un ambiente di laboratorio. Per il capitolo 06 bastano il server locale e le sessioni PHP.

## Guide

| Guida | Risultato atteso |
|---|---|
| [01 — HTTP e il problema dello stato](01-http_e_lo_stato.md) | Richieste indipendenti e durata delle variabili ordinarie. Capire quali dati devono restare disponibili passando da una pagina all'altra |
| [02 — Le forme di persistenza nelle applicazioni web](02-forme_di_persistenza.md) | Confrontare parametri, campi nascosti, cookie, sessioni, file e database per posizione, durata e fiducia nei dati. Distinguere stato temporaneo e memorizzazione durevole |
| [03 — Come funziona una sessione PHP](03-come_funziona_una_sessione.md) | Identificativo di sessione, cookie nel browser e dati gestiti dal server. Seguire il percorso fra prima richiesta, risposta e richieste successive |
| [04 — Avviare e riprendere la sessione](04-avviare_e_riprendere_la_sessione.md) | `session_start()`, esito dell'avvio e collocazione prima dell'output. Riconoscere il problema degli header già inviati |
| [05 — Usare la superglobale $_SESSION](05-usare_session.md) | Scrivere, leggere e aggiornare elementi di `$_SESSION`; valori predefiniti con `??`, controlli con `isset()` e rimozione di una chiave con `unset()` |
| [06 — Condividere dati fra più pagine](06-condividere_dati_tra_pagine.md) | Contatore di visite, nome e preferenze temporanee. Riprendere la sessione su ogni pagina che deve leggerne i dati |
| [07 — Collegare login e sessione](07-collegare_login_e_sessione.md) | Validare i campi, verificare le credenziali, rigenerare l'identificativo dopo l'accesso e registrare i dati minimi dell'utente autenticato, senza conservare la password |
| [08 — Proteggere le pagine riservate](08-proteggere_le_pagine.md) | Verificare lo stato di autenticazione su ogni richiesta; distinguere autenticazione e autorizzazione. Usare redirect ed `exit` prima di generare contenuto riservato |
| [09 — Realizzare il logout](09-realizzare_il_logout.md) | Differenze tra cancellare elementi di `$_SESSION`, svuotare l'array, eliminare i dati della sessione e rimuovere il cookie. Verificare che un nuovo accesso diretto sia negato |
| [10 — Durata e scadenza](10-durata_e_scadenza.md) | Cookie, inattività, durata massima applicativa e pulizia dei dati sul server. Comprendere perché chiusura del browser e garbage collection non sono un controllo affidabile della scadenza applicativa |
| [11 — Configurazione e sicurezza essenziale](11-configurazione_e_sicurezza.md) | HTTPS, opzioni `Secure`, `HttpOnly` e `SameSite`, `session.use_strict_mode`, identificativo nei cookie e rigenerazione. Introdurre CSRF nei form che modificano lo stato, incluso il logout |
| [12 — Errori comuni e prove di isolamento](12-errori_comuni_e_isolamento.md) | Avvio omesso o tardivo, chiavi mancanti, sessione non ripresa, cookie rifiutati e logout incompleto. Provare due contesti browser separati senza confondere le schede dello stesso profilo con utenti diversi |

## Laboratori e autovalutazione

- [Esempi eseguibili e procedura di avvio](esempi/README.md)
- [Esercizi e attività di sintesi](esercizi/README.md)
- [Soluzioni degli esercizi](soluzioni/README.md)
- [Quiz di 30 domande](quiz/README.md) e [soluzioni commentate](quiz/soluzioni.md)

---

[Capitolo precedente — Form validation](../05-Form_validation/01-perche_validare_un_form.md) · [Capitolo successivo — Login con PHP e MySQL](../07-Login_con_PHP_e_MySQL/README.md) · [Indice del corso](../README.md)
