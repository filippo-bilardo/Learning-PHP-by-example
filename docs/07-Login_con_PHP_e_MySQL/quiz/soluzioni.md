# Soluzioni commentate del quiz 07

## Concetti

### 01. B. MySQL quando arriva la richiesta di connessione.

Il database autentica il client applicativo.

- **A** — Il browser si collega al server web.
- **C** — Il profilo viene mostrato solo dopo le verifiche.
- **D** — I cookie non autorizzano connessioni MySQL.

### 02. B. La chiave primaria id.

L’id identifica una riga ed è univoco.

- **A** — Lo stato è condiviso da più utenti.
- **C** — I campi del form sono dati di richiesta.
- **D** — Più righe possono avere lo stesso orario.

### 03. D. UNIQUE sulla colonna username.

UNIQUE controlla i nomi secondo la collation.

- **A** — Due ID diversi possono avere lo stesso nome senza il vincolo dedicato.
- **B** — Il formato non impone l’unicità.
- **C** — Una data non vincola il nome.

### 04. B. Per verificare la password senza doverla recuperare dall'archivio.

password_verify confronta un valore ricevuto con l’hash conservato.

- **A** — La decifratura riguarda un altro meccanismo.
- **C** — L’hash riguarda la password.
- **D** — Il controllo del formato resta una fase del form.

### 05. D. La regola con cui MySQL confronta i valori.

La collation influisce sull’uguaglianza e sull’ordinamento dei nomi.

- **A** — Il tipo dipende dalla richiesta interpretata da PHP.
- **B** — La durata è applicativa.
- **C** — Le opzioni di sessione controllano il cookie.

### 06. A. A indicare la codifica della connessione con MySQL.

La connessione usa questa codifica per interpretare i dati testuali.

- **B** — La password viene verificata in PHP.
- **C** — L’unicità è un vincolo della tabella.
- **D** — Il DSN riguarda il database.

### 07. B. Il valore dello username cercato.

Un placeholder rappresenta un singolo valore.

- **A** — Una clausola ha una struttura sintattica.
- **C** — La colonna è un identificatore SQL.
- **D** — Il nome della tabella appartiene alla struttura.

### 08. A. Perché resti al di fuori della cartella pubblica del server.

Un file fuori dalla document root non fa parte dei sorgenti serviti via web.

- **B** — Il browser non deve ottenere la configurazione.
- **C** — Gli account del database sono gestiti da MySQL.
- **D** — Il percorso è una scelta applicativa.

### 09. B. L'identità minima e gli orari utili all'accesso.

La navigazione usa ID, nome e timestamp.

- **A** — Gli account restano nella tabella.
- **C** — La password e l’hash servono prima della creazione dello stato autenticato.
- **D** — I parametri PDO stanno nel file di configurazione.

### 10. A. Verificare che il suo ID esista e sia ancora attivo sulle pagine protette.

La rilettura rende osservabile il cambio di stato alla prossima richiesta.

- **B** — Il form non autorizza una sessione già attiva.
- **C** — Un URL diretto aggira la navigazione del menu.
- **D** — L’ordinamento non cambia l’autorizzazione.

## Lettura del codice e dei risultati

### 11. D. false.

Il valore sentinella indica che non c’è una riga da leggere.

- **A** — La query non crea profili predefiniti.
- **B** — Un array sarebbe un risultato letto.
- **C** — fetch opera su una query già eseguita.

### 12. C. true.

La funzione restituisce l’esito booleano del confronto.

- **A** — Per generare un hash si usa password_hash.
- **B** — Il valore originale è un argomento già ricevuto.
- **D** — L’ID deriva dalla riga.

### 13. C. 403 con il messaggio generico di accesso non riuscito.

Anche lo stato attivo è una condizione necessaria all’accesso.

- **A** — Il redirect segue solo la verifica riuscita.
- **B** — Il profilo non viene mostrato.
- **D** — Il formato in questo caso è accettato.

### 14. C. Conserva la riga già presente.

Il ramo per chiave duplicata assegna lo stesso username.

- **A** — Non c’è una cancellazione.
- **B** — Lo stato non viene aggiornato nel ramo di conflitto.
- **D** — UNIQUE impedisce il duplicato.

### 15. D. Il valore PHP al parametro :username.

La chiave dell’array corrisponde al placeholder.

- **A** — La tabella è già definita nella query.
- **B** — File e cookie non fanno parte di execute.
- **C** — Il parametro riguarda una ricerca per nome.

### 16. A. Il controllo sul tipo lo tratta come campo vuoto e il form restituisce 422.

