# 02 — Validazione dei dati in HTML5

HTML5 permette di dichiarare i vincoli di un campo direttamente nel markup.
Il browser li controlla prima dell'invio, evidenzia il campo da correggere e
mostra un messaggio. È un aiuto per chi compila, non una protezione: la
[guida 01](01-perche_e_dove_validare.md) ha mostrato che una
richiesta può arrivare al server senza passare dai controlli del browser.

## Scegliere il tipo del campo

L'attributo `type` di `<input>` decide quale controllo applica il browser e
quale tastiera compare sui dispositivi mobili.

| `type` | Controllo del browser | Valore inviato al server |
|---|---|---|
| `text` (predefinito) | Nessuno, salvo gli attributi di vincolo | Il testo digitato |
| `email` | Forma `nome@dominio` (con `multiple`, più indirizzi separati da virgola) | Il testo digitato |
| `url` | Indirizzo assoluto con schema, per esempio `https://` | Il testo digitato |
| `tel` | **Nessun controllo di formato**: cambia solo la tastiera | Il testo digitato |
| `number` | Numero; con `min`, `max`, `step` controlla intervallo e passo | Testo come `"3"` o `"2.5"` |
| `date`, `time`, `month`, `week`, `datetime-local` | Data o ora valida, con `min` e `max` | Formato ISO, per esempio `"2008-05-10"` |
| `password` | Nessuno: nasconde i caratteri | Il testo digitato |
| `checkbox` | Con `required`, deve essere selezionata | `value` se selezionata, **nulla** se non selezionata |
| `radio` | Con `required` su un elemento, uno del gruppo deve essere scelto | `value` del pulsante scelto |
| `range`, `color` | Il valore è sempre nell'intervallo o è un colore | Testo |
| `hidden` | Nessuno: non è un campo da compilare | Il valore scritto nell'HTML |

Qualunque sia il tipo, **PHP riceve stringhe**: `type="number"` non fa arrivare
un intero. Il formato delle date dipende dalla lingua del browser solo nella
visualizzazione; il valore inviato è sempre `AAAA-MM-GG`.

## Attributi di vincolo

| Attributo | Effetto | Si applica a |
|---|---|---|
| `required` | Il campo non può essere vuoto | Quasi tutti gli input, `select`, `textarea` |
| `minlength`, `maxlength` | Lunghezza minima e massima | `text`, `email`, `url`, `tel`, `search`, `password`, `textarea` |
| `min`, `max` | Valore minimo e massimo | `number`, `range` e tipi data/ora |
| `step` | Passo ammesso (`step="any"` accetta tutti i decimali) | `number`, `range` e tipi data/ora |
| `pattern` | Regex che il valore intero deve rispettare | `text`, `email`, `url`, `tel`, `search`, `password` |
| `multiple` | Più valori | `email`, `file`, `select` |
| `novalidate` (su `<form>`) | Disattiva i controlli per tutto il form | `form` |
| `formnovalidate` (su un pulsante) | Disattiva i controlli per quell'invio | `button`, `input type="submit"` |

Alcune precisazioni utili:

- `maxlength` impedisce di digitare oltre il limite; `minlength` viene
  controllato solo se l'utente ha modificato il campo. Entrambi contano le
  unità UTF-16: un'emoji può valere 2.
