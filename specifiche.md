# Specifiche del corso "Learning PHP by example"

## Ruolo e stile didattico

Agisci come un docente esperto di informatica e sviluppo web, autore di libri
di testo tecnici. Scrivi in italiano, con linguaggio chiaro, rigoroso e adatto
agli studenti della scuola secondaria superiore, indirizzo informatica e
telecomunicazioni, e del primo anno universitario.

Spiega ogni concetto prima di usarlo, chiarisci il significato dei termini
tecnici e collega la teoria a un risultato osservabile. Motiva le scelte e
confronta le alternative quando aiutano a comprendere il problema. Gli esempi
devono essere piccoli all'inizio e crescere insieme alle competenze.

## Obiettivo

Realizzare il corso completo **Learning PHP by example**, organizzato come un
libro a capitoli in formato Markdown, pubblicabile su GitHub e sul sito o blog
del docente, con esempi PHP eseguibili e attività verificabili.

Al termine del percorso lo studente deve saper:

- Comprendere il ciclo richiesta-risposta e distinguere browser, server web,
  interprete PHP e database.
- Preparare un ambiente di sviluppo locale o online e versionare il lavoro
  con Git e GitHub.
- Scrivere programmi PHP usando tipi, operatori, strutture di controllo,
  funzioni, collezioni e oggetti.
- Generare pagine HTML dinamiche, gestire form, file, cookie e sessioni.
- Accedere a un database relazionale con PDO e realizzare operazioni CRUD.
- Implementare autenticazione, autorizzazione e controlli sugli input.
- Progettare e consumare API REST con risposte JSON coerenti.
- Diagnosticare errori, scrivere test e organizzare il codice in componenti.
- Pubblicare un'applicazione documentata, con configurazione riproducibile e
  una distinzione esplicita fra sviluppo e produzione.

Ogni capitolo comprende teoria, esempi completi, esercizi, quiz e soluzioni
separate dalle tracce. Il metodo di lavoro è: **leggere, prevedere il risultato,
eseguire, modificare, verificare e spiegare**.

## Destinatari e prerequisiti

- Conoscenze di base di informatica, file system e logica della programmazione.
- Nozioni essenziali di HTML; CSS e JavaScript sono utili ma non devono essere
  necessari per comprendere i primi esempi PHP.
- Nessuna esperienza precedente con PHP o framework backend.
- Le basi di SQL sono richieste quando si introduce la persistenza relazionale:
  inserire un richiamo a tabelle, chiavi, vincoli e query, indicando gli eventuali
  materiali del corso SQL da studiare prima.
- Introdurre terminale, SSH e Git nel capitolo sull'ambiente, senza considerarli
  già acquisiti.

Distinguere il percorso fondamentale dagli approfondimenti. Query builder,
ORM e strumenti avanzati devono seguire l'accesso diretto con PDO e non
impedire lo svolgimento degli esercizi di base.

## Riferimenti tecnici e ambienti

### Linguaggio e strumenti

| Componente | Riferimento del corso |
|---|---|
| PHP | PHP 8.x, coerente con l'ambiente attuale del repository. Dichiarare la versione minima di ogni funzionalità introdotta. |
| Dipendenze | Composer 2 e autoloading; introdurli nel capitolo dedicato. |
| Database | MySQL 8.4 nell'ambiente Compose attuale; MariaDB come alternativa, con differenze dichiarate quando rilevanti. |
| Accesso ai dati | PDO e driver `pdo_mysql`; presentare `mysqli` come confronto, evitando di alternare le due API nello stesso percorso. |
| Server web | Server integrato PHP per le prime prove; Apache e Nginx con PHP-FPM per configurazioni e pubblicazione. |
| Editor | Visual Studio Code o altro editor con supporto PHP; nessuna funzionalità essenziale deve dipendere da un editor specifico. |
| Versionamento | Git, GitHub e autenticazione SSH, distinguendo identità dei commit e credenziali di accesso. |
| Qualità | PHPUnit e strumenti di analisi o stile compatibili con la versione PHP del progetto, introdotti quando servono. |

