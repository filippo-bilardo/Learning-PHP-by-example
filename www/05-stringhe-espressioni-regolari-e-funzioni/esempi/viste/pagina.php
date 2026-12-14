<?php
/**
 * Layout comune: struttura della pagina.
 * @var string $titolo    testo semplice, da codificare
 * @var string $contenuto HTML già prodotto da un'altra vista: non si codifica
 */
?>
<!doctype html>
<html lang="it">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= h($titolo) ?></title>
    <link rel="stylesheet" href="stile.css">
</head>
<body>
<main>
    <h1><?= h($titolo) ?></h1>
    <?= $contenuto ?>
    <p><a href="index.php">Elenco degli esempi</a></p>
</main>
</body>
</html>
