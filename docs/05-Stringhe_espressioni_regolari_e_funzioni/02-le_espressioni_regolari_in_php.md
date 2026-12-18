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
| `\w`, `\W` | Lettera, cifra o `_` (senza `u` solo lettere ASCII); il contrario |
| `\s`, `\S` | Uno spazio bianco (spazio, tab, a capo); il contrario |
| `\b` | Un confine di parola |
| `[[:alpha:]]`, `[[:digit:]]`, `[[:punct:]]` | Classi POSIX, usate dentro le quadre |
| `\p{L}`, `\p{Lu}`, `\p{Ll}` | Lettera di qualsiasi alfabeto, maiuscola, minuscola (con `u`) |
| `\p{N}`, `\p{P}` | Numero e punteggiatura Unicode (con `u`) |
| `\x{00E8}` | Il carattere Unicode U+00E8 (con `u`) |

Dentro le quadre il trattino indica un intervallo: per includerlo come
carattere mettilo all'inizio o alla fine, come in `[a-z_-]`.

### Esempi con le classi

`preg_match_all()` restituisce tutte le parti che corrispondono: è il modo più
rapido per vedere che cosa «prende» una classe.

```php
<?php
$testo = 'Ordine n. 42 del 12/03: 3 penne, 10 quaderni.';
preg_match_all('/\d+/', $testo, $m);
print_r($m[0]); // [42, 12, 03, 3, 10]

preg_match_all('/[aeiou]/i', 'Ciao Ada', $m);
echo implode(',', $m[0]); // i,a,o,A,a

preg_match_all('/\w+/', 'Più città', $m);   // senza u
print_r($m[0]); // [Pi, citt]
preg_match_all('/\p{L}+/u', 'Più città', $m); // con u
print_r($m[0]); // [Più, città]
```

- `\d+` legge «una o più cifre»: ogni gruppo di cifre consecutive è una
  corrispondenza, quindi `12/03` produce due numeri distinti, `12` e `03`.
- `[aeiou]` è **un solo** carattere fra quelli elencati; il modificatore `i`
  fa accettare anche `A`.
- Senza `u` il motore lavora sui byte: `ù` e `à` occupano due byte ciascuna e
  non sono riconosciute come lettere, così la parola si spezza. Con `u` e
  `\p{L}` (o `\w`) le lettere accentate sono lettere a tutti gli effetti.

Il punto è un metacarattere: `'/^3.14\z/'` accetta anche `3x14`, perché `.`
vale «un carattere qualsiasi». Per il punto vero scrivi `\.`, come in
`'/^3\.14\z/'`. Anche la lunghezza dipende da `u`: `'/^.{5}\z/'` rifiuta
`città` (6 byte), `'/^.{5}\z/u'` la accetta (5 caratteri).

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

Un quantificatore si applica solo all'elemento che lo precede: in `colou?re?`
sono facoltative la `u` e la `e` finale, non le parole intere.

```php
<?php
var_dump(preg_match('/^colou?re?\z/', 'colore'));  // int(1)
var_dump(preg_match('/^colou?re?\z/', 'color'));   // int(1)
var_dump(preg_match('/^colou?re?\z/', 'colouur')); // int(0): al massimo una u

var_dump(preg_match('/^a*\z/', ''));  // int(1): * accetta zero ripetizioni
var_dump(preg_match('/^a+\z/', ''));  // int(0): + ne richiede almeno una
```

La differenza fra `*` e `+` conta nella validazione: `'/^[0-9]*\z/'` accetta
anche il campo vuoto, `'/^[0-9]+\z/'` no.

I quantificatori sono **avidi**: prendono più caratteri possibile. Con un `?`
finale diventano **pigri** e si fermano alla prima occasione.

```php
<?php
preg_match('/<.+>/', '<b>Ciao</b>', $m);
echo $m[0]; // <b>Ciao</b>: .+ arriva fino all'ultimo >
preg_match('/<.+?>/', '<b>Ciao</b>', $m);
echo $m[0]; // <b>: .+? si ferma al primo >
```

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

| Testo | `/[0-9]{5}/` | `/^[0-9]{5}\z/` |
|---|---|---|
| `20121` | 1 | 1 |
| `abc20121` | 1 | 0 |
| `201219` | 1 | 0 |

Il pattern senza ancore risponde alla domanda «il testo **contiene** cinque
cifre?», quello ancorato a «il testo **è** formato da cinque cifre?». Nella
validazione serve quasi sempre la seconda.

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

I gruppi senza nome si leggono per numero: `$g[0]` è l'intera corrispondenza,
`$g[1]` il primo gruppo, `$g[2]` il secondo e così via.

```php
<?php
preg_match('~^(\d{2})/(\d{2})/(\d{4})\z~', '25/12/2026', $g);
// $g = ['25/12/2026', '25', '12', '2026']
```

Un quantificatore dopo un gruppo ripete il gruppo intero, e `|` separa
alternative che possono essere lunghe più di un carattere:

