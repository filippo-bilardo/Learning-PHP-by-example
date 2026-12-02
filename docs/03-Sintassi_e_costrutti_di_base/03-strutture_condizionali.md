# Strutture condizionali

Selezioniamo il codice da eseguire e i valori da produrre. Confrontiamo if, switch, ternario e match, gestendo anche dati facoltativi o inattesi.

## Argomenti ed esempi

| Argomento | Sorgente esempio |
|---|---|
| [If, elseif ed else](#if-elseif-ed-else) | [PHP](../../www/03-sintassi-e-costrutti-di-base/esempi/03_Strutture_Condizionali/01_If_Else.php) |
| [Switch e selezione tra casi](#switch-e-selezione-tra-casi) | [PHP](../../www/03-sintassi-e-costrutti-di-base/esempi/03_Strutture_Condizionali/02_Switch.php) |
| [Operatore ternario](#operatore-ternario) | [PHP](../../www/03-sintassi-e-costrutti-di-base/esempi/03_Strutture_Condizionali/03_Operatore_Ternario.php) |
| [Valori opzionali, isset ed empty](#valori-opzionali-isset-ed-empty) | [PHP](../../www/03-sintassi-e-costrutti-di-base/esempi/03_Strutture_Condizionali/04_Valutazione_Condizionale.php) |
| [Match e destrutturazione di array](#match-e-destrutturazione-di-array) | [PHP](../../www/03-sintassi-e-costrutti-di-base/esempi/03_Strutture_Condizionali/05_Match_e_Destrutturazione.php) |

I link PHP aprono i sorgenti nel repository. Per eseguirli nel browser apri
`/03-sintassi-e-costrutti-di-base/` dal server del corso e scegli il titolo indicato.

## Esecuzione dal terminale

Dalla cartella principale del progetto, per esempio:

```bash
php www/03-sintassi-e-costrutti-di-base/esempi/03_Strutture_Condizionali/01_If_Else.php
```

Prima prevedi l'output, poi esegui e confronta. Le funzioni introdotte negli
esempi servono a illustrare scope e callback; avranno un capitolo dedicato.

## Esercizi

[Consegne e casi di verifica](esercizi/03-strutture_condizionali.md). Modifica copie personali degli
esempi e controlla anche valori limite, dati vuoti e tipi diversi.

## If, elseif ed else

`if` esegue un blocco quando la condizione è vera. `elseif` verifica un'alternativa
se i rami precedenti non sono stati scelti; `else` gestisce il caso restante.
L'ordine dei controlli conta: viene eseguito soltanto il primo ramo soddisfatto.

```php
if ($voto >= 6) {
    echo 'Sufficiente';
} else {
    echo 'Da recuperare';
}
```

### Condizioni leggibili

La condizione può combinare confronti con `&&`, `||` e `!`. Mantieni le parentesi
che chiariscono il significato. Distingui l'assegnazione `=` dal confronto
`===`, e controlla i dati prima di applicare le regole.

Un `if` annidato è utile quando il secondo controllo ha senso soltanto dopo
il primo. Evita annidamenti inutili: una sequenza ordinata di rami spesso è
più semplice da seguire. Usa le graffe anche per blocchi di una sola istruzione.

### Una richiesta, un'esecuzione

Nel backend la scelta viene fatta quando PHP elabora la richiesta. Cambiare
un valore nel browser senza inviare una nuova richiesta non riesegue il blocco PHP.

Il percorso dell'esempio seguente è:

```mermaid
flowchart TD
    A["Età da classificare"] --> B{"Età minore di 0?"}
    B -->|Sì| C["Età non valida"]
    B -->|No| D{"Età minore di 18?"}
    D -->|Sì| E["Minorenne"]
    D -->|No| F["Maggiorenne"]
```

Riferimenti: [if](https://www.php.net/manual/en/control-structures.if.php), [elseif](https://www.php.net/manual/en/control-structures.elseif.php).

### Esempio completo

```php
<?php
declare(strict_types=1);

foreach ([-1, 0, 17, 18] as $eta) {
    if ($eta < 0) {
        $fascia = 'età non valida';
    } elseif ($eta < 18) {
        $fascia = 'minorenne';
    } else {
        $fascia = 'maggiorenne';
    }

    echo $eta, ': ', $fascia, PHP_EOL;
}
```

Output atteso:

```text
-1: età non valida
0: minorenne
17: minorenne
18: maggiorenne
```

[Sorgente eseguibile](../../www/03-sintassi-e-costrutti-di-base/esempi/03_Strutture_Condizionali/01_If_Else.php). Nel catalogo web scegli **Strutture condizionali → If, elseif ed else**.

### Prova tu

Classifica un voto da 0 a 10 e tratta come non validi i valori fuori intervallo. Prova almeno -1, 0, 5, 6, 10 e 11.

## Switch e selezione tra casi

`switch` confronta un'espressione con più casi. `case` individua un valore;
`default` gestisce i valori senza un caso dedicato. `break` termina lo switch.

### Casi condivisi e fall-through

Più etichette possono precedere lo stesso blocco, come sabato e domenica
nell'esempio. Se manca `break`, l'esecuzione prosegue nei blocchi successivi:
questo comportamento si chiama fall-through e va usato soltanto intenzionalmente.

`switch` usa confronti non stretti: il numero `1` e la stringa `'1'` possono
corrispondere allo stesso caso. Non presumere il confronto stretto dello
switch JavaScript. La sezione [Match e destrutturazione di array](#match-e-destrutturazione-di-array)
mostra un'alternativa con confronti `===`.

### Quando usarlo

Uno switch è utile per un insieme di codici o etichette. Per intervalli,
condizioni combinate o controlli di validità una catena `if`/`elseif` spesso
esprime meglio la regola.

Riferimenti: [switch](https://www.php.net/manual/en/control-structures.switch.php).

### Esempio completo

```php
<?php
declare(strict_types=1);

$giorno = 'sabato';
switch ($giorno) {
    case 'sabato':
    case 'domenica':
        $tipo = 'fine settimana';
        break;
    default:
        $tipo = 'giorno da verificare';
}
echo $giorno, ': ', $tipo, PHP_EOL;

$codice = '1';
switch ($codice) {
    case 1:
        echo 'La stringa 1 corrisponde al caso intero 1.', PHP_EOL;
        break;
    default:
        echo 'Nessuna corrispondenza.', PHP_EOL;
}
```

Output atteso:

```text
sabato: fine settimana
La stringa 1 corrisponde al caso intero 1.
```

[Sorgente eseguibile](../../www/03-sintassi-e-costrutti-di-base/esempi/03_Strutture_Condizionali/02_Switch.php). Nel catalogo web scegli **Strutture condizionali → Switch e selezione tra casi**.

### Prova tu

Crea uno switch per le operazioni somma, differenza e prodotto. Gestisci un nome operazione sconosciuto con default.

## Operatore ternario

L'espressione `condizione ? valoreSeVero : valoreSeFalso` seleziona un valore.
È adatta a una scelta breve, per esempio l'etichetta di un risultato.

### Come leggere il ternario

Il simbolo `?` introduce il risultato da usare quando la condizione è vera;
il simbolo `:` introduce quello da usare quando è falsa. Si chiama **ternario**
perché combina tre operandi: condizione e due risultati possibili.

```php
$eta = 17;
$categoria = ($eta >= 18) ? 'maggiorenne' : 'minorenne';
echo $categoria; // minorenne
```

La stessa scelta si può scrivere con `if`/`else`:

```php
$eta = 17;
if ($eta >= 18) {
    $categoria = 'maggiorenne';
} else {
    $categoria = 'minorenne';
}
echo $categoria; // minorenne
```

Viene valutato soltanto il ramo selezionato. Per esempio,
`$divisore !== 0 ? $totale / $divisore : null` evita la divisione quando il
divisore è zero, purché le due variabili siano già inizializzate.

### Forma completa e forma abbreviata

`$valore ?: $alternativa` restituisce `$valore` se è valutato come vero,
altrimenti l'alternativa. Anche la stringa `'0'` è valutata come falsa in PHP.
`$valore ?? $alternativa` ha un significato diverso: usa l'alternativa soltanto
quando il valore è assente o `null`.

| Valore di `$dato` | `$dato ?: 'alternativa'` | `$dato ?? 'alternativa'` |
|---|---|---|
| `'Ada'` | `'Ada'` | `'Ada'` |
| `0` | `'alternativa'` | `0` |
| `'0'` | `'alternativa'` | `'0'` |
| `false` | `'alternativa'` | `false` |
| `''` | `'alternativa'` | `''` |
| `[]` | `'alternativa'` | `[]` |
| `null` | `'alternativa'` | `'alternativa'` |

La tabella riguarda una variabile già inizializzata: con una variabile
inesistente `?:` ne legge direttamente il valore e può generare un warning.
Per il significato completo di `??`, leggi
[Null coalescing operator](02-operatori.md#null-coalescing-operator).

### Leggibilità e parentesi

Il ternario è un'espressione, mentre `if` è una struttura di controllo.
Per più istruzioni o più fasce scegli normalmente `if`/`elseif`. In PHP 8
non puoi concatenare liberamente ternari completi senza parentesi: evita di
copiare una catena JavaScript senza adattarla.

La forma abbreviata non evita il warning se leggi direttamente una variabile
inesistente. Per valori opzionali usa un controllo o la coalescenza nulla.

Riferimenti: [Ternario e coalescenza](https://www.php.net/manual/en/language.operators.comparison.php), [Precedenza](https://www.php.net/manual/en/language.operators.precedence.php).

### Esempio completo

```php
<?php
declare(strict_types=1);

$voto = 7;
$esito = $voto >= 6 ? 'Promosso' : 'Da recuperare';
echo $esito, PHP_EOL;

$nome = '';
echo 'Nome: ', $nome ?: 'Ospite', PHP_EOL;

$quantita = '0';
echo 'Con ?: ', $quantita ?: 'assente', PHP_EOL;
echo 'Con ??: ', $quantita ?? 'assente', PHP_EOL;
```

Output atteso:

```text
Promosso
Nome: Ospite
Con ?: assente
Con ??: 0
```

[Sorgente eseguibile](../../www/03-sintassi-e-costrutti-di-base/esempi/03_Strutture_Condizionali/03_Operatore_Ternario.php). Nel catalogo web scegli **Strutture condizionali → Operatore ternario**.

### Prova tu

Scrivi con if/else e poi con il ternario una scelta tra pari e dispari. Confronta ?: e ?? con false, zero, stringa vuota e null.

## Valori opzionali, isset ed empty

Un dato può mancare, essere `null`, essere vuoto oppure contenere un valore
valido come zero. Questi casi non sono intercambiabili.

| Controllo | Che cosa verifica |
|---|---|
| `isset($dati['nome'])` | La chiave esiste e il valore non è null |
| `array_key_exists('nome', $dati)` | La chiave esiste, anche se vale null |
| `empty($dati['nome'])` | Il valore manca oppure è valutato come falso |
| `$dati['nome'] ?? 'Ospite'` | Seleziona il valore se presente e non null |

### Come funziona isset()

`isset($variabile)` restituisce `true` quando la variabile esiste e contiene
un valore diverso da `null`; restituisce `false` negli altri casi, senza
generare il warning di una lettura diretta della variabile mancante.
È un costrutto del linguaggio con una scrittura simile a una funzione.

```php
$zero = 0;
$vuoto = '';
$disattivo = false;
$assenza = null;

var_dump(isset($zero));        // bool(true)
var_dump(isset($vuoto));       // bool(true)
var_dump(isset($disattivo));   // bool(true)
var_dump(isset($assenza));     // bool(false)
var_dump(isset($maiDefinita)); // bool(false)
```

Puoi verificare più variabili: `isset($nome, $email)` è vero soltanto se **tutte**
sono definite e diverse da `null`. Il controllo si ferma al primo dato non
impostato. Usa `isset()` su variabili o elementi di array, non per verificare
il risultato di un'espressione come `isset(2 + 3)`.

Con gli array distingue una chiave utilizzabile come valore non nullo dalla
semplice esistenza della chiave:

```php
$profilo = ['nome' => '', 'telefono' => null];
var_dump(isset($profilo['nome']));                // bool(true)
var_dump(isset($profilo['telefono']));            // bool(false)
var_dump(array_key_exists('telefono', $profilo)); // bool(true)
var_dump(isset($profilo['email']));               // bool(false)
```

`isset($_POST['nome'])` non dimostra che il nome sia una stringa non vuota:
anche `nome[]=Ada` crea un valore impostato, ma di tipo array. Per le variabili
delle richieste consulta le [superglobali](01-variabili_tipi_dati.md#variabili-superglobali).

### Scegliere il controllo

`empty()` considera vuota anche la stringa `'0'`. Per una quantità o un
identificatore può quindi scartare un dato valido. Se vuoi rifiutare soltanto
testi vuoti, verifica prima che siano stringhe e poi controlla `trim($testo) === ''`.

Nei form, dati ricevuti dal client vanno validati: una chiave prevista come
testo può contenere un array. La coalescenza gestisce assenza e null, ma non
verifica il tipo o il contenuto.

Ricorda che in PHP `$nome || 'Ospite'` restituisce un booleano. Per selezionare
un testo usa `??`, `?:` o una scelta esplicita secondo il requisito.

Riferimenti: [isset](https://www.php.net/manual/en/function.isset.php), [empty](https://www.php.net/manual/en/function.empty.php), [array_key_exists](https://www.php.net/manual/en/function.array-key-exists.php).

### Esempio completo

```php
<?php
declare(strict_types=1);

$dati = ['tentativi' => 0, 'nome' => '', 'email' => null];

echo 'Tentativi: ', $dati['tentativi'] ?? 5, PHP_EOL;
echo 'Città: ', $dati['citta'] ?? 'non indicata', PHP_EOL;
var_dump(isset($dati['email']));
var_dump(array_key_exists('email', $dati));
var_dump(empty('0'));

$nome = $dati['nome'];
if (!is_string($nome) || trim($nome) === '') {
    $nome = 'Ospite';
}
echo 'Nome visualizzato: ', $nome, PHP_EOL;
```

Output atteso:

```text
Tentativi: 0
Città: non indicata
bool(false)
bool(true)
bool(true)
Nome visualizzato: Ospite
```

[Sorgente eseguibile](../../www/03-sintassi-e-costrutti-di-base/esempi/03_Strutture_Condizionali/04_Valutazione_Condizionale.php). Nel catalogo web scegli **Strutture condizionali → Valori opzionali, isset ed empty**.

### Prova tu

Prepara dati con chiave assente, null, "", "0" e un array. Scegli quali accettare come nome e spiega perché ?? da solo non basta.

## Match e destrutturazione di array

`match` è un'espressione disponibile da PHP 8. Confronta il valore con gli
elementi dei rami usando l'identità stretta `===` e restituisce il risultato
del ramo selezionato. Non ha fall-through e non richiede `break`.

### Corrispondenze complete

Un ramo può elencare più valori separati da virgole. `default` gestisce gli
altri valori: se nessun ramo corrisponde e manca `default`, viene sollevato
`UnhandledMatchError`. Valida l'input e prevedi una scelta completa.

`match (true)` può selezionare il primo confronto che restituisce esattamente
`true`. Non equivale a un sistema generale di pattern matching strutturale.

### Estrarre i campi di un array

La destrutturazione assegna elementi di un array a variabili:
`[$x, $y] = [10, 20]`, oppure `['nome' => $nome] = $studente`.
Le chiavi richieste devono esistere: controllale o prepara esplicitamente
valori predefiniti. Estrarre campi non significa validarli.

`match` e destrutturazione sono due strumenti distinti. L'accesso a proprietà
di oggetti mantiene invece la sintassi `->`.

Riferimenti: [match](https://www.php.net/manual/en/control-structures.match.php), [Destrutturazione di array](https://www.php.net/manual/en/language.types.array.php).

### Esempio completo

```php
<?php
declare(strict_types=1);

$codice = '1';
$tipo = match ($codice) {
    1 => 'intero',
    '1' => 'stringa',
    default => 'altro',
};
echo 'Tipo selezionato: ', $tipo, PHP_EOL;

$giorno = 'domenica';
echo match ($giorno) {
    'sabato', 'domenica' => 'Fine settimana',
    default => 'Altro giorno',
}, PHP_EOL;

$studente = ['nome' => 'Ada', 'classe' => '3A'];
['nome' => $nome, 'classe' => $classe] = $studente;
echo $nome, ' - ', $classe, PHP_EOL;
```

Output atteso:

```text
Tipo selezionato: stringa
Fine settimana
Ada - 3A
```

[Sorgente eseguibile](../../www/03-sintassi-e-costrutti-di-base/esempi/03_Strutture_Condizionali/05_Match_e_Destrutturazione.php). Nel catalogo web scegli **Strutture condizionali → Match e destrutturazione di array**.

### Prova tu

Riscrivi lo switch delle operazioni con match. Prova sia 1 sia "1" e prepara una destrutturazione con valori predefiniti per campi facoltativi.

---

[Guida precedente](02-operatori.md) · [Indice del capitolo](README.md) · [Esercizi](esercizi/03-strutture_condizionali.md) · [Guida successiva](04-cicli_iterazioni.md)
