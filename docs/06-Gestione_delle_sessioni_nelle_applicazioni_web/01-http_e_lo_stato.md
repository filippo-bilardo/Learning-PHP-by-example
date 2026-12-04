# 01 — HTTP e il problema dello stato

Ada apre il form, lo invia e segue un link al profilo. Il server riceve tre richieste distinte. Nella terza giungono metodo, URL e intestazioni della richiesta corrente. I valori del precedente `$_POST` erano disponibili durante l'elaborazione del login e hanno terminato il loro ciclo con la risposta.

## Seguire una variabile durante due richieste

Esegui questo file PHP e ricaricalo due volte.

```php
<?php
$visite = 0;
$visite++;
echo $visite;
```

Ottieni `1` a ogni apertura perché PHP esegue nuovamente entrambe le assegnazioni. Anche una variabile dichiarata `static` dentro una funzione mantiene il valore tra chiamate della stessa esecuzione. Per riconoscere le visite in esecuzioni diverse serve un dato che sopravviva alla risposta.

| Richiesta | Dato che arriva | Dato che deve sopravvivere |
|---|---|---|
| `GET index.php` | URL del form | Identificativo della visita, se si apre una sessione |
| `POST index.php` | Campi del form e cookie | Identità verificata e orario di accesso |
| `GET profilo.php` | URL e cookie | Identità da rileggere per scegliere il profilo |

Due browser possono richiedere lo stesso URL e ricevere contenuti diversi. Nel pannello **Network** confronta le richieste a `profilo.php` prima e dopo l'accesso. Il metodo e il percorso sono identici. Il cookie collega ciascuna richiesta ai dati che il server ha conservato. Una connessione HTTP riutilizzata può servire più richieste e l'applicazione deve comunque verificare lo stato a ogni accesso al profilo.

---

[Indice del capitolo](README.md) · [Guida successiva](02-forme_di_persistenza.md)
