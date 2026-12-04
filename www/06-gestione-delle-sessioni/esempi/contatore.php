<?php

declare(strict_types=1);

require dirname(__DIR__) . '/sessione.php';
avviaSessione('CORSODATI06');

$_SESSION['visite'] = ($_SESSION['visite'] ?? 0) + 1;
?>
<!doctype html>
<html lang="it">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Visite in sessione</title>
</head>
<body>
    <h1>Visite in sessione</h1>
    <p>Aperture del contatore: <?= $_SESSION['visite'] ?>.</p>
    <p><a href="preferenza.php">Cambia la preferenza di visualizzazione</a></p>
    <p><a href="../">Laboratorio di accesso</a></p>
</body>
</html>
