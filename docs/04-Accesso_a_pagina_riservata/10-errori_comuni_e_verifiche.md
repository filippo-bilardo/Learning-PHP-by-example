# 10 — Errori comuni e verifiche

Quando il risultato è inatteso, inizia dal metodo e dall'URL. Controlla poi
le chiavi inviate, il tipo dei valori e la risposta generata.

| Sintomo | Causa da controllare | Correzione |
|---|---|---|
| Il valore dello username cambia dentro una condizione | `=` esegue un'assegnazione | Usa `===` per confrontare |
| Compare un avviso per una chiave assente | Lettura diretta di `$_POST['username']` | Gestisci l'assenza con `??` |
| `trim()` riceve un array | Il campo ha una struttura inattesa | Chiama `is_string()` prima di `trim()` |
| La password compare nell'URL | Form inviato con GET | Usa POST e leggi i campi da `$_POST` |
| Una richiesta diretta passa i controlli del form | La validazione è soltanto nel browser | Verifica i dati anche in PHP |
| Si vede la scheda nel corpo di una risposta negata | L'HTML della scheda viene generato fuori dal ramo autorizzato | Sposta il contenuto nel ramo `consentito` |

Compila una tabella con richiesta, codice atteso, codice ottenuto e presenza
della scheda. Prova almeno accesso iniziale, credenziali corrette, password
errata, username sconosciuto, campo mancante e campo di tipo inatteso.

Per osservare errori nei log del server, ripeti una prova alla volta. Correggi
la causa e ripeti sia il caso errato sia quello riuscito.
[Esercizi guidati e prove passo per passo](esercizi/README.md)

---

[Guida precedente](09-organizzare_l_esempio_completo.md) · [Indice del capitolo](../04-Accesso_a_pagina_riservata.md)