post restituisce la stringa vuota per valori non testuali.

- **B** — Il controllo PHP avviene prima della query.
- **C** — Le credenziali vanno verificate.
- **D** — L’array non viene copiato nello stato autenticato.

### 17. D. Riceve 302 verso il login prima della lettura del profilo.

Il controllo della sessione precede la query del profilo.

- **A** — Non c’è stato un POST di logout.
- **B** — La pagina visualizza un solo profilo autorizzato.
- **C** — L’identità del profilo è obbligatoria.

### 18. C. Entrambi 403 con lo stesso messaggio.

Il laboratorio usa lo stesso esito per entrambi i fallimenti di autenticazione.

- **A** — Formato valido e autenticazione riuscita sono esiti diversi.
- **B** — L’assenza dell’account non cambia l’URL del form e il confronto fallito non concede accesso.
- **D** — La riga non viene mostrata a visitatori anonimi.

### 19. A. La riga attiva per l'identificativo autenticato.

La condizione usa id e attivo insieme.

- **B** — Il profilo non contiene un nuovo confronto della password.
- **C** — La query non ordina per data.
- **D** — L’ID proviene dalla sessione.

### 20. B. Un POST valido può terminare la sessione e rispondere 303.

Il logout agisce sulla sessione e non interroga MySQL.

- **A** — La chiusura è indipendente dal database in questo esempio.
- **C** — L’hash è usato al login.
- **D** — Il browser non parla direttamente con MySQL.

## Diagnosi e applicazione

### 21. C. La presenza di pdo_mysql nel PHP del server web.

Il client è distinto dall’estensione PHP.

- **A** — La data non rende disponibile un driver.
- **B** — La collation viene usata dopo il collegamento.
- **D** — Il bottone non influisce sulle estensioni.

### 22. D. Leggere lo schema effettivo con SHOW CREATE TABLE.

Una tabella preesistente può avere una struttura diversa.

- **A** — La funzione di hash non aggiunge colonne.
- **B** — Il cookie non modifica lo schema.
- **C** — Il timeout riguarda le navigazioni.

### 23. D. In un database di prova cambi attivo a 0 e ricarichi il profilo.

La prova controlla la rilettura dell’account senza coinvolgere dati reali.

- **A** — Lo stato nel database non dipende dal form.
- **B** — La configurazione è riservata.
- **C** — Spegnere il servizio è una prova diversa dalla revoca.

### 24. B. Usare `password_verify($password, $hash)`.

La funzione verifica usando i parametri inclusi nell’hash esistente.

- **A** — Il salt è necessario alla verifica.
- **C** — Le credenziali PDO sono distinte.
- **D** — Il tipo dell’ID non modifica il confronto delle password.

### 25. C. 503 con messaggio generico e diagnostica nel log del server.

Il programma riconosce un errore operativo.

- **A** — Dati e dettagli tecnici non vanno esposti.
- **B** — Nessun account viene autenticato.
- **D** — La password non è ancora stata verificata.

### 26. B. La porta nel solo file riservato della copia di laboratorio.

Una porta non raggiungibile produce un problema di connessione isolato.

- **A** — Cambiare l’ordine delle colonne non interrompe la connessione.
- **C** — Un titolo non modifica il DSN.
- **D** — Un token errato ferma il POST prima della query.

### 27. A. Un account con accesso in lettura alla tabella utenti.

Le query web sono letture sulla tabella.

- **B** — CREATE non è sufficiente per eseguire SELECT.
- **C** — Root amplia inutilmente l’esposizione.
- **D** — Gli account del sito sono righe della tabella.

### 28. A. Il nome o la password rispetto alle regole del form.

Lo stato 422 indica l’esito della validazione in questo esempio.

- **B** — La query non viene raggiunta.
- **C** — Il logo non è un vincolo sugli input.
- **D** — Il repository non decide il formato dei dati.

### 29. A. Accedere come Ada e Luca in due profili indipendenti e confrontare i profili.

Due contesti separati dimostrano che l’identità viene mantenuta per sessione.

- **B** — Una sola identità non dimostra l’isolamento.
- **C** — Le schede dello stesso profilo condividono la sessione.
- **D** — Le password non identificano la sessione nelle pagine protette.

### 30. C. La classe dell'errore e il codice diagnostico.

Classe e codice permettono una prima diagnosi con dati ridotti.

- **A** — Credenziali e hash sono dati riservati.
- **B** — La password tecnica permette di collegarsi al database.
- **D** — Il cookie contiene un identificativo riservato.

[Torna al quiz](README.md) · [Indice del capitolo](../README.md)
