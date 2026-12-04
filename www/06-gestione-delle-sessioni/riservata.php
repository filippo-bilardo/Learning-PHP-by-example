<?php

declare(strict_types=1);

require __DIR__ . '/sessione.php';
avviaSessione('CORSOSESS06');
$utente = richiediUtente();
?>
<!doctype html>
<html lang="it">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Area riservata</title>
</head>
<body>
    <h1>Area riservata</h1>
    <p>Benvenuto, <?= e($utente['username']) ?>.</p>
    <p><a href="profilo.php">Il tuo profilo</a></p>
    <form method="post" action="logout.php">
        <input type="hidden" name="csrf" value="<?= e(tokenCsrf()) ?>">
        <button>Esci</button>
    </form>
</body>
</html>
