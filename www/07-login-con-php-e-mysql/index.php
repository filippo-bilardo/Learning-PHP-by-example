<?php

declare(strict_types=1);

require dirname(__DIR__) . '/06-gestione-delle-sessioni/sessione.php';
require dirname(__DIR__) . '/06-gestione-delle-sessioni/login-form.php';
require __DIR__ . '/database.php';

avviaSessione('CORSOSESS07');
mostraLogin('cercaAccount', 'Login con PHP e MySQL', 'Accedi con un account del database di laboratorio.');
