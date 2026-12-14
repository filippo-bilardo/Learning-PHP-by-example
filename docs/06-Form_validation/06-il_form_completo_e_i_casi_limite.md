# 06 — Il form completo e i casi limite

Le guide precedenti hanno affrontato un passo alla volta. Questa guida li
riunisce nel **modulo di iscrizione** del laboratorio
(`/06-form-validation/`): segue un dato dall'invio alla risposta, mostra
come sono divisi i file e insegna a verificare il form con un piano di prove
ripetibile, compresi i casi che il browser non permetterebbe di inviare.

**Obiettivi.** Al termine della guida saprai:

- descrivere il flusso completo di una richiesta al form;
- orientarti fra file di ingresso, logica e funzioni di supporto;
- preparare un piano di prove con casi validi, di confine e alterati;
- inviare richieste alterate con `novalidate` e con curl;
- interpretare codice HTTP, messaggi e sorgente della risposta.

## 1. Il flusso di una richiesta

```mermaid
flowchart TD
    A[Arriva la richiesta] --> B{Metodo HTTP}
    B -->|GET o HEAD| C[200: form iniziale]
    B -->|POST| D[Acquisisci, normalizza e valida]
    B -->|Altro metodo| E[405 con Allow]
    D --> F{Ci sono errori?}
    F -->|Sì| G[400: form con errori e valori ripresentati]
    F -->|No| H[200: riepilogo dei dati validi]
```

Il metodo HEAD è trattato come GET; la risposta a HEAD omette il corpo.

## 2. I file del laboratorio

| File | Ruolo | Guida |
|---|---|---|
| [supporto.php](../../www/06-form-validation/supporto.php) | `testoRicevuto()` per l'acquisizione, `h()` per l'output | [03](03-acquisire_e_normalizzare_i_dati.md), [05](05-errori_risposta_e_output_sicuro.md) |
| [iscrizione.php](../../www/06-form-validation/iscrizione.php) | Costanti (`LABORATORI`, limiti) e `validaIscrizione()`, nessun output | [04](04-validare_formati_numeri_date_e_scelte.md) |
| [index.php](../../www/06-form-validation/index.php) | In alto: metodo, validazione, codice HTTP. In basso: form o riepilogo | [04 del capitolo 05](../05-Stringhe_espressioni_regolari_e_funzioni/04-separare_php_e_html.md) |

`validaIscrizione(array $campi): array` restituisce
`['errori' => [...], 'dati' => [...]]`: gli errori per campo e, solo se non
ce ne sono, i dati del riepilogo con le etichette pronte da mostrare.

```php
<?php
['errori' => $errori, 'dati' => $dati] = validaIscrizione($campi);
if ($errori !== []) {
    http_response_code(400);
}
$iscrizioneValida = $inviato && $errori === [];
```

## 3. Seguire un dato dall'invio alla risposta

Prendiamo un invio valido: nome `Ada Rossi`, email `ada@example.test`,
età `16`, accompagnatori `0`, laboratorio `php`, note vuote, regole
accettate.

| Passo | Che cosa succede | Dove |
|---|---|---|
| 1. Metodo | `POST`: si valida | `index.php`, in alto |
| 2. Acquisizione | `testoRicevuto()` estrae stringhe; `note` assente o vuota è ammessa | `validaIscrizione()` |
| 3. Normalizzazione | `trim()` su nome ed email | `validaIscrizione()` |
| 4. Validazione | `'16'` → `16`, `'0'` → `0` con `FILTER_VALIDATE_INT`; `php` è nel catalogo; `regole` vale `si` | `validaIscrizione()` |
| 5. Risposta | Nessun errore: codice 200, `$dati` contiene `Laboratorio => PHP` | `index.php`, in alto |
| 6. Output | Il riepilogo stampa ogni valore con `h()` | `index.php`, in basso |

Ripeti lo stesso invio cambiando soltanto `laboratorio` in `chimica`:
`validaIscrizione()` restituisce un errore sul campo e un riepilogo vuoto,
`index.php` risponde 400 e ripresenta nome, email e numeri. Confronta questa
struttura con il [postback](../03-Sintassi_e_costrutti_di_base/06-postback.md)
del capitolo 03, che applica lo stesso schema a un solo campo.

## 4. Un piano di prove

Una prova è utile solo se si sa **prima** che cosa ci si aspetta. Il piano
parte da una richiesta valida e cambia **un dato alla volta**.

