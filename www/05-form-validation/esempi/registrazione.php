<?php
declare(strict_types=1);

/*
 * Regole del modulo di registrazione al gestore di attività (esempi 04–06).
 * Le costanti sono condivise dal template HTML e dalla validazione PHP,
 * così i due controlli non divergono.
 */

require_once __DIR__ . '/validazione.php';

const NOME_MAX = 50;
// Pattern senza delimitatori né ancore: va bene sia per l'attributo HTML
// pattern (ancorato automaticamente) sia per preg_match, dove si aggiungono.
const USERNAME_PATTERN = '[a-z0-9_]{3,20}';
const TELEFONO_PATTERN = '\+?[0-9 ]{6,20}';
const ETA_MINIMA = 14;
const ETA_MASSIMA = 120;
const PASSWORD_MINIMA = 8;
const RUOLI = ['studente' => 'Studente', 'docente' => 'Docente'];

/**
 * Valida i campi ricevuti e restituisce errori per campo e dati accettati.
 * Il riepilogo non contiene mai la password.
 *
 * @return array{errori: array<string, string>, dati: array<string, string>}
 */
function validaRegistrazione(array $campi, DateTimeImmutable $oggi): array
{
    $errori = [];

    // 1. Acquisizione e normalizzazione: trim su tutto tranne le password.
    $nome = trim(testoRicevuto($campi, 'nome') ?? '');
    $username = trim(testoRicevuto($campi, 'username') ?? '');
    $email = trim(testoRicevuto($campi, 'email') ?? '');
    $nascitaTesto = trim(testoRicevuto($campi, 'data_nascita') ?? '');
    $telefonoTesto = trim(testoRicevuto($campi, 'telefono') ?? '');
    $ruolo = testoRicevuto($campi, 'ruolo') ?? '';
    $password = testoRicevuto($campi, 'password') ?? '';
    $conferma = testoRicevuto($campi, 'conferma') ?? '';

    // 2. Validazione, un campo alla volta.
    $errore = erroreNomeProprio($nome, NOME_MAX);
    if ($errore !== null) {
        $errori['nome'] = $errore;
    }

    if (preg_match('/^' . USERNAME_PATTERN . '$/', $username) !== 1) {
        $errori['username'] = 'Da 3 a 20 caratteri: lettere minuscole, cifre o _.';
    }

    $errore = erroreEmail($email);
    if ($errore !== null) {
        $errori['email'] = $errore;
    }

    $nascita = dataIso($nascitaTesto);
    if ($nascita === null) {
        $errori['data_nascita'] = 'Inserisci una data valida nel formato AAAA-MM-GG.';
    } elseif ($nascita > $oggi) {
        $errori['data_nascita'] = 'La data di nascita non può essere nel futuro.';
    } else {
        $eta = etaInAnni($nascita, $oggi);
        if ($eta < ETA_MINIMA || $eta > ETA_MASSIMA) {
            $errori['data_nascita'] = 'L’età deve essere compresa fra ' . ETA_MINIMA . ' e ' . ETA_MASSIMA . ' anni.';
        }
    }

    // Campo facoltativo: vuoto è valido, se presente deve essere corretto.
    $telefono = '';
    if ($telefonoTesto !== '') {
        $telefono = telefonoNormalizzato($telefonoTesto) ?? '';
        if ($telefono === '') {
            $errori['telefono'] = 'Da 6 a 15 cifre, con un eventuale + iniziale.';
        }
    }

    if (!array_key_exists($ruolo, RUOLI)) {
        $errori['ruolo'] = 'Scegli uno dei ruoli proposti.';
    }

    $mancanti = requisitiPasswordMancanti($password, PASSWORD_MINIMA);
    if ($mancanti !== []) {
        $errori['password'] = 'La password deve contenere ' . implode(', ', $mancanti) . '.';
    }
    if ($conferma === '') {
        $errori['conferma'] = 'Ripeti la password.';
    } elseif (!hash_equals($password, $conferma)) {
        $errori['conferma'] = 'Le due password non coincidono.';
    }

    // Lo username non deve ripetere il nome (confronto senza maiuscole e spazi).
    if (!isset($errori['nome']) && !isset($errori['username'])
        && str_replace(' ', '', strtolower($nome)) === $username) {
        $errori['username'] = 'Scegli uno username diverso dal nome.';
    }

    if (testoRicevuto($campi, 'privacy') !== 'si') {
        $errori['privacy'] = 'Per registrarti devi accettare l’informativa.';
    }

    // 3. Dati per il riepilogo, solo se tutto è valido.
    $dati = [];
    if ($errori === []) {
        $dati = [
            'Nome' => $nome,
            'Username' => $username,
            'Email' => $email,
            'Data di nascita' => $nascita->format('d/m/Y'),
            'Telefono' => $telefono === '' ? 'Non indicato' : $telefono,
            'Ruolo' => RUOLI[$ruolo],
        ];
    }

    return ['errori' => $errori, 'dati' => $dati];
}
