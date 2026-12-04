# 04 — Avviare e riprendere la sessione

Prima di leggere `$_SESSION`, il programma chiama `session_start()`. Se il browser invia un identificativo valido, PHP riprende la sessione associata. Altrimenti può crearne una nuova. Il codice deve verificare il valore restituito e interrompersi se l'avvio fallisce.

```php
<?php
if (!session_start()) {
    http_response_code(500);
    exit('Impossibile avviare la sessione.');
}

$_SESSION['tema'] ??= 'chiaro';
echo htmlspecialchars($_SESSION['tema'], ENT_QUOTES, 'UTF-8');
```

## L'ordine delle istruzioni conta

La risposta HTTP inizia con stato e intestazioni. PHP può dover inviare `Set-Cookie` o intestazioni della cache quando avvia la sessione. Metti l'avvio prima di ogni `echo`, del primo tag HTML e degli include che producono testo. Anche i byte invisibili di un BOM UTF-8 possono anticipare l'output. Il buffering può nascondere la causa durante alcune prove. Usa file PHP salvati come UTF-8 senza BOM e ometti `?>` nei file di sole funzioni.

Quando leggi un errore sugli header, individua il **primo** punto di output indicato dal log e confrontalo con il punto in cui inizializzi la sessione. Nelle pagine del laboratorio `avviaSessione()` imposta prima opzioni e nome, poi fa partire PHP. Quando sono coinvolti più file, chiamala una sola volta per richiesta. A fine richiesta PHP salva le modifiche della sessione. Dopo `session_write_close()` PHP ha già salvato i dati e successive modifiche all'array richiedono un nuovo avvio per essere persistite. [PHP: session_start](https://www.php.net/manual/en/function.session-start.php) · [PHP: session_write_close](https://www.php.net/manual/en/function.session-write-close.php)

---

[Guida precedente](03-come_funziona_una_sessione.md) · [Indice del capitolo](README.md) · [Guida successiva](05-usare_session.md)
