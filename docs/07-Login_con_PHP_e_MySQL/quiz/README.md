# Quiz del capitolo 07

Per ogni domanda scegli una sola risposta.

## Concetti

### 01. Chi verifica l'account di connessione di PDO?

- A. Il browser prima dell'apertura del form.
- B. MySQL quando arriva la richiesta di connessione.
- C. Il codice del profilo dopo la sua visualizzazione.
- D. Il gestore dei cookie del browser.

### 02. Quale campo identifica in modo stabile una riga di `utenti`?

- A. L'indicatore attivo.
- B. La chiave primaria id.
- C. Il gruppo di campi del form.
- D. La data di creazione.

### 03. Quale vincolo impedisce due nomi utente uguali?

- A. La chiave primaria id da sola.
- B. Il carattere underscore nel nome.
- C. Un campo TIMESTAMP.
- D. UNIQUE sulla colonna username.

### 04. Perché usare un hash adatto alle password?

- A. Per rendere leggibile la password seguendo una chiave di decifratura.
- B. Per verificare la password senza doverla recuperare dall'archivio.
- C. Per rendere segreto il nome dell'account.
- D. Per sostituire la validazione del nome utente.

### 05. Che cosa controlla la collation del campo username?

- A. Il tipo del parametro POST.
- B. La durata della sessione.
- C. La modalità di emissione del cookie.
- D. La regola con cui MySQL confronta i valori.

### 06. A che cosa serve `charset=utf8mb4` nel DSN?

- A. A indicare la codifica della connessione con MySQL.
- B. A fissare la password del sito.
- C. A creare un record utente univoco.
- D. A trasformare il risultato del form in JSON.

### 07. Quale parte della query può essere associata a un placeholder?

- A. L'intera clausola ORDER BY.
- B. Il valore dello username cercato.
- C. Il nome della colonna da ordinare.
- D. Il nome della tabella.

### 08. Perché il file della configurazione riservata si trova fuori da `www`?

- A. Perché resti al di fuori della cartella pubblica del server.
- B. Per obbligare il browser a scaricarlo prima del login.
- C. Per ottenere automaticamente un utente MySQL.
- D. Perché PDO può leggere solo file con quel nome.

### 09. Che cosa memorizza in sessione il laboratorio dopo il login?

- A. L'intero archivio degli utenti.
- B. L'identità minima e gli orari utili all'accesso.
- C. La password ricevuta e l'hash completo.
- D. Le credenziali tecniche di PDO.

### 10. Che cosa permette di revocare l'accesso a un account già autenticato?

- A. Verificare che il suo ID esista e sia ancora attivo sulle pagine protette.
- B. Cancellare solo il valore username dal form.
- C. Eliminare il link dalla pagina pubblica.
- D. Ordinare le righe per data.

## Lettura del codice e dei risultati

### 11. Che cosa restituisce `fetch()` quando il SELECT non trova righe?

- A. Una riga di default.
- B. Un array con l'hash vuoto.
- C. Una nuova connessione PDO.
- D. false.

### 12. Che cosa produce `password_verify($password, $hash)` se la password corrisponde?

- A. Un nuovo hash.
- B. Il testo originale della password.
- C. true.
- D. Un nuovo ID utente.

### 13. Se la password è corretta ma `attivo = 0`, che cosa risponde il laboratorio?

- A. 303 verso il profilo.
- B. 200 con il profilo di un altro utente.
- C. 403 con il messaggio generico di accesso non riuscito.
- D. 422 per il formato della password.

### 14. Che cosa fa il popolamento quando esiste già una riga con lo stesso nome?

- A. La cancella automaticamente.
- B. Imposta sempre attivo a 1.
- C. Conserva la riga già presente.
- D. Crea un duplicato con nuovo id.

### 15. Che cosa associa `execute(['username' => $username])`?

- A. Il nome della tabella al database.
- B. Il file di configurazione al cookie.
- C. L'ID della sessione a tutti gli utenti.
- D. Il valore PHP al parametro :username.

### 16. Con token valido, che cosa succede se username arriva come array?

- A. Il controllo sul tipo lo tratta come campo vuoto e il form restituisce 422.
- B. MySQL usa automaticamente il primo elemento.
- C. Si accede senza password.
- D. La sessione seleziona l'ultimo nome.

### 17. Che cosa accade a un account anonimo che richiede `profilo.php`?

