<?php

declare(strict_types=1);

require dirname(__DIR__) . '/06-gestione-delle-sessioni/sessione.php';
require __DIR__ . '/database.php';
avviaSessione('CORSOSESS07');
$profilo = richiediProfilo();
?>
<!doctype html>
<html lang="it">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Profilo dal database</title>
</head>
<body>
    <h1>Profilo dal database</h1>
    <dl>
        <dt>Nome utente</dt><dd><?= e($profilo['username']) ?></dd>
        <dt>Identificativo utente</dt><dd><?= (int) $profilo['id'] ?></dd>
        <dt>Iscrizione</dt><dd><?= e($profilo['creato_il']) ?></dd>
    </dl>
    <p><a href="riservata.php">Area riservata</a></p>
</body>
</html>
