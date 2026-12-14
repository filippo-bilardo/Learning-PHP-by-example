# Esempi di form validation

Dalla radice del repository avvia PHP con la cartella pubblica `www`.

```bash
php -S 127.0.0.1:8000 -t www
```

In Codespaces apri la porta 8000 e usa gli stessi percorsi. Gli esempi
funzionano con il PHP del corso e non richiedono un database. Usa dati fittizi.

## 1. Validare nome ed email

Apri `http://127.0.0.1:8000/06-form-validation/nome-email.php`.
Invia ` Ada ` e `ada@example.test`. Il POST restituisce 200 e mostra `Ada`
senza spazi ai bordi. Prova un nome fatto di spazi e un'email malformata.
Per osservare gli errori PHP anche quando il controllo HTML blocca l'invio,
segui l'[esercizio 1](../esercizi/README.md#1-aggiungi-i-controlli-a-nome-ed-email).

Sorgenti [nome-email.php](../../../www/06-form-validation/nome-email.php)
e [supporto.php](../../../www/06-form-validation/supporto.php).

## 2. Validare una quantità

Apri `http://127.0.0.1:8000/06-form-validation/quantita.php`. `0` e `10`
producono 200. `11`, `-1`, `2.5` e `12mele` producono 400 e lasciano visibile
il valore da correggere. Il campo usa la tastiera numerica sui dispositivi che
la supportano e lascia al server il controllo dell'intervallo.

Sorgenti [quantita.php](../../../www/06-form-validation/quantita.php)
e [supporto.php](../../../www/06-form-validation/supporto.php).

## 3. Modulo di iscrizione completo

Apri `http://127.0.0.1:8000/06-form-validation/`. La prima visita mostra il
modulo. Usa questa scheda per preparare un invio valido.

| Campo | Valore di prova | Regola |
|---|---|---|
| Nome | `Ada Rossi` | Testo obbligatorio. Fra 1 e 80 byte dopo `trim()`. |
| Email | `ada@example.test` | Obbligatoria. Formato accettato da `FILTER_VALIDATE_EMAIL`. |
| Età | `16` | Intero obbligatorio fra 14 e 100. |
| Accompagnatori | `0` | Intero obbligatorio fra 0 e 3. |
| Laboratorio | `php` oppure `reti` | Codice obbligatorio tra le opzioni del server. |
| Note | Lascia vuoto oppure scrivi `Prima iscrizione` | Facoltative. Al massimo 500 byte. |
| Regole | Seleziona la checkbox | Campo obbligatorio con valore `si`. |

Il riepilogo HTTP 200 mostra i valori accettati. Con un campo non valido,
PHP risponde 400 e ripresenta il form con gli errori. Un metodo come PUT
riceve 405 con `Allow: GET, HEAD, POST`. Ogni prova si esaurisce nella risposta.

Sorgenti [index.php](../../../www/06-form-validation/index.php),
[iscrizione.php](../../../www/06-form-validation/iscrizione.php) e
[supporto.php](../../../www/06-form-validation/supporto.php).

## Esempi guidati

Ogni esempio guidato ha una pagina di spiegazione e un sorgente eseguibile in
`www/06-form-validation/esempi/`. L'elenco eseguibile è in
`http://127.0.0.1:8000/06-form-validation/esempi/`. Gli esempi usano le
funzioni `mb_` dell'estensione mbstring quando è disponibile.

| N. | Esempio | Guida | URL |
|---|---|---|---|
| 01 | [Form di registrazione in HTML5](01-form_di_registrazione_in_html5.md) | [02](../02-validazione_dei_dati_in_html5.md) | `/06-form-validation/esempi/01-registrazione-html5.php` |
| 02 | [Validazione della registrazione in PHP](02-validazione_della_registrazione_in_php.md) | [03](../03-acquisire_e_normalizzare_i_dati.md)–[05](../05-errori_risposta_e_output_sicuro.md) | `/06-form-validation/esempi/02-registrazione-php.php` |
| 03 | [Validazione con JavaScript](03-validazione_con_javascript.md) | [07](../07-validazione_lato_client_con_javascript.md) | `/06-form-validation/esempi/03-registrazione-js.php` |

I tre esempi condividono lo stesso modulo di registrazione al gestore di
attività: [registrazione-form.php](../../../www/06-form-validation/esempi/registrazione-form.php)
(template), [registrazione.php](../../../www/06-form-validation/esempi/registrazione.php)
(regole) e [validazione.php](../../../www/06-form-validation/esempi/validazione.php)
(funzioni, copia della libreria dell'[esempio 03 del capitolo 05](../../05-Stringhe_espressioni_regolari_e_funzioni/esempi/03-libreria_di_funzioni_di_validazione.md)).
Confrontandoli si vede che cosa aggiunge ciascun livello di validazione.

Gli esempi su stringhe, espressioni regolari, funzioni e separazione fra PHP
e HTML sono nel [capitolo 05](../../05-Stringhe_espressioni_regolari_e_funzioni/esempi/README.md).

[Torna al capitolo](../README.md) · [Esercizi](../esercizi/README.md)
