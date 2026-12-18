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

Inoltre usa `$` invece di `\z`, quindi accetta un a capo finale. Correggere
tutto è possibile, ma il pattern diventerebbe lungo e difficile da
verificare, e non risolverebbe comunque il 30 febbraio né il carattere di
controllo.

> [!WARNING]
> **Errori comuni**
> Una regex complessa che «sembra giusta» va provata su **tutti** i casi di
> confine, non su due o tre esempi. Quando le alternative si moltiplicano,
> è il segnale che quella parte della regola è un calcolo: scrivila come
> codice.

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

## Risultati dei codici predefiniti

| Codice | Senza regex e regex della sezione 3 | Omocodia ammessa | Giorno 01–31, 41–71 | Tutto in una regex | `codiceFiscaleValido()` | Perché |
|---|---|---|---|---|---|---|
| `RSSMRA80A01F205X` | sì | sì | sì | sì | sì | Codice valido |
| `rssmra80a01f205x` | no | no | no | sì | sì | Minuscole: `i` e `strtoupper()` le ammettono |
| `RSSMRA80A01F205A` | sì | sì | sì | sì | **no** | Carattere di controllo errato |
| `RSSMRA80A01F20` | no | no | no | no | no | 14 caratteri |
| `RSSMRA80Z01F205T` | no | no | no | no | no | Mese `Z` inesistente |
| `VRDLGU85T41H501M` | sì | sì | sì | sì | sì | Donna nata il 1° dicembre |
| `RSSMRA80A35F205N` | sì | sì | **no** | no | no | Giorno 35 |
| `RSSMRA80B30F205A` | sì | sì | sì | sì | **no** | 30 febbraio |
| `RSSMRA80A0MF2LSZ` | no | **sì** | no | **no** | sì | Omocodia: giorno `0M` = 01 |
| `RSSMRA80APQF2LSC` | no | sì | no | **sì** | no | Giorno `PQ` = 34 |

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

---

[Esempio precedente](02-banco_di_prova_delle_regex.md) · [Esempi del capitolo](README.md) · [Esempio successivo](04-libreria_di_funzioni_di_validazione.md)
