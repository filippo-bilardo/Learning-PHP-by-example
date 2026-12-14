<?php
declare(strict_types=1);

// Elenco degli esempi guidati del capitolo 06 — Form validation.
const ESEMPI = [
    '01-registrazione-html5.php' => '01 — Validazione dei dati in HTML5',
    '02-registrazione-php.php' => '02 — Validazione lato server con PHP',
    '03-registrazione-js.php' => '03 — Validazione lato client con JavaScript',
];
?>
<!doctype html>
<html lang="it">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Capitolo 06 — Esempi guidati di form validation</title>
    <link rel="stylesheet" href="stile.css">
</head>
<body>
<main>
    <h1>Capitolo 06 — Esempi guidati di form validation</h1>
    <ul>
        <?php foreach (ESEMPI as $file => $titolo): ?>
            <li><a href="<?= $file ?>"><?= $titolo ?></a></li>
        <?php endforeach; ?>
    </ul>
    <p><a href="../">Laboratorio di iscrizione del capitolo 06</a> · <a href="../../">Indice del corso</a></p>
</main>
</body>
</html>
