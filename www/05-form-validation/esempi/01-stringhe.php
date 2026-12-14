<?php
declare(strict_types=1);

/*
 * Esempio 01 — Le stringhe in PHP.
 * Applica le funzioni principali a un testo scelto dall'utente (GET ?testo=)
 * e mostra il risultato con var_export, così da vedere anche tipo e spazi.
 */

require_once __DIR__ . '/../supporto.php';

$testo = testoRicevuto($_GET, 'testo') ?? "  Niccolò D'Angelo  ";
$pulito = trim($testo);
$mb = function_exists('mb_strlen'); // l'estensione mbstring è installata?

// Ogni riga: [codice mostrato, risultato calcolato].
$righe = [
    ['strlen($testo)', strlen($testo)],
    ['mb_strlen($testo)', $mb ? mb_strlen($testo) : 'mbstring non disponibile'],
    ['trim($testo)', $pulito],
    ['strtoupper($pulito)', strtoupper($pulito)],
    ['mb_strtoupper($pulito)', $mb ? mb_strtoupper($pulito) : 'mbstring non disponibile'],
    ['substr($pulito, 0, 7)', substr($pulito, 0, 7)],
    ['mb_substr($pulito, 0, 7)', $mb ? mb_substr($pulito, 0, 7) : 'mbstring non disponibile'],
    ['strpos($pulito, " ")', strpos($pulito, ' ')],
    ['strpos($pulito, "#")', strpos($pulito, '#')],
    ['str_contains($pulito, "\'")', str_contains($pulito, "'")],
    ['str_starts_with($pulito, "Nic")', str_starts_with($pulito, 'Nic')],
    ['str_replace("\'", "’", $pulito)', str_replace("'", '’', $pulito)],
    ['explode(" ", $pulito)', explode(' ', $pulito)],
    ['implode("-", explode(" ", $pulito))', implode('-', explode(' ', $pulito))],
    ['ucfirst(strtolower("ROSSI"))', ucfirst(strtolower('ROSSI'))],
    ['str_pad("7", 3, "0", STR_PAD_LEFT)', str_pad('7', 3, '0', STR_PAD_LEFT)],
    ['sprintf("%s ha %d byte", $pulito, strlen($pulito))', sprintf('%s ha %d byte', $pulito, strlen($pulito))],
    ['"Ciao " . $pulito', 'Ciao ' . $pulito],
    ['htmlspecialchars("<b>$pulito</b>")', htmlspecialchars("<b>$pulito</b>")],
];

// Apici, heredoc e nowdoc a confronto. Il codice è scritto in un nowdoc,
// quindi PHP non interpreta né variabili né sequenze di escape.
$nome = 'Ada';
$codiceApici = <<<'CODICE'
$nome = 'Ada';
$a = 'Ciao $nome\n';   // apici singoli
$b = "Ciao $nome\n";   // doppi apici
$c = <<<TESTO
    Ciao {$nome}!
    TESTO;             // heredoc
$d = <<<'TESTO'
    Ciao {$nome}!
    TESTO;             // nowdoc
CODICE;
$a = 'Ciao $nome\n';
$b = "Ciao $nome\n";
$c = <<<TESTO
    Ciao {$nome}!
    TESTO;
$d = <<<'TESTO'
    Ciao {$nome}!
    TESTO;
?>
<!doctype html>
<html lang="it">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>01 — Le stringhe in PHP</title>
    <link rel="stylesheet" href="stile.css">
</head>
<body>
<main>
    <h1>01 — Le stringhe in PHP</h1>
    <form method="get" action="01-stringhe.php">
        <label for="testo">Testo da analizzare</label>
        <input id="testo" name="testo" value="<?= h($testo) ?>">
        <button type="submit">Analizza</button>
    </form>
    <p>Prova anche: un testo con soli spazi, <code>&lt;script&gt;</code>, una parola con emoji.</p>

    <h2>Funzioni sulle stringhe</h2>
    <table>
        <thead><tr><th>Espressione</th><th>Risultato (<code>var_export</code>)</th></tr></thead>
        <tbody>
        <?php foreach ($righe as [$codice, $risultato]): ?>
            <tr><td><code><?= h($codice) ?></code></td><td><pre><?= h(var_export($risultato, true)) ?></pre></td></tr>
        <?php endforeach; ?>
        </tbody>
    </table>

    <h2>Apici, heredoc e nowdoc</h2>
    <pre><?= h($codiceApici) ?></pre>
    <table>
        <tr><th>$a</th><td><pre><?= h(var_export($a, true)) ?></pre></td></tr>
        <tr><th>$b</th><td><pre><?= h(var_export($b, true)) ?></pre></td></tr>
        <tr><th>$c</th><td><pre><?= h(var_export($c, true)) ?></pre></td></tr>
        <tr><th>$d</th><td><pre><?= h(var_export($d, true)) ?></pre></td></tr>
    </table>

    <p><a href="index.php">Elenco degli esempi</a></p>
</main>
</body>
</html>
