# Esercizio guidato 01 — Il form anagrafico in HTML5

Guida di riferimento: [02 — Validazione dei dati in HTML5](../02-validazione_dei_dati_in_html5.md).
Esempio collegato: [01 — Form di registrazione in HTML5](../esempi/01-form_di_registrazione_in_html5.md).

## Scenario e obiettivo

Crea la pagina per la gestione dell'**anagrafica utenti**: un form che
raccoglie i dati personali, i contatti, l'indirizzo e le credenziali di un
account. In questo esercizio usi solo i tipi e gli attributi HTML; PHP si
limita a mostrare i dati ricevuti. Gli esercizi 02 e 03 aggiungeranno la
validazione PHP e quella JavaScript allo stesso file.

**Prerequisiti:** guida 02; esercizi guidati 02 e 03 del [capitolo 05](../../05-Stringhe_espressioni_regolari_e_funzioni/README.md) per le regole dei campi.

## Ambiente e file

| Voce | Valore |
|---|---|
| File da creare | `www/cap06-esercizi/anagrafica.php` |
| URL | `http://127.0.0.1:8000/cap06-esercizi/anagrafica.php` |
| Metodo del form | `POST` verso la stessa pagina |

## Requisiti dei campi

Gli attributi atomici dell'indirizzo (via, civico, CAP, comune, provincia)
sono campi separati: ognuno contiene un solo dato.

| Campo (`name`) | Regola | Tipo e attributi HTML |
|---|---|---|
| `nome` | Obbligatorio, lettere e singoli spazi, max 50 | `required maxlength="50" pattern="\p{L}+( \p{L}+)*" autocomplete="given-name"` |
| `cognome` | Obbligatorio, lettere, spazi, apostrofi, trattini, max 50 | `required maxlength="50" pattern="\p{L}+([ '\-]\p{L}+)*" autocomplete="family-name"` |
| `data_nascita` | Obbligatoria, non futura | `type="date" required max="<?= $oggi ?>" autocomplete="bday"` |
| `codice_fiscale` | Facoltativo, 16 caratteri | `minlength="16" maxlength="16" pattern="[A-Za-z0-9]{16}" autocomplete="off"` |
| `email` | Obbligatoria | `type="email" required maxlength="254" autocomplete="email"` |
| `cellulare` | Facoltativo, numero italiano | `type="tel" pattern="[0-9 +]{10,16}" autocomplete="tel"` |
| `via` | Obbligatoria, max 100 | `required maxlength="100" autocomplete="address-line1"` |
| `civico` | Obbligatorio, max 10 | `required maxlength="10"` |
| `cap` | Obbligatorio, 5 cifre | `required pattern="[0-9]{5}" maxlength="5" inputmode="numeric" autocomplete="postal-code"` |
| `comune` | Obbligatorio, max 60 | `required maxlength="60" autocomplete="address-level2"` |
| `provincia` | Obbligatoria, sigla di 2 lettere | `required pattern="[A-Za-z]{2}" maxlength="2"` |
| `nickname` | Obbligatorio, 3–20 fra lettere, cifre, `.` e `_` | `required pattern="[a-zA-Z0-9_.]{3,20}" autocomplete="username"` |
| `password` | Obbligatoria, almeno 8 caratteri | `type="password" required minlength="8" autocomplete="new-password"` |
| `conferma` | Obbligatoria, uguale alla password | `type="password" required minlength="8" autocomplete="new-password"` |

Il CAP resta un campo di testo con `inputmode="numeric"`: con
`type="number"` il CAP `00100` diventerebbe `100`. Nel `pattern` del
cognome il trattino è scritto `\-` perché i browser compilano il pattern
con il flag `v` (vedi la [guida 02 del capitolo 05](../../05-Stringhe_espressioni_regolari_e_funzioni/02-le_espressioni_regolari_in_php.md)).

## Passi guidati

### 1. La struttura della pagina

Crea `anagrafica.php` con questa base. Contiene già i primi tre campi.

