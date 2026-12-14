<?php

declare(strict_types=1);

function mostraLogin(callable $cercaUtente, string $titolo, string $istruzioni, ?string $laboratorio = null): void
{
    if (utenteCorrente() !== null) {
        vai('riservata.php', 302);
    }
    // Se l'accesso è scaduto, il redirect apre una nuova sessione anonima.
    if (session_status() !== PHP_SESSION_ACTIVE) {
        vai('index.php', 302);
    }

    $username = '';
    $errore = '';
    $metodo = $_SERVER['REQUEST_METHOD'];
    if ($metodo === 'POST') {
        controllaCsrf();
        $username = trim(post('username'));
        $password = post('password');

        // Il laboratorio usa username ASCII e il limite in byte di bcrypt.
        if (!preg_match('/\A[a-z0-9_]{3,30}\z/', $username)
            || $password === '' || strlen($password) > 72 || str_contains($password, "\0")) {
            http_response_code(422);
            $errore = 'Inserisci un nome utente e una password nel formato richiesto.';
        } else {
            $utente = $cercaUtente($username, $password);
            if ($utente !== null) {
                autentica($utente['id'], $utente['username']);
                vai('riservata.php');
            }

            http_response_code(403);
            $errore = 'Accesso non riuscito. Controlla le credenziali.';
        }
    } elseif ($metodo !== 'GET' && $metodo !== 'HEAD') {
        header('Allow: GET, HEAD, POST');
        http_response_code(405);
        exit('Metodo non consentito.');
    }

    ?>
<!doctype html>
<html lang="it">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titolo) ?></title>
</head>
<body>
    <h1><?= e($titolo) ?></h1>
    <p><?= e($istruzioni) ?></p>
    <?php if ($errore !== ''): ?>
        <p role="alert"><?= e($errore) ?></p>
    <?php endif; ?>
    <form method="post" action="index.php">
        <input type="hidden" name="csrf" value="<?= e(tokenCsrf()) ?>">
        <p>
            <label for="username">Nome utente</label>
            <input id="username" name="username" value="<?= e($username) ?>"
                   autocomplete="username" required pattern="[a-z0-9_]{3,30}"
                   aria-describedby="formato">
            <small id="formato">Da 3 a 30 caratteri. Usa lettere minuscole, numeri o underscore.</small>
        </p>
        <p>
            <label for="password">Password</label>
            <input id="password" name="password" type="password"
                   autocomplete="current-password" required>
        </p>
        <button>Accedi</button>
    </form>
    <?php if ($laboratorio !== null): ?>
        <p><a href="<?= e($laboratorio) ?>">Apri il contatore e le preferenze</a></p>
    <?php endif; ?>
    <p><a href="../">Indice dei laboratori</a></p>
</body>
</html>
    <?php
}
