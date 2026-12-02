# Variabili e tipi di dati

Impariamo a inizializzare i dati, riconoscerne i tipi e prevedere gli effetti di assegnazioni e conversioni. Il percorso comprende sintassi fondamentale, costanti, array, oggetti e scope.

## Argomenti ed esempi

| Argomento | Sorgente esempio |
|---|---|
| [Sintassi fondamentale di PHP](#sintassi-fondamentale-di-php) | [PHP](../../www/03-sintassi-e-costrutti-di-base/esempi/01_Variabili_TipiDati/00_Sintassi_Fondamentale.php) |
| [Dichiarazione di variabili e costanti](#dichiarazione-di-variabili-e-costanti) | [PHP](../../www/03-sintassi-e-costrutti-di-base/esempi/01_Variabili_TipiDati/01_Dichiarazione_Variabili.php) |
| [Tipi scalari e null](#tipi-scalari-e-null) | [PHP](../../www/03-sintassi-e-costrutti-di-base/esempi/01_Variabili_TipiDati/02_Tipi_Scalari_e_Null.php) |
| [Array, oggetti e altri tipi](#array-oggetti-e-altri-tipi) | [PHP](../../www/03-sintassi-e-costrutti-di-base/esempi/01_Variabili_TipiDati/03_Tipi_Complessi.php) |
| [Conversione e validazione dei tipi](#conversione-e-validazione-dei-tipi) · [Type hinting](#type-hinting) | [PHP](../../www/03-sintassi-e-costrutti-di-base/esempi/01_Variabili_TipiDati/04_Conversione_Tipi.php) |
| [Scope e visibilità delle variabili](#scope-e-visibilità-delle-variabili) | [PHP](../../www/03-sintassi-e-costrutti-di-base/esempi/01_Variabili_TipiDati/05_Scope_e_Visibilita.php) |
| [Variabili superglobali](#variabili-superglobali) | [Laboratorio PHP](../../www/03-sintassi-e-costrutti-di-base/esempi/01_Variabili_TipiDati/06_Superglobali.php) |
| [Novità delle versioni recenti di PHP](#novità-delle-versioni-recenti-di-php) | Riepilogo e un esempio nella guida |

I link PHP aprono i sorgenti nel repository. Per eseguirli nel browser apri
`/03-sintassi-e-costrutti-di-base/` dal server del corso e scegli il titolo indicato.

## Esecuzione dal terminale

Dalla cartella principale del progetto, per esempio:

```bash
php www/03-sintassi-e-costrutti-di-base/esempi/01_Variabili_TipiDati/00_Sintassi_Fondamentale.php
```

Prima prevedi l'output, poi esegui e confronta. Le funzioni introdotte negli
esempi servono a illustrare scope e callback; avranno un capitolo dedicato.

## Esercizi

[Consegne e casi di verifica](esercizi/01-variabili_tipi_dati.md). Modifica copie personali degli
esempi e controlla anche valori limite, dati vuoti e tipi diversi.

## Sintassi fondamentale di PHP

Uno script PHP inizia con `<?php`. Le istruzioni terminano normalmente con `;`;
le parentesi graffe `{}` delimitano blocchi di istruzioni. I commenti si possono
scrivere con `//`, `#` oppure `/* ... */`.

Nei file che contengono soltanto codice PHP omettiamo il tag di chiusura `?>`.
In un documento misto, PHP elabora i blocchi delimitati dai tag e lascia passare
l'HTML esterno. La forma `<?= $valore ?>` equivale a stampare quel valore.

### Output e tipi

`echo` invia testo all'output; `var_dump()` mostra anche il tipo dei dati.
`PHP_EOL` separa righe di testo: in una pagina HTML i ritorni a capo non producono
automaticamente interruzioni visive. Il catalogo degli esempi usa un blocco
`<pre>` per conservarli.

Quando inserisci dati esterni nel testo HTML devi codificarli per quel contesto,
per esempio con `htmlspecialchars()`. Stampare una variabile non la rende
automaticamente un testo sicuro per ogni possibile contesto della pagina.

### Come eseguire e controllare un file

Usa `php percorso/file.php` per eseguirlo da terminale e `php -l percorso/file.php`
per controllarne la sintassi. Per il browser serve un server che esegua PHP:
aprire il sorgente con `file://` non avvia l'interprete.

Gli esempi iniziano con `declare(strict_types=1)`: approfondiremo la sua
relazione con i parametri delle funzioni nella sezione
[Conversione e validazione dei tipi](#conversione-e-validazione-dei-tipi).

Riferimenti: [Sintassi di base](https://www.php.net/manual/en/language.basic-syntax.php).

### Esempio completo

```php
<?php
declare(strict_types=1);

// Un commento su una riga.
$linguaggio = 'PHP';

/* Un commento
   su più righe. */
echo "Ciao, $linguaggio!", PHP_EOL;
echo '2 + 3 = ', 2 + 3, PHP_EOL;
```

Output atteso:

```text
Ciao, PHP!
2 + 3 = 5
```

[Sorgente eseguibile](../../www/03-sintassi-e-costrutti-di-base/esempi/01_Variabili_TipiDati/00_Sintassi_Fondamentale.php). Nel catalogo web scegli **Variabili e tipi di dati → Sintassi fondamentale di PHP**.

### Prova tu

Aggiungi un commento con il tuo nome e una seconda istruzione echo. Togli temporaneamente un punto e virgola, controlla il file con php -l e poi correggilo.

## Dichiarazione di variabili e costanti

Una variabile PHP si scrive con `$` seguito dal nome. L'assegnazione iniziale
crea la variabile e le associa un valore: non servono `let`, `var` o `const`
come dichiarazioni di variabili locali. I nomi distinguono maiuscole e minuscole;
nel corso usiamo nomi descrittivi con lettere ASCII, numeri e underscore,
senza iniziare con una cifra.

### Assegnazione e tipo

`=` assegna un valore; non verifica l'uguaglianza. Una variabile ordinaria può
contenere valori di tipi diversi in momenti successivi. Inizializzala prima
di leggerla: una lettura diretta di una variabile inesistente produce un warning.

Per osservare i dati usa `echo` per il testo, `var_dump()` per tipo e valore,
oppure `get_debug_type()` per il nome del tipo. `PHP_EOL` produce una nuova riga
adatta all'ambiente console.

### Costanti

Una costante definita con `const` non ha `$` e conserva il proprio valore durante
l'esecuzione. Per convenzione i nomi sono maiuscoli. È utile per dati fissati
dal programma, come il numero massimo di tentativi. Le proprietà degli oggetti
e la loro visibilità verranno approfondite nel capitolo sulla programmazione a oggetti.

Riferimenti: [Variabili PHP](https://www.php.net/manual/en/language.variables.basics.php), [Costanti](https://www.php.net/manual/en/language.constants.php).

### Esempio completo

```php
<?php
declare(strict_types=1);

$nome = 'Ada';
$tentativi = 1;
$tentativi = $tentativi + 1;
const MAX_TENTATIVI = 3;

echo "Studente: $nome", PHP_EOL;
echo 'Tentativi: ', $tentativi, '/', MAX_TENTATIVI, PHP_EOL;

$dato = 42;
echo get_debug_type($dato), PHP_EOL;
$dato = 'quarantadue';
echo get_debug_type($dato), PHP_EOL;
```

Output atteso:

```text
Studente: Ada
Tentativi: 2/3
int
string
```

[Sorgente eseguibile](../../www/03-sintassi-e-costrutti-di-base/esempi/01_Variabili_TipiDati/01_Dichiarazione_Variabili.php). Nel catalogo web scegli **Variabili e tipi di dati → Dichiarazione di variabili e costanti**.

### Prova tu

Aggiungi una variabile per la classe e una costante per il nome del corso. Modifica solo i valori che devono poter cambiare.

## Tipi scalari e null

I quattro tipi scalari di base sono `int`, `float`, `string` e `bool`.
`null` rappresenta esplicitamente l'assenza di un valore.

| Tipo | Esempio | Osservazione |
|---|---|---|
| `int` | `18` | Numero intero; intervallo dipendente dalla piattaforma |
| `float` | `12.5` | Numero con parte frazionaria, generalmente approssimato |
| `string` | `'Ada'` | Sequenza di byte usata per rappresentare testo |
| `bool` | `true` | Valore logico `true` o `false` |
| `null` | `null` | Assenza esplicita di valore |

### Stringhe e numeri

Le virgolette doppie consentono l'interpolazione di variabili; quelle singole
mantengono il testo letterale, salvo gli escape previsti. La concatenazione
si scrive con `.`, mentre `+` esegue un'operazione numerica.

I `float` non rappresentano esattamente ogni frazione decimale: evita di
assumere che calcoli approssimati siano sempre uguali cifra per cifra.
`strlen()` misura byte, non necessariamente caratteri Unicode.

### Differenze rispetto a JavaScript

PHP distingue `int` e `float`; non ha il valore `undefined` di JavaScript.
Una variabile mai inizializzata e una variabile inizializzata a `null` non sono
la stessa situazione. Anche `Symbol` e la sintassi `123n` di BigInt non sono
tipi o letterali PHP equivalenti da copiare negli esempi.

Riferimenti: [Interi](https://www.php.net/manual/en/language.types.integer.php), [Float](https://www.php.net/manual/en/language.types.float.php), [Stringhe](https://www.php.net/manual/en/language.types.string.php).

### Esempio completo

```php
<?php
declare(strict_types=1);

$eta = 18;
$prezzo = 12.5;
$nome = 'Ada';
$iscritto = true;
$telefono = null;

foreach ([$eta, $prezzo, $nome, $iscritto, $telefono] as $valore) {
    echo get_debug_type($valore), PHP_EOL;
}

echo "Ciao $nome", PHP_EOL;
echo 'Ciao $nome', PHP_EOL;
var_dump($telefono === null);
```

Output atteso:

```text
int
float
string
bool
null
Ciao Ada
Ciao $nome
bool(true)
```

[Sorgente eseguibile](../../www/03-sintassi-e-costrutti-di-base/esempi/01_Variabili_TipiDati/02_Tipi_Scalari_e_Null.php). Nel catalogo web scegli **Variabili e tipi di dati → Tipi scalari e null**.

### Prova tu

Crea un prezzo come float e come stringa. Osserva i tipi e confronta il testo prodotto con virgolette singole e doppie.

## Array, oggetti e altri tipi

Un array PHP è una mappa ordinata: può rappresentare una sequenza con chiavi
intere oppure associare nomi a valori. Non è una copia del modello Array di JavaScript.

```php
$voti = [7, 8, 9];
$studente = ['nome' => 'Ada', 'classe' => '3A'];
echo $voti[0];
echo $studente['nome'];
```

Si aggiunge un elemento con `$voti[] = 10`; `count($voti)` conta gli elementi.
Gli indici numerici possono avere interruzioni: dopo aver eliminato una chiave,
gli indici successivi non vengono automaticamente rinumerati.

### Copia di array e identità degli oggetti

Una normale assegnazione di un array permette di modificare la copia senza
cambiare l'originale, finché non introduci riferimenti espliciti. Gli oggetti
contenuti nell'array mantengono però la loro identità condivisa.

Due variabili assegnate allo stesso oggetto identificano lo stesso oggetto:
modificare una proprietà tramite una variabile è visibile tramite l'altra.
`clone` crea una copia superficiale; la copia profonda di strutture annidate
richiede ulteriori scelte.

PHP dispone anche di oggetti funzione come `Closure` e di risorse gestite da
alcune estensioni. Li approfondiremo con funzioni, classi e accesso ai file.

Riferimenti: [Array](https://www.php.net/manual/en/language.types.array.php), [Oggetti](https://www.php.net/manual/en/language.types.object.php).

### Esempio completo

```php
<?php
declare(strict_types=1);

$numeri = [3, 5, 7];
$copia = $numeri;
$copia[0] = 99;
echo 'Array originale: ', $numeri[0], PHP_EOL;
echo 'Array copiato: ', $copia[0], PHP_EOL;

$studente = ['nome' => 'Ada', 'voti' => [7, 8]];
echo $studente['nome'], ': ', count($studente['voti']), ' voti', PHP_EOL;

$persona = (object) ['nome' => 'Ada'];
$altraVariabile = $persona;
$altraVariabile->nome = 'Grace';
echo 'Oggetto condiviso: ', $persona->nome, PHP_EOL;

$personaCopiata = clone $persona;
$personaCopiata->nome = 'Linus';
echo 'Dopo clone: ', $persona->nome, '/', $personaCopiata->nome, PHP_EOL;
```

Output atteso:

```text
Array originale: 3
Array copiato: 99
Ada: 2 voti
Oggetto condiviso: Grace
Dopo clone: Grace/Linus
```

[Sorgente eseguibile](../../www/03-sintassi-e-costrutti-di-base/esempi/01_Variabili_TipiDati/03_Tipi_Complessi.php). Nel catalogo web scegli **Variabili e tipi di dati → Array, oggetti e altri tipi**.

### Prova tu

Crea un array di due prodotti con nome e quantità. Modifica la copia di una quantità e verifica quale struttura cambia.

## Conversione e validazione dei tipi

Una conversione esplicita si scrive con un cast, per esempio `(int)`, `(float)`,
`(string)` o `(bool)`. Alcune operazioni effettuano conversioni implicite, ma
non tutti i dati possono essere convertiti in modo utile.

### Convertire non significa validare

Il cast `(int) '12mele'` produce `12`: non dimostra che il testo rappresenti
un intero valido. Per verificare un intero testuale puoi usare
`filter_var($testo, FILTER_VALIDATE_INT)` e confrontare il risultato con `false`
tramite `===`. Il valore valido `0` non va confuso con un errore.

In PHP 8 un'operazione aritmetica con testo non numerico può generare un
`TypeError`: non usare `+` per concatenare stringhe.

### Type hinting

Il **type hinting** consiste nel dichiarare i tipi ammessi. Nella firma di
una funzione, scrivi il tipo del parametro prima del suo nome. Per indicare
il tipo del risultato, usa `: tipo` dopo la parentesi di chiusura. PHP controlla
gli argomenti all'ingresso della funzione e il valore di ritorno all'uscita.

```php
<?php
declare(strict_types=1);

function totale(int $quantita, float $prezzo): float
{
    return $quantita * $prezzo;
}

var_dump(totale(2, 4.0)); // float(8)
```

Qui `int $quantita` richiede un intero, `float $prezzo` accetta un prezzo con
decimali e `: float` stabilisce il tipo del risultato. Con `totale('2', 4.0)`
PHP genera un `TypeError` sul primo argomento perché `'2'` è una stringa.

| Dichiarazione | Che cosa ammette |
|---|---|
| `int $quantita` | Un intero, compresi zero e valori negativi. |
| `?string $nome` | Una stringa oppure `null`. Con `= null` puoi anche omettere il parametro. |
| `int\|string $codice` | Un intero oppure una stringa. Il simbolo `\|` indica un'unione di tipi. |
| `array $voti` | Qualsiasi array. Per richiedere voti interi controlla anche i singoli elementi. |

Puoi dichiarare il tipo anche sulle **proprietà di una classe**, per esempio
`public int $quantita = 0;`. PHP verifica il valore quando assegni la proprietà.
Una proprietà tipizzata senza valore iniziale va inizializzata prima di leggerla.
[Manuale PHP sulle proprietà](https://www.php.net/manual/en/language.oop5.properties.php)

### Tipizzazione dinamica e strict_types

Nella modalità predefinita PHP può convertire un valore scalare compatibile.
Per esempio, può convertire la stringa numerica `'2'` in `2` quando la funzione
richiede un `int`. `declare(strict_types=1)`, scritto all'inizio del file,
esclude quella conversione. Anche in modalità stretta, un `int` è accettato
dove è richiesto un `float`.

Per gli argomenti conta la modalità del file che **chiama** la funzione. Per
il valore restituito conta il file che **definisce** la funzione. Una variabile
ordinaria resta dinamica, quindi può ricevere prima `2` e poi `'due'`.
[Manuale PHP sulle dichiarazioni di tipo](https://www.php.net/manual/en/language.types.declarations.php#language.types.declarations.strict)

Il tipo esprime una parte del requisito. `int $quantita` ammette anche `-3`.
Se la quantità deve essere positiva, verifica separatamente che sia maggiore
di zero. Per un dato ricevuto da un form, usa la validazione descritta sopra
prima di passare il valore a una funzione tipizzata.

Per approfondire, vedi [Conversioni implicite](https://www.php.net/manual/en/language.types.type-juggling.php) e [filter_var](https://www.php.net/manual/en/function.filter-var.php).

### Esempio completo

```php
<?php
declare(strict_types=1);

$testo = '42';
$numero = (int) $testo;
echo $numero + 8, PHP_EOL;
echo 'Cast parziale: ', (int) '12mele', PHP_EOL;

$zero = filter_var('0', FILTER_VALIDATE_INT);
$errato = filter_var('12mele', FILTER_VALIDATE_INT);
var_dump($zero === 0, $errato === false);
var_dump((bool) '0', (bool) 'false');

$somma = static function (int $a, int $b): int {
    return $a + $b;
};

try {
    $somma('2', 3);
} catch (TypeError $errore) {
    echo 'Il parametro stringa non rispetta il tipo int.', PHP_EOL;
}
```

Output atteso:

```text
50
Cast parziale: 12
bool(true)
bool(true)
bool(false)
bool(true)
Il parametro stringa non rispetta il tipo int.
```

[Sorgente eseguibile](../../www/03-sintassi-e-costrutti-di-base/esempi/01_Variabili_TipiDati/04_Conversione_Tipi.php). Nel catalogo web scegli **Variabili e tipi di dati → Conversione e validazione dei tipi**.

### Prova tu

Prova i testi "0", "18", "diciotto" e "18anni". Confronta il cast con FILTER_VALIDATE_INT e tratta esplicitamente il risultato false.

Nell'esempio `totale()`, prova a passare `'2'` al posto di `2` e osserva
quale argomento viene segnalato. Poi ripristina la chiamata e fai restituire
alla funzione la stringa `'8'` per vedere come cambia il messaggio di errore.

## Scope e visibilità delle variabili

Lo scope stabilisce dove una variabile è disponibile. Una funzione ha il proprio
scope locale: una variabile esterna non diventa automaticamente una variabile
locale della funzione. Passare i dati come parametri rende questa dipendenza esplicita.

### Blocchi e funzioni

Un blocco `if` o `for` non crea uno scope di variabili come `let` in JavaScript.
Una variabile assegnata nel blocco resta nello scope circostante; se il ramo
non viene eseguito, quell'assegnazione non avviene.

Una closure può acquisire una variabile esterna con `use ($nome)`, per valore,
oppure con `use (&$nome)`, per riferimento. Le arrow function `fn` acquisiscono
automaticamente per valore le variabili esterne utilizzate.

### Nessun affidamento sull'hoisting di JavaScript

Inizializza le variabili prima di leggerle. Il modello di `var`, la temporal dead
zone di `let` e `const` e la cattura lessicale di JavaScript non si trasferiscono
automaticamente a PHP. `global` e `$GLOBALS` consentono accessi espliciti ai dati
globali, ma in questi esempi preferiamo parametri e acquisizioni visibili.

Ogni richiesta HTTP avvia una nuova esecuzione: una variabile ordinaria non
conserva automaticamente il proprio valore per la richiesta successiva.

Riferimenti: [Scope delle variabili](https://www.php.net/manual/en/language.variables.scope.php).

### Esempio completo

```php
<?php
declare(strict_types=1);

$nome = 'Ada';
if (true) {
    $messaggio = 'Variabile assegnata nel blocco';
}
echo $messaggio, PHP_EOL;

$controllaScope = static function (): bool {
    return isset($nome);
};
var_dump($controllaScope());

$saluta = static function (string $persona): string {
    return 'Ciao, ' . $persona;
};
echo $saluta($nome), PHP_EOL;

$prefisso = 'Benvenuta';
$salutoAcquisito = static function () use ($prefisso, $nome): string {
    return "$prefisso, $nome";
};
$prefisso = 'Salve';
echo $salutoAcquisito(), PHP_EOL;
```

Output atteso:

```text
Variabile assegnata nel blocco
bool(false)
Ciao, Ada
Benvenuta, Ada
```

[Sorgente eseguibile](../../www/03-sintassi-e-costrutti-di-base/esempi/01_Variabili_TipiDati/05_Scope_e_Visibilita.php). Nel catalogo web scegli **Variabili e tipi di dati → Scope e visibilità delle variabili**.

### Prova tu

Sposta una variabile tra il corpo principale e una funzione. Confronta il passaggio come parametro con una closure che usa use.

## Variabili superglobali

Le **superglobali** sono variabili predefinite da PHP, disponibili anche
all'interno delle funzioni senza scrivere `global`. Sono array associativi:
una chiave identifica un dato, per esempio `$_GET['nome']`.
La disponibilità delle singole chiavi dipende dalla richiesta e dall'ambiente;
usa `??` o `isset()` prima di leggere dati facoltativi.

In questa sezione introduciamo le superglobali usate per richieste, cookie,
file e ambiente. Gli esempi sono frammenti indipendenti da provare in una
pagina PHP; i comandi CLI non simulano automaticamente un browser.
Riferimento: [superglobali nel manuale PHP](https://www.php.net/manual/en/language.variables.superglobals.php).

| Variabile | Origine dei dati | Uso tipico |
|---|---|---|
| `$_GET` | Parametri della query string nell'URL | Ricerca, filtri e numero di pagina |
| `$_POST` | Campi di un form inviato con POST | Elaborazione di dati del form |
| `$_REQUEST` | Dati combinati secondo la configurazione PHP | Conoscere il risultato dell'unione delle fonti abilitate |
| `$_SERVER` | Server e richiesta corrente | Metodo HTTP, percorso richiesto e header ricevuti |
| `$_COOKIE` | Cookie inviati dal browser | Lettura di una preferenza salvata nel browser |
| `$_FILES` | Informazioni sui file caricati tramite form | Nome, dimensione, errore e file temporaneo |
| `$_ENV` | Ambiente in cui è avviato PHP | Configurazione dell'applicazione |

### $_GET: i parametri nell'URL

Con `pagina.php?nome=Ada&pagina=2`, PHP rende disponibili `$_GET['nome']`
e `$_GET['pagina']`. I valori sono normalmente stringhe: `'2'` non è ancora
un intero validato. Anche una richiesta POST può avere una query string e
quindi popolare `$_GET`.

```php
$nome = $_GET['nome'] ?? 'Ospite';
if (!is_string($nome) || trim($nome) === '') {
    $nome = 'Ospite';
}
echo 'Ciao, ' . htmlspecialchars($nome, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
```

Con `?nome=Ada` compare `Ciao, Ada`; senza parametro compare `Ciao, Ospite`.
Con `?nome[]=Ada` il dato è un array: il controllo del tipo evita di passarlo
come stringa alla funzione di output. La query string è visibile nell'URL;
non usarla per inviare una password.
Riferimento: [$_GET](https://www.php.net/manual/en/reserved.variables.get.php).

### $_POST: i campi di un form

L'attributo `name` del campo diventa la chiave nell'array. Questo form invia
`$_POST['nome']` alla stessa pagina:

```html
<form method="post">
    <label>Nome: <input type="text" name="nome"></label>
    <button type="submit">Invia</button>
</form>
```

Nella parte PHP della pagina, prima dell'HTML, puoi preparare la risposta:

```php
$messaggio = 'Invia il form';
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $nome = $_POST['nome'] ?? '';
    $messaggio = is_string($nome) && trim($nome) !== ''
        ? 'Ciao, ' . trim($nome)
        : 'Inserisci un nome valido';
}
```

Mostra poi `$messaggio` nell'HTML con `htmlspecialchars()`. POST trasporta i
campi nel corpo della richiesta: non li cifra; per la protezione del trasporto
serve HTTPS. Un campo disabilitato o una checkbox non selezionata può mancare:
`isset()` non è una verifica generale dell'invio del form.

`$_POST` viene popolato con i form `application/x-www-form-urlencoded` o
`multipart/form-data`. Un corpo JSON richiede invece la lettura di
`php://input` e la decodifica JSON, che approfondiremo nel capitolo sulle API.
Riferimento: [$_POST](https://www.php.net/manual/en/reserved.variables.post.php).

### $_REQUEST: una combinazione configurabile

`$_REQUEST` può riunire parametri GET, POST e cookie. Le fonti incluse e la
precedenza delle chiavi duplicate dipendono da `request_order` e, quando
applicabile, `variables_order` nel `php.ini`.

```php
$nome = $_REQUEST['nome'] ?? 'Ospite';
```

Se l'URL contiene `nome=Ada` e il form invia `nome=Grace`, non presumere un
risultato universale. Con `request_order=GP` prevale il valore POST `Grace`;
con `PG` prevale quello GET `Ada`. I cookie possono essere esclusi dalla
configurazione. `$_REQUEST` non contiene automaticamente gli array `$_SERVER`
o `$_FILES` e non si aggiorna automaticamente se modifichi `$_GET` nel codice.
Per elaborare un form usa `$_POST` e per un filtro nell'URL usa `$_GET`, così
l'origine del dato resta esplicita.
Riferimenti: [$_REQUEST](https://www.php.net/manual/en/reserved.variables.request.php)
e [request_order](https://www.php.net/manual/en/ini.core.php#ini.request-order).

### $_SERVER: informazioni sulla richiesta e sull'esecuzione

Le chiavi utili per iniziare sono:

| Chiave | Significato | Esempio |
|---|---|---|
| `REQUEST_METHOD` | Metodo della richiesta HTTP | `GET` o `POST` |
| `REQUEST_URI` | Percorso richiesto, con eventuale query string | `/pagina.php?nome=Ada` |
| `SCRIPT_NAME` | Percorso dello script nell'URL | `/pagina.php` |
| `HTTP_USER_AGENT` | Identificativo dichiarato dal client | Testo dipendente dal browser |

```php
$metodo = $_SERVER['REQUEST_METHOD'] ?? 'CLI';
echo htmlspecialchars($metodo, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
```

Le chiavi possono differire tra server web e CLI. Inoltre i valori ricavati
da header, come `HTTP_USER_AGENT` o `HTTP_HOST`, possono essere scelti dal
client: non usarli come prova dell'identità dell'utente né stamparli senza
codifica HTML. Evita di mostrare l'intero array, che può contenere percorsi
e dettagli riservati dell'ambiente.
Riferimento: [$_SERVER](https://www.php.net/manual/en/reserved.variables.server.php).

### $_COOKIE: dati ricevuti dal browser

Un cookie è un piccolo dato che il server chiede al browser di conservare e
reinviare nelle richieste successive compatibili con le sue opzioni. Per
inviarlo si usa `setcookie()` **prima di qualsiasi output**, anche prima
che inizi il documento HTML:

```php
setcookie('corso_tema', 'chiaro', [
    'path' => '/',
    'httponly' => true,
    'samesite' => 'Lax',
]);
$tema = $_COOKIE['corso_tema'] ?? 'non ancora ricevuto';
```

`setcookie()` prepara un header della risposta; `$_COOKIE` contiene invece i
cookie della richiesta corrente. La prima visita può quindi mostrare
`non ancora ricevuto`; ricaricando, il browser invia il cookie e il valore
può diventare `chiaro`. Per una pubblicazione HTTPS si aggiunge l'opzione
`secure` appropriata all'ambiente.

Il browser può rifiutare i cookie e il client può modificarne i valori:
verifica tipo e valori ammessi prima di usare una preferenza. Assegnare un
valore a `$_COOKIE` nel codice non invia un cookie al browser.
Riferimenti: [$_COOKIE](https://www.php.net/manual/en/reserved.variables.cookies.php)
e [setcookie](https://www.php.net/manual/en/function.setcookie.php).

### $_FILES: file inviati con un form

Per caricare un file servono POST, `enctype="multipart/form-data"` e un campo
`type="file"` con un nome:

```html
<form method="post" enctype="multipart/form-data">
    <label>Documento: <input type="file" name="documento"></label>
    <button type="submit">Invia file</button>
</form>
```

Per un singolo file, PHP prepara una struttura come questa:

```text
$_FILES['documento']['name']     nome dichiarato dal client
$_FILES['documento']['type']     tipo MIME dichiarato dal client
$_FILES['documento']['size']     dimensione in byte
$_FILES['documento']['tmp_name'] percorso del file temporaneo sul server
$_FILES['documento']['error']    codice dell'esito del caricamento
```

Controlla prima `error`: `UPLOAD_ERR_OK` indica un caricamento riuscito;
`UPLOAD_ERR_NO_FILE` indica che non è stato scelto un file. Il nome e il tipo
MIME dichiarati dal client non bastano a stabilire che il contenuto sia valido.
I limiti `upload_max_filesize` e `post_max_size` possono impedire il caricamento.

Nel laboratorio osserviamo soltanto i metadati: il file non viene salvato in
modo permanente. Il capitolo sugli upload introdurrà controlli sul contenuto,
nomi gestiti dall'applicazione e `move_uploaded_file()`.
Riferimento: [caricamenti tramite POST](https://www.php.net/manual/en/features.file-upload.post-method.php).

### $_ENV: configurazione dell'ambiente

`$_ENV` espone variabili dell'ambiente del processo PHP, per esempio
`APP_ENV=sviluppo`. Non provengono direttamente dai campi del form.
L'array può essere vuoto se `variables_order` non include `E`; `getenv()`
permette di interrogare una variabile disponibile nell'ambiente del processo.

```php
$ambiente = $_ENV['APP_ENV'] ?? getenv('APP_ENV');
if (!is_string($ambiente)) {
    $ambiente = 'non configurato';
}
echo htmlspecialchars($ambiente, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
```

`getenv()` restituisce `false` quando la variabile manca: il controllo del tipo
completa il caso che `??` da solo non gestisce. PHP non carica automaticamente
un file `.env`: occorre predisporre l'ambiente o uno strumento dedicato.
Non mostrare in una pagina l'intero ambiente, che può contenere credenziali.
Riferimenti: [$_ENV](https://www.php.net/manual/en/reserved.variables.environment.php)
e [variables_order](https://www.php.net/manual/en/ini.core.php#ini.variables-order).

### Laboratorio: osservare le superglobali

[Sorgente completo](../../www/03-sintassi-e-costrutti-di-base/esempi/01_Variabili_TipiDati/06_Superglobali.php).
Con il server del corso attivo, visita:

```text
http://localhost:8000/03-sintassi-e-costrutti-di-base/esempi/01_Variabili_TipiDati/06_Superglobali.php?nome=Ada
```

In Codespaces mantieni il percorso e usa l'indirizzo della porta 8000 inoltrata.
Su Web4Student anteponi il prefisso del tuo sito personale.

1. Osserva `Ada` in GET e il metodo `GET` in SERVER.
2. Invia `Grace` dal form POST: confronta i valori GET, POST e REQUEST.
3. Ricarica e osserva se il browser reinvia il cookie `corso_tema`.
4. Invia un piccolo file di testo e controlla nome e dimensione; ripeti senza file.
5. Prova `?nome[]=Ada`: la pagina deve segnalare il tipo inatteso senza warning.
6. Controlla se `APP_ENV` è configurato, senza presumere che tutti gli ambienti
   abbiano gli stessi valori.

Per provare una variabile d'ambiente da Bash, ferma prima l'eventuale server
locale e avviane uno dalla radice del repository con:

```bash
APP_ENV=sviluppo php -S 127.0.0.1:8000 -t www
```

### Prova tu

Realizza un form che legga `nome` da POST e mostri un saluto. Verifica prima
il metodo con `$_SERVER`, poi presenza, tipo e contenuto del campo; applica
`htmlspecialchars()` nell'output. Prova campo mancante, `''`, `'0'` e un array.

## Novità delle versioni recenti di PHP

Il corso usa **PHP 8.3**. Le variabili ordinarie restano dinamiche, quindi `$dato`
può contenere prima un numero e poi una stringa. Le novità riguardano soprattutto
il modo di dichiarare i tipi nelle funzioni e nelle classi.
[Manuale PHP sulle dichiarazioni di tipo](https://www.php.net/manual/en/language.types.declarations.php)

| Versione | Che cosa cambia |
|---|---|
| 8.0 | Un parametro `int\|string` accetta un intero oppure una stringa. [Dichiarazioni di tipo](https://www.php.net/manual/en/language.types.declarations.php) |
| 8.1 | Puoi espandere un array associativo con `[...$opzioni]`, anche se le chiavi sono stringhe. [Novità PHP 8.1](https://www.php.net/manual/en/migration81.new-features.php) |
| 8.2 | Nelle stringhe usa `"{$nome}"` al posto di `"${nome}"`. Nelle classi ordinarie, dichiara le proprietà prima di assegnarle. [Deprecazioni PHP 8.2](https://www.php.net/manual/en/migration82.deprecated.php) |
| 8.3 | Una costante di classe può indicare il tipo, come `public const int MAX_TENTATIVI = 3;`. [Novità PHP 8.3](https://www.php.net/manual/en/migration83.new-features.php) |
| 8.4 | `string $nome = null` è deprecato. Scrivi `?string $nome = null` per indicare che il parametro accetta anche `null`. [Deprecazioni PHP 8.4](https://www.php.net/manual/en/migration84.deprecated.php) |
| 8.5 | Gli alias dei cast, come `(integer)` e `(boolean)`, sono deprecati. Usa `(int)` e `(bool)`. [Deprecazioni PHP 8.5](https://www.php.net/manual/en/migration85.deprecated.php) |
| 8.6 | Una proprietà `readonly` può avere un valore iniziale nella dichiarazione, come `public readonly int $limite = 20;`. [Novità PHP 8.6](https://www.php.net/manual/en/migration86.new-features.php) |

### Un esempio da provare

In questo esempio, compatibile con PHP 8.3, `?string` permette di passare una
stringa o `null`. Il valore predefinito `= null` permette anche di omettere il
parametro. Quando il valore è `null`, `??` sceglie `Ospite`.

```php
<?php
declare(strict_types=1);

function saluta(?string $nome = null): string
{
    return 'Ciao, ' . ($nome ?? 'Ospite');
}

echo saluta('Ada'), PHP_EOL; // Ciao, Ada
echo saluta(), PHP_EOL;      // Ciao, Ospite
```

Prova anche `saluta('0')`. Che cosa stampa e perché?

---

[Indice del capitolo](README.md) · [Esercizi](esercizi/01-variabili_tipi_dati.md) · [Guida successiva](02-operatori.md)
