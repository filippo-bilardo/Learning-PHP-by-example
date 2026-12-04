# 13 — Organizzare un esempio completo

Il laboratorio completo separa ciò che viene preparato dal terminale e ciò che risponde alle richieste. Puoi seguirlo con una sola cartella di lavoro e la configurazione PHP del repository.

| Componente | Luogo | Quando interviene |
|---|---|---|
| Schema e popolamento | `docs/07-Login_con_PHP_e_MySQL/esempi/database/` | Preparazione e aggiornamento dei dati dimostrativi |
| Configurazione locale | `tmp/login-db.php` | Apertura della connessione PDO |
| Form e gestione delle sessioni | Sorgenti comuni del capitolo 06 in `www` | Ogni richiesta che coinvolge la sessione |
| Login, ricerca e pagine protette | `www/07-login-con-php-e-mysql/` | POST di accesso e GET autorizzati |
| Logout | `logout.php` del capitolo 07 | POST di uscita |

## Avviare per piccoli passi

Prima verifica lo schema e tre righe nel client MySQL, poi controlla che il GET del form funzioni. Accedi con uno degli account attivi e verifica che le due pagine riservate mostrino lo stesso nome. Apri un secondo profilo browser, prova l'altro account e confronta i risultati. Infine prova una password errata, l'account disabilitato e l'uscita. La sequenza aiuta a localizzare un errore tra dati, configurazione, form e sessione.

In Codespaces il server è già configurato con radice `www`. In locale, esegui `php -S 127.0.0.1:8000 -t www` dalla radice del repository. Su Web4Student metti entrambe le cartelle dei laboratori nel `www` personale e il file locale in `tmp` allo stesso livello di `www`. Su hosting condiviso usa i vincoli del tuo account. Segui tutti i comandi e gli URL nella [procedura di avvio](esempi/README.md).

---

[Guida precedente](12-logout_e_gestione_degli_errori.md) · [Indice del capitolo](README.md) · [Guida successiva](14-verifiche_e_problemi_frequenti.md)
