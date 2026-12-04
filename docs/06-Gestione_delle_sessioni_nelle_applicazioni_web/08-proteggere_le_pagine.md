# 08 — Proteggere le pagine riservate

L'autenticazione stabilisce chi è l'utente. L'autorizzazione decide se può accedere a una pagina o risorsa. Essere autenticati può bastare per aprire un'area comune. Per vedere una specifica attività occorre anche appartenere al gruppo cui è assegnata.

```php
<?php
// In un file nella cartella del laboratorio 06.
require __DIR__ . '/sessione.php';
avviaSessione('CORSOSESS06');
$utente = richiediUtente();
?>
<h1>Benvenuto, <?= e($utente['username']) ?></h1>
```

## Perché controllare ogni ingresso

Un link nascosto scompare dal menu, ma la stessa pagina può essere aperta con un segnalibro. Inizia ogni pagina protetta con la stessa funzione di controllo. Nel laboratorio `richiediUtente()` verifica la presenza del record e la sua durata. Se deve negare l'accesso, usa `Location` e termina la richiesta con `exit`. L'interruzione è necessaria perché `header()` ordina al client di navigare, ma PHP continuerebbe a eseguire le istruzioni successive.

| Condizione | Risposta del laboratorio |
|---|---|
| Visita anonima a un URL protetto | `302` verso il login |
| Invio riuscito del form di accesso | `303` verso l'area riservata |
| Visita autenticata e autorizzata | `200` con contenuto riservato |

Nel capitolo 07 il database fornisce anche lo stato attivo dell'account. La pagina del profilo userà l'identificativo già autenticato per selezionare la riga. I nomi visualizzati vengono comunque codificati per HTML con `e()`.

---

[Guida precedente](07-collegare_login_e_sessione.md) · [Indice del capitolo](README.md) · [Guida successiva](09-realizzare_il_logout.md)
