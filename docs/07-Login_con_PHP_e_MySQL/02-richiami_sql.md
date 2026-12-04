# 02 — Richiami SQL per il login

Una tabella ha colonne che definiscono la forma dei dati e righe che descrivono i singoli account. Ogni riga in `utenti` ha un ID che rimane stabile. Il nome utente serve per trovare l'account al login e il vincolo `UNIQUE` gli associa al massimo una riga.

## Due interrogazioni da confrontare

Esegui le query nel client MySQL dopo la preparazione del database. Lo schema e i dati si trovano nella [procedura di avvio](esempi/README.md).

```sql
SELECT username, attivo FROM utenti WHERE username = 'lab_ada';
SELECT username, attivo FROM utenti WHERE username = 'lab_assente';
```

La prima produce `lab_ada | 1` con i dati appena caricati. La seconda produce un insieme vuoto. La query è riuscita: il filtro `WHERE` ha selezionato zero righe. Se nella query indichi una colonna inesistente, MySQL segnala invece un errore SQL. La distinzione diventa importante in PHP, dove `fetch()` restituisce `false` quando le righe sono finite e PDO in modalità eccezioni segnala gli errori di esecuzione.

Per ordinare e controllare i dati dimostrativi usa `SELECT username, attivo FROM utenti ORDER BY username;`. L'ID degli account può variare con le prove effettuate, quindi il valore atteso per questa attività riguarda i nomi e lo stato. `CREATE TABLE` definisce la tabella e i vincoli. `INSERT` aggiunge una riga. `SELECT` consulta i dati salvati. Il login esegue soltanto letture.

---

[Guida precedente](01-dal_login_dimostrativo_agli_account.md) · [Indice del capitolo](README.md) · [Guida successiva](03-preparare_ambiente_mysql.md)
