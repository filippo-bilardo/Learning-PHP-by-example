# 03 — Acquisire e normalizzare i dati

Prima di controllare un dato bisogna leggerlo nel modo giusto. Un campo può
mancare, essere vuoto, valere `'0'` oppure arrivare come array; un valore
corretto può contenere spazi superflui. Questa guida copre i primi tre passi
del procedimento lato server: **metodo**, **acquisizione** e
**normalizzazione**.

**Obiettivi.** Al termine della guida saprai:

- scegliere il comportamento della pagina in base al metodo HTTP;
- leggere un campo da `$_POST` senza warning né supposizioni sul tipo;
- distinguere campo assente, `null`, stringa vuota e `'0'`;
- gestire campi obbligatori, facoltativi e checkbox;
- decidere quali trasformazioni applicare a ogni campo, e in che ordine.

## 1. Il metodo della richiesta

La stessa pagina risponde a richieste diverse. Il metodo si legge da
`$_SERVER['REQUEST_METHOD']`.

| Metodo | Significato nel form | Risposta |
|---|---|---|
| `GET` | Prima apertura della pagina | Form vuoto, codice 200 |
| `HEAD` | Come GET, ma senza corpo | Stessi header di GET |
| `POST` | Invio del form | Validazione, poi 200 con riepilogo oppure 400 con errori |
| Altri (`PUT`, `DELETE`…) | Non previsti | 405 con l'header `Allow: GET, HEAD, POST` |

```php
<?php
declare(strict_types=1);

$metodo = $_SERVER['REQUEST_METHOD'] ?? '';
$inviato = $metodo === 'POST';
$ammesso = $inviato || $metodo === 'GET' || $metodo === 'HEAD';

if (!$ammesso) {
    header('Allow: GET, HEAD, POST');
    http_response_code(405);
    exit('Metodo non ammesso.');
}
$campi = $inviato ? $_POST : []; // al GET non ci sono dati da validare
```

La decisione si basa sul **metodo**, non sulla presenza di dati: un POST
con il corpo vuoto è un invio da validare, e produrrà gli errori dei campi
obbligatori.

## 2. Leggere dalla fonte giusta

Supponi di aprire il form all'indirizzo `index.php?nome=Grace` e di inviare
`Ada` nel campo `nome` con il metodo POST. La richiesta contiene entrambi i
valori: `$_GET['nome']` vale `Grace`, `$_POST['nome']` vale `Ada`. Per
validare il form si legge **esplicitamente** `$_POST`; un parametro
dell'URL non deve riempire un campo mancante del modulo. Per lo stesso
motivo non si usa `$_REQUEST`, che mescola le due fonti.

> [!NOTE]
> Un form inviato con `method="post"`, oppure con `fetch()` e `FormData`,
> arriva in `$_POST`. Un corpo JSON invece non viene interpretato: si legge
> con `json_decode(file_get_contents('php://input'), true)`.

## 3. Acquisire un campo senza supposizioni

Leggere direttamente `$_POST['nome']` ha due problemi:

- se il campo manca, PHP emette `Warning: Undefined array key "nome"`;
- se il client invia `nome[]=Ada`, il valore è un **array**: `trim()`
  lancia un `TypeError` e la pagina si interrompe.

Gli esempi del capitolo usano un piccolo helper, definito in
[supporto.php](../../www/06-form-validation/supporto.php).

```php
<?php
function testoRicevuto(array $campi, string $nome): ?string
{
    $valore = $campi[$nome] ?? null;            // chiave assente: null, nessun warning
    return is_string($valore) ? $valore : null; // array o altro tipo: null
}

$nome = trim(testoRicevuto($_POST, 'nome') ?? '');
```

| Contenuto di `$_POST` | `testoRicevuto($_POST, 'nome')` | Passo successivo |
|---|---|---|
| `['nome' => 'Ada']` | `'Ada'` | Applica le regole sul testo |
| `['nome' => '']` | `''` | Decidi se il campo può essere vuoto |
| `[]` | `null` | Gestisci l'assenza |
| `['nome' => ['Ada']]` | `null` | Rifiuta il tipo inatteso |

L'operatore `?? ''` trasforma `null` in stringa vuota. Per un campo
obbligatorio va bene: assente, vuoto e di tipo sbagliato richiedono tutti
una correzione, e il controllo `$nome === ''` li intercetta insieme. Senza
`?? ''`, `trim(null)` sarebbe anche deprecato da PHP 8.1.

