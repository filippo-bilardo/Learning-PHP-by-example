<?php
declare(strict_types=1);

/*
 * Esempio 03 — Il codice fiscale: tante regex, meno codice.
 * Ogni riga della textarea è un codice da provare. La tabella confronta
 * il controllo scritto senza regex, quattro scritture equivalenti della
 * stessa regex, regex con regole diverse e la funzione completa.
 */

require_once __DIR__ . '/../supporto.php';
require_once __DIR__ . '/codice-fiscale.php';

const CASI_PREDEFINITI = <<<'TESTO'
    RSSMRA80A01F205X
    rssmra80a01f205x
    RSSMRA80A01F205A
    RSSMRA80A01F20
    RSSMRA80Z01F205T
    VRDLGU85T41H501M
    RSSMRA80A35F205N
    RSSMRA80B30F205A
    RSSMRA80A0MF2LSZ
    RSSMRA80APQF2LSC
    TESTO;

$prove = testoRicevuto($_GET, 'prove') ?? CASI_PREDEFINITI;
$codici = array_values(array_filter(
    array_map('trim', preg_split('/\R/', $prove) ?: []),
    static fn (string $riga): bool => $riga !== ''
));

// Simbolo di esito per una cella della tabella.
function esito(bool $valido): string
{
    return $valido ? '<span class="ok">sì</span>' : '<span class="ko">no</span>';
}

// Esegue le regex di un elenco su un codice: nome => true/false.
function provaRegex(array $elenco, string $cf): array
{
    return array_map(static fn (string $p): bool => preg_match($p, $cf) === 1, $elenco);
}
?>
<!doctype html>
<html lang="it">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>03 — Il codice fiscale: tante regex, meno codice</title>
    <link rel="stylesheet" href="stile.css">
</head>
<body>
<main>
    <h1>03 — Il codice fiscale: tante regex, meno codice</h1>

    <form method="get" action="03-codice-fiscale.php">
        <p><label for="prove">Codici da provare, uno per riga</label>
            <textarea id="prove" name="prove" rows="10" spellcheck="false"><?= h($prove) ?></textarea></p>
        <button type="submit">Confronta</button>
        <a href="03-codice-fiscale.php">Ripristina i casi predefiniti</a>
    </form>

    <h2>1. Stessa regola: codice senza regex e quattro regex equivalenti</h2>
    <table>
        <thead><tr>
            <th>Codice</th><th>Senza regex</th>
            <?php foreach (array_keys(CF_REGEX) as $nome): ?><th><?= h($nome) ?></th><?php endforeach; ?>
        </tr></thead>
        <tbody>
        <?php foreach ($codici as $cf): ?>
            <tr>
                <td><code><?= h($cf) ?></code></td>
                <td><?= esito(formaSenzaRegex($cf)) ?></td>
                <?php foreach (provaRegex(CF_REGEX, $cf) as $valido): ?><td><?= esito($valido) ?></td><?php endforeach; ?>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

    <h2>2. Regole diverse e funzione completa</h2>
    <table>
        <thead><tr>
            <th>Codice</th>
            <?php foreach (array_keys(CF_ALTRE_REGEX) as $nome): ?><th><?= h($nome) ?></th><?php endforeach; ?>
            <th>codiceFiscaleValido()</th>
        </tr></thead>
        <tbody>
        <?php foreach ($codici as $cf): ?>
            <tr>
                <td><code><?= h($cf) ?></code></td>
                <?php foreach (provaRegex(CF_ALTRE_REGEX, $cf) as $valido): ?><td><?= esito($valido) ?></td><?php endforeach; ?>
                <td><?= esito(codiceFiscaleValido($cf)) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

    <h2>3. Le parti estratte dai gruppi con nome</h2>
    <table>
        <thead><tr><th>Codice</th><th>Cognome</th><th>Nome</th><th>Anno</th><th>Mese</th><th>Giorno</th><th>Comune</th><th>Controllo</th></tr></thead>
        <tbody>
        <?php foreach ($codici as $cf): ?>
            <?php if (preg_match(CF_REGEX['gruppi con nome'], $cf, $p) === 1): ?>
                <tr>
                    <td><code><?= h($cf) ?></code></td>
                    <td><?= h($p['cognome']) ?></td><td><?= h($p['nome']) ?></td><td><?= h($p['anno']) ?></td>
                    <td><?= h($p['mese']) ?></td><td><?= h($p['giorno']) ?></td><td><?= h($p['comune']) ?></td>
                    <td><?= h($p['controllo']) ?></td>
                </tr>
            <?php endif; ?>
        <?php endforeach; ?>
        </tbody>
    </table>

    <p><a href="index.php">Elenco degli esempi</a></p>
</main>
</body>
</html>
