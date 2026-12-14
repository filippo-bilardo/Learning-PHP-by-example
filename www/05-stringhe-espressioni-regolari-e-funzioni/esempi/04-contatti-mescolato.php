<?php
declare(strict_types=1);

/*
 * Esempio 04 — La stessa pagina di 04-contatti.php scritta MESCOLANDO
 * elaborazione e HTML. Funziona, ma mostra i problemi descritti nella
 * guida 04: HTML dentro stringhe PHP, controlli sparsi fra le stampe,
 * codice HTTP che non si può più impostare, logica non riutilizzabile,
 * $_POST letto in più punti (con nome[] la pagina si interrompe).
 * Non usarla come modello: confrontala con la versione separata.
 */

require_once __DIR__ . '/validazione.php';

echo '<!doctype html><html lang="it"><head><meta charset="utf-8">';
echo '<title>07 — Scrivi alla redazione (versione mescolata)</title>';
echo '<link rel="stylesheet" href="stile.css"></head><body><main>';
echo '<h1>07 — Scrivi alla redazione (versione mescolata)</h1>';

$argomenti = ['lezioni' => 'Lezioni ed esercizi', 'laboratorio' => 'Laboratorio', 'altro' => 'Altro'];
$ok = true;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // A questo punto l'HTML è già partito: http_response_code(400) non
    // avrebbe più effetto (o produrrebbe un warning «headers already sent»).
    $nome = trim(testoRicevuto($_POST, 'nome') ?? '');
    if (erroreNomeProprio($nome, 60) !== null) {
        echo '<p class="errore">Nome: ' . htmlspecialchars(erroreNomeProprio($nome, 60)) . '</p>';
        $ok = false;
    }
    $email = trim(testoRicevuto($_POST, 'email') ?? '');
    if (erroreEmail($email) !== null) {
        echo '<p class="errore">Email: ' . htmlspecialchars(erroreEmail($email)) . '</p>';
        $ok = false;
    }
    $argomento = testoRicevuto($_POST, 'argomento') ?? '';
    if (!isset($argomenti[$argomento])) {
        echo '<p class="errore">Scegli un argomento tra quelli proposti.</p>';
        $ok = false;
    }
    $messaggio = testoRicevuto($_POST, 'messaggio') ?? '';
    if (erroreTesto(trim($messaggio), 10, 1000) !== null) {
        echo '<p class="errore">Messaggio: ' . htmlspecialchars(erroreTesto(trim($messaggio), 10, 1000)) . '</p>';
        $ok = false;
    }
    if (testoRicevuto($_POST, 'privacy') !== 'si') {
        echo '<p class="errore">Per inviare il messaggio accetta l’informativa.</p>';
        $ok = false;
    }
    if ($ok) {
        echo '<p class="ok">Messaggio ricevuto. Ecco i dati che hai inviato:</p><dl>';
        echo '<dt>Nome</dt><dd>' . htmlspecialchars($nome) . '</dd>';
        echo '<dt>Email</dt><dd>' . htmlspecialchars($email) . '</dd>';
        echo '<dt>Argomento</dt><dd>' . htmlspecialchars($argomenti[$argomento]) . '</dd>';
        echo '<dt>Messaggio</dt><dd>' . nl2br(htmlspecialchars(trim($messaggio))) . '</dd></dl>';
        echo '<p><a href="04-contatti-mescolato.php">Scrivi un altro messaggio</a></p>';
    }
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$ok) {
    echo '<form method="post" action="04-contatti-mescolato.php" novalidate>';
    echo '<p><label for="nome">Nome e cognome</label><input id="nome" name="nome" value="'
        . htmlspecialchars($_POST['nome'] ?? '') . '"></p>';
    echo '<p><label for="email">Email</label><input id="email" name="email" type="email" value="'
        . htmlspecialchars($_POST['email'] ?? '') . '"></p>';
    echo '<p><label for="argomento">Argomento</label><select id="argomento" name="argomento">';
    echo '<option value="">Scegli un argomento</option>';
    foreach ($argomenti as $codice => $etichetta) {
        echo '<option value="' . $codice . '"' . (($_POST['argomento'] ?? '') === $codice ? ' selected' : '')
            . '>' . $etichetta . '</option>';
    }
    echo '</select></p>';
    echo '<p><label for="messaggio">Messaggio</label><textarea id="messaggio" name="messaggio" rows="5">'
        . htmlspecialchars($_POST['messaggio'] ?? '') . '</textarea></p>';
    echo '<p><label><input name="privacy" type="checkbox" value="si"'
        . (($_POST['privacy'] ?? '') === 'si' ? ' checked' : '') . '> Ho letto l’informativa</label></p>';
    echo '<button type="submit">Invia</button></form>';
}

echo '<p><a href="index.php">Elenco degli esempi</a></p></main></body></html>';
