<?php
declare(strict_types=1);

header('Cache-Control: no-store');
$metodo = $_SERVER['REQUEST_METHOD'] ?? '';
$invio = $metodo === 'POST';
$username = $_POST['username'] ?? null;
$usernameMostrato = null;
$passwordPresente = isset($_POST['password']);

if ($invio) {
    if (is_string($username)) {
        $usernameMostrato = htmlspecialchars($username, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
} else {
    header('Allow: POST');
    http_response_code(405);
}
?>
<!doctype html>
<html lang="it">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dati ricevuti</title>
</head>
<body>
    <main>
        <h1>Dati ricevuti</h1>
        <?php if ($invio): ?>
            <p>Metodo: POST.</p>
            <p>Username: <?= $usernameMostrato ?? 'campo mancante o di tipo inatteso' ?>.</p>
            <p>Campo password presente: <?= $passwordPresente ? 'sì' : 'no' ?>.</p>
        <?php else: ?>
            <p>Invia il form con POST per osservare i dati ricevuti.</p>
        <?php endif; ?>
        <p><a href="form.html">Torna al form</a></p>
    </main>
</body>
</html>
