<?php
declare(strict_types=1);

/*
 * Esempio 03 — Le funzioni in PHP.
 * Usa la libreria validazione.php e verifica ogni funzione con una tabella
 * di casi di prova: input, risultato atteso, risultato ottenuto.
 */

require_once __DIR__ . '/validazione.php';

// Funzione con parametro per riferimento: modifica la variabile del chiamante.
function normalizzaSpazi(string &$testo): void
{
    $testo = (string) preg_replace('/\s+/u', ' ', trim($testo));
}

// Funzione variadica: riceve un numero qualsiasi di messaggi.
function primoErrore(?string ...$messaggi): ?string
{
    foreach ($messaggi as $messaggio) {
        if ($messaggio !== null) {
            return $messaggio;
        }
    }
    return null;
}

// Variabile statica: conserva il valore fra una chiamata e l'altra.
function prossimoNumeroCaso(): int
{
    static $contatore = 0;
    return ++$contatore;
}

$oggi = new DateTimeImmutable('2026-12-12');
$frase = "  Anna   Maria\tRossi ";
normalizzaSpazi($frase); // dopo la chiamata $frase è cambiata

// Ogni caso: [descrizione, closure che calcola il risultato, valore atteso].
// Le arrow function (fn) leggono automaticamente le variabili esterne.
$casi = [
    ['contaCaratteri("Niccolò")', fn () => contaCaratteri('Niccolò'), 7],
    ['strlen("Niccolò") per confronto', fn () => strlen('Niccolò'), 8],
    ['utf8Valido("\xC3\x28")', fn () => utf8Valido("\xC3\x28"), false],
    ['erroreNomeProprio("D\'Angelo")', fn () => erroreNomeProprio("D'Angelo"), null],
    ['erroreNomeProprio("Anna  Maria")', fn () => erroreNomeProprio('Anna  Maria') !== null, true],
    ['erroreNomeProprio("R2D2")', fn () => erroreNomeProprio('R2D2') !== null, true],
    ['erroreEmail("ada@example.test")', fn () => erroreEmail('ada@example.test'), null],
    ['erroreEmail("ada@")', fn () => erroreEmail('ada@') !== null, true],
    ['interoInIntervallo("0", 0, 10)', fn () => interoInIntervallo('0', 0, 10), 0],
    ['interoInIntervallo("11", 0, 10)', fn () => interoInIntervallo('11', 0, 10), null],
    ['interoInIntervallo("3.5", 0, 10)', fn () => interoInIntervallo('3.5', 0, 10), null],
    ['dataIso("2024-02-29")?->format("d/m/Y")', fn () => dataIso('2024-02-29')?->format('d/m/Y'), '29/02/2024'],
    ['dataIso("2025-02-29")', fn () => dataIso('2025-02-29'), null],
    ['etaInAnni(dataIso("2010-12-13"), $oggi)', fn () => etaInAnni(dataIso('2010-12-13'), $oggi), 15],
    ['requisitiPasswordMancanti("Abcdef1!")', fn () => requisitiPasswordMancanti('Abcdef1!'), []],
    ['requisitiPasswordMancanti("abc")', fn () => count(requisitiPasswordMancanti('abc')), 4],
    ['requisitiPasswordMancanti("Abcdef1!", minimo: 12)', fn () => requisitiPasswordMancanti('Abcdef1!', minimo: 12), ['almeno 12 caratteri']],
    ['telefonoNormalizzato("+39 333 123-4567")', fn () => telefonoNormalizzato('+39 333 123-4567'), '+393331234567'],
    ['telefonoNormalizzato("333abc")', fn () => telefonoNormalizzato('333abc'), null],
    ['normalizzaSpazi($frase) per riferimento', fn () => $frase, 'Anna Maria Rossi'],
    ['primoErrore(null, "A", "B")', fn () => primoErrore(null, 'A', 'B'), 'A'],
];

$superati = 0;
$risultati = [];
foreach ($casi as [$descrizione, $calcola, $atteso]) {
    $ottenuto = $calcola();
    $ok = $ottenuto === $atteso; // confronto stretto: valore e tipo
    $superati += $ok ? 1 : 0;
    $risultati[] = [prossimoNumeroCaso(), $descrizione, $atteso, $ottenuto, $ok];
}
?>
<!doctype html>
<html lang="it">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>02 — Le funzioni in PHP</title>
    <link rel="stylesheet" href="stile.css">
</head>
<body>
<main>
    <h1>02 — Le funzioni in PHP</h1>
    <p>Casi superati: <strong><?= $superati ?> su <?= count($casi) ?></strong>
        (data di riferimento <?= $oggi->format('d/m/Y') ?>).</p>
    <table>
        <thead><tr><th>N.</th><th>Chiamata</th><th>Atteso</th><th>Ottenuto</th><th>Esito</th></tr></thead>
        <tbody>
        <?php foreach ($risultati as [$numero, $descrizione, $atteso, $ottenuto, $ok]): ?>
            <tr>
                <td><?= $numero ?></td>
                <td><code><?= h($descrizione) ?></code></td>
                <td><code><?= h(var_export($atteso, true)) ?></code></td>
                <td><code><?= h(var_export($ottenuto, true)) ?></code></td>
                <td class="<?= $ok ? 'ok' : 'ko' ?>"><?= $ok ? 'OK' : 'KO' ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <p>Sorgente delle funzioni: <code>validazione.php</code>.</p>
    <p><a href="index.php">Elenco degli esempi</a></p>
</main>
</body>
</html>
