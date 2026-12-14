# 05 — Errori, risposta e output sicuro

Quando la validazione è terminata, la pagina deve comunicare l'esito: quali
campi correggere e perché, con quale codice HTTP, conservando i dati già
scritti. Tutti i valori tornano nell'HTML, e lì un testo come `<script>` deve
restare testo. Questa guida copre gli ultimi due passi del procedimento:
**risposta** e **output**.

**Obiettivi.** Al termine della guida saprai:

- raccogliere gli errori in un array indicizzato per campo;
- scrivere messaggi che spiegano come correggere il dato;
- scegliere il codice di stato HTTP della risposta;
- ripresentare il form con i valori inviati (*sticky form*), tranne le password;
- applicare `htmlspecialchars()` al momento dell'output e una sola volta;
- distinguere validare, normalizzare e codificare.

## 1. Un array di errori per campo

Gli errori si raccolgono in un array associativo: la **chiave** è il nome
del campo, il **valore** il messaggio. Il form può così mostrare ogni
messaggio vicino al proprio campo.

```php
<?php
$errori = [];
if ($nome === '') {
    $errori['nome'] = 'Inserisci il nome come testo.';
}
if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
    $errori['email'] = 'Inserisci un indirizzo email valido.';
}
$valido = $errori === [];
```

Due regole sull'organizzazione dei controlli:

- **campi diversi, `if` separati**: con nome vuoto ed email malformata
  l'array contiene due messaggi, e l'utente corregge tutto in un solo invio.
  Un `elseif` fra i due impedirebbe al secondo controllo di partire;
- **stesso campo, `elseif` in ordine di priorità**: «vuoto», poi
  «troppo lungo», poi «formato errato». Un campo riceve un solo messaggio,
  il primo pertinente.

Lo stato «valido» si ricava dall'array: `$errori === []`. Nel laboratorio il
riepilogo richiede **sia** un POST **sia** l'assenza di errori, perché anche
il GET iniziale ha un array vuoto.

## 2. Scrivere buoni messaggi

| Meno utile | Più utile | Perché |
|---|---|---|
| «Errore nel campo età.» | «Inserisci un'età intera fra 14 e 100.» | Dice formato e intervallo |
| «Email non valida!!!» | «Inserisci un indirizzo email valido, per esempio nome@scuola.it.» | Mostra un esempio, tono neutro |
| «Password errata.» | «La password deve contenere almeno 8 caratteri e una cifra.» | Elenca i requisiti |
| «Valore non ammesso: `<b>x</b>`» | «Scegli un laboratorio tra quelli proposti.» | Non ripete input ostile |

Un buon messaggio:

- dice **che cosa fare**, non solo che c'è un errore;
- usa la stessa unità della regola (caratteri o byte, anni, giorni);
- è associato al campo su cui l'utente può intervenire;
- non rivela dettagli interni (nomi di tabelle, messaggi di eccezioni).

## 3. Il codice di stato HTTP

| Situazione | Codice | Corpo della risposta |
|---|---|---|
| Prima apertura (GET) | 200 | Form vuoto |
| POST valido | 200 (oppure 303 con redirect, capitolo 07) | Riepilogo o conferma |
| POST con errori di validazione | **400** Bad Request | Form con errori e valori ripresentati |
| Metodo non previsto | 405 Method Not Allowed + `Allow` | Messaggio breve |

```php
<?php
if ($inviato && $errori !== []) {
    http_response_code(400);
}
```

`http_response_code()` e `header()` vanno chiamati **prima** di qualsiasi
output: dopo il primo byte inviato al browser gli header non si possono più
cambiare (*headers already sent*). È uno dei motivi per cui l'elaborazione
sta all'inizio della pagina e l'HTML alla fine: la
[guida 04 del capitolo 05](../05-Stringhe_espressioni_regolari_e_funzioni/04-separare_php_e_html.md) ha sviluppato questa organizzazione.

Il codice 400 non cambia ciò che vede l'utente, ma rende la risposta
corretta per strumenti, test automatici e script che usano `fetch()`: nella
scheda Rete un invio con errori si riconosce a colpo d'occhio.

## 4. Ripresentare il form (sticky form)

Dopo un invio non valido il form torna con i valori scritti, così l'utente
corregge solo il campo segnalato.

