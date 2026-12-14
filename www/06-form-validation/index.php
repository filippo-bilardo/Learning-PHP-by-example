<?php
declare(strict_types=1);

require_once __DIR__ . '/iscrizione.php';

header('Cache-Control: no-store');
$metodo = $_SERVER['REQUEST_METHOD'] ?? '';
$inviato = $metodo === 'POST';
$metodoAmmesso = $inviato || $metodo === 'GET' || $metodo === 'HEAD';
$campi = $inviato ? $_POST : [];
$errori = [];
$dati = [];

if ($inviato) {
    ['errori' => $errori, 'dati' => $dati] = validaIscrizione($campi);
    if ($errori !== []) {
        http_response_code(400);
    }
} elseif (!$metodoAmmesso) {
    header('Allow: GET, HEAD, POST');
    http_response_code(405);
}

$iscrizioneValida = $inviato && $errori === [];
?>
<!doctype html>
<html lang="it">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Iscrizione a un laboratorio scolastico</title>
</head>
<body>
    <main>
        <h1>Iscrizione a un laboratorio scolastico</h1>
        <?php if (!$metodoAmmesso): ?>
            <p>Metodo non ammesso.</p>
            <p><a href="index.php">Apri il modulo</a></p>
        <?php elseif ($iscrizioneValida): ?>
            <h2>Riepilogo dei dati validi</h2>
            <dl>
                <?php foreach ($dati as $etichetta => $valore): ?>
                    <dt><?= h($etichetta) ?></dt>
                    <dd><?= h((string) $valore) ?></dd>
                <?php endforeach; ?>
            </dl>
            <p>La prova termina con il riepilogo.</p>
            <p><a href="index.php">Compila un altro modulo</a></p>
        <?php else: ?>
            <?php if ($errori !== []): ?>
                <p role="alert">Correggi i campi indicati prima di inviare di nuovo.</p>
            <?php endif; ?>
            <form method="post" action="index.php">
                <p><label for="nome">Nome</label>
                    <input id="nome" name="nome" required aria-describedby="messaggio-nome"
                        value="<?= h(testoRicevuto($campi, 'nome') ?? '') ?>">
                    <small id="messaggio-nome"><?= h($errori['nome'] ?? 'Massimo ' . NOME_MAX_BYTE . ' byte.') ?></small></p>
                <p><label for="email">Email</label>
                    <input id="email" name="email" type="email" required aria-describedby="messaggio-email"
                        value="<?= h(testoRicevuto($campi, 'email') ?? '') ?>">
                    <small id="messaggio-email"><?= h($errori['email'] ?? '') ?></small></p>
                <p><label for="eta">Età</label>
                    <input id="eta" name="eta" inputmode="numeric" pattern="[0-9]+" required aria-describedby="messaggio-eta"
                        value="<?= h(testoRicevuto($campi, 'eta') ?? '') ?>">
                    <small id="messaggio-eta"><?= h($errori['eta'] ?? 'Fra 14 e 100.') ?></small></p>
                <p><label for="accompagnatori">Numero di accompagnatori</label>
                    <input id="accompagnatori" name="accompagnatori" inputmode="numeric" pattern="[0-9]+"
                        required aria-describedby="messaggio-accompagnatori"
                        value="<?= h(testoRicevuto($campi, 'accompagnatori') ?? '') ?>">
                    <small id="messaggio-accompagnatori"><?= h($errori['accompagnatori'] ?? 'Fra 0 e 3.') ?></small></p>
                <p><label for="laboratorio">Laboratorio</label>
                    <select id="laboratorio" name="laboratorio" required aria-describedby="messaggio-laboratorio">
                        <option value="">Scegli un laboratorio</option>
                        <?php foreach (LABORATORI as $codice => $etichetta): ?>
                            <option value="<?= h($codice) ?>"<?= testoRicevuto($campi, 'laboratorio') === $codice ? ' selected' : '' ?>><?= h($etichetta) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <small id="messaggio-laboratorio"><?= h($errori['laboratorio'] ?? '') ?></small></p>
                <p><label for="note">Note facoltative</label>
                    <textarea id="note" name="note" aria-describedby="messaggio-note"><?= h(testoRicevuto($campi, 'note') ?? '') ?></textarea>
                    <small id="messaggio-note"><?= h($errori['note'] ?? 'Massimo ' . NOTE_MAX_BYTE . ' byte.') ?></small></p>
                <p><label for="regole"><input id="regole" name="regole" type="checkbox" value="si"
                        required aria-describedby="messaggio-regole"<?= testoRicevuto($campi, 'regole') === 'si' ? ' checked' : '' ?>>
                    Ho letto le regole del laboratorio</label>
                    <small id="messaggio-regole"><?= h($errori['regole'] ?? '') ?></small></p>
                <p>Usa dati di prova e rispetta le indicazioni del docente.</p>
                <button type="submit">Verifica i dati</button>
            </form>
        <?php endif; ?>
        <nav aria-label="Esempi del capitolo">
            <ul>
                <li><a href="nome-email.php">Validare nome ed email</a></li>
                <li><a href="quantita.php">Validare una quantità</a></li>
                <li><a href="esempi/">Esempi guidati del capitolo</a></li>
            </ul>
        </nav>
    </main>
</body>
</html>
