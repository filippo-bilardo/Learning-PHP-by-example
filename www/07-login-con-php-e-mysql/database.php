<?php

declare(strict_types=1);

function connetti(): PDO
{
    $file = dirname(__DIR__, 2) . '/tmp/login-db.php';
    if (!is_readable($file)) {
        throw new RuntimeException('Configurazione del database mancante.');
    }
    $config = require $file;
    if (!is_array($config)
        || !is_string($config['host'] ?? null)
        || !is_int($config['porta'] ?? null)
        || !is_string($config['database'] ?? null)
        || !is_string($config['utente'] ?? null)
        || !is_string($config['password'] ?? null)) {
        throw new RuntimeException('Controlla i tipi nella configurazione del database.');
    }
    $dsn = 'mysql:host=' . $config['host'] . ';port=' . $config['porta']
        . ';dbname=' . $config['database'] . ';charset=utf8mb4';

    return new PDO($dsn, $config['utente'], $config['password'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
}

function databaseIndisponibile(Throwable $errore): never
{
    // Il codice aiuta a diagnosticare il problema senza registrare i dati ricevuti.
    error_log('Login MySQL: ' . get_class($errore) . ' (' . $errore->getCode() . ')');
    http_response_code(503);
    exit('Servizio temporaneamente indisponibile.');
}

function cercaAccount(string $username, string $password): ?array
{
    try {
        $query = connetti()->prepare(
            'SELECT id, username, password_hash, attivo FROM utenti WHERE username = :username'
        );
        $query->execute(['username' => $username]);
        $riga = $query->fetch();
    } catch (RuntimeException $errore) {
        databaseIndisponibile($errore);
    }

    // Hash fittizio per eseguire comunque la verifica quando manca l'account.
    $hash = $riga['password_hash'] ?? '$2y$10$bXkfm5EdR.tECz01GCrM9O73yy3surwehhvr/FxJ1MzrsVxrW7QO2';
    $valida = password_verify($password, $hash);

    if ($riga === false || !$valida || (int) $riga['attivo'] !== 1) {
        return null;
    }
    return ['id' => (int) $riga['id'], 'username' => $riga['username']];
}

function leggiProfilo(int $id): ?array
{
    try {
        $query = connetti()->prepare(
            'SELECT id, username, creato_il FROM utenti WHERE id = :id AND attivo = 1'
        );
        $query->bindValue(':id', $id, PDO::PARAM_INT);
        $query->execute();
        $riga = $query->fetch();
    } catch (RuntimeException $errore) {
        databaseIndisponibile($errore);
    }

    return $riga === false ? null : $riga;
}

function richiediProfilo(): array
{
    $utente = richiediUtente();
    $profilo = leggiProfilo($utente['id']);
    if ($profilo === null) {
        terminaSessione();
        vai('index.php', 302);
    }
    return $profilo;
}
