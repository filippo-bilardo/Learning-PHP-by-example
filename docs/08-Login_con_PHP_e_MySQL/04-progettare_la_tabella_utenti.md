# 04 — Progettare la tabella utenti

L'identificativo numerico è la chiave primaria. Il nome utente è una chiave utilizzata per la ricerca, soggetta a un vincolo di unicità. Tenerli distinti permette, in un'applicazione più ampia, di cambiare il nome visualizzato lasciando stabili i collegamenti ad attività e iscrizioni.

| Colonna | Scelta dello schema | Perché |
|---|---|---|
| `id` | `INT UNSIGNED AUTO_INCREMENT` | Identificativo positivo assegnato da MySQL |
| `username` | `VARCHAR(30)`, ASCII, `ascii_bin`, `UNIQUE` | Nome breve con confronto sensibile alle lettere maiuscole |
| `password_hash` | `VARCHAR(255)` | Spazio per l'intero hash e futuri cambi di algoritmo |
| `attivo` | `TINYINT UNSIGNED` con controllo `IN (0, 1)` | Stato esplicito, con `1` come valore iniziale |
| `creato_il` | `TIMESTAMP`, valore predefinito corrente | Il database registra l'inserimento |

## Concordare la regola tra form e tabella

Il laboratorio accetta nomi da 3 a 30 caratteri con lettere minuscole ASCII, cifre e underscore. MySQL sceglie la regola di uguaglianza tramite la collation. La collation binaria non converte le maiuscole, mentre è PHP a rifiutarle all'ingresso del form. La tabella non esegue la stessa espressione regolare, quindi se aggiungi account tramite altri strumenti applica la stessa regola durante l'inserimento. Se riprogetti il corso per username internazionali, devi allineare caratteri ammessi, lunghezza, confronto e unicità.

Dopo il caricamento esegui `SHOW CREATE TABLE utenti;` per trovare sia la chiave primaria sia il vincolo sul nome. Verifica lo stato di `lab_marta` e osserva che disabilitare un account conserva la riga. [Schema SQL](esempi/database/schema.sql) · [MySQL: CREATE TABLE](https://dev.mysql.com/doc/refman/8.4/en/create-table.html)

---

[Guida precedente](03-preparare_ambiente_mysql.md) · [Indice del capitolo](README.md) · [Guida successiva](05-preparare_utenti_e_hash.md)