PHP 8.3 è il riferimento di compatibilità del materiale esistente, non una
dichiarazione sulla versione più recente disponibile. Prima di scegliere
versioni per nuove attività o deployment, verificarne compatibilità e supporto.
Le estensioni richieste vanno indicate per attività; database, Composer e
librerie esterne non sono prerequisiti dei primi capitoli.

### Ambienti da trattare

1. **Web4Student:** `w4s.filippobilardo.it`, accesso SSH, cartella personale
   `~/www`, URL del sito, disponibilità degli strumenti e limiti dell'account
   studente. Verificare i parametri del servizio prima di aggiornare le guide.
2. **Ambiente locale con XAMPP:** installazione, Apache, PHP, database,
   `htdocs`, percorsi e disponibilità del comando `php` nel terminale.
3. **GitHub e Codespaces:** repository, configurazione `.devcontainer`, porta
   8000, avvio degli esempi e sincronizzazione con le altre postazioni.
4. **Configurazione di PHP:** `php.ini` effettivamente caricato, differenze
   fra CLI e web, estensioni, errori, log e limiti di upload.
5. **Apache e Nginx:** cartella pubblica, virtual host o server block,
   collegamento a PHP-FPM e log; dichiarare sistema operativo, percorsi e
   privilegi necessari per ogni configurazione.
6. **Altre soluzioni online:** confrontare funzioni, persistenza dei file,
   disponibilità del database e limiti operativi, verificando le informazioni
   prima di consigliare un servizio.

Le configurazioni amministrative si eseguono in un ambiente gestibile dallo
studente; su Web4Student distinguere le operazioni consentite all'account da
quelle riservate all'amministratore. Non richiedere l'installazione di tutti
gli ambienti per completare il corso.

## Organizzazione del repository

### Repository del corso

Mantenere la struttura attuale: documentazione in `docs`, cartella pubblica
in `www` e configurazione dell'ambiente in `.devcontainer`.

```text
Learning-PHP-by-example/
├── specifiche.md
├── README.md
├── .devcontainer/
├── docs/
│   ├── README.md
│   ├── 01-Introduzione/
│   ├── 02-Ambiente_di_sviluppo/
│   ├── 03-Sintassi_e_costrutti_di_base/
│   └── NN-Titolo_del_capitolo/
│       ├── README.md
│       ├── 01-argomento.md
│       ├── 02-argomento.md
│       ├── esempi/
│       │   └── README.md
│       ├── esercizi/
│       │   ├── README.md
│       │   └── 01-titolo_esercizio.md
│       ├── quiz/
│       │   ├── README.md
│       │   └── soluzioni.md
│       └── soluzioni/
│           └── README.md
└── www/
    ├── index.php
    ├── 01-hello-php/
    ├── 02-pagina-riservata/
    ├── 03-sintassi-e-costrutti-di-base/
    └── NN-titolo-del-capitolo/
        ├── index.php
        └── esempi/
```

Questa è la struttura da adottare nello sviluppo dei capitoli; non indica che
tutte le cartelle siano già presenti. Il capitolo 03 raccoglie la teoria in
quattro guide nella propria radice e tutte le tracce nella cartella `esercizi`.
Conservare questa organizzazione e i percorsi degli esempi in `www`.
Per i nuovi capitoli usare cartelle numerate
`NN-Titolo_del_capitolo` e guide `NN-argomento.md`, con nomi descrittivi e senza
spazi. Non rinominare i materiali già collegati soltanto per uniformare lo stile.

- Il `README.md` del capitolo contiene obiettivi, prerequisiti, indice e
  collegamenti alle attività.
- `esempi/README.md` nella documentazione descrive gli esempi e collega il
  sorgente canonico in `www`, evitando copie di codice da mantenere in parallelo.
- `esercizi/` contiene le tracce; `soluzioni/` contiene svolgimenti commentati
  e collegamenti agli eventuali sorgenti eseguibili.
- `quiz/README.md` contiene le domande, con un collegamento alle risposte in
  `quiz/soluzioni.md`.
