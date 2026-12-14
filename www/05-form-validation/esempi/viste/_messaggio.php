<?php
/**
 * Frammento: messaggio sotto un campo (errore oppure aiuto).
 * @var string      $campo
 * @var string|null $errore
 * @var string      $aiuto
 */
?>
<small id="msg-<?= h($campo) ?>" class="<?= $errore === null ? 'aiuto' : 'errore' ?>"><?= h($errore ?? $aiuto) ?></small>
