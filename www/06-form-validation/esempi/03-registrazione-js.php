<?php
declare(strict_types=1);

/*
 * Esempio 03 — Validazione lato client con JavaScript.
 * Il form e la validazione PHP sono quelli dell'esempio 02. In più
 * 03-registrazione.js controlla i campi mentre si scrive e prima
 * dell'invio. Senza JavaScript la pagina continua a funzionare:
 * restano i controlli HTML e, soprattutto, quelli PHP.
 */

require_once __DIR__ . '/registrazione.php';

header('Cache-Control: no-store');
$oggi = new DateTimeImmutable('today');
$metodo = $_SERVER['REQUEST_METHOD'] ?? '';
$inviato = $metodo === 'POST';
$novalidate = false;
$azione = '03-registrazione-js.php';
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
    <title>06 — Validazione con JavaScript</title>
    <link rel="stylesheet" href="stile.css">
    <script src="03-registrazione.js" defer></script>
</head>
<body>
<main>
    <h1>06 — Validazione lato client con JavaScript</h1>

    <?php if ($inviato && $errori === []): ?>
        <h2>Registrazione accettata dal server</h2>
        <table>
            <?php foreach ($dati as $etichetta => $valoreCampo): ?>
                <tr><th scope="row"><?= h($etichetta) ?></th><td><?= h($valoreCampo) ?></td></tr>
            <?php endforeach; ?>
        </table>
        <p><a href="<?= h($azione) ?>">Nuova registrazione</a></p>
    <?php else: ?>
        <p>JavaScript controlla i campi mentre scrivi; PHP ripete tutti i controlli dopo l'invio.</p>
        <?php require __DIR__ . '/registrazione-form.php'; ?>
        <ul id="requisiti-password" hidden aria-live="polite">
            <li data-regola="lunghezza">Almeno <?= PASSWORD_MINIMA ?> caratteri</li>
            <li data-regola="maiuscola">Una lettera maiuscola</li>
            <li data-regola="minuscola">Una lettera minuscola</li>
            <li data-regola="cifra">Una cifra</li>
            <li data-regola="simbolo">Un carattere speciale</li>
        </ul>
    <?php endif; ?>

    <p><a href="index.php">Elenco degli esempi</a></p>
</main>
</body>
</html>
