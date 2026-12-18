# 03 — Le funzioni in PHP

Un form di registrazione controlla nome, cognome, email, data e password.
Molte regole si ripetono: «testo obbligatorio di al massimo 50 caratteri»
vale per il nome e per il cognome. Una **funzione** dà un nome a un gruppo di
istruzioni, le rende riutilizzabili e permette di verificarle una alla
volta. Questa guida presenta le funzioni in modo completo, dalla definizione
alle closure, fino all'organizzazione in librerie e alla verifica con casi di
prova.

**Obiettivi.** Al termine della guida saprai:

- definire funzioni con parametri e valori di ritorno tipizzati;
- usare parametri opzionali, argomenti nominati e funzioni variadiche;
- distinguere passaggio per valore e per riferimento;
- prevedere quali variabili sono visibili dentro e fuori una funzione;
- usare funzioni anonime, closure e arrow function come callback;
- raccogliere funzioni in una libreria e verificarle con una tabella di casi.

## 1. Perché scrivere funzioni

PHP mette a disposizione migliaia di **funzioni predefinite** (*built-in*):
`strlen()`, `trim()`, `filter_var()`, `array_map()`… Le **funzioni definite
dall'utente** aggiungono al linguaggio le operazioni del tuo programma, come
`erroreEmail()` o `validaRegistrazione()`.

Una funzione ben scritta è un piccolo **contratto**:

| Elemento | Domanda | Esempio |
|---|---|---|
| Nome | Che cosa fa? | `erroreCap` |
| Parametri | Che cosa riceve? | Una stringa con il CAP |
| Valore restituito | Che cosa produce? | Un messaggio di errore oppure `null` |
| Effetti collaterali | Modifica qualcosa all'esterno? | Nessuno: non stampa, non scrive file |

Le funzioni riducono le ripetizioni, danno un nome ai concetti e isolano le
parti da verificare: una regola scritta una volta sola si corregge in un
solo punto.

## 2. Definire e chiamare una funzione

Una funzione si definisce con la parola chiave `function`, un nome, l'elenco
dei **parametri** tra parentesi tonde e un **corpo** tra graffe. L'istruzione
`return` termina la funzione e restituisce un valore a chi l'ha chiamata.

```php
<?php
declare(strict_types=1);

function erroreTesto(string $testo, int $massimo): ?string
{
    if ($testo === '') {
        return 'Il campo è obbligatorio.';
    }
    if (mb_strlen($testo) > $massimo) {
        return "Usa al massimo $massimo caratteri.";
    }
    return null; // nessun errore
}

var_dump(erroreTesto('Ada', 50)); // NULL
var_dump(erroreTesto('', 50));    // string(25) "Il campo è obbligatorio."
```

I valori scritti nella chiamata si chiamano **argomenti**; le variabili che
li ricevono nella definizione si chiamano **parametri**. Nella chiamata
`erroreTesto('Ada', 50)` il parametro `$testo` vale `'Ada'` e `$massimo`
vale `50`.

### Regole sui nomi

- Un nome inizia con una lettera o `_` e contiene lettere, cifre e `_`.
- I nomi di funzione **non** distinguono maiuscole e minuscole: `ERRORETESTO()`
  chiama `erroreTesto()`. Scrivili comunque sempre allo stesso modo.
- Nel corso usiamo il *camelCase* (`erroreNomeProprio`) e nomi che dicono
  che cosa restituisce la funzione: `errore...()` per un messaggio,
  `...Valido()` per un booleano, `...Normalizzato()` per un valore trasformato.
- Non puoi definire due funzioni con lo stesso nome: PHP si ferma con
  `Fatal error: Cannot redeclare`.

### Quando si può chiamare una funzione

Una funzione definita al livello principale del file si può chiamare anche
**prima** della sua definizione, perché PHP legge tutto il file prima di
eseguirlo. Una funzione definita dentro un `if` o in un file incluso esiste
solo dopo che quel codice è stato eseguito.

```php
<?php
echo saluto(); // funziona: la definizione è più sotto nello stesso file

function saluto(): string
{
    return 'Ciao!';
}
```

## 3. Parametri e argomenti

### Numero di argomenti

Se mancano argomenti obbligatori PHP lancia un `ArgumentCountError`: *Too few
arguments to function saluta(), 0 passed … and at least 1 expected*. Gli
argomenti in più passati a una funzione definita dall'utente vengono
ignorati senza errori.

### Valori predefiniti

