# Esercizi di form validation

Avvia il server del corso come indicato negli [esempi](../esempi/README.md).
Per lavorare sugli esercizi, copia i file da `www/05-form-validation/` a
`www/cap05-esercizi/`, nella tua copia del repository. Apri
`http://127.0.0.1:8000/cap05-esercizi/` per verificare i risultati.

## 1. Aggiungi i controlli a nome ed email

1. Apri `nome-email.php` nella copia e individua il form e il blocco PHP
   che elabora POST. Confronta gli attributi HTML con i due controlli PHP.
2. Aggiungi un limite di 40 byte al nome: dopo il controllo sul vuoto, misura
   il testo con `strlen()`. Registra il messaggio in `$errori['nome']` quando
   la lunghezza supera 40.
3. Invia ` Ada ` e `ada@example.test`. Verifica il riepilogo e poi ripeti con
   un nome che supera 40 byte.
4. Aggiungi temporaneamente `novalidate` a `<form>` nella tua copia.
   Invia nome vuoto ed email malformata e verifica i due messaggi del server.
5. Togli temporaneamente `name` al campo nome e verifica il caso di chiave
   mancante. Ripristina `name` e rimuovi `novalidate` al termine.

**Verifica.** Dati validi con 200 e conferma. Nome mancante, vuoto, composto
solo da spazi o troppo lungo con 400. Email non valida segnalata vicino al campo.

## 2. Accetta anche lo zero

1. In `quantita.php` individua `FILTER_VALIDATE_INT` e i limiti `min_range`
   e `max_range`. Prima di eseguire, prevedi i risultati con `0` e `11`.
2. Invia `0`, `10`, `11`, `12mele` e `3.5` e annota quali valori vengono accettati.
3. Cambia temporaneamente la condizione `$quantita === false` in
   `!$quantita`. Annota il codice HTTP che ottieni inviando `0` e ripristina
   il confronto stretto. Il corpo e lo stato HTTP possono diventare incoerenti
   se cambi un solo controllo.
4. Cambia il nome del campo in `quantita[]` nella copia, invia e verifica il
   400. Ripristina `name="quantita"`.

**Verifica.** `0` e `10` producono 200. Testo non numerico, numeri fuori
intervallo, decimali e array producono 400.

## 3. Controlla una scelta e una checkbox

1. In `iscrizione.php` aggiungi `robotica` con etichetta `Robotica` alla
   mappa `LABORATORI`. Ricarica `index.php` e verifica che l'opzione compaia
   nel select.
2. Compila dati validi, scegli Robotica e spunta la checkbox. Verifica che il
   riepilogo mostri l'etichetta `Robotica`.
3. Nella copia invia un codice sconosciuto. Puoi cambiare il `value` di
   un'opzione con gli strumenti del browser prima dell'invio. Il server
   deve mostrare l'errore sul laboratorio.
4. Con `novalidate` prova la checkbox non selezionata. Ripeti con il valore
   `no` mentre è selezionata. Ripristina il form al termine.

**Verifica.** Il codice ammesso produce 200. Codice sconosciuto, checkbox
omessa o modificata producono 400 con i messaggi associati ai campi corretti.

## 4. Completa il modulo di iscrizione

