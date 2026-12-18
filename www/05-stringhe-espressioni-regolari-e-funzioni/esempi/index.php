<?php
declare(strict_types=1);

// Elenco degli esempi del capitolo 05 — Stringhe, espressioni regolari e funzioni.
const ESEMPI = [
    '01-stringhe.php' => '01 — Le stringhe in PHP',
    '02-regex.php' => '02 — Le espressioni regolari in PHP: banco di prova',
    '03-codice-fiscale.php' => '03 — Il codice fiscale: tante regex, meno codice',
    '04-funzioni.php' => '04 — Le funzioni in PHP: libreria di validazione e casi di prova',
    '05-contatti-mescolato.php' => '05a — Modulo contatti con PHP e HTML mescolati (da non imitare)',
    '05-contatti.php' => '05b — Modulo contatti con logica, controllore e viste separati',
];
?>
<!doctype html>
<html lang="it">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Capitolo 05 — Stringhe, espressioni regolari e funzioni</title>
    <link rel="stylesheet" href="stile.css">
</head>
<body>
<main>
    <h1>Capitolo 05 — Stringhe, espressioni regolari e funzioni</h1>
    <ul>
        <?php foreach (ESEMPI as $file => $titolo): ?>
            <li><a href="<?= $file ?>"><?= $titolo ?></a></li>
        <?php endforeach; ?>
    </ul>
    <p><a href="../../">Indice del corso</a> · <a href="../../06-form-validation/">Laboratorio di validazione del capitolo 06</a></p>
</main>
</body>
</html>
