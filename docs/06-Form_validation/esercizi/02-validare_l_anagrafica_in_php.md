# Esercizio guidato 02 — Validare l'anagrafica in PHP

Guide di riferimento: [03 — Acquisire e normalizzare i dati](../03-acquisire_e_normalizzare_i_dati.md), [04 — Validare formati, numeri, date e scelte](../04-validare_formati_numeri_date_e_scelte.md) e [05 — Errori, risposta e output sicuro](../05-errori_risposta_e_output_sicuro.md).
Esempio collegato: [02 — Validazione della registrazione in PHP](../esempi/02-validazione_della_registrazione_in_php.md).

## Scenario e obiettivo

Il form dell'[esercizio 01](01-form_anagrafico_in_html5.md) accetta qualunque
dato inviato senza passare dai controlli del browser. Ora aggiungi la
validazione lato server: PHP controlla ogni campo, risponde 400 con i
messaggi accanto ai campi e i valori già inseriti, oppure 200 con il
riepilogo dei dati accettati, senza la password.

**Prerequisiti:** guide 03, 04 e 05; esercizi guidati 02 e 03 del capitolo 05 ed esercizio 01 completati.

## Ambiente e file

| Voce | Valore |
|---|---|
| File da modificare | `www/cap06-esercizi/anagrafica.php` |
| File usato | `www/cap05-esercizi/validatori.php` (esercizi guidati 02 e 03 del [capitolo 05](../../05-Stringhe_espressioni_regolari_e_funzioni/README.md)) |
| URL | `http://127.0.0.1:8000/cap06-esercizi/anagrafica.php` |

## Passi guidati

### 1. Includi la libreria e prepara le variabili

Sostituisci il blocco PHP iniziale dell'esercizio 01 con questo.

```php
<?php
declare(strict_types=1);

require_once __DIR__ . '/../cap05-esercizi/validatori.php'; // libreria del capitolo 05

header('Cache-Control: no-store');
$oggi = new DateTimeImmutable('today');
$inviato = ($_SERVER['REQUEST_METHOD'] ?? '') === 'POST';
$campi = $inviato ? $_POST : [];
$errori = [];
$dati = [];
```

### 2. La funzione validaAnagrafica: acquisizione

Subito dopo, inizia la funzione. Un ciclo legge e normalizza tutti i campi di
testo; le password restano come sono state digitate. Codice fiscale e
provincia vengono portati in maiuscolo prima del controllo.

```php
// Valida tutti i campi e restituisce errori per campo e dati accettati.
function validaAnagrafica(array $campi, DateTimeImmutable $oggi): array
{
    $errori = [];
    $v = [];
    // Acquisizione e trim di tutti i campi di testo, tranne le password.
    foreach (['nome', 'cognome', 'data_nascita', 'codice_fiscale', 'email', 'cellulare',
                 'via', 'civico', 'cap', 'comune', 'provincia', 'nickname'] as $nomeCampo) {
        $v[$nomeCampo] = trim(testoRicevuto($campi, $nomeCampo) ?? '');
    }
    $password = testoRicevuto($campi, 'password') ?? '';
    $conferma = testoRicevuto($campi, 'conferma') ?? '';
    $v['codice_fiscale'] = strtoupper($v['codice_fiscale']);
    $v['provincia'] = strtoupper($v['provincia']);
```

### 3. Campi obbligatori

```php
    // Campi obbligatori.
    foreach (['nome', 'cognome', 'data_nascita', 'email', 'via', 'civico', 'cap',
                 'comune', 'provincia', 'nickname'] as $nomeCampo) {
        $errore = erroreObbligatorio($v[$nomeCampo]);
        if ($errore !== null) {
            $errori[$nomeCampo] = $errore;
        }
    }
```

### 4. Formati

Ogni controllo di formato si esegue solo se il campo non ha già un errore,
così ogni campo mostra un messaggio alla volta. L'assegnazione dentro la
condizione `($e = erroreNome(...)) !== null` salva il messaggio e lo
confronta in un solo passaggio.

