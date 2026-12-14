# 02 — Le espressioni regolari in PHP

Un CAP italiano è formato da cinque cifre; una sigla di provincia da due
lettere maiuscole. `filter_var()` non ha un filtro per questi formati. Un'**espressione
regolare** (*regular expression*, regex) descrive un formato con un
**pattern**: una stringa che dice quali caratteri sono ammessi, in che
ordine e quante volte.

## Le funzioni PCRE

PHP usa la libreria **PCRE2** (*Perl Compatible Regular Expressions*). Le
funzioni iniziano con `preg_`.

| Funzione | Scopo | Risultato |
|---|---|---|
| `preg_match($p, $s, $gruppi)` | Verifica se il pattern compare | `1`, `0` oppure `false` in caso di errore |
| `preg_match_all($p, $s, $gruppi)` | Conta e cattura tutte le occorrenze | Numero di occorrenze oppure `false` |
| `preg_replace($p, $sost, $s)` | Sostituisce le parti che corrispondono | Nuova stringa oppure `null` |
| `preg_split($p, $s)` | Divide il testo dove il pattern corrisponde | Array oppure `false` |
| `preg_quote($s, '~')` | Escapa i caratteri speciali di un testo da cercare | Stringa |
| `preg_last_error_msg()` | Descrive l'ultimo errore (PHP 8.0) | Stringa |

```php
<?php
var_dump(preg_match('/^[0-9]{5}$/', '20121')); // int(1)
var_dump(preg_match('/^[0-9]{5}$/', '2012'));  // int(0)
```

Confronta sempre con `=== 1`: `false` indica un pattern non valido e non
deve essere scambiato per «non corrisponde».

## Anatomia di un pattern PHP

```text
'~^[0-9]{5}$~u'
 │└───┬────┘│└─ modificatori
 │    │     └── delimitatore finale
 │    └──────── pattern
 └───────────── delimitatore iniziale
```