| # | Modifica rispetto alla richiesta valida | Codice atteso | Che cosa cercare |
|---|---|---|---|
| 1 | Nessuna (GET iniziale) | 200 | Form vuoto, nessun messaggio |
| 2 | Nessuna (POST valido) | 200 | Riepilogo completo |
| 3 | Accompagnatori `0` | 200 | Riga «Accompagnatori: 0» nel riepilogo |
| 4 | Accompagnatori `4` | 400 | Messaggio sugli accompagnatori |
| 5 | Età `13`, poi `14`, `100`, `101` | 400, 200, 200, 400 | Confini dell'intervallo |
| 6 | Età `16.5` e `sedici` | 400 | Messaggio sul formato |
| 7 | Nome assente, vuoto o con soli spazi | 400 | Messaggio sul nome |
| 8 | Nome di 81 caratteri ASCII | 400 | Messaggio sulla lunghezza |
| 9 | Email `ada@` | 400 | Messaggio sull'email |
| 10 | Laboratorio `chimica` | 400 | Messaggio sulla scelta |
| 11 | Checkbox omessa, oppure `regole=no` | 400 | Messaggio sulle regole |
| 12 | `nome[]=Ada` al posto di `nome=Ada` | 400 | Messaggio sul nome, **nessun** errore PHP |
| 13 | Nome `Ada "A" <3` ed email errata | 400 | Nome ripresentato e codificato nel sorgente |
| 14 | Email ed età errate insieme | 400 | Due messaggi, gli altri valori conservati |
| 15 | Metodo `PUT` | 405 | Header `Allow: GET, HEAD, POST` |

Il codice 200 da solo non basta: lo producono sia il GET iniziale sia il
POST valido. Annota sempre anche **che cosa** compare nella pagina.

## 5. Inviare i casi che il browser blocca

Molte prove (età `13`, laboratorio inesistente, campo come array) sono
impossibili dal form normale. Ci sono tre modi per inviarle.

### Con `novalidate`

Negli strumenti per sviluppatori aggiungi `novalidate` al tag `<form>`, o
`formnovalidate` al pulsante: il browser invia tutto senza controllare.
Puoi anche modificare il `value` di un'`option` per inviare un codice non
previsto.

### Con curl

curl invia richieste HTTP dal terminale e mostra codice e header con `-i`.

```bash
URL=http://127.0.0.1:8000/06-form-validation/
VALIDA='nome=Ada+Rossi&email=ada%40example.test&eta=16&accompagnatori=0&laboratorio=php&regole=si'

curl -s -o /dev/null -w '%{http_code}\n' "$URL" -d "$VALIDA"                # 200
curl -s -o /dev/null -w '%{http_code}\n' "$URL" -d "${VALIDA/eta=16/eta=13}" # 400
curl -s "$URL" -d "${VALIDA/nome=Ada+Rossi/nome[]=Ada}" | grep -i 'nome'    # messaggio, nessun Fatal error
curl -s -i -X PUT "$URL" | head -n 5                                         # 405 e Allow
```

`-d` invia un POST con i dati in formato `application/x-www-form-urlencoded`,
come un form. La sostituzione `${VALIDA/vecchio/nuovo}` della shell cambia
un solo campo della richiesta valida. Con `--data-urlencode 'nome=Ada "A" <3'`
curl codifica i caratteri speciali.

### Con «Copia come cURL»

Nella scheda Rete, il menu contestuale di una richiesta offre «Copia come
cURL»: incolli il comando, modifichi un valore e lo ripeti quante volte
vuoi.

## 6. Leggere il risultato

| Osservazione | Possibile causa |
|---|---|
| Codice 200 con dati errati | Manca `http_response_code(400)`, oppure è chiamato dopo l'output |
| Codice 500, pagina bianca o `Fatal error` | Un valore non stringa arriva a `trim()` o `htmlspecialchars()`: manca `testoRicevuto()` |
| `0` rifiutato | Controllo con `!` o `empty()` invece di `=== false` |
| Valore sparito dopo l'errore | Manca il `value` (o il contenuto della textarea) nel template |
| Tag visibili come testo (`&lt;b&gt;`) nella pagina | Doppia codifica |
| Un solo messaggio con più campi errati | `elseif` fra controlli di campi diversi |
| Warning `Undefined array key` | Accesso diretto a `$_POST['campo']` |

## 7. Rendere le prove ripetibili

