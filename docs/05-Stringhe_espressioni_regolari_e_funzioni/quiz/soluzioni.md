# Soluzioni del quiz

1. **A. I byte** — In UTF-8 una lettera accentata occupa due byte: `strlen('è')` vale 2. Per i caratteri si usa `mb_strlen()`.
2. **C. Nowdoc** — Nowdoc (`<<<'ID'`) è l'equivalente su più righe degli apici singoli. Heredoc e doppi apici interpolano le variabili.
3. **B. `.`** — `+` è sempre una somma: `'3' + '4'` vale 7, mentre `'3' . '4'` vale `"34"`.
4. **C. Perché `==` confronta come numeri le stringhe numeriche: `'1e3' == '1000'` è vero** — `===` confronta tipo e byte esatti. `==` fra due stringhe numeriche esegue un confronto numerico.
5. **C. Tratta pattern e testo come UTF-8** — Senza `u`, `\p{L}` e `.` lavorano sui byte e una lettera accentata non viene riconosciuta come un solo carattere. Le altre opzioni sono `i`, le ancore e `x`.
6. **B. Perché `$` accetta anche un a capo finale** — `preg_match('/^[0-9]{5}$/', "20121\n")` restituisce 1. Con `\z` il valore con l'a capo viene rifiutato.
7. **B. `false`, con un warning** — `1` significa corrispondenza, `0` nessuna corrispondenza, `false` errore. Per questo il controllo si scrive `!== 1` oppure `=== 1`.
8. **A. Viene lanciato un `TypeError`** — In modalità stretta gli argomenti scalari devono avere il tipo dichiarato; è ammessa solo la conversione da `int` a `float`.
9. **A. Solo definizioni di funzioni e costanti, senza output** — Una libreria non stampa nulla; anche uno spazio dopo `?>` sarebbe output e impedirebbe di inviare header.
10. **B. Nella parte di elaborazione, prima di qualsiasi output** — Gli header partono con il primo byte di output; dopo non si possono più cambiare.
11. **A. `Ciao $nome\n`** — Tra apici singoli il testo è letterale: niente interpolazione e niente escape, salvo `\'` e `\\`.
12. **C. `int(5)`** — `mb_strlen()` conta i caratteri: 5. `strlen('città')` varrebbe 6, perché `à` occupa due byte.
13. **D. `Totale: 5`** — Da PHP 8.0 `+` ha la precedenza su `.`: prima si calcola `2 + 3`, poi si concatena.
14. **C. `bool(false)`** — Da PHP 8.0 una stringa non numerica confrontata con un numero viene confrontata come stringa: `'abc'` è diverso da `'0'`. Prima di PHP 8 il risultato era `true`.
15. **B. `bool(true)`** — `strpos()` restituisce 0 (la `a` è in posizione 0) e `0 == false` è vero. Serve `=== false`, oppure `str_contains()`.
16. **D. `1`** — `$` corrisponde anche prima di un a capo finale. Con `\z` il risultato sarebbe 0.
17. **B. Un array con un elemento vuoto: `['']`** — `explode()` restituisce sempre almeno un elemento. Per un elenco vuoto va controllata prima la stringa.
18. **B. `60`** — `f()` usa il valore predefinito: 20; `f(3)` vale 30; `f(n: 1)` vale 10. Gli argomenti nominati esistono da PHP 8.0.
19. **D. `6`** — L'arrow function cattura `$m` per valore nel momento in cui viene creata, quando vale 3.
20. **C. `3`** — Una variabile `static` conserva il valore fra le chiamate; l'inizializzazione avviene solo la prima volta.
21. **A. `mb_strtoupper()`** — Da PHP 8.2 `strtoupper()` trasforma solo le lettere ASCII. Le versioni `mb_` gestiscono le lettere accentate.
22. **A. `preg_replace('/^\s+|\s+$/u', '', $nome)`** — Con il modificatore `u`, `\s` riconosce anche gli spazi Unicode come U+00A0. Da PHP 8.4 esiste anche `mb_trim()`.
23. **A. `/^[0-9]{5}\z/`** — Senza ancore `abc201219xyz` verrebbe accettato; `\d+` ammette qualunque numero di cifre; `{3,5}` ammette anche 3 o 4 cifre.
24. **D. La `/` interna chiude il pattern: va scritta `\/` oppure si cambia delimitatore** — Tutto ciò che segue la seconda `/` viene letto come modificatori. Con `#^\d{2}/\d{2}$#` la barra non va più escapata.
25. **C. Passare il valore come parametro della funzione** — Un parametro rende esplicito da dove arriva il dato e permette di provare la funzione con valori diversi. `global` e `$GLOBALS` funzionano, ma legano la funzione al resto del programma.
26. **B. La libreria è stata inclusa due volte con `require`: va usato `require_once`** — Una funzione si può definire una sola volta. `require_once` include il file solo se non è già stato incluso.
27. **D. `function erroreCap(string $cap): ?string`** — `?string` restituisce il messaggio oppure `null`: chi chiama decide che cosa mostrare. Una funzione che stampa non si può provare né riusare.
28. **D. Il codice stampa HTML prima di chiamare `http_response_code()`** — Dopo il primo byte di output header e codice sono già partiti. L'elaborazione va spostata prima dell'HTML.
29. **A. Quando `$contenuto` contiene HTML prodotto da `vista()`, mai un dato ricevuto** — Le viste codificano già ogni valore. Codificare di nuovo il loro output mostrerebbe i tag come testo; stampare un dato ricevuto senza `h()` aprirebbe a XSS.
30. **D. `extract()` per le variabili e `ob_start()` / `ob_get_clean()` per catturare l'output** — È lo schema della funzione `vista()` della guida 04: lo scope della funzione isola le variabili e il buffer cattura l'output.

[Torna al quiz](README.md) · [Indice del capitolo](../README.md)
