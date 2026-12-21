# 09 — PHP da riga di comando

Finora abbiamo eseguito PHP attraverso un server web: il browser invia una
richiesta, il server la passa all'interprete e restituisce l'HTML prodotto.
Lo stesso interprete si può però usare anche **direttamente dal terminale**,
senza browser e senza server. È il modo più rapido per provare
un'istruzione, controllare la sintassi di un file, avviare il server di
sviluppo o scrivere piccoli programmi di utilità.

**Obiettivi.** Al termine della guida saprai:

- spiegare che cos'è la riga di comando e in che cosa l'interfaccia CLI di PHP differisce da quella web;
- verificare versione, configurazione ed estensioni dell'interprete;
- eseguire script e frammenti di codice con `php`, `php -r` e `php -a`;
- leggere argomenti e opzioni con `$argv`, `$argc` e `getopt()`;
- usare standard input, standard output, standard error e il codice di uscita;
- controllare la sintassi con `php -l` e modificare la configurazione per un solo comando;
- avviare il server web integrato, anche con uno script *router*.

## 1. Perché usare PHP dal terminale

La **riga di comando** (o *command line*) è un'interfaccia testuale: scrivi un
comando, premi Invio e leggi il risultato. Il programma che interpreta i
comandi si chiama **shell**: Bash su Linux e nei Codespaces, Zsh su macOS,
PowerShell o il Prompt dei comandi su Windows.

PHP comunica con l'ambiente che lo esegue attraverso una **SAPI** (*Server
Application Programming Interface*). Il linguaggio è lo stesso, ma l'ingresso
e l'uscita cambiano:

| SAPI | Chi avvia PHP | Da dove arriva l'input | Dove va l'output |
|---|---|---|---|
| `cli` | Tu, dal terminale | Argomenti del comando e tastiera | Terminale |
| `fpm-fcgi` | PHP-FPM, su richiesta di Apache o Nginx | Richiesta HTTP | Risposta HTTP al browser |
| `apache2handler` | Il modulo PHP dentro Apache | Richiesta HTTP | Risposta HTTP al browser |
| `cli-server` | Il server integrato `php -S` | Richiesta HTTP | Risposta HTTP al browser |

Usi tipici della CLI:

| Attività | Comando di esempio |
|---|---|
| Conoscere l'interprete installato | `php --version` |
| Provare una funzione | `php -r 'echo strlen("città"), PHP_EOL;'` |
| Eseguire uno script | `php ciao.php` |
| Controllare la sintassi prima di pubblicare | `php -l index.php` |
| Avviare il server di sviluppo | `php -S localhost:8000 -t www` |
| Automatizzare operazioni (backup, importazioni, invio di email programmato) | `php script/backup.php` |

Anche strumenti come Composer, che incontreremo più avanti, sono programmi PHP
eseguiti dalla riga di comando.

## 2. Il terminale in breve

Il terminale lavora sempre in una **cartella corrente**: i percorsi relativi,
come `www/index.php`, partono da lì. Prima di eseguire un comando controlla
dove ti trovi.

| Operazione | Bash (Linux, macOS, Codespaces) | PowerShell (Windows) |
|---|---|---|
| Mostrare la cartella corrente | `pwd` | `pwd` oppure `Get-Location` |
| Elencare i file | `ls` | `ls` oppure `dir` |
| Entrare in una cartella | `cd www` | `cd www` |
| Tornare alla cartella superiore | `cd ..` | `cd ..` |
| Trovare il programma `php` | `which php` | `Get-Command php` |
| Interrompere un comando | `Ctrl+C` | `Ctrl+C` |

Due scorciatoie fanno risparmiare tempo ed errori: il tasto **Tab** completa
nomi di file e cartelle, la **freccia su** richiama i comandi precedenti.

Se il terminale risponde `php: command not found` (oppure «Termine 'php' non
riconosciuto» in PowerShell), l'interprete non è installato oppure la sua
cartella non è nella variabile d'ambiente **PATH**, l'elenco di cartelle in
cui la shell cerca i programmi. Con XAMPP su Windows l'eseguibile si trova di
solito in `C:\xampp\php\php.exe`: puoi richiamarlo con il percorso completo
oppure aggiungere `C:\xampp\php` al PATH di sistema e aprire un nuovo terminale.

