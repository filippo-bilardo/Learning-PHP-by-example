<?php
declare(strict_types=1);

function verificaAccesso(array $campi): string
{
    // Le chiavi mancanti ricevono null. Anche il tipo va controllato.
    $username = $campi['username'] ?? null;
    $password = $campi['password'] ?? null;

    if (!is_string($username) || !is_string($password)) {
        return 'campi_non_validi';
    }

    $username = trim($username);
    if ($username === '' || $password === '') {
        return 'campi_non_validi';
    }

    // Account fittizio per il laboratorio. La password si confronta com'è.
    $usernameAtteso = 'ada';
    $passwordAttesa = 'Lab-Ada-04';

    $consentito = $username === $usernameAtteso && $password === $passwordAttesa;
    return $consentito ? 'consentito' : 'negato';
}