```php
<?php
var_dump(preg_match('/^ab+\z/', 'abab'));   // int(0): si ripete solo la b
var_dump(preg_match('/^(ab)+\z/', 'abab')); // int(1): si ripete «ab»
var_dump(preg_match('/^(?:Sig|Sig\.ra|Dott)\z/', 'Sig.ra')); // int(1)
```

Per scegliere fra singoli caratteri una classe è più semplice: `gatt[oiae]`
equivale a `gatt(o|i|a|e)`.

Una regex controlla la **forma**: `2026-02-30` rispetta il pattern della data
ma non esiste. Per le date usa `DateTimeImmutable::createFromFormat()` (vedi
la [guida 04 del capitolo 06](../06-Form_validation/04-validare_formati_numeri_date_e_scelte.md)).

## Costruire un pattern passo per passo

Un pattern si scrive come un programma: si parte dai casi da accettare e da
rifiutare, si costruisce un pezzo alla volta e si prova a ogni passo.

### Esempio: nome o cognome

Casi da accettare: `Ada`, `Niccolò`, `D'Angelo`, `Anna Maria`, `De Luca-Rossi`.
Casi da rifiutare: `R2D2`, `Anna  Maria` (due spazi), `Maria-` (trattino finale),
la stringa vuota.

1. **Una parola di sole lettere**, accentate comprese: `\p{L}+` con il
   modificatore `u`. Accetta `Ada` e `Niccolò`, rifiuta `R2D2`.