- A. Riceve 303 per l'avvenuto logout.
- B. Riceve la tabella completa in HTML.
- C. Riceve il primo profilo della tabella.
- D. Riceve 302 verso il login prima della lettura del profilo.

### 18. Uno username inesistente e una password errata per uno username attivo producono quale risultato visibile?

- A. Il primo 422 e il secondo 303.
- B. Il primo 404 e il secondo 200.
- C. Entrambi 403 con lo stesso messaggio.
- D. Entrambi mostrano il nome della riga.

### 19. Che cosa seleziona il WHERE del profilo a partire da `:id`?

- A. La riga attiva per l'identificativo autenticato.
- B. Tutte le righe con password valida.
- C. La riga più recente.
- D. L'utente indicato da qualsiasi parametro URL.

### 20. Che cosa accade al logout se MySQL diventa indisponibile ma la sessione è ancora leggibile?

- A. L'utente rimane autenticato finché MySQL torna attivo.
- B. Un POST valido può terminare la sessione e rispondere 303.
- C. Il logout deve ricavare di nuovo l'hash.
- D. Il browser invia una query al database.

## Diagnosi e applicazione

### 21. Il client MySQL si collega, ma PHP non riconosce il driver. Che cosa controlli?

- A. La data di creazione della riga.
- B. La collation di username.
- C. La presenza di pdo_mysql nel PHP del server web.
- D. Il nome del bottone login.

### 22. Quale controllo va fatto se `CREATE TABLE IF NOT EXISTS` completa senza errori ma mancano colonne?

- A. Cambiare funzione di hash.
- B. Ricaricare il cookie di logout.
- C. Aumentare il timeout della sessione.
- D. Leggere lo schema effettivo con SHOW CREATE TABLE.

### 23. Come verifichi in sicurezza la protezione del profilo dopo la disattivazione?

- A. Aggiungi al form il valore attivo uguale a 1.
- B. Mostri il file di configurazione nel browser.
- C. Disabiliti il servizio di tutti gli altri utenti.
- D. In un database di prova cambi attivo a 0 e ricarichi il profilo.

### 24. Il programma usa `password_hash($password, PASSWORD_DEFAULT) === $hash`. Quale correzione applichi?

- A. Rimuovere il sale dall'hash salvato.
- B. Usare `password_verify($password, $hash)`.
- C. Usare la password tecnica di PDO nel confronto.
- D. Cambiare il campo id in VARCHAR.

### 25. Quale risposta osservi quando c'è un errore di connessione durante una ricerca valida?

- A. 200 con nomi e hash della tabella.
- B. 302 come se l'account fosse stato trovato.
- C. 503 con messaggio generico e diagnostica nel log del server.
- D. 403 per password errata.

### 26. Quale dato conviene modificare nei test locali per verificare l'errore di connessione?

- A. L'ordine dei campi SELECT.
- B. La porta nel solo file riservato della copia di laboratorio.
- C. Il testo dell'h1 del profilo.
- D. Il campo nascosto del token.

### 27. Un collega vuole dare a PHP i permessi di amministratore MySQL per leggere gli account. Quale scelta è adeguata al laboratorio già popolato?

- A. Un account con accesso in lettura alla tabella utenti.
- B. Un account che abbia solo il permesso di creare database.
- C. Un account root condiviso con i browser.
- D. Un account MySQL omonimo per ciascuno studente del sito.

### 28. Che cosa verificare quando MySQL contiene una riga ma il form risponde 422?

- A. Il nome o la password rispetto alle regole del form.
- B. Il risultato di fetch dopo il login riuscito.
- C. Il logo della pagina.
- D. Il dominio in cui si trova il repository Git.

### 29. Quale prova distingue due identità attive in sessioni parallele?

- A. Accedere come Ada e Luca in due profili indipendenti e confrontare i profili.
- B. Ricaricare due volte il profilo del solo account Ada.
- C. Aprire lo stesso profilo in due schede dello stesso browser.
- D. Confrontare le password sul terminale.

### 30. Quale informazione è adeguata ai log dell'esempio per diagnosticare un errore MySQL?

- A. L'hash e la password dell'utente.
- B. La password dell'account PDO.
- C. La classe dell'errore e il codice diagnostico.
- D. Il valore completo del cookie in ogni accesso.

[Soluzioni commentate](soluzioni.md) · [Indice del capitolo](../README.md)