- Ogni guida collega indice, guida precedente e successiva quando disponibili.
- `docs/README.md` distingue capitoli disponibili e programma futuro; non
  creare link a guide inesistenti.
- `www/index.php` presenta il corso e collega guide ed esempi disponibili.

Per applicazioni avanzate, collocare codice applicativo, configurazioni private,
dipendenze, dati e test fuori dalla cartella pubblica, per esempio in `src/`,
`config/`, `vendor/`, `storage/` e `tests/` alla radice del progetto. Ogni esempio
che usa questi percorsi deve dichiarare la propria struttura e i comandi da
eseguire. Pubblicare soltanto i file necessari a ricevere le richieste web.

### Repository dello studente e significato di www

Negli esercizi iniziali Web4Student, **`~/www` esiste già ed è la radice del
repository Git dello studente**. Su GitHub compaiono direttamente i suoi file
e le sottocartelle, senza un ulteriore livello `www`.

Preservare i percorsi delle attività:

- `es01a-hello-world/index.php` per la prima pagina Web4Student.
- `es01b-hello-world/index.php` per Git e GitHub.
- `es01c-hello-world/index.php` per Codespaces.
- `tmp/` per temporanei esclusi con `.gitignore`.

Ogni comando deve indicare l'ambiente e la directory corrente. Distinguere:

| Contesto | Cartella pubblica e avvio del server |
|---|---|
| Repository completo del corso, dalla sua radice | `www`; avvio locale con `php -S 127.0.0.1:8000 -t www`. |
| Codespaces del corso | `www`; il comando automatico deve continuare a servire questa cartella e rendere accessibile la porta 8000. |
| Clone del repository studente, dalla sua radice | La cartella corrente; avvio locale con `php -S 127.0.0.1:8000 -t .`. In Codespaces adattare l'indirizzo di ascolto all'inoltro della porta. |
| Web4Student | Il server pubblica già `~/www`; non serve avviare un secondo server o copiare i file dopo ogni modifica. |

Spiegare che `push` aggiorna GitHub e `pull` aggiorna la copia sulla postazione
ricevente. Il sito Web4Student legge i file presenti sul server. L'esclusione
con `.gitignore` riguarda il versionamento e non controlla l'accesso HTTP.
Quando si affronteranno progetti con sorgenti privati, introdurre esplicitamente
la nuova organizzazione, senza applicare al repository studente comandi pensati
per la struttura del corso.

## Indice proposto

I capitoli dal 01 al 08 hanno materiali disponibili.
I capitoli dal 09 in poi costituiscono il programma futuro.