Il **delimitatore** può essere `/`, `~`, `#` o un altro carattere non
alfanumerico. Se il pattern contiene `/`, scegli `~` per non doverlo escapare.
Scrivi i pattern tra **apici singoli**, così PHP non interpreta `\` e `$`.

| Modificatore | Effetto |
|---|---|
| `u` | Tratta pattern e testo come UTF-8; necessario per `\p{...}` e per le lettere accentate |
| `i` | Ignora maiuscole e minuscole |
| `m` | `^` e `$` valgono anche a inizio e fine di ogni riga |
| `s` | Il punto `.` corrisponde anche all'a capo |
| `x` | Ignora gli spazi nel pattern e permette commenti |
| `D` | `$` corrisponde solo alla fine del testo, mai prima di un `\n` finale |

## Caratteri, classi e abbreviazioni

I **metacaratteri** `. ^ $ * + ? ( ) [ ] { } | \` hanno un significato
speciale; per cercarli come testo si fanno precedere da `\`, per esempio
`\.` per il punto.

| Elemento | Corrisponde a |
|---|---|
| `.` | Un carattere qualsiasi, tranne l'a capo |
| `[abc]`, `[^abc]` | Uno fra `a`, `b`, `c`; un carattere diverso da questi |
| `[a-z]`, `[A-Z]`, `[0-9]` | Un intervallo di caratteri |
| `\d`, `\D` | Una cifra; un carattere che non è una cifra |
| `\w`, `\W` | Lettera ASCII, cifra o `_`; il contrario |
| `\s`, `\S` | Uno spazio bianco (spazio, tab, a capo); il contrario |
| `\b` | Un confine di parola |
| `[[:alpha:]]`, `[[:digit:]]`, `[[:punct:]]` | Classi POSIX, usate dentro le quadre |
| `\p{L}`, `\p{Lu}`, `\p{Ll}` | Lettera di qualsiasi alfabeto, maiuscola, minuscola (con `u`) |
| `\p{N}`, `\p{P}` | Numero e punteggiatura Unicode (con `u`) |
| `\x{00E8}` | Il carattere Unicode U+00E8 (con `u`) |

Dentro le quadre il trattino indica un intervallo: per includerlo come
carattere mettilo all'inizio o alla fine, come in `[a-z_-]`.

## Quantificatori

| Quantificatore | Ripetizioni dell'elemento precedente |
|---|---|
| `?` | 0 oppure 1 |
| `*` | 0 o più |
| `+` | 1 o più |
| `{n}` | Esattamente n |
| `{n,}` | Almeno n |
| `{n,m}` | Da n a m |
| `{0,m}` | Al massimo m |

La forma abbreviata `{,m}` è riconosciuta solo da PCRE2 10.43 in poi, cioè da
PHP 8.4 con la libreria inclusa; nelle versioni precedenti viene letta come
testo. Scrivi sempre `{0,m}`.

I quantificatori sono **avidi**: prendono più caratteri possibile. Con un `?`
finale diventano **pigri**: `<.+?>` su `<b>x</b>` cattura solo `<b>`.

## Ancore: tutto il testo, non una parte

Senza ancore `preg_match('/[0-9]{5}/', 'abc201219xyz')` restituisce 1, perché
il pattern compare *dentro* il testo. Per validare un campo intero il pattern
va ancorato all'inizio e alla fine.

| Ancora | Posizione |
|---|---|
| `^` | Inizio del testo |
| `$` | Fine del testo **oppure prima di un `\n` finale** |
| `\A`, `\z` | Inizio e fine assoluti del testo |

```php
<?php
var_dump(preg_match('/^[0-9]{5}$/', "20121\n"));  // int(1): il \n finale passa!
var_dump(preg_match('/^[0-9]{5}\z/', "20121\n")); // int(0)
```

Per i dati di un form usa `\z` oppure il modificatore `D`, oppure applica
prima `trim()`, che rimuove l'a capo finale.

## Gruppi e alternative

Le parentesi tonde raggruppano e **catturano** una parte del testo; `|`
indica un'alternativa; `(?:...)` raggruppa senza catturare; `(?<nome>...)`
assegna un nome al gruppo.

```php
<?php
if (preg_match('~^(?<anno>\d{4})-(?<mese>\d{2})-(?<giorno>\d{2})\z~', '2026-12-12', $g) === 1) {
    echo $g['giorno'] . '/' . $g['mese'] . '/' . $g['anno']; // 12/12/2026
}
var_dump(preg_match('~^(?:MI|TO|RM)\z~', 'TO')); // int(1)
```

Una regex controlla la **forma**: `2026-02-30` rispetta il pattern della data
ma non esiste. Per le date usa `DateTimeImmutable::createFromFormat()` (vedi
la [guida 04 del capitolo 06](../06-Form_validation/04-validare_formati_numeri_date_e_scelte.md)).

## Pattern utili per un'anagrafica

| Dato | Pattern | Accetta | Rifiuta |
|---|---|---|---|
| CAP | `'~^[0-9]{5}\z~'` | `20121` | `2012`, `2O121` |
| Sigla provincia | `'~^[A-Z]{2}\z~'` | `MI` | `mi`, `MIL` |
| Username | `'~^[a-z0-9_]{3,20}\z~'` | `ada_99` | `Ada`, `ab` |
| Nome o cognome | `'~^\p{L}+(?:[ \'’-]\p{L}+)*\z~u'` | `Niccolò`, `D'Angelo`, `Anna Maria` | `Anna  Maria`, `R2D2` |
| Codice fiscale (forma) | `'~^[A-Z]{6}[0-9LMNPQRSTUV]{2}[ABCDEHLMPRST][0-9LMNPQRSTUV]{2}[A-Z][0-9LMNPQRSTUV]{3}[A-Z]\z~'` | `RSSMRA80A01F205X` | `rssmra80a01f205x` |
| Cellulare | `'~^\+?[0-9]{6,15}\z~'` (dopo aver tolto gli spazi) | `+393331234567` | `333-abc` |

Per le email non scrivere una regex: `filter_var($email, FILTER_VALIDATE_EMAIL)`
gestisce sottodomini e domini lunghi come `mario@studenti.scuola.it`. Per gli
indirizzi IP usa `FILTER_VALIDATE_IP`.

