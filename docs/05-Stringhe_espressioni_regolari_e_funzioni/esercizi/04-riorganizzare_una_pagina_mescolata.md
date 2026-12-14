# Esercizio guidato 04 — Riorganizzare una pagina mescolata

Guida di riferimento: [04 — Separare PHP e HTML](../04-separare_php_e_html.md).
Esempio collegato: [04 — Separare PHP e HTML](../esempi/04-separare_php_e_html.md).

## Scenario e obiettivo

La biblioteca della scuola ha una pagina per iscriversi alla newsletter
scritta tutta con `echo`. Funziona con dati corretti, ma risponde 200 anche
quando i dati sono sbagliati e si interrompe con un campo inviato come
array. Riorganizzala in tre tappe, verificando dopo ciascuna che il
comportamento visibile resti uguale e che le risposte HTTP migliorino.

**Prerequisiti:** guide 03 e 04; esercizio 03 completato.

## Ambiente e file

| Voce | Valore |
|---|---|
| Cartella di lavoro | `www/cap05-esercizi/newsletter/` |
| File di partenza | `newsletter.php` (da creare con il codice qui sotto) |
| File da creare | `logica.php`, `vista.php`, `viste/pagina.php`, `viste/form.php`, `viste/iscritto.php`, `prove.php` |
| File riutilizzato | `www/cap05-esercizi/validatori.php` (esercizio 03) per `testoRicevuto()` e `h()` |
| URL | `http://127.0.0.1:8000/cap05-esercizi/newsletter/newsletter.php` |

## Il codice di partenza

Crea `newsletter.php` con questo contenuto.

```php
<?php
declare(strict_types=1);

echo '<!doctype html><html lang="it"><head><meta charset="utf-8"><title>Newsletter della biblioteca</title></head><body>';
echo '<h1>Newsletter della biblioteca</h1>';

$frequenze = ['settimanale' => 'Ogni settimana', 'mensile' => 'Ogni mese'];
$ok = true;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (trim($_POST['nome'] ?? '') === '') {
        echo '<p>Inserisci il nome.</p>';
        $ok = false;
    }
    if (filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL) === false) {
        echo '<p>Inserisci un indirizzo email valido.</p>';
        $ok = false;
    }
    if (!isset($frequenze[$_POST['frequenza'] ?? ''])) {
        echo '<p>Scegli una frequenza.</p>';
        $ok = false;
    }
    if (($_POST['consenso'] ?? '') !== 'si') {
        echo '<p>Serve il consenso per inviarti la newsletter.</p>';
        $ok = false;
    }
    if ($ok) {
        echo '<p>Grazie ' . htmlspecialchars(trim($_POST['nome'])) . ', riceverai la newsletter '
            . strtolower($frequenze[$_POST['frequenza']]) . ' all\'indirizzo '
            . htmlspecialchars(trim($_POST['email'])) . '.</p>';
    }
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$ok) {
    echo '<form method="post" novalidate>';
    echo '<p>Nome <input name="nome" value="' . htmlspecialchars($_POST['nome'] ?? '') . '"></p>';
    echo '<p>Email <input name="email" type="email" value="' . htmlspecialchars($_POST['email'] ?? '') . '"></p>';
    echo '<p>Frequenza <select name="frequenza"><option value="">Scegli</option>';
    foreach ($frequenze as $codice => $etichetta) {
        echo '<option value="' . $codice . '"' . (($_POST['frequenza'] ?? '') === $codice ? ' selected' : '') . '>' . $etichetta . '</option>';
    }
    echo '</select></p>';
    echo '<p><label><input name="consenso" type="checkbox" value="si"> Acconsento</label></p>';
    echo '<button>Iscriviti</button></form>';
}
echo '</body></html>';
```

## Passi guidati

### 1. Misura il comportamento di partenza

Prima di cambiare il codice, registra le risposte. Avvia il server e
completa la tabella.

```bash
U=http://127.0.0.1:8000/cap05-esercizi/newsletter/newsletter.php
curl -s -o /dev/null -w '%{http_code}\n' "$U"
curl -s -o /dev/null -w '%{http_code}\n' "$U" -d 'nome=Ada&email=ada%40example.test&frequenza=mensile&consenso=si'
curl -s -o /dev/null -w '%{http_code}\n' "$U" -d 'nome=&email=ada@'
curl -s -o /dev/null -w '%{http_code}\n' "$U" -d 'nome[]=x'
curl -s -o /dev/null -w '%{http_code}\n' -X PUT "$U"
```

| Prova | Codice ottenuto | Codice corretto |
|---|---|---|
| GET | | 200 |
| POST valido | | 200 |
| POST con errori | | 400 |
| `nome[]=x` | | 400 |
| `PUT` | | 405 |

Annota anche due difetti visibili nel browser: dove compaiono i messaggi
d'errore? La checkbox resta selezionata dopo un errore?

### 2. Prima tappa: prima elabora, poi mostra

Riscrivi `newsletter.php` nello stesso file, in due parti.

- **In alto**, senza output: controllo del metodo (405 per i metodi non
  ammessi), acquisizione con `testoRicevuto()` di `validatori.php`,
  normalizzazione, array `$errori` per campo, codice 400 se
  ci sono errori.
