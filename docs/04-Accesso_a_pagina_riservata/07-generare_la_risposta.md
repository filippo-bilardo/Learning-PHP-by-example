# 07 — Generare la risposta

Il programma decide cosa inviare prima di iniziare la pagina HTML. Il codice
HTTP descrive l'esito ai client. Il testo nella pagina dice alla persona cosa
è successo e quale azione può compiere.

| Richiesta a `index.php` | Codice | Contenuto |
|---|---:|---|
| `GET` | 200 | Form iniziale |
| `POST` con campo mancante, vuoto o di tipo inatteso | 400 | Messaggio sui campi e form |
| `POST` con dati validi come formato ma credenziali errate | 403 | «Username o password non validi» e form |
| `POST` con credenziali corrette | 200 | Benvenuto e scheda dimostrativa |
| Metodo non gestito, per esempio `PUT` | 405 | Messaggio sul metodo e intestazione `Allow` |

Il messaggio del `403` è lo stesso per username sconosciuto e password
sbagliata. Il campo password del modulo rimane vuoto nella risposta HTML.
Se in una variante visualizzi lo username ricevuto, trasformalo in testo
sicuro per l'HTML con `htmlspecialchars()`, come nel laboratorio di lettura.
[Codici HTTP nel RFC 9110](https://www.rfc-editor.org/rfc/rfc9110.html#section-15.5)

Nel pannello Network confronta il codice e il contenuto del `GET` iniziale
con quelli del `POST` corretto. Entrambi restituiscono 200, con pagine diverse.

---

[Guida precedente](06-verificare_le_credenziali.md) · [Indice del capitolo](../04-Accesso_a_pagina_riservata.md) · [Guida successiva](08-mostrare_il_contenuto_riservato.md)
