# 03 — Preparare l’ambiente MySQL

MySQL è un servizio distinto dal processo PHP. Per poterlo usare devono essere vere tre condizioni: il servizio è raggiungibile, la connessione ha i permessi sul database scelto e PHP dispone del driver `pdo_mysql`.

## Isolare i problemi di avvio

Nel terminale del Codespace, dalla radice del repository, verifica prima il driver e poi il database. Le credenziali `php` e `php-dev` appartengono alla configurazione dimostrativa del corso.

```bash
php --ri pdo_mysql
mysql --protocol=TCP -h 127.0.0.1 -P 3306 -u php -p php_course -e "SELECT DATABASE(), VERSION()"
```

Se il primo comando fallisce, controlla il PHP usato dal terminale e dal server web. Un'installazione di Apache può usare un `php.ini` diverso. Se fallisce il secondo, verifica servizio, porta, nome del database e credenziali prima di intervenire sul sorgente PHP. In XAMPP avvia il servizio database e verifica i parametri del tuo ambiente. Su Web4Student usa il database assegnato e chiedi al docente i parametri se non sono già disponibili.

## Separare installazione e lettura

L'operatore del laboratorio crea la tabella e inserisce gli account. A installazione conclusa l'applicazione si limita a leggere la tabella. In un'installazione amministrata, usa un account applicativo con permesso di lettura su `utenti` e un account distinto per schema e dati. Il solo Codespace usa lo stesso utente di sviluppo per entrambe le operazioni, così l'esercitazione è riproducibile con i servizi già disponibili. [Configurazione del container](../../.devcontainer/README.md) · [Procedura completa](esempi/README.md)

---

[Guida precedente](02-richiami_sql.md) · [Indice del capitolo](README.md) · [Guida successiva](04-progettare_la_tabella_utenti.md)
