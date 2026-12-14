# 07 — Validazione dei dati lato client con JavaScript

Gli attributi HTML coprono i vincoli più comuni, ma non sanno esprimere
regole come «la conferma deve coincidere con la password» e mostrano i
messaggi in fumetti che spariscono dopo pochi secondi. JavaScript permette di
controllare i campi mentre l'utente scrive, con messaggi chiari nella pagina.

Resta valido il principio delle guide precedenti: la validazione nel browser
**migliora l'esperienza d'uso**, quella in PHP **protegge l'applicazione**.
Lo script deve essere un miglioramento progressivo: senza JavaScript il form
funziona con i controlli HTML e PHP.

## La Constraint Validation API

Il browser espone lo stato dei vincoli HTML a JavaScript. Non serve
riscrivere i controlli: basta leggerli.

| Proprietà o metodo | Significato |
|---|---|
| `campo.willValidate` | `true` se il campo partecipa alla validazione |
| `campo.validity` | Oggetto `ValidityState` con un booleano per ogni vincolo |
| `campo.validationMessage` | Messaggio del browser, nella sua lingua |
| `campo.checkValidity()` | `true` se valido; altrimenti genera l'evento `invalid` |
| `campo.reportValidity()` | Come `checkValidity()`, ma mostra anche il fumetto |
| `campo.setCustomValidity(msg)` | Imposta un errore personalizzato; con `''` lo toglie |
| `form.checkValidity()` | `true` se tutti i campi del form sono validi |
| `form.noValidate = true` | Disattiva i fumetti del browser: i messaggi li mostra lo script |

Le proprietà di `ValidityState` dicono **quale** vincolo non è rispettato:

| Proprietà | Vincolo |
|---|---|
| `valueMissing` | `required` con campo vuoto |
| `typeMismatch` | Formato di `email` o `url` |
| `patternMismatch` | `pattern` |
| `tooShort`, `tooLong` | `minlength`, `maxlength` |
| `rangeUnderflow`, `rangeOverflow`, `stepMismatch` | `min`, `max`, `step` |
| `badInput` | Il browser non riesce a interpretare il valore (per esempio lettere in un `number`) |
| `customError` | Errore impostato con `setCustomValidity()` |
| `valid` | Nessun vincolo violato |

```js
const email = document.getElementById('email');
email.value = 'ada@';
console.log(email.validity.typeMismatch); // true
console.log(email.checkValidity());       // false
```

## Gli eventi da usare

| Evento | Quando | Uso tipico |
|---|---|---|
| `input` | A ogni modifica del valore | Aggiornare un indicatore, togliere un errore appena corretto |
| `change` | Quando il valore è confermato (select, checkbox, uscita dal campo) | Controlli su scelte |
| `focusout` (o `blur`) | Quando il campo perde il focus | Mostrare l'errore dopo che l'utente ha finito di scrivere |
| `submit` | All'invio del form | Controllo finale; `preventDefault()` blocca l'invio |

Non mostrare un errore mentre l'utente sta ancora scrivendo il primo
carattere: segnala al `focusout` e all'invio, poi togli il messaggio con
`input` appena il valore diventa valido.

## Messaggi nella pagina

Il form dell'esempio ha, sotto ogni campo, un elemento `<small id="msg-nome">`
collegato con `aria-describedby`. Lo script traduce lo stato di validità in un
messaggio e lo scrive lì.

```js
function messaggioPer(campo) {
    const stato = campo.validity;
    if (stato.valid) return '';
    if (stato.valueMissing) return 'Il campo è obbligatorio.';
    if (stato.customError) return campo.validationMessage;
    if (stato.typeMismatch) return 'Il formato non è valido.';
    if (stato.patternMismatch) return 'Il valore non rispetta il formato richiesto.';
    if (stato.tooShort) return `Usa almeno ${campo.minLength} caratteri.`;
    return campo.validationMessage;
}

function mostra(campo) {
    const box = document.getElementById('msg-' + campo.name);
    const testo = messaggioPer(campo);
    box.textContent = testo || box.dataset.aiuto; // errore oppure suggerimento
    box.className = testo ? 'errore' : 'aiuto';
    if (testo) campo.setAttribute('aria-invalid', 'true');
    else campo.removeAttribute('aria-invalid');
}
```

Usa `textContent` e non `innerHTML`: il messaggio può contenere testo
inserito dall'utente e `innerHTML` lo interpreterebbe come HTML.