- **In basso**, il template: HTML normale, `<?= h(...) ?>`, `if` e `foreach`
  in sintassi alternativa, ogni messaggio sotto il proprio campo con
  `$errori['campo'] ?? ''`, `checked` sulla checkbox se il valore ricevuto
  è `si`.

Ripeti le prove del passo 1: i codici devono essere già tutti corretti.

<details>
<summary>Suggerimento per la parte in alto</summary>

```php
<?php
declare(strict_types=1);

require_once __DIR__ . '/../validatori.php'; // testoRicevuto() e h()

const FREQUENZE = ['settimanale' => 'Ogni settimana', 'mensile' => 'Ogni mese'];

$metodo = $_SERVER['REQUEST_METHOD'] ?? '';
if (!in_array($metodo, ['GET', 'HEAD', 'POST'], true)) {
    header('Allow: GET, HEAD, POST');
    http_response_code(405);
    exit('Metodo non ammesso.');
}

$inviato = $metodo === 'POST';
$nome = trim(testoRicevuto($_POST, 'nome') ?? '');
$email = trim(testoRicevuto($_POST, 'email') ?? '');
$frequenza = testoRicevuto($_POST, 'frequenza') ?? '';
$consenso = testoRicevuto($_POST, 'consenso') === 'si';
$errori = [];

if ($inviato) {
    if ($nome === '') {
        $errori['nome'] = 'Inserisci il nome.';
    }
    if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        $errori['email'] = 'Inserisci un indirizzo email valido.';
    }
    if (!array_key_exists($frequenza, FREQUENZE)) {
        $errori['frequenza'] = 'Scegli una frequenza.';
    }
    if (!$consenso) {
        $errori['consenso'] = 'Serve il consenso per inviarti la newsletter.';
    }
    if ($errori !== []) {
        http_response_code(400);
    }
}
$iscritto = $inviato && $errori === [];
?>
```

`testoRicevuto()` e `h()` sono già definite in `validatori.php`: non
ridefinirle in `newsletter.php`, PHP segnalerebbe `Cannot redeclare`.
</details>

### 3. Seconda tappa: sposta la logica in `logica.php`

Crea `logica.php` con la costante `FREQUENZE` e la funzione:

```php
/**
 * @return array{valori: array<string, string>, errori: array<string, string>}
 */
function validaNewsletter(array $campi): array
```

`valori` contiene `nome`, `email`, `frequenza` e `consenso` (`'si'` oppure
`''`), già normalizzati. La funzione non legge `$_POST` e non stampa nulla.
In `newsletter.php` la parte in alto si riduce a controllo del metodo,
chiamata a `validaNewsletter($_POST)` e codice HTTP.

Poi crea `prove.php`, da eseguire con `php prove.php`, con almeno questi
casi: valido; nome con soli spazi; email `ada@`; frequenza `annuale`;
consenso mancante; `nome` come array. Per ognuno stampa `OK` o `KO`
confrontando le chiavi di `errori` con quelle attese (come in `test-validatori.php` dell'esercizio 03).

### 4. Terza tappa: sposta l'HTML nelle viste

1. Copia `vista.php` dall'esempio 04 (`www/05-stringhe-espressioni-regolari-e-funzioni/esempi/vista.php`)
   e cambia il `require_once` iniziale in `require_once __DIR__ . '/../validatori.php';`,
   il file che definisce `h()`.
2. Crea `viste/pagina.php` (layout con `$titolo` e `$contenuto`),
   `viste/form.php` (form con `$valori`, `$errori`, `$frequenze`) e
   `viste/iscritto.php` (conferma con `$valori` e `$frequenze`).
3. Ogni vista inizia con un commento PHPDoc che elenca le variabili attese.
4. `newsletter.php` diventa un controllore senza HTML, che termina con
   `echo vista('pagina', [...]);`.

### 5. Verifica finale

| Prova | Atteso |
|---|---|
| Le cinque richieste curl del passo 1 | 200, 200, 400, 400, 405 |
| `php prove.php` | Tutti `OK` |
| Nome `Ada "A" <3`, email errata | Nome ripresentato; nel sorgente `Ada &quot;A&quot; &lt;3` |
| Errore sull'email con consenso selezionato | La checkbox resta selezionata |
| `grep -c '\$_POST' newsletter.php logica.php viste/*.php` | `$_POST` compare solo in `newsletter.php` |
| `grep -c 'echo' viste/*.php logica.php` | Nessun `echo` nelle viste e nella logica |

## Consegna e criteri di completamento

- La cartella `newsletter/` con controllore, logica, viste e `prove.php`.
- La tabella del passo 1 compilata con i codici **prima** e **dopo**.
- Tre righe di commento: quale problema della versione iniziale è stato
  risolto da ciascuna tappa.

## Per andare oltre

1. Aggiungi il frammento `viste/_messaggio.php` e usalo per tutti i
   messaggi sotto i campi.
2. Aggiungi una seconda pagina, `disiscrizione.php`, che usa lo stesso
   layout e un form con la sola email.
3. Sostituisci il messaggio finale con un redirect 303 a una pagina di
   conferma: perché ora è facile, mentre nella versione iniziale non lo era?

---

[Esercizio precedente](03-scrivere_e_provare_i_validatori.md) · [Esercizi del capitolo](README.md)