```php
    // Formato, solo per i campi compilati.
    if (!isset($errori['nome']) && ($e = erroreNome($v['nome'])) !== null) {
        $errori['nome'] = $e;
    }
    if (!isset($errori['cognome']) && ($e = erroreCognome($v['cognome'])) !== null) {
        $errori['cognome'] = $e;
    }
    if (!isset($errori['data_nascita'])) {
        $nascita = DateTimeImmutable::createFromFormat('!Y-m-d', $v['data_nascita']);
        if ($nascita === false || $nascita->format('Y-m-d') !== $v['data_nascita']) {
            $errori['data_nascita'] = 'Inserisci una data valida.';
        } elseif ($nascita > $oggi) {
            $errori['data_nascita'] = 'La data di nascita non può essere nel futuro.';
        }
    }
    if ($v['codice_fiscale'] !== '' && ($e = erroreCodiceFiscale($v['codice_fiscale'])) !== null) {
        $errori['codice_fiscale'] = $e;
    }
    if (!isset($errori['email']) && filter_var($v['email'], FILTER_VALIDATE_EMAIL) === false) {
        $errori['email'] = 'Inserisci un indirizzo email valido.';
    }
    if ($v['cellulare'] !== '') {
        $cellulare = cellulareNormalizzato($v['cellulare']);
        if ($cellulare === null) {
            $errori['cellulare'] = 'Numero italiano di 10 cifre, con +39 facoltativo.';
        } else {
            $v['cellulare'] = $cellulare;
        }
    }
    if (!isset($errori['cap']) && ($e = erroreCap($v['cap'])) !== null) {
        $errori['cap'] = $e;
    }
    if (!isset($errori['provincia']) && ($e = erroreProvincia($v['provincia'])) !== null) {
        $errori['provincia'] = $e;
    }
    if (!isset($errori['nickname'])) {
        if (preg_match('/^[a-zA-Z0-9_.]{3,20}\z/', $v['nickname']) !== 1) {
            $errori['nickname'] = 'Da 3 a 20 caratteri: lettere, cifre, punto e _.';
        } elseif (!nicknameDiverso($v['nickname'], $v['nome'], $v['cognome'])) {
            $errori['nickname'] = 'Il nickname deve essere diverso da nome e cognome.';
        }
    }
```

Osserva il codice fiscale e il cellulare: sono **facoltativi**, quindi si
controllano solo se compilati. Il cellulare accettato viene sostituito dalla
sua forma normalizzata a 12 cifre.

### 5. Password e conferma: scrivi tu

Aggiungi i controlli prima del `return`:

- la password deve avere almeno 8 caratteri e contenere una maiuscola, una
  minuscola, una cifra e un simbolo; altrimenti
  `$errori['password'] = 'Almeno 8 caratteri con maiuscola, minuscola, cifra e simbolo.'`;
- se la conferma è vuota, l'errore è `Ripeti la password.`; se è diversa
  dalla password, `Le due password non coincidono.`

Poi chiudi la funzione restituendo errori e dati. I dati contengono i valori
normalizzati, senza password.

```php
    return ['errori' => $errori, 'dati' => $errori === [] ? $v : []];
}
```

<details>
<summary>Suggerimento: i controlli della password</summary>

```php
    // Password: maiuscola, minuscola, cifra, simbolo, almeno 8 caratteri.
    if (mb_strlen($password) < 8 || preg_match('/\p{Lu}/u', $password) !== 1
        || preg_match('/\p{Ll}/u', $password) !== 1 || preg_match('/\d/', $password) !== 1
        || preg_match('/[^\p{L}\d]/u', $password) !== 1) {
        $errori['password'] = 'Almeno 8 caratteri con maiuscola, minuscola, cifra e simbolo.';
    }
    if ($conferma === '') {
        $errori['conferma'] = 'Ripeti la password.';
    } elseif (!hash_equals($password, $conferma)) {
        $errori['conferma'] = 'Le due password non coincidono.';
    }
```

