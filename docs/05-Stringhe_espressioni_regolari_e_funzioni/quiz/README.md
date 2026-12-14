# Quiz di autovalutazione

Scegli una risposta per ogni domanda. Poi consulta le [soluzioni commentate](soluzioni.md).

## Concetti

### 1. Che cosa conta `strlen()` in una stringa UTF-8?

- A. I byte
- B. Le parole
- C. Le righe
- D. I caratteri

### 2. Quale sintassi scrive un testo su più righe senza interpretare variabili né sequenze di escape?

- A. Concatenazione con `.`
- B. Doppi apici
- C. Nowdoc
- D. Heredoc

### 3. Quale operatore concatena due stringhe in PHP?

- A. `&`
- B. `.`
- C. `,` dentro un'espressione
- D. `+`

### 4. Perché nella validazione si confrontano le stringhe con `===` invece che con `==`?

- A. Perché `==` non funziona con UTF-8
- B. Perché `===` toglie gli spazi prima del confronto
- C. Perché `==` confronta come numeri le stringhe numeriche: `'1e3' == '1000'` è vero
- D. Perché `===` ignora maiuscole e minuscole

### 5. Che cosa fa il modificatore `u` in una regex PCRE?

- A. Ancora il pattern all'inizio e alla fine
- B. Permette commenti nel pattern
- C. Tratta pattern e testo come UTF-8
- D. Ignora maiuscole e minuscole

### 6. Perché come ancora finale si preferisce `\z` a `$`?

- A. Perché `\z` ignora gli spazi finali
- B. Perché `$` accetta anche un a capo finale
- C. Perché `\z` rende il pattern più veloce
- D. Perché `$` non esiste in PCRE

### 7. Che cosa restituisce `preg_match()` se il pattern contiene un errore di sintassi?

- A. `0`
- B. `false`, con un warning
- C. `null`
- D. `-1`

### 8. Con `declare(strict_types=1)`, che cosa succede chiamando `function f(int $x)` con l'argomento `'5'`?

- A. Viene lanciato un `TypeError`
- B. La funzione riceve 0
- C. PHP emette un warning e continua
- D. La funzione riceve l'intero 5

### 9. Che cosa deve contenere un file usato come libreria di funzioni?

- A. Solo definizioni di funzioni e costanti, senza output
- B. Il tag di chiusura `?>` alla fine
- C. Gli `echo` che mostrano i risultati
- D. Funzioni e l'HTML della pagina

### 10. Secondo la regola «prima elabora, poi mostra», dove si chiama `http_response_code()`?

- A. Nel template, vicino al messaggio d'errore
- B. Nella parte di elaborazione, prima di qualsiasi output
- C. In qualsiasi punto: PHP lo sposta all'inizio
- D. Dopo il tag `</html>`

## Lettura del codice

### 11. Con `$nome = 'Ada';`, che cosa stampa `echo 'Ciao $nome\n';`?

- A. `Ciao $nome\n`
- B. Un errore di sintassi
- C. `Ciao Ada\n`
- D. `Ciao Ada` seguito da un a capo

### 12. Che cosa stampa `var_dump(mb_strlen('città'));`?

- A. `bool(false)`
- B. `int(6)`
- C. `int(5)`
- D. `int(4)`

### 13. Che cosa stampa `echo 'Totale: ' . 2 + 3;` in PHP 8?

- A. Un `TypeError`
- B. `5`
- C. `Totale: 23`
- D. `Totale: 5`

### 14. Che cosa stampa `var_dump('abc' == 0);` in PHP 8?

- A. Un `TypeError`
- B. `int(0)`
- C. `bool(false)`
- D. `bool(true)`

### 15. Che cosa stampa `var_dump(strpos('ada@x.it', 'a') == false);`?

- A. `NULL`
- B. `bool(true)`
- C. `bool(false)`
- D. `int(0)`

### 16. Che cosa restituisce `preg_match('/^[0-9]{5}$/', "20121\n")`?

- A. `0`
- B. `false`
- C. `5`
- D. `1`

### 17. Che cosa restituisce `explode(',', '')`?