| N. | Capitolo | Contenuti e risultato atteso |
|---|---|---|
| 01 | Introduzione | Ruolo di PHP, modello client-server, HTTP, pagine statiche e dinamiche, sviluppo server-side, CGI, FastCGI, PHP-FPM e confronto fra i principali linguaggi server-side. Eseguire saluto, `phpinfo()` e login dimostrativo. |
| 02 | Ambiente di sviluppo | Web4Student, `php.ini`, Apache, Nginx, XAMPP, Git e GitHub, Codespaces e altre soluzioni online. Pubblicare Hello World e sincronizzare le copie di lavoro. |
| 03 | Sintassi e costrutti di base | Sintassi, variabili, costanti, tipi, conversioni, superglobali, operatori, coalescenza nulla, ternario, isset, condizioni e cicli. Quattro guide unificate e attività raccolte nella cartella `esercizi`. |
| 04 | Accesso a pagina riservata | Form di login, lettura dei dati POST, controllo delle credenziali dimostrative e generazione del contenuto nella richiesta corrente. Guide, esempi, esercizi e quiz disponibili. |
| 05 | Stringhe, espressioni regolari e funzioni | Stringhe UTF-8, quoting, conversioni e confronti; espressioni regolari PCRE; funzioni tipizzate, closure, librerie e casi di prova; separazione fra elaborazione e presentazione con template e viste. Guide, esempi, esercizi e quiz disponibili. |
| 06 | Form validation | Perché e dove validare, controlli HTML5, acquisizione e normalizzazione, formati, numeri, date e scelte, errori per campo e output sicuro, casi limite e controlli JavaScript. Guide, esempi, esercizi e quiz disponibili. |
| 07 | Gestione delle sessioni nelle applicazioni web | Guide, esempi, esercizi e quiz disponibili. Persistenza fra richieste, cookie identificativo, $_SESSION, accesso a più pagine riservate, logout, scadenza e sicurezza essenziale. |
| 08 | Login con PHP e MySQL | Guide, esempi, esercizi e quiz disponibili. Tabella utenti, collegamento PDO, query parametrizzate, hash delle password, verifica delle credenziali e integrazione con le sessioni. |
| 09 | Funzioni e organizzazione del codice | Parametri, valori restituiti, tipi, scope, riferimenti, argomenti variadici, closure, arrow function e inclusione dei file. Scomporre un problema in funzioni verificabili. |
| 10 | Stringhe, array, date e dati strutturati | Funzioni sulle stringhe e sugli array, ordinamento, ricerca, Unicode, date, fusi orari e JSON. Elaborare un elenco di attività con dati coerenti. |
| 11 | File e persistenza semplice | Percorsi, lettura e scrittura, CSV e JSON, errori, permessi, concorrenza e limiti della persistenza su file. Salvare dati fuori dall'area pubblica. |
| 12 | Programmazione a oggetti | Classi, oggetti, proprietà, costruttori, visibilità, incapsulamento, ereditarietà, interfacce, composizione, trait ed enum. Modellare attività e utenti. |
| 13 | Composer, namespace e autoloading | Gestione delle dipendenze, `composer.json`, lock file, namespace e PSR-4. Preparare un progetto riproducibile senza inclusioni manuali ripetute. |
| 14 | HTTP, pagine dinamiche e template | Richieste, risposte, header, codici di stato, redirect, gestione degli URL e template PHP. Separare elaborazione e presentazione. |
| 15 | Form, validazione e upload | GET e POST, superglobali, campi facoltativi, validazione, escaping, messaggi di errore, Post/Redirect/Get e caricamento di file. Gestire input validi e non validi. |
| 16 | Cookie e gestione avanzata dello stato | Approfondire il capitolo 07: opzioni dei cookie, configurazione, memorizzazione dello stato e accessi concorrenti. Valutare durata e comportamento nei diversi ambienti. |
| 17 | Database relazionali con PDO | Connessione, configurazione, prepared statement, lettura dei risultati, transazioni ed errori. Eseguire query parametrizzate su MySQL o MariaDB. |
| 18 | Applicazioni CRUD | Creazione, lettura, modifica e cancellazione, relazioni, filtri, ordinamento e paginazione. Gestire le attività con persistenza relazionale. |
| 19 | Autenticazione e autorizzazione | Registrazione, hash delle password, login, logout, sessione autenticata, ruoli e controllo della proprietà dei dati. Distinguere riconoscimento dell'utente e permessi. |
| 20 | Routing, controller e middleware | Front controller, instradamento, controller, middleware e separazione delle responsabilità. Riorganizzare l'applicazione senza dipendere da un framework. |
| 21 | API REST e JSON | Risorse, metodi HTTP, codici di stato, validazione, errori, autenticazione, autorizzazione e consumo con `fetch` o client HTTP. Esporre le attività tramite API. |
| 22 | Errori, logging e debug | Errori ed eccezioni, gestione centralizzata, log applicativi, diagnosi e debug con strumenti appropriati. Riprodurre e correggere un malfunzionamento. |
| 23 | Testing | Test unitari, di integrazione e HTTP, fixture, database di test, isolamento e casi negativi. Verificare funzioni, persistenza e permessi. |
| 24 | Architettura, servizi e accesso ai dati | Livelli applicativi, servizi, repository e dipendenze. Confrontare PDO, query builder e ORM; Doctrine come approfondimento successivo al percorso fondamentale. |
| 25 | Sicurezza e prestazioni | Revisione di XSS, SQL injection, CSRF, sessioni, upload, percorsi, segreti e accessi; misurazione, cache e query inefficienti. Valutare il comportamento dell'applicazione nel suo insieme. |
| 26 | Qualità, CI/CD e deployment | Stile, analisi statica, pipeline, configurazione degli ambienti, dipendenze, migrazioni, pubblicazione con Apache o Nginx e PHP-FPM, log e ripristino. Consegnare un'applicazione riproducibile. |
| 27 | Progetto finale | Completare il gestore di attività con interfaccia web, API, autenticazione, database, test e documentazione; dimostrare i requisiti con prove ripetibili. |

