<?php
declare(strict_types=1);

/*
 * Esempio 07 — Separare PHP e HTML (guida 09).
 * Questo file è il «controllore»: legge la richiesta, chiama la logica,
 * sceglie codice HTTP e vista. Non contiene HTML.
 * Confrontalo con 07-contatti-mescolato.php, che fa le stesse cose
 * mescolando elaborazione e output.
 */

require_once __DIR__ . '/contatti.php';
require_once __DIR__ . '/vista.php';

// 1. Elaborazione: nessun output prima di aver deciso header e codice.
header('Cache-Control: no-store');
$metodo = $_SERVER['REQUEST_METHOD'] ?? '';
if (!in_array($metodo, ['GET', 'HEAD', 'POST'], true)) {
    header('Allow: GET, HEAD, POST');
    http_response_code(405);
    exit('Metodo non ammesso.');
}

$inviato = $metodo === 'POST';
$esito = $inviato
    ? validaContatto($_POST)
    : ['valori' => [], 'errori' => [], 'dati' => []];

if ($inviato && $esito['errori'] !== []) {
    http_response_code(400);
}

// 2. Presentazione: si sceglie la vista e le si passano solo i dati necessari.
if ($inviato && $esito['errori'] === []) {
    $contenuto = vista('contatti-inviato', ['dati' => $esito['dati']]);
} else {
    $contenuto = vista('contatti-form', [
        'valori' => $esito['valori'],
        'errori' => $esito['errori'],
        'argomenti' => ARGOMENTI,
    ]);
}

echo vista('pagina', [
    'titolo' => '07 — Scrivi alla redazione',
    'contenuto' => $contenuto,
]);
