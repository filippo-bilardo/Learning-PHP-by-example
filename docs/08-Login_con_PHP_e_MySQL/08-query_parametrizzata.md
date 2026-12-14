# 08 — Cercare l’utente con una query parametrizzata

Il risultato della validazione è un valore da cercare. La struttura della query è definita dal programma. Una query parametrizzata passa i due elementi separatamente.

```php
// Estratto di database.php. $pdo è una connessione e $username è già validato.
$query = $pdo->prepare(
    'SELECT id, username, password_hash, attivo FROM utenti WHERE username = :username'
);
$query->execute(['username' => $username]);
$riga = $query->fetch();
```

1. `prepare()` definisce l'istruzione con `:username` dove serve il valore.
2. `execute()` associa il valore della ricerca e chiede a MySQL di eseguirla.
3. `fetch()` legge una riga. Con `FETCH_ASSOC` la colonna `attivo` si legge come `$riga['attivo']`. Controlla prima se l'intera riga è `false`.

## Separare tre operazioni

La validazione stabilisce se la richiesta rispetta le regole del form. La parametrizzazione passa il valore al destinatario SQL come dato. La codifica HTML interviene quando il programma deve mostrarlo in pagina. Usa ognuna nel suo punto. Un placeholder rappresenta un singolo valore, per esempio un nome o un ID. Se in futuro offri ordinamenti selezionabili, scegli la colonna da un elenco definito nel programma e continua a parametrizzare i valori.

Prova `lab_ada` e `lab_assente` con i dati appena caricati. La stessa istruzione può restituire una riga o nessuna. L'applicazione usa il vincolo `UNIQUE` per garantire che un nome identifichi al massimo un account. [PHP: prepared statement PDO](https://www.php.net/manual/en/pdo.prepared-statements.php)

---

[Guida precedente](07-ricevere_e_validare_il_form.md) · [Indice del capitolo](README.md) · [Guida successiva](09-verificare_password_e_stato.md)