```php
<?php
declare(strict_types=1);

// Esercizio 01: solo controlli HTML. PHP mostra i dati ricevuti, senza validarli.
$inviato = ($_SERVER['REQUEST_METHOD'] ?? '') === 'POST';
$ricevuti = $_POST;
unset($ricevuti['password'], $ricevuti['conferma']); // le password non si mostrano
$oggi = date('Y-m-d');
?>
<!doctype html>
<html lang="it">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Anagrafica utenti</title>
</head>
<body>
<main>
    <h1>Anagrafica utenti</h1>
    <?php if ($inviato): ?>
        <h2>Dati ricevuti dal server</h2>
        <pre><?= htmlspecialchars(var_export($ricevuti, true), ENT_QUOTES, 'UTF-8') ?></pre>
    <?php endif; ?>
    <form method="post" action="anagrafica.php" id="anagrafica">
        <fieldset>
            <legend>Dati personali</legend>
            <p>
                <label for="nome">Nome</label>
                <input id="nome" name="nome" required maxlength="50"
                       pattern="\p{L}+( \p{L}+)*" autocomplete="given-name"
                       aria-describedby="msg-nome">
                <small id="msg-nome">Solo lettere e singoli spazi.</small>
            </p>
            <p>
                <label for="cognome">Cognome</label>
                <input id="cognome" name="cognome" required maxlength="50"
                       pattern="\p{L}+([ '\-]\p{L}+)*" autocomplete="family-name"
                       aria-describedby="msg-cognome">
                <small id="msg-cognome">Lettere, spazi, apostrofi e trattini.</small>
            </p>
            <p>
                <label for="data_nascita">Data di nascita</label>
                <input id="data_nascita" name="data_nascita" type="date" required
                       max="<?= $oggi ?>" autocomplete="bday">
            </p>
            <!-- Completa: codice fiscale -->
        </fieldset>
        <!-- Completa: fieldset Contatti, Indirizzo, Account -->
        <button type="submit">Invia</button>
        <button type="submit" formnovalidate>Invia senza controlli del browser</button>
    </form>
</main>
</body>
</html>
```

Il secondo pulsante usa `formnovalidate`: invia il form saltando i
controlli del browser. Serve per osservare che cosa arriva al server.

### 2. Completa i campi

Aggiungi i campi mancanti seguendo la tabella dei requisiti. Usa tre
`<fieldset>` con `<legend>`: «Contatti» (email, cellulare), «Indirizzo» (via,
civico, CAP, comune, provincia) e «Account» (nickname, password, conferma).
Ogni campo ha un `<label for>` con l'`id` corrispondente. Per i campi con un
formato particolare aggiungi un `<small>` con la regola in parole, collegato
con `aria-describedby`.

### 3. Prova i controlli del browser

Esegui le prove con il pulsante «Invia» e annota quale messaggio mostra il
browser.

| Prova | Risultato atteso |
|---|---|
| Form vuoto | L'invio è bloccato sul primo campo obbligatorio (Nome) |
| Nome `Anna2` | Formato non valido |
| Cognome `D'Angelo`, nome `Anna Maria` | Accettati |
| Data di nascita domani | Valore troppo alto (oltre `max`) |
| Codice fiscale vuoto | Accettato: il campo è facoltativo |
| Codice fiscale `ABC` | Troppo corto (e formato non valido) |
| Email `anna@` | Formato non valido |
| CAP `2012` oppure `20I21` | Formato non valido |
| Provincia `MIL` | Non è possibile digitare il terzo carattere (`maxlength`) |
| Password `abc` | Troppo corta |
| Password e conferma diverse, entrambe di 8 caratteri | **Accettate**: l'uguaglianza non è un vincolo HTML |

### 4. Aggira i controlli

Compila solo il nome con `Anna2` e premi «Invia senza controlli del
browser». La pagina mostra i dati ricevuti: il nome non valido è arrivato al
server, i campi vuoti valgono `''`. Prova anche da terminale:

```bash
curl -s -X POST http://127.0.0.1:8000/cap06-esercizi/anagrafica.php \
  -d "cap=ABC" -d "provincia=Milano" -d "nome[]=x"
```

## Consegna e criteri di completamento

- `anagrafica.php` con 14 campi, ognuno con etichetta, tipo e attributi
  della tabella.
- La tabella del passo 3 completata con i risultati osservati e il browser
  usato.
- Due righe che spiegano perché i controlli HTML non bastano, citando la
  prova del passo 4.

## Per andare oltre

1. Sostituisci il campo `provincia` con un `<select required>` che elenca le
   sigle della tua regione. Quale riga della tabella dei requisiti cambia?
2. Aggiungi gli stili `input:user-invalid` e `input:user-valid` (guida 02) e
   confronta il comportamento con `:invalid`.

---

[Esercizi del capitolo](README.md) · [Esercizio successivo](02-validare_l_anagrafica_in_php.md)
