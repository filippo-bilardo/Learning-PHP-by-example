<?php

declare(strict_types=1);

require dirname(__DIR__) . '/sessione.php';
avviaSessione('CORSODATI06');

$errore = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    controllaCsrf();
    $scelta = post('visualizzazione');

    if ($scelta === 'predefinita') {
        unset($_SESSION['visualizzazione']);
        vai('preferenza.php');
    }
    if (in_array($scelta, ['elenco', 'schede'], true)) {
        $_SESSION['visualizzazione'] = $scelta;
        vai('preferenza.php');
    }
    http_response_code(422);
    $errore = 'Seleziona un’opzione valida.';
}

$visualizzazione = $_SESSION['visualizzazione'] ?? 'elenco';
?>
<!doctype html>
<html lang="it">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Preferenza in sessione</title>
</head>
<body>
    <h1>Preferenza in sessione</h1>
    <p>Visualizzazione attiva: <?= e($visualizzazione) ?>.</p>
    <p>Aperture del contatore: <?= $_SESSION['visite'] ?? 0 ?>.</p>
    <?php if ($errore !== ''): ?>
        <p role="alert"><?= e($errore) ?></p>
    <?php endif; ?>
    <form method="post" action="preferenza.php">
        <input type="hidden" name="csrf" value="<?= e(tokenCsrf()) ?>">
        <label for="visualizzazione">Visualizzazione</label>
        <select id="visualizzazione" name="visualizzazione">
            <option value="elenco"<?= $visualizzazione === 'elenco' ? ' selected' : '' ?>>Elenco</option>
            <option value="schede"<?= $visualizzazione === 'schede' ? ' selected' : '' ?>>Schede</option>
            <option value="predefinita">Ripristina il valore predefinito</option>
        </select>
        <button>Salva</button>
    </form>
    <p><a href="contatore.php">Torna al contatore</a></p>
</body>
</html>
