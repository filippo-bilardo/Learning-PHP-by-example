# Soluzioni del quiz

1. **D. In PHP, quando arriva la richiesta** — Gli attributi aiutano chi compila. La decisione avviene nel server durante il POST, prima del riepilogo.
2. **C. Una tastiera adatta ai numeri** — L’attributo riguarda l’interfaccia. Intervallo, tipo e numero di cifre hanno regole distinte.
3. **C. `$_POST`** — `$_GET` legge la query, `$_SERVER` contiene informazioni sulla richiesta e `$_COOKIE` contiene i cookie ricevuti.
4. **C. Il nome prima di validarlo** — Il nome viene normalizzato dopo il controllo del tipo. Gli spazi delle password fanno parte dei dati e `trim()` richiede testo.
5. **D. Il formato accettato dal filtro** — Formato, esistenza, proprietà e presenza in un archivio sono verifiche distinte.
6. **A. I byte** — Per esempio `é` occupa due byte in UTF-8. Il conteggio delle parole o dei caratteri richiede strumenti diversi.
7. **B. Preparare il testo per l’HTML** — L’escaping codifica i caratteri speciali del contesto HTML. Le altre operazioni riguardano il dato prima di mostrarlo.
8. **D. Per collegare ogni messaggio al suo campo** — L’array associa campi e messaggi. Non cambia la richiesta e il codice HTTP viene deciso dal programma.
9. **C. Dopo un POST privo di errori** — Il riepilogo richiede un invio e l’esito positivo di tutti i controlli.
10. **A. Dal catalogo delle opzioni definito in PHP** — Il catalogo determina i codici consentiti. Il server può ricevere valori estranei alle opzioni mostrate.
11. **C. `false`** — `isset()` esclude `null` e restituisce un booleano anche se la chiave è presente.
12. **B. `true`** — La funzione verifica se la chiave esiste e ignora il suo valore.
13. **D. `true`** — Per PHP la stringa `0` è valutata come falsa. Per distinguere lo zero dal vuoto usa un controllo esplicito.
14. **C. L'intero `0`** — La validazione intera converte il testo valido in intero. `false` indica un rifiuto.
15. **C. Il limite superiore è accettato** — Gli estremi appartengono all’intervallo. Solo valori fuori dall’intervallo o di formato errato sono rifiutati.
16. **B. `null`** — L’helper accetta solo stringhe. L’array è un dato di tipo inatteso.
17. **A. `'Ada Rossi'`** — `trim()` toglie spazi marginali. Mantiene spazi interni e maiuscole.
18. **B. Il riepilogo mostra «Nessuna» per le note** — Le note sono facoltative e l’assenza viene gestita separatamente. La validazione della checkbox segue una regola distinta.
19. **C. 400 con un messaggio sul valore intero** — Il filtro intero rifiuta il testo, mentre un cast potrebbe leggere il prefisso numerico. POST rimane un metodo ammesso.
20. **A. Due** — Entrambi i controlli possono eseguire il proprio blocco e usare chiavi distinte nell’array.
21. **A. Verificare il tipo, applicare `trim()` e confrontare con `=== ''`** — La presenza non implica testo utile. Il cast cambia il tipo e non verifica il requisito del nome.
22. **B. `array_key_exists()`** — `isset()` confonde qui assenza e `null`, `empty()` verifica il valore e `trim()` opera sul testo.
23. **C. Con 400 e un errore sul laboratorio** — Il metodo POST è ammesso, ma la scelta fallisce la regola del catalogo.
24. **D. `testoRicevuto($campi, 'regole') !== 'si'`** — Soltanto il confronto esatto distingue `no` dal valore richiesto.
25. **D. Un POST costruito verso il laboratorio locale con un dato fuori regola** — Serve una richiesta con i dati da verificare. Ricaricare via GET o guardare la grafica non esercita i controlli del POST.
26. **D. Verificare `is_string()` prima di elaborare il testo** — Il problema è il tipo inatteso. Presenza e codice di stato non trasformano un array in una stringa valida.
27. **B. Con `htmlspecialchars()` e `ENT_QUOTES` al momento dell’output** — La codifica delle virgolette preserva il testo dentro `value`. Gli altri passaggi non adattano quei caratteri al contesto.
28. **D. Una nota di 500 byte e una di 501 byte** — I due casi circondano la soglia e mostrano se il limite è inclusivo.
29. **A. Nella validazione PHP, controllando insieme scelta e note** — La regola dipende da due campi. Un vincolo sempre attivo sul browser non rispetterebbe il caso `php` e resta necessario il controllo PHP.
30. **D. Risposta 400 con errore associato al campo e riepilogo assente** — Un errore di campo deve comparire accanto al modulo. Il riepilogo è riservato ai POST validi e 405 riguarda il metodo.

[Torna al quiz](README.md) · [Indice del capitolo](../../05-Form_validation.md)
