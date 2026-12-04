# Quiz di autovalutazione

Per ogni domanda scegli una sola risposta. Confronta le tue scelte con le [soluzioni commentate](soluzioni.md).

## Concetti

### 1. Quale richiesta apre normalmente il form di `index.php`?

- A. GET
- B. PUT
- C. DELETE
- D. POST

### 2. Che cosa decide `action="ricevi.php"`?

- A. Il testo del pulsante
- B. L'URL destinatario dell'invio
- C. Il nome della chiave PHP
- D. Il metodo HTTP

### 3. Quale attributo diventa la chiave in `$_POST`?

- A. `id`
- B. `name`
- C. `for`
- D. `type`

### 4. Che cosa fa `type="password"` mentre digiti?

- A. Verifica la password sul server
- B. Salva un hash nel database
- C. Maschera i caratteri del campo
- D. Cifra il traffico di rete

### 5. Da dove legge il metodo lo script PHP?

- A. Da `$_SERVER['REQUEST_METHOD']`
- B. Da `$_POST['REQUEST_METHOD']`
- C. Da `$_POST['method']`
- D. Da `$_GET['REQUEST_METHOD']`

### 6. Dove vengono messi i campi di un form POST?

- A. Sempre nella query string
- B. Nella risposta HTML
- C. Nell'attributo `action`
- D. Nel corpo della richiesta

### 7. Che cosa controlla `is_string($username)`?

- A. Che il browser abbia inviato il metodo POST
- B. Che il valore sia una stringa
- C. Che lo username corrisponda ad Ada
- D. Che la stringa non sia vuota

### 8. Perché il laboratorio usa `&&` tra i due confronti?

- A. Perché devono riuscire entrambi
- B. Perché basta che riesca il primo
- C. Perché i due valori vanno concatenati
- D. Perché bisogna assegnare il risultato a entrambi i campi

### 9. Quando PHP genera la scheda dimostrativa?

- A. Quando almeno un campo coincide
- B. Quando il form contiene un campo password
- C. Quando l'esito della richiesta è `consentito`
- D. Quando il browser apre il form con GET

### 10. Da quale parte ottieni le informazioni per distinguere stato HTTP e contenuto?

- A. Dalla sola etichetta del pulsante
- B. Dal codice e dal corpo della risposta
- C. Dalla sola query string della richiesta
- D. Dal valore della password

## Lettura del codice e delle risposte

### 11. Quanto vale `$_POST['username'] ?? null` con `$_POST = []`?

- A. `''`
- B. `0`
- C. `null`
- D. `false`

### 12. Quanto vale `isset($_POST['password'])` se la chiave contiene `''`?

- A. `false`
- B. `null`
- C. La stringa vuota `''`
- D. `true`

### 13. Che esito ha uno username con il valore `'   '` e una password non vuota?

- A. `negato`
- B. `consentito`
- C. `campi_non_validi`
- D. `iniziale`

### 14. Che esito ha uno username `'0'` con la password di Ada?

- A. `consentito`
- B. `negato`
- C. `campi_non_validi`
- D. `iniziale`

### 15. Cosa succede con `username = ['ada']` in `verificaAccesso()`?

- A. `trim()` viene chiamato e genera un errore
- B. La funzione restituisce `campi_non_validi`
- C. La funzione accetta la coppia se la password è corretta
- D. PHP estrae automaticamente `ada`

### 16. Che codice restituisce un POST con `' ada '` e `Lab-Ada-04`?

- A. 400
- B. 403
- C. 200
- D. 405

### 17. Che codice restituisce un POST con `ada` e la password `Lab-Ada-04 `, con uno spazio finale?

- A. 405
- B. 400
- C. 403
- D. 200

### 18. Che cosa include il `GET` a `index.php?username=ada`?

- A. Un errore 405 sul metodo
- B. La scheda di Ada
- C. Un errore 403 sulle credenziali
- D. Il form iniziale

### 19. Che cosa restituisce un GET diretto a `separato/verifica.php`?

- A. 400 con un campo mancante
- B. 200 con il form
- C. 405 con `Allow: POST`
- D. 403 con credenziali errate

### 20. Che cosa succede con un POST con soli dati corretti per lo username, ma senza la chiave password?

- A. 400 con il messaggio sui campi
- B. 405 con `Allow: POST`
- C. 403 con il messaggio sulle credenziali
- D. 200 con il contenuto riservato

## Diagnosi e applicazione

### 21. Leggi `$_POST['username']` e ricevi un avviso per una chiave assente. Quale correzione è appropriata?

- A. Usare `$_POST['username'] ?? null` e controllare il tipo
- B. Aggiungere soltanto `required` nel form
- C. Anteporre `trim()` alla lettura diretta
- D. Sostituire `$_POST` con `$_SERVER`

### 22. Noti `if ($username = $usernameAtteso)`. Quale correzione confronta tipo e valore?

- A. `if ($username === $usernameAtteso)`
- B. `if ($username !== $usernameAtteso)`
- C. `if ($username == $usernameAtteso)`
- D. `if ($username && $usernameAtteso)`

### 23. Vuoi mantenere gli spazi nella password. Quale operazione applichi dopo l'estrazione?

- A. Confronti soltanto la lunghezza della password
- B. Applichi `trim()` solo allo username
- C. Applichi `trim()` a entrambi i campi
- D. Applichi `strtolower()` alla password

### 24. Il browser blocca il form vuoto con `required`. Che cosa fai nel server?

- A. Sostituisci POST con GET
- B. Dai per validi i campi
- C. Accetti quando è presente un solo campo
- D. Controlli comunque presenza, tipo e campi vuoti

### 25. Dove verifichi se la scheda è stata inviata dopo un errore?

- A. Nel solo campo Password visualizzato
- B. Nella sola intestazione `Allow`
- C. Nel colore del messaggio
- D. Nel corpo della risposta, cercando il testo della scheda

### 26. Vuoi visualizzare lo username in un attributo HTML fra virgolette. Quale passaggio serve?

- A. Controllare che sia una stringa e codificarla con `htmlspecialchars()`
- B. Codificare la sola password e mostrare comunque lo username grezzo
- C. Convertirlo a un intero con `(int)`
- D. Inserire direttamente il valore di `$_POST`

### 27. Quale risposta usi sia per username inesistente sia per password errata?

- A. «Utente trovato» con la password ricevuta
- B. Un messaggio che elenca le password valide
- C. Una risposta contenente la scheda con CSS nascosto
- D. «Username o password non validi»

### 28. Come controlli che la stessa richiesta funzioni in entrambe le versioni?

- A. Invii i medesimi campi agli endpoint previsti e confronti codice e contenuto
- B. Apri entrambi i verificatori con GET e ti aspetti la scheda
- C. Confronti soltanto la grafica dei due form
- D. Usi credenziali diverse per ogni versione

### 29. L'utente ha appena visto la scheda e apre `index.php` con un nuovo GET. Che cosa deve vedere?

- A. La scheda per sempre
- B. La password del precedente POST
- C. Il form iniziale
- D. Un errore sui campi obbligatori

### 30. Quale prova verifica che due utenti ricevano schede diverse senza scambiare le password?

- A. Verificare soltanto che il form appaia
- B. Controllare soltanto la presenza di due username nel codice
- C. Provare entrambe le coppie corrette e le due coppie incrociate
- D. Provare una sola coppia corretta

[Indice del capitolo](../../04-Accesso_a_pagina_riservata.md)