## 3. Conoscere l'interprete

Questi comandi non eseguono script: descrivono l'interprete che stai usando.

```bash
php --version          # oppure php -v: versione e data di compilazione
php --ini              # php.ini caricato e file .ini aggiuntivi
php -m                 # moduli (estensioni) caricati
php --ri mbstring      # configurazione di una singola estensione
php -i                 # l'equivalente testuale di phpinfo()
php -h                 # elenco delle opzioni
```

L'output di `php -i` è lungo: conviene filtrarlo.

```bash
php -i | grep -i timezone                 # Bash
php -i | Select-String timezone           # PowerShell
```

Il simbolo `|` (**pipe**) passa l'output del primo comando come input del
secondo; ne riparleremo nella sezione 8.

Ricorda la lezione della [guida 03](03-configurazione_php_ini.md): questi
comandi descrivono l'interprete **CLI**. Il servizio web può usare un altro
`php.ini`, altre estensioni e perfino un'altra versione. Per il web la fonte
affidabile resta `phpinfo()` aperta dal browser.

## 4. Eseguire uno script

Crea il file `ciao.php` in una cartella di prova, **fuori da `www`**:

```php
<?php
echo "Ciao dal terminale!" . PHP_EOL;
echo 'Interfaccia (SAPI): ' . PHP_SAPI . PHP_EOL;
echo 'Versione di PHP: ' . PHP_VERSION . PHP_EOL;
```

Eseguilo dalla stessa cartella:

```bash
php ciao.php
```

```text
Ciao dal terminale!
Interfaccia (SAPI): cli
Versione di PHP: 8.3.x
```

Osserva tre dettagli:

- non serve HTML: il terminale mostra il testo così com'è;
- `PHP_EOL` è il **fine riga** del sistema operativo (`\n` su Linux e macOS,
  `\r\n` su Windows). Senza un a capo finale il prompt della shell
  comparirebbe attaccato all'output;
- la costante `PHP_SAPI` vale `cli`: lo script sa di essere eseguito dal terminale.

Rispetto a una pagina web cambiano alcune condizioni:

| Aspetto | Esecuzione web | Esecuzione CLI |
|---|---|---|
| Input | `$_GET`, `$_POST`, `$_COOKIE` | `$argv`, opzioni, tastiera (`STDIN`) |
| Output | Corpo della risposta HTTP | Terminale (`STDOUT`) |
| Intestazioni HTTP e cookie (`header()`, `setcookie()`) | Inviati al browser | Nessun browser: non vengono inviati |
| `max_execution_time` | Di solito 30 secondi | `0`: nessun limite |
| Cartella corrente | Di norma quella dello script | Quella del terminale |
| Errori | Pagina o log del server | Terminale |

La riga sulla cartella corrente spiega un errore frequente: `include
'config.php'` funziona nel browser ma non dal terminale, se lanci lo script
da un'altra cartella. Per includere un file vicino allo script usa
`__DIR__`, la cartella del file corrente:

```php
require __DIR__ . '/config.php';
```

## 5. Codice al volo: `php -r` e `php -a`

L'opzione `-r` (*run*) esegue il codice scritto subito dopo, **senza** il tag
`<?php`:

```bash
php -r 'echo "Ciao\n";'
php -r 'echo strlen("città"), PHP_EOL;'         # 6: strlen conta i byte
php -r 'var_dump(intdiv(17, 5), 17 % 5);'
```

Racchiudi il codice tra **apici singoli**: in Bash le virgolette doppie
farebbero interpretare `$nome` alla shell prima che arrivi a PHP. In
PowerShell valgono le stesse regole di base, mentre nel vecchio Prompt dei
comandi (`cmd.exe`) si usano le virgolette doppie all'esterno e gli apici
singoli all'interno:

```bat
php -r "echo 'Ciao', PHP_EOL;"
```

Per più istruzioni di seguito è comoda la **shell interattiva**:

```text
$ php -a
Interactive shell

php > $prezzo = 12.5;
php > echo $prezzo * 3, PHP_EOL;
37.5
php > exit
```

Ogni riga viene eseguita appena premi Invio e le variabili restano disponibili
fino all'uscita (`exit` oppure `Ctrl+D`). La shell interattiva richiede
l'estensione *readline*, presente nella maggior parte delle installazioni
(verifica con `php -m`); se manca, `php -a` termina con un errore e puoi
usare `php -r` o un piccolo file.

