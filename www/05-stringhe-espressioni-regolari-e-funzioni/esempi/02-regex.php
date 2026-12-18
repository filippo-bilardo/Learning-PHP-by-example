<?php
declare(strict_types=1);

/*
 * Esempio 02 — Le espressioni regolari in PHP.
 * Un piccolo banco di prova: si sceglie o si scrive un pattern, si
 * inseriscono alcune stringhe (una per riga) e si osserva l'esito di
 * preg_match per ciascuna, con i gruppi catturati e gli eventuali errori.
 * Strumento di laboratorio: non pubblicarlo su un server accessibile a tutti.
 */

require_once __DIR__ . '/../supporto.php';

// Pattern pronti. Sono scritti con il delimitatore ~ e il modificatore u.
const PATTERN_PRONTI = [
    'cap' => ['CAP italiano', '~^[0-9]{5}$~', "20121\n2012\n201210\n2O121"],
    'provincia' => ['Sigla di provincia', '~^[A-Z]{2}$~', "MI\nmi\nMIL"],
    'username' => ['Username', '~^[a-z0-9_]{3,20}$~', "ada_99\nAda\nab\nada rossi"],
    'nome' => ['Nome con lettere Unicode', '~^\p{L}+(?:[ \'’-]\p{L}+)*$~u', "Niccolò\nD'Angelo\nAnna Maria\nAnna  Maria\nR2D2"],
    'codice_fiscale' => ['Codice fiscale (formato)', '~^[A-Z]{6}[0-9LMNPQRSTUV]{2}[ABCDEHLMPRST][0-9LMNPQRSTUV]{2}[A-Z][0-9LMNPQRSTUV]{3}[A-Z]$~',
        "RSSMRA80A01F205X\nRSSMRA80A01F20\nrssmra80a01f205x"],
    'data' => ['Data AAAA-MM-GG con gruppi', '~^(\d{4})-(\d{2})-(\d{2})$~', "2026-12-12\n12/12/2026\n2026-02-30"],
    'ancora' => ['Ancora $ oppure \z', '~^[0-9]{5}\z~', "20121\n2012"],
];

$scelta = testoRicevuto($_GET, 'pronto') ?? 'cap';
[, $patternPredefinito, $provePredefinite] = PATTERN_PRONTI[$scelta] ?? PATTERN_PRONTI['cap'];
$pattern = testoRicevuto($_GET, 'pattern') ?? $patternPredefinito;
$prove = testoRicevuto($_GET, 'prove') ?? $provePredefinite;

// Limita il backtracking: un pattern mal scritto non blocca il server.
ini_set('pcre.backtrack_limit', '100000');

/**
 * Esegue preg_match intercettando il warning di un pattern non valido.
 *
 * @return array{esito: int|false, gruppi: array<int|string, string>, errore: string}
 */
function provaPattern(string $pattern, string $testo): array
{
    $avviso = '';
    set_error_handler(static function (int $livello, string $messaggio) use (&$avviso): bool {
        $avviso = $messaggio;
        return true; // il warning è gestito qui e non viene stampato
    });
    $gruppi = [];
    $esito = preg_match($pattern, $testo, $gruppi);
    restore_error_handler();

    $errore = $avviso !== '' ? $avviso : ($esito === false ? preg_last_error_msg() : '');
    return ['esito' => $esito, 'gruppi' => $gruppi, 'errore' => $errore];
}

// Con la casella «a capo» ogni stringa termina con "\n", come può
// accadere con un valore inviato da una textarea o da un client.
$acapo = ($_GET['acapo'] ?? '') === '1';
$righe = preg_split('/\R/', $prove) ?: [];
if ($acapo) {
    $righe = array_map(static fn (string $riga): string => $riga . "\n", $righe);
}
?>
<!doctype html>
<html lang="it">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>02 — Le espressioni regolari in PHP</title>
    <link rel="stylesheet" href="stile.css">
</head>
<body>
<main>
    <h1>02 — Le espressioni regolari in PHP</h1>

    <p>Pattern pronti:
        <?php foreach (PATTERN_PRONTI as $chiave => [$etichetta]): ?>
            <a href="02-regex.php?pronto=<?= h($chiave) ?>"><?= h($etichetta) ?></a> ·
        <?php endforeach; ?>
    </p>

    <form method="get" action="02-regex.php">
        <input type="hidden" name="pronto" value="<?= h($scelta) ?>">
        <p><label for="pattern">Pattern completo di delimitatori e modificatori</label>
            <input id="pattern" name="pattern" value="<?= h($pattern) ?>" spellcheck="false"></p>
        <p><label for="prove">Stringhe di prova, una per riga</label>
            <textarea id="prove" name="prove" rows="6" spellcheck="false"><?= h($prove) ?></textarea></p>
        <p><label for="acapo"><input id="acapo" name="acapo" type="checkbox" value="1"<?= $acapo ? ' checked' : '' ?>>
            Aggiungi un a capo (<code>\n</code>) alla fine di ogni stringa</label></p>
        <button type="submit">Prova</button>
    </form>

    <h2>Risultati di <code>preg_match(<?= h(var_export($pattern, true)) ?>, $testo)</code></h2>
    <table>
        <thead><tr><th>Testo</th><th>Esito</th><th>Gruppi catturati / errore</th></tr></thead>
        <tbody>
        <?php foreach ($righe as $riga): ?>
            <?php $r = provaPattern($pattern, $riga); ?>
            <tr>
                <td><code><?= h(var_export($riga, true)) ?></code></td>
                <td class="<?= $r['esito'] === 1 ? 'ok' : 'ko' ?>"><?= h(var_export($r['esito'], true)) ?></td>
                <td><?= $r['errore'] !== ''
                        ? '<span class="ko">' . h($r['errore']) . '</span>'
                        : '<code>' . h(var_export($r['gruppi'], true)) . '</code>' ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <p><code>1</code> = corrisponde, <code>0</code> = non corrisponde,
        <code>false</code> = errore (pattern non valido o limite superato).</p>

    <p><a href="index.php">Elenco degli esempi</a></p>
</main>
</body>
</html>
