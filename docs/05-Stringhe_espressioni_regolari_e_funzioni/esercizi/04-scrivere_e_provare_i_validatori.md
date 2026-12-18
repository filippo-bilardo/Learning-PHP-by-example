# Esercizio guidato 04 — Scrivere e provare i validatori

Guida di riferimento: [03 — Le funzioni in PHP](../03-le_funzioni_in_php.md).
Esempio collegato: [04 — Libreria di funzioni di validazione](../esempi/04-libreria_di_funzioni_di_validazione.md).

## Scenario e obiettivo

Nel capitolo 06 realizzerai il form di **anagrafica utenti**. Prima
prepari la libreria di funzioni che controllerà i dati e uno script che la
verifica con una tabella di casi di prova. Le funzioni non stampano nulla:
restituiscono un messaggio di errore oppure `null`. I formati usano i
pattern progettati nell'[esercizio 03](03-progettare_e_provare_le_regex.md).

**Prerequisiti:** guide 01, 02 e 03; esercizio 03 completato.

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

Crea `validatori.php` con due funzioni di supporto che userai in tutte le
pagine: `h()` codifica un testo per l'HTML, `testoRicevuto()` legge un
campo di un form solo se è una stringa.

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

### 3. CAP e provincia con le regex

Trasforma in funzioni i pattern dell'esercizio 03. Il confronto `!== 1`
tratta come errore anche un `false` dovuto a un pattern sbagliato.

```php
function erroreCap(string $cap): ?string
{
    if (preg_match('/^[0-9]{5}\z/', $cap) !== 1) {
        return 'Il CAP è formato da 5 cifre.';
    }
    return null;
}
```

Scrivi tu `erroreProvincia(string $sigla): ?string`: la sigla deve avere
esattamente 2 lettere maiuscole. Il messaggio di errore è
`Scrivi la sigla della provincia, per esempio MI.`

<details>
<summary>Soluzione</summary>

```php
function erroreProvincia(string $sigla): ?string
{
    if (preg_match('/^[A-Z]{2}\z/', $sigla) !== 1) {
        return 'Scrivi la sigla della provincia, per esempio MI.';
    }
    return null;
}
```

</details>

### 4. Nome, cognome e codice fiscale

Il controllo del formato viene prima della lunghezza, che riusa
`erroreLunghezza()`: una funzione può chiamarne un'altra della stessa
libreria.

```php
function erroreNome(string $nome): ?string
{
    if (preg_match('/^\p{L}+(?: \p{L}+)*\z/u', $nome) !== 1) {
        return 'Usa solo lettere e singoli spazi.';
    }
    return erroreLunghezza($nome, 1, 50);
}

function erroreCognome(string $cognome): ?string
{
    if (preg_match('/^\p{L}+(?:[ \'’-]\p{L}+)*\z/u', $cognome) !== 1) {
        return 'Usa solo lettere, spazi, apostrofi e trattini.';
    }
    return erroreLunghezza($cognome, 1, 50);
}

function erroreCodiceFiscale(string $cf): ?string
{
    $pattern = '/^[A-Z]{6}[0-9LMNPQRSTUV]{2}[ABCDEHLMPRST][0-9LMNPQRSTUV]{2}[A-Z][0-9LMNPQRSTUV]{3}[A-Z]\z/';
    return preg_match($pattern, $cf) === 1 ? null : 'Il codice fiscale non ha un formato valido.';
}
```

### 5. Il cellulare: una funzione che normalizza

Il passo 3 dell'esercizio 03 normalizzava il cellulare dentro un ciclo.
Come funzione restituisce il numero normalizzato oppure `null`, così chi la
chiama ottiene in un colpo solo l'esito e il valore da salvare.

```php
// Restituisce il cellulare come 12 cifre con prefisso 39, oppure null.
function cellulareNormalizzato(string $cellulare): ?string
{
    $cifre = (string) preg_replace('/[\s+]/', '', $cellulare);
    if (preg_match('/^3[0-9]{9}\z/', $cifre) === 1) {
        $cifre = '39' . $cifre; // numero italiano senza prefisso
    }
    return preg_match('/^39[0-9]{10}\z/', $cifre) === 1 ? $cifre : null;
}
```

### 6. Il nickname diverso da nome e cognome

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

### 7. Lo script di prova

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
    ["erroreNome('Anna Maria')", erroreNome('Anna Maria'), null],
    ["erroreNome('Anna2')", erroreNome('Anna2') !== null, true],
    ["erroreCognome(\"D'Angelo\")", erroreCognome("D'Angelo"), null],
    ["erroreCognome('Rossi-Bianchi')", erroreCognome('Rossi-Bianchi'), null],
    ["erroreCodiceFiscale('RSSMRA80A01F205X')", erroreCodiceFiscale('RSSMRA80A01F205X'), null],
    ["erroreCodiceFiscale('RSSMRA80A01F205')", erroreCodiceFiscale('RSSMRA80A01F205') !== null, true],
    ["cellulareNormalizzato('333 123 4567')", cellulareNormalizzato('333 123 4567'), '393331234567'],
    ["cellulareNormalizzato('+39 333 1234567')", cellulareNormalizzato('+39 333 1234567'), '393331234567'],
    ["cellulareNormalizzato('12345')", cellulareNormalizzato('12345'), null],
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
OK cellulareNormalizzato('12345') => NULL
Casi superati: 21 su 21
```

Se una riga è `KO`, confronta il valore ottenuto con quello atteso e
correggi la funzione, non il caso di prova.

## Consegna e criteri di completamento

- `validatori.php` con undici funzioni, nessuna delle quali usa `echo`.
- `test-validatori.php` con almeno i 21 casi indicati, tutti `OK`.
- Aggiungi due casi a tua scelta per `erroreProvincia()`, uno valido e uno
  non valido, scrivendo il risultato atteso **prima** di eseguire.

## Per andare oltre

1. Aggiungi `erroreLunghezza()` con argomenti nominati:
   `erroreLunghezza($nome, massimo: 50, minimo: 1)`. Funziona? Perché l'ordine
   non conta?
2. Prova a includere `validatori.php` due volte con `require`. Leggi l'errore
   e correggi con `require_once`.
3. Riscrivi `erroreCap()` senza regex, con `strlen()` e `ctype_digit()`.
   Esegui di nuovo le prove: se restano tutte `OK`, la riscrittura non ha
   cambiato il comportamento. È il vantaggio di avere i casi di prova.
4. Aggiungi `cellulareNormalizzato('0039 333 1234567')` ai casi e modifica la
   funzione perché accetti anche il prefisso `0039`.

---

[Esercizio precedente](03-progettare_e_provare_le_regex.md) · [Esercizi del capitolo](README.md) · [Esercizio successivo](05-riorganizzare_una_pagina_mescolata.md)