| Campo | Che cosa ripresentare | Come |
|---|---|---|
| `input` di testo, email, data | La stringa ricevuta, anche se errata | `value="<?= h($valore) ?>"` |
| `textarea` | Il testo ricevuto | Tra i tag: `<textarea ...><?= h($note) ?></textarea>` |
| `select`, radio | Il codice, solo se è nel catalogo | `selected` o `checked` sull'opzione corrispondente |
| Checkbox | Lo stato, solo se è arrivato il valore previsto | `checked` |
| Password | **Nulla** | Il campo resta vuoto: va digitata di nuovo |

```php
<select id="laboratorio" name="laboratorio" required>
    <option value="">Scegli un laboratorio</option>
    <?php foreach (LABORATORI as $codice => $etichetta): ?>
        <option value="<?= h($codice) ?>"<?= $laboratorio === $codice ? ' selected' : '' ?>>
            <?= h($etichetta) ?>
        </option>
    <?php endforeach; ?>
</select>
```

La password non si ripresenta: finirebbe nel sorgente della pagina, nella
cache del browser e nei salvataggi della pagina.

### Collegare il messaggio al campo

```html
<input id="eta" name="eta" aria-describedby="messaggio-eta" aria-invalid="true" value="13">
<small id="messaggio-eta">Inserisci un'età intera fra 14 e 100.</small>
```

`aria-describedby` fa leggere il messaggio agli screen reader quando il
campo riceve il focus; `aria-invalid="true"` segnala il campo errato. Sopra
il form un **riepilogo degli errori** con `role="alert"` e link ai campi
(`<a href="#eta">`) aiuta nei form lunghi, come nell'esempio guidato 02.

## 5. Output sicuro: `htmlspecialchars()`

Ogni valore che proviene dalla richiesta, valido o no, torna nella pagina.
Se contiene caratteri speciali dell'HTML, senza protezione il browser li
interpreta come markup.

```php
<?php
$nome = 'Ada "A" <3';
echo '<input value="' . $nome . '">';
// <input value="Ada "A" <3">  → l'attributo si chiude dopo Ada
```

Con un valore costruito apposta un attaccante può inserire attributi o
script nella pagina (*Cross-Site Scripting*, XSS). La difesa è la
**codifica per l'HTML**: sostituire i caratteri speciali con entità.

| Carattere | Entità |
|---|---|
| `&` | `&amp;` |
| `<` | `&lt;` |
| `>` | `&gt;` |
| `"` | `&quot;` |
| `'` | `&#039;` (con `ENT_QUOTES`) |

Gli esempi del capitolo usano una funzione breve definita in
[supporto.php](../../www/06-form-validation/supporto.php):

```php
<?php
function h(string $testo): string
{
    return htmlspecialchars($testo, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
```

- `ENT_QUOTES` codifica entrambi i tipi di virgolette: il valore è sicuro
  anche dentro un attributo delimitato da `'`. Da PHP 8.1 è già il
  comportamento predefinito, ma scriverlo rende esplicita l'intenzione.
- `ENT_SUBSTITUTE` sostituisce le sequenze UTF-8 non valide con `�` invece
  di restituire una stringa vuota.
- `'UTF-8'` dichiara la codifica della pagina.

### Quando codificare

La codifica si applica **al momento dell'output**, una sola volta, a ogni
valore variabile: nel testo, negli attributi, nei messaggi d'errore, nelle
etichette lette da un array. Nelle variabili PHP il dato resta in forma
originale.

| Valore in PHP | Output con `h()` | Il browser mostra |
|---|---|---|
| `A & B` | `A &amp; B` | `A & B` |
| `A &amp; B` (già codificato per errore) | `A &amp;amp; B` | `A &amp; B` |

La doppia codifica produce testo sbagliato; la codifica mancante produce una
vulnerabilità. Per evitarle entrambe: dati originali nelle variabili, `h()`
in ogni `<?= ?>`.

`htmlspecialchars()` protegge il testo e gli attributi tra virgolette. Non
basta per altri contesti: dentro `<script>`, in un attributo `href` (dove
`javascript:...` è pericoloso), in un URL o in CSS servono codifiche e
controlli diversi. Nel corso i valori dell'utente vanno solo in testo e
attributi tra virgolette.

## 6. Validare, normalizzare, codificare

