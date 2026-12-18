# Capitolo 3: Sintassi e costrutti di base

Questo capitolo introduce gli elementi con cui scrivere un programma PHP:
sintassi, variabili, tipi, operatori, decisioni e ripetizioni. Il percorso
riprende l'organizzazione del capitolo JavaScript di riferimento e adatta
regole, esempi ed esercizi al comportamento di PHP.

Le **sei guide** raccolgono **26 argomenti**, con spiegazioni, esempi
completi, output attesi, attività e riferimenti al manuale ufficiale PHP.
Gli esercizi sono riuniti nella cartella `esercizi`.

## Obiettivi

- Scrivere istruzioni, commenti e output PHP.
- Inizializzare variabili e costanti e riconoscere i tipi dei valori.
- Distinguere conversione, validazione e confronto stretto.
- Usare array, riconoscere l'identità degli oggetti e comprendere lo scope.
- Applicare operatori aritmetici, logici e di assegnazione.
- Usare `??`, ternario e `isset()` distinguendo assenza, null e valori falsi.
- Riconoscere le superglobali e l'origine dei dati della richiesta e dell'ambiente.
- Costruire form HTML5 e distinguere postback e invio asincrono con `fetch()`.
- Selezionare rami con `if`, `switch`, ternario e `match`.
- Percorrere collezioni con `for`, `while`, `do-while` e `foreach`.
- Trasformare, filtrare e aggregare array, gestendo anche dati vuoti.

## Guide

| Guida | Argomenti trattati | Contenuti |
|---|---:|---|
| [01 — Variabili e tipi di dati](01-variabili_tipi_dati.md) | 8 | Sintassi fondamentale, variabili, costanti, scalari, null, array, oggetti, conversioni, scope, novità PHP 8.0–8.6 e superglobali |
| [02 — Operatori](02-operatori.md) | 6 | Aritmetica, confronti, logica, null coalescing `??`, assegnazioni, unpacking, nullsafe e bit a bit |
| [03 — Strutture condizionali](03-strutture_condizionali.md) | 5 | If, switch, ternario, `isset()`, `empty()`, dati facoltativi, match e destrutturazione |
| [04 — Cicli e iterazioni](04-cicli_iterazioni.md) | 5 | Cicli base, foreach, break, continue, matrici e funzioni di array |
| [05 — Form HTML5](05-form_html5.md) | 1 | Campi e attributi, GET e POST, selezioni multiple, file e controlli del browser |
| [06 — Postback](06-postback.md) | 1 | Invio alla stessa pagina, ripresentazione del form, AJAX e Fetch API |

## Prerequisiti e ambiente

Completa prima [Introduzione a PHP](../01-Introduzione/README.md) e
[Ambiente di sviluppo](../02-Ambiente_di_sviluppo/README.md).
Il riferimento del corso è PHP 8.3. Per questi esempi non servono database,
Composer o librerie esterne.

Le guide sono in `docs/03-Sintassi_e_costrutti_di_base`. Gli esempi delle
prime quattro guide sono in `www/03-sintassi-e-costrutti-di-base/esempi`.
La guida sui form usa il laboratorio delle superglobali. Quella sul postback
include una pagina PHP da provare nella propria copia del corso.

### Dal terminale

Dalla cartella principale del progetto, esegui per esempio:

```bash
php www/03-sintassi-e-costrutti-di-base/esempi/01_Variabili_TipiDati/00_Sintassi_Fondamentale.php
```

Per controllare soltanto la sintassi:

```bash
php -l www/03-sintassi-e-costrutti-di-base/esempi/01_Variabili_TipiDati/00_Sintassi_Fondamentale.php
```

### Dal browser

Se il server non è già attivo, avvialo dalla cartella principale:

```bash
php -S 0.0.0.0:8000 -t www
```

Apri `http://localhost:8000/03-sintassi-e-costrutti-di-base/`. Il catalogo
permette di scegliere ciascun esempio e mostra output e codice PHP.
Il collegamento **Laboratorio sulle superglobali** apre una pagina autonoma
con form GET e POST, cookie e metadati di un file caricato.
In Codespaces apri la porta **8000**, poi il collegamento **Sintassi e costrutti
di base** dalla pagina iniziale del corso.

I link PHP nelle guide aprono i sorgenti nel repository. Il
[sorgente del catalogo](../../www/03-sintassi-e-costrutti-di-base/index.php)
mostra come gli esempi vengono eseguiti nel browser.

## Metodo di lavoro

1. Leggi la spiegazione e prevedi il risultato del codice.
2. Esegui l'esempio e confrontalo con l'output atteso.
3. Modifica un dato alla volta e spiega il cambiamento.
4. Prova zero, stringhe vuote, null e array vuoti dove hanno senso.
5. Completa gli [esercizi del capitolo](esercizi/README.md) e l'attività di sintesi finale.

| Argomento | Esercizi |
|---|---|
| Variabili e tipi | [Profilo, conversioni, copie e scope](esercizi/01-variabili_tipi_dati.md) |
| Operatori | [Calcoli, confronti, configurazioni e permessi](esercizi/02-operatori.md) |
| Condizioni | [Classificazioni, comandi e valori opzionali](esercizi/03-strutture_condizionali.md) |
| Cicli | [Collezioni, ricerche, matrici e registro dei risultati](esercizi/04-cicli_iterazioni.md) |
| Form e postback | [Prove con l'invio tradizionale e asincrono](esercizi/README.md#form-e-postback) |

## Per chi conosce JavaScript

Gli esempi evidenziano differenze che contano nella traduzione: PHP usa `$`
per le variabili e `.` per concatenare; `&&` e `||` restituiscono booleani;
`'0'` e `[]` sono valutati come falsi; `switch` usa confronti non stretti mentre
`match` usa l'identità stretta. Queste regole vengono spiegate e verificate
nelle rispettive guide.

Le funzioni, le closure e gli oggetti compaiono solo quanto serve per scope,
tipi e callback; avranno capitoli dedicati per uno studio completo.

---

[Capitolo precedente: Ambiente di sviluppo](../02-Ambiente_di_sviluppo/README.md) · [Indice del corso](../README.md) · [Inizia dalla sintassi fondamentale](01-variabili_tipi_dati.md#sintassi-fondamentale-di-php) · [Indice del capitolo successivo: Accesso a pagina riservata](../04-Accesso_a_pagina_riservata/README.md)