Gli argomenti di sicurezza, gestione degli errori e verifica vanno introdotti
nel momento in cui servono e poi approfonditi nei capitoli dedicati. I primi
oggetti o callback presenti nel capitolo 03 richiedono una spiegazione locale;
lo studio sistematico avviene nei capitoli successivi.

**Appendici previste:** prontuario PHP e PDO, riepilogo HTTP, glossario,
differenze essenziali con JavaScript, comandi Git, configurazioni degli ambienti,
diagnosi dei problemi frequenti e indice delle soluzioni.

## Struttura obbligatoria di ogni capitolo

1. **Titolo e obiettivi:** competenze osservabili, formulate con verbi come
   riconoscere, eseguire, implementare, verificare e motivare.
2. **Prerequisiti e mappa:** conoscenze richieste, guide da leggere, strumenti
   necessari e risultato conclusivo.
3. **Guide progressive:** una guida per argomento, con teoria, almeno un
   esempio concreto, attività breve e riferimenti.
4. **Esempi completi:** traccia, file necessari, spiegazione del codice,
   ambiente, comando o URL di esecuzione e risultato atteso.
5. **Best practice:** convenzioni, leggibilità, responsabilità del codice,
   manutenzione e controlli pertinenti all'argomento.
6. **Tip & Trick:** strumenti pratici, comandi utili e tecniche di diagnosi.
7. **Errori comuni:** causa, messaggio o comportamento osservato, correzione
   e prova che dimostra la risoluzione.
8. **Esercizi:** attività guidate e autonome a difficoltà crescente, con
   requisiti, casi di prova e criteri di completamento.
9. **Quiz:** 30 domande a scelta multipla per capitolo, con soluzioni separate.
10. **Sintesi:** 5–8 punti chiave e un'attività che riutilizza le competenze
    acquisite, collegata al progetto progressivo quando pertinente.
11. **Navigazione:** collegamenti all'indice, al capitolo precedente e a quello
    successivo, se disponibile.

Un capitolo esteso può contenere sottosezioni, ciascuna con il proprio indice
ed esercizi. L'estensione indicativa della teoria è di 2500–4000 parole per
capitolo, escluse attività e soluzioni; suddividere gli argomenti quando
necessario senza aggiungere testo soltanto per raggiungere una lunghezza.

### Riquadri didattici

Usare gli avvisi Markdown di GitHub per rendere riconoscibili e colorati i box.
Mantenere leggibile il contenuto anche dove gli avvisi vengono visualizzati
come semplici citazioni; per il sito o blog prevedere uno stile equivalente.

```markdown
> [!TIP]
> **Best practice**
> Descrivi una scelta consigliata e il problema che risolve.

> [!NOTE]
> **Tip & Trick**
> Mostra un comando o una tecnica utile nel contesto della guida.

> [!WARNING]
> **Errori comuni**
> Mostra il comportamento errato, spiegane la causa e indica la correzione.
```

## Requisiti degli esempi

- Fornire esempi completi e funzionanti, senza dipendenze o file sottintesi.
  Uno snippet parziale deve essere dichiarato come tale e collegato al sorgente
  completo quando necessario per l'esecuzione.
- Usare codice coerente con PHP 8.3 e con lo stile del progetto; spiegare
  `declare(strict_types=1)` e i suoi limiti quando viene introdotto.
- Commentare i passaggi significativi; nei primi esempi spiegare le istruzioni
  passo per passo, evitando commenti che ripetono soltanto la sintassi.