Un parametro con un **valore predefinito** diventa opzionale.

```php
<?php
function saluta(string $nome, string $saluto = 'Ciao'): string
{
    return "$saluto, $nome!";
}

echo saluta('Ada');               // Ciao, Ada!
echo saluta('Ada', 'Buongiorno'); // Buongiorno, Ada!
```

Il valore predefinito deve essere un'espressione costante (un letterale,
una costante, un array di costanti). I parametri opzionali vanno **dopo**
quelli obbligatori: in `function f($a = 1, $b)` il valore predefinito di
`$a` non ha effetto e PHP 8 segnala la dichiarazione come deprecata.

### Argomenti nominati (PHP 8.0)

Con gli **argomenti nominati** si indica il nome del parametro nella
chiamata. L'ordine non conta più e si possono saltare i parametri opzionali
intermedi.

```php
<?php
echo saluta(saluto: 'Ehi', nome: 'Ada');                 // Ehi, Ada!
echo str_pad('7', 3, '0', pad_type: STR_PAD_LEFT);       // 007
echo htmlspecialchars('&amp;', double_encode: false);    // &amp;
```

Gli argomenti nominati funzionano anche con le funzioni predefinite e
rendono leggibili le chiamate con molti parametri o con valori booleani.
Dopo un argomento nominato non si possono scrivere argomenti posizionali; un
nome inesistente produce `Error: Unknown named parameter $...`.

### Funzioni variadiche e operatore spread

Un parametro preceduto da `...` raccoglie **tutti gli argomenti rimanenti**
in un array.

```php
<?php
function somma(int ...$numeri): int
{
    return array_sum($numeri);
}

echo somma(1, 2, 3);      // 6
echo somma();             // 0: $numeri è un array vuoto
$valori = [4, 5, 6];
echo somma(...$valori);   // 15: spread di un array come argomenti
```

Il parametro variadico deve essere l'ultimo. Il tipo dichiarato (`int`) vale
per ogni elemento. `func_get_args()` e `func_get_arg()` sono il modo antico
di ottenere lo stesso risultato: oggi si preferisce la sintassi `...`.

## 4. Tipi dei parametri e del valore restituito

Dichiarare i tipi rende esplicito il contratto della funzione e fa emergere
subito gli errori, nel punto in cui si verificano.

