# Cicli e iterazioni

Ripetiamo operazioni, percorriamo collezioni e calcoliamo risultati aggregati. Il percorso comprende for, while, do-while, foreach, controllo del flusso e trasformazioni di array.

## Argomenti ed esempi

| Argomento | Sorgente esempio |
|---|---|
| [Cicli for, while e do-while](#cicli-for-while-e-do-while) | [PHP](../../www/03-sintassi-e-costrutti-di-base/esempi/04_Cicli_Iterazioni/01_Cicli_Base.php) |
| [Foreach su array e oggetti](#foreach-su-array-e-oggetti) | [PHP](../../www/03-sintassi-e-costrutti-di-base/esempi/04_Cicli_Iterazioni/02_Foreach_Array_e_Oggetti.php) |
| [Break, continue e ricerca](#break-continue-e-ricerca) | [PHP](../../www/03-sintassi-e-costrutti-di-base/esempi/04_Cicli_Iterazioni/03_Break_e_Continue.php) |
| [Cicli annidati e matrici](#cicli-annidati-e-matrici) | [PHP](../../www/03-sintassi-e-costrutti-di-base/esempi/04_Cicli_Iterazioni/04_Cicli_Annidati.php) |
| [Trasformare, filtrare e aggregare array](#trasformare-filtrare-e-aggregare-array) | [PHP](../../www/03-sintassi-e-costrutti-di-base/esempi/04_Cicli_Iterazioni/05_Elaborazione_Array.php) |

I link PHP aprono i sorgenti nel repository. Per eseguirli nel browser apri
`/03-sintassi-e-costrutti-di-base/` dal server del corso e scegli il titolo indicato.

## Esecuzione dal terminale

Dalla cartella principale del progetto, per esempio:

```bash
php www/03-sintassi-e-costrutti-di-base/esempi/04_Cicli_Iterazioni/01_Cicli_Base.php
```

Prima prevedi l'output, poi esegui e confronta. Le funzioni introdotte negli
esempi servono a illustrare scope e callback; avranno un capitolo dedicato.

## Esercizi

[Consegne e casi di verifica](esercizi/04-cicli_iterazioni.md). Modifica copie personali degli
esempi e controlla anche valori limite, dati vuoti e tipi diversi.

## Cicli for, while e do-while

Un ciclo ripete istruzioni finché una condizione permette di continuare.
Scegli il costrutto in base a ciò che sai prima dell'esecuzione.

| Ciclo | Controllo | Uso tipico |
|---|---|---|
| `for` | Prima di ogni iterazione | Contatore con inizio, limite e passo |
| `while` | Prima di ogni iterazione | Ripetizione governata da una condizione |
| `do ... while` | Dopo ogni iterazione | Corpo da eseguire almeno una volta |

### Le tre parti del for

`for ($i = 0; $i < 3; $i++)` inizializza il contatore una volta, verifica la
condizione prima del corpo e aggiorna il contatore dopo ogni iterazione.
Con indici da zero, `< $numeroElementi` evita di includere un indice oltre il limite.

### Terminazione

Nel ciclo `for` il controllo precede sempre il corpo:

```mermaid
flowchart TD
    A["Inizializzazione"] --> B{"Condizione vera?"}
    B -->|Sì| C["Corpo del ciclo"]
    C --> D["Aggiornamento"]
    D --> B
    B -->|No| E["Istruzione successiva al ciclo"]
```

In un `while`, il corpo deve aggiornare i dati che rendono falsa la condizione,
oppure prevedere un'uscita esplicita. Controlla il caso di zero iterazioni.
`do-while` termina con `;` dopo la condizione e compie sempre la prima iterazione.

Il corpo PHP si esegue sul server: stampare mille righe non crea mille richieste
dal browser, ma aumenta il lavoro e la dimensione della risposta.

Riferimenti: [for](https://www.php.net/manual/en/control-structures.for.php), [while](https://www.php.net/manual/en/control-structures.while.php), [do-while](https://www.php.net/manual/en/control-structures.do.while.php).

### Esempio completo

```php
<?php
declare(strict_types=1);

$numeri = [];
for ($i = 1; $i <= 3; $i++) {
    $numeri[] = $i;
}
echo 'For: ', implode(', ', $numeri), PHP_EOL;

$contatore = 3;
$discesa = [];
while ($contatore > 0) {
    $discesa[] = $contatore;
    $contatore--;
}
echo 'While: ', implode(', ', $discesa), PHP_EOL;

$esecuzioni = 0;
do {
    $esecuzioni++;
} while (false);
echo 'Do-while: ', $esecuzioni, PHP_EOL;
```

Output atteso:

```text
For: 1, 2, 3
While: 3, 2, 1
Do-while: 1
```

[Sorgente eseguibile](../../www/03-sintassi-e-costrutti-di-base/esempi/04_Cicli_Iterazioni/01_Cicli_Base.php). Nel catalogo web scegli **Cicli e iterazioni → Cicli for, while e do-while**.

### Prova tu

Genera i numeri pari da 2 a 10 con for e while. Ripeti l'esperimento con un limite iniziale che non consenta alcuna iterazione.

## Foreach su array e oggetti

`foreach ($dati as $valore)` visita i valori di un array.
`foreach ($dati as $chiave => $valore)` rende disponibile anche la chiave.
Funziona con array associativi e con chiavi numeriche non consecutive, senza
dover inventare indici da zero a `count($dati) - 1`.

### Modificare gli elementi

Nel normale ciclo per valore, riassegnare `$valore` non aggiorna l'elemento
dell'array originale. Per un aggiornamento esplicito puoi assegnare a
`$dati[$chiave]`.

La forma `foreach ($dati as &$valore)` usa invece riferimenti: dopo il ciclo
va eseguito `unset($valore)` per rimuovere il collegamento all'ultimo elemento.
L'esempio usa un aggiornamento tramite chiave per mantenere visibile la modifica.

### Oggetti

Su un oggetto ordinario `foreach` visita le proprietà visibili dal contesto
corrente. Gli oggetti che implementano interfacce di iterazione possono
definire un comportamento diverso; li studieremo con la programmazione a oggetti.

Riferimenti: [foreach](https://www.php.net/manual/en/control-structures.foreach.php), [Iterazione degli oggetti](https://www.php.net/manual/en/language.oop5.iterations.php).

### Esempio completo

```php
<?php
declare(strict_types=1);

$voti = [2 => 6, 5 => 8];
foreach ($voti as $indice => $voto) {
    echo $indice, ': ', $voto, PHP_EOL;
}

$quantita = ['quaderni' => 2, 'penne' => 3];
foreach ($quantita as $nome => $numero) {
    $quantita[$nome] = $numero + 1;
}
echo 'Quaderni aggiornati: ', $quantita['quaderni'], PHP_EOL;

$studente = (object) ['nome' => 'Ada', 'classe' => '3A'];
foreach ($studente as $campo => $valore) {
    echo $campo, '=', $valore, PHP_EOL;
}
```

Output atteso:

```text
2: 6
5: 8
Quaderni aggiornati: 3
nome=Ada
classe=3A
```

[Sorgente eseguibile](../../www/03-sintassi-e-costrutti-di-base/esempi/04_Cicli_Iterazioni/02_Foreach_Array_e_Oggetti.php). Nel catalogo web scegli **Cicli e iterazioni → Foreach su array e oggetti**.

### Prova tu

Somma le quantità di un array associativo. Aggiungi una chiave numerica non consecutiva a un altro array e verifica che foreach la visiti.

## Break, continue e ricerca

`break` termina il ciclo corrente. `continue` salta il resto dell'iterazione e
passa alla successiva: nel `for` viene eseguito anche l'aggiornamento del contatore.

### Filtrare e interrompere

Usa `continue` per ignorare un elemento che non va elaborato; usa `break`
quando hai già il risultato cercato o hai raggiunto il limite previsto.
In un `while` controlla che il salto non eviti l'aggiornamento necessario
a terminare il ciclo.

### Trovare un indice

Quando una ricerca può trovare l'indice `0`, non verificarne il successo con
un semplice `if ($indice)`: zero è valutato come falso. Usa un valore distinto
per “non trovato”, per esempio `null`, e un confronto esplicito.

PHP permette anche livelli numerici come `break 2` per uscire da strutture
annidate. Lo vedremo nella sezione [Cicli annidati e matrici](#cicli-annidati-e-matrici).
Non servono le etichette di ciclo
di JavaScript per questi esempi.

Riferimenti: [break](https://www.php.net/manual/en/control-structures.break.php), [continue](https://www.php.net/manual/en/control-structures.continue.php).

### Esempio completo

```php
<?php
declare(strict_types=1);

$somma = 0;
foreach ([3, -1, 0, 8, 12] as $numero) {
    if ($numero <= 0) {
        continue;
    }
    if ($numero >= 10) {
        break;
    }
    $somma += $numero;
}
echo 'Somma prima del limite: ', $somma, PHP_EOL;

$indiceTrovato = null;
foreach ([7, 4, 9] as $indice => $valore) {
    if ($valore === 7) {
        $indiceTrovato = $indice;
        break;
    }
}
echo 'Indice trovato: ', $indiceTrovato ?? 'nessuno', PHP_EOL;
```

Output atteso:

```text
Somma prima del limite: 11
Indice trovato: 0
```

[Sorgente eseguibile](../../www/03-sintassi-e-costrutti-di-base/esempi/04_Cicli_Iterazioni/03_Break_e_Continue.php). Nel catalogo web scegli **Cicli e iterazioni → Break, continue e ricerca**.

### Prova tu

Cerca il primo voto insufficiente e restituiscine l'indice. Prova insufficienza al primo posto, all'ultimo posto e nessuna insufficienza.

## Cicli annidati e matrici

Un ciclo può contenerne un altro. Il ciclo interno completa le proprie
iterazioni per ciascun elemento del ciclo esterno. È un modello utile per
righe e colonne, tabelle e dati organizzati in gruppi.

### Numero delle iterazioni

Se un ciclo compie `n` passaggi e il ciclo interno ne compie sempre `m`, il
corpo interno viene eseguito `n * m` volte. Stabilisci dimensioni ragionevoli
per un esempio web e controlla i limiti prima di generare grandi risposte.

Con array di righe di lunghezza diversa, `foreach` visita gli elementi realmente
presenti in ogni riga. L'accumulatore di una singola riga va inizializzato
all'inizio di ogni passaggio esterno.

### Uscire da due cicli

`break 2` termina i due livelli che lo contengono. È utile in una ricerca
annidata, ma rendi chiaro il risultato con una variabile inizializzata prima
della ricerca. Per logiche più estese una funzione dedicata può essere più leggibile.

Riferimenti: [for](https://www.php.net/manual/en/control-structures.for.php), [foreach](https://www.php.net/manual/en/control-structures.foreach.php), [break con livelli](https://www.php.net/manual/en/control-structures.break.php).

### Esempio completo

```php
<?php
declare(strict_types=1);

$matrice = [[1, 2, 3], [4, 5, 6]];
foreach ($matrice as $indice => $riga) {
    $sommaRiga = 0;
    foreach ($riga as $numero) {
        $sommaRiga += $numero;
    }
    echo 'Riga ', $indice, ': ', $sommaRiga, PHP_EOL;
}

$posizione = null;
foreach ($matrice as $r => $riga) {
    foreach ($riga as $c => $numero) {
        if ($numero === 5) {
            $posizione = [$r, $c];
            break 2;
        }
    }
}
echo 'Posizione di 5: ', implode(',', $posizione ?? []), PHP_EOL;
```

Output atteso:

```text
Riga 0: 6
Riga 1: 15
Posizione di 5: 1,1
```

[Sorgente eseguibile](../../www/03-sintassi-e-costrutti-di-base/esempi/04_Cicli_Iterazioni/04_Cicli_Annidati.php). Nel catalogo web scegli **Cicli e iterazioni → Cicli annidati e matrici**.

### Prova tu

Calcola la somma di ciascuna riga di una matrice con righe di lunghezza diversa. Poi cerca un valore assente e gestisci il risultato null.

## Trasformare, filtrare e aggregare array

Un'elaborazione di collezioni può trasformare ogni elemento, selezionare un
sottoinsieme oppure calcolare un risultato complessivo. `foreach` permette
di esprimere tutti questi compiti; alcune funzioni rendono esplicita l'operazione.

| Funzione | Compito nell'esempio |
|---|---|
| `array_map()` | Calcola un nuovo valore per ciascun voto |
| `array_filter()` | Seleziona i voti sufficienti |
| `array_reduce()` | Accumula la somma dei voti |

### Callback e arrow function

Una callback è una funzione passata come argomento a un'altra funzione.
La forma `fn (int $voto): int => $voto * 2` descrive una funzione con una sola
espressione. È un'anticipazione del capitolo sulle funzioni.

`array_filter()` conserva le chiavi degli elementi selezionati: usa
`array_values()` se ti serve una nuova sequenza indicizzata da zero.
Passa una callback quando vuoi un criterio preciso: senza callback la funzione
elimina i valori valutati come falsi, compresi zero e stringa `'0'`.

### Accumulatori e collezioni vuote

Nella riduzione fornisci un valore iniziale coerente, come `0` per una somma.
Prima di calcolare una media controlla il numero di elementi, evitando una
divisione per zero sull'array vuoto. Scegli la forma più leggibile: una funzione
di array non è automaticamente preferibile a un ciclo esplicito.

Riferimenti: [array_map](https://www.php.net/manual/en/function.array-map.php), [array_filter](https://www.php.net/manual/en/function.array-filter.php), [array_reduce](https://www.php.net/manual/en/function.array-reduce.php).

### Esempio completo

```php
<?php
declare(strict_types=1);

$voti = [4, 6, 8];
$doppi = array_map(static fn (int $voto): int => $voto * 2, $voti);
$sufficienti = array_filter($voti, static fn (int $voto): bool => $voto >= 6);
$somma = array_reduce($voti, static fn (int $totale, int $voto): int => $totale + $voto, 0);
$media = count($voti) > 0 ? $somma / count($voti) : null;

echo 'Doppi: ', implode(', ', $doppi), PHP_EOL;
echo 'Sufficienti: ', implode(', ', array_values($sufficienti)), PHP_EOL;
echo 'Chiavi conservate: ', implode(', ', array_keys($sufficienti)), PHP_EOL;
echo 'Somma: ', $somma, PHP_EOL;
echo 'Media: ', $media ?? 'non disponibile', PHP_EOL;
```

Output atteso:

```text
Doppi: 8, 12, 16
Sufficienti: 6, 8
Chiavi conservate: 1, 2
Somma: 18
Media: 6
```

[Sorgente eseguibile](../../www/03-sintassi-e-costrutti-di-base/esempi/04_Cicli_Iterazioni/05_Elaborazione_Array.php). Nel catalogo web scegli **Cicli e iterazioni → Trasformare, filtrare e aggregare array**.

### Prova tu

Ripeti somma, filtro e media con foreach. Prova anche un array vuoto e un array che contiene soltanto zero.

---

[Guida precedente](03-strutture_condizionali.md) · [Indice del capitolo](README.md) · [Esercizi](esercizi/04-cicli_iterazioni.md)
