# Esempio 02 — Validazione della registrazione in PHP

Guide di riferimento: [03 — Acquisire e normalizzare i dati](../03-acquisire_e_normalizzare_i_dati.md), [04 — Validare formati, numeri, date e scelte](../04-validare_formati_numeri_date_e_scelte.md) e [05 — Errori, risposta e output sicuro](../05-errori_risposta_e_output_sicuro.md).

## Obiettivo

Validare sul server ogni campo del modulo di registrazione dell'esempio 01,
rispondere 400 con gli errori accanto ai campi oppure 200 con il riepilogo
dei dati accettati.

## File e avvio

| File | Ruolo |
|---|---|
| [02-registrazione-php.php](../../../www/06-form-validation/esempi/02-registrazione-php.php) | Controller: metodo, validazione, codice HTTP, scelta fra form e riepilogo |
| [registrazione.php](../../../www/06-form-validation/esempi/registrazione.php) | Costanti delle regole e `validaRegistrazione()` |
| [validazione.php](../../../www/06-form-validation/esempi/validazione.php) | Funzioni generiche dell'[esempio 04 del capitolo 05](../../05-Stringhe_espressioni_regolari_e_funzioni/esempi/04-libreria_di_funzioni_di_validazione.md) |
| [registrazione-form.php](../../../www/06-form-validation/esempi/registrazione-form.php) | Template del form con riepilogo degli errori |

| Richiesta | Risultato |
|---|---|
| `GET /06-form-validation/esempi/02-registrazione-php.php` | 200, form vuoto |
| `POST` con dati validi | 200, tabella «Registrazione accettata» |
| `POST` con almeno un dato non valido | 400, form con valori, errori e riepilogo |
| `PUT` o altro metodo | 405 con header `Allow: GET, HEAD, POST` |

Aggiungi `?novalidate=1` all'URL per disattivare i controlli del browser e
osservare quelli di PHP.

## Le regole

| Campo | Regola PHP | Funzione |
|---|---|---|
| `nome` | Obbligatorio, 1–50 caratteri, lettere separate da spazio, apostrofo o trattino | `erroreNomeProprio()` |
| `username` | `[a-z0-9_]{3,20}`; diverso dal nome senza spazi | `preg_match` con `USERNAME_PATTERN` |
| `email` | Formato accettato da `FILTER_VALIDATE_EMAIL`, massimo 254 byte | `erroreEmail()` |
| `data_nascita` | Data esistente `AAAA-MM-GG`, non futura, età 14–120 | `dataIso()`, `etaInAnni()` |
| `telefono` | Facoltativo; se presente, 6–15 cifre con `+` iniziale facoltativo | `telefonoNormalizzato()` |
| `ruolo` | Chiave di `RUOLI` (`studente`, `docente`) | `array_key_exists()` |
| `password` | Almeno 8 caratteri, maiuscola, minuscola, cifra, simbolo | `requisitiPasswordMancanti()` |
| `conferma` | Uguale alla password | `hash_equals()` |
| `privacy` | Valore `si` | Confronto stretto |

## Il flusso di `validaRegistrazione()`

```php
// 1. Acquisizione e normalizzazione: trim su tutto tranne le password.
$nome = trim(testoRicevuto($campi, 'nome') ?? '');
$password = testoRicevuto($campi, 'password') ?? '';

// 2. Validazione, un campo alla volta.
$errore = erroreNomeProprio($nome, NOME_MAX);
if ($errore !== null) {
    $errori['nome'] = $errore;
}
// ...

// 3. Dati per il riepilogo, solo se tutto è valido. La password non c'è.
if ($errori === []) {
    $dati = ['Nome' => $nome, 'Username' => $username, /* ... */];
}
return ['errori' => $errori, 'dati' => $dati];
```

La funzione riceve anche la data di oggi come parametro: così il calcolo
dell'età si può provare con una data fissa.

## Prove

| Dati inviati (con `?novalidate=1`) | Codice | Messaggi attesi |
|---|---|---|
| Nome `Niccolò D'Angelo`, username `nicco_99`, email `nicco@example.test`, nascita `2008-05-10`, telefono `+39 333 1234567`, ruolo `studente`, password e conferma `Abcdef1!`, informativa selezionata | 200 | Riepilogo con telefono `+393331234567` |
| Form vuoto | 400 | Un errore per ogni campo obbligatorio; nessuno per il telefono |
| Nome `R2D2`, username `AB`, email `x@`, nascita `2025-02-29`, telefono `abc`, ruolo `admin`, password `abc`, conferma `abd`, informativa non selezionata | 400 | Nove messaggi, uno per campo, compreso «Le due password non coincidono» |
| Nome `Ada Rossi`, username `adarossi`, altri campi validi | 400 | «Scegli uno username diverso dal nome.» |

Da terminale:

```bash
curl -i -d "nome[]=x" http://127.0.0.1:8000/06-form-validation/esempi/02-registrazione-php.php
curl -i -X PUT http://127.0.0.1:8000/06-form-validation/esempi/02-registrazione-php.php
```

Il primo comando restituisce `400` con un errore per ogni campo
obbligatorio, compreso il nome inviato come array; il secondo `405`.

---

[Esempio precedente](01-form_di_registrazione_in_html5.md) · [Esempi del capitolo](README.md) · [Esempio successivo](03-validazione_con_javascript.md)