Tre operazioni diverse, in tre momenti diversi.

| Operazione | Domanda | Quando | Esempio |
|---|---|---|---|
| **Normalizzare** | Come porto il dato nella forma prevista? | Dopo l'acquisizione | `trim(' Ada ')` → `'Ada'` |
| **Validare** | Il dato rispetta le regole? | Dopo la normalizzazione | `$nome !== ''` |
| **Codificare** | Come inserisco il dato in questo contesto? | Al momento dell'output | `h('<b>')` → `'&lt;b&gt;'` |

`htmlspecialchars()` **non** è una funzione di validazione: rende innocuo il
testo nell'HTML, ma non dice se un'età è un numero o un'email è ben formata.
Allo stesso modo `strip_tags()` o `filter_var(..., FILTER_SANITIZE_...)` non
sostituiscono le regole: modificano il dato invece di segnalare l'errore.
Per i database la protezione sono le query preparate (capitolo 08), non la
codifica HTML.

> [!TIP]
> **Best practice**
> Errori in un array per campo, un messaggio che dice come correggere, 400
> per i dati non validi, valori ripresentati tranne la password, `h()` in
> ogni stampa di un valore variabile.

> [!NOTE]
> **Tip & Trick**
> Per verificare la codifica non guardare la pagina, che mostra il testo già
> decodificato: apri il sorgente (Ctrl+U) o la scheda *Risposta* della
> richiesta, e cerca `&lt;` e `&quot;`.

> [!WARNING]
> **Errori comuni**
>
> - Chiamare `htmlspecialchars()` sui dati appena ricevuti e salvare la
>   versione codificata: la lunghezza cambia e il testo viene codificato
>   di nuovo all'output.
> - Dimenticare `h()` nei messaggi d'errore o nelle etichette: anche quelli
>   sono output.
> - Chiamare `http_response_code(400)` dopo aver stampato l'HTML.
> - Ripresentare la password nel `value`.
> - `elseif` fra controlli di campi diversi: l'utente scopre un errore alla volta.

## Prova tu

1. Nel [modulo di iscrizione](../../www/06-form-validation/index.php), con
   `novalidate`, invia nome `Ada "A" <3`, email errata ed età `13`. Conta i
   messaggi, controlla il codice nella scheda Rete e cerca nel sorgente come
   è stato scritto il nome.
2. Correggi un solo campo e reinvia: quali messaggi restano?
3. Nella tua copia togli `h()` dal `value` del nome e ripeti la prova 1:
   che cosa vedi nel campo? Ripristina subito la funzione.

## Sintesi

- Gli errori si raccolgono in un array con il nome del campo come chiave;
  `if` separati per campi diversi, `elseif` per lo stesso campo.
- I messaggi dicono come correggere e stanno vicino al campo.
- Dati non validi: codice 400, impostato prima di qualsiasi output.
- Il form ripresenta i valori ricevuti, ma non la password.
- `htmlspecialchars()` con `ENT_QUOTES`, `ENT_SUBSTITUTE` e `UTF-8` si
  applica a ogni valore variabile, al momento dell'output, una volta sola.
- Normalizzare, validare e codificare sono tre operazioni distinte.

## Esempio ed esercizio

- [Esempio 3 — Modulo di iscrizione completo](esempi/README.md#3-modulo-di-iscrizione-completo)
- [Esercizio 4 — Completa il modulo di iscrizione](esercizi/README.md#4-completa-il-modulo-di-iscrizione)

## Riferimenti

- [Manuale PHP: htmlspecialchars](https://www.php.net/manual/it/function.htmlspecialchars.php)
- [Manuale PHP: http_response_code](https://www.php.net/manual/it/function.http-response-code.php)
- [MDN: 400 Bad Request](https://developer.mozilla.org/en-US/docs/Web/HTTP/Status/400)
- [OWASP: Cross Site Scripting Prevention Cheat Sheet](https://cheatsheetseries.owasp.org/cheatsheets/Cross_Site_Scripting_Prevention_Cheat_Sheet.html)
- [WAI: messaggi di errore nei form](https://www.w3.org/WAI/tutorials/forms/notifications/)

---

[Guida precedente](04-validare_formati_numeri_date_e_scelte.md) · [Indice del capitolo](README.md) · [Guida successiva](06-il_form_completo_e_i_casi_limite.md)