## 6. Passare argomenti: `$argv` e `$argc`

Le parole scritte dopo il nome dello script diventano **argomenti**. PHP li
raccoglie nell'array `$argv`: l'elemento `0` è il nome dello script, gli altri
sono gli argomenti, sempre come **stringhe**. `$argc` ne contiene il numero.

```php
<?php
declare(strict_types=1);

// Uso: php somma.php NUMERO NUMERO ...
if ($argc < 3) {
    fwrite(STDERR, "Uso: php {$argv[0]} NUMERO NUMERO ..." . PHP_EOL);
    exit(1);
}

$numeri = array_slice($argv, 1);   // scarta il nome dello script
foreach ($numeri as $n) {
    if (!is_numeric($n)) {
        fwrite(STDERR, "Non è un numero: $n" . PHP_EOL);
        exit(2);
    }
}

echo array_sum(array_map('floatval', $numeri)) . PHP_EOL;
```

```text
$ php somma.php 3 4.5 10
17.5
$ php somma.php 3
Uso: php somma.php NUMERO NUMERO ...
$ php somma.php 3 tre
Non è un numero: tre
```

Per `php somma.php 3 4.5 10` l'array è `['somma.php', '3', '4.5', '10']` e
`$argc` vale 4. Gli argomenti sono separati da spazi: per passare un testo
che contiene spazi racchiudilo tra virgolette, come in `php saluta.php
--nome "Grace Hopper"`.

Come per i dati di un form, gli argomenti vanno **validati**: chi esegue lo
script può scrivere qualsiasi cosa.

### Il codice di uscita

`exit(1)` termina lo script e comunica alla shell un **codice di uscita**
(*exit status*): `0` significa successo, un valore diverso da zero indica un
errore. Il codice dell'ultimo comando si legge così:

```bash
php somma.php 3 tre
echo $?                 # Bash: 2
```

```powershell
php somma.php 3 tre
$LASTEXITCODE           # PowerShell: 2
```

Gli altri programmi usano questo numero per decidere se proseguire: per
esempio, in Bash `php -l index.php && echo "Pronto"` stampa «Pronto» solo se
il controllo è riuscito.

## 7. Opzioni con nome: `getopt()`

Quando gli argomenti diventano molti, la loro posizione è difficile da
ricordare. Le **opzioni** hanno un nome: brevi (`-m`) o lunghe (`--nome=Ada`).
La funzione `getopt()` le legge al posto tuo.

```php
<?php
declare(strict_types=1);

// Uso: php saluta.php --nome=Ada [--volte=N] [-m]
$opzioni = getopt('m', ['nome:', 'volte:']);

if (!isset($opzioni['nome'])) {
    fwrite(STDERR, 'Manca --nome. Esempio: php saluta.php --nome=Ada --volte=2' . PHP_EOL);
    exit(1);
}

$saluto = "Ciao, {$opzioni['nome']}!";
if (isset($opzioni['m'])) {        // opzione senza valore: vale false
    $saluto = strtoupper($saluto);
}

$volte = (int) ($opzioni['volte'] ?? 1);
for ($i = 1; $i <= $volte; $i++) {
    echo $saluto . PHP_EOL;
}
```

```text
$ php saluta.php --nome=Ada --volte=2
Ciao, Ada!
Ciao, Ada!
$ php saluta.php --nome "Grace Hopper" -m
CIAO, GRACE HOPPER!
```

Il primo argomento elenca le opzioni brevi, il secondo quelle lunghe. Il
suffisso indica se l'opzione richiede un valore:

| Dichiarazione | Significato | Esempio d'uso |
|---|---|---|
| `'m'` | Opzione senza valore | `-m` |
| `'nome:'` | Valore obbligatorio | `--nome=Ada` oppure `--nome Ada` |
| `'volte::'` | Valore facoltativo, solo attaccato | `--volte=3` |

`getopt()` restituisce un array associativo con le sole opzioni presenti;
un'opzione senza valore vale `false`, perciò si controlla con `isset()` e
non con `if ($opzioni['m'])`. La lettura si ferma al primo argomento che non è
un'opzione: in `php saluta.php --nome=Ada x --volte=3` l'opzione `--volte`
viene ignorata.