- Conserva il piano di prove in un file del progetto, con le richieste curl.
- Dopo ogni correzione riesegui **tutte** le prove, non solo quella che
  falliva: una modifica può rompere un caso che prima passava.
- Se la logica è in una funzione che riceve un array, come
  `validaIscrizione()`, molte prove si possono eseguire anche da terminale,
  senza server (guida
  [03 del capitolo 05](../05-Stringhe_espressioni_regolari_e_funzioni/03-le_funzioni_in_php.md#12-documentare-e-verificare-una-funzione)).

```php
<?php
declare(strict_types=1);
require_once __DIR__ . '/iscrizione.php';

$valida = ['nome' => 'Ada', 'email' => 'ada@example.test', 'eta' => '16',
           'accompagnatori' => '0', 'laboratorio' => 'php', 'regole' => 'si'];

$casi = [
    'valida' => [$valida, []],
    'età 13' => [['eta' => '13'] + $valida, ['eta']],
    'nome array' => [['nome' => ['Ada']] + $valida, ['nome']],
    'senza regole' => [array_diff_key($valida, ['regole' => true]), ['regole']],
];
foreach ($casi as $nome => [$campi, $attesi]) {
    $ottenuti = array_keys(validaIscrizione($campi)['errori']);
    echo ($ottenuti === $attesi ? 'OK ' : 'KO ') . $nome . PHP_EOL;
}
```

L'operatore `+` fra array mantiene le chiavi del primo array e aggiunge
quelle mancanti dal secondo: `['eta' => '13'] + $valida` è la richiesta
valida con la sola età cambiata.

> [!TIP]
> **Best practice**
> Un caso valido di riferimento, una modifica alla volta, il risultato
> atteso scritto prima della prova, tutte le prove ripetute dopo ogni
> correzione. Prova sempre i confini e almeno un campo inviato come array.

> [!NOTE]
> **Tip & Trick**
> `curl -s -o /dev/null -w '%{http_code}\n'` stampa solo il codice di
> stato: con un ciclo `for` della shell verifichi decine di casi in pochi
> secondi.

> [!WARNING]
> **Errori comuni**
>
> - Provare solo dal form con i controlli del browser attivi: PHP non viene
>   mai messo alla prova.
> - Considerare superata una prova perché il codice è 200.
> - Cambiare più campi alla volta e non sapere quale regola ha prodotto
>   l'errore.
> - Correggere un caso e non ripetere gli altri.

## Prova tu

1. Esegui tutte le prove della tabella del paragrafo 4 e annota per
   ciascuna codice, messaggi e posizione.
2. Scrivi lo script del paragrafo 7 in `www/cap06-esercizi/prove-iscrizione.php`
   e aggiungi i casi 4, 9 e 10.
3. Nella tua copia di `iscrizione.php` introduci un errore (per esempio
   `if (!$accompagnatori)`): quale prova lo rileva?

## Sintesi

- Il form completo segue il flusso metodo → validazione → codice HTTP →
  form o riepilogo, con logica, supporto e pagina in file distinti.
- Un piano di prove parte da una richiesta valida e cambia un dato alla
  volta, con risultati attesi scritti prima.
- I casi bloccati dal browser si inviano con `novalidate`, curl o «Copia
  come cURL».
- Codice HTTP, messaggi, valori ripresentati e sorgente vanno controllati
  insieme.
- Una funzione di validazione che riceve un array si prova anche senza
  server.

## Esempio ed esercizio

- [Esempio 3 — Modulo di iscrizione completo](esempi/README.md#3-modulo-di-iscrizione-completo)
- [Esercizio 4 — Completa il modulo di iscrizione](esercizi/README.md#4-completa-il-modulo-di-iscrizione), con la [richiesta di prova da terminale](esercizi/README.md#una-richiesta-di-prova-da-terminale)

## Riferimenti

- [curl: manuale](https://curl.se/docs/manpage.html)
- [MDN: codici di stato HTTP](https://developer.mozilla.org/en-US/docs/Web/HTTP/Status)
- [Chrome DevTools: Network](https://developer.chrome.com/docs/devtools/network)
- [Firefox DevTools: Network Monitor](https://firefox-source-docs.mozilla.org/devtools-user/network_monitor/)

---

[Guida precedente](05-errori_risposta_e_output_sicuro.md) · [Indice del capitolo](README.md) · [Guida successiva](07-validazione_lato_client_con_javascript.md)
