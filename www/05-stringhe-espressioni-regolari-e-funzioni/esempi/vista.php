<?php
declare(strict_types=1);

/*
 * Funzioni per le viste (guida 04): trasformano un template PHP in una
 * stringa HTML. Il file non produce output.
 */

require_once __DIR__ . '/../supporto.php'; // h()

/**
 * Esegue il template viste/<nome>.php con le sole variabili indicate e
 * restituisce l'HTML prodotto.
 *
 * I nomi dei parametri iniziano con __ perché extract() non sovrascriva
 * una variabile del template (EXTR_SKIP salta i nomi già esistenti).
 *
 * @param array<string, mixed> $__variabili
 */
function vista(string $__nome, array $__variabili = []): string
{
    if (preg_match('/^[a-z0-9_-]+$/', $__nome) !== 1) {
        throw new InvalidArgumentException("Nome di vista non valido: $__nome");
    }
    extract($__variabili, EXTR_SKIP);
    ob_start();
    try {
        require __DIR__ . '/viste/' . $__nome . '.php';
        return (string) ob_get_clean();
    } catch (Throwable $e) {
        ob_end_clean();
        throw $e;
    }
}

/** Attributo selected per un'opzione di select. */
function selezionato(bool $condizione): string
{
    return $condizione ? ' selected' : '';
}

/** Attributo checked per checkbox e radio. */
function spuntato(bool $condizione): string
{
    return $condizione ? ' checked' : '';
}
