# Esempi di form validation

Dalla radice del repository avvia PHP con la cartella pubblica `www`.

```bash
php -S 127.0.0.1:8000 -t www
```

In Codespaces apri la porta 8000 e usa gli stessi percorsi. Gli esempi
funzionano con il PHP del corso e non richiedono un database. Usa dati fittizi.

## 1. Validare nome ed email

Apri `http://127.0.0.1:8000/05-form-validation/nome-email.php`.
Invia ` Ada ` e `ada@example.test`. Il POST restituisce 200 e mostra `Ada`
senza spazi ai bordi. Prova un nome fatto di spazi e un'email malformata.
Per osservare gli errori PHP anche quando il controllo HTML blocca l'invio,
segui l'[esercizio 1](../esercizi/README.md#1-aggiungi-i-controlli-a-nome-ed-email).

Sorgenti [nome-email.php](../../../www/05-form-validation/nome-email.php)
e [supporto.php](../../../www/05-form-validation/supporto.php).

## 2. Validare una quantità

Apri `http://127.0.0.1:8000/05-form-validation/quantita.php`. `0` e `10`
producono 200. `11`, `-1`, `2.5` e `12mele` producono 400 e lasciano visibile
il valore da correggere. Il campo usa la tastiera numerica sui dispositivi che
la supportano e lascia al server il controllo dell'intervallo.

Sorgenti [quantita.php](../../../www/05-form-validation/quantita.php)
e [supporto.php](../../../www/05-form-validation/supporto.php).

## 3. Modulo di iscrizione completo

Apri `http://127.0.0.1:8000/05-form-validation/`. La prima visita mostra il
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

Sorgenti [index.php](../../../www/05-form-validation/index.php),
[iscrizione.php](../../../www/05-form-validation/iscrizione.php) e
[supporto.php](../../../www/05-form-validation/supporto.php).

## Esempi guidati delle guide 01–11

Ogni esempio ha una pagina di spiegazione e un sorgente eseguibile in
`www/05-form-validation/esempi/`. L'elenco eseguibile è in
`http://127.0.0.1:8000/05-form-validation/esempi/`. Gli esempi 01, 02, 05 e 06
usano le funzioni `mb_` dell'estensione mbstring quando è disponibile.

| N. | Esempio | Guida | URL |
|---|---|---|---|
| 01 | [Operazioni sulle stringhe](01-operazioni_sulle_stringhe.md) | [01](../01-le_stringhe_in_php.md) | `/05-form-validation/esempi/01-stringhe.php` |
| 02 | [Libreria di funzioni di validazione](02-libreria_di_funzioni_di_validazione.md) | [02](../02-le_funzioni_in_php.md) | `/05-form-validation/esempi/02-funzioni.php` |
| 03 | [Banco di prova delle regex](03-banco_di_prova_delle_regex.md) | [03](../03-le_espressioni_regolari_in_php.md) | `/05-form-validation/esempi/03-regex.php` |
| 04 | [Form di registrazione in HTML5](04-form_di_registrazione_in_html5.md) | [05](../05-validazione_dei_dati_in_html5.md) | `/05-form-validation/esempi/04-registrazione-html5.php` |
| 05 | [Validazione della registrazione in PHP](05-validazione_della_registrazione_in_php.md) | [06](../06-acquisire_e_normalizzare_i_dati.md)–[08](../08-errori_risposta_e_output_sicuro.md) | `/05-form-validation/esempi/05-registrazione-php.php` |
| 06 | [Validazione con JavaScript](06-validazione_con_javascript.md) | [11](../11-validazione_lato_client_con_javascript.md) | `/05-form-validation/esempi/06-registrazione-js.php` |
| 07 | [Separare PHP e HTML](07-separare_php_e_html.md) | [09](../09-separare_php_e_html.md) | `/05-form-validation/esempi/07-contatti.php` e `07-contatti-mescolato.php` |

Gli esempi 04, 05 e 06 condividono lo stesso modulo di registrazione al
gestore di attività: [registrazione-form.php](../../../www/05-form-validation/esempi/registrazione-form.php)
(template), [registrazione.php](../../../www/05-form-validation/esempi/registrazione.php)
(regole) e [validazione.php](../../../www/05-form-validation/esempi/validazione.php)
(funzioni). Confrontandoli si vede che cosa aggiunge ciascun livello di
validazione.

[Torna al capitolo](../README.md) · [Esercizi](../esercizi/README.md)
