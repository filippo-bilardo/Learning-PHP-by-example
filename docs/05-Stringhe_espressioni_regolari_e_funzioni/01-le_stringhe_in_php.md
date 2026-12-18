# 01 — Le stringhe in PHP

Ogni valore inviato da un form arriva a PHP come **stringa**: il nome, l'età,
la data di nascita, perfino il valore di una checkbox. Prima di validare un
dato bisogna quindi saperlo misurare, confrontare, cercare, trasformare e
stampare in modo sicuro. Questa guida presenta le stringhe in modo completo:
come sono fatte, come si scrivono nel codice, come si convertono e quali
funzioni servono davvero nella validazione.

**Obiettivi.** Al termine della guida saprai:

- spiegare la differenza fra byte e caratteri in una stringa UTF-8;
- scegliere fra apici singoli, doppi apici, heredoc e nowdoc;
- prevedere il risultato di concatenazioni, conversioni e confronti;
- usare le funzioni sulle stringhe per misurare, cercare, estrarre,
  sostituire, dividere e formattare testo;
- applicare le funzioni `mb_` quando il testo contiene lettere accentate.

## 1. Che cos'è una stringa

In PHP una stringa è una **sequenza di byte**. PHP non sa quale alfabeto
quei byte rappresentino: lo decide la **codifica** usata da chi scrive e da
chi legge. Le pagine del corso usano **UTF-8**, la codifica standard del web,
in cui un carattere occupa da 1 a 4 byte.

| Carattere | Byte in UTF-8 | `bin2hex()` |
|---|---|---|
| `A` | 1 | `41` |
| `è` | 2 | `c3a8` |
| `€` | 3 | `e282ac` |
| `😀` | 4 | `f09f9880` |

Le lettere inglesi, le cifre e la punteggiatura di base occupano un byte,
come nella vecchia codifica ASCII. Le lettere accentate italiane ne occupano
due. Per questo esistono due modi di misurare una stringa.

```php
<?php
$nome = 'Niccolò';
var_dump(strlen($nome));     // int(8): byte
var_dump(mb_strlen($nome));  // int(7): caratteri
var_dump(bin2hex('ò'));      // string(4) "c3b2"
```

Le funzioni «classiche» (`strlen`, `substr`, `strtoupper`, `strpos`…)
lavorano sui **byte**. Le funzioni con prefisso `mb_` (*multibyte*)
dell'estensione **mbstring** lavorano sui **caratteri**. mbstring è presente
in XAMPP e nell'immagine Codespaces del corso; se una funzione `mb_` risulta
non definita, l'estensione va abilitata in `php.ini` (vedi il
[capitolo 02](../02-Ambiente_di_sviluppo/03-configurazione_php_ini.md)) e
`function_exists('mb_strlen')` permette di verificarlo da codice.

Le stringhe PHP sono **binary safe**: possono contenere qualunque byte,
compreso il byte nullo `\0`. Non esiste un limite pratico di lunghezza oltre
alla memoria disponibile.

## 2. Quoting: delimitare una stringa nel codice

Il **quoting** è il modo in cui si delimita una stringa nel codice: quali
caratteri ne segnano l'inizio e la fine, e come PHP tratta ciò che sta in
mezzo. PHP offre quattro sintassi per i letterali stringa: apici singoli,
doppi apici, heredoc e nowdoc.

### Apici singoli

Il testo tra apici singoli è quasi sempre **letterale**: le variabili non
vengono sostituite e le sequenze di escape non vengono interpretate. Le sole
eccezioni sono `\'` (apostrofo) e `\\` (backslash).

```php
<?php
$nome = 'Ada';
echo 'Ciao $nome\n';      // Ciao $nome\n
echo 'L\'auto di Ada';    // L'auto di Ada
echo 'C:\\cartella';      // C:\cartella
```

Gli apici singoli sono la scelta naturale per testi fissi, chiavi di array e
pattern delle espressioni regolari, dove `\` e `$` devono restare come sono.

### Doppi apici e interpolazione

Tra doppi apici PHP **interpola** le variabili, cioè le sostituisce con il
loro valore, e interpreta le sequenze di escape.

```php
<?php
$nome = 'Ada';
$utente = ['nome' => 'Ada', 'eta' => 16];

