# Esercizio guidato 02 — Scrivere e provare i validatori

Guida di riferimento: [02 — Le funzioni in PHP](../02-le_funzioni_in_php.md).
Esempio collegato: [02 — Libreria di funzioni di validazione](../esempi/02-libreria_di_funzioni_di_validazione.md).

## Scenario e obiettivo

Negli esercizi 04–06 realizzerai il form di **anagrafica utenti**. Prima
prepari la libreria di funzioni che controllerà i dati e uno script che la
verifica con una tabella di casi di prova. Le funzioni non stampano nulla:
restituiscono un messaggio di errore oppure `null`.

**Prerequisiti:** guide 01 e 02.

## Ambiente e file

| Voce | Valore |
|---|---|
| Directory di lavoro | `www/cap05-esercizi/` nella tua copia del repository |
| File da creare | `validatori.php` (libreria) e `test-validatori.php` (prove da terminale) |
| Esecuzione delle prove | `php www/cap05-esercizi/test-validatori.php` dalla radice del repository |

Le prove si eseguono da **terminale** (CLI): l'output è testo semplice, non
una pagina HTML.

## Passi guidati

### 1. Le funzioni di supporto

Crea `validatori.php` con le due funzioni già usate negli esempi del capitolo.

```php
<?php
declare(strict_types=1);

// Libreria dei validatori dell'anagrafica. Nessun output.

function h(string $testo): string
{
    return htmlspecialchars($testo, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function testoRicevuto(array $campi, string $nome): ?string
{
    $valore = $campi[$nome] ?? null;
    return is_string($valore) ? $valore : null;
}
```

### 2. Campo obbligatorio e lunghezza

```php
function erroreObbligatorio(string $valore): ?string
{
    return $valore === '' ? 'Il campo è obbligatorio.' : null;
}

function erroreLunghezza(string $valore, int $minimo, int $massimo): ?string
{
    $n = mb_strlen($valore);
    if ($n < $minimo || $n > $massimo) {
        return "Usa da $minimo a $massimo caratteri (ora sono $n).";
    }
    return null;
}
```

**Prevedi:** che cosa restituisce `erroreObbligatorio('0')`? E con `empty()`
al posto del confronto con `''`?

### 3. CAP e provincia con le funzioni sulle stringhe

Un CAP è formato da 5 cifre. `ctype_digit()` restituisce `true` se ogni
carattere di una stringa non vuota è una cifra.

```php
function erroreCap(string $cap): ?string
{
    if (strlen($cap) !== 5 || !ctype_digit($cap)) {
        return 'Il CAP è formato da 5 cifre.';
    }
    return null;
}
```

Scrivi tu `erroreProvincia(string $sigla): ?string`: la sigla deve avere
esattamente 2 caratteri, entrambi lettere maiuscole. Il messaggio di errore
è `Scrivi la sigla della provincia, per esempio MI.`

<details>
<summary>Suggerimento</summary>

`ctype_upper($sigla)` restituisce `true` se tutti i caratteri sono lettere
maiuscole ASCII. Combinala con `strlen($sigla) !== 2`, come in `erroreCap()`.

</details>

### 4. Il nickname diverso da nome e cognome

Il requisito «il nickname deve essere diverso da nome e cognome» va reso
preciso: il confronto ignora maiuscole e minuscole e vieta anche nome e
cognome uniti senza spazi.

```php
function nicknameDiverso(string $nickname, string $nome, string $cognome): bool
{
    $nick = mb_strtolower($nickname);
    $vietati = [
        mb_strtolower($nome),
        mb_strtolower($cognome),
        mb_strtolower(str_replace(' ', '', $nome . $cognome)),
    ];
    return !in_array($nick, $vietati, true);
}
```

### 5. Lo script di prova

Crea `test-validatori.php`. Ogni caso contiene la descrizione, il risultato
ottenuto e quello atteso. Quando la funzione restituisce un messaggio, il
caso confronta `!== null` con `true`, così il test non dipende dal testo
esatto del messaggio.

```php
<?php
declare(strict_types=1);

require_once __DIR__ . '/validatori.php';

// [descrizione, risultato ottenuto, risultato atteso]
$casi = [
    ["erroreObbligatorio('')", erroreObbligatorio('') !== null, true],
    ["erroreObbligatorio('0')", erroreObbligatorio('0'), null],
    ["erroreLunghezza('Niccolò', 1, 7)", erroreLunghezza('Niccolò', 1, 7), null],
    ["erroreLunghezza('Niccolò', 1, 6)", erroreLunghezza('Niccolò', 1, 6) !== null, true],
    ["erroreCap('20121')", erroreCap('20121'), null],
    ["erroreCap('2012')", erroreCap('2012') !== null, true],
    ["erroreCap('2O121')", erroreCap('2O121') !== null, true],
    ["erroreProvincia('MI')", erroreProvincia('MI'), null],
    ["erroreProvincia('mi')", erroreProvincia('mi') !== null, true],
    ["nicknameDiverso('ada99', 'Ada', 'Rossi')", nicknameDiverso('ada99', 'Ada', 'Rossi'), true],
    ["nicknameDiverso('ROSSI', 'Ada', 'Rossi')", nicknameDiverso('ROSSI', 'Ada', 'Rossi'), false],
    ["nicknameDiverso('adarossi', 'Ada', 'Rossi')", nicknameDiverso('adarossi', 'Ada', 'Rossi'), false],
];

$superati = 0;
foreach ($casi as [$descrizione, $ottenuto, $atteso]) {
    $ok = $ottenuto === $atteso;
    $superati += $ok ? 1 : 0;
    printf("%s %s => %s\n", $ok ? 'OK' : 'KO', $descrizione, var_export($ottenuto, true));
}
printf("Casi superati: %d su %d\n", $superati, count($casi));
```

## Risultato atteso

```text
$ php www/cap05-esercizi/test-validatori.php
OK erroreObbligatorio('') => true
OK erroreObbligatorio('0') => NULL
...
OK nicknameDiverso('adarossi', 'Ada', 'Rossi') => false
Casi superati: 12 su 12
```

Se una riga è `KO`, confronta il valore ottenuto con quello atteso e
correggi la funzione, non il caso di prova.

## Consegna e criteri di completamento

- `validatori.php` con sei funzioni, nessuna delle quali usa `echo`.
- `test-validatori.php` con almeno i 12 casi indicati, tutti `OK`.
- Aggiungi due casi a tua scelta per `erroreProvincia()`, uno valido e uno
  non valido, scrivendo il risultato atteso **prima** di eseguire.

## Per andare oltre

1. Aggiungi `erroreLunghezza()` con argomenti nominati:
   `erroreLunghezza($nome, massimo: 50, minimo: 1)`. Funziona? Perché l'ordine
   non conta?
2. Prova a includere `validatori.php` due volte con `require`. Leggi l'errore
   e correggi con `require_once`.

---

[Esercizio precedente](01-la_scheda_del_nome.md) · [Esercizi del capitolo](README.md) · [Esercizio successivo](03-regex_per_i_dati_anagrafici.md)
