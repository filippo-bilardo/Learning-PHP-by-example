<?php
declare(strict_types=1);

$dati = ['zero' => 0, 'testo' => '', 'attivo' => false, 'nome' => null, 'alias' => 'Ada'];

foreach (['zero', 'testo', 'attivo', 'nome', 'mancante'] as $chiave) {
    echo $chiave, ': ';
    var_export($dati[$chiave] ?? 'predefinito');
    echo PHP_EOL;
}

echo 'Nome: ', $dati['nome'] ?? $dati['alias'] ?? 'Ospite', PHP_EOL;
var_dump($dati['nome']); // ?? non ha modificato il valore originale.
$dati['nome'] ??= 'Ospite';
echo 'Dopo ??=: ', $dati['nome'], PHP_EOL;
