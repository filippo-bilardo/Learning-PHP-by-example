<?php
/**
 * Vista: modulo contatti.
 * Contiene solo HTML, stampe con h(), if e foreach in sintassi alternativa.
 * @var array<string, string> $valori    testi da ripresentare
 * @var array<string, string> $errori    messaggi per campo
 * @var array<string, string> $argomenti codice => etichetta
 */
$valore = static fn (string $campo): string => $valori[$campo] ?? '';
$invalido = static fn (string $campo): string => isset($errori[$campo]) ? ' aria-invalid="true"' : '';
$messaggio = static fn (string $campo, string $aiuto = ''): string =>
    vista('_messaggio', ['campo' => $campo, 'errore' => $errori[$campo] ?? null, 'aiuto' => $aiuto]);
?>
<?php if ($errori !== []): ?>
    <div class="riepilogo-errori" role="alert">
        <p>Correggi i campi indicati:</p>
        <ul>
            <?php foreach ($errori as $campo => $testo): ?>
                <li><a href="#<?= h($campo) ?>"><?= h($testo) ?></a></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form method="post" action="04-contatti.php" novalidate>
    <p>
        <label for="nome">Nome e cognome</label>
        <input id="nome" name="nome" autocomplete="name" aria-describedby="msg-nome"<?= $invalido('nome') ?>
               value="<?= h($valore('nome')) ?>">
        <?= $messaggio('nome', 'Lettere, spazi, apostrofi e trattini.') ?>
    </p>
    <p>
        <label for="email">Email</label>
        <input id="email" name="email" type="email" autocomplete="email" aria-describedby="msg-email"<?= $invalido('email') ?>
               value="<?= h($valore('email')) ?>">
        <?= $messaggio('email') ?>
    </p>
    <p>
        <label for="argomento">Argomento</label>
        <select id="argomento" name="argomento" aria-describedby="msg-argomento"<?= $invalido('argomento') ?>>
            <option value="">Scegli un argomento</option>
            <?php foreach ($argomenti as $codice => $etichetta): ?>
                <option value="<?= h($codice) ?>"<?= selezionato($valore('argomento') === $codice) ?>><?= h($etichetta) ?></option>
            <?php endforeach; ?>
        </select>
        <?= $messaggio('argomento') ?>
    </p>
    <p>
        <label for="messaggio">Messaggio</label>
        <textarea id="messaggio" name="messaggio" rows="5" aria-describedby="msg-messaggio"<?= $invalido('messaggio') ?>><?= h($valore('messaggio')) ?></textarea>
        <?= $messaggio('messaggio', 'Da ' . MESSAGGIO_MIN . ' a ' . MESSAGGIO_MAX . ' caratteri.') ?>
    </p>
    <p>
        <label><input id="privacy" name="privacy" type="checkbox" value="si" aria-describedby="msg-privacy"<?= $invalido('privacy') ?><?= spuntato($valore('privacy') === 'si') ?>>
            Ho letto l’informativa sul trattamento dei dati</label>
        <?= $messaggio('privacy') ?>
    </p>
    <button type="submit">Invia</button>
</form>
<p>Il form ha <code>novalidate</code>: tutti i controlli sono svolti da PHP.</p>
