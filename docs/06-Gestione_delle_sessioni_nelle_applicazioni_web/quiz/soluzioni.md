# Soluzioni commentate del quiz 06

## Concetti

### 01. A. PHP esegue nuovamente lo script per la nuova richiesta.

Lo script ricomincia, quindi le assegnazioni vengono ripetute.

- **B** — GET trasmette i dati della richiesta, non le variabili locali.
- **C** — La risposta conclude l’esecuzione della richiesta.
- **D** — MySQL non interviene in questo esempio.

### 02. D. Nell'archivio delle sessioni sul server.

PHP conserva i valori nel proprio gestore di sessione.

- **A** — Il laboratorio non mette l’identificativo né l’array nell’URL.
- **B** — L’HTML può mostrare dati scelti ma non è l’archivio.
- **C** — Nel cookie si trova l’identificativo.

### 03. B. Un identificativo usato per ritrovare i dati della sessione.

PHP usa l'identificativo come riferimento per il record.

- **A** — La password serve al confronto durante il login.
- **C** — Le schede possono condividere il cookie, senza registrare il loro numero.
- **D** — I permessi dipendono dai controlli applicativi.

### 04. D. Una consegna che deve restare accessibile domani.

La consegna deve sopravvivere al logout.

- **A** — Il contatore misura la visita attuale.
- **B** — Il token è legato alla sessione.
- **C** — L'ora appartiene al controllo di quella visita.

### 05. B. Un filtro pubblico nella query string.

Il parametro del filtro descrive uno stato di navigazione condivisibile.

- **A** — Le credenziali non devono comparire nell’URL.
- **C** — La sessione appartiene alla visita corrente.
- **D** — Il token va mantenuto riservato.

### 06. C. Decidere se l'utente può accedere a una risorsa.

Il permesso si verifica per la specifica risorsa.

- **A** — Il browser gestisce i cookie.
- **B** — La codifica HTML è una fase di rendering.
- **D** — Verificare l’identità è autenticazione.

### 07. B. HttpOnly.

HttpOnly toglie il cookie dalla normale API JavaScript.

- **A** — Secure riguarda il contesto sicuro.
- **C** — SameSite governa parte dell’invio fra siti.
- **D** — Path limita i percorsi a cui è inviato il cookie.

### 08. C. Un nuovo login valido.

Il login assegna il timestamp iniziale.

- **A** — Un GET protetto aggiorna l’ultima attività.
- **B** — Le schede condividono la stessa sessione nel profilo.
- **D** — La scelta di visualizzazione appartiene al laboratorio dei dati.

### 09. B. Il codice PHP che confronta gli orari.

La decisione si prende a ogni richiesta protetta.

- **A** — Il vincolo SQL regola i duplicati, non il tempo.
- **C** — La pulizia dell’archivio ha uno scopo diverso.
- **D** — Un campo non misura la durata.

### 10. D. Per verificare che il modulo corrisponda alla sessione corrente.

Il valore ricevuto viene confrontato con quello conservato.

- **A** — Il controllo si applica al POST.
- **B** — Il server riceve comunque i dati del form.
- **C** — Il token segue la vita della sessione.

## Lettura del codice e dei risultati

### 11. C. Il numero 0.

Zero è un valore presente e diverso da null.

- **A** — 9 è il valore di ripiego per chiave assente o null.
- **B** — L’espressione non è un confronto booleano.
- **D** — La chiave è definita.

### 12. D. false.

isset restituisce false per null.

- **A** — Il nome della chiave non è il risultato.
- **B** — Il risultato è booleano.
- **C** — La presenza con valore null non soddisfa isset.

### 13. A. Il suo valore rimane disponibile nella sessione.

unset agisce sulla chiave specificata.

- **B** — L’assegnazione a zero non viene eseguita.
- **C** — Svuotare l’intero array richiede un’altra istruzione.
- **D** — Il cookie richiede un’operazione separata.

### 14. D. Mostra 1 e poi 2.

Incrementa prima della visualizzazione e conserva il valore.

- **A** — La seconda richiesta recupera il valore salvato.
- **B** — Il primo valore mostrato è dopo l’incremento.
- **C** — Il primo GET parte da chiave assente.

### 15. A. Una successiva istruzione `exit`.

exit termina il programma per la richiesta corrente.

- **B** — HttpOnly regola l’accesso al cookie.
- **C** — Il tag HTML non interrompe PHP.
- **D** — echo produce output e continua.

### 16. B. Un GET alla pagina indicata.

Il browser segue Location con una lettura GET.