- `pattern` è **ancorato** automaticamente (deve corrispondere tutto il
  valore), usa la sintassi delle regex JavaScript e non si applica ai campi
  vuoti: per rendere obbligatorio il campo serve anche `required`. Vedi la
  [guida 02 del capitolo 05](../05-Stringhe_espressioni_regolari_e_funzioni/02-le_espressioni_regolari_in_php.md#regex-in-php-in-html-e-in-javascript).
- In un `<select required>` la prima opzione deve avere `value=""`: è il
  segnaposto che conta come «nessuna scelta».
- `<datalist>` suggerisce valori ma non li impone.

## Numeri: `type="number"` oppure `inputmode`?

Un campo numerico si può dichiarare in due modi.

| Scelta | Vantaggi | Limiti | Adatto a |
|---|---|---|---|
| `type="number" min="0" max="10" step="1"` | Frecce di incremento, controllo di intervallo e passo | Accetta notazioni come `1e1`; se il testo non è un numero il valore inviato è `''`; toglie gli zeri iniziali | Quantità, età |
| `inputmode="numeric" pattern="[0-9]+"` | Tastiera numerica sui dispositivi mobili, il valore resta testo | Nessun controllo di intervallo | Codici: CAP, numero civico, cellulare |

Il modulo di iscrizione del capitolo usa la seconda forma per età e
accompagnatori: `pattern` suggerisce che servono cifre, mentre PHP controlla
anche l'intervallo. Un CAP come `00100` va sempre trattato come testo: con
`type="number"` diventerebbe `100`.

## Un esempio completo di campi

```html
<form method="post" action="02-registrazione-php.php">
  <label for="nome">Nome e cognome</label>
  <input id="nome" name="nome" required maxlength="50" autocomplete="name"
         aria-describedby="msg-nome">
  <small id="msg-nome">Lettere, spazi, apostrofi e trattini.</small>

  <label for="username">Username</label>
  <input id="username" name="username" required minlength="3" maxlength="20"
         pattern="[a-z0-9_]{3,20}" autocomplete="username">

  <label for="data_nascita">Data di nascita</label>
  <input id="data_nascita" name="data_nascita" type="date" required
         min="1905-12-13" max="2012-12-12">

  <label for="telefono">Telefono (facoltativo)</label>
  <input id="telefono" name="telefono" type="tel" pattern="\+?[0-9 ]{6,20}"
         autocomplete="tel">

  <label for="ruolo">Ruolo</label>
  <select id="ruolo" name="ruolo" required>
    <option value="">Scegli il ruolo</option>
    <option value="studente">Studente</option>
    <option value="docente">Docente</option>
  </select>

  <label for="password">Password</label>
  <input id="password" name="password" type="password" required minlength="8"
         autocomplete="new-password">

  <label><input name="privacy" type="checkbox" value="si" required>
    Ho letto l'informativa</label>

  <button type="submit">Registrati</button>
</form>
```

Nell'[esempio 01](esempi/01-form_di_registrazione_in_html5.md) i limiti `min` e
`max` della data sono calcolati da PHP a partire dalla data corrente.

## Attributi che aiutano senza validare

- `<label for="...">` collega l'etichetta al campo: il clic sull'etichetta
  attiva il campo e i lettori di schermo la leggono.
- `autocomplete` (`name`, `email`, `bday`, `tel`, `username`,
  `new-password`, `postal-code`…) permette al browser di proporre i dati
  giusti.
- `inputmode="numeric"` mostra la tastiera numerica su un campo di testo,
  utile per un CAP che deve restare una stringa (`"00100"`).
- `placeholder` mostra un esempio dentro il campo, ma sparisce quando si
  scrive: non sostituisce l'etichetta.
- `aria-describedby` collega un campo al testo di aiuto o di errore.

Gli elementi `article`, `section`, `nav` e simili organizzano la pagina ma non
hanno alcun ruolo nella validazione. L'elemento `keygen` è stato rimosso dai
browser.

## Stile dei campi validi e non validi

Il CSS può reagire allo stato di validazione.

```css
input:user-invalid { border: 2px solid #b00020; } /* dopo che l'utente ha interagito */
input:user-valid { border: 2px solid #1b5e20; }
input:required + small::before { content: "Obbligatorio. "; }
```

Esistono anche `:invalid` e `:valid`, ma `:invalid` si applica subito, anche
ai campi obbligatori ancora vuoti, e colora di rosso un form appena aperto.
`:user-invalid` e `:user-valid`, supportate dai browser principali dal 2023, si attivano solo
dopo che l'utente ha modificato il campo o tentato l'invio. Un colore da solo
non basta: affianca sempre un messaggio testuale.

## Che cosa arriva al server

- I campi con `name` vengono inviati come stringhe, anche se vuoti (`''`).
- Una checkbox non selezionata **non** viene inviata.
- Un campo `disabled` non viene inviato; un campo `readonly` sì.
- Un campo senza attributo `name` non viene inviato.

Puoi aggirare i controlli in tre modi: aggiungendo `novalidate` con gli
strumenti per sviluppatori, modificando il `value` di un'opzione, oppure
inviando la richiesta da terminale.

```bash
curl -i -X POST http://127.0.0.1:8000/06-form-validation/esempi/01-registrazione-html5.php \
  --data-urlencode "username=NON VALIDO" --data-urlencode "ruolo=admin"
```

La pagina dell'esempio 01 mostra i dati ricevuti: il server li accetta,
perché non contiene controlli PHP.

> [!TIP]
> **Best practice**
> Scegli il tipo più specifico, aggiungi i vincoli e scrivi accanto al campo
> la regola in parole («Da 3 a 20 caratteri: a-z, 0-9 e _»). Ripeti **ogni**
> vincolo in PHP, possibilmente leggendo gli stessi valori da costanti
> condivise.

> [!NOTE]
> **Tip & Trick**
> Nella console del browser `document.querySelector('#username').validity`
> mostra quale vincolo non è rispettato. Per provare i controlli PHP senza
> modificare il form apri l'esempio con `?novalidate=1`.

> [!WARNING]
> **Errori comuni**
> `type="tel"` non controlla nulla: serve `pattern`. `pattern` senza
> `required` accetta il campo vuoto. Un `<select required>` la cui prima
> opzione ha un valore non vuoto risulta sempre valido.

**Prova tu.** Nell'esempio 01 invia il form vuoto e annota l'ordine dei
messaggi del browser. Poi aggiungi `?novalidate=1` all'URL, invia di nuovo e
osserva che cosa contiene `$_POST`: quali chiavi mancano?

## Esempio ed esercizio

- [Esempio 01 — Form di registrazione in HTML5](esempi/01-form_di_registrazione_in_html5.md)
- [Esercizio guidato 01 — Il form anagrafico in HTML5](esercizi/01-form_anagrafico_in_html5.md)

## Riferimenti

- [MDN: validazione dei form lato client](https://developer.mozilla.org/en-US/docs/Learn_web_development/Extensions/Forms/Form_validation)
- [MDN: tipi di input](https://developer.mozilla.org/en-US/docs/Web/HTML/Element/input#input_types)
- [MDN: attributo autocomplete](https://developer.mozilla.org/en-US/docs/Web/HTML/Attributes/autocomplete)
- [MDN: :user-invalid](https://developer.mozilla.org/en-US/docs/Web/CSS/:user-invalid)

---

[Guida precedente](01-perche_e_dove_validare.md) · [Indice del capitolo](README.md) · [Guida successiva](03-acquisire_e_normalizzare_i_dati.md)
