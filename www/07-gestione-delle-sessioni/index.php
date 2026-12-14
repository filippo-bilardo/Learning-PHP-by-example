<?php

declare(strict_types=1);

require __DIR__ . '/sessione.php';
require __DIR__ . '/login-form.php';

avviaSessione('CORSOSESS06');
mostraLogin(
    static function (string $username, string $password): ?array {
        if ($username === 'studente' && $password === 'sessione-demo') {
            return ['id' => 1, 'username' => 'studente'];
        }
        return null;
    },
    'Gestione delle sessioni',
    'Account di laboratorio: studente. Password: sessione-demo.',
    'esempi/contatore.php'
);
