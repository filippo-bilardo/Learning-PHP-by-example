# Esercizio guidato 02 — Un form scritto con heredoc

Guida di riferimento: [01 — Le stringhe in PHP](../01-le_stringhe_in_php.md#heredoc).
Esempio collegato: [01 — Operazioni sulle stringhe](../esempi/01-operazioni_sulle_stringhe.md).

## Scenario e obiettivo

Il laboratorio di informatica raccoglie le iscrizioni con un form: nome,
email, classe, note e consenso alla newsletter. Dopo l'invio il form deve
ricomparire **già compilato** con i dati ricevuti, così chi lo ha inviato può
correggerli senza riscriverli: è il comportamento chiamato *sticky form*.

Scriverai tutto l'HTML della pagina in un **heredoc**. Imparerai che cosa si
può inserire in un heredoc (variabili ed elementi di array) e che cosa no
(chiamate di funzione, cicli, condizioni), e quindi come preparare **prima**
tutti i pezzi variabili, già codificati per l'HTML.

**Prerequisiti:** guida 01 (heredoc, interpolazione), esercizio 01 (la
funzione `h()`), form con metodo POST, array associativi.

L'esercizio anticipa l'idea che la [guida 04](../04-separare_php_e_html.md)
svilupperà: **prima si elaborano i dati, poi si produce l'HTML**.

## Ambiente e file

| Voce | Valore |
|---|---|
| Directory di lavoro | La radice della tua copia del repository |
| File da creare | `www/cap05-esercizi/iscrizione-heredoc.php` |
| Avvio | `php -S 127.0.0.1:8000 -t www` |
| URL | `http://127.0.0.1:8000/cap05-esercizi/iscrizione-heredoc.php` |

## Passi guidati

### 1. Le funzioni di supporto

Crea il file con due funzioni. `h()` è quella dell'esercizio 01: codifica un
testo per l'HTML. `testoRicevuto()` restituisce un campo solo se è una
stringa, altrimenti `null`: evita i warning quando un campo manca o arriva
come array. Definisci anche il catalogo delle classi: la chiave è il valore
inviato dal form, il valore è il testo mostrato.

```php
<?php
declare(strict_types=1);

// Codifica un testo per l'HTML, apici compresi.
function h(string $testo): string
{
    return htmlspecialchars($testo, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

// Restituisce il campo se è una stringa, altrimenti null.
function testoRicevuto(array $campi, string $nome): ?string
{
    $valore = $campi[$nome] ?? null;
    return is_string($valore) ? $valore : null;
}

const CLASSI = ['' => 'Scegli la classe', '3A' => '3ª A', '3B' => '3ª B', '4A' => '4ª A'];
```

### 2. Leggi i dati ricevuti

Raccogli i campi in un array `$dati`. Con una richiesta GET `$_POST` è
vuoto: ogni campo vale `''` e il form parte vuoto. Un campo assente o inviato
come array (`nome[]=x`) diventa anch'esso `''`.

```php
// 1. Lettura dei dati: con GET i campi partono vuoti.
$inviato = ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
$dati = [
    'nome'   => trim(testoRicevuto($_POST, 'nome') ?? ''),
    'email'  => trim(testoRicevuto($_POST, 'email') ?? ''),
    'classe' => testoRicevuto($_POST, 'classe') ?? '',
    'note'   => testoRicevuto($_POST, 'note') ?? '',
];
$newsletter = testoRicevuto($_POST, 'newsletter') === 'si';
```

La checkbox è diversa dagli altri campi: se non è spuntata il browser **non
invia** il campo. Per questo `$newsletter` è un booleano: vale `true` solo se
è arrivato esattamente il valore `si`.

### 3. Codifica tutti i valori, una volta sola

Dentro un heredoc PHP sostituisce le variabili, ma **non esegue funzioni**:
con `$nome = 'Ada'`, `{h($nome)}` produce il testo `{h(Ada)}`: la graffa e
`h(` restano lettere qualsiasi, solo `$nome` viene sostituita. Quindi i valori vanno codificati
prima, in un secondo array `$v` con le stesse chiavi.

```php
// 2. Valori pronti per l'HTML: si codificano tutti, una volta sola.
$v = array_map('h', $dati);
```

`array_map()` applica `h()` a ogni elemento e conserva le chiavi. Da qui in
avanti la regola è semplice: **nell'heredoc si usa solo `$v`, mai `$dati`**.

**Prevedi:** che cosa contiene `$v['nome']` se il nome inviato è
`D'Angelo`? E se è `"><b>x</b>`?

### 4. Prepara le parti che cambiano

Anche cicli e condizioni non possono stare in un heredoc. Si calcolano prima,
producendo stringhe da inserire.

**Le opzioni della select.** Per ogni classe si costruisce un `<option>`;
quella scelta riceve l'attributo `selected`. Ogni opzione è un piccolo
heredoc; alla fine `implode()` le unisce.

```php
// 3. Le opzioni della select: heredoc non contiene cicli, quindi si
//    prepara prima il pezzo di HTML.
$opzioni = [];
foreach (CLASSI as $codice => $etichetta) {
    $selezionata = $codice === $dati['classe'] ? ' selected' : '';
    $codiceHtml = h((string) $codice);
    $etichettaHtml = h($etichetta);
    $opzioni[] = <<<HTML
        <option value="{$codiceHtml}"{$selezionata}>{$etichettaHtml}</option>
        HTML;
}
$opzioniClasse = implode("\n", $opzioni);
```

Il confronto usa `===` con il valore **originale** `$dati['classe']`, non con
quello codificato. Se arriva una classe che non è nel catalogo, nessuna
opzione risulta selezionata e il browser mostra la prima.

**La checkbox.** L'attributo `checked` c'è oppure non c'è:

```php
// 4. La checkbox: l'attributo checked c'è oppure no.
$spuntaNewsletter = $newsletter ? ' checked' : '';
```

Lo spazio iniziale in `' selected'` e `' checked'` serve a separare
l'attributo dal precedente; quando la stringa è vuota non resta uno spazio di
troppo.

### 5. Prepara il riepilogo

Dopo un POST, sotto il form compare un riepilogo dei dati ricevuti. Con GET
la variabile resta vuota e non viene stampato nulla.

```php
// 5. Il riepilogo compare solo dopo un invio.
$riepilogo = '';
if ($inviato) {
    $classeScelta = h(CLASSI[$dati['classe']] ?? 'non indicata');
    $sceltaNewsletter = $newsletter ? 'sì' : 'no';
    $riepilogo = <<<HTML
        <section class="riepilogo">
            <h2>Dati ricevuti</h2>
            <p>{$v['nome']} ({$v['email']}), classe {$classeScelta}, newsletter: {$sceltaNewsletter}.</p>
        </section>
    HTML;
}
```

Il marcatore di chiusura `HTML;` è rientrato di 4 spazi: PHP toglie 4 spazi
da ogni riga, quindi `<section>` resta rientrata di 4 spazi nella pagina.

### 6. Scrivi la pagina con un unico heredoc

Tutto è pronto: la pagina è un solo heredoc stampato con un solo `echo`.

```php
// 6. La pagina: un unico heredoc, poi un solo echo.
echo <<<HTML
<!doctype html>
<html lang="it">
<head>
    <meta charset="utf-8">
    <title>Iscrizione al laboratorio</title>
</head>
<body>
    <h1>Iscrizione al laboratorio</h1>
    <form method="post" action="iscrizione-heredoc.php">
        <p>
            <label for="nome">Nome e cognome</label>
            <input id="nome" name="nome" value="{$v['nome']}">
        </p>
        <p>
            <label for="email">Email</label>
            <input id="email" name="email" type="email" value="{$v['email']}">
        </p>
        <p>
            <label for="classe">Classe</label>
            <select id="classe" name="classe">
                {$opzioniClasse}
            </select>
        </p>
        <p>
            <label for="note">Note</label>
            <textarea id="note" name="note" rows="3">{$v['note']}</textarea>
        </p>
        <p>
            <input id="newsletter" name="newsletter" type="checkbox" value="si"{$spuntaNewsletter}>
            <label for="newsletter">Desidero ricevere la newsletter</label>
        </p>
        <button type="submit">Invia</button>
    </form>
{$riepilogo}
</body>
</html>
HTML;
```

Osserva come ogni tipo di campo riceve il valore precedente:

| Campo | Dove va il valore ricevuto |
|---|---|
| `input` di testo ed email | Nell'attributo `value="..."` |
| `textarea` | Fra il tag di apertura e quello di chiusura, senza spazi in più |
| `select` | Nell'attributo `selected` dell'opzione scelta |
| `checkbox` | Nell'attributo `checked`, presente o assente |

Gli elementi di array si scrivono con le graffe: `{$v['nome']}`. PHP accetta
anche la forma semplice `$v[nome]`, senza apici, ma le graffe funzionano in
ogni caso e rendono chiaro dove finisce la variabile.

> [!TIP]
> **Best practice**
> Separa la preparazione dall'heredoc: prima calcoli e codifichi tutto, poi
> l'heredoc contiene solo variabili. Se nell'heredoc compare `$dati` o
> `$_POST`, c'è un valore non codificato.

> [!NOTE]
> **Tip & Trick**
> Prima di aprire la pagina nel browser, controlla la sintassi con
> `php -l www/cap05-esercizi/iscrizione-heredoc.php`. Un marcatore di
> chiusura scritto male produce un errore che indica l'ultima riga del file.

> [!WARNING]
> **Errori comuni**
> - Scrivere `{h($v['nome'])}` nell'heredoc: la funzione non viene chiamata
>   e, poiché `$v['nome']` con gli apici è ammesso solo fra graffe, il file
>   non parte nemmeno (`Parse error: syntax error, unexpected string content`).
> - Inserire `{$_POST['nome']}` direttamente: con `"><script>...` l'input
>   viene chiuso e il codice inserito nella pagina (XSS). Inoltre, con il
>   campo assente, compare il warning `Undefined array key`.
> - `htmlspecialchars()` senza `ENT_QUOTES` prima di PHP 8.1 non codifica
>   l'apostrofo: in un attributo scritto con apici singoli `D'Angelo` lo
>   spezzerebbe.
> - Indentare una riga del contenuto **meno** del marcatore di chiusura
>   produce `Invalid body indentation level`.
> - Aggiungere spazi dentro la `textarea`, come
>   `<textarea>\n    {$v['note']}\n</textarea>`: gli spazi diventano parte del
>   valore e si accumulano a ogni invio.

## Casi di prova

Prova ogni caso dal browser e controlla il sorgente della pagina
(`Ctrl+U`). Per i casi con dati alterati usa curl dalla radice del
repository.

| Prova | Risultato atteso |
|---|---|
| GET della pagina | Form vuoto, «Scegli la classe» selezionata, checkbox non spuntata, nessun riepilogo |
| Invio di `Niccolò D'Angelo`, `nic@scuola.it`, 3ª B, note su due righe, newsletter spuntata | Form ricompilato con tutti i valori, 3ª B selezionata, checkbox spuntata, note su due righe; riepilogo «classe 3ª B, newsletter: sì» |
| Stesso invio senza spuntare la newsletter | Checkbox non spuntata; riepilogo «newsletter: no» |
| Nome `␣␣Ada␣␣` | Il campo ricompare come `Ada`, senza spazi ai bordi |
| Nome `"><script>alert(1)</script>` | Nessun avviso nel browser; nel sorgente `value="&quot;&gt;&lt;script&gt;..."` |
| Note `Riga <2>` | La textarea mostra `Riga <2>`; nel sorgente `Riga &lt;2&gt;` |
| `curl -d classe=9Z URL` | Nessuna opzione con `selected`; riepilogo «classe non indicata» |
| `curl -d 'nome[]=x&newsletter[]=si' URL` | Nessun warning; nome vuoto, checkbox non spuntata |

**Prevedi:** inviando tre volte di seguito il form senza modificare nulla, il
nome `D'Angelo` resta `D'Angelo` oppure diventa `D&#039;Angelo`? Verifica e
spiega perché.

## Consegna e criteri di completamento

- Il file `iscrizione-heredoc.php` e la tabella dei casi di prova con
  risultato atteso e ottenuto.
- L'HTML della pagina è prodotto da un solo `echo` con heredoc; dentro gli
  heredoc compaiono solo variabili già codificate.
- I quattro tipi di campo mantengono il valore dopo l'invio.
- Nessun warning con campi assenti o inviati come array.
- Rispondi in due righe: perché la codifica avviene prima dell'heredoc e non
  al suo interno?

## Per andare oltre

1. **Una funzione dentro l'heredoc.** L'interpolazione accetta una variabile
   che contiene il nome di una funzione: con `$h = 'h';` l'espressione
   `{$h($nome)}` chiama `h($nome)`. Riscrivi il riepilogo con questa forma e
   valuta se è più leggibile dell'array `$v`.
2. **Pulsanti radio.** Aggiungi il turno (`mattina`, `pomeriggio`) con due
   radio button: come per la checkbox, la scelta precedente riceve
   `checked`. Prepara i pulsanti con un ciclo, come le opzioni della select.
3. **Stile con nowdoc.** Aggiungi nel `<head>` un blocco `<style>` scritto
   in un nowdoc (`<<<'CSS'`): perché qui nowdoc è più adatto di heredoc?
4. **Verso la validazione.** Il form accetta qualunque dato. Nel
   [capitolo 06](../../06-Form_validation/README.md) aggiungerai i controlli,
   i messaggi d'errore accanto ai campi e il codice di risposta 400.

---

[Esercizio precedente](01-la_scheda_del_nome.md) · [Esercizi del capitolo](README.md) · [Esercizio successivo](03-progettare_e_provare_le_regex.md)
