<?php
declare(strict_types=1);

require_once __DIR__ . '/supporto.php';

header('Cache-Control: no-store');
$metodo = $_SERVER['REQUEST_METHOD'] ?? '';
$inviato = $metodo === 'POST';
$ammesso = $inviato || $metodo === 'GET' || $metodo === 'HEAD';
$testo = $inviato ? (testoRicevuto($_POST, 'quantita') ?? '') : '';
$quantita = false;

if ($inviato) {
    $quantita = filter_var($testo, FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 0, 'max_range' => 10],
    ]);
    if ($quantita === false) {
        http_response_code(400);
    }
} elseif (!$ammesso) {
    header('Allow: GET, HEAD, POST');
    http_response_code(405);
}
?>
<!doctype html>
<html lang="it">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Validare una quantità</title>
</head>
<body>
    <main>
        <h1>Validare una quantità</h1>
        <?php if (!$ammesso): ?>
            <p>Metodo non ammesso.</p>
        <?php elseif ($inviato && $quantita !== false): ?>
            <p>Quantità accettata: <?= h((string) $quantita) ?>.</p>
            <p><a href="quantita.php">Ripeti la prova</a></p>
        <?php else: ?>
            <?php if ($inviato): ?>
                <p id="errore-quantita" role="alert">Inserisci un intero fra 0 e 10.</p>
            <?php endif; ?>
            <form method="post" action="quantita.php">
                <label for="quantita">Quantità da 0 a 10</label>
                <input id="quantita" name="quantita" inputmode="numeric" value="<?= h($testo) ?>" required
                    <?= $inviato ? 'aria-describedby="errore-quantita" aria-invalid="true"' : '' ?>>
                <button type="submit">Verifica</button>
            </form>
        <?php endif; ?>
        <p><a href="index.php">Vai al modulo completo</a></p>
    </main>
</body>
</html>