## 8. Standard input, output ed errore

Ogni programma avviato dal terminale riceve tre **flussi** (*stream*) di
testo, che in PHP CLI sono disponibili come costanti:

| Costante | Flusso | Collegato per default a |
|---|---|---|
| `STDIN` | Standard input | Tastiera |
| `STDOUT` | Standard output | Schermo; `echo` scrive qui |
| `STDERR` | Standard error | Schermo, ma separato dall'output |

### Leggere dalla tastiera

```php
<?php
declare(strict_types=1);

echo 'Come ti chiami? ';
$nome = trim((string) fgets(STDIN));

echo 'Quanti anni hai? ';
$anni = filter_var(trim((string) fgets(STDIN)), FILTER_VALIDATE_INT);

if ($nome === '' || $anni === false) {
    fwrite(STDERR, 'Dati non validi.' . PHP_EOL);
    exit(1);
}

echo "Ciao $nome, tra dieci anni avrai " . ($anni + 10) . ' anni.' . PHP_EOL;
```

`fgets(STDIN)` attende una riga e la restituisce **compreso** l'a capo
finale, che `trim()` elimina. Se l'input termina, restituisce `false`: il cast
`(string)` lo trasforma in una stringa vuota. In alternativa
`readline('Come ti chiami? ')` mostra la domanda e restituisce la riga già
senza a capo, ma richiede l'estensione *readline*.

### Redirezione e pipe

La shell può collegare i flussi a file o ad altri programmi, senza modificare
lo script:

| Sintassi | Effetto | Esempio |
|---|---|---|
| `> file` | Scrive lo standard output in un file (lo sovrascrive) | `php somma.php 1 2 > risultato.txt` |
| `>> file` | Aggiunge in fondo al file | `php somma.php 5 5 >> risultato.txt` |
| `2> file` | Scrive lo standard error in un file | `php somma.php 1 x 2> errori.log` |
| `< file` | Legge lo standard input da un file | `php conta.php < testo.txt` |
| `a \| b` | L'output di `a` diventa l'input di `b` | `cat testo.txt \| php conta.php` |

Ecco perché i messaggi d'errore vanno su `STDERR`: se l'output è rediretto in
un file, l'errore resta visibile sullo schermo e non sporca i risultati.

Lo script seguente legge tutto lo standard input, riga per riga, e conta righe
e parole:

```php
<?php
declare(strict_types=1);

// Legge un testo dallo standard input e conta righe e parole.
$righe = 0;
$parole = 0;

while (($riga = fgets(STDIN)) !== false) {
    $righe++;
    $parole += count(preg_split('/\s+/', trim($riga), -1, PREG_SPLIT_NO_EMPTY));
}

echo "Righe: $righe" . PHP_EOL;
echo "Parole: $parole" . PHP_EOL;
```

```text
$ printf 'Il gatto dorme\nsul divano\n\n  rosso  \n' | php conta.php
Righe: 4
Parole: 6
```

Il ciclo termina quando `fgets()` restituisce `false`, cioè alla fine del
file. Se avvii `php conta.php` senza redirezione, lo script legge dalla
tastiera: scrivi alcune righe e chiudi l'input con `Ctrl+D` (Linux, macOS)
oppure `Ctrl+Z` seguito da Invio (Windows).

## 9. Controllare la sintassi: `php -l`

`php -l` (*lint*) analizza un file **senza eseguirlo** e segnala gli errori di
sintassi:

```text
$ php -l index.php
No syntax errors detected in index.php
$ php -l rotto.php
PHP Parse error:  syntax error, unexpected token "echo", expecting "," or ";" in rotto.php on line 3
Errors parsing rotto.php
```

Il messaggio indica la riga 3, ma il punto e virgola mancante è alla fine
della riga 2: PHP si accorge dell'errore solo quando incontra il token
successivo. Per controllare tutti i file di una cartella:

```bash
find www -name '*.php' -exec php -l {} \;                       # Bash
```

```powershell
Get-ChildItem www -Recurse -Filter *.php | ForEach-Object { php -l $_.FullName }
```

`php -l` trova solo gli errori di **sintassi**: una variabile non definita,
una funzione chiamata con argomenti sbagliati o una query errata emergono
soltanto durante l'esecuzione.