**Prova tu.** Prevedi il risultato dell'helper con `['nome' => 'Ada']`,
`[]`, `['nome' => ['Ada']]`, `['nome' => '']` e `['nome' => '0']`.

## 4. Campi obbligatori e facoltativi

### Quattro funzioni a confronto

Per sapere se un campo «c'è» PHP offre strumenti che rispondono a domande
diverse.

| Stato di `$dati['campo']` | `isset(...)` | `array_key_exists('campo', $dati)` | `empty(...)` | `=== ''` |
|---|---|---|---|---|
| Chiave assente | `false` | `false` | `true` | — |
| `null` | `false` | `true` | `true` | `false` |
| `''` | `true` | `true` | `true` | `true` |
| `'0'` | `true` | `true` | **`true`** | `false` |
| `'Ada'` | `true` | `true` | `false` | `false` |

`empty()` considera vuoto anche `'0'`: un campo «numero di accompagnatori»
con valore `0`, o un nome di fantasia `0`, verrebbe scartato. Dopo aver
verificato che il dato è una stringa, il controllo corretto per
«non compilato» è `$valore === ''`.

### Campo obbligatorio

```php
<?php
$nome = trim(testoRicevuto($campi, 'nome') ?? '');
if ($nome === '') {
    $errori['nome'] = 'Inserisci il nome come testo.';
}
```

### Campo facoltativo

Per un campo facoltativo assenza e tipo sbagliato hanno esiti **diversi**:
l'assenza è ammessa, un array no. Bisogna quindi controllare prima se la
chiave esiste.

```php
<?php
$note = array_key_exists('note', $campi)
    ? testoRicevuto($campi, 'note') // presente: stringa oppure null se array
    : '';                           // assente: equivale a nessuna nota

if ($note === null) {
    $errori['note'] = 'Le note devono essere testo.';
} elseif (strlen($note) > 500) {
    $errori['note'] = 'Usa al massimo 500 byte di testo nelle note.';
}
```

In questo frammento `null` segnala **solo** il tipo inatteso, perché
l'assenza è stata trasformata prima in `''`.

### Checkbox

Una checkbox non selezionata **non viene inviata**: la chiave manca. Quando
è selezionata invia il suo `value`. Per una checkbox obbligatoria basta un
confronto stretto con il valore previsto.

```php
<?php
if (testoRicevuto($campi, 'regole') !== 'si') {
    $errori['regole'] = 'Conferma di aver letto le regole del laboratorio.';
}
```

Campo assente, valore `no` (inviato da un client modificato) e array
falliscono tutti il confronto.

## 5. Normalizzare quando la regola lo prevede

**Normalizzare** significa applicare a un dato una trasformazione prevista
dalle regole, prima di controllarlo. Lo scopo è accettare un dato corretto
scritto in modo leggermente diverso, per esempio con uno spazio copiato per
errore.

| Input | Regola scelta | Dato da controllare |
|---|---|---|
| `' Ada Rossi '` | Togliere gli spazi ai bordi | `'Ada Rossi'` |
| `' ada@example.test '` | Togliere gli spazi ai bordi | `'ada@example.test'` |
| `'Anna   Maria'` | Ridurre gli spazi ripetuti | `'Anna Maria'` |
| `'mi'` (sigla provincia) | Convertire in maiuscolo | `'MI'` |
| `'+39 333 123 4567'` | Togliere spazi | `'+393331234567'` |
| `' Segreta1! '` (password) | **Nessuna** trasformazione | `' Segreta1! '` |
| Note su più righe | Nessuna trasformazione | Il testo ricevuto |