- A. `null`
- B. Un array con un elemento vuoto: `['']`
- C. `false`
- D. Un array vuoto: `[]`

### 18. Con `function f(int $n = 2): int { return $n * 10; }`, che cosa stampa `echo f() + f(3) + f(n: 1);`?

- A. `50`
- B. `60`
- C. Un errore per l'argomento nominato
- D. `40`

### 19. Che cosa stampa questo codice? `$m = 3; $per = fn($x) => $x * $m; $m = 10; echo $per(2);`

- A. `20`
- B. Un warning per variabile non definita
- C. `0`
- D. `6`

### 20. Con `function conta(): int { static $n = 0; return ++$n; }`, che cosa stampa `conta(); conta(); echo conta();`?

- A. `2`
- B. `0`
- C. `3`
- D. `1`

## Diagnosi e applicazione

### 21. `strtoupper('perché')` restituisce `PERCHé`. Quale funzione usi?

- A. `mb_strtoupper()`
- B. `htmlspecialchars()`
- C. `ucfirst()`
- D. `strtolower()`

### 22. Un nome copiato da una pagina web termina con uno spazio non separabile che `trim()` non toglie. Che cosa usi?

- A. `preg_replace('/^\s+|\s+$/u', '', $nome)`
- B. `strip_tags($nome)`
- C. `str_pad($nome, 0)`
- D. `ltrim($nome)`

### 23. Quale pattern controlla correttamente un CAP di 5 cifre?

- A. `/^[0-9]{5}\z/`
- B. `/^[0-9]{3,5}\z/`
- C. `/^\d+$/`
- D. `/[0-9]{5}/`

### 24. `preg_match('/^\d{2}/\d{2}$/', $data)` produce il warning «Unknown modifier». Perché?

- A. Le graffe vanno precedute da `\`
- B. `\d` non esiste in PCRE
- C. Manca il modificatore `u`
- D. La `/` interna chiude il pattern: va scritta `\/` oppure si cambia delimitatore

### 25. Dentro una funzione, `$limite` del programma principale produce `Warning: Undefined variable`. Qual è la soluzione migliore?

- A. Scrivere `global $limite;`
- B. Leggere `$GLOBALS['limite']`
- C. Passare il valore come parametro della funzione
- D. Dichiarare `static $limite;`

### 26. Compare `Fatal error: Cannot redeclare erroreCap()`. Qual è la causa più probabile?

- A. La funzione contiene un errore di sintassi
- B. La libreria è stata inclusa due volte con `require`: va usato `require_once`
- C. Manca `declare(strict_types=1)`
- D. La funzione non ha l'istruzione `return`

### 27. Una funzione deve restituire il messaggio d'errore oppure indicare che non ci sono errori. Quale firma è più adatta?

- A. `function erroreCap(string $cap): void`
- B. `function erroreCap($cap)` che stampa il messaggio con `echo`
- C. `function erroreCap(string &$cap): bool`
- D. `function erroreCap(string $cap): ?string`

### 28. Una pagina dovrebbe rispondere 400, ma il browser riceve 200 e nel log compare «headers already sent». Qual è la causa?

- A. La pagina usa `ob_start()`
- B. Manca `declare(strict_types=1)`
- C. Manca `htmlspecialchars()` sui valori
- D. Il codice stampa HTML prima di chiamare `http_response_code()`

### 29. In un layout, `<?= $contenuto ?>` è l'unica stampa senza `h()`. Quando è corretto?

- A. Quando `$contenuto` contiene HTML prodotto da `vista()`, mai un dato ricevuto
- B. Quando il dato arriva da `$_POST` già validato
- C. Sempre, perché il layout è sicuro
- D. Mai: va sempre codificato anche l'HTML delle viste

### 30. Vuoi passare a un template solo le variabili necessarie e ottenere il suo HTML come stringa. Quali strumenti usi, dentro una funzione?

- A. `header()` e `exit`
- B. `include` seguito da `echo`
- C. `eval()` sul contenuto del template
- D. `extract()` per le variabili e `ob_start()` / `ob_get_clean()` per catturare l'output

[Indice del capitolo](../README.md)
