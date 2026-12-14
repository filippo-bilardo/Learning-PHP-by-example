# Esempio 04 — Separare PHP e HTML

Guida di riferimento: [04 — Separare PHP e HTML](../04-separare_php_e_html.md).

## Obiettivo

Confrontare due versioni dello stesso modulo contatti: una che mescola
elaborazione e HTML, una che separa logica, controllore e viste. Le due
pagine mostrano gli stessi campi e gli stessi messaggi, ma rispondono in
modo diverso alle richieste errate o alterate.

## File e avvio

| File | Ruolo |
|---|---|
| [04-contatti-mescolato.php](../../../www/05-stringhe-espressioni-regolari-e-funzioni/esempi/04-contatti-mescolato.php) | Versione da **non** imitare: `echo` di HTML, controlli fra le stampe |
| [04-contatti.php](../../../www/05-stringhe-espressioni-regolari-e-funzioni/esempi/04-contatti.php) | Controllore: metodo, validazione, codice HTTP, scelta della vista |
| [contatti.php](../../../www/05-stringhe-espressioni-regolari-e-funzioni/esempi/contatti.php) | Logica: costanti `ARGOMENTI`, `MESSAGGIO_MIN`, `MESSAGGIO_MAX` e `validaContatto()` |
| [vista.php](../../../www/05-stringhe-espressioni-regolari-e-funzioni/esempi/vista.php) | `vista()`, `selezionato()`, `spuntato()` |
| [viste/pagina.php](../../../www/05-stringhe-espressioni-regolari-e-funzioni/esempi/viste/pagina.php) | Layout comune |
| [viste/contatti-form.php](../../../www/05-stringhe-espressioni-regolari-e-funzioni/esempi/viste/contatti-form.php) | Template del modulo con riepilogo degli errori |
| [viste/contatti-inviato.php](../../../www/05-stringhe-espressioni-regolari-e-funzioni/esempi/viste/contatti-inviato.php) | Template della conferma |
| [viste/_messaggio.php](../../../www/05-stringhe-espressioni-regolari-e-funzioni/esempi/viste/_messaggio.php) | Frammento: messaggio sotto un campo |

Avvia il server del corso e apri:

- `http://127.0.0.1:8000/05-stringhe-espressioni-regolari-e-funzioni/esempi/04-contatti-mescolato.php`
- `http://127.0.0.1:8000/05-stringhe-espressioni-regolari-e-funzioni/esempi/04-contatti.php`

Entrambi i form hanno `novalidate`: tutti i controlli sono svolti da PHP.

## Le regole del modulo

| Campo | Regola | Messaggio |
|---|---|---|
| Nome e cognome | Obbligatorio, 1–60 caratteri, lettere separate da spazio, apostrofo o trattino | «Usa solo lettere, separate da uno spazio, un apostrofo o un trattino.» |
| Email | `FILTER_VALIDATE_EMAIL`, al massimo 254 byte | «Inserisci un indirizzo email valido, per esempio nome@example.test.» |
| Argomento | Codice presente in `ARGOMENTI` | «Scegli un argomento tra quelli proposti.» |
| Messaggio | 10–1000 caratteri dopo `trim()`, a capo conservati | «Usa da 10 a 1000 caratteri.» |
| Informativa | Checkbox con valore `si` | «Per inviare il messaggio accetta l'informativa.» |

## Come è costruita la versione separata

1. `04-contatti.php` rifiuta i metodi diversi da GET, HEAD e POST con 405.
2. Al POST chiama `validaContatto($_POST)`, che restituisce `valori` (da
   ripresentare), `errori` e `dati` (per il riepilogo).
3. Se ci sono errori imposta il codice 400, **prima** di qualsiasi output.
4. Sceglie la vista: `contatti-inviato` oppure `contatti-form`, e le passa
   solo i dati necessari.
5. Inserisce l'HTML ottenuto nel layout `pagina` con la variabile
   `$contenuto` e lo stampa con l'unico `echo` del file.

Nel template del form tre closure accorciano le parti ripetute:
`$valore('nome')` legge un valore da ripresentare, `$invalido('nome')`
aggiunge `aria-invalid="true"` se il campo ha un errore, `$messaggio('nome',
'aiuto')` include il frammento `_messaggio.php`.

## Il confronto

| Richiesta | Versione mescolata | Versione separata |
|---|---|---|
| GET | 200, form vuoto | 200, form vuoto |
| POST valido | 200, riepilogo | 200, riepilogo |
| POST con errori | **200**, messaggi sopra il form | 400, riepilogo errori e messaggi sotto i campi |
| `nome[]=x` | **500**, `TypeError` in `htmlspecialchars()` | 400, messaggio sul nome |
| `PUT` | **200**, form | 405 con `Allow: GET, HEAD, POST` |

Per riprodurre il confronto con curl:

```bash
B=http://127.0.0.1:8000/05-stringhe-espressioni-regolari-e-funzioni/esempi
for f in 04-contatti-mescolato.php 04-contatti.php; do
    echo "== $f"
    curl -s -o /dev/null -w 'errori: %{http_code}\n' "$B/$f" -d 'email=ada@&argomento=x&messaggio=corto'
    curl -s -o /dev/null -w 'array:  %{http_code}\n' "$B/$f" -d 'nome[]=x'
    curl -s -o /dev/null -w 'PUT:    %{http_code}\n' -X PUT "$B/$f"
done
```

## Che cosa osservare

- Nella versione mescolata cerca quante volte compare `$_POST` e quante
  volte `htmlspecialchars()`; nella versione separata `$_POST` compare una
  volta sola, in `04-contatti.php`.
- Apri `viste/contatti-form.php`: contiene solo HTML, `<?= ... ?>` e
  strutture in sintassi alternativa. Nessuna regola di validazione.
- Apri `contatti.php`: nessun HTML. `validaContatto()` si può chiamare da un
  test da terminale con un array qualsiasi.
- In `viste/pagina.php` l'unica stampa senza `h()` è `$contenuto`: è HTML
  prodotto da `vista()`.

## Prova tu

1. Cambia il titolo della pagina e il testo del pulsante: quali file tocchi
   in ciascuna versione?
2. Aggiungi l'argomento `orientamento` => `Orientamento` a `ARGOMENTI`:
   nella versione separata basta una riga. Quante nella versione mescolata?
3. Scrivi uno script da terminale che chiama `validaContatto()` con tre
   array (valido, email errata, argomento estraneo) e stampa le chiavi di
   `errori`.

---

[Esempio precedente](03-libreria_di_funzioni_di_validazione.md) · [Esempi del capitolo](README.md)
