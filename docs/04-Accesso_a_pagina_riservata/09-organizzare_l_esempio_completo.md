# 09 — Organizzare un esempio completo

I due esempi di login usano gli stessi controlli. `accesso.php` contiene
la funzione `verificaAccesso()`. Le pagine la richiamano con `require_once`
e decidono il codice HTTP prima di produrre HTML.

| Soluzione | File da aprire | Destinazione del POST | Risposta a un errore |
|---|---|---|---|
| Form e risposta nella stessa pagina | `index.php` | `index.php` | Mostra il form con il messaggio |
| Form e risposta in due pagine | `separato/form.html` | `separato/verifica.php` | Mostra il messaggio con un link al form |

Nella prima versione `GET` e `POST` arrivano allo stesso file. Nella seconda,
`form.html` è il punto di ingresso e `verifica.php` accetta il POST del form.
Un'apertura diretta di `verifica.php` via GET restituisce 405.

`__DIR__` indica la cartella del file PHP corrente. In `index.php` la funzione
si carica da `__DIR__ . '/accesso.php'`. Da `separato/verifica.php`, il percorso
`__DIR__ . '/../accesso.php'` risale di una cartella. In HTML, `action` usa
invece un percorso relativo all'URL del form.
[Manuale PHP sulle costanti magiche](https://www.php.net/manual/en/language.constants.magic.php)

Prova le stesse credenziali nelle due versioni. Annota l'URL del POST, il
codice HTTP e come torni al form. [Percorsi ed esempi completi](esempi/README.md)

---

[Guida precedente](08-mostrare_il_contenuto_riservato.md) · [Indice del capitolo](../04-Accesso_a_pagina_riservata.md) · [Guida successiva](10-errori_comuni_e_verifiche.md)
