# Esercizio guidato 03 — Regex per i dati anagrafici

Guida di riferimento: [03 — Le espressioni regolari in PHP](../03-le_espressioni_regolari_in_php.md).
Esempio collegato: [03 — Banco di prova delle regex](../esempi/03-banco_di_prova_delle_regex.md).

## Scenario e obiettivo

La libreria dell'[esercizio 02](02-scrivere_e_provare_i_validatori.md)
controlla CAP e provincia con `ctype_digit()` e `ctype_upper()`. Per nome,
cognome, codice fiscale e cellulare servono formati più ricchi. In questo
esercizio progetti i pattern con il banco di prova, poi li aggiungi alla
libreria e li verifichi con nuovi casi.

**Prerequisiti:** guida 03, esercizio 02 completato.

## Ambiente e file

| Voce | Valore |
|---|---|
| Strumento di progettazione | `http://127.0.0.1:8000/05-form-validation/esempi/03-regex.php` |
| File da modificare | `www/cap05-esercizi/validatori.php` e `www/cap05-esercizi/test-validatori.php` |
| Esecuzione delle prove | `php www/cap05-esercizi/test-validatori.php` |

## Passi guidati

### 1. Progetta i pattern nel banco di prova

Per ogni riga della tabella incolla il pattern nel banco di prova e le
stringhe di prova, una per riga. Annota l'esito prima di premere «Prova».

| Dato | Pattern | Devono dare 1 | Devono dare 0 |
|---|---|---|---|
| CAP | `/^[0-9]{5}\z/` | `20121`, `00100` | `2012`, `2O121`, `20121 ` |
| Provincia | `/^[A-Z]{2}\z/` | `MI`, `RM` | `mi`, `MIL`, `M1` |
| Nome | `/^\p{L}+(?: \p{L}+)*\z/u` | `Anna`, `Anna Maria`, `Niccolò` | `Anna  Maria`, `Anna2`, ` Anna` |
| Cognome | `/^\p{L}+(?:[ \'’-]\p{L}+)*\z/u` | `Rossi`, `D'Angelo`, `Rossi-Bianchi`, `De Luca` | `Rossi--Bianchi`, `'Angelo` |
| Codice fiscale | `/^[A-Z]{6}[0-9LMNPQRSTUV]{2}[ABCDEHLMPRST][0-9LMNPQRSTUV]{2}[A-Z][0-9LMNPQRSTUV]{3}[A-Z]\z/` | `RSSMRA80A01F205X` | `RSSMRA80A01F205`, `RSSMRA80Z01F205X` |
| Cellulare (12 cifre con 39) | `/^39[0-9]{10}\z/` | `393331234567` | `3331234567`, `39333123456` |

Nel banco di prova il campo «pattern» vuole il pattern completo, così come lo
scrivi in PHP ma **senza** gli apici esterni: per il cognome scrivi
`/^\p{L}+(?:[ '’-]\p{L}+)*\z/u`.

Poi fai tre esperimenti e annota che cosa succede:

1. togli il modificatore `u` dal pattern del nome e prova `Niccolò`;
2. sostituisci `\z` con `$` nel CAP e prova con la casella «a capo» attiva;
3. togli `^` e `\z` dal CAP e prova `abc201219xyz`.

### 2. Riscrivi CAP e provincia con preg_match

In `validatori.php` sostituisci i corpi delle due funzioni. Il confronto
`!== 1` tratta come errore anche un `false` dovuto a un pattern sbagliato.

```php
function erroreCap(string $cap): ?string
{
    if (preg_match('/^[0-9]{5}\z/', $cap) !== 1) {
        return 'Il CAP è formato da 5 cifre.';
    }
    return null;
}

function erroreProvincia(string $sigla): ?string
{
    if (preg_match('/^[A-Z]{2}\z/', $sigla) !== 1) {
        return 'Scrivi la sigla della provincia, per esempio MI.';
    }
    return null;
}
```

Esegui `test-validatori.php`: i 12 casi dell'esercizio 02 devono restare `OK`.
È la prova che la riscrittura non ha cambiato il comportamento.

### 3. Nome, cognome e codice fiscale

Aggiungi in fondo a `validatori.php` le nuove funzioni. Il controllo del
formato viene prima della lunghezza, che riusa `erroreLunghezza()`.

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

Nel pattern del cognome l'apostrofo è preceduto da `\` perché la stringa PHP
è delimitata da apici singoli.

### 4. Il cellulare: normalizzare, poi validare

La specifica chiede di memorizzare il cellulare come 12 cifre con il
prefisso `39`. L'utente però può scrivere `333 123 4567` oppure
`+39 333 1234567`. La funzione toglie spazi e `+`, aggiunge il prefisso a un
numero di 10 cifre che inizia con 3 e solo alla fine controlla il formato.

```php
// Restituisce il cellulare come 12 cifre con prefisso 39, oppure null.
function cellulareNormalizzato(string $cellulare): ?string
{
    $cifre = str_replace([' ', '+'], '', $cellulare);
    if (preg_match('/^3[0-9]{9}\z/', $cifre) === 1) {
        $cifre = '39' . $cifre; // numero italiano senza prefisso
    }
    return preg_match('/^39[0-9]{10}\z/', $cifre) === 1 ? $cifre : null;
}
```

### 5. Aggiungi i casi di prova

In `test-validatori.php` aggiungi queste righe in fondo all'array `$casi`.

```php
    ["erroreNome('Anna Maria')", erroreNome('Anna Maria'), null],
    ["erroreNome('Anna2')", erroreNome('Anna2') !== null, true],
    ["erroreCognome(\"D'Angelo\")", erroreCognome("D'Angelo"), null],
    ["erroreCognome('Rossi-Bianchi')", erroreCognome('Rossi-Bianchi'), null],
    ["erroreCodiceFiscale('RSSMRA80A01F205X')", erroreCodiceFiscale('RSSMRA80A01F205X'), null],
    ["erroreCodiceFiscale('RSSMRA80A01F205')", erroreCodiceFiscale('RSSMRA80A01F205') !== null, true],
    ["cellulareNormalizzato('333 123 4567')", cellulareNormalizzato('333 123 4567'), '393331234567'],
    ["cellulareNormalizzato('+39 333 1234567')", cellulareNormalizzato('+39 333 1234567'), '393331234567'],
    ["cellulareNormalizzato('12345')", cellulareNormalizzato('12345'), null],
```

## Risultato atteso

```text
$ php www/cap05-esercizi/test-validatori.php
...
Casi superati: 21 su 21
```

## Consegna e criteri di completamento

- La tabella del passo 1 con l'esito previsto e quello osservato per ogni
  stringa, più le osservazioni sui tre esperimenti.
- `validatori.php` con le nuove funzioni e `test-validatori.php` con 21 casi
  `OK`.
- Una frase che spiega perché il pattern del codice fiscale non basta a dire
  che un codice è corretto (suggerimento: carattere di controllo, data,
  comune).

## Per andare oltre

1. Aggiungi `cellulareNormalizzato('0039 333 1234567')`: che cosa restituisce?
   Modifica la funzione perché accetti anche il prefisso `0039`.
2. Scrivi una funzione che rimuove da uno username tutti i caratteri diversi
   da `a-z`, `0-9` e `_` con `preg_replace('/[^a-z0-9_]/', '', $username)` e
   usala nella scheda dell'[esercizio 01](01-la_scheda_del_nome.md).

---

[Esercizio precedente](02-scrivere_e_provare_i_validatori.md) · [Esercizi del capitolo](README.md) · [Esercizio successivo](04-form_anagrafico_in_html5.md)
