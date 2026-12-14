# Esempio 06 — Validazione con JavaScript

Guida di riferimento: [11 — Validazione dei dati lato client con JavaScript](../11-validazione_lato_client_con_javascript.md).

## Obiettivo

Aggiungere al modulo dell'esempio 05 controlli JavaScript basati sulla
Constraint Validation API: messaggi in italiano nella pagina, regole che
HTML non esprime e un indicatore dei requisiti della password. La
validazione PHP resta identica.

## File e avvio

| File | Ruolo |
|---|---|
| [06-registrazione-js.php](../../../www/05-form-validation/esempi/06-registrazione-js.php) | Pagina: come l'esempio 05, più lo script e la lista dei requisiti |
| [06-registrazione.js](../../../www/05-form-validation/esempi/06-registrazione.js) | Validazione lato client |
| [registrazione-form.php](../../../www/05-form-validation/esempi/registrazione-form.php) | Template comune: `data-aiuto` conserva il suggerimento di ogni campo |
| [stile.css](../../../www/05-form-validation/esempi/stile.css) | Stile di `.errore`, `.aiuto`, `.ok`, `.ko` e `[aria-invalid]` |

`GET http://127.0.0.1:8000/05-form-validation/esempi/06-registrazione-js.php` → 200.
Lo script è caricato con `defer`, quindi viene eseguito quando il form è già
nel DOM.

## Come funziona lo script

1. **Disattiva i fumetti del browser** con `form.noValidate = true`. Se
   JavaScript non è attivo questa riga non viene eseguita e restano i
   controlli HTML.
2. **Regole personalizzate** in `controlliPersonalizzati()`, con
   `setCustomValidity()`:
   - la conferma deve coincidere con la password;
   - lo username non deve coincidere con il nome senza spazi;
   - la password deve rispettare cinque requisiti, mostrati in una lista che
     si colora mentre si scrive.
3. **Messaggi**: `messaggioPer(campo)` legge `campo.validity` e sceglie un
   testo; `mostra(campo)` lo scrive nel `<small>` collegato e imposta
   `aria-invalid`.
4. **Eventi**:
   - `focusout` mostra l'errore quando si lascia un campo compilato;
   - `input` aggiorna le regole e toglie l'errore appena il campo diventa valido;
   - `submit` controlla tutto, blocca l'invio con `preventDefault()` e porta
     il cursore sul primo campo da correggere.

```js
form.addEventListener('submit', (evento) => {
    controlliPersonalizzati();
    campi.forEach(mostra);
    if (!form.checkValidity()) {
        evento.preventDefault();
        campi.find((campo) => !campo.validity.valid)?.focus();
    }
});
```

La lunghezza minima della password non è scritta nello script: viene letta
da `password.minLength`, cioè dall'attributo generato da PHP con la costante
`PASSWORD_MINIMA`.

## Risultati attesi

| Azione | Risultato |
|---|---|
| Clic su «Registrati» con il form vuoto | Nessuna richiesta; «Il campo è obbligatorio.» sotto ogni campo richiesto; cursore sul nome |
| Nome `Ada Rossi`, username `adarossi`, uscita dal campo | «Scegli uno username diverso dal nome.» |
| Email `ada@`, uscita dal campo | «Il formato non è valido. Per esempio nome@example.test.» |
| Password `abc` | Requisiti: lunghezza ✗, maiuscola ✗, minuscola ✓, cifra ✗, simbolo ✗ |
| Conferma diversa dalla password | «Le due password non coincidono.» |
| Tutti i campi validi | Il form viene inviato; il server risponde 200 con il riepilogo |
| JavaScript disattivato, form vuoto | Il browser mostra i suoi fumetti (controlli HTML) |
| JavaScript disattivato, password diverse dalla conferma | Il server risponde 400 con l'errore sulla conferma |

---

[Esempio precedente](05-validazione_della_registrazione_in_php.md) · [Esempi del capitolo](README.md)
