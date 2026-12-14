<?php
declare(strict_types=1);

/*
 * Esempio 04 — Validazione dei dati in HTML5.
 * Il form usa solo i controlli del browser. PHP NON valida: mostra
 * esattamente ciò che ha ricevuto, per dimostrare che i vincoli HTML
 * si possono aggirare (?novalidate=1, strumenti per sviluppatori, curl).
 */

require_once __DIR__ . '/registrazione.php';

header('Cache-Control: no-store');
$oggi = new DateTimeImmutable('today');
$inviato = ($_SERVER['REQUEST_METHOD'] ?? '') === 'POST';
$novalidate = ($_GET['novalidate'] ?? '') === '1';
$azione = '04-registrazione-html5.php' . ($novalidate ? '?novalidate=1' : '');
$campi = $inviato ? $_POST : [];
$errori = [];

// Le password non vengono mostrate neppure in questa pagina di prova.
$ricevuti = $campi;
foreach (['password', 'conferma'] as $segreto) {
    if (isset($ricevuti[$segreto])) {
        $ricevuti[$segreto] = '(nascosta, ' . (is_string($ricevuti[$segreto]) ? strlen($ricevuti[$segreto]) . ' byte' : 'non testuale') . ')';
    }
}
?>
<!doctype html>
<html lang="it">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>04 — Validazione in HTML5</title>
    <link rel="stylesheet" href="stile.css">
</head>
<body>
<main>
    <h1>04 — Validazione dei dati in HTML5</h1>
    <p>Controlli del browser:
        <strong><?= $novalidate ? 'disattivati (novalidate)' : 'attivi' ?></strong>.
        <a href="04-registrazione-html5.php<?= $novalidate ? '' : '?novalidate=1' ?>">
            <?= $novalidate ? 'Riattiva i controlli' : 'Disattiva i controlli' ?></a>
    </p>

    <?php if ($inviato): ?>
        <h2>Dati arrivati al server (nessuna validazione PHP)</h2>
        <pre><?= h(var_export($ricevuti, true)) ?></pre>
        <p>Tutti i valori sono stringhe; i campi vuoti arrivano come <code>''</code>,
            la checkbox non selezionata e il form senza campi non arrivano affatto.</p>
    <?php endif; ?>

    <?php require __DIR__ . '/registrazione-form.php'; ?>

    <p><a href="index.php">Elenco degli esempi</a></p>
</main>
</body>
</html>
