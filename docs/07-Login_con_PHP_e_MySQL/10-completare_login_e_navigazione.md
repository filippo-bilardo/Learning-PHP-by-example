# 10 — Completare il login e la navigazione

Il capitolo 07 cambia l'origine delle credenziali, poi riusa la procedura di accesso del capitolo 06. Il browser invia il form, la funzione di ricerca restituisce l'identità verificata e solamente allora viene rigenerato l'identificativo.

## Leggere il risultato nel browser

| Richiesta | Stato e dato atteso |
|---|---|
| `GET index.php` | `200`, form e cookie anonimo se necessario |
| `POST index.php` valido | `303`, nuovo cookie e `Location: riservata.php` |
| `GET riservata.php` con il nuovo cookie | `200`, nome del profilo |
| Nuovo GET dopo l'aggiornamento della pagina | `200`, visualizzazione della stessa pagina |

Il `303` implementa Post/Redirect/Get. Dopo l'accesso la pagina che il browser ricarica è il risultato ottenuto con GET. La pagina riservata legge l'identità dalla sessione e la verifica di nuovo con i dati correnti. Una risposta di redirect richiede `exit` per interrompere PHP prima del rendering.

## Quali chiavi tenere

Il laboratorio salva `id` e `username` dell'utente dentro `$_SESSION['utente']`. Due timestamp servono alla scadenza. La scelta del cookie `CORSOSESS07` separa la sessione del login MySQL da quella del capitolo 06. Verifica di riuscire ad aprire il profilo nel 06 e di ricevere comunque il form del 07 in un contesto che ha eseguito soltanto il primo login. Le autorizzazioni provengono dai controlli del rispettivo laboratorio. [Gestione della transizione nel capitolo 06](../06-Gestione_delle_sessioni_nelle_applicazioni_web/07-collegare_login_e_sessione.md)

---

[Guida precedente](09-verificare_password_e_stato.md) · [Indice del capitolo](README.md) · [Guida successiva](11-proteggere_le_pagine_e_il_profilo.md)
