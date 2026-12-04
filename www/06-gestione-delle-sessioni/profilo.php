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
    <title>Profilo in sessione</title>
</head>
<body>
    <h1>Profilo in sessione</h1>
    <dl>
        <dt>Nome utente</dt><dd><?= e($utente['username']) ?></dd>
        <dt>Identificativo utente</dt><dd><?= $utente['id'] ?></dd>
    </dl>
    <p><a href="riservata.php">Area riservata ed uscita</a></p>
</body>
</html>