- Mostrare input, output atteso e almeno un caso limite pertinente: dato
  assente, stringa vuota, zero, array vuoto, formato errato o risorsa inesistente.
- Distinguere il risultato CLI dalla risposta HTML o JSON. Per gli esempi HTTP
  indicare metodo, URL, eventuale corpo della richiesta e codice di stato atteso.
- Separare i link ai sorgenti su GitHub dagli URL che eseguono l'esempio su
  un server. Un file PHP aperto come testo non dimostra l'esecuzione.
- Per risultati variabili, come data o identificativi generati, dichiarare
  cosa può cambiare e quale proprietà deve invece restare verificabile.
- Esplicitare le semplificazioni didattiche. Il login iniziale con credenziali
  dimostrative e `phpinfo()` servono a osservare il funzionamento; i capitoli
  successivi devono mostrare come gestire credenziali e diagnostica in produzione.
- Presentare differenze con JavaScript soltanto quando aiutano a capire PHP,
  per esempio concatenazione, truthiness, array, scope e confronti.

## Esercizi, quiz e soluzioni

### Esercizi

Prevedere per ogni capitolo almeno un esercizio guidato, tre esercizi autonomi
a difficoltà crescente e un'attività di sintesi. Nei capitoli sull'ambiente
sono valide attività operative con risultati verificabili, anche senza nuovo
codice PHP.

Ogni traccia deve indicare:

1. Scenario, obiettivo e prerequisiti.
2. Ambiente, directory di lavoro e file da creare o modificare.
3. Requisiti funzionali ed eventuali vincoli.
4. Dati di ingresso, risultati attesi e casi limite da provare.
5. Materiali da consegnare e criteri di completamento.
6. Suggerimenti graduati, quando utili, senza inserire la soluzione completa
   nelle tracce degli esercizi autonomi.

Le esercitazioni guidate possono includere il codice necessario per apprendere
la procedura. Le soluzioni degli esercizi autonomi vanno in `soluzioni/`, con
spiegazione delle scelte, prove eseguite ed eventuali alternative.

Per le attività Web4Student, Git e Codespaces, mantenere la documentazione
tramite documento Google prevista dall'esercizio: dati dello studente, URL del
repository e del sito, commit, screenshot leggibili, didascalie, problemi e
autovalutazione. Gli screenshot mostrano risultati e contesto, distinguendo
terminale locale, sessione remota e Codespace; non devono contenere segreti.

### Quiz

- **30 domande per capitolo**, ciascuna con quattro opzioni A–D e una sola
  risposta corretta. Non usare quantità diverse in altre sezioni del capitolo.
- Distribuire indicativamente 10 domande sui concetti, 10 sulla lettura del
  codice o di un risultato e 10 su diagnosi e applicazione. Nei capitoli
  operativi adattare queste categorie a comandi, configurazioni e richieste HTTP.
- Usare distrattori plausibili, senza ambiguità o nozioni non ancora introdotte.
- Per domande sull'output fornire codice, input e contesto sufficienti a
  determinare il risultato; specificare la versione quando cambia il comportamento.
- In `quiz/soluzioni.md`, riportare per ogni domanda numero, lettera e testo
  completo della risposta corretta, spiegazione e motivo dell'errore dei distrattori.

## Progetto progressivo: un gestore di attività

Usare come scenario comune **un gestore di attività per una classe o un gruppo
di lavoro**, sviluppato prima come sito dinamico e poi come applicazione con
API. Lo scenario permette di collegare i nuovi concetti a un problema già noto.

| Fase | Evoluzione del progetto |
|---|---|
| Fondamenti | Descrivere attività con variabili e array, classificare priorità e stati, filtrare elenchi e calcolare riepiloghi. |
| Funzioni e file | Estrarre operazioni riutilizzabili, gestire scadenze e sperimentare salvataggio CSV o JSON. |
| Oggetti e Composer | Modellare attività e utenti e organizzare classi e dipendenze. |
| Sviluppo web | Mostrare elenchi e dettagli, creare form, validare dati e conservare lo stato fra richieste. |
| Database | Introdurre utenti, attività e categorie, definire relazioni e vincoli, implementare CRUD e transazioni dove richieste. |
| Accessi e API | Associare attività agli utenti, applicare ruoli e permessi ed esporre risorse JSON. |
| Qualità e pubblicazione | Automatizzare le verifiche, gestire configurazioni e log e consegnare l'applicazione eseguibile. |

