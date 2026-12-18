<?php
declare(strict_types=1);

/*
 * Logica del modulo contatti (esempio 05, guida 04).
 * Solo costanti e funzioni: nessun output, nessuna lettura di $_POST.
 */

require_once __DIR__ . '/validazione.php';

const ARGOMENTI = [
    'lezioni' => 'Lezioni ed esercizi',
    'laboratorio' => 'Laboratorio',
    'altro' => 'Altro',
];
const MESSAGGIO_MIN = 10;
const MESSAGGIO_MAX = 1000;

/**
 * Valida i campi del modulo contatti.
 *
 * @param array<string, mixed> $campi Dati ricevuti, di solito $_POST.
 * @return array{valori: array<string, string>, errori: array<string, string>, dati: array<string, string>}
 *         valori: testi da ripresentare nel form; errori: messaggi per campo;
 *         dati: etichette e valori del riepilogo, solo se non ci sono errori.
 */
function validaContatto(array $campi): array
{
    $valori = [
        'nome' => trim(testoRicevuto($campi, 'nome') ?? ''),
        'email' => trim(testoRicevuto($campi, 'email') ?? ''),
        'argomento' => testoRicevuto($campi, 'argomento') ?? '',
        'messaggio' => testoRicevuto($campi, 'messaggio') ?? '',
        'privacy' => testoRicevuto($campi, 'privacy') === 'si' ? 'si' : '',
    ];
    $errori = [];

    if (($errore = erroreNomeProprio($valori['nome'], 60)) !== null) {
        $errori['nome'] = $errore;
    }
    if (($errore = erroreEmail($valori['email'])) !== null) {
        $errori['email'] = $errore;
    }
    if (!array_key_exists($valori['argomento'], ARGOMENTI)) {
        $errori['argomento'] = 'Scegli un argomento tra quelli proposti.';
    }
    if (($errore = erroreTesto(trim($valori['messaggio']), MESSAGGIO_MIN, MESSAGGIO_MAX)) !== null) {
        $errori['messaggio'] = $errore;
    }
    if ($valori['privacy'] !== 'si') {
        $errori['privacy'] = 'Per inviare il messaggio accetta l’informativa.';
    }

    $dati = $errori !== [] ? [] : [
        'Nome' => $valori['nome'],
        'Email' => $valori['email'],
        'Argomento' => ARGOMENTI[$valori['argomento']],
        'Messaggio' => trim($valori['messaggio']),
    ];

    return ['valori' => $valori, 'errori' => $errori, 'dati' => $dati];
}
