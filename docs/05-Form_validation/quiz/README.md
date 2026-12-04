# Quiz di autovalutazione

Scegli una risposta per ogni domanda. Poi consulta le [soluzioni commentate](soluzioni.md).

## Concetti

### 1. Dove vengono applicate le regole che decidono se accettare i dati?

- A. Solo quando la pagina viene aperta con GET
- B. Nel testo del riepilogo
- C. Soltanto negli attributi del form
- D. In PHP, quando arriva la richiesta

### 2. Che cosa suggerisce `inputmode="numeric"`?

- A. Un limite massimo
- B. Un parametro PHP di tipo `int`
- C. Una tastiera adatta ai numeri
- D. Un controllo del numero di cifre sul server

### 3. Quale superglobale contiene normalmente i campi di un form POST?

- A. `$_COOKIE`
- B. `$_SERVER`
- C. `$_POST`
- D. `$_GET`

### 4. Per quale campo ha senso applicare `trim()` nel laboratorio?

- A. Un array di nomi
- B. Qualsiasi campo prima di controllarne il tipo
- C. Il nome prima di validarlo
- D. La password prima di confrontarla

### 5. Che cosa verifica `FILTER_VALIDATE_EMAIL`?

- A. La consegna di un messaggio
- B. La proprietà della casella
- C. La presenza dell’email in un database
- D. Il formato accettato dal filtro

### 6. Che cosa misura `strlen()` in una stringa UTF-8?

- A. I byte
- B. Sempre i caratteri Unicode
- C. Le parole
- D. I caratteri visibili esclusi gli spazi

### 7. Qual è lo scopo di `htmlspecialchars()` nell’attributo `value`?

- A. Controllare la lunghezza del dato originale
- B. Preparare il testo per l’HTML
- C. Convertire il valore in intero
- D. Validare l’email

### 8. Perché usare il nome del campo come chiave di `$errori`?

- A. Per fare inviare meno campi al browser
- B. Per sostituire i valori originali
- C. Per calcolare automaticamente il codice HTTP
- D. Per collegare ogni messaggio al suo campo

### 9. Quando viene mostrato il riepilogo nel modulo completo?

- A. Dopo qualunque POST
- B. Appena l’email risulta valida
- C. Dopo un POST privo di errori
- D. Dopo un GET con array errori vuoto

### 10. Da dove provengono i codici di laboratorio da accettare?

- A. Dal catalogo delle opzioni definito in PHP
- B. Dall’attributo `id` del select
- C. Dal testo della prima opzione del browser
- D. Da qualsiasi valore che arrivi in POST

## Lettura del codice

### 11. Quanto vale `isset($dati['eta'])` con `$dati = ['eta' => null]`?

- A. `0`
- B. `null`
- C. `false`
- D. `true`

### 12. Quanto vale `array_key_exists('note', $dati)` con `$dati = ['note' => null]`?

- A. `false`
- B. `true`
- C. `null`
- D. La stringa `''`

### 13. Quanto vale `empty('0')`?

- A. `null`
- B. `false`
- C. La stringa `'0'`
- D. `true`

### 14. Che cosa restituisce `filter_var('0', FILTER_VALIDATE_INT)`?

- A. `null`
- B. `false`
- C. L'intero `0`
- D. La stringa `"0"`

### 15. Qual è l'esito di un intervallo inclusivo da 0 a 3 con valore `3`?

- A. Il limite superiore è escluso
- B. Solo il valore 0 è accettato
- C. Il limite superiore è accettato
- D. Ogni intero maggiore di 3 è accettato

### 16. Quanto vale `testoRicevuto(['nome' => ['Ada']], 'nome')`?

- A. La stringa `'Ada'`
- B. `null`
- C. L'array `['Ada']`
- D. `true`

### 17. Che cosa produce `trim(' Ada Rossi ')`?

- A. `'Ada Rossi'`
- B. `' Ada Rossi '`
- C. `'ada rossi'`
- D. `'AdaRossi'`