## 10. Cambiare la configurazione per un solo comando

Tre opzioni agiscono sulla configurazione senza modificare `php.ini`:

| Opzione | Effetto | Esempio |
|---|---|---|
| `-d direttiva=valore` | Imposta una direttiva solo per questo comando | `php -d date.timezone=Europe/Rome ciao.php` |
| `-c percorso` | Usa un altro `php.ini` (o la cartella che lo contiene) | `php -c ./php-laboratorio.ini ciao.php` |
| `-n` | Non carica alcun `php.ini` | `php -n -r 'var_dump(php_ini_loaded_file());'` |

```text
$ php -r 'echo date_default_timezone_get(), PHP_EOL;'
UTC
$ php -d date.timezone=Europe/Rome -r 'echo date_default_timezone_get(), PHP_EOL;'
Europe/Rome
```

Il primo risultato dipende dal tuo `php.ini`. Con `-d` puoi provare l'effetto
di un'impostazione prima di modificarla in modo permanente, come descritto
nella [guida 03](03-configurazione_php_ini.md). Con `-n` vengono saltati anche
i file che caricano le estensioni: alcune funzioni potrebbero non essere
disponibili.

## 11. Il server web integrato

Il comando usato fin dal primo capitolo avvia un piccolo server HTTP scritto
in PHP:

```bash
php -S localhost:8000 -t www
```

| Parte | Significato |
|---|---|
| `-S localhost:8000` | Indirizzo e porta di ascolto. `0.0.0.0` accetta connessioni da altre macchine o dall'inoltro di Codespaces |
| `-t www` | Cartella pubblica (*document root*) |

Il terminale resta occupato e mostra una riga per ogni richiesta, con il
codice di stato: è il **log** del server.

```text
[Mon Dec 21 14:15:53 2026] 127.0.0.1:37012 [200]: GET /
[Mon Dec 21 14:15:53 2026] 127.0.0.1:37014 [404]: GET /nulla.php - No such file or directory
```

Gli errori PHP delle pagine compaiono nello stesso terminale. Per fermare il
server premi `Ctrl+C`; per lavorare su altri comandi nel frattempo apri un
secondo terminale.

### Uno script router

Dopo la cartella puoi indicare uno script **router**, eseguito per ogni
richiesta. Se restituisce `false`, il server serve normalmente il file
richiesto; altrimenti la risposta è quella prodotta dallo script.

```php
<?php
// Con il server integrato, uno script "router" riceve ogni richiesta.
$percorso = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

if ($percorso === '/ping') {
    header('Content-Type: text/plain; charset=UTF-8');
    echo 'pong';
    return true;     // richiesta gestita
}
return false;        // il server serve il file richiesto, se esiste
```

```bash
php -S localhost:8000 -t www router.php
```

Ora `http://localhost:8000/ping` risponde `pong`, mentre gli altri indirizzi
funzionano come prima. È lo stesso principio del *front controller* usato dai
framework, che incontrerai nei capitoli sulle API.

