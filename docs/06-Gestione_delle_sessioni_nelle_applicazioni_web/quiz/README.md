# Quiz del capitolo 06

Per ogni domanda scegli una sola risposta.

## Concetti

### 01. Perché una variabile ordinaria ritorna al valore iniziale quando si ricarica una pagina?

- A. PHP esegue nuovamente lo script per la nuova richiesta.
- B. Il browser trasmette tutte le variabili con GET.
- C. La risposta precedente conserva lo script sospeso.
- D. MySQL azzera sempre le variabili del server.

### 02. Dove rimane l'array di sessione nel laboratorio?

- A. Nell'URL del profilo.
- B. Nel file HTML del browser.
- C. Nel contenuto del cookie.
- D. Nell'archivio delle sessioni sul server.

### 03. Che cosa collega il cookie di sessione al server?

- A. La password del sito.
- B. Un identificativo usato per ritrovare i dati della sessione.
- C. Il numero di schede aperte.
- D. La tabella completa dei permessi.

### 04. Quale dato richiede una persistenza indipendente dalla sessione?

- A. Il conteggio delle aperture del contatore di laboratorio.
- B. Il token del form di logout della visita corrente.
- C. L'ora dell'ultima attività della sessione.
- D. Una consegna che deve restare accessibile domani.

### 05. Quale scelta si presta a un segnalibro condivisibile?

- A. La password del sito nel link.
- B. Un filtro pubblico nella query string.
- C. L'array di sessione serializzato nel link.
- D. Un token riservato scritto nell'URL.

### 06. Qual è la funzione dell'autorizzazione?

- A. Conservare il valore del cookie nel browser.
- B. Convertire il nome utente in HTML.
- C. Decidere se l'utente può accedere a una risorsa.
- D. Dimostrare chi è l'utente durante il login.

### 07. Quale flag impedisce l'accesso diretto al cookie tramite document.cookie?

- A. Secure.
- B. HttpOnly.
- C. SameSite.
- D. Path.

### 08. Quale evento fa ripartire il limite massimo di durata dell'accesso?

- A. Un normale GET protetto.
- B. L'apertura di una seconda scheda.
- C. Un nuovo login valido.
- D. Un nuovo valore della preferenza.

### 09. Chi decide se una richiesta protetta arriva oltre il tempo di inattività?

- A. Il vincolo UNIQUE nel database.
- B. Il codice PHP che confronta gli orari.
- C. La garbage collection del browser.
- D. La presenza di un campo nascosto nel profilo.

### 10. Perché usare un token nei POST che cambiano lo stato?

- A. Per aggiornare obbligatoriamente il cookie a ogni GET.
- B. Per nascondere la password dal server.
- C. Per conservare il profilo dopo la cancellazione della sessione.
- D. Per verificare che il modulo corrisponda alla sessione corrente.

## Lettura del codice e dei risultati

### 11. Che cosa produce `$_SESSION['visite'] ?? 9` se la chiave contiene `0`?

- A. Il numero 9.
- B. Il valore false.
- C. Il numero 0.
- D. Un errore di chiave mancante.

### 12. Che cosa produce `isset($_SESSION['tema'])` se la chiave contiene `null`?

- A. Il valore tema.
- B. La stringa null.
- C. true.
- D. false.

### 13. Dopo `unset($_SESSION['tema'])`, che cosa accade a `visite`?

- A. Il suo valore rimane disponibile nella sessione.
- B. Diventa sempre zero.
- C. Scompare insieme a tutte le chiavi.
- D. Il suo cookie viene cancellato.

### 14. Che cosa produce il contatore dopo due GET consecutivi dallo stesso nuovo profilo?

- A. Mostra 1 in entrambe le risposte.
- B. Mostra 0 e poi 1.
- C. Mostra 2 in entrambe le risposte.
- D. Mostra 1 e poi 2.

### 15. Con `header('Location: index.php')` che cosa garantisce l'interruzione del codice seguente?

- A. Una successiva istruzione `exit`.
- B. Un cookie HttpOnly.
- C. La presenza del tag body.
- D. Una successiva istruzione `echo`.

### 16. Quale richiesta segue normalmente il `303` di un login POST nel laboratorio?

- A. Una connessione SQL dal browser.
- B. Un GET alla pagina indicata.
- C. Un GET per eliminare l'intero sito.
- D. Un POST che ripete la password.

