# 06 — Collegarsi a MySQL con PDO

PDO è l'interfaccia PHP con cui l'applicazione apre la connessione, prepara le istruzioni e legge le righe. `pdo_mysql` è il driver che comunica con MySQL. Un DSN è la stringa che indica a PDO quale driver usare e dove collegarsi.

```text
mysql:host=127.0.0.1;port=3306;dbname=php_course;charset=utf8mb4
```

`host` e `port` indicano il servizio. `dbname` seleziona il database. `charset` definisce la codifica della connessione e permette di trasferire anche caratteri Unicode delle future colonne del profilo. Nel Codespace si usa `127.0.0.1` per indicare la connessione TCP prevista dal container.

## Leggere le opzioni del laboratorio

| Opzione | Effetto |
|---|---|
| `PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION` | Gli errori del database interrompono il flusso normale con un'eccezione |
| `PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC` | Ogni riga si legge per nome di colonna |
| `PDO::ATTR_EMULATE_PREPARES => false` | Il driver MySQL usa le istruzioni preparate native per le query dell'esempio |

Il sorgente `database.php` legge `tmp/login-db.php` dalla radice del progetto, al di fuori di `www`. La posizione fuori dalla cartella pubblica previene il download tramite il server web e il `.gitignore` del corso impedisce di aggiungere per errore il file locale al repository. Sono misure distinte. Copia il [modello di configurazione](esempi/database/config.esempio.php), usa le credenziali del tuo ambiente e verifica il collegamento. Il modello pubblicato contiene solo valori noti di laboratorio. [PHP: DSN PDO MySQL](https://www.php.net/manual/en/ref.pdo-mysql.connection.php)

---

[Guida precedente](05-preparare_utenti_e_hash.md) · [Indice del capitolo](README.md) · [Guida successiva](07-ricevere_e_validare_il_form.md)
