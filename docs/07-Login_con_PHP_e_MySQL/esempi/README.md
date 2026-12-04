# Laboratorio di login con PHP e MySQL

Servono PHP 8.3 con `pdo_mysql`, un database MySQL e il codice dei capitoli 06 e 07. Nel Codespace il server PHP ascolta sulla porta 8000 e MySQL 8.4 è già disponibile in locale nel container. I comandi qui sotto si eseguono dalla **radice del repository**, in Bash o Git Bash nel caso di una postazione Windows con gli strumenti sul PATH.

## 1. Configura la connessione

```bash
php --ri pdo_mysql
mkdir -p tmp
cp -n docs/07-Login_con_PHP_e_MySQL/esempi/database/config.esempio.php tmp/login-db.php
```

Modifica `tmp/login-db.php` con host, porta, database, utente e password del tuo ambiente. Il file è fuori da `www` e il `.gitignore` del repository esclude `tmp/`. I valori già presenti nel modello sono quelli dimostrativi del Codespace, con database `php_course` e utente `php`. L'opzione `-n` conserva la tua configurazione se esiste già.

## 2. Crea la tabella e carica i dati

Nel Codespace esegui questi comandi. Nei comandi `mysql` il client chiede la password, che nel container del corso è `php-dev`.

```bash
mysql --protocol=TCP -h 127.0.0.1 -P 3306 -u php -p php_course < docs/07-Login_con_PHP_e_MySQL/esempi/database/schema.sql
php docs/07-Login_con_PHP_e_MySQL/esempi/database/popolamento.php
mysql --protocol=TCP -h 127.0.0.1 -P 3306 -u php -p php_course -e "SELECT username, attivo FROM utenti ORDER BY username"
```

Su un altro server adatta client, host, porta, utente e database ai valori effettivi. Nel laboratorio usa uno schema a disposizione per le prove. Se il database contiene già una tabella `utenti`, controlla con `SHOW CREATE TABLE utenti` che coincida con lo schema del laboratorio. `CREATE TABLE IF NOT EXISTS` lascia intatta una tabella con lo stesso nome. Il popolamento mantiene gli utenti già presenti, quindi rieseguire lo script conserva eventuali disabilitazioni. Se devi ripristinare lo stato iniziale dopo una prova, modifica solo la riga dimostrativa interessata o usa un database di laboratorio nuovo.

| Username | Password di laboratorio | Stato atteso subito dopo il primo popolamento |
|---|---|---|
| `lab_ada` | `Ada-lezione-07!` | `1`, attivo |
| `lab_luca` | `Luca-lezione-07!` | `1`, attivo |
| `lab_marta` | `Marta-lezione-07!` | `0`, disabilitato |

[Schema](database/schema.sql) · [Popolamento da terminale](database/popolamento.php) · [Modello di configurazione](database/config.esempio.php)

## 3. Apri le pagine

In Codespaces apri la porta 8000 nel pannello **Ports**. In locale avvia il server PHP con `php -S 127.0.0.1:8000 -t www`. Apri il percorso `/07-login-con-php-e-mysql/` sull'URL del server. Per XAMPP è possibile usare Apache con un virtual host la cui cartella pubblica sia `www`, tenendo il progetto fuori dalla radice pubblica generale. Su Web4Student verifica che sia disponibile un database assegnato. Mantieni `~/www/06-gestione-delle-sessioni` e `~/www/07-login-con-php-e-mysql`, con `~/tmp/login-db.php` fuori da `~/www`. Per usare il popolamento da terminale mantieni anche il percorso corrispondente in `~/docs`. Usa il client o il pannello database previsto dal tuo ambiente per importare lo schema.

| Sorgente | Verifica |
|---|---|
| [Form ed elaborazione](../../../www/07-login-con-php-e-mysql/index.php) | Accedi con Ada e Luca in due profili indipendenti. Con Marta, usa la password esatta e osserva `403` |
| [Connessione e query](../../../www/07-login-con-php-e-mysql/database.php) | Verifica che la query nel client MySQL restituisca i tre stati attesi prima delle prove web |
| [Area riservata](../../../www/07-login-con-php-e-mysql/riservata.php) | L'accesso anonimo risponde `302` e l'accesso valido `200` |
| [Profilo MySQL](../../../www/07-login-con-php-e-mysql/profilo.php) | Nome corretto in entrambi i browser, date e ID possono cambiare |
| [Logout](../../../www/07-login-con-php-e-mysql/logout.php) | Nuovo GET al profilo dopo il logout con esito `302` |

Per vedere una revoca mentre sei autenticato come Ada, usa soltanto il database di laboratorio. Esegui `UPDATE utenti SET attivo = 0 WHERE username = 'lab_ada';` e ricarica il profilo. Dopo la prova esegui `UPDATE utenti SET attivo = 1 WHERE username = 'lab_ada';` e accedi di nuovo. Per le prove sulla configurazione indisponibile lavora su una copia locale e ripristina il file prima di passare al caso successivo.

[Indice del capitolo](../README.md) · [Esercizi](../esercizi/README.md)