echo "Ciao $nome\n";                 // variabile semplice
echo "Ciao {$nome}!\n";              // le graffe delimitano il nome
echo "Hai $utente[eta] anni\n";      // chiave senza apici: solo in questa forma
echo "Ciao {$utente['nome']}\n";     // forma consigliata per gli array
echo "Totale: {$utente['eta']}0\n";  // le graffe evitano ambiguità: "160"
```

La forma con le graffe `{$...}` funziona con qualunque espressione che inizi
con `$`: elementi di array, proprietà di oggetti, chiamate di metodo. Non
valuta invece funzioni o calcoli: `"{strlen($nome)}"` non funziona. In quel
caso si concatena. La forma `"${nome}"` è deprecata da PHP 8.2.

### Sequenze di escape

Il backslash `\` introduce una **sequenza di escape**, cioè una coppia di
caratteri che ne rappresenta un altro. Valgono tra doppi apici e in heredoc.

| Sequenza | Significato |
|---|---|
| `\n` | A capo (line feed, LF) |
| `\r` | Ritorno carrello (CR); Windows usa la coppia `\r\n` |
| `\t` | Tabulazione orizzontale |
| `\v` | Tabulazione verticale |
| `\f` | Avanzamento pagina (form feed) |
| `\e` | Carattere di escape (ESC), usato nei terminali |
| `\0` | Byte nullo |
| `\\` | Backslash |
| `\$` | Dollaro, senza interpolazione |
| `\"` | Virgolette doppie |
| `\x41`, `\101` | Byte in esadecimale o in ottale (`A`) |
| `\u{e8}` | Carattere Unicode U+00E8 (`è`), da PHP 7.0 |

Dentro i doppi apici l'apostrofo non richiede escape: `"L'auto è
\"rossa\""`. Dentro gli apici singoli si escapa l'apostrofo, non le
virgolette doppie: `'Il "codice" dell\'auto'`.

### Heredoc

Heredoc scrive un testo su più righe senza preoccuparsi di apici e
virgolette. Si comporta come una stringa tra doppi apici: interpola le
variabili e interpreta gli escape.

```php
<?php
$nome = 'Ada';
$corso = 'PHP';
$messaggio = <<<TESTO
    Gentile {$nome},
    la tua iscrizione al laboratorio "$corso" è confermata.
    TESTO;

echo $messaggio;
```

Regole da ricordare:

- l'identificatore (`TESTO`) segue `<<<` ed è scritto di solito in maiuscolo;
- il marcatore di chiusura è lo stesso identificatore, da solo sulla riga;
- da PHP 7.3 il marcatore può essere indentato: PHP toglie da ogni riga la
  stessa indentazione del marcatore, e dopo il marcatore può seguire altro
  codice, per esempio `);` quando l'heredoc è un argomento;
- `<<<"TESTO"` con le virgolette è equivalente a `<<<TESTO`.

Heredoc è comodo per generare blocchi di HTML. I valori che vengono
dall'utente vanno però codificati **prima** di inserirli, perché
l'interpolazione non applica alcuna protezione.

```php
<?php
$nomeHtml = htmlspecialchars($nome, ENT_QUOTES, 'UTF-8');
echo <<<HTML
    <p class="saluto">Benvenuto, <strong>{$nomeHtml}</strong>.</p>
    HTML;
```

### Nowdoc

Nowdoc è l'equivalente di heredoc per le stringhe tra apici singoli: nessuna
interpolazione, nessun escape. L'identificatore è racchiuso tra apici.

```php
<?php
$esempio = <<<'CODICE'
    $nome = 'Ada';
    echo "Ciao $nome\n";
    CODICE;