### 18. Che cosa succede senza il campo note, se tutti gli altri dati sono validi?

- A. Il programma si ferma con un errore PHP
- B. Il riepilogo mostra «Nessuna» per le note
- C. La checkbox viene trattata come assente
- D. PHP risponde 400 perché manca una chiave

### 19. Che risposta dà una quantità `12mele` nel modulo quantità?

- A. 200 e quantità zero
- B. 200 e quantità 12
- C. 400 con un messaggio sul valore intero
- D. 405 con metodo non ammesso

### 20. In un POST, i campi nome ed email sono entrambi errati. Due `if` distinti verificano i due campi. Quanti errori raccogli?

- A. Due
- B. Uno per ogni carattere errato
- C. Nessuno
- D. Uno solo

## Diagnosi e applicazione

### 21. Il campo di testo contiene soltanto spazi. Quale controllo è adatto a un nome obbligatorio?

- A. Verificare il tipo, applicare `trim()` e confrontare con `=== ''`
- B. Accettarlo perché contiene caratteri
- C. Usare soltanto `isset()`
- D. Convertirlo a intero

### 22. Vuoi sapere se la chiave `note` era presente anche con valore `null`. Che cosa usi?

- A. `trim()`
- B. `array_key_exists()`
- C. `empty()`
- D. `isset()`

### 23. Un'opzione `robotica` non esiste nel catalogo PHP. Come deve rispondere il modulo completo?

- A. Con 405 perché il codice è sconosciuto
- B. Con 200 perché la stringa non è vuota
- C. Con 400 e un errore sul laboratorio
- D. Con 200 usando robotica come etichetta

### 24. La checkbox è selezionata ma il valore arriva come `no`. Quale controllo la rifiuta?

- A. `isset($campi['regole'])` come unico requisito
- B. La sola verifica che `regole` sia una stringa
- C. Il solo attributo HTML `required`
- D. `testoRicevuto($campi, 'regole') !== 'si'`

### 25. Quale prova fa esercitare la validazione PHP anche quando il browser bloccherebbe l’invio?

- A. Un confronto fra i colori dei campi
- B. Una ricarica della pagina senza campi
- C. Un controllo del testo del titolo
- D. Un POST costruito verso il laboratorio locale con un dato fuori regola

### 26. Un campo `nome[]` causa un errore prima di `trim()`. Quale modifica evita di passargli un array?

- A. Cambiare lo stato HTTP da 400 a 200
- B. Chiamare ancora `trim()` sullo stesso valore
- C. Controllare soltanto che la chiave sia presente
- D. Verificare `is_string()` prima di elaborare il testo

### 27. Come ripresenti il valore `Ada "A"` in un attributo HTML delimitato da virgolette?

- A. Usando il valore della checkbox
- B. Con `htmlspecialchars()` e `ENT_QUOTES` al momento dell’output
- C. Copiandolo direttamente nell’attributo
- D. Verificandone solo la lunghezza

### 28. Qual è la coppia di prove più utile per verificare il limite di 500 byte delle note?

- A. Una prova cambiando solo l’email
- B. Un GET e poi un HEAD sulla stessa pagina
- C. Due note di 100 byte
- D. Una nota di 500 byte e una di 501 byte

### 29. Vuoi richiedere note per `reti` e lasciarle facoltative per `php`. Dove introduci la regola?

- A. Nella validazione PHP, controllando insieme scelta e note
- B. Sostituendo tutte le note con una stringa predefinita
- C. In un messaggio dopo il riepilogo
- D. Soltanto in `required` sul campo note

### 30. Quale risultato dimostra che un errore impedisce il riepilogo?

- A. Risposta 200 con lo stesso riepilogo dell’invio valido
- B. Risposta 405 a un POST ordinario
- C. Il solo cambio di colore del form
- D. Risposta 400 con errore associato al campo e riepilogo assente

[Indice del capitolo](../../05-Form_validation.md)
