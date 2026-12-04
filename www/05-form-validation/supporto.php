<?php
declare(strict_types=1);

function testoRicevuto(array $campi, string $nome): ?string
{
    $valore = $campi[$nome] ?? null;
    return is_string($valore) ? $valore : null;
}

function h(string $testo): string
{
    return htmlspecialchars($testo, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
