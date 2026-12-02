<?php
declare(strict_types=1);

// Deve precedere qualsiasi output: il browser lo reinvierà dalla richiesta successiva.
setcookie('corso_tema', 'chiaro', [
    'path' => '/',
    'httponly' => true,
    'samesite' => 'Lax',
]);

$ambiente = $_ENV['APP_ENV'] ?? getenv('APP_ENV');
if (!is_string($ambiente)) {
    $ambiente = 'non configurato';
}

$valori = [
    '$_GET[nome]' => $_GET['nome'] ?? 'assente',
    '$_POST[nome]' => $_POST['nome'] ?? 'assente',
    '$_REQUEST[nome]' => $_REQUEST['nome'] ?? 'assente',
    '$_SERVER[REQUEST_METHOD]' => $_SERVER['REQUEST_METHOD'] ?? 'CLI',
    '$_SERVER[REQUEST_URI]' => $_SERVER['REQUEST_URI'] ?? 'non disponibile',
    '$_COOKIE[corso_tema]' => $_COOKIE['corso_tema'] ?? 'non ancora ricevuto',
    '$_ENV[APP_ENV] oppure getenv()' => $ambiente,
];

$file = $_FILES['documento'] ?? null;
$esitoFile = 'Nessun file ricevuto';
if (is_array($file)) {
    $errore = $file['error'] ?? null;
    if ($errore === UPLOAD_ERR_OK && is_string($file['name'] ?? null) && is_int($file['size'] ?? null)) {
        $esitoFile = 'Ricevuto: ' . $file['name'] . ' (' . $file['size'] . ' byte)';
    } elseif ($errore !== UPLOAD_ERR_NO_FILE) {
        $esitoFile = is_int($errore) ? 'Errore di caricamento: ' . $errore : 'Formato file inatteso';
    }
}

$escape = static fn (string $testo): string => htmlspecialchars($testo, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laboratorio sulle superglobali — PHP</title>
</head>
<body>
    <h1>Laboratorio sulle superglobali</h1>
    <p><a href="../../">Catalogo del capitolo</a> ·
        <a href="https://github.com/filippo-bilardo/Learning-PHP-by-example/blob/main/docs/03-Sintassi_e_costrutti_di_base/01-variabili_tipi_dati.md#variabili-superglobali">Leggi la guida</a></p>
    <p>Confronta le fonti dei dati inviando i due form. Il laboratorio legge i metadati dei file senza conservarli.</p>

    <h2>Invio tramite GET</h2>
    <form method="get">
        <label>Nome: <input type="text" name="nome" value="Ada"></label>
        <button type="submit">Invia GET</button>
    </form>

    <h2>Invio tramite POST</h2>
    <p>Il form mantiene l'eventuale query string dell'URL: puoi confrontare nomi diversi in GET e POST.</p>
    <form method="post" enctype="multipart/form-data">
        <label>Nome: <input type="text" name="nome" value="Grace"></label>
        <label>Documento: <input type="file" name="documento"></label>
        <button type="submit">Invia POST</button>
    </form>

    <h2>Dati della richiesta corrente</h2>
    <dl>
        <?php foreach ($valori as $nome => $valore): ?>
            <dt><code><?= $escape($nome) ?></code></dt>
            <dd><?= $escape(is_string($valore) ? $valore : 'Tipo inatteso: ' . get_debug_type($valore)) ?></dd>
        <?php endforeach; ?>
        <dt><code>$_FILES[documento]</code></dt>
        <dd><?= $escape($esitoFile) ?></dd>
    </dl>
    <p>La risposta imposta il cookie <code>corso_tema</code> a <code>chiaro</code>.
        Ricarica per verificare se il browser lo invia al server.</p>
</body>
</html>
