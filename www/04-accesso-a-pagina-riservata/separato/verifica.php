<?php
declare(strict_types=1);

require_once __DIR__ . '/../accesso.php';

header('Cache-Control: no-store');
$metodo = $_SERVER['REQUEST_METHOD'] ?? '';

if ($metodo === 'POST') {
    $esito = verificaAccesso($_POST);
    if ($esito === 'campi_non_validi') {
        http_response_code(400);
    } elseif ($esito === 'negato') {
        http_response_code(403);
    }
} else {
    $esito = 'metodo_non_ammesso';
    header('Allow: POST');
    http_response_code(405);
}
?>
<!doctype html>
<html lang="it">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Esito dell'accesso</title>
</head>
<body>
    <main>
        <h1>Esito dell'accesso</h1>
        <?php if ($esito === 'consentito'): ?>
            <h2>Accesso consentito</h2>
            <p>Benvenuta, Ada.</p>
            <p>Materiale riservato: scheda del laboratorio A.</p>
        <?php elseif ($esito === 'campi_non_validi'): ?>
            <p role="alert">Inserisci username e password in formato valido.</p>
        <?php elseif ($esito === 'negato'): ?>
            <p role="alert">Username o password non validi.</p>
        <?php else: ?>
            <p>Usa il form per inviare le credenziali con POST.</p>
        <?php endif; ?>
        <p><a href="form.html">Torna al form</a></p>
    </main>
</body>
</html>
