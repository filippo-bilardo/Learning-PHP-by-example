<?php
declare(strict_types=1);

/*
 * Esempio 05 — Validazione dei dati lato server con PHP.
 * Stesso form dell'esempio 04, ma ogni campo viene validato da PHP.
 * Con ?novalidate=1 il browser invia anche dati errati e si osservano
 * i messaggi prodotti dal server (codice HTTP 400).
 */

require_once __DIR__ . '/registrazione.php';

header('Cache-Control: no-store');
$oggi = new DateTimeImmutable('today');
$metodo = $_SERVER['REQUEST_METHOD'] ?? '';
$inviato = $metodo === 'POST';
$novalidate = ($_GET['novalidate'] ?? '') === '1';
$azione = '05-registrazione-php.php' . ($novalidate ? '?novalidate=1' : '');
$campi = $inviato ? $_POST : [];
$errori = [];
$dati = [];

if ($inviato) {
    ['errori' => $errori, 'dati' => $dati] = validaRegistrazione($campi, $oggi);
    if ($errori !== []) {
        http_response_code(400);
    }
} elseif ($metodo !== 'GET' && $metodo !== 'HEAD') {
    header('Allow: GET, HEAD, POST');
    http_response_code(405);
    exit('Metodo non ammesso.');
}
?>
<!doctype html>
<html lang="it">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>05 — Validazione lato server</title>
    <link rel="stylesheet" href="stile.css">
</head>
<body>
<main>
    <h1>05 — Validazione dei dati lato server con PHP</h1>

    <?php if ($inviato && $errori === []): ?>
        <h2>Registrazione accettata</h2>
        <table>
            <?php foreach ($dati as $etichetta => $valoreCampo): ?>
                <tr><th scope="row"><?= h($etichetta) ?></th><td><?= h($valoreCampo) ?></td></tr>
            <?php endforeach; ?>
        </table>
        <p>La prova termina qui: nessun dato viene salvato.</p>
        <p><a href="<?= h($azione) ?>">Nuova registrazione</a></p>
    <?php else: ?>
        <p>Controlli del browser:
            <strong><?= $novalidate ? 'disattivati' : 'attivi' ?></strong>.
            <a href="05-registrazione-php.php<?= $novalidate ? '' : '?novalidate=1' ?>">
                <?= $novalidate ? 'Riattiva i controlli' : 'Disattiva i controlli e prova solo PHP' ?></a>
        </p>
        <?php require __DIR__ . '/registrazione-form.php'; ?>
    <?php endif; ?>

    <p><a href="index.php">Elenco degli esempi</a></p>
</main>
</body>
</html>
