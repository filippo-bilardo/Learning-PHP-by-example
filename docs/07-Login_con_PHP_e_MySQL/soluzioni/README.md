# Soluzioni degli esercizi sul login con MySQL

## A · Schema e account

La prima esecuzione crea tre righe con gli stati `1, 1, 0` in ordine di username. Lo script genera gli hash prima di inserirli e usa una transazione. La seconda esecuzione lascia le righe già presenti con lo stesso nome perché `utenti_username_unico` impedisce duplicati e l'inserimento gestisce il conflitto conservando la riga. L'esempio guidato mostra `true` per la password di Ada e `false` per la seconda stringa. [Schema](../esempi/database/schema.sql) · [Script di popolamento](../esempi/database/popolamento.php)

## B · Ricerca parametrizzata

Leggi `$nome = $argv[1] ?? '';` e rifiuta il valore se non corrisponde a `/\A[a-z0-9_]{3,30}\z/`. Richiedi la connessione con `connetti()`, poi usa `prepare('SELECT username, attivo FROM utenti WHERE username = :nome')` e `execute(['nome' => $nome])`. Con `fetch()` controlla se la variabile vale `false` prima di leggere le colonne. Per una `RuntimeException` legata alla configurazione o una `PDOException`, stampa il messaggio di servizio del tuo script e usa un codice di uscita diverso da quello di una ricerca senza risultati. `lab_ada` produce una riga e `lab_assente` una ricerca vuota. [Opzioni PDO ed esempio di ricerca](../../../www/07-login-con-php-e-mysql/database.php)

## C · Credenziali e stato

Richiama `cercaAccount($username, $password)` per ogni coppia. Una riga attiva con password corretta produce un array, e gli altri casi producono `null`. Con i dati iniziali il rapporto atteso è `Ada valido, Luca valido, Ada con password errata rifiutato, nome assente rifiutato, Marta rifiutato`. Nel database di laboratorio il comando `UPDATE utenti SET attivo = 1 WHERE username = 'lab_marta';` rende valido il caso di Marta. Il ripristino usa la stessa condizione con `attivo = 0`.

## D · Elenco protetto

Come in [profilo.php](../../../www/07-login-con-php-e-mysql/profilo.php), includi le funzioni, avvia la sessione dell'esercizio e chiama `richiediProfilo()` prima di ogni output. Organizza i dati di prova in un array associativo, ad esempio `['lab_ada' => ['Rivedere lo schema'], 'lab_luca' => ['Verificare il form']]`. Stampa l'elenco scelto con `$attivita[$profilo['username']] ?? []`; codifica ogni descrizione usando `e()`. Una richiesta con un parametro aggiuntivo continua a usare `$profilo['username']`, che proviene dalla riga selezionata tramite l'ID in sessione. Dopo la disattivazione la query non trova l'utente e il controllo chiude la sessione.

## E · Collaudo

Nella tabella inserisci i due `303 → 200` dei login validi e i `403` uguali per nome assente, password errata e account disabilitato. Un POST con token valido ma campo mancante dà `422`. L'accesso anonimo, la revoca dell'account e l'accesso dopo logout danno `302` verso il login. L'invio del logout dà `303` verso il login. Con database irraggiungibile una richiesta valida che deve eseguire una query restituisce `503`. Il GET anonimo del form può comunque riuscire perché presenta l'HTML senza aprire una connessione a MySQL. Ripristina porta e stato degli account e ripeti un login valido come controllo finale.

[Esercizi](../esercizi/README.md) · [Indice del capitolo](../README.md)
