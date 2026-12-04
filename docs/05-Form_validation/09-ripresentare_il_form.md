# 09 — Ripresentare il form e produrre l'output

Dopo un POST non valido ripresenta i dati testuali utili, così chi compila
può correggere il campo segnalato. Un'opzione viene selezionata di nuovo
solo se il codice è tra quelli presenti nell'elenco. Per le password lascia
il campo vuoto nella risposta.

Il controllo dell'input stabilisce se un valore rispetta una regola.
L'**escaping HTML** prepara quel valore per il punto in cui va mostrato.
Nel codice del laboratorio `h()` usa `htmlspecialchars()` con `ENT_QUOTES`,
`ENT_SUBSTITUTE` e la codifica UTF-8. Serve sia nel testo sia negli attributi
HTML delimitati da virgolette.

```php
<input name="nome" value="<?= h(testoRicevuto($campi, 'nome') ?? '') ?>">
```

La stringa `Ada "A" <3` rimane testo anche dentro `value`. Nella risposta
HTTP, le virgolette e `<` appaiono come entità HTML. Il browser le mostra
come caratteri nel campo. L'escaping va applicato al momento dell'output,
così la validazione opera ancora sul valore originale o normalizzato.
[Manuale PHP su htmlspecialchars](https://www.php.net/manual/en/function.htmlspecialchars.php)

**Prova tu.** Usa quel nome con un'email errata. Osserva il campo ripresentato
e confrontalo con il codice HTML della risposta.


## Ripristinare campi diversi

Per un input di testo si scrive il valore in `value`. Per una `textarea`
si scrive il testo tra i tag. Per un `select` si usa `selected` solo per
l'opzione che corrisponde a un codice valido. Per una checkbox si usa
`checked` soltanto quando il client ha inviato il valore previsto.

| Campo | Valore da riproporre | Come lo mostra il form |
|---|---|---|
| Nome | Una stringa ricevuta, anche se richiede correzione | `value` con virgolette ed escaping. |
| Note | Testo su una o più righe | Contenuto del `textarea` con escaping. |
| Laboratorio | Un codice del catalogo | `selected` sull'opzione corrispondente. |
| Regole | Il valore esatto `si` | `checked` sulla checkbox. |
| Password | Campo vuoto | Il valore va digitato di nuovo. |

Se l'utente scrive `A & B`, conserva il testo `A & B` nelle variabili PHP.
Quando componi la risposta HTML, `h()` produce `A &amp; B`. Applicare
l'escaping due volte produrrebbe `A &amp;amp; B` nel sorgente, che il browser
mostrerebbe come `A &amp; B`. Per verificarlo, confronta la scheda Response
con il valore che appare nel campo.

---

[Guida precedente](08-organizzare_gli_errori.md) · [Indice del capitolo](../05-Form_validation.md) · [Guida successiva](10-realizzare_il_form_completo.md)
