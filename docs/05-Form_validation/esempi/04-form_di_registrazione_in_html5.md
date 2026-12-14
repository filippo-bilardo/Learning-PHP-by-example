# Esempio 04 — Form di registrazione in HTML5

Guida di riferimento: [05 — Validazione dei dati in HTML5](../05-validazione_dei_dati_in_html5.md).

## Obiettivo

Osservare i controlli del browser su un modulo di registrazione al gestore
di attività e verificare che cosa arriva davvero al server quando quei
controlli vengono aggirati. In questo esempio **PHP non valida nulla**.

## File e avvio

| File | Ruolo |
|---|---|
| [04-registrazione-html5.php](../../../www/05-form-validation/esempi/04-registrazione-html5.php) | Pagina: mostra il form e, dopo l'invio, i dati ricevuti |
| [registrazione-form.php](../../../www/05-form-validation/esempi/registrazione-form.php) | Template del form, condiviso con gli esempi 05 e 06 |
| [registrazione.php](../../../www/05-form-validation/esempi/registrazione.php) | Costanti delle regole (`USERNAME_PATTERN`, `ETA_MINIMA`…) |

| Richiesta | Risultato |
|---|---|
| `GET /05-form-validation/esempi/04-registrazione-html5.php` | 200, form con controlli attivi |
| `GET /05-form-validation/esempi/04-registrazione-html5.php?novalidate=1` | 200, form con `novalidate` |
| `POST` dello stesso URL | 200, dati ricevuti (le password sono nascoste) e form |

## I campi e i vincoli

| Campo | Tipo e attributi | Controllo del browser |
|---|---|---|
| Nome e cognome | `text`, `required`, `maxlength="50"`, `autocomplete="name"` | Obbligatorio; non si superano 50 caratteri |
| Username | `text`, `required`, `minlength="3"`, `maxlength="20"`, `pattern="[a-z0-9_]{3,20}"` | Formato e lunghezza |
| Email | `email`, `required`, `maxlength="254"` | Forma `nome@dominio` |
| Data di nascita | `date`, `required`, `min`, `max` calcolati da PHP | Età fra 14 e 120 anni |
| Telefono | `tel`, `pattern="\+?[0-9 ]{6,20}"`, facoltativo | Solo se compilato |
| Ruolo | `select required`, prima opzione `value=""` | Una scelta |
| Password e conferma | `password`, `required`, `minlength="8"`, `autocomplete="new-password"` | Lunghezza; **non** l'uguaglianza fra i due campi |
| Informativa | `checkbox required value="si"` | Deve essere selezionata |

I limiti della data sono calcolati a partire da oggi:

```php
$nascitaMassima = $oggi->modify('-' . ETA_MINIMA . ' years')->format('Y-m-d');
$nascitaMinima = $oggi->modify('-' . (ETA_MASSIMA + 1) . ' years +1 day')->format('Y-m-d');
```

Ogni campo ha un `<label>` e un `<small id="msg-...">` collegato con
`aria-describedby`, che mostra la regola in parole.

## Risultati attesi

1. Invio del form vuoto con controlli attivi: il browser blocca l'invio e
   segnala il primo campo obbligatorio. Nessuna richiesta parte.
2. Username `Ada Rossi`: il browser segnala che il formato non è valido.
3. Password `abc` e conferma `xyz`: il browser segnala solo la lunghezza;
   l'uguaglianza non è un vincolo HTML.
4. Con `?novalidate=1` e form vuoto: la richiesta parte e la pagina mostra
   tutte le chiavi con `''`, tranne `privacy`, che manca.

## Prova da terminale

```bash
curl -s -X POST http://127.0.0.1:8000/05-form-validation/esempi/04-registrazione-html5.php \
  --data-urlencode "username=NON VALIDO" -d "ruolo=admin" -d "nome[]=x"
```

La risposta mostra i tre valori così come sono arrivati, compreso un ruolo
che non esiste fra le opzioni e un campo inviato come array: senza controlli
PHP nessuno li rifiuta.

---

[Esempio precedente](03-banco_di_prova_delle_regex.md) · [Esempi del capitolo](README.md) · [Esempio successivo](05-validazione_della_registrazione_in_php.md)