- **A** — La connessione al database è compito del server.
- **C** — Il percorso è la pagina riservata.
- **D** — Si evita la ripetizione del POST.

### 17. C. Il codice risponde 403 prima di terminare la sessione.

Il confronto del token precede il logout.

- **A** — Il logout riguarda lo stato autenticato.
- **B** — Il flusso termina alla verifica fallita.
- **D** — Il 303 appartiene all’uscita riuscita.

### 18. D. La sessione scade per inattività.

L’intervallo è esattamente 300 secondi e il controllo usa >=.

- **A** — Sono passati soltanto otto minuti dal login.
- **B** — Al raggiungimento del limite la sessione è già scaduta.
- **C** — Il controllo precede l’aggiornamento.

### 19. B. Lo sostituisce e salva lo stato autenticato.

session_regenerate_id aggiorna l’identificativo.

- **A** — Il laboratorio usa il cookie.
- **C** — Password e identificativo hanno scopi distinti.
- **D** — Il passaggio di privilegio prevede la rotazione.

### 20. A. L'orario di ultima attività.

L’attività sposta il riferimento del limite di inattività.

- **B** — Il nome identifica la sessione del laboratorio.
- **C** — La richiesta non cambia le credenziali.
- **D** — Il riferimento al login resta quello iniziale.

## Diagnosi e applicazione

### 21. A. Cercare se il cookie compare nella richiesta di ricarica.

Il nuovo GET deve essere associato alla sessione esistente.

- **B** — Il contatore non dipende dal nome utente.
- **C** — Il contatore non usa un database.
- **D** — Il testo del bottone non altera l’invio dei cookie.

### 22. A. Con due profili browser che hanno archivi separati.

Archivi separati producono due contesti di sessione.

- **B** — L’editor non produce due sessioni HTTP.
- **C** — La chiave si trova nello stesso array.
- **D** — Le schede di solito condividono i cookie.

### 23. B. Output anticipato, inclusi HTML e file inclusi.

Gli header devono precedere il corpo.

- **A** — La sintassi del nome non influisce sull’ordine.
- **C** — L’hash non spiega il problema di output.
- **D** — Il database non fa parte dell’avvio del laboratorio.

### 24. A. Aprendo il suo URL direttamente da un profilo non autenticato.

La richiesta diretta verifica il controllo sul server.

- **B** — Lo stile è una scelta dell’interfaccia.
- **C** — Aprire l’editor non esegue una richiesta web.
- **D** — Il numero di link non dimostra l’autorizzazione.

### 25. A. Un nuovo GET a una pagina riservata riceve il redirect al login.

Il server valuta la richiesta dopo la rimozione dello stato.

- **B** — Un effetto dell’interfaccia non prova la revoca.
- **C** — Un cookie di un’altra applicazione è indipendente.
- **D** — Il titolo può essere quello di un documento precedente.

### 26. D. Che il cookie scaduto abbia nome, dominio e percorso corrispondenti.

Il browser usa questi attributi per identificare il cookie da rimuovere.

- **A** — Il database non determina il percorso del cookie.
- **B** — Il titolo o file della vista non lo rimuove.
- **C** — Le caratteristiche della password sono irrilevanti.

### 27. C. Osservare il flag nei dettagli di Set-Cookie o dell'archivio del browser.

Il flag fa parte delle proprietà del cookie.

- **A** — Il bottone non configura il cookie.
- **B** — Il titolo è arbitrario.
- **D** — I valori riservati non vanno esposti nell’HTML.

### 28. C. L'avvio, il nome di sessione e il cookie sulle due richieste.

Entrambi gli script devono riprendere la stessa sessione.

- **A** — Il contenuto dei titoli non determina il riconoscimento.
- **B** — Il capitolo 06 non usa quella tabella.
- **D** — Il font non altera lo stato sul server.

### 29. C. Visiti pagine protette prima di ogni limite d'inattività finché superi il limite massimo.

La navigazione mantiene l’attività senza spostare l’ora di accesso.

- **A** — Se entrambi i limiti sono superati la prova non li isola.
- **B** — Il titolo è estraneo al timing.
- **D** — L’editor non è coinvolto nelle richieste.

### 30. B. Il valore del cookie di sessione.

L’identificativo è un dato riservato che permette di riferirsi alla sessione.

- **A** — Il metodo aiuta a leggere il flusso.
- **C** — Lo stato è un esito utile e non contiene il segreto.
- **D** — Il percorso pubblico documenta come ripetere l’esercizio.

[Torna al quiz](README.md) · [Indice del capitolo](../README.md)
