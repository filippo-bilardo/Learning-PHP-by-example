# Soluzioni degli esercizi autonomi

Le soluzioni sono una delle possibili; confronta soprattutto le scelte e i
risultati delle prove. Gli script da terminale richiedono l'estensione
mbstring.

## Base — Etichette dei prodotti

```php
<?php
declare(strict_types=1);

$prodotti = [
    ['codice' => '  ab-123 ', 'nome' => 'quaderno a righe', 'prezzo' => 2.5,
     'descrizione' => 'Quaderno A4 a righe con copertina rigida e 80 fogli riciclati'],
    ['codice' => 'cd-9', 'nome' => 'PENNA blu', 'prezzo' => 1234.5,
     'descrizione' => 'Penna a sfera'],
];

foreach ($prodotti as $p) {
    $codice = strtoupper(trim($p['codice']));
    $nome = mb_convert_case(mb_strtolower($p['nome']), MB_CASE_TITLE);
    $prezzo = number_format($p['prezzo'], 2, ',', '.') . ' €';
    $descrizione = $p['descrizione'];
    if (mb_strlen($descrizione) > 30) {
        $descrizione = rtrim(mb_substr($descrizione, 0, 29)) . '…';
    }
    printf("%-8s %-18s %12s  %s\n", $codice, $nome, $prezzo, $descrizione);
}
```

```text
AB-123   Quaderno A Righe       2,50 €  Quaderno A4 a righe con coper…
CD-9     Penna Blu          1.234,50 €  Penna a sfera
```

- Il codice contiene solo caratteri ASCII: `strtoupper()` basta. Nome e
  descrizione sono testo scritto da persone: servono le funzioni `mb_`.
- Si tagliano 29 caratteri e si aggiunge `…`, un solo carattere: il totale
  è 30. `rtrim()` evita uno spazio prima dei puntini.
- `printf()` allinea contando i byte: con nomi accentati le colonne si
  spostano di una posizione per ogni lettera accentata. Per un allineamento
  esatto si usa `mb_str_pad()` (PHP 8.3).

## Intermedio — Targhe

```php
<?php
declare(strict_types=1);

/** Targa italiana nel formato AA000AA, senza le lettere I, O, Q e U. */
function targaNormalizzata(string $targa): ?string
{
    $t = strtoupper((string) preg_replace('/[\s-]/', '', $targa));
    return preg_match('/^[A-HJ-NPR-TV-Z]{2}[0-9]{3}[A-HJ-NPR-TV-Z]{2}\z/', $t) === 1 ? $t : null;
}
```

- La classe `[A-HJ-NPR-TV-Z]` elenca gli intervalli ammessi saltando I, O,
  Q e U: è più leggibile di 22 lettere scritte una per una.
- La normalizzazione (spazi, trattini, maiuscole) viene **prima** del
  controllo, come per il cellulare dell'esercizio guidato 04.
- `\z` rifiuta un a capo finale; in questo caso `\s` lo avrebbe già tolto,
  ma l'ancora corretta rende la regola indipendente dalla normalizzazione.

Lo script di prova segue lo schema di `test-validatori.php`:

```php
$casi = [
    ['AB123CD', 'AB123CD'],
    ['ab 123 cd', 'AB123CD'],
    ['AB-123-CD', 'AB123CD'],
    ['AI123CD', null],   // I non ammessa
    ['AB123CQ', null],   // Q non ammessa
    ['AB12CD', null],
    ['AB1234CD', null],
    ['', null],
];
foreach ($casi as [$input, $atteso]) {
    $ottenuto = targaNormalizzata($input);
    printf("%s %-12s => %s\n", $ottenuto === $atteso ? 'OK' : 'KO', var_export($input, true), var_export($ottenuto, true));
}
```

## Avanzato — Pagina di controllo delle targhe

Struttura della cartella `targhe/`. Come nell'esercizio guidato 05, in
`vista.php` il `require_once` iniziale diventa
`require_once __DIR__ . '/../validatori.php';`.

```text
targhe/
├── index.php        controllore
├── logica.php       targaNormalizzata() dell'esercizio intermedio
├── vista.php        copia di vista.php dell'esempio 05, che include ../validatori.php
└── viste/
    ├── pagina.php   layout
    └── targhe.php   form e tabella
```

Il controllore:

```php
<?php
declare(strict_types=1);

require_once __DIR__ . '/logica.php';
require_once __DIR__ . '/vista.php'; // carica anche validatori.php: h() e testoRicevuto()

$metodo = $_SERVER['REQUEST_METHOD'] ?? '';
if (!in_array($metodo, ['GET', 'HEAD', 'POST'], true)) {
    header('Allow: GET, HEAD, POST');
    http_response_code(405);
    exit('Metodo non ammesso.');
}

$testo = $metodo === 'POST' ? (testoRicevuto($_POST, 'targhe') ?? '') : '';
$righe = [];
$errore = null;

if ($metodo === 'POST') {
    foreach (preg_split('/\R/', trim($testo)) as $riga) {
        if (trim($riga) !== '') {
            $righe[] = ['scritta' => $riga, 'targa' => targaNormalizzata($riga)];
        }
    }
    if ($righe === []) {
        $errore = 'Scrivi almeno una targa.';
    }
    $nonValide = array_filter($righe, fn (array $r): bool => $r['targa'] === null);
    if ($errore !== null || $nonValide !== []) {
        http_response_code(400);
    }
}

echo vista('pagina', [
    'titolo' => 'Controllo targhe',
    'contenuto' => vista('targhe', ['testo' => $testo, 'righe' => $righe, 'errore' => $errore]),
]);
```

La vista `viste/targhe.php`:

```php
<?php
/**
 * @var string $testo
 * @var list<array{scritta: string, targa: ?string}> $righe
 * @var string|null $errore
 */
?>
<form method="post">
    <label for="targhe">Una targa per riga</label>
    <textarea id="targhe" name="targhe" rows="6"><?= h($testo) ?></textarea>
    <?php if ($errore !== null): ?>
        <p class="errore"><?= h($errore) ?></p>
    <?php endif; ?>
    <button type="submit">Controlla</button>
</form>
<?php if ($righe !== []): ?>
    <table>
        <tr><th>Scritta</th><th>Esito</th></tr>
        <?php foreach ($righe as $riga): ?>
            <tr>
                <td><?= h($riga['scritta']) ?></td>
                <td><?= $riga['targa'] === null ? 'non valida' : h($riga['targa']) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>
```

- `preg_split('/\R/', ...)` divide su qualunque a capo: `\n` di Linux e
  macOS, `\r\n` inviato dai browser per le textarea.
- `testoRicevuto()` trasforma `targhe[]=x` in `null`, quindi in `''`: la
  pagina risponde 400 con il messaggio, senza `TypeError`.
- La vista non conosce la regola delle targhe: riceve righe già
  normalizzate e decide solo come mostrarle.

| Prova | Atteso |
|---|---|
| GET | 200, textarea vuota |
| `ab 123 cd`, `AI123CD`, `<b>x</b>` | 400; tabella con `AB123CD`, «non valida», `&lt;b&gt;` nel sorgente |
| `AB123CD` e `EF456GH` | 200 |
| Solo spazi | 400 con «Scrivi almeno una targa.» |
| `targhe[]=x` | 400, nessun errore PHP |
| `PUT` | 405 |

[Torna agli esercizi](../esercizi/README.md) · [Indice del capitolo](../README.md)