echo $esempio; // stampa il codice così com'è
```

### Quale quoting scegliere

| Situazione | Sintassi consigliata |
|---|---|
| Testo fisso, chiave di array, pattern regex | Apici singoli |
| Messaggio breve con una o due variabili | Doppi apici con `{$...}` |
| Blocco di testo o di HTML su più righe con variabili | Heredoc |
| Blocco di testo da riportare letteralmente (codice, modelli) | Nowdoc |

## 3. Concatenare

L'operatore di concatenazione è il punto `.`; `.=` aggiunge in coda a una
variabile. A differenza di JavaScript, `+` non concatena: è sempre una somma.

```php
<?php
$riga = 'Nome: ' . $nome;
$riga .= ' (' . strlen($nome) . ' byte)';
echo $riga;           // Nome: Ada (3 byte)
var_dump('3' + '4');  // int(7)
var_dump('3' . '4');  // string(2) "34"
```

Da PHP 8.0 `+` e `-` hanno la precedenza su `.`: `"Somma: " . 1 + 2` vale
`"Somma: 3"`. Nelle versioni precedenti valeva `"Somma: 1" + 2`, con un
risultato diverso. Le parentesi rendono esplicita l'intenzione:
`"Somma: " . (1 + 2)`.

Per comporre un testo da molti pezzi spesso è più leggibile `sprintf()` o
`implode()` (paragrafo 6).

## 4. Conversioni e stringhe numeriche

### Da altri tipi a stringa

PHP converte automaticamente un valore in stringa quando serve, per esempio
con `echo` o con `.`. Il cast esplicito è `(string) $valore` oppure
`strval($valore)`.

| Valore | `(string)` |
|---|---|
| `42` | `"42"` |
| `3.5` | `"3.5"` |
| `true` | `"1"` |
| `false` | `""` (stringa vuota) |
| `null` | `""` |
| `[1, 2]` | `"Array"` con un warning: un array non si converte in testo |

La conversione di `false` e `null` in stringa vuota spiega perché un
`echo` di un risultato `false` non mostra nulla: per esaminare un valore
usa `var_dump()`.

### Da stringa a numero

Una **stringa numerica** contiene un numero, eventualmente circondato da
spazi: `"12"`, `" 12"`, `"12 "`, `"-3.5"`, `"1e3"`. PHP la converte senza
avvisi nelle operazioni aritmetiche.

```php
<?php
var_dump('12' + 1);     // int(13)
var_dump(' 12 ' + 1);   // int(13)
var_dump('12abc' + 1);  // int(13) con Warning: A non-numeric value encountered
var_dump((int) '12abc');// int(12) senza alcun avviso
// 'abc' + 1 lancia un TypeError: Unsupported operand types
```

Per la validazione questo comportamento è un rischio: `(int) '12mele'`
produce `12` e nasconde l'errore. Per convertire il testo di un form in un
numero **controllando** il formato si usa `filter_var()` (guida
[04 del capitolo 06 — Form validation](../06-Form_validation/04-validare_formati_numeri_date_e_scelte.md)).

## 5. Confrontare stringhe

| Confronto | Esempio | Risultato | Nota |
|---|---|---|---|
| `===` | `'Ada' === 'ada'` | `false` | Stesso tipo e stessi byte: il confronto da preferire |
| `==` fra stringhe numeriche | `'1' == '01'`, `'10' == '1e1'` | `true` | Confronto **numerico**: attenzione |
| `==` fra stringa e numero | `'abc' == 0` | `false` (da PHP 8.0) | Prima di PHP 8 valeva `true` |
| `strcmp($a, $b)` | `strcmp('a', 'b')` | `-1` | Negativo, zero o positivo; distingue maiuscole |
| `strcasecmp($a, $b)` | `strcasecmp('Ada', 'ada')` | `0` | Ignora maiuscole e minuscole (solo ASCII) |
| `strnatcmp($a, $b)` | `strnatcmp('file10', 'file9')` | `1` | Ordine «naturale»: `file9` prima di `file10` |
| `$a <=> $b` | `'a' <=> 'b'` | `-1` | Operatore *spaceship*, comodo con `usort` |
| `hash_equals($a, $b)` | | `bool` | Per confrontare valori segreti in tempo costante |

Nella validazione usa sempre `===`: con `==`, `'1e3' == '1000'` è vero. Per
confrontare due testi ignorando le maiuscole anche con lettere accentate,
porta entrambi in minuscolo con `mb_strtolower()` e poi confronta con `===`.

## 6. Le funzioni sulle stringhe

PHP ha più di cento funzioni sulle stringhe. Questa sezione raccoglie quelle
che servono più spesso, divise per scopo. I risultati sono stati verificati
con PHP 8.3.

### Accedere ai singoli caratteri

```php
<?php
$s = 'Ciao';
var_dump($s[0], $s[-1]);              // "C", "o" (indici negativi da PHP 7.1)
var_dump(mb_substr('Èlla', 0, 1));    // "È": il primo carattere
var_dump(mb_str_split('però'));       // ["p", "e", "r", "ò"] (PHP 7.4)
```

`$s[0]` legge un **byte**: su `'Èlla'` restituirebbe metà della `È`. Per
scorrere i caratteri usa `mb_str_split()`.

### Misurare e contare

| Funzione | Esempio | Risultato |
|---|---|---|
| `strlen($s)` | `strlen('è')` | `2` (byte) |
| `mb_strlen($s)` | `mb_strlen('è')` | `1` (caratteri) |
| `substr_count($s, $parte)` | `substr_count('a,b,c', ',')` | `2` |
| `str_word_count($s)` | `str_word_count('Ciao a tutti')` | `3`; considera solo lettere ASCII |

### Togliere spazi e caratteri ai bordi

```php
<?php
var_dump(trim("  Ada \n"));            // "Ada"
var_dump(ltrim('0042', '0'));          // "42"
var_dump(rtrim('https://x.it///', '/'));// "https://x.it"
```

`trim()`, `ltrim()` e `rtrim()` rimuovono per impostazione predefinita
spazio, `\t`, `\n`, `\r`, `\0` e `\v`. Il secondo argomento indica altri
caratteri da togliere. Lo **spazio non separabile** (U+00A0), che arriva
spesso copiando testo da una pagina web o da un documento, **non** viene
rimosso: serve una regex Unicode come `preg_replace('/^\s+|\s+$/u', '', $s)`
oppure `mb_trim()`, disponibile da PHP 8.4.

### Cercare

| Funzione | Esempio | Risultato |
|---|---|---|
| `str_contains($s, $parte)` | `str_contains('ada@x.it', '@')` | `true` (PHP 8.0) |
| `str_starts_with($s, $inizio)` | `str_starts_with('+39 333', '+39')` | `true` (PHP 8.0) |
| `str_ends_with($s, $fine)` | `str_ends_with('foto.jpg', '.jpg')` | `true` (PHP 8.0) |
| `strpos($s, $parte)` | `strpos('Ciao Mondo', 'Mondo')` | `5`, oppure `false` se assente |
| `stripos($s, $parte)` | `stripos('Ciao Mondo', 'mondo')` | `5`, ignorando le maiuscole |
| `strrpos($s, $parte)` | `strrpos('a.b.c', '.')` | `3`, ultima occorrenza |
| `mb_strpos($s, $parte)` | `mb_strpos('perché sì', 'sì')` | `7` (caratteri) invece di `8` (byte) |
| `strstr($s, $parte)` | `strstr('ada@x.it', '@')` | `"@x.it"`; con `true` come terzo argomento `"ada"` |
| `strrchr($s, $car)` | `strrchr('a/b/c.txt', '/')` | `"/c.txt"` |

Le funzioni `str_contains`, `str_starts_with` e `str_ends_with` distinguono
maiuscole e minuscole e restituiscono sempre un booleano: sono preferibili a
`strpos()` quando serve solo sapere **se** una parte è presente.

### Estrarre

```php
<?php
var_dump(substr('Ciao mondo', 5));       // "mondo"
var_dump(substr('Ciao mondo', -5));      // "mondo": conta dalla fine
var_dump(substr('Ciao', 1, 2));          // "ia": dalla posizione 1, 2 byte
var_dump(substr('Niccolò', 0, 7));       // "Niccol" + mezzo carattere: errato
var_dump(mb_substr('Niccolò', 0, 7));    // "Niccolò"
```

### Sostituire

```php
<?php
var_dump(str_replace("'", '’', "D'Angelo"));                 // "D’Angelo"
var_dump(str_replace(['a', 'b'], ['1', '2'], 'abcab', $n));  // "12c12"
var_dump($n);                                                // int(4) sostituzioni
var_dump(str_ireplace('CIAO', 'Salve', 'ciao Ada'));         // "Salve Ada"
var_dump(strtr('Città', ['à' => 'a']));                      // "Citta"
var_dump(substr_replace('3331234567', '****', 3, 4));        // "333****567"
```

`str_replace()` accetta array per sostituire più valori in un solo passaggio;
il quarto argomento, passato per riferimento, riceve il numero di
sostituzioni. `strtr()` con un array sostituisce le chiavi con i valori e non
ritocca mai una parte già sostituita. Per sostituzioni basate su un formato
si usa `preg_replace()` (guida [02](02-le_espressioni_regolari_in_php.md)).

### Maiuscole e minuscole

| Funzione | Esempio | Risultato |
|---|---|---|
| `strtolower`, `strtoupper` | `strtoupper('perché')` | `"PERCHé"`: cambia solo le lettere ASCII |
| `mb_strtolower`, `mb_strtoupper` | `mb_strtoupper('perché')` | `"PERCHÉ"` |
| `ucfirst`, `lcfirst` | `ucfirst('ada')` | `"Ada"` |
| `ucwords($s, $separatori)` | `ucwords('rossi-bianchi', ' -')` | `"Rossi-Bianchi"` |
| `mb_convert_case($s, MB_CASE_TITLE)` | `mb_convert_case('ÈLLA ROSSI', MB_CASE_TITLE)` | `"Èlla Rossi"` |

Da PHP 8.2 `strtolower()` e `strtoupper()` non dipendono più dalle
impostazioni locali del server e trattano sempre e solo l'ASCII. Con testo
italiano usa le versioni `mb_`.

### Dividere e unire

```php
<?php
var_dump(explode(',', 'a,b,c'));        // ["a", "b", "c"]
var_dump(explode(',', 'a,b,c,d', 2));   // ["a", "b,c,d"]: al massimo 2 parti
var_dump(explode(',', ''));             // [""]: un elemento vuoto, non un array vuoto
var_dump(implode(', ', ['PHP', 'Reti']));// "PHP, Reti"
var_dump(str_split('abcdef', 4));       // ["abcd", "ef"] (byte)
```

Per dividere su separatori variabili, per esempio uno o più spazi, si usa
`preg_split('/\s+/', $s)`.

### Riempire, ripetere, andare a capo

```php
<?php
var_dump(str_pad('7', 3, '0', STR_PAD_LEFT));  // "007"
var_dump(str_pad('ab', 6, '-', STR_PAD_BOTH)); // "--ab--"
var_dump(str_repeat('=-', 3));                 // "=-=-=-"
var_dump(wordwrap('La volpe salta il cane', 10, "\n", true));
// "La volpe\nsalta il\ncane"
```

`str_pad()` conta i byte; da PHP 8.3 esiste `mb_str_pad()` per i caratteri.

### Formattare

`sprintf()` compone una stringa a partire da un **modello** con segnaposto;
`printf()` la stampa direttamente.

| Segnaposto | Significato | `sprintf(...)` | Risultato |
|---|---|---|---|
| `%s` | Stringa | `sprintf('[%s]', 'ab')` | `[ab]` |
| `%d` | Intero | `sprintf('%d', 42)` | `42` |
| `%5d`, `%05d` | Larghezza 5, con spazi o zeri | `sprintf('%05d', 42)` | `00042` |
| `%-6s` | Allineato a sinistra | `sprintf('[%-6s]', 'ab')` | `[ab    ]` |
| `%.2f` | Decimale con 2 cifre | `sprintf('%.2f', 3.14159)` | `3.14` |
| `%+d` | Segno sempre visibile | `sprintf('%+d', 5)` | `+5` |
| `%x` | Esadecimale | `sprintf('%x', 255)` | `ff` |
| `%%` | Il carattere `%` | `sprintf('%d%%', 50)` | `50%` |

Per i numeri in formato italiano si usa `number_format()`:
`number_format(1234.5, 2, ',', '.')` produce `"1.234,50"`.

### Codificare per contesti diversi

| Funzione | Uso | Esempio |
|---|---|---|
| `htmlspecialchars($s, ENT_QUOTES, 'UTF-8')` | Inserire testo in HTML, anche negli attributi | `<b>` → `&lt;b&gt;` |
| `nl2br($s)` | Mostrare gli a capo di una textarea in HTML | `"a\nb"` → `"a<br />\nb"` |
| `urlencode($s)`, `rawurlencode($s)` | Inserire un valore in un URL | `"a b&c"` → `"a+b%26c"` |
| `strip_tags($s)` | Togliere i tag da un testo | **Non** è una protezione: usala solo per ripulire, non per rendere sicuro l'output |

La codifica dipende dal **contesto** in cui il testo viene inserito e si
applica **al momento dell'output**, come vedrai nella guida
[05 del capitolo 06](../06-Form_validation/05-errori_risposta_e_output_sicuro.md). `addslashes()` non va usata per
le query SQL: la difesa sono le query preparate (capitolo 08).

### Verificare e convertire la codifica

```php
<?php
var_dump(mb_check_encoding("Citt\xE0", 'UTF-8'));   // false: è Latin-1, non UTF-8
var_dump(preg_match('//u', "Citt\xE0") === 1);      // false: stesso controllo senza mbstring
var_dump(mb_convert_encoding("Citt\xE0", 'UTF-8', 'ISO-8859-1')); // "Città"
```

Un testo può contenere byte che non formano UTF-8 valido, per esempio se
arriva da un file salvato con un'altra codifica o da una richiesta costruita
apposta. Le funzioni `mb_` e le regex con `/u` lo trattano in modo diverso
dal testo valido, quindi conviene verificarlo prima degli altri controlli.

## 7. Le stringhe nella validazione

Nel trattamento di un campo di testo le stringhe compaiono in quattro momenti.

1. **Acquisizione.** Il valore di `$_POST` può mancare o essere un array: va
   letto con un controllo (guida [03 del capitolo 06](../06-Form_validation/03-acquisire_e_normalizzare_i_dati.md)).
2. **Normalizzazione.** Trasformazioni previste dalla regola: `trim()`,
   riduzione degli spazi ripetuti, maiuscole per una sigla di provincia o un
   codice fiscale. Non si applicano mai a una password.
3. **Controllo.** Lunghezza in caratteri, presenza o assenza di caratteri,
   confronto con un valore atteso.
4. **Output.** Il valore torna nella pagina codificato con `htmlspecialchars()`.

```php
<?php
declare(strict_types=1);