Una password robusta si controlla meglio con **più regex semplici**, una per
requisito, così il messaggio può dire che cosa manca:

```php
<?php
$mancanti = [];
if (preg_match('/\p{Lu}/u', $password) !== 1)       { $mancanti[] = 'una maiuscola'; }
if (preg_match('/\p{Ll}/u', $password) !== 1)       { $mancanti[] = 'una minuscola'; }
if (preg_match('/\d/', $password) !== 1)            { $mancanti[] = 'una cifra'; }
if (preg_match('/[^\p{L}\d]/u', $password) !== 1)   { $mancanti[] = 'un simbolo'; }
```

## Regex in PHP, in HTML e in JavaScript

L'attributo HTML `pattern` usa la sintassi delle regex JavaScript, è ancorato
automaticamente e non ha delimitatori. Un pattern semplice come
`[a-z0-9_]{3,20}` funziona in entrambi i linguaggi: conviene definirlo una
volta sola in PHP e usarlo sia nell'attributo sia in `preg_match`.

```php
<?php
const USERNAME_PATTERN = '[a-z0-9_]{3,20}';
$valido = preg_match('/^' . USERNAME_PATTERN . '\z/', $username) === 1;
?>
<input name="username" pattern="<?= htmlspecialchars(USERNAME_PATTERN) ?>">
```

I browser recenti compilano `pattern` con il flag JavaScript `v`: dentro le
quadre vanno escapati caratteri come `-`, `(`, `)`, `[`, `{`, `/` e `|`. Per
esempio scrivi `[\p{L} '\-]` invece di `[\p{L} '-]`.

> [!TIP]
> **Best practice**
> Usa la regex solo per il formato. Prima prova un filtro (`filter_var`), poi
> una regex ancorata con `\z` e il modificatore `u` quando il testo può
> contenere lettere non ASCII. Scrivi accanto al pattern una riga di
> commento e almeno un esempio accettato e uno rifiutato.

> [!NOTE]
> **Tip & Trick**
> Prova i pattern con l'[esempio 02](esempi/02-banco_di_prova_delle_regex.md)
> oppure su [regex101.com](https://regex101.com) scegliendo il motore
> «PCRE2 (PHP)». `preg_quote($testo, '~')` escapa un testo da cercare così
> com'è.

> [!WARNING]
> **Errori comuni**
> `preg_match('/[!@#$%^&*()_+<>/?]/', $p)` produce `Unknown modifier '?'`:
> la `/` dentro le quadre chiude il pattern. `preg_match` restituisce
> `false` e `!false` vale `true`, quindi un controllo scritto come
> `if (!preg_match(...))` rifiuta qualunque valore. Cambia delimitatore
> (`~...~`) e confronta con `!== 1`. Classi come `[\u0000-\u007F]` o
> `\p{Punct}` vengono da Java: in PHP scrivi `[\x{0000}-\x{007F}]` con `u`
> e `\p{P}` oppure `[[:punct:]]`.

**Prova tu.** Scrivi il pattern di una targa automobilistica italiana
(`AB123CD`: due lettere, tre cifre, due lettere). Prevedi l'esito per
`AB123CD`, `ab123cd`, `AB 123 CD` e `"AB123CD\n"`, poi verificalo.

## Esempio ed esercizio

- [Esempio 02 — Banco di prova delle regex](esempi/02-banco_di_prova_delle_regex.md)
- [Esercizio guidato 02 — Progettare e provare le regex](esercizi/02-progettare_e_provare_le_regex.md)

## Riferimenti

- [Manuale PHP: PCRE](https://www.php.net/manual/it/book.pcre.php)
- [Manuale PHP: sintassi dei pattern](https://www.php.net/manual/it/reference.pcre.pattern.syntax.php)
- [Manuale PHP: modificatori](https://www.php.net/manual/it/reference.pcre.pattern.modifiers.php)
- [MDN: attributo pattern](https://developer.mozilla.org/en-US/docs/Web/HTML/Attributes/pattern)

---

[Guida precedente](01-le_stringhe_in_php.md) · [Indice del capitolo](README.md) · [Guida successiva](03-le_funzioni_in_php.md)
