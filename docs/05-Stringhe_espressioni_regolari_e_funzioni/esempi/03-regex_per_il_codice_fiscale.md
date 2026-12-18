# Esempio 03 — Il codice fiscale: tante regex, meno codice

Guida di riferimento: [02 — Le espressioni regolari in PHP](../02-le_espressioni_regolari_in_php.md).
Collegata: [03 — Le funzioni in PHP](../03-le_funzioni_in_php.md).

## Obiettivo

Usare un dato noto, il codice fiscale, per osservare tre fatti:

1. una regex sostituisce molte righe di codice che controllano un testo
   carattere per carattere;
2. la stessa regola si può scrivere con regex diverse ma equivalenti, e regex
   simili possono invece descrivere regole diverse;
3. una regex controlla bene la **forma**; quando servono calcoli (giorni del
   mese, carattere di controllo) conviene affiancarle del codice, invece di
   complicarla fino a renderla illeggibile.

## File e avvio

| File | Ruolo |
|---|---|
| [03-codice-fiscale.php](../../../www/05-stringhe-espressioni-regolari-e-funzioni/esempi/03-codice-fiscale.php) | Pagina di confronto |
| [codice-fiscale.php](../../../www/05-stringhe-espressioni-regolari-e-funzioni/esempi/codice-fiscale.php) | Pattern e funzioni |
| [supporto.php](../../../www/05-stringhe-espressioni-regolari-e-funzioni/supporto.php) | `testoRicevuto()` e `h()` |

`GET http://127.0.0.1:8000/05-stringhe-espressioni-regolari-e-funzioni/esempi/03-codice-fiscale.php` → 200.
La pagina mostra dieci codici di prova; nella textarea puoi scriverne altri,
uno per riga. Tutti i codici dell'esempio sono inventati.

## Com'è fatto un codice fiscale

```text
RSS MRA 80 A 01 F205 X
│   │   │  │ │  │    └ carattere di controllo
│   │   │  │ │  └───── comune
│   │   │  │ └──────── giorno
│   │   │  └────────── mese
│   │   └───────────── anno
│   └───────────────── nome
└───────────────────── cognome
```

| Posizioni | Contenuto | Caratteri ammessi |
|---|---|---|
| 0–5 | Tre lettere del cognome, tre del nome | Lettere |
| 6–7 | Anno di nascita | Cifre |
| 8 | Mese: `A` gennaio, `B` febbraio … `T` dicembre | `A B C D E H L M P R S T` |
| 9–10 | Giorno; per le donne si aggiunge 40 | Cifre (01–31 o 41–71) |
| 11–14 | Codice del comune (`F205` Milano) | Lettera e tre cifre |
| 15 | Carattere di controllo, calcolato dai primi 15 | Lettera |

**Omocodia.** Se due persone avessero lo stesso codice, a una delle due le
cifre vengono sostituite da lettere, a partire da destra:
`L M N P Q R S T U V` valgono `0 1 2 3 4 5 6 7 8 9`. Così
`RSSMRA80A0MF2LSZ` ha giorno `0M`, cioè 01, e comune `F2LS`, cioè F205.

## 1. Senza regex: un controllo per ogni posizione

Ecco la regola «lettere, cifre e mese nelle posizioni giuste» scritta solo con
funzioni sulle stringhe:

```php
function formaSenzaRegex(string $cf): bool
{
    if (strlen($cf) !== 16) {
        return false;
    }
    for ($i = 0; $i < 16; $i++) {
        $c = $cf[$i];
        $ok = match ($i) {
            0, 1, 2, 3, 4, 5, 11, 15 => ctype_upper($c),
            8 => str_contains('ABCDEHLMPRST', $c),
            default => ctype_digit($c), // 6, 7, 9, 10, 12, 13, 14
        };
        if (!$ok) {
            return false;
        }
    }
    return true;
}
```