// Nome ricevuto da un form, con spazi in eccesso e minuscole.
$ricevuto = "  anna   maria  ";

$nome = trim($ricevuto);                              // "anna   maria"
$nome = (string) preg_replace('/\s+/u', ' ', $nome);  // "anna maria"
$nome = mb_convert_case($nome, MB_CASE_TITLE);        // "Anna Maria"

$lunghezza = mb_strlen($nome);                        // 10 caratteri
$valido = $nome !== '' && $lunghezza <= 50 && !str_contains($nome, '@');

printf("%s (%d caratteri): %s\n", $nome, $lunghezza, $valido ? 'valido' : 'non valido');
// Anna Maria (10 caratteri): valido
```

### Byte o caratteri?

| Dove conta la lunghezza | Unità |
|---|---|
| `strlen()` in PHP | Byte |
| `mb_strlen()` in PHP | Caratteri (code point Unicode) |
| `maxlength` e `minlength` in HTML, `.length` in JavaScript | Unità UTF-16: un'emoji vale 2 |
| `VARCHAR(50)` in MySQL con `utf8mb4` | Caratteri |

Un limite «di 50 caratteri» per un nome si controlla con `mb_strlen()`. Un
limite tecnico in byte, per esempio la dimensione massima di un campo di un
file, si controlla con `strlen()`. Il requisito deve dire quale dei due vale,
e il messaggio d'errore deve usare la stessa unità.

> [!TIP]
> **Best practice**
> Scrivi i letterali con apici singoli quando non serve interpolazione,
> confronta con `===`, usa le funzioni `mb_` per testo scritto da persone e
> le funzioni a byte per formati tecnici (codici, identificativi, hash). Non
> modificare il testo dell'utente più di quanto la regola richieda.

> [!NOTE]
> **Tip & Trick**
> `var_dump()` mostra tipo, lunghezza in byte e spazi invisibili:
> `string(6) " Ada  "`. `bin2hex()` rivela byte nascosti come lo spazio non
> separabile (`c2a0`). Da terminale prova un'espressione al volo con
> `php -r 'var_dump(mb_strlen("città"));'`.

> [!WARNING]
> **Errori comuni**
>
> - `if (strpos($email, '@') == false)` considera assente una `@` in
>   posizione 0, perché `0 == false`. Usa `str_contains()` oppure `=== false`.
> - `substr()`, `strrev()`, `str_split()` e `$s[0]` su testo con lettere
>   accentate tagliano un carattere a metà e producono il simbolo `�`.
> - `strtoupper('è')` lascia la `è` minuscola: usa `mb_strtoupper()`.
> - `"Totale: $prezzo€"` funziona, ma `"$prezzoEuro"` cerca la variabile
>   `$prezzoEuro`: usa le graffe `{$prezzo}Euro`.
> - Concatenare con `+` produce una somma o un `TypeError`, non un testo.

## Prova tu

1. Prevedi `strlen(' è ')`, `strlen(trim(' è '))` e `mb_strlen(' è ')`.
   *(Attesi: 4, 2, 3.)*
2. Prevedi l'output di `echo 'Totale: ' . 2 + 3;` e di
   `echo 'Totale: ' . (2 . 3);`. *(Attesi: `Totale: 5`, `Totale: 23`.)*
3. Scrivi l'espressione che trasforma `"  ROSSI-bianchi "` in
   `"Rossi-Bianchi"`. *(Suggerimento: `trim`, `mb_strtolower`, `ucwords`
   con i separatori `' -'`.)*
4. Con `sprintf()` produci `"Ordine n. 00042 del 14/12/2026: 1.234,50 €"`
   partendo da `42`, dalla data e da `1234.5`.
5. Verifica con l'[esempio 01](esempi/01-operazioni_sulle_stringhe.md) le
   risposte che hai dato.

## Sintesi

- Una stringa PHP è una sequenza di byte; in UTF-8 un carattere occupa da 1
  a 4 byte. `strlen()` conta i byte, `mb_strlen()` i caratteri.
- Quoting: apici singoli per il testo letterale; doppi apici e heredoc per
  interpolazione ed escape; nowdoc per un blocco letterale su più righe.
- La concatenazione usa `.`; `+` è sempre una somma.
- `(int)` e gli operatori aritmetici convertono le stringhe senza segnalare
  i formati errati: per validare servono i filtri.
- Confronta con `===`; `==` tra stringhe numeriche confronta i numeri.
- Per il testo scritto da persone usa le funzioni `mb_`; `trim()` non
  rimuove lo spazio non separabile.
- La codifica per l'HTML si applica all'output, non all'input.

## Esempio ed esercizio

- [Esempio 01 — Operazioni sulle stringhe](esempi/01-operazioni_sulle_stringhe.md)
- [Esercizio guidato 01 — La scheda del nome](esercizi/01-la_scheda_del_nome.md)
- [Esercizio guidato 02 — Un form scritto con heredoc](esercizi/02-form_con_heredoc.md)

## Riferimenti

- [Manuale PHP: il tipo stringa](https://www.php.net/manual/it/language.types.string.php)
- [Manuale PHP: funzioni sulle stringhe](https://www.php.net/manual/it/ref.strings.php)
- [Manuale PHP: mbstring](https://www.php.net/manual/it/book.mbstring.php)
- [Manuale PHP: sprintf](https://www.php.net/manual/it/function.sprintf.php)
- [Manuale PHP: stringhe numeriche](https://www.php.net/manual/it/language.types.numeric-strings.php)

---

[Capitolo precedente — Accesso a pagina riservata](../04-Accesso_a_pagina_riservata/01-il_problema_dell_accesso_riservato.md) · [Indice del capitolo](README.md) · [Guida successiva](02-le_espressioni_regolari_in_php.md)
