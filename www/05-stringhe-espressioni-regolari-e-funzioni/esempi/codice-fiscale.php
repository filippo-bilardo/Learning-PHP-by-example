<?php
declare(strict_types=1);

/*
 * Esempio 03 — Il codice fiscale: tante regex, meno codice (guida 02).
 * Funzioni e pattern per controllare un codice fiscale in modi diversi.
 * Posizioni (da 0): 0-5 cognome e nome, 6-7 anno, 8 mese, 9-10 giorno,
 * 11-14 comune, 15 carattere di controllo.
 */

// Le varianti di regex confrontate nella pagina.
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

// Regex che descrivono regole diverse, più o meno severe.
const CF_ALTRE_REGEX = [
    'solo 16 alfanumerici' => '/^[A-Z0-9]{16}\z/',
    'omocodia ammessa'     => '/^[A-Z]{6}[0-9LMNPQRSTUV]{2}[A-EHLMPR-T][0-9LMNPQRSTUV]{2}[A-Z][0-9LMNPQRSTUV]{3}[A-Z]\z/',
    'giorno 01-31 e 41-71' => '/^[A-Z]{6}\d{2}[A-EHLMPR-T](?:[04][1-9]|[1256]\d|[37][01])[A-Z]\d{3}[A-Z]\z/',
    // Tentativo di controllare giorno e omocodia insieme: contiene errori,
    // vedi la sezione 5 della pagina dell'esempio.
    'tutto in una regex'   => '/^[A-Z]{6}[0-9LMNPQRSTUV]{2}[ABCDEHLMPRST](?:[04][1-9]|[1256][0-9]|[37][01]|[LMNPQ][MNPQRSTUV]|[MNRST][LMNPQRSTUV]|[PU][LM])[A-Z][0-9LMNPQRSTUV]{3}[A-Z]$/i',    // Regex completa: terne di lettere, giorni del mese, anni bisestili,
    // codice del comune; vedi la sezione 5 della pagina dell'esempio.
    'regex completa'       => '/^(?:[A-Z][AEIOU][AEIOUX]|[AEIOU]X{2}|[B-DF-HJ-NP-TV-Z]{2}[A-Z]){2}(?:[\dLMNP-V]{2}(?:[A-EHLMPR-T](?:[04LQ][1-9MNP-V]|[15MR][\dLMNP-V]|[26NS][0-8LMNP-U])|[DHPS][37PT][0L]|[ACELMRT][37PT][01LM]|[AC-EHLMPR-T][26NS][9V])|(?:[02468LNQSU][048LQU]|[13579MPRTV][26NS])B[26NS][9V])(?:[A-MZ][1-9MNP-V][\dLMNP-V]{2}|[A-M][0L](?:[1-9MNP-V][\dLMNP-V]|[0L][1-9MNP-V]))[A-Z]$|^[0-9]{11}$/i',
];

// La stessa regola della prima regex, scritta senza espressioni regolari.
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

// Forma, giorno compatibile con il mese, carattere di controllo; omocodia compresa.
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