Funziona, ma bisogna contare le posizioni, ricordare quali sono lettere e
quali cifre e scrivere un ciclo. Ogni modifica alla regola (per esempio
ammettere l'omocodia) obbliga a rileggere tutto il blocco.

## 2. La stessa regola in una riga

```php
preg_match('/^[A-Z]{6}[0-9]{2}[ABCDEHLMPRST][0-9]{2}[A-Z][0-9]{3}[A-Z]\z/', $cf) === 1
```

Il pattern si legge da sinistra a destra come la tabella delle posizioni:
sei lettere, due cifre, un mese, due cifre, una lettera, tre cifre, una
lettera. Le ancore `^` e `\z` impongono che il testo sia **tutto** così,
quindi la lunghezza 16 è controllata senza `strlen()`. Nella prima tabella
della pagina le colonne «Senza regex» e «classi esplicite» danno sempre lo
stesso esito.

## 3. Stessa regola, scritture diverse

Le quattro regex di `CF_REGEX` accettano esattamente gli stessi codici:

```php
const CF_REGEX = [
    'classi esplicite' => '/^[A-Z]{6}[0-9]{2}[ABCDEHLMPRST][0-9]{2}[A-Z][0-9]{3}[A-Z]\z/',
    'intervalli e \d'  => '/^[A-Z]{6}\d{2}[A-EHLMPR-T]\d{2}[A-Z]\d{3}[A-Z]\z/',
    'commentata (x)'   => '/^
        [A-Z]{6}        # cognome e nome
        \d{2}           # anno
        [A-EHLMPR-T]    # mese
        \d{2}           # giorno (+40 per le donne)
        [A-Z]\d{3}      # comune
        [A-Z]           # carattere di controllo
    \z/x',
    'gruppi con nome'  => '/^(?<cognome>[A-Z]{3})(?<nome>[A-Z]{3})(?<anno>\d{2})(?<mese>[A-EHLMPR-T])(?<giorno>\d{2})(?<comune>[A-Z]\d{3})(?<controllo>[A-Z])\z/',
];
```

| Variante | Che cosa cambia | Quando sceglierla |
|---|---|---|
| Classi esplicite | Ogni carattere ammesso è scritto per esteso | Quando l'elenco è breve e deve essere evidente |
| Intervalli e `\d` | `[A-EHLMPR-T]` riassume `ABCDE`, `H`, `L M`, `P`, `R S T`; `\d` sta per `[0-9]` | Pattern più corto; richiede di saper leggere gli intervalli |
| Commentata (`x`) | Il modificatore `x` ignora spazi e a capo e ammette commenti `#` | Pattern lunghi da far capire a chi legge il codice |
| Gruppi con nome | `(?<mese>...)` cattura ogni parte con un nome | Quando, oltre a validare, servono le parti del codice |

La terza tabella della pagina usa i gruppi con nome: dopo `preg_match()`,
`$p['mese']` e `$p['giorno']` contengono già le parti, senza `substr()` né
indici da ricordare. È un altro modo in cui una regex risparmia codice.

> [!NOTE]
> **Tip & Trick**
> Senza il modificatore `u`, `\d` corrisponde solo a `0`–`9`. Con `u` può
> accettare anche cifre di altri alfabeti, come `٣`: per un codice
> fiscale, dove servono solo cifre ASCII, `[0-9]` è la scelta più sicura.

## 4. Regex simili, regole diverse

Basta cambiare poco per descrivere una regola diversa. La seconda tabella
della pagina confronta queste regex con la funzione completa.

| Regex | Regola | Che cosa sbaglia o aggiunge |
|---|---|---|
| `/^[A-Z0-9]{16}\z/` | 16 lettere o cifre in qualsiasi ordine | Troppo permissiva: accetta `RSSMRA80Z01F205T`, con mese `Z` |
| Classi esplicite + modificatore `i` | Come la sezione 2, ma accetta anche le minuscole | Alternativa a `strtoupper()` prima del controllo |
| `[0-9LMNPQRSTUV]` al posto di `[0-9]` | Omocodia ammessa | Accetta `RSSMRA80A0MF2LSZ`, che le regex della sezione 3 rifiutano |
| `(?:[04][1-9]\|[1256]\d\|[37][01])` per il giorno | Giorni 01–31 e 41–71 | Rifiuta `RSSMRA80A35F205N` (giorno 35) ma non sa che febbraio non ha 30 giorni |

Il gruppo del giorno si legge per alternative: `[04][1-9]` copre 01–09 e
41–49, `[1256]\d` copre 10–29 e 50–69, `[37][01]` copre 30, 31, 70 e 71.

## 5. Fin dove conviene arrivare con una regex

Si può essere tentati di mettere tutto nella regex, giorno **e** omocodia
insieme:

```php
'/^[A-Z]{6}[0-9LMNPQRSTUV]{2}[ABCDEHLMPRST](?:[04][1-9]|[1256][0-9]|[37][01]|[LMNPQ][MNPQRSTUV]|[MNRST][LMNPQRSTUV]|[PU][LM])[A-Z][0-9LMNPQRSTUV]{3}[A-Z]$/i'
```

Il pattern sembra ragionevole, ma provando tutte le 400 combinazioni di due
caratteri per il giorno emergono due problemi.

- **Accetta 18 giorni impossibili.** `[LMNPQ][MNPQRSTUV]` comprende `P`
  seguita da `N`…`V`, cioè 32–39; `[MNRST][LMNPQRSTUV]` comprende `T`
  seguita da `N`…`V`, cioè 72–79; `[PU][LM]` comprende `U`, cioè
  80 e 81. Nella pagina `RSSMRA80APQF2LSC` (giorno 34) passa.
- **Rifiuta 62 giorni possibili.** Le sostituzioni partono da destra, quindi
  può essere sostituita solo la seconda cifra del giorno: `0M` (01) o `1L`
  (10) sono validi, ma nessuna alternativa li prevede. Nella pagina
  `RSSMRA80A0MF2LSZ`, un codice valido, viene rifiutato.

Inoltre usa `$` invece di `\z`, quindi accetta un a capo finale.

### Una regex completa

Correggere tutto con una regex è possibile. Questa, lunga 375 caratteri,
controlla anche la struttura delle terne di lettere, i giorni di ogni mese,
il 29 febbraio negli anni bisestili e il codice del comune:

```php
$patternCompleto = '/^(?:[A-Z][AEIOU][AEIOUX]|[AEIOU]X{2}|[B-DF-HJ-NP-TV-Z]{2}[A-Z]){2}(?:[\dLMNP-V]{2}(?:[A-EHLMPR-T](?:[04LQ][1-9MNP-V]|[15MR][\dLMNP-V]|[26NS][0-8LMNP-U])|[DHPS][37PT][0L]|[ACELMRT][37PT][01LM]|[AC-EHLMPR-T][26NS][9V])|(?:[02468LNQSU][048LQU]|[13579MPRTV][26NS])B[26NS][9V])(?:[A-MZ][1-9MNP-V][\dLMNP-V]{2}|[A-M][0L](?:[1-9MNP-V][\dLMNP-V]|[0L][1-9MNP-V]))[A-Z]$|^[0-9]{11}$/i';
```

Scritta così è quasi illeggibile. Con il modificatore `x` la **stessa** regex
si può dividere in blocchi commentati (le due versioni danno lo stesso esito
su oltre 300.000 prove):

```php
$patternCompleto = '/^
    (?:                                   # cognome e nome: due terne di lettere
        [A-Z][AEIOU][AEIOUX]              #   lettera, vocale, vocale o X
      | [AEIOU]X{2}                       #   vocale, X, X
      | [B-DF-HJ-NP-TV-Z]{2}[A-Z]         #   due consonanti, lettera
    ){2}
    (?:                                   # data di nascita
        [\dLMNP-V]{2}                     #   anno (cifre o lettere di omocodia)
        (?:
            [A-EHLMPR-T]                  #   qualunque mese:
            (?: [04LQ][1-9MNP-V]          #     01-09, 41-49
              | [15MR][\dLMNP-V]          #     10-19, 50-59
              | [26NS][0-8LMNP-U] )       #     20-28, 60-68
          | [DHPS][37PT][0L]              #   aprile, giugno, settembre, novembre: 30, 70
          | [ACELMRT][37PT][01LM]         #   mesi di 31 giorni: 30, 31, 70, 71
          | [AC-EHLMPR-T][26NS][9V]       #   tutti i mesi tranne febbraio: 29, 69
        )
      | (?: [02468LNQSU][048LQU]          #   anno divisibile per 4 ...
          | [13579MPRTV][26NS] )
        B[26NS][9V]                       #   ... e 29 febbraio
    )
    (?:                                   # comune, diverso da 000
        [A-MZ][1-9MNP-V][\dLMNP-V]{2}
      | [A-M][0L](?: [1-9MNP-V][\dLMNP-V] | [0L][1-9MNP-V] )
    )
    [A-Z]                                 # carattere di controllo (non calcolato)
$
| ^[0-9]{11}$                             # oppure: codice numerico di 11 cifre
/ix';
```

Come si legge, blocco per blocco:

- **Terne di lettere.** Cognome e nome si codificano prendendo prima le
  consonanti, poi le vocali, poi `X` se le lettere non bastano. Una terna
  quindi non può contenere una consonante dopo una vocale: `MAR` è
  impossibile, `MRA`, `FOX` e `AXX` sono possibili. `[B-DF-HJ-NP-TV-Z]` è
  l'insieme delle consonanti, scritto a intervalli saltando le vocali.
- **Classi con omocodia.** Ogni cifra può essere sostituita dalla sua
  lettera, quindi ogni posizione numerica elenca entrambe: `[04LQ]` è «0 o 4»
  (`L` = 0, `Q` = 4), `[1-9MNP-V]` è «da 1 a 9», `[\dLMNP-V]` è «qualsiasi
  cifra».
- **Giorni e mesi.** La regex non calcola: **elenca** le combinazioni
  ammesse. Dal 1° al 28 vanno bene con ogni mese; il 30 solo con i mesi
  `D H P S` e con quelli di 31 giorni; il 31 solo con `A C E L M R T`; il 29
  con tutti tranne `B`.
- **Anni bisestili.** Un numero di due cifre è divisibile per 4 se la decina
  è pari e l'unità è 0, 4 o 8, oppure se la decina è dispari e l'unità è 2
  o 6. Solo con questi anni il mese `B` ammette il giorno 29.
- **Comune.** I codici dei comuni italiani iniziano con le lettere `A`–`M`,
  quelli degli stati esteri con `Z`; il numero `000` non esiste.
- **Alternativa finale.** `|^[0-9]{11}$` accetta anche il codice fiscale
  numerico di società ed enti, che coincide con la partita IVA: è una regola
  diversa, da tenere solo se il campo deve accettare anche quelli.

Provata su tutte le 28.000 combinazioni di anno, mese e giorno (con e senza
omocodia, anni bisestili compresi), la parte della data non sbaglia mai.
Confrontata con `codiceFiscaleValido()` su codici con il carattere di
controllo corretto, mostra che cosa aggiunge e che cosa le manca:

| Codice | Regex completa | `codiceFiscaleValido()` | Perché |
|---|---|---|---|
| `RSSMRA84B29F205X` | sì | sì | 29 febbraio 1984, anno bisestile |
| `RSSMRA81B29F205U` | **no** | sì | 1981 non è bisestile |
| `RSSMRA80A01F000H` | **no** | sì | Il comune `000` non esiste |
| `RSSMRA80A01N205F` | **no** | sì | I codici dei comuni non iniziano con `N` |
| `RSSMAR80A01F205H` | **no** | sì | `MAR` non può essere una terna di lettere |
| `RSSMRA80A01F205A` | sì | **no** | Carattere di controllo errato: la regex non lo calcola | | **sì**
| `12345678901` | sì | **no** | Codice numerico di 11 cifre |

La regex completa resta comunque una regex: non calcola il carattere di
controllo, usa `$` invece di `\z` e, come la funzione, considera bisestile
l'anno `00` (vero per il 2000, falso per il 1900).

> [!WARNING]
> **Errori comuni**
> Una regex complessa che «sembra giusta» va provata su **tutti** i casi di
> confine, non su due o tre esempi: la regex «tutto in una» sembrava
> ragionevole e sbagliava 80 giorni su 400, quella completa è corretta
> perché ogni alternativa corrisponde a una regola precisa. Se non riesci a
> scrivere un commento per ogni blocco, quella parte della regola è
> probabilmente un calcolo: scrivila come codice.

## 6. Regex e codice insieme: la funzione completa

`codiceFiscaleValido()` divide il lavoro: la regex controlla la forma ed
estrae mese e giorno; il codice fa i calcoli.

```php
function codiceFiscaleValido(string $cf): bool
{
    $cf = strtoupper(trim($cf));
    $n = '[0-9LMNPQRSTUV]'; // una cifra, oppure la lettera che la sostituisce

    // 1. Forma: la regex estrae anche mese e giorno, senza contare le posizioni.
    $pattern = "/^[A-Z]{6}{$n}{2}(?<mese>[A-EHLMPR-T])(?<giorno>{$n}{2})[A-Z]{$n}{3}[A-Z]\\z/";
    if (preg_match($pattern, $cf, $parti) !== 1) {
        return false;
    }

    // 2. Giorno: le lettere di omocodia tornano cifre (L=0 ... V=9).
    $giorno = (int) strtr($parti['giorno'], 'LMNPQRSTUV', '0123456789');
    if ($giorno > 40) {
        $giorno -= 40; // donne
    }
    $giorniDelMese = ['A' => 31, 'B' => 29, 'C' => 31, 'D' => 30, 'E' => 31, 'H' => 30,
                      'L' => 31, 'M' => 31, 'P' => 30, 'R' => 31, 'S' => 30, 'T' => 31];
    if ($giorno < 1 || $giorno > $giorniDelMese[$parti['mese']]) {
        return false;
    }

    // 3. Carattere di controllo. Valori dei caratteri in posizione dispari
    //    (1ª, 3ª, ...): la cifra d vale come la lettera d-esima (0 come A).
    $dispari = [1, 0, 5, 7, 9, 13, 15, 17, 19, 21, 2, 4, 18, 20, 11, 3, 6, 8, 12, 14, 16, 10, 22, 25, 24, 23];
    $somma = 0;
    for ($i = 0; $i < 15; $i++) {
        $c = $cf[$i];
        $valore = ctype_digit($c) ? (int) $c : ord($c) - ord('A');
        $somma += $i % 2 === 0 ? $dispari[$valore] : $valore;
    }
    return $cf[15] === chr(ord('A') + $somma % 26);
}
```

- **Passo 1.** Il pattern è costruito unendo pezzi: `$n` è la classe «cifra
  o lettera di omocodia», ripetuta in tutte le posizioni numeriche. Il
  pattern è tra **doppi apici** per interpolare `$n`, quindi `\z` si scrive
  `\\z`. I gruppi `mese` e `giorno` evitano `substr($cf, 9, 2)` e
  `$cf[8]`.
- **Passo 2.** `strtr()` con due stringhe della stessa lunghezza sostituisce
  carattere per carattere: `0M` diventa `01`. La funzione accetta sempre il 29
  febbraio: escluderlo negli anni non bisestili richiederebbe un controllo
  in più, e l'anno `00` resta ambiguo (1900 non bisestile, 2000 bisestile).
- **Passo 3.** Il carattere di controllo si calcola sommando un valore per
  ognuno dei primi 15 caratteri: i caratteri in posizione dispari (1ª, 3ª…,
  cioè indice pari) usano la tabella `$dispari`, quelli in posizione pari
  valgono 0–25 (`A` = `0` = 0, `B` = `1` = 1…). Il resto della divisione per
  26 indica la lettera attesa. Nessuna regex può fare questo calcolo.

> [!TIP]
> **Best practice**
> Prima la regex, poi il codice: la regex garantisce che ogni carattere sia
> al suo posto, quindi il codice successivo può usare `$parti['mese']` come
> chiave e `$cf[$i]` senza controlli di esistenza. Invertire l'ordine
> significherebbe gestire nel codice anche stringhe corte o con simboli.

Un errore tipico delle versioni che lavorano solo con gli indici è leggere
il mese nella posizione sbagliata: con `$cf[11]` (la lettera del comune)
invece di `$cf[8]`, il codice `RSSMRA80A01F205X` produce il warning
`Undefined array key "F"` e viene rifiutato. Con un gruppo con nome l'errore
non si può fare: la regex trova il mese dove la regola lo descrive.

## 7. Conclusione: regex, codice o entrambi

L'esempio ha mostrato tre strade per lo stesso dato: solo codice, solo regex,
regex e codice insieme. Nessuna è sempre la migliore; la scelta dipende dal
**tipo di regola** da controllare.

### Quando una regex è lo strumento giusto

Una regex è adatta quando la regola descrive la **forma** del testo: quali
caratteri, in che ordine, quante volte.

- **Validare un formato**: CAP, sigla di provincia, targa, struttura del
  codice fiscale. Una riga sostituisce un ciclo con un controllo per ogni
  posizione (sezioni 1 e 2).
- **Estrarre le parti** di un testo strutturato: i gruppi con nome danno
  `$p['mese']` senza `substr()` né indici da contare (sezione 3).
- **Trasformare e dividere**: `preg_replace()` per normalizzare spazi o
  togliere simboli, `preg_split()` per separatori variabili.

### Quando serve il codice

Il codice è necessario, o più chiaro, quando la regola non riguarda solo la
forma.

- **Calcoli**: il carattere di controllo è una somma pesata con un resto;
  nessuna regex può farlo.
- **Confronti con dati esterni**: che il comune esista davvero, che un
  username sia libero, che un codice compaia in un elenco. Servono un array,
  un file o un database.
- **Date e numeri**: per sapere se una data esiste o se un numero è in un
  intervallo esistono strumenti dedicati, come
  `DateTimeImmutable::createFromFormat()` e `filter_var()` con
  `FILTER_VALIDATE_INT`. La regex completa *elenca* i giorni di ogni mese,
  e funziona, ma solo perché i casi sono pochi e fissi.
- **Messaggi precisi**: se l'utente deve sapere *che cosa* manca, come per i
  requisiti di una password, servono più controlli separati, non un'unica
  regex che risponde solo «sì» o «no».
- **Funzioni già pronte**: per le email `filter_var($email,
  FILTER_VALIDATE_EMAIL)`, per «solo cifre» anche `ctype_digit()`. Una
  funzione collaudata è preferibile a una regex scritta da zero.

### Regex e codice insieme

Per i dati come il codice fiscale la soluzione più solida divide il lavoro,
come `codiceFiscaleValido()`:

1. **normalizza** il testo (`trim()`, `strtoupper()`);
2. **controlla la forma con una regex** ancorata, che estrae anche le parti
   con i gruppi con nome;
3. **fai i calcoli nel codice**, che può fidarsi della struttura già
   verificata: niente controlli di lunghezza, niente indici fuori posto.

La regex fa da «filtro d'ingresso»: tutto ciò che la supera ha la forma
giusta, e il codice successivo resta breve. Con la regex completa al passo 2
il codice si riduce al solo carattere di controllo; con la regex di forma
servono anche i controlli del giorno. Sono due scelte valide: conta quale
sarà più facile da leggere e modificare per chi lavorerà sul progetto.

Ricorda infine che un codice **formalmente valido** non è necessariamente
**assegnato** a una persona: questo può verificarlo solo l'Agenzia delle
Entrate.

### Come scrivere regex affidabili

| Regola | Perché |
|---|---|
| Ancora sempre il pattern con `^` e `\z` | Senza ancore basta che il formato compaia *dentro* il testo; `$` accetta un a capo finale |
| Confronta con `=== 1` o `!== 1` | `preg_match()` restituisce `false` se il pattern è sbagliato |
| Usa `u` se il testo può contenere lettere accentate | Senza `u` il motore lavora sui byte |
| Componi i pattern lunghi a pezzi | In `codiceFiscaleValido()` la variabile `$n` scrive una sola volta la classe usata in sette posizioni |
| Usa il modificatore `x` e un commento per blocco | Se non sai commentare un blocco, quella parte è probabilmente un calcolo |
| Scrivi i casi di prova **prima** del pattern | Valori validi, non validi e di confine, in una tabella o in uno script |
| Prova tutte le combinazioni quando sono poche | Le 400 coppie di caratteri del giorno hanno rivelato gli 80 errori della regex «tutto in una» |

> [!TIP]
> **Best practice**
> Prima di scrivere una regex chiediti, in ordine: esiste già una funzione
> che fa questo controllo? La regola riguarda solo la forma del testo? Saprò
> spiegare ogni blocco a chi leggerà il codice? Ho i casi di prova per
> dimostrare che funziona? Se una risposta è «no», affianca alla regex del
> codice, oppure usa solo il codice.

## Risultati dei codici predefiniti

| Codice | Senza regex e regex della sezione 3 | Omocodia ammessa | Giorno 01–31, 41–71 | Tutto in una regex | Regex completa | `codiceFiscaleValido()` | Perché |
|---|---|---|---|---|---|---|---|
| `RSSMRA80A01F205X` | sì | sì | sì | sì | sì | sì | Codice valido |
| `rssmra80a01f205x` | no | no | no | sì | sì | sì | Minuscole: `i` e `strtoupper()` le ammettono |
| `RSSMRA80A01F205A` | sì | sì | sì | sì | **sì** | **no** | Carattere di controllo errato |
| `RSSMRA80A01F20` | no | no | no | no | no | no | 14 caratteri |
| `RSSMRA80Z01F205T` | no | no | no | no | no | no | Mese `Z` inesistente |
| `VRDLGU85T41H501M` | sì | sì | sì | sì | sì | sì | Donna nata il 1° dicembre |
| `RSSMRA80A35F205N` | sì | sì | **no** | no | no | no | Giorno 35 |
| `RSSMRA80B30F205A` | sì | sì | sì | sì | no | **no** | 30 febbraio |
| `RSSMRA80A0MF2LSZ` | no | **sì** | no | **no** | sì | sì | Omocodia: giorno `0M` = 01 |
| `RSSMRA80APQF2LSC` | no | sì | no | **sì** | no | no | Giorno `PQ` = 34 |

## Casi da provare

1. Scrivi il tuo codice fiscale (o quello di un personaggio inventato) e
   controlla che tutte le colonne siano coerenti.
2. La pagina applica `trim()` a ogni riga prima del confronto. Senza quel
   `trim()`, che cosa farebbero le regex con `RSSMRA80A01F205X` seguito da
   uno spazio? E `codiceFiscaleValido()`? Rispondi, poi verifica
   modificando la pagina.
3. In `codice-fiscale.php` correggi la regex «tutto in una regex» in modo che
   rifiuti `RSSMRA80APQF2LSC` e accetti `RSSMRA80A0MF2LSZ`. Quante alternative
   ti servono? Confronta la lunghezza con il passo 2 della funzione completa.
4. Aggiungi a `CF_REGEX` una quinta scrittura equivalente, per esempio con
   `\p{Lu}` e il modificatore `u` al posto di `[A-Z]`, e verifica nella
   prima tabella se è davvero equivalente (prova `RSSMRÀ80A01F205X`).
5. Copia in `codice-fiscale.php` la versione commentata della regex completa
   e adattala a un form per persone fisiche: togli l'alternativa
   `| ^[0-9]{11}$` e sostituisci `$` con `\z`. Verifica nella pagina che
   `12345678901` venga rifiutato. Il caso di un codice seguito da `\n`
   provalo da terminale con `preg_match()`: la pagina toglie gli a capo con
   `trim()` prima del confronto.

---

[Esempio precedente](02-banco_di_prova_delle_regex.md) · [Esempi del capitolo](README.md) · [Esempio successivo](04-libreria_di_funzioni_di_validazione.md)