## Regole personalizzate con setCustomValidity

```js
const password = form.elements.namedItem('password');
const conferma = form.elements.namedItem('conferma');

function controllaConferma() {
    conferma.setCustomValidity(
        conferma.value !== password.value ? 'Le due password non coincidono.' : ''
    );
}
password.addEventListener('input', controllaConferma);
conferma.addEventListener('input', controllaConferma);
```

Un campo con un errore personalizzato resta non valido finché non si chiama
`setCustomValidity('')`. Per questo la funzione imposta **sempre** il
messaggio, anche quando il valore è corretto.

## Il controllo all'invio

```js
form.noValidate = true; // eseguito solo se JavaScript è attivo

form.addEventListener('submit', (evento) => {
    controllaConferma();
    const campi = Array.from(form.elements).filter((el) => el.willValidate);
    campi.forEach(mostra);
    if (!form.checkValidity()) {
        evento.preventDefault();                                // blocca l'invio
        campi.find((c) => !c.validity.valid)?.focus();          // primo campo da correggere
    }
});
```

Ascolta l'evento `submit` del form, non il `click` sul pulsante: il form si
può inviare anche premendo Invio in un campo.

## Regex in JavaScript

In JavaScript una regex si scrive tra `/`, senza apici: `/^\d{5}$/`. Con il
flag `u` sono disponibili le classi Unicode come in PHP: `/\p{Lu}/u.test('À')`
restituisce `true`. A differenza di PHP, in JavaScript `$` non accetta un
`\n` finale (senza il flag `m`). Per contare i caratteri di una stringa con
emoji usa `Array.from(testo).length`, perché `testo.length` conta le unità
UTF-16.

## Coerenza fra client e server

Lo script e PHP devono applicare le **stesse** regole. Nell'esempio i limiti
arrivano dal server attraverso gli attributi (`minlength`, `pattern`,
`data-aiuto`), e lo script li legge invece di ripeterli: `password.minLength`
vale il valore scritto da PHP con la costante `PASSWORD_MINIMA`.

> [!TIP]
> **Best practice**
> Parti dai vincoli HTML, leggili con la Constraint Validation API e aggiungi
> con `setCustomValidity()` solo le regole che HTML non esprime. Ogni
> regola aggiunta in JavaScript va scritta anche in PHP.

> [!NOTE]
> **Tip & Trick**
> Negli strumenti per sviluppatori disattiva JavaScript (impostazioni, voce
> «Disable JavaScript») e ricarica la pagina: il form deve funzionare con i
> soli controlli HTML e PHP. Con `$0.validity` nella console ispezioni il
> campo selezionato nel pannello Elementi.

> [!WARNING]
> **Errori comuni**
> Dimenticare `setCustomValidity('')` lascia il campo bloccato come non
> valido anche dopo la correzione. Chiamare `preventDefault()` su ogni
> invio impedisce di inviare il form. Affidarsi solo a JavaScript lascia il
> server senza controlli: una richiesta curl li salta tutti.

**Prova tu.** Nell'[esempio 03](esempi/03-validazione_con_javascript.md) scrivi
una password, poi una conferma diversa. Osserva quando compare il messaggio
e quando scompare. Poi disattiva JavaScript e ripeti: chi segnala l'errore?

## Esempio ed esercizio

- [Esempio 03 — Validazione con JavaScript](esempi/03-validazione_con_javascript.md)
- [Esercizio guidato 03 — Controlli JavaScript sull'anagrafica](esercizi/03-controlli_javascript_sull_anagrafica.md)

## Riferimenti

- [MDN: Constraint Validation API](https://developer.mozilla.org/en-US/docs/Web/HTML/Constraint_validation)
- [MDN: ValidityState](https://developer.mozilla.org/en-US/docs/Web/API/ValidityState)
- [MDN: setCustomValidity](https://developer.mozilla.org/en-US/docs/Web/API/HTMLInputElement/setCustomValidity)
- [MDN: validazione dei form lato client](https://developer.mozilla.org/en-US/docs/Learn_web_development/Extensions/Forms/Form_validation)

---

[Guida precedente](06-il_form_completo_e_i_casi_limite.md) · [Indice del capitolo](README.md) · [Capitolo successivo — Gestione delle sessioni](../07-Gestione_delle_sessioni_nelle_applicazioni_web/README.md)
