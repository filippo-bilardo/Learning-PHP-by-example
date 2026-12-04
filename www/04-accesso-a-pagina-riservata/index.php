<?php
declare(strict_types=1);

require_once __DIR__ . '/accesso.php';

header('Cache-Control: no-store');
$metodo = $_SERVER['REQUEST_METHOD'] ?? '';
$esito = 'iniziale';

if ($metodo === 'POST') {
    $esito = verificaAccesso($_POST);
    if ($esito === 'campi_non_validi') {
        http_response_code(400);
    } elseif ($esito === 'negato') {
        http_response_code(403);
    }
} elseif ($metodo !== 'GET' && $metodo !== 'HEAD') {
    $esito = 'metodo_non_ammesso';
    header('Allow: GET, HEAD, POST');
    http_response_code(405);
}
?>
<!doctype html>
<html lang="it">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Accesso a pagina riservata</title>
</head>
<body>
    <main>
        <h1>Accesso a pagina riservata</h1>
        <?php if ($esito === 'consentito'): ?>
            <h2>Accesso consentito</h2>
            <p>Benvenuta, Ada.</p>
            <p>Materiale riservato: scheda del laboratorio A.</p>
            <p><a href="index.php">Torna al form</a></p>
        <?php elseif ($esito === 'metodo_non_ammesso'): ?>
            <p>Metodo non ammesso.</p>
            <p><a href="index.php">Apri il form</a></p>
        <?php else: ?>
            <?php if ($esito === 'campi_non_validi'): ?>
                <p role="alert">Inserisci username e password in formato valido.</p>
            <?php elseif ($esito === 'negato'): ?>
                <p role="alert">Username o password non validi.</p>
            <?php endif; ?>
            <form method="post" action="index.php">
                <p><label for="username">Username</label>
                    <input id="username" name="username" autocomplete="username" required></p>
                <p><label for="password">Password</label>
                    <input id="password" name="password" type="password" autocomplete="current-password" required></p>
                <button type="submit">Accedi</button>
            </form>
        <?php endif; ?>
        <nav aria-label="Esempi del capitolo">
            <ul>
                <li><a href="ispeziona/form.html">Osserva i dati del form</a></li>
                <li><a href="separato/form.html">Form e verifica in due pagine</a></li>
            </ul>
        </nav>
    </main>
</body>
</html>
