# Soluzioni degli esercizi autonomi

Per iniziare usa i sorgenti indicati nella [pagina degli esempi](../esempi/README.md).
I frammenti di questa pagina si applicano alla copia di lavoro.

## Base — Quantità da 0 a 5

In `quantita.php` cambia `max_range` da 10 a 5. Lascia `min_range` a 0 e
mantieni il confronto `=== false`. Aggiorna anche il testo del campo e quello
del messaggio. `5` supera il controllo e `6` produce 400. Il valore `0`
continua a superare il controllo, mentre un array viene scartato dall'helper.

## Intermedio — Note obbligatorie per Reti

Mantieni il controllo originale sul tipo e sulla lunghezza delle note. Aggiungi
subito dopo il seguente ramo, prima di preparare il riepilogo.

```php
if (!isset($errori['note']) && $laboratorio === 'reti' && trim($note) === '') {
    $errori['note'] = 'Per il laboratorio Reti aggiungi una nota.';
}
```

Se le note sono un array, il controllo originale imposta già un errore e
`trim()` non viene eseguito. `reti` con soli spazi produce 400. `php` senza
note può produrre 200 se gli altri dati sono validi.

## Avanzato — Collegamenti ai campi da correggere

Nel ramo HTML che mostra il form, sostituisci il messaggio generale con
una lista. Le chiavi scritte da PHP coincidono con gli `id` dei campi. Fai
passare ogni valore attraverso `h()` per il contesto HTML.

```php
<?php if ($errori !== []): ?>
    <h2>Campi da correggere</h2>
    <ul>
        <?php foreach ($errori as $campo => $messaggio): ?>
            <li><a href="#<?= h($campo) ?>"><?= h($messaggio) ?></a></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>
```

Lascia anche i messaggi vicino ai singoli campi. Prova email errata e
laboratorio assente nello stesso invio. Apri entrambi i link e controlla i
rispettivi identificativi `email` e `laboratorio`. Il riepilogo finale deve
ancora essere generato solo quando non ci sono errori.

[Torna agli esercizi](../esercizi/README.md) · [Indice del capitolo](../../05-Form_validation.md)