2. **Un separatore seguito da un'altra parola**: `[ '’-]\p{L}+`. Il
   separatore è uno solo (spazio, apostrofo dritto o tipografico, trattino) e
   dopo deve esserci almeno una lettera, quindi `Maria-` e `Anna  Maria` non
   passano.
3. **Il secondo pezzo può ripetersi zero o più volte**: lo si racchiude in un
   gruppo non catturante con `*`, cioè `(?:[ '’-]\p{L}+)*`.
4. **Ancore e modificatore**: `^` all'inizio, `\z` alla fine, `u` perché il
   testo è UTF-8.

```php
<?php
$pattern = '~^\p{L}+(?:[ \'’-]\p{L}+)*\z~u';
//           ││     │  │             ││  └── testo UTF-8
//           ││     │  │             │└── fine assoluta del testo
//           ││     │  │             └── il gruppo zero o più volte
//           ││     │  └── un separatore, poi lettere
//           ││     └── gruppo che non cattura
//           │└── prima parola: una o più lettere
//           └── inizio del testo
foreach (['Niccolò', "D'Angelo", 'Anna Maria', 'Anna  Maria', 'R2D2', 'Maria-'] as $n) {
    echo $n . ' → ' . preg_match($pattern, $n) . PHP_EOL;
}
```

```text
Niccolò → 1
D'Angelo → 1
Anna Maria → 1
Anna  Maria → 0
R2D2 → 0
Maria- → 0
```

Il pattern è tra apici singoli, quindi l'apostrofo interno si scrive `\'`.

### Esempio: leggere il codice fiscale

Un pattern lungo si legge spezzandolo nei suoi blocchi:

| Blocco | Significato | In `RSSMRA80A01F205X` |
|---|---|---|
| `[A-Z]{6}` | Tre lettere del cognome e tre del nome | `RSSMRA` |
| `[0-9LMNPQRSTUV]{2}` | Anno: cifre o lettere che le sostituiscono in caso di omonimia | `80` |
| `[ABCDEHLMPRST]` | Mese: solo le 12 lettere usate | `A` (gennaio) |
| `[0-9LMNPQRSTUV]{2}` | Giorno (più 40 per le donne) | `01` |
| `[A-Z][0-9LMNPQRSTUV]{3}` | Codice del comune | `F205` (Milano) |
| `[A-Z]` | Carattere di controllo | `X` |

Il pattern controlla la forma, non il carattere di controllo né l'esistenza
del codice: `RSSMRA80A01F205A` passa ugualmente.

L'[esempio 03](esempi/03-regex_per_il_codice_fiscale.md) riprende questo
pattern: lo confronta con lo stesso controllo scritto senza regex, mostra
quattro modi equivalenti di scriverlo e lo completa con il codice che
verifica il giorno e il carattere di controllo.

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

La stessa regola si può scrivere in un'unica regex con i **lookahead**
`(?=...)`: ogni lookahead controlla una condizione senza consumare caratteri,
poi `.{8,}` verifica la lunghezza. È compatta ma il messaggio non può dire che
cosa manca.

```php
<?php
$pattern = '/^(?=.*\p{Lu})(?=.*\p{Ll})(?=.*\d).{8,}\z/u';
// Segreta1 → 1   segreta1 → 0 (manca la maiuscola)
// Segreta  → 0 (manca la cifra)   Se1 → 0 (troppo corta)
```

## Cercare, sostituire e dividere: esempi commentati

### Estrarre tutte le occorrenze con `preg_match_all()`

```php
<?php
$post = 'Studio #php e #regex con #PHP8';
$n = preg_match_all('/#(\w+)/', $post, $m);
echo $n;          // 3
print_r($m[0]);   // [#php, #regex, #PHP8]: corrispondenze intere
print_r($m[1]);   // [php, regex, PHP8]: primo gruppo
```

Con `PREG_SET_ORDER` i risultati sono organizzati per corrispondenza, comodo
insieme ai gruppi con nome:

```php
<?php
$voti = 'Ada:8, Bruno:6, Carla:9';
preg_match_all('/(?<nome>\p{L}+):(?<voto>\d+)/u', $voti, $m, PREG_SET_ORDER);
foreach ($m as $riga) {
    echo $riga['nome'] . ' ha preso ' . $riga['voto'] . PHP_EOL;
}
// Ada ha preso 8 / Bruno ha preso 6 / Carla ha preso 9
```

### Sostituire con `preg_replace()`

```php
<?php
// 1. Normalizzare gli spazi: ogni sequenza di spazi, tab o a capo diventa uno spazio
echo trim(preg_replace('/\s+/', ' ', "  Anna   Maria\t Rossi  ")); // Anna Maria Rossi

// 2. Tenere solo cifre e +
echo preg_replace('/[^0-9+]/', '', '+39 333-123 45 67'); // +393331234567

// 3. Riordinare con i riferimenti ai gruppi: $1, $2, $3
echo preg_replace('~^(\d{4})-(\d{2})-(\d{2})\z~', '$3/$2/$1', '2026-12-18'); // 18/12/2026

// 4. Mascherare: ogni cifra seguita da almeno altre tre cifre diventa *
echo preg_replace('/\d(?=\d{3})/', '*', '3331234567'); // *******567

// 5. Più pattern in sequenza: uno slug per un URL
echo preg_replace(['/\s+/', '/[^a-z0-9-]/'], ['-', ''], strtolower('Guida PHP: le Regex!'));
// guida-php-le-regex
```

- Nell'esempio 2 la classe negata `[^0-9+]` indica che cosa **togliere**:
  tutto ciò che non è una cifra o il `+`.
- Nella stringa di sostituzione `$1` è il testo catturato dal primo gruppo;
  la sostituzione va tra apici singoli, altrimenti PHP cercherebbe una
  variabile `$1`.
- Nell'esempio 4 il lookahead `(?=\d{3})` controlla che seguano tre cifre ma
  non le consuma: le ultime tre restano visibili.
- Con array di pattern le sostituzioni avvengono in ordine: prima gli spazi
  diventano trattini, poi si eliminano gli altri simboli.

Quando la sostituzione dipende dal testo trovato si usa
`preg_replace_callback()`, che passa ogni corrispondenza a una funzione:

```php
<?php
echo preg_replace_callback('/\d+/', fn (array $m): string => (string) ($m[0] * 2), '3 penne e 10 quaderni');
// 6 penne e 20 quaderni
```

### Dividere con `preg_split()`

`explode()` divide su un separatore fisso; `preg_split()` su un separatore
descritto da un pattern.

```php
<?php
print_r(preg_split('/\s*[,;]\s*/', 'mele, pere ;banane,  kiwi'));
// [mele, pere, banane, kiwi]: virgola o punto e virgola, con spazi qualsiasi

print_r(preg_split('/\s*,\s*/', 'a, ,b,', -1, PREG_SPLIT_NO_EMPTY));
// [a, b]: senza la costante resterebbero elementi vuoti

print_r(preg_split('/\R/', "uno\r\ndue\ntre"));
// [uno, due, tre]: \R è qualunque a capo, Windows (\r\n) o Linux (\n)
```

### Cercare un testo dato con `preg_quote()`

Se il testo da cercare arriva dall'utente, i suoi metacaratteri vanno
neutralizzati prima di inserirlo nel pattern:

```php
<?php
$cerca = 'costo (euro)?';
echo preg_quote($cerca, '~'); // costo \(euro\)\?
var_dump(preg_match('~' . preg_quote($cerca, '~') . '~i', 'Qual è il COSTO (EURO)?')); // int(1)
```

Senza `preg_quote()` le parentesi diventerebbero un gruppo e `?` un
quantificatore: il pattern cercherebbe `costo ` seguito facoltativamente da `euro`, senza parentesi.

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
- [Esempio 03 — Il codice fiscale: tante regex, meno codice](esempi/03-regex_per_il_codice_fiscale.md)
- [Esercizio guidato 03 — Progettare e provare le regex](esercizi/03-progettare_e_provare_le_regex.md)

## Riferimenti

- [Manuale PHP: PCRE](https://www.php.net/manual/it/book.pcre.php)
- [Manuale PHP: sintassi dei pattern](https://www.php.net/manual/it/reference.pcre.pattern.syntax.php)
- [Manuale PHP: modificatori](https://www.php.net/manual/it/reference.pcre.pattern.modifiers.php)
- [MDN: attributo pattern](https://developer.mozilla.org/en-US/docs/Web/HTML/Attributes/pattern)

---

[Guida precedente](01-le_stringhe_in_php.md) · [Indice del capitolo](README.md) · [Guida successiva](03-le_funzioni_in_php.md)
