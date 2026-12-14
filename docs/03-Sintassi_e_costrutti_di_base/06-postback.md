# 06 — Postback e invio asincrono

Un **postback** avviene quando una pagina invia i dati del form a se stessa
con POST. La prima visita avviene con GET. All'invio, PHP esegue nuovamente
lo script e restituisce una pagina con il form e il messaggio risultante.

```mermaid
sequenceDiagram
    participant B as Browser
    participant P as postback.php
    B->>P: GET /postback.php
    P-->>B: 200 con il form vuoto
    B->>P: POST /postback.php con il campo nome
    P-->>B: 200 con saluto oppure 400 con errore
```

Il server distingue GET e POST con `$_SERVER['REQUEST_METHOD']`. Nel POST
legge `$_POST`, controlla i campi e prepara l'esito prima di scrivere HTML.
Può ripresentare il testo digitato. Ogni richiesta avvia una nuova esecuzione,
quindi il form ripropone il valore usando il dato ricevuto nel POST corrente.

## Esempio eseguibile nella stessa pagina

Nella tua copia crea `www/postback.php` con il codice seguente. Avvia il server
dalla radice del repository con `php -S 127.0.0.1:8000 -t www` e visita
`http://127.0.0.1:8000/postback.php`. L'attributo `action="postback.php"`
fissa la destinazione al file corrente. Usa `Ada` e poi un nome di soli spazi.

```php
<?php
declare(strict_types=1);

header('Cache-Control: no-store');
header('Vary: Accept');

$metodo = $_SERVER['REQUEST_METHOD'] ?? '';
$inviato = $metodo === 'POST';
$nome = '';
$messaggio = '';
$valido = false;

if ($inviato) {
    $campo = $_POST['nome'] ?? null;
    $nome = is_string($campo) ? trim($campo) : '';
    $valido = $nome !== '';
    $messaggio = $valido ? "Ciao, $nome" : 'Inserisci un nome.';
    if (!$valido) {
        http_response_code(400);
    }
} elseif ($metodo !== 'GET' && $metodo !== 'HEAD') {
    http_response_code(405);
    header('Allow: GET, HEAD, POST');
    exit;
}

// La variante fetch qui sotto chiede esplicitamente JSON.
if ($inviato && ($_SERVER['HTTP_ACCEPT'] ?? '') === 'application/json') {
    header('Content-Type: application/json');
    echo json_encode(['messaggio' => $messaggio], JSON_INVALID_UTF8_SUBSTITUTE);
    exit;
}

$nomeHtml = htmlspecialchars($nome, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$messaggioHtml = htmlspecialchars($messaggio, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>
<!doctype html>
<html lang="it">
<head>
    <meta charset="utf-8">
    <title>Postback</title>
</head>
<body>
    <h1>Saluto</h1>
    <form id="saluto" method="post" action="postback.php">
        <label for="nome">Nome</label>
        <input id="nome" name="nome" value="<?= $nomeHtml ?>" required>
        <button type="submit">Invia</button>
    </form>
    <p id="esito" role="status"><?= $messaggioHtml ?></p>
</body>
</html>
```

Il primo GET mostra il campo vuoto. Il POST con `Ada` produce il saluto e
ripresenta il nome. Un campo con soli spazi supera `required`, poi PHP lo
svuota con `trim()` e restituisce 400 con il messaggio. Con un campo assente
o inviato come array, lo script segue lo stesso ramo di errore.

## Aggiornare la pagina senza una nuova navigazione

AJAX indica la tecnica di scambiare dati con il server e aggiornare parte della
pagina. Con la Fetch API basta intercettare `submit`, annullare la navigazione
normale e inviare i campi con `fetch()`. Il server valida i dati come nel POST
tradizionale. In questa variante il codice PHP risponde in JSON e JavaScript
scrive il messaggio nel paragrafo con `textContent`.

Aggiungi questo blocco prima di `</body>`. Il form conserva `action` e `method`,
quindi continua a funzionare anche con JavaScript disattivato.

```html
<script>
    const form = document.querySelector('#saluto');
    const esito = document.querySelector('#esito');
    const pulsante = form.querySelector('button');

    form.addEventListener('submit', async (evento) => {
        evento.preventDefault();
        pulsante.disabled = true;
        esito.textContent = 'Invio in corso…';

        try {
            const risposta = await fetch(form.action, {
                method: 'POST',
                body: new FormData(form),
                headers: { Accept: 'application/json' }
            });
            const dati = await risposta.json();
            esito.textContent = risposta.ok
                ? dati.messaggio
                : `Errore ${risposta.status}: ${dati.messaggio}`;
        } catch {
            esito.textContent = 'Impossibile completare la richiesta.';
        } finally {
            pulsante.disabled = false;
        }
    });
</script>
```

`FormData` raccoglie i campi del form. Il browser imposta automaticamente
`Content-Type` e il delimitatore del corpo multipart. L'intestazione
`Accept: application/json` indica il formato di risposta che il piccolo
esempio si aspetta. Il corpo in ingresso resta un form POST e PHP può
leggerlo da `$_POST`. Con un corpo JSON in ingresso, invece, PHP lo leggerebbe
da `php://input` e lo decodificherebbe.
[Manuale PHP su $_POST](https://www.php.net/manual/en/reserved.variables.post.php)

`fetch()` permette di leggere anche una risposta HTTP 400. `risposta.ok`
vale `true` per i codici da 200 a 299. Il `catch` gestisce, per esempio, un
problema di rete o un corpo che non si riesce a decodificare come JSON.
[Fetch Standard](https://fetch.spec.whatwg.org/)

## Ricarica e nuovo invio

Dopo un POST tradizionale, aggiornare la pagina può far chiedere al browser
se reinviare i dati. Quando l'operazione salva dati, un flusso comune è
**Post/Redirect/Get**. PHP elabora il POST e risponde con `303 See Other` e
`Location`. Il browser apre la pagina di conferma con GET. Ricaricando quella
pagina si ripete il GET. L'esempio del saluto restituisce direttamente la
risposta perché il risultato appartiene alla richiesta corrente.
[RFC 9110 sul codice 303](https://www.rfc-editor.org/rfc/rfc9110.html#section-15.4.4)

**Prova tu.** Invia `Ada` e poi soli spazi nelle due versioni. In **Network**
confronta metodo, corpo, codice e formato. Nel postback tradizionale vedrai
una risposta HTML che sostituisce la pagina. Con `fetch()` vedrai la risposta
JSON e cambierà soltanto il messaggio sotto il form.

[Guida precedente — Form HTML5](05-form_html5.md) · [Indice del capitolo](README.md) · [Inizia il capitolo 05 — Stringhe, espressioni regolari e funzioni](../05-Stringhe_espressioni_regolari_e_funzioni/README.md)