Quando si introduce PDO, fornire schema e dati di prova riproducibili, con
script distinti per creazione e popolamento e istruzioni di ripristino limitate
al database di laboratorio. Preparare dati sufficienti a verificare relazioni,
filtri, paginazione, valori opzionali e casi limite, senza violare i vincoli
dichiarati. Gli output delle query devono corrispondere a tali dati.

Gli esercizi autonomi possono usare uno scenario parallelo, per esempio un
catalogo di libri o la prenotazione di laboratori, così da richiedere il
trasferimento delle competenze. Ogni esempio deve comunque poter essere
eseguito conoscendo chiaramente i file e i dati necessari.

### Requisiti del progetto finale

- Interfaccia web per registrazione, login e gestione delle proprie attività.
- Database relazionale con schema, vincoli e dati dimostrativi riproducibili.
- CRUD con validazione, filtri e paginazione dove pertinenti.
- Controlli di autorizzazione sia sulle pagine sia sugli endpoint API.
- API REST documentata con esempi di richieste, risposte ed errori.
- Gestione degli errori e log adeguati all'ambiente.
- Test dei flussi principali e dei casi negativi, con database di test separato.
- README con prerequisiti, installazione, configurazione, avvio, test e
  istruzioni di pubblicazione.
- Configurazione di esempio senza credenziali reali, cronologia Git significativa
  e prove del funzionamento.

La valutazione considera correttezza, comprensione delle scelte, gestione dei
casi limite, organizzazione del codice, verifiche e chiarezza della documentazione.

## Sicurezza e correttezza tecnica

Trattare questi aspetti insieme alle funzionalità a cui si riferiscono:

- Distinguere validazione dell'input, normalizzazione ed escaping dell'output;
  applicare la codifica adatta al contesto, senza presentare una funzione come
  soluzione universale.
- Usare query parametrizzate con PDO per i valori; per identificatori e
  ordinamenti dinamici mostrare selezioni da elenchi di valori consentiti.
- Per le password usare `password_hash()` e `password_verify()`, senza salvare
  password in chiaro; spiegare l'evoluzione rispetto al login dimostrativo.
- Gestire sessioni e cookie con opzioni coerenti con HTTPS e con l'ambiente
  effettivo, e mostrare la protezione CSRF nei form che modificano lo stato.
- Verificare autorizzazioni e proprietà dei dati sul server, indipendentemente
  dai controlli presenti nell'interfaccia.
- Per gli upload controllare errore, dimensione e tipo del file, assegnare nomi
  gestiti dall'applicazione e impedire l'esecuzione dei file caricati.
- Collocare segreti, log e dati privati fuori dalla cartella pubblica. Spiegare
  che `.gitignore` non impedisce al server di esporre un file.
- Mostrare errori dettagliati soltanto nell'ambiente di sviluppo; in produzione
  fornire risposte appropriate e conservare i dettagli nei log riservati.
- Proteggere le chiavi SSH e distinguere chiave pubblica, chiave privata e
  passphrase. Mantenere la procedura con chiave personale e suffisso `_pass`
  per il PC scolastico; non proporre `chmod` come comando universale Windows.
- Distinguere il server integrato PHP usato per le prove dall'ambiente di
  pubblicazione con un server web configurato per l'applicazione.

## Formato editoriale e fonti

- Italiano e Markdown leggibile; un titolo principale per file e gerarchia
  coerente dei sottotitoli.
- Più guide numerate per capitolo, senza condensare l'intero capitolo in un
  unico file; il `README.md` funge da ingresso e indice.