`hash_equals()` confronta due stringhe in un tempo che non dipende dalla
posizione della prima differenza. Qui basterebbe anche `!==`; l'abitudine
torna utile quando si confrontano valori segreti.

</details>

### 6. Esegui la validazione

Dopo la funzione:

```php
if ($inviato) {
    ['errori' => $errori, 'dati' => $dati] = validaAnagrafica($campi, $oggi);
    if ($errori !== []) {
        http_response_code(400);
    }
}
```

### 7. Un campo, una funzione

Ogni campo del form deve ora mostrare il valore inviato e l'eventuale errore.
Invece di ripetere lo stesso HTML 14 volte, scrivi una funzione che lo genera
con un heredoc (guide 01 e 03 del capitolo 05). Il valore e il messaggio sono codificati con
`h()`; gli attributi sono scritti da te nel codice e non dall'utente.

```php
// Restituisce l'HTML di un campo con etichetta, valore ripresentato ed errore.
function campo(string $nome, string $etichetta, array $campi, array $errori, string $attributi = ''): string
{
    $valore = h(testoRicevuto($campi, $nome) ?? '');
    $errore = h($errori[$nome] ?? '');
    $invalido = isset($errori[$nome]) ? ' aria-invalid="true"' : '';
    return <<<HTML
        <p>
            <label for="$nome">$etichetta</label>
            <input id="$nome" name="$nome" value="$valore" $attributi aria-describedby="msg-$nome"$invalido>
            <small id="msg-$nome" class="errore">$errore</small>
        </p>
        HTML;
}
?>
```

### 8. Riscrivi il corpo della pagina

Nel `<main>` mostra il riepilogo se l'invio è valido, altrimenti il form.
Per le password la funzione `campo()` riceve un array vuoto al posto di
`$campi`: così il valore non viene mai ripresentato.

```php
<?php if ($inviato && $errori === []): ?>
    <h2>Dati registrati</h2>
    <table>
        <?php foreach ($dati as $nomeCampo => $valore): ?>
            <tr><th><?= h($nomeCampo) ?></th><td><?= h($valore) ?></td></tr>
        <?php endforeach; ?>
    </table>
    <p><a href="anagrafica.php">Nuovo inserimento</a></p>
<?php else: ?>
    <?php if ($errori !== []): ?>
        <p role="alert" class="errore">Correggi i <?= count($errori) ?> campi segnalati.</p>
    <?php endif; ?>
    <form method="post" action="anagrafica.php" id="anagrafica">
            <fieldset>
                <legend>Dati personali</legend>
                <?= campo('nome', 'Nome', $campi, $errori, 'required maxlength="50" pattern="\p{L}+( \p{L}+)*" autocomplete="given-name"') ?>
                <?= campo('cognome', 'Cognome', $campi, $errori, 'required maxlength="50" pattern="\p{L}+([ \'\-]\p{L}+)*" autocomplete="family-name"') ?>
                <?= campo('data_nascita', 'Data di nascita', $campi, $errori, 'type="date" required max="' . $oggi->format('Y-m-d') . '" autocomplete="bday"') ?>
                <?= campo('codice_fiscale', 'Codice fiscale (facoltativo)', $campi, $errori, 'minlength="16" maxlength="16" pattern="[A-Za-z0-9]{16}" autocomplete="off"') ?>
            </fieldset>
            <fieldset>
                <legend>Contatti</legend>
                <?= campo('email', 'Email', $campi, $errori, 'type="email" required maxlength="254" autocomplete="email"') ?>
                <?= campo('cellulare', 'Cellulare (facoltativo)', $campi, $errori, 'type="tel" pattern="[0-9 +]{10,16}" autocomplete="tel"') ?>
            </fieldset>
            <fieldset>
                <legend>Indirizzo</legend>
                <?= campo('via', 'Via o piazza', $campi, $errori, 'required maxlength="100" autocomplete="address-line1"') ?>
                <?= campo('civico', 'Numero civico', $campi, $errori, 'required maxlength="10"') ?>
                <?= campo('cap', 'CAP', $campi, $errori, 'required pattern="[0-9]{5}" maxlength="5" inputmode="numeric" autocomplete="postal-code"') ?>
                <?= campo('comune', 'Comune', $campi, $errori, 'required maxlength="60" autocomplete="address-level2"') ?>
                <?= campo('provincia', 'Provincia (sigla)', $campi, $errori, 'required pattern="[A-Za-z]{2}" maxlength="2"') ?>
            </fieldset>
            <fieldset>
                <legend>Account</legend>
                <?= campo('nickname', 'Nickname', $campi, $errori, 'required pattern="[a-zA-Z0-9_.]{3,20}" autocomplete="username"') ?>
                <?= campo('password', 'Password', [], $errori, 'type="password" required minlength="8" autocomplete="new-password"') ?>
                <?= campo('conferma', 'Conferma password', [], $errori, 'type="password" required minlength="8" autocomplete="new-password"') ?>
            </fieldset>
            <button type="submit">Invia</button>
        </form>
<?php endif; ?>
```

