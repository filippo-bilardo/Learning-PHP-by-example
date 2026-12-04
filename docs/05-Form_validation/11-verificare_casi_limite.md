# 11 — Verificare casi limite e richieste alterate

Parti da un POST valido. Cambia un solo dato alla volta per capire quale
regola determina l'esito. Alla fine invia più dati errati insieme e controlla
che PHP restituisca tutti i messaggi pertinenti.

| Modifica rispetto alla richiesta valida | Risultato atteso |
|---|---|
| Accompagnatori uguale a `0` | 200 con riepilogo |
| Accompagnatori uguale a `4` | 400 e messaggio sulla quantità |
| Nome assente oppure con soli spazi | 400 e messaggio sul nome |
| Email `ada@` | 400 e messaggio sull'email |
| Laboratorio con codice estraneo al catalogo | 400 e messaggio sulla scelta |
| Checkbox omessa | 400 e messaggio sulle regole |
| Campo `nome[]` al posto di `nome` | 400 e messaggio sul nome, senza errore di tipo PHP |

Per inviare i casi che il browser blocca, usa la tua copia del form con
`novalidate` oppure prepara una richiesta verso il server locale con `curl`.
Se il tipo del dato cambia, verifica che il testo della pagina resti leggibile
e che il riepilogo compaia solo quando il controllo riesce.
[Procedura di prova](esercizi/README.md)


## Rendere le prove ripetibili

Per ogni prova conserva metodo, campi, codice HTTP e risultato visibile.
Per gli errori annota anche dove compare il messaggio. Il codice 200 da solo
non basta, dato che sia il GET iniziale sia il POST valido possono averlo.
Nel GET ti aspetti il form vuoto. Nel POST valido ti aspetti il riepilogo.

| Prova | Che cosa cercare oltre al codice |
|---|---|
| GET iniziale | Il form vuoto e nessun messaggio di errore. |
| POST valido con zero | La riga «Accompagnatori» con `0` nel riepilogo. |
| POST con email ed età errate | Due messaggi, nome conservato e riepilogo assente. |
| POST con testo `Ada "A" <3` da ripresentare | Testo leggibile nel campo e caratteri speciali codificati nella risposta. |
| POST con campo strutturato come array | Errore applicativo sul campo e pagina utilizzabile. |

Se il browser impedisce l'invio, gli strumenti **Network** ti mostrano che
manca il POST. Per verificare PHP invia la richiesta di prova al server locale
seguendo gli esercizi. Correggi una regola o un campo alla volta e ripeti
sia il caso negativo sia il caso valido che usavi come riferimento.

---

[Guida precedente](10-realizzare_il_form_completo.md) · [Indice del capitolo](../05-Form_validation.md)