Il server integrato elabora una richiesta alla volta e non offre le protezioni
di Apache o Nginx: il [manuale PHP](https://www.php.net/manual/en/features.commandline.webserver.php)
ricorda che è pensato per sviluppo e prove, **non** per la produzione.

## 12. Script eseguibili su Linux e macOS

Su Linux e macOS uno script può diventare un comando autonomo. La prima riga,
detta **shebang**, indica quale interprete usare:

```php
#!/usr/bin/env php
<?php
echo "Sono uno script eseguibile" . PHP_EOL;
```

```bash
chmod +x ora        # rende eseguibile il file "ora"
./ora
```

`/usr/bin/env php` cerca `php` nel PATH, così lo script funziona anche se
l'interprete è installato in cartelle diverse. PHP riconosce lo shebang e
non lo stampa. Su Windows la riga viene ignorata e lo script si avvia sempre
con `php ora`.

## 13. Uno script, due interfacce

A volte lo stesso file deve funzionare sia dal browser sia dal terminale.
`PHP_SAPI` permette di scegliere il comportamento:

```php
<?php
if (PHP_SAPI === 'cli') {
    echo 'Eseguito dal terminale' . PHP_EOL;
} else {
    echo '<p>Eseguito dal server web</p>';
}
```

Al contrario, gli script pensati **solo** per il terminale (manutenzione,
importazioni, backup) non devono essere raggiungibili da un URL: tienili fuori
dalla cartella pubblica `www`, per esempio in una cartella `script/` del
progetto. Le costanti `STDIN`, `STDOUT` e `STDERR` esistono solo nella CLI: in
una pagina web usarle provoca un errore.

## Riepilogo dei comandi

| Comando | Uso |
|---|---|
| `php --version` | Versione dell'interprete CLI |
| `php --ini` | `php.ini` e file aggiuntivi caricati |
| `php -m` | Estensioni caricate |
| `php -i` | Configurazione completa, come `phpinfo()` |
| `php file.php arg1 arg2` | Esegue uno script con argomenti |
| `php -r 'codice'` | Esegue codice senza file |
| `php -a` | Shell interattiva |
| `php -l file.php` | Controllo della sintassi |
| `php -d direttiva=valore` | Configurazione per un solo comando |
| `php -c file.ini` / `php -n` | Altro `php.ini` / nessun `php.ini` |
| `php -S host:porta -t cartella [router.php]` | Server web integrato |

> [!TIP] **Best practice**
> - Esegui `php -l` su ogni file modificato prima di pubblicarlo o di fare commit.
> - Scrivi i messaggi d'errore su `STDERR` e termina con un codice di uscita diverso da zero.
> - Valida argomenti e input da tastiera come faresti con i dati di un form.
> - Usa `__DIR__` per includere i file: lo script funzionerà da qualsiasi cartella corrente.
> - Tieni gli script da terminale fuori dalla cartella pubblica `www`.

> [!NOTE] **Tip & Trick**
> - `php -r` è il modo più rapido per controllare il risultato di una funzione: `php -r 'var_dump(trim("  a  "));'`.
> - `php -i | grep nome` (o `Select-String` in PowerShell) trova subito una direttiva.
> - Con `php -d display_errors=stderr` gli avvisi vanno su standard error e non finiscono nei file in cui redirigi l'output.
> - `Tab` completa i nomi dei file, la freccia su richiama i comandi già scritti.

> [!WARNING] **Errori comuni**
> - Scrivere `<?php` dentro `php -r`: il codice va scritto senza tag.
> - Usare le virgolette doppie in Bash con `php -r`: la shell sostituisce `$variabile` prima di PHP.
> - Dimenticare che `$argv[0]` è il nome dello script e che gli argomenti sono stringhe.
> - Controllare un'opzione senza valore con `if ($opzioni['m'])`: vale `false`, quindi serve `isset()`.
> - Credere che `php --ini` o `php -m` descrivano anche il server web: descrivono solo la CLI.
> - Lanciare lo script da un'altra cartella e vedere fallire un `include` con percorso relativo.
> - Usare `php -S` per pubblicare un sito in produzione.

## Attività

1. Esegui `php --version`, `php --ini` e `php -m` e confronta i risultati con
   la pagina `phpinfo()` del tuo ambiente web. Annota almeno una differenza,
   oppure spiega perché non ce ne sono.
2. Prevedi l'output di `php -r 'var_dump("10" == "1e1", "abc" == 0);'`, poi
   eseguilo e spiega il risultato.
3. Crea `somma.php` ed eseguilo con argomenti corretti e sbagliati. Dopo ogni
   esecuzione leggi il codice di uscita con `echo $?` o `$LASTEXITCODE`.
4. Modifica `saluta.php` aggiungendo l'opzione `--saluto` (per esempio
   `--saluto=Buongiorno`) con valore predefinito `Ciao`.
5. Scrivi `media.php`, che legge da `STDIN` un numero per riga, ignora le
   righe vuote, segnala su `STDERR` le righe non numeriche e stampa la media.
   Provalo con `php media.php < voti.txt` e con `php media.php < voti.txt > media.txt`:
   dove compaiono i messaggi di errore nel secondo caso?
6. Introduci un errore di sintassi in una copia di una pagina del corso,
   individuane la riga con `php -l` e correggilo.
7. Avvia il server integrato con lo script router della sezione 11 e verifica
   nel log del terminale le richieste a `/`, `/ping` e a una pagina inesistente.

---

[Guida precedente: Altre soluzioni online](08-altre_soluzioni_online.md) · [Indice del capitolo](README.md) · [Indice del corso](../README.md)
