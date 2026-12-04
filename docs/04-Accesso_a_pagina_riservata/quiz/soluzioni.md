# Soluzioni del quiz

1. **A. GET** — GET richiede la pagina. POST invia il modulo. PUT e DELETE sono altri metodi e il laboratorio non li gestisce.
2. **B. L'URL destinatario dell'invio** — La destinazione deriva da `action`. Le altre informazioni dipendono da `name`, `method` e dal contenuto del pulsante.
3. **B. `name`** — `id` identifica l’elemento nella pagina, `for` associa l’etichetta e `type` sceglie il tipo di controllo.
4. **C. Maschera i caratteri del campo** — Il tipo del campo influisce sulla visualizzazione. La cifratura del traffico dipende da HTTPS. Le altre operazioni competono all’applicazione.
5. **A. Da `$_SERVER['REQUEST_METHOD']`** — `$_SERVER` fornisce il metodo della richiesta. Le altre espressioni leggono eventuali valori dei campi o della query.
6. **D. Nel corpo della richiesta** — La query e `action` identificano o completano la destinazione. L’HTML della risposta viene dopo l’invio.
7. **B. Che il valore sia una stringa** — Il controllo riguarda il tipo. Vuoto, corrispondenza e metodo richiedono controlli distinti.
8. **A. Perché devono riuscire entrambi** — `&&` è una congiunzione logica. Non concatena e non assegna valori.
9. **C. Quando l'esito della richiesta è `consentito`** — La presenza del campo e una sola corrispondenza sono insufficienti. Il GET iniziale mostra il form.
10. **B. Dal codice e dal corpo della risposta** — Il codice e il corpo sono due parti della risposta. Gli altri dati appartengono al form o alla richiesta.
11. **C. `null`** — La chiave è assente e l’alternativa esplicita è `null`. Gli altri risultati richiederebbero valori o alternative diversi.
12. **D. `true`** — `isset()` restituisce un booleano. Una stringa vuota esiste ed è distinta da `null`.
13. **C. `campi_non_validi`** — Dopo `trim()` lo username è vuoto. Il programma si ferma prima dei confronti e sta già elaborando un POST.
14. **B. `negato`** — `'0'` è una stringa non vuota. Raggiunge il confronto ma non coincide con `ada`.
15. **B. La funzione restituisce `campi_non_validi`** — `is_string()` rifiuta l’array prima che inizi `trim()` o il confronto.
16. **C. 200** — Il metodo è accettato, entrambi i campi sono validi e `trim()` rende lo username uguale a quello atteso.
17. **C. 403** — La password è una stringa non vuota e conserva lo spazio. Raggiunge il confronto e risulta diversa.
18. **D. Il form iniziale** — `index.php` ammette GET. La query non costituisce un POST con credenziali.
19. **C. 405 con `Allow: POST`** — Il verificatore separato accetta POST. Non esegue i controlli sui campi quando il metodo è GET.
20. **A. 400 con il messaggio sui campi** — POST è il metodo previsto, ma manca uno dei campi e il programma si ferma prima del confronto.
21. **A. Usare `$_POST['username'] ?? null` e controllare il tipo** — Il valore predefinito gestisce la chiave assente sul server. `trim()` richiede prima una stringa, `$_SERVER` ha un altro scopo e `required` riguarda il browser.
22. **A. `if ($username === $usernameAtteso)`** — `==` consente conversioni, `!==` verifica una differenza e `&&` converte i valori in booleani.
23. **B. Applichi `trim()` solo allo username** — Gli spazi e le maiuscole fanno parte della password. La lunghezza da sola non identifica il valore.
24. **D. Controlli comunque presenza, tipo e campi vuoti** — Una richiesta può essere costruita separatamente. Metodo e attributi HTML non sostituiscono i controlli PHP.
25. **D. Nel corpo della risposta, cercando il testo della scheda** — Il corpo mostra ciò che il server ha inviato. Colori, campo Password e intestazione del metodo non permettono di sapere se il testo è incluso.
26. **A. Controllare che sia una stringa e codificarla con `htmlspecialchars()`** — L’escaping rende adatte le virgolette e gli altri caratteri speciali al contesto HTML. Il cast cambia il dato e codificare un altro campo non protegge lo username.
27. **D. «Username o password non validi»** — Il messaggio comune descrive il risultato. Gli altri casi divulgano informazioni che il login non deve inviare.
28. **A. Invii i medesimi campi agli endpoint previsti e confronti codice e contenuto** — Il confronto ha senso mantenendo costanti i dati e controllando le risposte ai rispettivi POST.
29. **C. Il form iniziale** — Il GET è una nuova richiesta. In questo laboratorio la scheda è il risultato del POST valido e i dati precedenti non vengono riproposti.
30. **C. Provare entrambe le coppie corrette e le due coppie incrociate** — Le prove positive mostrano la scheda prevista per ogni account. Le prove incrociate mostrano che ogni password deve corrispondere al proprio username.

[Torna al quiz](README.md) · [Indice del capitolo](../../04-Accesso_a_pagina_riservata.md)
