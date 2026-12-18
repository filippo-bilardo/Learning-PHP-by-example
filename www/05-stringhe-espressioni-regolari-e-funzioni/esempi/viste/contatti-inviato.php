<?php
/**
 * Vista: conferma con il riepilogo dei dati validi.
 * @var array<string, string> $dati etichetta => valore
 */
?>
<p class="ok">Messaggio ricevuto. Ecco i dati che hai inviato:</p>
<dl>
    <?php foreach ($dati as $etichetta => $testo): ?>
        <dt><?= h($etichetta) ?></dt>
        <dd><?= nl2br(h($testo)) ?></dd>
    <?php endforeach; ?>
</dl>
<p><a href="05-contatti.php">Scrivi un altro messaggio</a></p>
