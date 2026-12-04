# Esempi di accesso a pagina riservata

Dalla radice del repository avvia il server PHP di sviluppo.

```bash
php -S 127.0.0.1:8000 -t www
```

In Codespaces usa l'indirizzo della porta 8000 già inoltrata e conserva i
percorsi sotto indicati. Per le prove di login usa `ada` e `Lab-Ada-04`.
La cartella del laboratorio contiene tre esempi che puoi provare in sequenza.

## 1. Osservare i dati del form

Apri `http://127.0.0.1:8000/04-accesso-a-pagina-riservata/ispeziona/form.html`.
Usa uno username e una password inventati. Il `POST` a `ispeziona/ricevi.php`
restituisce 200, mostra lo username come testo e indica se il campo password
è presente. Aprire `ispeziona/ricevi.php` direttamente con GET restituisce 405.

Sorgenti [form.html](../../../www/04-accesso-a-pagina-riservata/ispeziona/form.html)
e [ricevi.php](../../../www/04-accesso-a-pagina-riservata/ispeziona/ricevi.php).

## 2. Login nella stessa pagina

Apri `http://127.0.0.1:8000/04-accesso-a-pagina-riservata/`. Il GET mostra
il form. Il `POST` diretto a `index.php` con `username=ada` e
`password=Lab-Ada-04` restituisce 200 e include `scheda del laboratorio A`.
Una password errata produce 403 e ripresenta il form. Un POST senza campi
produce 400.

Sorgenti [index.php](../../../www/04-accesso-a-pagina-riservata/index.php)
e [accesso.php](../../../www/04-accesso-a-pagina-riservata/accesso.php).

## 3. Form e verifica in due pagine

Apri `http://127.0.0.1:8000/04-accesso-a-pagina-riservata/separato/form.html`.
L'invio POST arriva a `separato/verifica.php`. I campi e gli esiti 200, 400 e
403 sono gli stessi della versione precedente. Un GET diretto a `verifica.php`
produce 405. Il link **Torna al form** apre di nuovo `form.html`.

Sorgenti [form.html](../../../www/04-accesso-a-pagina-riservata/separato/form.html),
[verifica.php](../../../www/04-accesso-a-pagina-riservata/separato/verifica.php)
e [accesso.php](../../../www/04-accesso-a-pagina-riservata/accesso.php).

[Torna al capitolo](../../04-Accesso_a_pagina_riservata.md) · [Esercizi](../esercizi/README.md)
