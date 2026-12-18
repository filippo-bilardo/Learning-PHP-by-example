# 04 — Separare PHP e HTML

PHP nasce per essere inserito dentro l'HTML, e all'inizio è comodo scrivere
tutto nello stesso file: un `echo` qui, un controllo là, un altro pezzo di
HTML. Con un form di cinque campi il file diventa però difficile da leggere,
da correggere e da provare. Questa guida mostra come **limitare il
mescolamento** fra codice PHP e HTML: prima con una semplice regola di
ordine, poi con template separati, funzioni di supporto e un layout comune.

Gli esempi usano un piccolo form con alcuni controlli sui dati, come il
[postback](../03-Sintassi_e_costrutti_di_base/06-postback.md) del capitolo
03. Qui interessa **dove** si scrive ciascuna parte del codice; il
[capitolo 06](../06-Form_validation/README.md) spiega nel dettaglio
**come** si validano i dati, e userà questa stessa organizzazione.

**Obiettivi.** Al termine della guida saprai:

- riconoscere i problemi di una pagina che mescola elaborazione e output;
- organizzare un file in due parti: prima l'elaborazione, poi la presentazione;
- scrivere template con la sintassi alternativa e `<?= ?>`;
- spostare la logica in una libreria e l'HTML in file di vista;
- passare dati a una vista con una funzione `vista()` e il buffer di output;
- usare un layout comune e frammenti riutilizzabili.

## 1. Il problema: una pagina mescolata

L'[esempio 05](esempi/05-separare_php_e_html.md) contiene lo stesso modulo
contatti scritto in due modi. Questa è una parte della versione mescolata:

```php
<?php
echo '<!doctype html><html lang="it"><head><meta charset="utf-8">';
echo '<title>Scrivi alla redazione</title></head><body><main>';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim(testoRicevuto($_POST, 'nome') ?? '');
    if (erroreNomeProprio($nome, 60) !== null) {
        echo '<p class="errore">Nome: ' . htmlspecialchars(erroreNomeProprio($nome, 60)) . '</p>';
        $ok = false;
    }
    // ... altri quattro campi, ognuno con il suo echo ...
}
echo '<form method="post"><p><label for="nome">Nome</label><input id="nome" name="nome" value="'
    . htmlspecialchars($_POST['nome'] ?? '') . '"></p>';
// ...
```

La pagina funziona, ma confrontando le due versioni con curl emergono
differenze concrete:

| Prova | Versione mescolata | Versione separata |
|---|---|---|
| POST con errori | **200**: l'HTML è già partito, il codice non si può più cambiare | 400 |
| POST con `nome[]=x` | **500**: `htmlspecialchars()` riceve un array | 400 con messaggio sul nome |
| Richiesta `PUT` | 200: nessun controllo sul metodo | 405 con `Allow` |

E altri problemi, meno visibili ma più costosi:

- l'**HTML dentro stringhe PHP** non viene evidenziato dall'editor, gli
  errori di virgolette si scoprono solo nel browser;
- le **regole di validazione sono intrecciate con le stampe**: non si
  possono riutilizzare in un'altra pagina né provare senza un browser;
- `$_POST` viene letto in molti punti, con controlli diversi;
- per ogni valore bisogna ricordarsi `htmlspecialchars()`, e basta
  dimenticarlo una volta;
- chi si occupa della grafica deve modificare codice PHP per cambiare un tag.

## 2. Prima elabora, poi mostra

Il primo passo non richiede nuovi strumenti: è una regola di ordine.

