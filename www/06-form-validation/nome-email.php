<?php
declare(strict_types=1);

require_once __DIR__ . '/supporto.php';

header('Cache-Control: no-store');
$metodo = $_SERVER['REQUEST_METHOD'] ?? '';
$inviato = $metodo === 'POST';
$ammesso = $inviato || $metodo === 'GET' || $metodo === 'HEAD';
$nome = '';
$email = '';
$errori = [];

if ($inviato) {
    $nome = trim(testoRicevuto($_POST, 'nome') ?? '');
    $email = trim(testoRicevuto($_POST, 'email') ?? '');

    if ($nome === '') {
        $errori['nome'] = 'Inserisci il nome come testo.';
    }
    if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        $errori['email'] = 'Inserisci un indirizzo email valido.';
    }
    if ($errori !== []) {
        http_response_code(400);
    }
} elseif (!$ammesso) {
    header('Allow: GET, HEAD, POST');
    http_response_code(405);
}
?>
<!doctype html>
<html lang="it">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Validare nome ed email</title>
</head>
<body>
    <main>
        <h1>Validare nome ed email</h1>
        <?php if (!$ammesso): ?>
            <p>Metodo non ammesso.</p>
        <?php elseif ($inviato && $errori === []): ?>
            <p>Dati validi per <?= h($nome) ?> (<?= h($email) ?>).</p>
            <p><a href="nome-email.php">Ripeti la prova</a></p>
        <?php else: ?>
            <form method="post" action="nome-email.php">
                <p><label for="nome">Nome</label>
                    <input id="nome" name="nome" value="<?= h($nome) ?>" required aria-describedby="errore-nome">
                    <small id="errore-nome"><?= h($errori['nome'] ?? '') ?></small></p>
                <p><label for="email">Email</label>
                    <input id="email" name="email" type="email" value="<?= h($email) ?>" required aria-describedby="errore-email">
                    <small id="errore-email"><?= h($errori['email'] ?? '') ?></small></p>
                <button type="submit">Verifica</button>
            </form>
        <?php endif; ?>
        <p><a href="index.php">Vai al modulo completo</a></p>
    </main>
</body>
</html>