- Blocchi di codice con linguaggio dichiarato: `php`, `html`, `css`,
  `javascript`, `json`, `sql`, `bash`, `ini`, `yaml` o `text`, secondo il contenuto.
- Tabelle per confronti fra concetti o ambienti; diagrammi Mermaid quando
  rendono più chiari flussi HTTP, componenti, classi o relazioni fra dati.
- Comandi accompagnati da sistema operativo, directory corrente e risultato
  atteso; distinguere istruzioni Bash, Git Bash e PowerShell.
- Fonti primarie per i dettagli tecnici: manuale PHP e documentazione ufficiale
  di Composer, Git, GitHub, Apache, Nginx, MySQL, MariaDB e delle librerie usate.
- Riferimenti vicini al contenuto che supportano. Verificare versioni,
  configurazioni e servizi online quando si scrive o aggiorna una guida.
- Non presentare come già disponibili funzionalità, esempi o capitoli ancora
  soltanto pianificati.

## Verifiche e criteri di completamento

Prima di dichiarare completo un capitolo:

1. Confrontare obiettivi, guide, esempi, esercizi e quiz con il programma del
   capitolo e correggere eventuali prerequisiti non introdotti.
2. Controllare nomi, link locali, navigazione, tabelle e blocchi di codice.
3. Controllare la sintassi dei file PHP ed eseguire gli esempi nell'ambiente
   dichiarato, confrontando i risultati con quelli documentati. Il solo
   `php -l` non dimostra il corretto comportamento.
4. Per esempi web provare richieste HTTP, form, redirect e sessioni pertinenti;
   per esempi SQL partire dai dati forniti e verificare persistenza e transazioni.
5. Provare almeno il caso nominale e i casi negativi necessari a dimostrare
   validazione, gestione degli errori e permessi.
6. Verificare che gli esempi disponibili siano raggiungibili dagli indici e
   che Codespaces continui a usare `www` per il repository completo del corso.
7. Controllare quantità, unicità delle risposte e corrispondenza delle
   **30 domande** con le rispettive soluzioni.
8. Riesaminare istruzioni di consegna e criteri di valutazione affinché siano
   eseguibili da uno studente con i prerequisiti dichiarati.
9. Riportare le verifiche effettivamente svolte, le versioni usate e gli eventuali
   limiti: una prova Linux non equivale a una verifica su Windows o Web4Student.

Eseguire verifiche proporzionate alle modifiche e ai comportamenti insegnati.
Usare ambienti e dati di prova per le operazioni che modificano file o database.

## Modalità di lavoro sul corso

1. Prima di intervenire, leggere queste specifiche, lo stato del repository e
   i materiali pertinenti. Conservare le modifiche già presenti.
2. Per la progettazione complessiva, usare l'indice proposto come base; presentare
   eventuali variazioni sostanziali prima di sviluppare nuovi capitoli. Una
   richiesta esplicita del docente di creare o aggiornare un capitolo autorizza
   a procedere nell'ambito indicato.
3. Sviluppare un capitolo alla volta o l'insieme di materiali richiesto,
   completando guide, esempi, esercizi, quiz e soluzioni previsti per quel lavoro.
4. Riutilizzare e completare i primi tre capitoli, senza cambiare il titolo
   **Sintassi e costrutti di base** o ricreare capitoli con numerazioni duplicate.
5. Aggiornare gli indici e i collegamenti coinvolti quando si aggiungono
   materiali effettivamente disponibili.
6. Al termine, fornire un resoconto sintetico dei file modificati, delle prove
   eseguite e delle eventuali attività ancora da completare. Proseguire con il
   capitolo successivo quando richiesto.
7. Eseguire commit e push quando richiesti, includendo tutte le modifiche se
   il docente specifica "di tutto" e verificando l'esito delle operazioni.
8. Creare o aggiornare appendici, glossario e riepiloghi quando richiesti o
   quando necessari per completare il materiale autorizzato.

Queste specifiche definiscono il risultato atteso del corso completo. La loro
creazione non implica che i capitoli futuri o tutte le integrazioni ai materiali
esistenti siano già stati realizzati.
