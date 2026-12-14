<?php

declare(strict_types=1);

const INATTIVITA_MASSIMA = 300;
const DURATA_MASSIMA = 1800;

function avviaSessione(string $nome): void
{
    session_name($nome);
    $percorso = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/') . '/';
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || getenv('PHP_CORSO_HTTPS') === '1'
        || getenv('CODESPACES') === 'true';

    session_set_cookie_params([
        'lifetime' => 0,
        'path' => $percorso,
        'domain' => '',
        'secure' => $https,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);

    if (!session_start([
        'use_strict_mode' => 1,
        'use_only_cookies' => 1,
        'use_trans_sid' => 0,
        'cache_limiter' => '',
    ])) {
        http_response_code(500);
        exit('Impossibile avviare la sessione.');
    }

    header('Cache-Control: no-store');
}

function e(string $testo): string
{
    return htmlspecialchars($testo, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function post(string $nome): string
{
    $valore = $_POST[$nome] ?? '';
    return is_string($valore) ? $valore : '';
}

function vai(string $pagina, int $codice = 303): never
{
    header("Location: $pagina", true, $codice);
    exit;
}

function tokenCsrf(): string
{
    return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
}

function controllaCsrf(): void
{
    $atteso = $_SESSION['csrf'] ?? null;
    if (!is_string($atteso) || !hash_equals($atteso, post('csrf'))) {
        http_response_code(403);
        exit('Modulo non valido. Riapri la pagina e riprova.');
    }
}

function autentica(int $id, string $username): void
{
    if (!session_regenerate_id(true)) {
        http_response_code(500);
        exit('Impossibile completare l’accesso.');
    }

    $ora = time();
    $_SESSION = [
        'utente' => ['id' => $id, 'username' => $username],
        'accesso' => $ora,
        'ultima_attivita' => $ora,
    ];
}

function utenteCorrente(): ?array
{
    if (!isset($_SESSION['utente'])) {
        return null;
    }

    $ora = time();
    if ($ora - $_SESSION['ultima_attivita'] >= INATTIVITA_MASSIMA
        || $ora - $_SESSION['accesso'] >= DURATA_MASSIMA) {
        terminaSessione();
        return null;
    }

    return $_SESSION['utente'];
}

function richiediUtente(): array
{
    $utente = utenteCorrente();
    if ($utente === null) {
        vai('index.php', 302);
    }
    $_SESSION['ultima_attivita'] = time();
    return $utente;
}

function terminaSessione(): void
{
    $_SESSION = [];

    $cookie = session_get_cookie_params();
    setcookie(session_name(), '', [
        'expires' => time() - 3600,
        'path' => $cookie['path'],
        'domain' => $cookie['domain'],
        'secure' => $cookie['secure'],
        'httponly' => $cookie['httponly'],
        'samesite' => $cookie['samesite'],
    ]);

    if (!session_destroy()) {
        http_response_code(500);
        exit('Impossibile terminare la sessione.');
    }
}

function eseguiLogout(): never
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Allow: POST');
        http_response_code(405);
        exit('Per uscire usa il pulsante Esci.');
    }
    controllaCsrf();
    terminaSessione();
    vai('index.php');
}
