# 01 — Il problema dell'accesso riservato

Il form è pubblico. La scheda del laboratorio è riservata. Per decidere se
inviarla, PHP confronta i dati ricevuti con le credenziali dimostrative.
Questa verifica dell’identità prende il nome di **autenticazione**.

```mermaid
flowchart LR
    A[Browser invia il form con POST] --> B[PHP controlla i campi]
    B --> C{Credenziali corrette?}
    C -->|Sì| D[Risposta con la scheda]
    C -->|No| E[Risposta con un messaggio]
```

La prima richiesta `GET` apre il form. Il `POST` successivo chiede di vedere
la scheda. L'esito riguarda quel `POST`. Se premi **Torna al form**, il browser
fa un nuovo `GET` e mostra di nuovo il modulo. Una ricarica della risposta al
`POST` può invece chiedere se reinviare i campi.

Apri la pagina e immagina il flusso per Ada con password corretta. Ripeti il
ragionamento con una password errata. Quale HTML riceve il browser nei due casi?
[Modello client-server](../01-Introduzione/02-modello_client_server_multilivello.md)

---

[Indice del capitolo](../04-Accesso_a_pagina_riservata.md) · [Guida successiva](02-costruire_il_form.md)
