# Operatori

Applichiamo calcoli, confronti e condizioni logiche, distinguendo assegnazione e confronto. Proviamo precedenza, cortocircuito e alcuni operatori specifici di PHP.

## Argomenti ed esempi

| Argomento | Sorgente esempio |
|---|---|
| [Operatori aritmetici](#operatori-aritmetici) | [PHP](../../www/03-sintassi-e-costrutti-di-base/esempi/02_Operatori/01_Operatori_Aritmetici.php) |
| [Operatori di confronto](#operatori-di-confronto) | [PHP](../../www/03-sintassi-e-costrutti-di-base/esempi/02_Operatori/02_Operatori_Confronto.php) |
| [Operatori logici e cortocircuito](#operatori-logici-e-cortocircuito) | [PHP](../../www/03-sintassi-e-costrutti-di-base/esempi/02_Operatori/03_Operatori_Logici.php) |
| [Null coalescing operator](#null-coalescing-operator) | [PHP](../../www/03-sintassi-e-costrutti-di-base/esempi/02_Operatori/06_Null_Coalescing.php) |
| [Operatori di assegnazione](#operatori-di-assegnazione) | [PHP](../../www/03-sintassi-e-costrutti-di-base/esempi/02_Operatori/04_Operatori_Assegnazione.php) |
| [Unpacking, accesso nullsafe e operatori bit a bit](#unpacking-accesso-nullsafe-e-operatori-bit-a-bit) | [PHP](../../www/03-sintassi-e-costrutti-di-base/esempi/02_Operatori/05_Operatori_Avanzati.php) |

I link PHP aprono i sorgenti nel repository. Per eseguirli nel browser apri
`/03-sintassi-e-costrutti-di-base/` dal server del corso e scegli il titolo indicato.

## Esecuzione dal terminale

Dalla cartella principale del progetto, per esempio:

```bash
php www/03-sintassi-e-costrutti-di-base/esempi/02_Operatori/01_Operatori_Aritmetici.php
```

Prima prevedi l'output, poi esegui e confronta. Le funzioni introdotte negli
esempi servono a illustrare scope e callback; avranno un capitolo dedicato.

## Esercizi

[Consegne e casi di verifica](esercizi/02-operatori.md). Modifica copie personali degli
esempi e controlla anche valori limite, dati vuoti e tipi diversi.

## Operatori aritmetici

Gli operatori `+`, `-`, `*`, `/`, `%` e `**` eseguono rispettivamente somma,
sottrazione, prodotto, divisione, resto e potenza. `intdiv()` restituisce il
quoziente intero. Il resto `%` opera su interi e il suo segno segue il dividendo.

### Divisione e precedenza

`/` non è una divisione intera: può produrre una parte frazionaria. Verifica il
divisore prima di dividere; una divisione per zero genera un errore. Usa parentesi
quando rendono chiaro l'ordine delle operazioni.

`++` e `--` modificano una variabile numerica di una unità. La forma postfissa
restituisce il valore precedente; quella prefissa restituisce il valore aggiornato.
Evita espressioni che modificano più volte la stessa variabile.

### Numeri e testo

La concatenazione si scrive con `.`, non con `+`. Per combinare una somma e un
testo rendi visibile il calcolo: `echo 'Totale: ' . ($a + $b);`.

Riferimenti: [Aritmetica](https://www.php.net/manual/en/language.operators.arithmetic.php), [Precedenza](https://www.php.net/manual/en/language.operators.precedence.php).

### Esempio completo

```php
<?php
declare(strict_types=1);

$a = 17;
$b = 5;
echo 'Somma: ', $a + $b, PHP_EOL;
echo 'Divisione: ', $a / $b, PHP_EOL;
echo 'Quoziente intero: ', intdiv($a, $b), PHP_EOL;
echo 'Resto: ', $a % $b, PHP_EOL;
echo 'Potenza: ', 2 ** 3, PHP_EOL;
echo 'Con parentesi: ', (2 + 3) * 4, PHP_EOL;

$contatore = 2;
echo 'Post incremento: ', $contatore++, PHP_EOL;
echo 'Pre incremento: ', ++$contatore, PHP_EOL;
```

Output atteso:

```text
Somma: 22
Divisione: 3.4
Quoziente intero: 3
Resto: 2
Potenza: 8
Con parentesi: 20
Post incremento: 2
Pre incremento: 4
```

[Sorgente eseguibile](../../www/03-sintassi-e-costrutti-di-base/esempi/02_Operatori/01_Operatori_Aritmetici.php). Nel catalogo web scegli **Operatori → Operatori aritmetici**.

### Prova tu

Calcola quoziente intero e resto di 23 diviso 4. Aggiungi un controllo che impedisca di usare un divisore zero.

## Operatori di confronto

Un confronto produce un booleano. `==` verifica l'uguaglianza con le conversioni
previste da PHP; `===` richiede stesso tipo e stesso valore. `!=` e `!==`
esprimono le rispettive disuguaglianze. `<`, `<=`, `>` e `>=` confrontano l'ordine.

### Confronti espliciti

Per identificatori, codici e risultati di validazione preferisci confronti di
cui conosci tipo e significato. Il confronto stretto distingue, per esempio,
l'intero `0`, la stringa `'0'`, `false` e `null`.

L'operatore `<=>`, detto spaceship, restituisce un intero negativo, zero o positivo
secondo l'ordine degli operandi. Non sostituisce la validazione dei dati.

Per i float calcolati serve talvolta una tolleranza scelta per il problema;
non usare alla cieca il confronto esatto per risultati approssimati. Anche i
confronti non stretti tra numeri e stringhe hanno regole specifiche di PHP 8.

Riferimenti: [Confronti PHP](https://www.php.net/manual/en/language.operators.comparison.php), [Precisione dei float](https://www.php.net/manual/en/language.types.float.php).

### Esempio completo

```php
<?php
declare(strict_types=1);

var_dump(5 == '5');
var_dump(5 === '5');
var_dump(0 === false);
var_dump(8 >= 6);
echo 'Ordine: ', 3 <=> 8, PHP_EOL;

$calcolato = 0.1 + 0.2;
$atteso = 0.3;
$tolleranza = 0.000001;
var_dump(abs($calcolato - $atteso) < $tolleranza);
```

Output atteso:

```text
bool(true)
bool(false)
bool(false)
bool(true)
Ordine: -1
bool(true)
```

[Sorgente eseguibile](../../www/03-sintassi-e-costrutti-di-base/esempi/02_Operatori/02_Operatori_Confronto.php). Nel catalogo web scegli **Operatori → Operatori di confronto**.

### Prova tu

Confronta 0, "0", false e null sia con == sia con ===. Spiega ogni risultato indicando i tipi coinvolti.

## Operatori logici e cortocircuito

`&&` richiede due condizioni vere; `||` richiede almeno una condizione vera;
`!` nega il valore logico. In PHP `&&` e `||` restituiscono un booleano:
non selezionano e restituiscono un operando come fanno in JavaScript.

### Cortocircuito

Se il primo operando determina già il risultato, il secondo non viene valutato.
Questo permette di controllare un divisore prima di eseguire la divisione:
`$divisore !== 0 && $totale / $divisore > 2`.

I valori convertiti a falso includono `false`, `0`, `0.0`, `''`, `'0'`, `[]`
e `null`. La stringa `'false'` è invece vera. Oggetti ordinari sono veri anche
quando non hanno proprietà. Non trasferire da JavaScript le regole di array
vuoti e stringa `'0'`.

### Precedenza di and e or

Esistono anche `and`, `or` e `xor`. `and` e `or` hanno precedenza diversa da
`&&` e `||`, soprattutto rispetto all'assegnazione. Nel corso usiamo normalmente
`&&`, `||` e parentesi per rendere leggibile la condizione.

Riferimenti: [Logica e precedenza](https://www.php.net/manual/en/language.operators.logical.php), [Conversione a booleano](https://www.php.net/manual/en/language.types.boolean.php).

### Esempio completo

```php
<?php
declare(strict_types=1);

$eta = 20;
$haBiglietto = true;
var_dump($eta >= 18 && $haBiglietto);

$divisore = 0;
var_dump($divisore !== 0 && 10 / $divisore > 2);
var_dump('Ada' || 'Ospite');
var_dump((bool) '0', (bool) [], (bool) 'false');

$conAnd = true and false;
$conDoppioAnd = true && false;
var_dump($conAnd, $conDoppioAnd);
```

Output atteso:

```text
bool(true)
bool(false)
bool(true)
bool(false)
bool(false)
bool(true)
bool(true)
bool(false)
```

[Sorgente eseguibile](../../www/03-sintassi-e-costrutti-di-base/esempi/02_Operatori/03_Operatori_Logici.php). Nel catalogo web scegli **Operatori → Operatori logici e cortocircuito**.

### Prova tu

Scrivi una condizione di accesso che richieda account attivo e ruolo admin oppure docente. Usa parentesi e prova almeno quattro combinazioni.

## Null coalescing operator

L'operatore **`??`**, chiamato **null coalescing operator** o operatore di
coalescenza nulla, sceglie un valore predefinito quando il dato a sinistra
è assente oppure è `null`:

```php
$dati = ['nome' => null, 'tentativi' => 0];
$nome = $dati['nome'] ?? 'Ospite';
$tentativi = $dati['tentativi'] ?? 3;
echo $nome, '/', $tentativi; // Ospite/0
```

Preserva quindi valori definiti come `0`, `'0'`, `false`, `''` e `[]`.
Per una normale variabile o chiave di array, `$dato ?? $alternativa` equivale
alla scelta `isset($dato) ? $dato : $alternativa`. La parte destra viene valutata
soltanto quando serve; la chiave mancante non produce il warning di una lettura
diretta. Il controllo non convalida tipo e contenuto del dato ricevuto.

### Differenza rispetto al ternario e a ??=

- `condizione ? a : b` sceglie il risultato in base a una condizione.
- `$dato ?: $alternativa` usa l'alternativa per tutti i valori valutati come falsi.
- `$dato ?? $alternativa` la usa per assenza o `null`.
- `$dato ??= $alternativa` assegna anche il valore alla variabile, se necessario;
  `??` da solo non modifica la variabile di partenza.

Confronta anche gli esempi su [ternario](03-strutture_condizionali.md#operatore-ternario)
e [isset()](03-strutture_condizionali.md#come-funziona-isset).

### Alternative in sequenza e precedenza

Puoi scegliere il primo valore presente e non nullo di una sequenza:

```php
$profilo = ['nome' => null, 'nickname' => 'Ada'];
$nome = $profilo['nome'] ?? $profilo['nickname'] ?? 'Ospite';
echo 'Ciao, ' . ($nome ?? 'Ospite'); // Ciao, Ada
```

Se un nickname è `''`, viene selezionata la stringa vuota: la coalescenza non
esegue il controllo `trim()`. Quando combini `??` con concatenazione o calcoli,
usa parentesi: `'Ciao, ' . ($nome ?? 'Ospite')` rende esplicita la selezione
prima della concatenazione.

### Esempio completo

```php
<?php
declare(strict_types=1);

$dati = ['zero' => 0, 'testo' => '', 'attivo' => false, 'nome' => null, 'alias' => 'Ada'];

foreach (['zero', 'testo', 'attivo', 'nome', 'mancante'] as $chiave) {
    echo $chiave, ': ';
    var_export($dati[$chiave] ?? 'predefinito');
    echo PHP_EOL;
}

echo 'Nome: ', $dati['nome'] ?? $dati['alias'] ?? 'Ospite', PHP_EOL;
var_dump($dati['nome']); // ?? non ha modificato il valore originale.
$dati['nome'] ??= 'Ospite';
echo 'Dopo ??=: ', $dati['nome'], PHP_EOL;
```

Output atteso:

```text
zero: 0
testo: ''
attivo: false
nome: 'predefinito'
mancante: 'predefinito'
Nome: Ada
NULL
Dopo ??=: Ospite
```

[Sorgente eseguibile](../../www/03-sintassi-e-costrutti-di-base/esempi/02_Operatori/06_Null_Coalescing.php).
Nel catalogo scegli **Operatori → Null coalescing operator**.
Riferimento: [manuale PHP: null coalescing operator](https://www.php.net/manual/en/language.operators.comparison.php#language.operators.comparison.coalesce).

### Prova tu

Crea un array con `sconto` uguale a zero e una chiave `titolo` assente.
Assegna valori predefiniti con `??`, confrontali con `?:` e verifica se le
chiavi originali sono cambiate. Ripeti usando `??=`.

## Operatori di assegnazione

`=` assegna il risultato di un'espressione. Le forme composte aggiornano una
variabile: `+=`, `-=`, `*=`, `/=`, `%=`, `**=` e `.=` combinano operazione e assegnazione.

```php
$punti = 10;
$punti += 5;             // Equivale a $punti = $punti + 5.
$messaggio = 'Ciao';
$messaggio .= ', Ada';   // Concatena testo.
```

`??=` assegna un valore soltanto se la variabile o la chiave è assente oppure
vale `null`. Non sostituisce `0`, `false` o una stringa vuota già presenti.

### Copie e riferimenti

Una normale assegnazione di valori scalari permette di modificare la nuova
variabile senza cambiare quella originale. Con `=&` crei invece un alias:
modificare una delle due variabili modifica il valore condiviso. Usa un
riferimento soltanto quando vuoi davvero questo collegamento.

Gli oggetti hanno una propria identità condivisa anche senza `&`, come visto
nella sezione [Array, oggetti e altri tipi](01-variabili_tipi_dati.md#array-oggetti-e-altri-tipi).
L'assegnazione di un oggetto non è una clonazione.

Riferimenti: [Assegnazione](https://www.php.net/manual/en/language.operators.assignment.php).

### Esempio completo

```php
<?php
declare(strict_types=1);

$punti = 10;
$punti += 5;
$punti *= 2;
echo 'Punti: ', $punti, PHP_EOL;

$messaggio = 'Ciao';
$messaggio .= ', Ada';
echo $messaggio, PHP_EOL;

$opzioni = ['limite' => 0, 'tema' => null];
$opzioni['limite'] ??= 10;
$opzioni['tema'] ??= 'chiaro';
echo 'Opzioni: ', $opzioni['limite'], '/', $opzioni['tema'], PHP_EOL;

$originale = 4;
$copia = $originale;
$copia = 9;
$alias = &$originale;
$alias += 2;
echo 'Valori: ', $originale, '/', $copia, PHP_EOL;
```

Output atteso:

```text
Punti: 30
Ciao, Ada
Opzioni: 0/chiaro
Valori: 6/9
```

[Sorgente eseguibile](../../www/03-sintassi-e-costrutti-di-base/esempi/02_Operatori/04_Operatori_Assegnazione.php). Nel catalogo web scegli **Operatori → Operatori di assegnazione**.

### Prova tu

Crea opzioni con una chiave assente, una null e una zero. Applica ??= e verifica quali valori vengono sostituiti.

## Unpacking, accesso nullsafe e operatori bit a bit

Gli operatori avanzati vanno scelti per un compito preciso. L'unpacking `...`
inserisce gli elementi di un array in un altro array o in una chiamata; non è
uno spread generico delle proprietà di un oggetto JavaScript.

### Unpacking di array

Negli array, le chiavi numeriche dell'unpacking vengono rinumerate. In PHP 8.1
e successivi sono ammesse anche chiavi stringa: un valore successivo sostituisce
quello precedente con la stessa chiave stringa. L'operatore `+` tra array ha
regole diverse: mantiene i valori dell'array sinistro per le chiavi già presenti.

### Accesso nullsafe

`?->` accede a una proprietà o a un metodo solo quando l'oggetto non è `null`;
se è `null` restituisce `null` e interrompe quella catena di accesso. Non è la
sintassi `?.` di JavaScript e non si usa come accesso opzionale alle chiavi di un array.
Per una chiave di array puoi usare `??`.

### Bit a bit

Con operandi interi `&`, `|`, `^`, `~`, `<<` e `>>` operano sui bit. Non hanno
il cortocircuito di `&&` e `||`. La dimensione degli interi PHP dipende dalla
piattaforma; non assumere la conversione a interi di 32 bit tipica degli operatori
JavaScript e non usare `>>>`, che non è un operatore PHP.

Riferimenti: [Unpacking di array](https://www.php.net/manual/en/language.types.array.php), [Accesso nullsafe](https://www.php.net/manual/en/language.oop5.basic.php), [Bit a bit](https://www.php.net/manual/en/language.operators.bitwise.php).

### Esempio completo

```php
<?php
declare(strict_types=1);

$iniziali = [1, 2];
$numeri = [...$iniziali, 3];
echo 'Numeri: ', implode(', ', $numeri), PHP_EOL;

$config = [...['tema' => 'chiaro'], ...['tema' => 'scuro']];
echo 'Tema: ', $config['tema'], PHP_EOL;

$utente = null;
echo 'Utente: ', $utente?->nome ?? 'Ospite', PHP_EOL;

$lettura = 1;
$scrittura = 2;
$permessi = $lettura | $scrittura;
var_dump(($permessi & $scrittura) !== 0);
echo 'Shift: ', 5 << 1, PHP_EOL;
```

Output atteso:

```text
Numeri: 1, 2, 3
Tema: scuro
Utente: Ospite
bool(true)
Shift: 10
```

[Sorgente eseguibile](../../www/03-sintassi-e-costrutti-di-base/esempi/02_Operatori/05_Operatori_Avanzati.php). Nel catalogo web scegli **Operatori → Unpacking, accesso nullsafe e operatori bit a bit**.

### Prova tu

Unisci due configurazioni con una chiave stringa duplicata usando + e ...; confronta i risultati e spiega quale valore prevale.

---

[Guida precedente](01-variabili_tipi_dati.md) · [Indice del capitolo](README.md) · [Esercizi](esercizi/02-operatori.md) · [Guida successiva](03-strutture_condizionali.md)
