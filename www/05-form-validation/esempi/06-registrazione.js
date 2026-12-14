'use strict';

/*
 * Esempio 06 — Validazione lato client con la Constraint Validation API.
 * Lo script migliora l'esperienza d'uso: segnala gli errori subito e con
 * messaggi in italiano. Non sostituisce la validazione PHP, perché chi
 * invia la richiesta può disattivare JavaScript o costruirla senza il form.
 */

const form = document.getElementById('registrazione');
if (form !== null) {
    attivaValidazione(form);
}

function attivaValidazione(form) {
    // Con JavaScript attivo mostriamo noi i messaggi al posto dei fumetti
    // del browser. Senza JavaScript questa riga non viene eseguita e
    // restano i controlli HTML.
    form.noValidate = true;

    // Solo i campi con un nome: il pulsante partecipa alla validazione ma non ha messaggi.
    const campi = Array.from(form.elements).filter((el) => el.willValidate && el.name !== '');
    const nome = form.elements.namedItem('nome');
    const username = form.elements.namedItem('username');
    const password = form.elements.namedItem('password');
    const conferma = form.elements.namedItem('conferma');

    // Lista dei requisiti della password, spostata sotto il campo.
    const requisiti = document.getElementById('requisiti-password');
    const regole = {
        lunghezza: (v) => Array.from(v).length >= password.minLength,
        maiuscola: (v) => /\p{Lu}/u.test(v),
        minuscola: (v) => /\p{Ll}/u.test(v),
        cifra: (v) => /\d/.test(v),
        simbolo: (v) => /[^\p{L}\d]/u.test(v),
    };
    if (requisiti !== null) {
        password.closest('p').append(requisiti);
        requisiti.hidden = false;
    }

    // Regole che HTML non sa esprimere: si registrano con setCustomValidity.
    function controlliPersonalizzati() {
        let mancanti = 0;
        for (const voce of requisiti?.querySelectorAll('li') ?? []) {
            const rispettata = regole[voce.dataset.regola](password.value);
            voce.className = rispettata ? 'ok' : 'ko';
            if (!rispettata) {
                mancanti++;
            }
        }
        password.setCustomValidity(
            password.value !== '' && mancanti > 0 ? 'La password non rispetta tutti i requisiti.' : '');

        conferma.setCustomValidity(
            conferma.value !== '' && conferma.value !== password.value ? 'Le due password non coincidono.' : '');

        const nomeCompatto = nome.value.trim().toLowerCase().replaceAll(' ', '');
        username.setCustomValidity(
            username.value !== '' && username.value === nomeCompatto ? 'Scegli uno username diverso dal nome.' : '');
    }

    // Traduce lo stato ValidityState del campo in un messaggio comprensibile.
    function messaggioPer(campo) {
        const stato = campo.validity;
        if (stato.valid) {
            return '';
        }
        if (stato.valueMissing) {
            return campo.type === 'checkbox' ? 'Seleziona la casella per continuare.' : 'Il campo è obbligatorio.';
        }
        if (stato.customError) {
            return campo.validationMessage;
        }
        if (stato.typeMismatch) {
            return 'Il formato non è valido. ' + aiutoDi(campo);
        }
        if (stato.patternMismatch) {
            return 'Il valore non rispetta il formato richiesto. ' + aiutoDi(campo);
        }
        if (stato.tooShort) {
            return `Usa almeno ${campo.minLength} caratteri (ora sono ${campo.value.length}).`;
        }
        if (stato.rangeUnderflow || stato.rangeOverflow) {
            return aiutoDi(campo) || 'Valore fuori dall’intervallo consentito.';
        }
        return campo.validationMessage;
    }

    function aiutoDi(campo) {
        return document.getElementById('msg-' + campo.name)?.dataset.aiuto ?? '';
    }

    // Mostra l'errore nel <small> collegato al campo, oppure il suggerimento.
    function mostra(campo) {
        const box = document.getElementById('msg-' + campo.name);
        if (box === null) {
            return;
        }
        const testo = messaggioPer(campo);
        if (testo !== '') {
            box.textContent = testo;
            box.className = 'errore';
            campo.setAttribute('aria-invalid', 'true');
        } else {
            box.textContent = box.dataset.aiuto ?? '';
            box.className = 'aiuto';
            campo.removeAttribute('aria-invalid');
        }
    }

    // Mentre si scrive: aggiorna le regole personalizzate e, se il campo
    // era già segnalato, toglie l'errore appena viene corretto.
    form.addEventListener('input', (evento) => {
        controlliPersonalizzati();
        if (evento.target.getAttribute('aria-invalid') === 'true') {
            mostra(evento.target);
        }
        if (evento.target === password && conferma.value !== '') {
            mostra(conferma);
        }
    });

    // Quando si lascia un campo: lo si controlla, senza disturbare prima.
    form.addEventListener('focusout', (evento) => {
        if (campi.includes(evento.target) && evento.target.value !== '') {
            mostra(evento.target);
        }
    });

    // All'invio: controlla tutto; se qualcosa non va, blocca e porta il
    // cursore sul primo campo da correggere.
    form.addEventListener('submit', (evento) => {
        controlliPersonalizzati();
        campi.forEach(mostra);
        if (!form.checkValidity()) {
            evento.preventDefault();
            campi.find((campo) => !campo.validity.valid)?.focus();
        }
    });

    controlliPersonalizzati();
}
