# 04 — Validare formati, numeri, date e scelte

Dopo l'acquisizione ogni campo è una stringa normalizzata. Ora bisogna
stabilire se rispetta la sua regola: un testo di lunghezza ammessa, un'email
ben formata, un intero in un intervallo, una data esistente, un codice fra
quelli offerti. Questa guida presenta gli strumenti per ciascun tipo di dato
e le regole che coinvolgono più campi.

**Obiettivi.** Al termine della guida saprai:

- controllare lunghezza e formato di un testo;
- convertire e validare numeri con `filter_var()` senza perdere lo zero;
- riconoscere le funzioni che sembrano adatte alla validazione ma non lo sono;
- validare una data e calcolare un'età;
- controllare scelte da un elenco, checkbox e regole fra più campi.

## 1. Testo: lunghezza e formato

### Lunghezza

Un limite di lunghezza va dichiarato in **byte** o in **caratteri** (guida
[01](../05-Stringhe_espressioni_regolari_e_funzioni/01-le_stringhe_in_php.md#byte-o-caratteri)).

```php
<?php
$nome = 'Niccolò';
var_dump(strlen($nome));    // int(8): byte UTF-8
var_dump(mb_strlen($nome)); // int(7): caratteri, richiede mbstring
```

Il modulo di iscrizione del laboratorio usa `strlen()` con limiti in byte
(80 per il nome, 500 per le note) e lo dichiara nei messaggi, così funziona
anche senza mbstring. Gli esempi guidati 02 e 03 contano invece i caratteri. Prova
80 e 81 caratteri ASCII, poi 40 e 41 lettere `é`: nel modulo in byte il
secondo gruppo supera il limite già a 41 lettere.

### Formato

Un formato specifico (CAP, sigla di provincia, codice fiscale, username) si
controlla con un'espressione regolare ancorata (guida
[02 del capitolo 05](../05-Stringhe_espressioni_regolari_e_funzioni/02-le_espressioni_regolari_in_php.md)).

```php
<?php
if (preg_match('/^[0-9]{5}\z/', $cap) !== 1) {
    $errori['cap'] = 'Il CAP è formato da 5 cifre.';
}
```

Confronta con `!== 1`: anche un pattern sbagliato, che restituisce `false`,
viene trattato come errore e non come «valido».

## 2. Email

```php
<?php
if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
    $errori['email'] = 'Inserisci un indirizzo email valido.';
}
```

`FILTER_VALIDATE_EMAIL` controlla la **forma** dell'indirizzo, compresi
sottodomini e domini lunghi (`mario@studenti.scuola.it`). Non dice se la
casella esiste o appartiene a chi ha compilato il form: per saperlo serve un
messaggio di conferma con un link. Un'email non va validata con una regex
scritta a mano, che quasi sempre rifiuta indirizzi validi.

## 3. Numeri

### `filter_var()` con `FILTER_VALIDATE_INT`

```php
<?php
foreach (['0', '7', ' 7 ', '7.5', '12mele', '', '1e3'] as $testo) {
    var_dump(filter_var($testo, FILTER_VALIDATE_INT));
}
// int(0) int(7) int(7) bool(false) bool(false) bool(false) bool(false)
```

Un dato valido produce un **intero**; un rifiuto produce `false`. Poiché `0`
è un risultato valido, il confronto deve essere **stretto**:

```php
<?php
$accompagnatori = filter_var($testo, FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 0, 'max_range' => 3], // estremi inclusi
]);
if ($accompagnatori === false) {
    $errori['accompagnatori'] = 'Inserisci un numero intero fra 0 e 3.';
}
```

Con `if (!$accompagnatori)` lo zero verrebbe rifiutato, perché `!0` è vero.

| Esigenza | Filtro | Nota |
|---|---|---|
| Intero in un intervallo | `FILTER_VALIDATE_INT` con `min_range`, `max_range` | Rifiuta decimali e notazione esponenziale |
| Numero decimale | `FILTER_VALIDATE_FLOAT` | Separatore `.`; con `['options' => ['decimal' => ',']]` accetta la virgola |
| Valore sì/no | `FILTER_VALIDATE_BOOL` con `FILTER_NULL_ON_FAILURE` | `'si'` non è riconosciuto: accetta `'1'`, `'true'`, `'on'`, `'yes'` e i loro contrari |
| URL | `FILTER_VALIDATE_URL` | Richiede lo schema, per esempio `https://` |
| Indirizzo IP | `FILTER_VALIDATE_IP` | Con `FILTER_FLAG_IPV4` solo IPv4 |

### Funzioni che sembrano adatte ma non lo sono

| Funzione | Perché non basta |
|---|---|
| `is_string($v)` | Ogni valore di `$_POST` è già una stringa (o un array) |
| `is_numeric($v)` | Accetta `" 12"`, `"12 "`, `"1e3"` e `"-2.5"` |
| `ctype_digit($v)` | Rifiuta `""` e i negativi; con un intero come argomento è deprecata da PHP 8.1 |
| `empty($v)` | Considera vuoto `"0"`, che può essere un valore valido |
| `(int) $v` | `(int) "12mele"` vale `12` senza segnalare l'errore |
| `intval($v)` | Come `(int)`: converte, non controlla |

`ctype_digit()` resta utile per **codici** fatti di sole cifre (un CAP, un
numero civico senza lettere), insieme a un controllo di lunghezza; per
numeri da usare nei calcoli si usa `filter_var()`.

## 4. Date

Un `<input type="date">` invia la data nel formato `AAAA-MM-GG`. Per
validarla non basta una regex, che accetterebbe `2025-02-30`.

```php
<?php
function dataIso(string $testo): ?DateTimeImmutable
{
    $data = DateTimeImmutable::createFromFormat('!Y-m-d', $testo);
    if ($data === false || $data->format('Y-m-d') !== $testo) {
        return null; // formato errato oppure data inesistente
    }
    return $data;
}

$oggi = new DateTimeImmutable('today');
$nascita = dataIso('2008-05-10');
if ($nascita === null) {
    $errori['data_nascita'] = 'Inserisci una data valida.';
} elseif ($nascita > $oggi) {
    $errori['data_nascita'] = 'La data di nascita non può essere nel futuro.';
} elseif ($nascita->diff($oggi)->y < 14) {
    $errori['data_nascita'] = 'Devi avere almeno 14 anni.';
}
```

- Il `!` nel formato azzera l'ora: due date dello stesso giorno risultano
  uguali e i confronti `<` e `>` funzionano.
- Il confronto con `format()` rifiuta le date inesistenti: senza di esso
  `2025-02-30` verrebbe trasformata silenziosamente in `2025-03-02`.
- `diff()->y` restituisce gli anni compiuti.
- Passare `$oggi` come parametro alle funzioni di validazione permette di
  provarle con una data fissa.

`checkdate($mese, $giorno, $anno)` controlla l'esistenza di una data ma
richiede tre interi già separati e validati: con `type="date"` è più
semplice `createFromFormat()`.

## 5. Scelte da un elenco

### Select e radio

Per `<select>` e gruppi di radio il server prepara il **catalogo** dei codici
ammessi. Il valore inviato può essere modificato con gli strumenti del
browser, quindi va cercato nel catalogo.

```php
<?php
const LABORATORI = ['php' => 'PHP', 'reti' => 'Reti'];

$laboratorio = testoRicevuto($campi, 'laboratorio');
if ($laboratorio === null || !array_key_exists($laboratorio, LABORATORI)) {
    $errori['laboratorio'] = 'Scegli un laboratorio tra quelli proposti.';
}
// Nel riepilogo si mostra l'etichetta: LABORATORI[$laboratorio]
```

Con un catalogo associativo il codice serve sia per il controllo sia per
ottenere l'etichetta da mostrare. Con una semplice lista di valori si usa
`in_array($valore, $ammessi, true)`: il terzo argomento rende il confronto
stretto, altrimenti `in_array('1e1', ['10'])` è `true` perché le due stringhe
numeriche vengono confrontate come numeri.

### Checkbox

Una checkbox obbligatoria si controlla con un confronto stretto con il suo
`value` (guida [03](03-acquisire_e_normalizzare_i_dati.md#checkbox)). Per un
gruppo di checkbox con `name="interessi[]"` il valore è un array: si verifica
che sia un array e che ogni elemento appartenga al catalogo.

```php
<?php
$interessi = $campi['interessi'] ?? [];
if (!is_array($interessi)
    || array_diff($interessi, array_keys(LABORATORI)) !== []) {
    $errori['interessi'] = 'Scegli solo fra le opzioni proposte.';
}
```

## 6. Regole che coinvolgono più campi

Alcune regole confrontano due o più campi. Si controllano **dopo** le regole
dei singoli campi, e solo se quei campi sono validi.

```php
<?php
// Conferma della password
if ($conferma === '') {
    $errori['conferma'] = 'Ripeti la password.';
} elseif (!hash_equals($password, $conferma)) {
    $errori['conferma'] = 'Le due password non coincidono.';
}

// Username diverso dal nome, ignorando maiuscole e spazi
if (!isset($errori['nome']) && !isset($errori['username'])
    && str_replace(' ', '', strtolower($nome)) === $username) {
    $errori['username'] = 'Scegli uno username diverso dal nome.';
}

// Note obbligatorie solo per il laboratorio di Reti
if (!isset($errori['laboratorio']) && !isset($errori['note'])
    && $laboratorio === 'reti' && trim($note) === '') {
    $errori['note'] = 'Per il laboratorio Reti aggiungi una nota.';
}
```

L'errore va associato al campo su cui l'utente può intervenire: la conferma
della password, lo username, le note.

## 7. Riepilogo degli strumenti

| Dato | Strumento | Attenzione |
|---|---|---|
| Testo obbligatorio | `=== ''` dopo `trim()` | Non `empty()` |
| Lunghezza | `mb_strlen()` o `strlen()` | Dichiara l'unità |
| Formato specifico | `preg_match('/^...\z/u', $v) === 1` | Ancore e modificatore `u` |
| Email | `filter_var($v, FILTER_VALIDATE_EMAIL)` | Forma, non esistenza |
| Intero in un intervallo | `filter_var($v, FILTER_VALIDATE_INT, [...])` | `=== false`, lo zero è valido |
| Data | `DateTimeImmutable::createFromFormat('!Y-m-d', $v)` | Ricontrolla con `format()` |
| Scelta | `array_key_exists()` o `in_array(..., true)` | Il catalogo sta sul server |
| Checkbox | `=== 'si'` | La checkbox non selezionata non arriva |
| Regola fra campi | Confronto dopo i controlli singoli | Errore sul campo da correggere |

> [!TIP]
> **Best practice**
> Una funzione per ogni regola ricorrente (`erroreEmail()`, `dataIso()`,
> `interoInIntervallo()`), raccolta in una libreria come nella
> [guida 03 del capitolo 05](../05-Stringhe_espressioni_regolari_e_funzioni/03-le_funzioni_in_php.md#11-librerie-di-funzioni). I controlli
> del form diventano brevi e ogni funzione si prova da sola.

> [!NOTE]
> **Tip & Trick**
> Per vedere che cosa restituisce un filtro con molti valori in una volta:
> `php -r 'foreach (["0","7.5","1e3"," 7"] as $v) var_dump(filter_var($v, FILTER_VALIDATE_INT));'`

> [!WARNING]
> **Errori comuni**
>
> - `if (!filter_var($v, FILTER_VALIDATE_INT))` rifiuta lo zero.
> - `(int) $_POST['eta']` trasforma `'16anni'` in `16` senza errori.
> - Una regex per le date accetta `2025-02-30`.
> - `in_array($v, $ammessi)` senza `true` confronta in modo non stretto.
> - Fidarsi delle `option` del form: il valore inviato si può cambiare.

## Prova tu

1. Nel [modulo quantità](../../www/06-form-validation/quantita.php) prova
   `0`, `10`, `11`, `2.5` e `12mele` e annota l'esito. Poi cambia
   temporaneamente `=== false` in `!` nella tua copia e ripeti con `0`.
2. Prevedi il risultato di `dataIso()` per `2024-02-29`, `2025-02-29`,
   `2026-13-01` e `12/12/2026`.
3. Scrivi la regola «data di fine successiva alla data di inizio» per un
   form di prenotazione, con il messaggio sul campo della data di fine.

## Sintesi

- La lunghezza si misura in byte o in caratteri, e il messaggio lo dichiara.
- Formati specifici: regex ancorate; email, numeri, URL e IP: `filter_var()`.
- Il risultato di `filter_var()` si confronta con `=== false`.
- `is_numeric()`, `(int)` ed `empty()` non bastano per validare.
- Le date si validano con `createFromFormat()` più il controllo con `format()`.
- Scelte e checkbox si confrontano con un catalogo che sta sul server.
- Le regole fra campi vengono dopo quelle dei singoli campi.

## Esempio ed esercizio

- [Esempio 2 — Validare una quantità](esempi/README.md#2-validare-una-quantità)
  ed [esempio 02 — Validazione della registrazione in PHP](esempi/02-validazione_della_registrazione_in_php.md)
- [Esercizio 2 — Accetta anche lo zero](esercizi/README.md#2-accetta-anche-lo-zero)
  ed [esercizio guidato 02 — Validare l'anagrafica in PHP](esercizi/02-validare_l_anagrafica_in_php.md)

## Riferimenti

- [Manuale PHP: filtri di validazione](https://www.php.net/manual/it/filter.filters.validate.php)
- [Manuale PHP: filter_var](https://www.php.net/manual/it/function.filter-var.php)
- [Manuale PHP: DateTimeImmutable::createFromFormat](https://www.php.net/manual/it/datetimeimmutable.createfromformat.php)
- [Manuale PHP: in_array](https://www.php.net/manual/it/function.in-array.php)

---

[Guida precedente](03-acquisire_e_normalizzare_i_dati.md) · [Indice del capitolo](README.md) · [Guida successiva](05-errori_risposta_e_output_sicuro.md)