### 17. Che cosa succede se il POST di logout ha un token errato?

- A. Il server modifica la preferenza di visualizzazione.
- B. La sessione viene sempre distrutta.
- C. Il codice risponde 403 prima di terminare la sessione.
- D. Il server risponde 303 e autentica l'utente.

### 18. Dopo il login alle 10:00 e l'ultimo GET protetto alle 10:03, con limite di 300 secondi, che cosa accade alle 10:08?

- A. La sessione scade per durata massima di 30 minuti.
- B. La sessione scade solo alle 10:09.
- C. La sessione si rinnova prima del controllo.
- D. La sessione scade per inattività.

### 19. Nel laboratorio, il POST con credenziali corrette dopo il GET anonimo conserva lo stesso identificativo?

- A. Lo trasferisce nell'URL del profilo.
- B. Lo sostituisce e salva lo stato autenticato.
- C. Lo usa come password dell’account.
- D. Lo conserva per riconoscere meglio il browser.

### 20. Quale dato viene aggiornato da ogni richiesta a una pagina protetta accettata?

- A. L'orario di ultima attività.
- B. Il nome del cookie.
- C. La password del sito.
- D. Il timestamp di login.

## Diagnosi e applicazione

### 21. Il contatore torna sempre a 1. Quale verifica identifica un problema di continuità?

- A. Cercare se il cookie compare nella richiesta di ricarica.
- B. Cercare il nome utente nella query SQL.
- C. Verificare il charset del database.
- D. Cambiare il testo del pulsante.

### 22. Come si prova l'isolamento tra due utenti durante la navigazione?

- A. Con due profili browser che hanno archivi separati.
- B. Duplicando il file HTML in due editor.
- C. Aggiungendo due volte la stessa chiave in $_SESSION.
- D. Con due schede dello stesso profilo.

### 23. PHP segnala header già inviati prima di session_start. Che cosa controlli per primo?

- A. Se il nome utente è in ASCII.
- B. Output anticipato, inclusi HTML e file inclusi.
- C. La lunghezza dell'hash MySQL.
- D. Il nome del database.

### 24. Come provi che il solo link nascosto non protegge un file?

- A. Aprendo il suo URL direttamente da un profilo non autenticato.
- B. Controllando che il menu abbia uno stile diverso.
- C. Aprendo il file PHP nell'editor.
- D. Contando i link nel menu.

### 25. Il logout appare riuscito. Quale prova conferma la perdita dell'accesso?

- A. Un nuovo GET a una pagina riservata riceve il redirect al login.
- B. Il pulsante Esci scompare durante il clic.
- C. Un'altra applicazione ha emesso un cookie.
- D. La scheda ha conservato il suo titolo.

### 26. Che cosa va controllato se il browser mantiene il cookie dopo la risposta di logout?

- A. Che la tabella abbia una chiave primaria.
- B. Che venga cambiato il nome della pagina HTML.
- C. Che la password contenesse cifre.
- D. Che il cookie scaduto abbia nome, dominio e percorso corrispondenti.

### 27. In HTTPS, quale azione dimostra che Secure è attivo?

- A. Cambiare il nome del pulsante.
- B. Controllare che il titolo dica HTTPS.
- C. Osservare il flag nei dettagli di Set-Cookie o dell'archivio del browser.
- D. Cercare il valore del cookie nel sorgente HTML.

### 28. La pagina riservata è accessibile con un browser, ma il profilo torna al login. Che cosa confronti?

- A. Il numero di caratteri negli h1.
- B. Il nome della tabella del capitolo 07.
- C. L'avvio, il nome di sessione e il cookie sulle due richieste.
- D. Il font delle due pagine.

### 29. Come distingui la scadenza massima dall'inattività con una prova?

- A. Ricarichi solo dopo aver lasciato scadere entrambi i limiti.
- B. Metti il titolo più corto.
- C. Visiti pagine protette prima di ogni limite d'inattività finché superi il limite massimo.
- D. Chiudi l'editor due volte.

### 30. Quale dato dovresti oscurare nelle schermate di Network allegate alla consegna?

- A. Il metodo HTTP.
- B. Il valore del cookie di sessione.
- C. Il codice di stato 303.
- D. Il percorso pubblico del form.

[Soluzioni commentate](soluzioni.md) · [Indice del capitolo](../README.md)