1. Usa le [regole del laboratorio](../esempi/README.md#3-modulo-di-iscrizione-completo)
   e prova un invio valido con età `14` e zero accompagnatori. Ripeti al limite
   superiore con età `100` e tre accompagnatori.
2. Prepara un invio con nome valido, email errata ed età `13`. Usa
   `novalidate` oppure la richiesta POST descritta sotto. Controlla i due
   messaggi e il nome che rimane nel campo.
3. Aggiungi due campi HTML, `telefono` facoltativo e `conferma_email`
   obbligatorio. Mantieni i valori utili dopo un errore.
4. In PHP tratta il telefono assente o vuoto come facoltativo. Se presente e
   non vuoto, accetta da 8 a 15 cifre. Rifiuta tipi diversi da stringa.
   Per la conferma verifica che il testo, dopo `trim()`, coincida con
   l'email valida. Associa ogni messaggio alla chiave del suo campo.
5. Mostra nel riepilogo il telefono quando fornito. Verifica che un errore
   in uno dei nuovi campi impedisca il riepilogo, anche se gli altri sono validi.

**Verifica.** Prova telefono assente, valido e malformato. Invia poi due email
diverse, una conferma mancante e due email uguali. Consegna i sorgenti e una
tabella che riporti per ogni prova codice HTTP, errori visualizzati e presenza
del riepilogo.

### Una richiesta di prova da terminale

Esegui verso il solo laboratorio locale. La prima richiesta usa tutti i dati
validi, la seconda lascia la checkbox non selezionata e cambia il tipo del nome.

```bash
curl -i --data 'nome=Ada&email=ada%40example.test&eta=16&accompagnatori=0&laboratorio=php&regole=si' http://127.0.0.1:8000/05-form-validation/index.php
curl -i --data 'nome%5B%5D=Ada&email=ada%40example.test&eta=16&accompagnatori=0&laboratorio=php' http://127.0.0.1:8000/05-form-validation/index.php
```

In PowerShell usa `curl.exe` se `curl` è un alias. Attendi, rispettivamente,
200 con riepilogo e 400 con errori su nome e regole.

## Esercizi autonomi

| Livello | Consegna | Verifiche minime |
|---|---|---|
| Base | In `quantita.php` limita il valore fra 0 e 5. Aggiorna etichetta e messaggio. | `0` e `5` accettati, `6`, `''` e un array rifiutati. |
| Intermedio | Rendi le note obbligatorie soltanto quando è scelto `reti`. Lascia valido l'invio senza note per `php`. | Note assenti e note con soli spazi rifiutate per `reti`. Note vuote ammesse per `php`. Note come array rifiutate in entrambi i casi. |
| Avanzato | Aggiungi un riepilogo degli errori sopra il form, con un link per tornare a ogni campo da correggere. | Due errori simultanei, collegamenti ai campi corretti e nessun riepilogo dei dati validi nel POST errato. |

Confronta il tuo lavoro con le [soluzioni commentate](../soluzioni/README.md).

## Esercizi guidati delle guide 01–11

Questi esercizi costruiscono passo per passo la **gestione dell'anagrafica
utenti** in `www/cap05-esercizi/`: prima gli strumenti (stringhe, funzioni,
regex), poi il form con i tre livelli di validazione. Svolgili in ordine.

| N. | Esercizio | Guida | File prodotti |
|---|---|---|---|
| 01 | [La scheda del nome](01-la_scheda_del_nome.md) | [01](../01-le_stringhe_in_php.md) | `scheda-nome.php` |
| 02 | [Scrivere e provare i validatori](02-scrivere_e_provare_i_validatori.md) | [02](../02-le_funzioni_in_php.md) | `validatori.php`, `test-validatori.php` |
| 03 | [Regex per i dati anagrafici](03-regex_per_i_dati_anagrafici.md) | [03](../03-le_espressioni_regolari_in_php.md) | `validatori.php` ampliato |
| 04 | [Il form anagrafico in HTML5](04-form_anagrafico_in_html5.md) | [05](../05-validazione_dei_dati_in_html5.md) | `anagrafica.php` |
| 05 | [Validare l'anagrafica in PHP](05-validare_l_anagrafica_in_php.md) | [06](../06-acquisire_e_normalizzare_i_dati.md)–[08](../08-errori_risposta_e_output_sicuro.md) | `anagrafica.php` con validazione |
| 06 | [Controlli JavaScript sull'anagrafica](06-controlli_javascript_sull_anagrafica.md) | [11](../11-validazione_lato_client_con_javascript.md) | `anagrafica.js`, `anagrafica.css` |
| 07 | [Riorganizzare una pagina mescolata](07-riorganizzare_una_pagina_mescolata.md) | [09](../09-separare_php_e_html.md) | `newsletter/` con controllore, logica e viste |

[Torna al capitolo](../README.md)
