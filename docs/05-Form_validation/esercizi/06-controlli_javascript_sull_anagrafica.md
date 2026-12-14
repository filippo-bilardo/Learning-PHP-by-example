# Esercizio guidato 06 — Controlli JavaScript sull'anagrafica

Guida di riferimento: [11 — Validazione dei dati lato client con JavaScript](../11-validazione_lato_client_con_javascript.md).
Esempio collegato: [06 — Validazione con JavaScript](../esempi/06-validazione_con_javascript.md).

## Scenario e obiettivo

L'anagrafica dell'[esercizio 05](05-validare_l_anagrafica_in_php.md) è
protetta dai controlli PHP, ma l'utente scopre gli errori solo dopo l'invio.
Aggiungi uno script che segnala gli errori mentre si compila, applica le
regole che HTML non esprime (nickname diverso da nome e cognome, conferma
della password, robustezza della password) e porta in maiuscolo codice
fiscale e provincia. Aggiungi infine un foglio di stile per evidenziare i
campi da correggere.

**Prerequisiti:** guida 11, esercizio 05 completato.

## Ambiente e file

| Voce | Valore |
|---|---|
| File da creare | `www/cap05-esercizi/anagrafica.js` e `www/cap05-esercizi/anagrafica.css` |
| File da modificare | `www/cap05-esercizi/anagrafica.php` (solo l'`<head>`) |
| URL | `http://127.0.0.1:8000/cap05-esercizi/anagrafica.php` |

## Passi guidati

### 1. Collega stile e script

Nell'`<head>` di `anagrafica.php` aggiungi:

```html
<link rel="stylesheet" href="anagrafica.css">
<script src="anagrafica.js" defer></script>
```

Con `defer` lo script viene eseguito dopo la costruzione della pagina, quando
il form esiste già.

### 2. Il foglio di stile

Crea `anagrafica.css`. Il bordo rosso compare con `:user-invalid` (dopo
l'interazione) oppure quando PHP o lo script impostano `aria-invalid`.

```css
label { display: block; font-weight: 600; }
.errore { color: #b00020; font-weight: 600; }
input:user-invalid, [aria-invalid="true"] { border: 2px solid #b00020; }
```

### 3. Lo script, passo per passo

Crea `anagrafica.js` con il codice seguente. Leggilo per blocchi prima di
eseguirlo:

1. `form.noValidate = true` sostituisce i fumetti del browser con i messaggi
   nella pagina; senza JavaScript restano i controlli HTML.
2. `campi` contiene solo gli elementi con un `name` che partecipano alla
   validazione: il pulsante di invio è escluso.
3. `controlliPersonalizzati()` usa `setCustomValidity()` per tre regole.
   Imposta sempre un messaggio, anche vuoto, per togliere l'errore quando il
   valore diventa corretto.
4. `messaggio()` traduce lo stato `validity` in un testo; `mostra()` lo
   scrive nel `<small id="msg-...">` generato dalla funzione PHP `campo()`.
5. Gli ascoltatori di `input`, `focusout` e `submit` decidono **quando**
   mostrare i messaggi.

```js
'use strict';

const form = document.getElementById('anagrafica');
if (form !== null) {
    form.noValidate = true; // i messaggi li mostra lo script
    // Solo i campi con un nome: il pulsante di invio partecipa alla validazione ma non ha messaggi.
    const campi = Array.from(form.elements).filter((el) => el.willValidate && el.name !== '');
    const el = (nome) => form.elements.namedItem(nome);

    // Regole che HTML non esprime.
    function controlliPersonalizzati() {
        const nick = el('nickname').value.toLowerCase();
        const vietati = [el('nome').value, el('cognome').value, el('nome').value + el('cognome').value]
            .map((t) => t.toLowerCase().replaceAll(' ', ''));
        el('nickname').setCustomValidity(
            nick !== '' && vietati.includes(nick) ? 'Il nickname deve essere diverso da nome e cognome.' : '');
        el('conferma').setCustomValidity(
            el('conferma').value !== el('password').value ? 'Le due password non coincidono.' : '');
        const p = el('password').value;
        const robusta = Array.from(p).length >= 8 && /\p{Lu}/u.test(p) && /\p{Ll}/u.test(p)
            && /\d/.test(p) && /[^\p{L}\d]/u.test(p);
        el('password').setCustomValidity(
            p !== '' && !robusta ? 'Almeno 8 caratteri con maiuscola, minuscola, cifra e simbolo.' : '');
    }

    function messaggio(campo) {
        const s = campo.validity;
        if (s.valid) return '';
        if (s.valueMissing) return 'Il campo è obbligatorio.';
        if (s.customError) return campo.validationMessage;
        if (s.typeMismatch || s.patternMismatch || s.badInput) return 'Il formato non è valido.';
        if (s.tooShort) return `Usa almeno ${campo.minLength} caratteri.`;
        if (s.rangeOverflow) return 'La data non può essere nel futuro.';
        return campo.validationMessage;
    }

    function mostra(campo) {
        const testo = messaggio(campo);
        document.getElementById('msg-' + campo.name).textContent = testo;
        if (testo) campo.setAttribute('aria-invalid', 'true');
        else campo.removeAttribute('aria-invalid');
    }

    // Codice fiscale e provincia in maiuscolo mentre si scrive.
    for (const nome of ['codice_fiscale', 'provincia']) {
        el(nome).addEventListener('input', () => { el(nome).value = el(nome).value.toUpperCase(); });
    }

    form.addEventListener('input', (e) => {
        controlliPersonalizzati();
        if (e.target.getAttribute('aria-invalid') === 'true') mostra(e.target);
    });
    form.addEventListener('focusout', (e) => {
        if (campi.includes(e.target) && e.target.value !== '') mostra(e.target);
    });
    form.addEventListener('submit', (e) => {
        controlliPersonalizzati();
        campi.forEach(mostra);
        if (!form.checkValidity()) {
            e.preventDefault();
            campi.find((c) => !c.validity.valid)?.focus();
        }
    });
}
```

Confronta le regole con `validaAnagrafica()`: il nickname viene confrontato
con nome, cognome e nome+cognome senza spazi, come in `nicknameDiverso()`.
Se cambi una regola, va cambiata in entrambi i file.

## Casi di prova

| Azione | Risultato atteso |
|---|---|
| «Invia» con il form vuoto | Nessuna richiesta; «Il campo è obbligatorio.» sotto i campi obbligatori; cursore sul nome |
| Nome `Anna`, cognome `Rossi`, nickname `annarossi`, uscita dal campo | «Il nickname deve essere diverso da nome e cognome.» |
| Nickname `a!` | «Il formato non è valido.» |
| Codice fiscale digitato in minuscolo | Il testo diventa maiuscolo mentre si scrive |
| Password `segreta` | «Almeno 8 caratteri con maiuscola, minuscola, cifra e simbolo.» |
| Password `Segreta1!`, conferma `Segreta1?` | «Le due password non coincidono.»; correggendo la conferma il messaggio sparisce |
| Tutti i dati validi | Il form viene inviato; PHP risponde 200 con il riepilogo |
| JavaScript disattivato, password e conferma diverse, altri dati validi | Il browser invia; PHP risponde 400 con l'errore sulla conferma |
| Richiesta da terminale: `curl -s -o /dev/null -w "%{http_code}" -d "nome[]=x" http://127.0.0.1:8000/cap05-esercizi/anagrafica.php` | `400`: lo script non interviene, il server sì |

Per disattivare JavaScript usa gli strumenti per sviluppatori del browser
(comando «Disable JavaScript») e ricarica la pagina.

## Consegna e criteri di completamento

- `anagrafica.js`, `anagrafica.css` e l'`<head>` aggiornato.
- La tabella dei casi di prova con i risultati osservati, compresa la prova
  con JavaScript disattivato.
- Una breve spiegazione: quale controllo resta attivo quando JavaScript non
  c'è, e perché la regola del nickname è scritta due volte.

## Per andare oltre

1. Sotto la password mostra una lista di requisiti che si colora mentre si
   scrive, come nell'[esempio 06](../esempi/06-validazione_con_javascript.md).
2. Mostra il messaggio accanto al campo anche per gli errori restituiti dal
   server e fai sparire il riepilogo in cima quando tutti i campi sono
   corretti.
3. Aggiungi un contatore «caratteri rimasti» sotto il campo `via`, letto da
   `maxLength`.

---

[Esercizio precedente](05-validare_l_anagrafica_in_php.md) · [Esercizi del capitolo](README.md)