Gli esempi di questa guida usano due funzioni di supporto, definite in
[supporto.php](../../www/05-stringhe-espressioni-regolari-e-funzioni/supporto.php) e incluse con
`require_once`. `testoRicevuto()` legge un campo senza warning e senza
errori di tipo (guida
[03 del capitolo 06](../06-Form_validation/03-acquisire_e_normalizzare_i_dati.md#3-acquisire-un-campo-senza-supposizioni)).
`h()` codifica un testo per l'HTML (guida
[05 del capitolo 06](../06-Form_validation/05-errori_risposta_e_output_sicuro.md#5-output-sicuro-htmlspecialchars)).

```php
<?php
declare(strict_types=1);

// supporto.php: solo funzioni, nessun output.

/** Restituisce il campo se è una stringa, altrimenti null (assente o array). */
function testoRicevuto(array $campi, string $nome): ?string
{
    $valore = $campi[$nome] ?? null;
    return is_string($valore) ? $valore : null;
}

/** Codifica un testo per inserirlo nell'HTML, anche dentro un attributo. */
function h(string $testo): string
{
    return htmlspecialchars($testo, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
```

Il nome è volutamente cortissimo: `h()` si scrive in ogni `<?= ?>` del
template, e una funzione comoda da scrivere è una funzione che non si
dimentica. Riceve solo stringhe: un numero va convertito, per esempio
`h((string) $quantita)`.

```php
<?= h('Ada "A" <3') ?>
<!-- produce: Ada &quot;A&quot; &lt;3 -->
```

Con queste funzioni a disposizione, il file della pagina si divide in due
parti.

```php
<?php
declare(strict_types=1);
require_once __DIR__ . '/supporto.php';

// ── Parte 1: ELABORAZIONE ──────────────────────────────────────────
// Legge la richiesta, valida, decide header e codice HTTP.
// Nessun echo, nessun HTML.
$metodo = $_SERVER['REQUEST_METHOD'] ?? '';
$inviato = $metodo === 'POST';
$nome = $inviato ? trim(testoRicevuto($_POST, 'nome') ?? '') : '';
$errori = [];
if ($inviato && $nome === '') {
    $errori['nome'] = 'Inserisci il nome.';
}
if ($errori !== []) {
    http_response_code(400);
}
$valido = $inviato && $errori === [];

// ── Parte 2: PRESENTAZIONE ─────────────────────────────────────────
// Solo HTML, stampe con h(), if e foreach in sintassi alternativa.
?>
<!doctype html>
<html lang="it">
<body>
<?php if ($valido): ?>
    <p>Ciao, <?= h($nome) ?>!</p>
<?php else: ?>
    <form method="post">
        <label for="nome">Nome</label>
        <input id="nome" name="nome" value="<?= h($nome) ?>">
        <small><?= h($errori['nome'] ?? '') ?></small>
        <button>Invia</button>
    </form>
<?php endif; ?>
</body>
</html>
```

| Parte 1: elaborazione | Parte 2: presentazione |
|---|---|
| Legge `$_SERVER`, `$_POST`, `$_GET` | Non legge superglobali |
| Chiama funzioni di validazione e calcolo | Usa solo variabili già pronte |
| Imposta header e codice HTTP | Non imposta header |
| Non produce output | Produce tutto l'output |
| Usa la sintassi a graffe `{ }` | Usa la sintassi alternativa `: ... endif;` |

Tutti i file del laboratorio (`index.php`, `nome-email.php`, `quantita.php`)
seguono già questa regola. Il vantaggio più immediato riguarda gli header:
`header()` e `http_response_code()` funzionano solo **prima** del primo byte
di output, e con l'elaborazione all'inizio questo è garantito.

> [!NOTE]
> Alcune configurazioni di PHP (per esempio `php.ini-development` di XAMPP)
> attivano `output_buffering`: l'output viene trattenuto in memoria e un
> `header()` chiamato dopo un `echo` sembra funzionare. Sul server di
> produzione, con un'altra configurazione, la stessa pagina produce
> *headers already sent*. Non affidarti al buffering: elabora prima.

## 3. Scrivere template leggibili

La parte di presentazione è un **template**: HTML con pochi punti in cui PHP
inserisce valori. Due strumenti lo rendono leggibile.

### Lo short echo `<?= ?>`

`<?= $x ?>` equivale a `<?php echo $x; ?>` ed è sempre disponibile da PHP
5.4, indipendentemente da `short_open_tag`. Nei template ogni stampa di un
valore variabile passa da `h()`, definita nel
[paragrafo 2](#2-prima-elabora-poi-mostra):

```php
<p>Hai scelto <strong><?= h($etichetta) ?></strong>.</p>
```

### La sintassi alternativa delle strutture di controllo

Al posto delle graffe, `if`, `foreach`, `for`, `while` e `switch` hanno una
forma con i due punti e una parola di chiusura. In un template si capisce
subito **quale** blocco si sta chiudendo.

```php
<?php if ($errori !== []): ?>
    <ul class="riepilogo-errori">
        <?php foreach ($errori as $campo => $testo): ?>
            <li><a href="#<?= h($campo) ?>"><?= h($testo) ?></a></li>
        <?php endforeach; ?>
    </ul>
<?php elseif ($valido): ?>
    <p class="ok">Dati ricevuti.</p>
<?php else: ?>
    <p>Compila tutti i campi.</p>
<?php endif; ?>
```

Confronta con la stessa logica scritta con `echo` e graffe: in un file di
cento righe le `}` isolate non dicono nulla, `endforeach;` sì.

### Che cosa può contenere un template

| Ammesso | Da evitare |
|---|---|
| `<?= h($variabile) ?>` | `echo '<tag>...'` con HTML dentro stringhe |
| `if`, `foreach` in sintassi alternativa | Validazione, accesso a `$_POST`, `$_GET`, `$_SESSION` |
| Chiamate a funzioni di **formattazione**: `h()`, `number_format()`, `nl2br()` | Query al database, scrittura di file, invio di email |
| Condizioni semplici: `$x === $codice ? ' selected' : ''` | `header()`, `http_response_code()`, `exit` |
| Inclusione di altri template | Calcoli complessi: vanno preparati prima |

Se nel template serve una condizione lunga, è il segnale che il valore va
calcolato nella parte di elaborazione e passato già pronto, per esempio
`$mostraRiepilogo` invece di `$inviato && $errori === [] && $dati !== []`.

### Piccole funzioni per gli attributi ripetuti

Alcuni pezzi si ripetono in ogni campo: `selected`, `checked`,
`aria-invalid`. Funzioni brevi che restituiscono **un attributo**, non un
intero campo, alleggeriscono il template senza nascondere l'HTML.

```php
<?php
function selezionato(bool $condizione): string
{
    return $condizione ? ' selected' : '';
}
function spuntato(bool $condizione): string
{
    return $condizione ? ' checked' : '';
}
```

```php
<option value="<?= h($codice) ?>"<?= selezionato($argomento === $codice) ?>><?= h($etichetta) ?></option>
<input name="privacy" type="checkbox" value="si"<?= spuntato($privacy === 'si') ?>>
```

Evita invece funzioni come `campoTesto('nome', 'Nome', $valore, $errore)`
che costruiscono interi pezzi di HTML con la concatenazione: riportano il
markup dentro stringhe PHP, cioè il problema di partenza.

## 4. Tre file con tre responsabilità

Quando la pagina cresce, le due parti si spostano in file diversi.
L'esempio 05 usa questa struttura:

```text
supporto.php               testoRicevuto() e h() (paragrafo 2)
esempi/
├── 05-contatti.php        controllore: richiesta → logica → vista
├── contatti.php           logica: costanti e validaContatto(), nessun output
├── validazione.php        libreria di validatori riutilizzabili (guida 03)
├── vista.php              vista(), selezionato(), spuntato(); include ../supporto.php
└── viste/
    ├── pagina.php         layout comune: <html>, <head>, <main>
    ├── contatti-form.php  template del modulo
    ├── contatti-inviato.php template del riepilogo
    └── _messaggio.php     frammento: messaggio sotto un campo
```

| File | Responsabilità | Contiene HTML? | Legge `$_POST`? |
|---|---|---|---|
| **Logica** (`contatti.php`) | Regole del modulo | No | No: riceve un array |
| **Controllore** (`05-contatti.php`) | Coordina richiesta, logica e risposta | No | Sì, solo qui |
| **Viste** (`viste/*.php`) | Aspetto della pagina | Sì | No |

### La logica

`validaContatto()` riceve un array e restituisce tre informazioni: i valori
da ripresentare, gli errori e i dati del riepilogo. Non sa nulla di HTML né
di HTTP, quindi si può provare con una tabella di casi (guida
[03](03-le_funzioni_in_php.md#12-documentare-e-verificare-una-funzione)).

```php
<?php
function validaContatto(array $campi): array
{
    $valori = [
        'nome' => trim(testoRicevuto($campi, 'nome') ?? ''),
        // ... email, argomento, messaggio, privacy ...
    ];
    $errori = [];
    if (($errore = erroreNomeProprio($valori['nome'], 60)) !== null) {
        $errori['nome'] = $errore;
    }
    // ... altri controlli ...
    $dati = $errori !== [] ? [] : ['Nome' => $valori['nome'] /* ... */];

    return ['valori' => $valori, 'errori' => $errori, 'dati' => $dati];
}
```

### Il controllore

```php
<?php
declare(strict_types=1);

require_once __DIR__ . '/contatti.php';
require_once __DIR__ . '/vista.php';

header('Cache-Control: no-store');
$metodo = $_SERVER['REQUEST_METHOD'] ?? '';
if (!in_array($metodo, ['GET', 'HEAD', 'POST'], true)) {
    header('Allow: GET, HEAD, POST');
    http_response_code(405);
    exit('Metodo non ammesso.');
}

$inviato = $metodo === 'POST';
$esito = $inviato ? validaContatto($_POST) : ['valori' => [], 'errori' => [], 'dati' => []];
if ($inviato && $esito['errori'] !== []) {
    http_response_code(400);
}

if ($inviato && $esito['errori'] === []) {
    $contenuto = vista('contatti-inviato', ['dati' => $esito['dati']]);
} else {
    $contenuto = vista('contatti-form', [
        'valori' => $esito['valori'],
        'errori' => $esito['errori'],
        'argomenti' => ARGOMENTI,
    ]);
}

echo vista('pagina', ['titolo' => 'Scrivi alla redazione', 'contenuto' => $contenuto]);
```

Il controllore si legge dall'alto in basso come il procedimento della
[guida 01 del capitolo 06](../06-Form_validation/01-perche_e_dove_validare.md#5-il-procedimento-lato-server): metodo,
validazione, codice HTTP, scelta della vista. L'unico `echo` è l'ultima riga.

## 5. La funzione `vista()`

Un template si può includere direttamente con `require`: vede tutte le
variabili del file che lo include. È semplice, ma non si capisce quali dati
usa il template, e il template può modificare per errore una variabile del
controllore. La funzione `vista()` passa al template **solo** le variabili
indicate e ne restituisce l'HTML come stringa.

```php
<?php
function vista(string $__nome, array $__variabili = []): string
{
    if (preg_match('/^[a-z0-9_-]+$/', $__nome) !== 1) {
        throw new InvalidArgumentException("Nome di vista non valido: $__nome");
    }
    extract($__variabili, EXTR_SKIP); // ['titolo' => 'X'] diventa $titolo = 'X'
    ob_start();                       // da qui l'output va in un buffer
    try {
        require __DIR__ . '/viste/' . $__nome . '.php';
        return (string) ob_get_clean(); // legge il buffer e lo chiude
    } catch (Throwable $e) {
        ob_end_clean();                 // in caso di errore scarta l'output parziale
        throw $e;
    }
}
```

Quattro idee in poche righe:

- **scope della funzione**: il template viene incluso *dentro* `vista()`,
  quindi vede solo i parametri e le variabili create da `extract()`, non
  quelle del controllore (guida [03](03-le_funzioni_in_php.md#7-visibilità-delle-variabili-scope));
- **`extract()`** trasforma le chiavi dell'array in variabili. `EXTR_SKIP`
  non sovrascrive variabili esistenti; per questo i parametri hanno nomi con
  `__`, che non si scontrano con un campo chiamato `nome`;
- **buffer di output**: `ob_start()` cattura ciò che il template stampa,
  `ob_get_clean()` lo restituisce come stringa. Così una vista si può
  inserire dentro un'altra, e nulla parte verso il browser finché il
  controllore non fa `echo`;
- **nome controllato**: la regex impedisce di includere file fuori dalla
  cartella `viste/`, per esempio con `../`.

Ogni template dichiara in un commento PHPDoc le variabili che si aspetta:

```php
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
```

## 6. Layout e frammenti

### Un layout comune

Intestazione, foglio di stile e piè di pagina sono uguali in tutte le
pagine. Il **layout** li contiene una volta sola e riceve il contenuto già
prodotto da un'altra vista.

```php
<?php
/**
 * @var string $titolo    testo semplice: si codifica
 * @var string $contenuto HTML prodotto da un'altra vista: NON si codifica
 */
?>
<!doctype html>
<html lang="it">
<head>
    <meta charset="utf-8">
    <title><?= h($titolo) ?></title>
    <link rel="stylesheet" href="stile.css">
</head>
<body>
<main>
    <h1><?= h($titolo) ?></h1>
    <?= $contenuto ?>
</main>
</body>
</html>
```

`$contenuto` è l'unica stampa senza `h()`: è HTML generato da un template,
in cui ogni valore è già stato codificato. Codificarlo di nuovo mostrerebbe
i tag come testo. Per questo è importante che **solo** l'output di `vista()`
finisca in variabili come `$contenuto`, mai un dato ricevuto.

### Frammenti riutilizzabili

Un pezzo ripetuto, come il messaggio sotto ogni campo, diventa un
**frammento** (*partial*). Per convenzione il nome inizia con `_`.

```php
<?php
/** @var string $campo @var string|null $errore @var string $aiuto */
?>
<small id="msg-<?= h($campo) ?>" class="<?= $errore === null ? 'aiuto' : 'errore' ?>"><?= h($errore ?? $aiuto) ?></small>
```

Nel template del form una piccola closure prepara gli argomenti:

```php
<?php
$messaggio = static fn (string $campo, string $aiuto = ''): string =>
    vista('_messaggio', ['campo' => $campo, 'errore' => $errori[$campo] ?? null, 'aiuto' => $aiuto]);
?>
<input id="nome" name="nome" aria-describedby="msg-nome" value="<?= h($valori['nome'] ?? '') ?>">
<?= $messaggio('nome', 'Lettere, spazi, apostrofi e trattini.') ?>
```

## 7. Heredoc come alternativa per blocchi piccoli

Per un blocco breve generato da una funzione, heredoc (guida
[01](01-le_stringhe_in_php.md#heredoc)) evita la concatenazione e mantiene
l'HTML leggibile. Attenzione: l'interpolazione non codifica nulla, quindi i
valori si preparano prima.

```php
<?php
function rigaRiepilogo(string $etichetta, string $valore): string
{
    $e = h($etichetta);
    $v = h($valore);
    return <<<HTML
        <dt>{$e}</dt>
        <dd>{$v}</dd>
        HTML;
}
```

Per pagine e form interi i template con la sintassi alternativa restano più
adatti: l'editor riconosce l'HTML e le strutture di controllo sono visibili.

## 8. Fin dove separare

| Situazione | Organizzazione consigliata |
|---|---|
| Prova di poche righe, esercizio su un concetto | Un file in due parti (paragrafo 2) |
| Form con validazione, come i laboratori del capitolo 06 | Logica in una libreria + file in due parti |
| Più pagine con lo stesso aspetto | Controllore + viste + layout (paragrafi 4–6) |
| Applicazione con molte pagine, utenti e database | Un framework o un motore di template (Twig, Blade), nei capitoli successivi |

Lo schema controllore–logica–vista anticipa il pattern **MVC**
(*Model–View–Controller*) dei framework PHP: la logica corrisponde al
*model*, i template alla *view*, il file che coordina al *controller*.

> [!TIP]
> **Best practice**
> Nessun output prima di aver deciso header e codice HTTP; `$_POST` letto
> in un solo punto; logica in funzioni che ricevono e restituiscono array;
> template con sola sintassi alternativa, `<?= h(...) ?>` e condizioni
> semplici; un commento all'inizio di ogni vista con le variabili attese.

> [!NOTE]
> **Tip & Trick**
> Per verificare che un template non dipenda da variabili «nascoste»,
> chiamalo da un piccolo script con dati inventati:
> `echo vista('contatti-inviato', ['dati' => ['Nome' => 'Prova']]);`.
> Un `Warning: Undefined variable` indica una variabile non dichiarata.

> [!WARNING]
> **Errori comuni**
>
> - `echo` di HTML dentro stringhe con concatenazioni lunghe: virgolette
>   sbagliate e `h()` dimenticate.
> - Validazione o accesso a `$_POST` dentro il template.
> - `Cannot modify header information - headers already sent`: c'è output
>   (anche uno spazio prima di `<?php` o dopo `?>` in un file incluso) prima
>   di `header()`.
> - Stampare con `<?= $contenuto ?>` un valore che non viene da `vista()`:
>   è un dato non codificato.
> - Includere un template con un nome preso dalla richiesta
>   (`vista($_GET['pagina'])`) senza controllarlo.

## Prova tu

1. Apri le due versioni dell'esempio 05 e invia gli stessi dati errati con
   la scheda Rete aperta: confronta codice di stato e sorgente HTML.
2. Ripeti con curl le tre prove della tabella del paragrafo 1.
3. Aggiungi al modulo contatti un campo facoltativo «Classe» (per esempio
   `3B`): modifica **solo** `contatti.php` e `viste/contatti-form.php`. Il
   controllore deve restare invariato.
4. Crea la vista `viste/contatti-chiuso.php` con il messaggio «Il modulo
   riapre lunedì» e mostrala dal controllore quando una costante
   `MODULO_APERTO` vale `false`.

## Sintesi

- Una pagina che mescola elaborazione e output non può impostare header e
  codici dopo il primo `echo`, ed è difficile da leggere e da provare.
- Prima regola: **prima elabora, poi mostra**. In cima la logica, in fondo
  il template.
- I template usano `<?= h(...) ?>` e la sintassi alternativa; i valori
  complessi si preparano prima.
- Con più pagine si separano logica (funzioni), controllore (richiesta e
  risposta) e viste (HTML).
- `vista()` passa al template solo le variabili indicate e ne cattura
  l'output con `ob_start()` e `ob_get_clean()`.
- Un layout comune e frammenti come `_messaggio.php` eliminano le
  ripetizioni.

## Esempio ed esercizio

- [Esempio 05 — Separare PHP e HTML](esempi/05-separare_php_e_html.md)
- [Esercizio guidato 05 — Riorganizzare una pagina mescolata](esercizi/05-riorganizzare_una_pagina_mescolata.md)

## Riferimenti

- [Manuale PHP: sintassi alternativa delle strutture di controllo](https://www.php.net/manual/it/control-structures.alternative-syntax.php)
- [Manuale PHP: tag PHP e short echo](https://www.php.net/manual/it/language.basic-syntax.phptags.php)
- [Manuale PHP: controllo dell'output (ob_start)](https://www.php.net/manual/it/book.outcontrol.php)
- [Manuale PHP: extract](https://www.php.net/manual/it/function.extract.php)
- [PHP The Right Way: templating](https://phptherightway.com/#templating)

---

[Guida precedente](03-le_funzioni_in_php.md) · [Indice del capitolo](README.md) · [Capitolo successivo — Form validation](../06-Form_validation/README.md)