Le funzioni per queste trasformazioni sono nella
[guida 01](../05-Stringhe_espressioni_regolari_e_funzioni/01-le_stringhe_in_php.md#6-le-funzioni-sulle-stringhe): `trim()`,
`preg_replace('/\s+/u', ' ', $s)`, `mb_strtoupper()`, `str_replace()`.

### L'ordine conta

1. **Estrai** una stringa (oppure gestisci assenza e tipo sbagliato).
2. **Normalizza** secondo la regola del campo.
3. **Controlla** il valore normalizzato: vuoto, lunghezza, formato.

Se si controllasse la lunghezza **prima** di `trim()`, gli spazi superflui
potrebbero far superare il limite a un nome ammesso; se si controllasse il
vuoto prima di `trim()`, un nome fatto di soli spazi verrebbe accettato.

```php
<?php
var_dump(trim(' Ada '));            // "Ada"
var_dump(trim('   '));              // "": il nome risulta vuoto
var_dump(trim(' Ada Rossi '));      // "Ada Rossi": gli spazi interni restano
```

### Che cosa non normalizzare

- **Password**: gli spazi fanno parte del valore scelto. Un `trim()`
  impedirebbe poi di accedere con la password digitata.
- **Testo libero** (note, messaggi): conserva a capo e spaziature.
- **Dati da correggere**: non trasformare `'sedici'` in `16` o `'12mele'`
  in `12`. Un formato errato si segnala, non si indovina.

Ogni trasformazione va dichiarata nella scheda delle regole (guida
[01](01-perche_e_dove_validare.md)), così chi compila sa che cosa aspettarsi
e chi legge il codice sa perché è lì.

> [!TIP]
> **Best practice**
> Leggi i campi in un unico punto, all'inizio della validazione, con un
> helper come `testoRicevuto()`. Da lì in poi lavori con variabili di tipo
> noto (`string`) e non tocchi più `$_POST`.

> [!NOTE]
> **Tip & Trick**
> Per provare i casi «campo assente» e «campo array» senza modificare il
> form usa curl: `curl -i -d "nome[]=Ada" http://127.0.0.1:8000/06-form-validation/`
> deve produrre 400 con un errore sul nome, non un errore PHP.

> [!WARNING]
> **Errori comuni**
>
> - `$nome = trim($_POST['nome']);` produce un warning con il campo assente
>   e un `TypeError` con `nome[]`.
> - `if (empty($quantita))` rifiuta `'0'`.
> - `if (isset($_POST['note']))` non distingue «note assenti» da «note
>   inviate come array».
> - `trim()` sulla password, oppure il controllo del vuoto prima di `trim()`.

## Prova tu

1. Nel [modulo breve](../../www/06-form-validation/nome-email.php) invia
   ` Ada ` e ` ada@example.test `: il riepilogo mostra i valori senza
   spazi? Poi invia un solo spazio come nome.
2. Nel modulo di iscrizione, con `novalidate`, invia dati validi lasciando
   le note vuote; ripeti senza selezionare la checkbox. Confronta codici e
   messaggi.
3. Scrivi il frammento che legge un campo facoltativo `telefono`: assente o
   vuoto è valido, un array è un errore, altrimenti si tolgono gli spazi.

## Sintesi

- La pagina decide che cosa fare in base al metodo: GET mostra il form, POST
  valida, gli altri metodi ricevono 405.
- I dati del form si leggono da `$_POST`, mai da `$_REQUEST`.
- Un helper come `testoRicevuto()` gestisce chiavi assenti e array inattesi
  senza warning né errori di tipo.
- Per «non compilato» usa `=== ''`: `empty()` scarta anche `'0'`.
- Nei campi facoltativi distingui assenza (ammessa) e tipo sbagliato
  (errore) con `array_key_exists()`.
- Normalizza solo come previsto dalla regola, prima dei controlli, e mai le
  password.

## Esempio ed esercizio

- [Esempi 1 e 3 del laboratorio di iscrizione](esempi/README.md)
- [Esercizio 1 — Aggiungi i controlli a nome ed email](esercizi/README.md#1-aggiungi-i-controlli-a-nome-ed-email)
  ed [esercizio 3 — Controlla una scelta e una checkbox](esercizi/README.md#3-controlla-una-scelta-e-una-checkbox)

## Riferimenti

- [Manuale PHP: $_POST](https://www.php.net/manual/it/reserved.variables.post.php)
- [Manuale PHP: isset](https://www.php.net/manual/it/function.isset.php), [empty](https://www.php.net/manual/it/function.empty.php), [array_key_exists](https://www.php.net/manual/it/function.array-key-exists.php)
- [Manuale PHP: trim](https://www.php.net/manual/it/function.trim.php)
- [Ripasso: postback](../03-Sintassi_e_costrutti_di_base/06-postback.md)

---

[Guida precedente](02-validazione_dei_dati_in_html5.md) · [Indice del capitolo](README.md) · [Guida successiva](04-validare_formati_numeri_date_e_scelte.md)
