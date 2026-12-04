<?php

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require dirname(__DIR__, 4) . '/www/07-login-con-php-e-mysql/database.php';

$account = [
    ['lab_ada', 'Ada-lezione-07!', 1],
    ['lab_luca', 'Luca-lezione-07!', 1],
    ['lab_marta', 'Marta-lezione-07!', 0],
];

try {
    $pdo = connetti();
    $pdo->beginTransaction();
    $inserimento = $pdo->prepare(
        'INSERT INTO utenti (username, password_hash, attivo) VALUES (?, ?, ?)
         ON DUPLICATE KEY UPDATE username = utenti.username'
    );

    foreach ($account as [$username, $password, $attivo]) {
        $inserimento->execute([$username, password_hash($password, PASSWORD_DEFAULT), $attivo]);
    }

    $pdo->commit();
    echo "Account di prova disponibili. Le righe già presenti sono conservate.\n";
} catch (RuntimeException $errore) {
    if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    fwrite(STDERR, 'Popolamento non completato. Verifica configurazione e schema. Codice: '
        . $errore->getCode() . PHP_EOL);
    exit(1);
}
