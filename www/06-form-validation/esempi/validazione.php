<?php
declare(strict_types=1);

/*
 * Libreria di funzioni di validazione riutilizzabili: copia della libreria
 * dell'esempio 03 del capitolo 05, così il capitolo resta autonomo.
 * Ogni funzione riceve testo già acquisito e restituisce un risultato
 * verificabile: un valore convertito, null oppure un messaggio di errore.
 * Il file non produce output: si include con require_once.
 */

require_once __DIR__ . '/../supporto.php';

/** Vero se il testo è codificato correttamente in UTF-8. */
function utf8Valido(string $testo): bool
{
    // Con il modificatore u un pattern vuoto fallisce sui byte non UTF-8.
    return preg_match('//u', $testo) === 1;
}

/**
 * Conta i caratteri (code point) di un testo UTF-8 valido.
 * Usa mbstring quando è disponibile; altrimenti conta con una regex Unicode.
 */
function contaCaratteri(string $testo): int
{
    if (function_exists('mb_strlen')) {
        return mb_strlen($testo, 'UTF-8');
    }
    return (int) preg_match_all('/./su', $testo);
}

/** Controlla un testo obbligatorio e la sua lunghezza in caratteri. */
function erroreTesto(string $testo, int $minimo, int $massimo): ?string
{
    if ($testo === '') {
        return 'Il campo è obbligatorio.';
    }
    if (!utf8Valido($testo)) {
        return 'Il testo contiene byte non validi.';
    }
    $lunghezza = contaCaratteri($testo);
    if ($lunghezza < $minimo || $lunghezza > $massimo) {
        return "Usa da $minimo a $massimo caratteri.";
    }
    return null;
}

/**
 * Nome o cognome: lettere di qualunque alfabeto, separate da un solo
 * spazio, apostrofo o trattino. Accetta «Niccolò», «D'Angelo», «Anna Maria».
 */
function erroreNomeProprio(string $nome, int $massimo = 50): ?string
{
    $errore = erroreTesto($nome, 1, $massimo);
    if ($errore !== null) {
        return $errore;
    }
    if (preg_match('/^\p{L}+(?:[ \'’-]\p{L}+)*$/u', $nome) !== 1) {
        return 'Usa solo lettere, separate da uno spazio, un apostrofo o un trattino.';
    }
    return null;
}

/** Email con il formato accettato da FILTER_VALIDATE_EMAIL. */
function erroreEmail(string $email): ?string
{
    if ($email === '') {
        return 'Il campo è obbligatorio.';
    }
    if (strlen($email) > 254 || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        return 'Inserisci un indirizzo email valido, per esempio nome@example.test.';
    }
    return null;
}

/** Intero nell'intervallo indicato oppure null. Lo zero è un valore valido. */
function interoInIntervallo(string $testo, int $minimo, int $massimo): ?int
{
    $valore = filter_var($testo, FILTER_VALIDATE_INT, [
        'options' => ['min_range' => $minimo, 'max_range' => $massimo],
    ]);
    return $valore === false ? null : $valore;
}

/**
 * Data nel formato AAAA-MM-GG prodotto da <input type="date">.
 * Rifiuta date inesistenti come 2025-02-30 invece di farle «scorrere».
 */
function dataIso(string $testo): ?DateTimeImmutable
{
    $data = DateTimeImmutable::createFromFormat('!Y-m-d', $testo);
    if ($data === false || $data->format('Y-m-d') !== $testo) {
        return null;
    }
    return $data;
}

/** Età in anni compiuti alla data indicata. */
function etaInAnni(DateTimeImmutable $nascita, DateTimeImmutable $oggi): int
{
    return $nascita->diff($oggi)->y;
}

/**
 * Elenca i requisiti che la password non rispetta.
 * Un array vuoto significa che la password è accettata.
 *
 * @return list<string>
 */
function requisitiPasswordMancanti(string $password, int $minimo = 8): array
{
    if (!utf8Valido($password)) {
        return ['caratteri codificati correttamente'];
    }
    $mancanti = [];
    if (contaCaratteri($password) < $minimo) {
        $mancanti[] = "almeno $minimo caratteri";
    }
    if (preg_match('/\p{Lu}/u', $password) !== 1) {
        $mancanti[] = 'una lettera maiuscola';
    }
    if (preg_match('/\p{Ll}/u', $password) !== 1) {
        $mancanti[] = 'una lettera minuscola';
    }
    if (preg_match('/\d/', $password) !== 1) {
        $mancanti[] = 'una cifra';
    }
    if (preg_match('/[^\p{L}\d]/u', $password) !== 1) {
        $mancanti[] = 'un carattere speciale';
    }
    return $mancanti;
}

/**
 * Normalizza un numero di telefono: toglie spazi, punti e trattini e
 * controlla che restino da 6 a 15 cifre, con un eventuale + iniziale.
 */
function telefonoNormalizzato(string $telefono): ?string
{
    $compatto = str_replace([' ', '.', '-'], '', $telefono);
    return preg_match('/^\+?[0-9]{6,15}$/', $compatto) === 1 ? $compatto : null;
}
