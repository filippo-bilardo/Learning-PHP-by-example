<?php
declare(strict_types=1);

// Elenco degli esempi delle guide del capitolo 05.
const ESEMPI = [
    '01-stringhe.php' => '01 — Le stringhe in PHP',
    '02-funzioni.php' => '02 — Le funzioni in PHP: libreria di validazione e casi di prova',
    '03-regex.php' => '03 — Le espressioni regolari in PHP: banco di prova',
    '04-registrazione-html5.php' => '04 — Validazione dei dati in HTML5',
    '05-registrazione-php.php' => '05 — Validazione lato server con PHP',
    '06-registrazione-js.php' => '06 — Validazione lato client con JavaScript',
    '07-contatti-mescolato.php' => '07a — Modulo contatti con PHP e HTML mescolati (da non imitare)',
    '07-contatti.php' => '07b — Modulo contatti con logica, controllore e viste separati',
];
?>
<!doctype html>
<html lang="it">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Capitolo 05 — Esempi delle guide</title>
    <link rel="stylesheet" href="stile.css">
</head>
<body>
<main>
    <h1>Capitolo 05 — Esempi delle guide</h1>
    <ul>
        <?php foreach (ESEMPI as $file => $titolo): ?>
            <li><a href="<?= $file ?>"><?= $titolo ?></a></li>
        <?php endforeach; ?>
    </ul>
    <p><a href="../">Laboratorio di iscrizione del capitolo 05</a></p>
</main>
</body>
</html>
