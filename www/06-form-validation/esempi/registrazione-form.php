<?php
declare(strict_types=1);

/*
 * Template del form di registrazione, incluso dagli esempi 01, 02 e 03.
 * Variabili attese dal file che lo include:
 *   $azione     string  URL a cui inviare il form
 *   $campi      array   valori ricevuti da ripresentare ([] alla prima visita)
 *   $errori     array   messaggi di errore indicizzati per nome del campo
 *   $novalidate bool    true per disattivare i controlli del browser
 *   $oggi       DateTimeImmutable  data usata per i limiti della data di nascita
 */

// Attributi che collegano un campo al suo messaggio e segnalano l'errore.
$descrizione = static function (string $campo) use ($errori): string {
    $attributi = ' aria-describedby="msg-' . $campo . '"';
    if (isset($errori[$campo])) {
        $attributi .= ' aria-invalid="true"';
    }
    return $attributi;
};

// Messaggio sotto il campo: l'errore, se c'è, altrimenti il suggerimento.
// data-aiuto conserva il suggerimento per lo script dell'esempio 03.
$messaggio = static function (string $campo, string $aiuto) use ($errori): string {
    $errore = $errori[$campo] ?? null;
    return '<small id="msg-' . $campo . '" class="' . ($errore === null ? 'aiuto' : 'errore')
        . '" data-aiuto="' . h($aiuto) . '">' . h($errore ?? $aiuto) . '</small>';
};

// Valore da ripresentare nel campo, già codificato per l'HTML.
$valore = static fn (string $campo): string => h(testoRicevuto($campi, $campo) ?? '');

$nascitaMassima = $oggi->modify('-' . ETA_MINIMA . ' years')->format('Y-m-d');
$nascitaMinima = $oggi->modify('-' . (ETA_MASSIMA + 1) . ' years +1 day')->format('Y-m-d');
?>
<?php if ($errori !== []): ?>
    <div class="riepilogo-errori" role="alert">
        <p>Correggi i campi indicati prima di inviare di nuovo:</p>
        <ul>
            <?php foreach ($errori as $campo => $testoErrore): ?>
                <li><a href="#<?= h($campo) ?>"><?= h($testoErrore) ?></a></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>
<form method="post" action="<?= h($azione) ?>" id="registrazione"<?= $novalidate ? ' novalidate' : '' ?>>
    <p>
        <label for="nome">Nome e cognome</label>
        <input id="nome" name="nome" required maxlength="<?= NOME_MAX ?>" autocomplete="name"
            value="<?= $valore('nome') ?>"<?= $descrizione('nome') ?>>
        <?= $messaggio('nome', 'Lettere, spazi, apostrofi e trattini.') ?>
    </p>
    <p>
        <label for="username">Username</label>
        <input id="username" name="username" required minlength="3" maxlength="20"
            pattern="<?= h(USERNAME_PATTERN) ?>" autocomplete="username"
            value="<?= $valore('username') ?>"<?= $descrizione('username') ?>>
        <?= $messaggio('username', 'Da 3 a 20 caratteri: lettere minuscole, cifre e _.') ?>
    </p>
    <p>
        <label for="email">Email</label>
        <input id="email" name="email" type="email" required maxlength="254" autocomplete="email"
            value="<?= $valore('email') ?>"<?= $descrizione('email') ?>>
        <?= $messaggio('email', 'Per esempio nome@example.test.') ?>
    </p>
    <p>
        <label for="data_nascita">Data di nascita</label>
        <input id="data_nascita" name="data_nascita" type="date" required
            min="<?= $nascitaMinima ?>" max="<?= $nascitaMassima ?>" autocomplete="bday"
            value="<?= $valore('data_nascita') ?>"<?= $descrizione('data_nascita') ?>>
        <?= $messaggio('data_nascita', 'Età da ' . ETA_MINIMA . ' a ' . ETA_MASSIMA . ' anni.') ?>
    </p>
    <p>
        <label for="telefono">Telefono (facoltativo)</label>
        <input id="telefono" name="telefono" type="tel" pattern="<?= h(TELEFONO_PATTERN) ?>" autocomplete="tel"
            value="<?= $valore('telefono') ?>"<?= $descrizione('telefono') ?>>
        <?= $messaggio('telefono', 'Per esempio +39 333 1234567.') ?>
    </p>
    <p>
        <label for="ruolo">Ruolo</label>
        <select id="ruolo" name="ruolo" required<?= $descrizione('ruolo') ?>>
            <option value="">Scegli il ruolo</option>
            <?php foreach (RUOLI as $codice => $etichetta): ?>
                <option value="<?= h($codice) ?>"<?= testoRicevuto($campi, 'ruolo') === $codice ? ' selected' : '' ?>><?= h($etichetta) ?></option>
            <?php endforeach; ?>
        </select>
        <?= $messaggio('ruolo', '') ?>
    </p>
    <p>
        <label for="password">Password</label>
        <!-- La password non viene mai ripresentata nel campo value. -->
        <input id="password" name="password" type="password" required minlength="<?= PASSWORD_MINIMA ?>"
            autocomplete="new-password"<?= $descrizione('password') ?>>
        <?= $messaggio('password', 'Almeno ' . PASSWORD_MINIMA . ' caratteri con maiuscola, minuscola, cifra e simbolo.') ?>
    </p>
    <p>
        <label for="conferma">Conferma password</label>
        <input id="conferma" name="conferma" type="password" required minlength="<?= PASSWORD_MINIMA ?>"
            autocomplete="new-password"<?= $descrizione('conferma') ?>>
        <?= $messaggio('conferma', '') ?>
    </p>
    <p>
        <label for="privacy">
            <input id="privacy" name="privacy" type="checkbox" value="si" required<?= $descrizione('privacy') ?><?= testoRicevuto($campi, 'privacy') === 'si' ? ' checked' : '' ?>>
            Ho letto l’informativa sul trattamento dei dati
        </label>
        <?= $messaggio('privacy', '') ?>
    </p>
    <button type="submit">Registrati</button>
</form>