| Dichiarazione | Significato | Da |
|---|---|---|
| `string`, `int`, `float`, `bool` | Tipi scalari | PHP 7.0 |
| `array` | Un array | PHP 5.1 |
| `?string` | Stringa oppure `null` | PHP 7.1 |
| `int\|string` | Tipo unione: intero oppure stringa | PHP 8.0 |
| `mixed` | Qualunque valore | PHP 8.0 |
| `callable` | Qualcosa che si può chiamare come funzione | PHP 5.4 |
| `: void` | La funzione non restituisce alcun valore | PHP 7.1 |
| `: never` | La funzione non termina mai normalmente (lancia un'eccezione o esce) | PHP 8.1 |

Un valore del tipo sbagliato produce un `TypeError`:

```php
<?php
function sbagliata(): int
{
    return '5abc';
}
sbagliata(); // TypeError: sbagliata(): Return value must be of type int, string returned
```

### Modalità coercitiva e modalità stretta

Senza altre indicazioni PHP lavora in **modalità coercitiva**: se possibile
converte l'argomento nel tipo dichiarato. Una funzione con parametro `int`
chiamata con `'5'` riceve `5`.

La dichiarazione `declare(strict_types=1);`, che deve essere la **prima
istruzione** del file, attiva la **modalità stretta**: gli argomenti scalari
devono avere esattamente il tipo dichiarato. L'unica conversione ammessa è da
`int` a `float`.

```php
<?php
declare(strict_types=1);

function lunghezza(string $t): int
{
    return strlen($t);
}
function meta(float $x): float
{
    return $x / 2;
}

var_dump(meta(5));  // float(2.5): int → float è ammesso
lunghezza(123);     // TypeError: Argument #1 ($t) must be of type string, int given
```

Due precisazioni importanti:

- `strict_types` vale per le chiamate **scritte in quel file**, non per tutto
  il programma né per le funzioni definite in quel file e chiamate altrove;
- i dati di `$_POST` sono stringhe anche con `strict_types`: per ottenere un
  intero da un campo del form serve un controllo esplicito, per esempio
  `filter_var($v, FILTER_VALIDATE_INT)`.

Gli esempi del corso usano sempre `declare(strict_types=1);`.

## 5. Restituire valori

### Ritorno anticipato

`return` termina subito la funzione. Si può usare per scartare i casi
particolari all'inizio (*guard clause*) e lasciare in fondo il caso normale,
evitando `if` annidati.

```php
<?php
function erroreCap(string $cap): ?string
{
    if ($cap === '') {
        return 'Il CAP è obbligatorio.';
    }
    if (strlen($cap) !== 5 || !ctype_digit($cap)) {
        return 'Il CAP è formato da 5 cifre.';
    }
    return null;
}
```

Una funzione senza `return`, o con un `return;` senza valore, restituisce
`null`. Dichiarare il tipo di ritorno evita di dimenticarlo: una funzione
`: string` che arriva in fondo senza `return` produce un `TypeError`.

### Restituire più valori

Una funzione restituisce un solo valore, ma quel valore può essere un array.
La **destrutturazione** assegna gli elementi a più variabili.

```php
<?php
function validaQuantita(string $testo): array
{
    $valore = filter_var($testo, FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 0, 'max_range' => 10]]);
    return $valore === false
        ? ['valido' => false, 'valore' => null]
        : ['valido' => true, 'valore' => $valore];
}

['valido' => $ok, 'valore' => $quantita] = validaQuantita('0');
var_dump($ok, $quantita); // bool(true) int(0)

[$primo, , $terzo] = [1, 2, 3]; // destrutturazione posizionale: salta il secondo
```

La forma posizionale `[$a, $b] = ...` equivale alla vecchia `list($a, $b) = ...`.
Con le chiavi l'ordine non conta. Gli esempi del capitolo 06 usano questo schema:
`validaRegistrazione()` restituisce `['errori' => ..., 'dati' => ...]`.

### Convenzioni per i risultati

| Tipo di funzione | Restituisce | Esempio |
|---|---|---|
| Controllo con messaggio | `?string`: messaggio oppure `null` | `erroreEmail('ada@')` |
| Controllo sì/no | `bool` | `nicknameDiverso($nick, $nome, $cognome)` |
| Conversione | Il valore convertito oppure `null` | `interoInIntervallo('7', 0, 10)` → `7` |
| Elenco di problemi | `array`, vuoto se tutto va bene | `requisitiPasswordMancanti('abc')` |

Restituire `null` per «nessun valore valido» è più chiaro che restituire
`false`, che si confonde facilmente con `0` o con `''` nei confronti non
stretti.

## 6. Passaggio per valore e per riferimento

Per impostazione predefinita PHP passa **una copia** del valore: la funzione
può modificare il parametro senza cambiare la variabile del chiamante. Vale
anche per gli array.

```php
<?php
function aggiungiCopia(array $lista): void
{
    $lista[] = 99; // modifica solo la copia locale
}
$numeri = [1, 2];
aggiungiCopia($numeri);
var_dump(count($numeri)); // int(2)
```

Con `&` **nella dichiarazione** il parametro diventa un **riferimento** alla
variabile originale.

```php
<?php
function aggiungi(array &$lista, int $valore): void
{
    $lista[] = $valore;
}
aggiungi($numeri, 3);
var_dump($numeri); // [1, 2, 3]
```

La chiamata **non** usa `&`: scrivere `aggiungi(&$numeri, 3)` era permesso
nelle versioni molto vecchie e oggi produce un errore di sintassi.

Molte funzioni predefinite usano parametri per riferimento: `sort($array)`
ordina l'array passato, `preg_match($pattern, $testo, $gruppi)` scrive i
gruppi catturati in `$gruppi`, `str_replace(..., $conteggio)` scrive il
numero di sostituzioni. Nelle tue funzioni preferisci invece **restituire**
il risultato: il flusso dei dati è più evidente e la funzione è più facile
da provare.

## 7. Visibilità delle variabili (scope)

### Variabili locali

Le variabili create dentro una funzione sono **locali**: esistono solo
durante la chiamata. Le variabili del programma principale non sono visibili
dentro la funzione.

```php
<?php
$limite = 50;
function lunghezzaOk(string $t): bool
{
    return mb_strlen($t) <= $limite; // Warning: Undefined variable $limite
}
```

Le soluzioni corrette, in ordine di preferenza:

1. passare il valore come **parametro**: `function lunghezzaOk(string $t, int $limite)`;
2. usare una **costante**, visibile ovunque: `const NOME_MAX = 50;`;
3. usare `global $limite;` dentro la funzione, che però lega la funzione al
   resto del programma e rende difficile capire da dove arrivano i dati.

### Superglobali

Le **superglobali** (`$_POST`, `$_GET`, `$_SERVER`, `$_SESSION`…) sono
visibili ovunque. Anche in questo caso è meglio passare i dati come
parametro: `validaRegistrazione($_POST, $oggi)` si può provare con un array
qualsiasi, senza simulare una richiesta HTTP.

### Variabili statiche

Una variabile `static` è locale ma **conserva il suo valore** fra una
chiamata e l'altra della stessa funzione.

```php
<?php
function prossimoNumero(): int
{
    static $contatore = 0; // inizializzata solo alla prima chiamata
    return ++$contatore;
}
prossimoNumero();
prossimoNumero();
echo prossimoNumero(); // 3
```

Le variabili statiche servono per contatori o per conservare un risultato
costoso già calcolato. Usale con parsimonia: una funzione con memoria dà
risultati diversi a parità di argomenti.

## 8. Funzioni come valori

In PHP una funzione può essere un **valore**: si può assegnare a una
variabile, passare come argomento a un'altra funzione (*callback*) o
restituire.

### Callback con funzioni predefinite

```php
<?php
$campi = ['nome' => ' Ada ', 'citta' => ' Roma'];
$puliti = array_map('trim', $campi);   // il nome della funzione come stringa
// ['nome' => 'Ada', 'citta' => 'Roma']

$lunghezza = strlen(...);              // first-class callable, PHP 8.1
echo $lunghezza('abc');                // 3
```

### Funzioni anonime e closure

Una **funzione anonima** non ha nome e si assegna a una variabile. Per usare
variabili esterne le importa con `use`, diventando una **closure**. Il
valore viene copiato **nel momento in cui la closure è creata**.

```php
<?php
$moltiplicatore = 3;
$per = function (int $x) use ($moltiplicatore): int {
    return $x * $moltiplicatore;
};
$moltiplicatore = 10;
echo $per(2); // 6: la closure ha copiato il valore 3

$totale = 0;
$accumula = function (int $x) use (&$totale): void {
    $totale += $x; // con & la closure modifica la variabile esterna
};
$accumula(5);
$accumula(7);
echo $totale; // 12
```

### Arrow function (PHP 7.4)

Una **arrow function** (`fn`) contiene una sola espressione, il cui valore
viene restituito. Legge automaticamente le variabili esterne, per valore,
senza bisogno di `use`.

```php
<?php
$minimo = 3;
$corti = array_filter(['Ada', 'Al', 'Bruno'], fn (string $n): bool => mb_strlen($n) < $minimo);
// [1 => 'Al']

$nomi = ['Zoe', 'ada', 'Bruno'];
usort($nomi, fn (string $a, string $b): int => strcasecmp($a, $b));
// ['ada', 'Bruno', 'Zoe']
```

### Un'applicazione: una tabella di regole

Le closure permettono di descrivere le regole di un form come **dati**: un
array che associa a ogni campo la funzione che lo controlla.

```php
<?php
declare(strict_types=1);

$regole = [
    'nome' => fn (string $v): ?string => $v === '' ? 'Il nome è obbligatorio.' : null,
    'cap'  => fn (string $v): ?string => preg_match('/^[0-9]{5}\z/', $v) === 1 ? null : 'CAP di 5 cifre.',
    'eta'  => fn (string $v): ?string => filter_var($v, FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 14, 'max_range' => 100]]) === false ? 'Età fra 14 e 100.' : null,
];

$ricevuti = ['nome' => 'Ada', 'cap' => '2012', 'eta' => '16'];
$errori = [];
foreach ($regole as $campo => $controlla) {
    $errore = $controlla(trim($ricevuti[$campo] ?? ''));
    if ($errore !== null) {
        $errori[$campo] = $errore;
    }
}
var_dump($errori); // ['cap' => 'CAP di 5 cifre.']
```

Aggiungere un campo significa aggiungere una riga all'array, senza toccare il
ciclo che applica le regole.

## 9. Ricorsione

Una funzione **ricorsiva** chiama sé stessa su un problema più piccolo e si
ferma in un **caso base**. Senza un caso base raggiungibile le chiamate non
terminano finché PHP esaurisce la memoria.

```php
<?php
function fattoriale(int $n): int
{
    if ($n < 0) {
        throw new InvalidArgumentException('Serve un intero non negativo.');
    }
    return $n <= 1 ? 1 : $n * fattoriale($n - 1); // caso base: 0 e 1
}

// Profondità di un array annidato, per esempio i dati di un form con campi[]
function profondita(array $dati): int
{
    $massima = 0;
    foreach ($dati as $valore) {
        if (is_array($valore)) {
            $massima = max($massima, profondita($valore));
        }
    }
    return $massima + 1;
}
echo profondita([1, [2, [3]], 4]); // 3
```

La ricorsione è naturale per strutture annidate (alberi, cartelle, array di
array). Per un semplice conteggio un ciclo è più chiaro ed efficiente.

## 10. Funzioni predefinite, costrutti ed estensioni

- Alcune parole che sembrano funzioni sono **costrutti del linguaggio**:
  `echo`, `print`, `isset`, `empty`, `unset`, `include`, `require`, `exit`.
  Non si possono usare come callback e le parentesi sono facoltative per
  `echo`, `include` e `require`.
- Molte funzioni appartengono a **estensioni** che possono mancare: `mb_*`
  (mbstring), `mysqli_*`, `pdo_*`. `function_exists('mb_strlen')` ed
  `extension_loaded('mbstring')` permettono di verificarlo.
- Il manuale indica per ogni funzione la versione minima: `str_contains` è
  disponibile da PHP 8.0, `mb_str_pad` da PHP 8.3.

## 11. Librerie di funzioni

Le funzioni di validazione si raccolgono in un file che **non produce
output**, per esempio `validazione.php`, e si includono nelle pagine che le
usano.

```php
<?php
declare(strict_types=1);

require_once __DIR__ . '/validazione.php';

$errore = erroreEmail(trim($_POST['email'] ?? ''));
```

| Istruzione | Se il file manca | Se il file è già stato incluso |
|---|---|---|
| `include 'file.php'` | Warning, lo script continua | Lo include di nuovo |
| `require 'file.php'` | Errore fatale, lo script si ferma | Lo include di nuovo |
| `include_once`, `require_once` | Come sopra | Non lo include una seconda volta |

Per una libreria di funzioni usa **`require_once`**: senza la libreria la
pagina non può funzionare, e una seconda inclusione causerebbe `Cannot
redeclare`. `__DIR__` è la cartella del file corrente e rende il percorso
indipendente dalla directory da cui PHP è stato avviato.

Un file di sola libreria:

- inizia con `<?php` e `declare(strict_types=1);`;
- contiene solo definizioni di funzioni e costanti, nessun `echo`;
- **non** termina con `?>`: uno spazio o un a capo dopo il tag di chiusura
  verrebbe inviato al browser e impedirebbe a PHP di inviare header (errore
  *headers already sent*).

Nel capitolo 13 i namespace e l'autoloading di Composer sostituiranno le
inclusioni manuali.

## 12. Documentare e verificare una funzione

### Commenti PHPDoc

Un blocco `/** ... */` prima della funzione la descrive. Gli editor lo
mostrano quando si scrive la chiamata.

```php
<?php
/**
 * Elenca i requisiti che la password non rispetta.
 *
 * @param string $password Testo digitato, senza trim.
 * @param int    $minimo   Lunghezza minima in caratteri.
 * @return list<string>    Requisiti mancanti; vuoto se la password è valida.
 */
function requisitiPasswordMancanti(string $password, int $minimo = 8): array
{
    // ...
    return [];
}
```

### Una tabella di casi di prova

Una funzione che riceve dati e restituisce un risultato, senza stampare né
leggere superglobali, si verifica con una tabella: input, risultato atteso,
risultato ottenuto.

```php
<?php
declare(strict_types=1);
require_once __DIR__ . '/validazione.php';

$casi = [
    // [descrizione, risultato ottenuto, risultato atteso]
    ["erroreCap('20121')", erroreCap('20121'), null],
    ["erroreCap('2012')", erroreCap('2012') !== null, true],
    ["erroreCap('')", erroreCap('') !== null, true],
];

foreach ($casi as [$descrizione, $ottenuto, $atteso]) {
    echo ($ottenuto === $atteso ? 'OK ' : 'KO ') . $descrizione . PHP_EOL;
}
```

Scrivi il risultato atteso **prima** di eseguire. Quando correggi una
funzione, riesegui tutti i casi: un caso che passava e ora fallisce segnala
che la correzione ha rotto qualcos'altro. Nel capitolo 23 lo stesso
procedimento verrà automatizzato con PHPUnit.

> [!TIP]
> **Best practice**
> Una funzione fa una cosa sola, ha un nome che lo dice, dichiara i tipi,
> riceve i dati come parametri e **restituisce** il risultato senza
> stamparlo. Le funzioni di validazione non leggono `$_POST` e non scrivono
> HTML: le pagine le chiamano e decidono che cosa mostrare.

> [!NOTE]
> **Tip & Trick**
> `var_dump(function_exists('nomeFunzione'))` dice se una funzione è
> definita in quel punto. Nei messaggi di `TypeError` e `ArgumentCountError`
> PHP indica file e riga della chiamata sbagliata: partono da lì le
> correzioni.

> [!WARNING]
> **Errori comuni**
>
> - `Fatal error: Cannot redeclare ...`: la stessa libreria è stata inclusa
>   due volte con `require` o `include`. Usa `require_once`.
> - `Warning: Undefined variable` dentro una funzione: la variabile è del
>   programma principale. Passala come parametro.
> - La funzione restituisce `NULL` invece del risultato: manca `return`,
>   oppure il risultato viene stampato con `echo` invece di essere restituito.
> - `ArgumentCountError: Too few arguments`: manca un argomento obbligatorio.
> - `TypeError` con `strict_types`: l'argomento ha il tipo sbagliato;
>   valida e converti il dato **prima** della chiamata.
> - `headers already sent by (output started at validazione.php:40)`: la
>   libreria stampa qualcosa, spesso uno spazio dopo `?>`. Togli il tag di
>   chiusura.

## Prova tu

1. Prevedi l'output, poi verifica:
   ```php
   function f(int $n = 2): int { return $n * 10; }
   echo f() + f(3) + f(n: 1);
   ```
   *(Atteso: `60`.)*
2. Scrivi `erroreProvincia(string $sigla): ?string`, che restituisce `null`
   per `MI` e un messaggio per `mi`, `MIL` e `''`. Prepara la tabella dei
   quattro casi prima di scrivere il codice.
3. Riscrivi `$per` del paragrafo 8 come arrow function e spiega perché
   `$moltiplicatore = 10` dopo la definizione non cambia il risultato.
4. Aggiungi alla tabella di regole del paragrafo 8 una regola per `email` e
   verifica che `['email' => 'ada@']` produca un solo errore.

## Sintesi

- Una funzione riceve parametri, restituisce un valore e dovrebbe evitare
  effetti collaterali come stampare o leggere superglobali.
- I tipi dichiarati e `declare(strict_types=1)` trasformano errori silenziosi
  in `TypeError` immediati; `strict_types` vale per il file in cui è scritto.
- Parametri opzionali vanno dopo quelli obbligatori; gli argomenti nominati
  (PHP 8.0) rendono le chiamate leggibili.
- Per restituire più valori si usa un array e la destrutturazione.
- Gli argomenti passano per valore; `&` nella dichiarazione crea un
  riferimento, mai nella chiamata.
- Le variabili esterne non sono visibili in una funzione: si passano come
  parametri. Closure con `use` e arrow function le catturano per valore.
- Le librerie si includono con `require_once __DIR__ . '/file.php'` e non
  producono output.

## Esempio ed esercizio

- [Esempio 04 — Libreria di funzioni di validazione](esempi/04-libreria_di_funzioni_di_validazione.md)
- [Esercizio guidato 04 — Scrivere e provare i validatori](esercizi/04-scrivere_e_provare_i_validatori.md)

## Riferimenti

- [Manuale PHP: funzioni definite dall'utente](https://www.php.net/manual/it/functions.user-defined.php)
- [Manuale PHP: argomenti delle funzioni](https://www.php.net/manual/it/functions.arguments.php)
- [Manuale PHP: dichiarazioni di tipo](https://www.php.net/manual/it/language.types.declarations.php)
- [Manuale PHP: scope delle variabili](https://www.php.net/manual/it/language.variables.scope.php)
- [Manuale PHP: funzioni anonime](https://www.php.net/manual/it/functions.anonymous.php) e [arrow function](https://www.php.net/manual/it/functions.arrow.php)
- [Manuale PHP: require_once](https://www.php.net/manual/it/function.require-once.php)

---

[Guida precedente](02-le_espressioni_regolari_in_php.md) · [Indice del capitolo](README.md) · [Guida successiva](04-separare_php_e_html.md)