Togli il blocco «Dati ricevuti dal server» dell'esercizio 01. Per continuare
a provare senza i controlli del browser, aggiungi dopo «Invia» il pulsante
`<button type="submit" formnovalidate>Invia senza controlli del browser</button>`.

## Casi di prova

Esegui le prove con il pulsante `formnovalidate` oppure con curl.

| Dati inviati | Codice | Risultato atteso |
|---|---|---|
| Nome `Anna Maria`, cognome `D'Angelo`, nascita `2008-05-10`, CF `dngnmr08e50f205x`, email `anna@example.test`, cellulare `+39 333 1234567`, via `Via Roma`, civico `12`, CAP `20121`, comune `Milano`, provincia `mi`, nickname `anna.m`, password e conferma `Segreta1!` | 200 | Riepilogo con CF `DNGNMR08E50F205X`, cellulare `393331234567`, provincia `MI`; nessuna password |
| Solo nome `x` | 400 | «Il campo è obbligatorio.» per 9 campi; errori su password e conferma; i campi facoltativi non hanno errori |
| Nome `Anna`, cognome `Rossi`, nickname `AnnaRossi` | 400 | «Il nickname deve essere diverso da nome e cognome.» |
| Data `2030-01-01` | 400 | «La data di nascita non può essere nel futuro.» |
| CAP `2012`, provincia `MIL`, cellulare `123`, CF `XYZ` | 400 | Quattro messaggi di formato |
| `nome[]=x` | 400 | Il nome risulta mancante: l'array viene scartato da `testoRicevuto()` |

```bash
curl -s -o /dev/null -w "%{http_code}\n" -d "nome[]=x" http://127.0.0.1:8000/cap06-esercizi/anagrafica.php
```

Il comando stampa `400`. Dopo un invio con errori controlla anche che i
campi password siano vuoti e gli altri contengano i valori inviati.

## Consegna e criteri di completamento

- `anagrafica.php` con la validazione completa; la pagina non produce
  warning né deprecazioni con campi mancanti o inviati come array.
- La tabella dei casi di prova con il codice HTTP e i messaggi osservati.
- Un caso di prova scelto da te che produce 400 per un solo campo.

## Per andare oltre

1. Aggiungi un limite di età (almeno 14 anni) usando `$nascita->diff($oggi)->y`.
2. Sostituisci le chiavi del riepilogo (`data_nascita`, `codice_fiscale`…)
   con etichette leggibili usando un array associativo di etichette.
3. Aggiungi in cima al form un riepilogo degli errori con un link a ogni
   campo, come nell'esempio guidato 02.

---

[Esercizio precedente](01-form_anagrafico_in_html5.md) · [Esercizi del capitolo](README.md) · [Esercizio successivo](03-controlli_javascript_sull_anagrafica.md)
