# Capitolo 05 — Stringhe, espressioni regolari e funzioni

## Gli strumenti per elaborare i dati

Ogni dato che arriva da un form è una stringa. Prima di imparare a validarlo
(capitolo 06) servono gli strumenti del linguaggio per misurarlo,
confrontarlo e trasformarlo: le **stringhe**, le **espressioni regolari** per
riconoscere un formato e le **funzioni** per raccogliere le regole in una
libreria riutilizzabile e verificabile. L'ultima guida usa le funzioni per
**separare il codice PHP dall'HTML**, l'organizzazione che seguiranno tutte
le pagine dei capitoli successivi.

## Obiettivi

- Manipolare stringhe UTF-8 distinguendo byte e caratteri, e scegliere il
  quoting adatto (apici, heredoc, nowdoc).
- Prevedere il risultato di concatenazioni, conversioni e confronti fra
  stringhe.
- Progettare espressioni regolari ancorate per formati come CAP, sigla di
  provincia e codice fiscale, e provarle con una tabella di casi.
- Scrivere funzioni tipizzate con parametri opzionali e nominati, usare
  closure e arrow function come callback.
- Raccogliere funzioni in una libreria e verificarle con casi di prova da
  terminale.
- Organizzare una pagina in elaborazione e presentazione, con template,
  viste e layout.

## Prerequisiti e ambiente

- [Sintassi e costrutti di base](../03-Sintassi_e_costrutti_di_base/README.md):
  variabili, tipi, operatori, condizioni, cicli e array, in particolare il
  [postback](../03-Sintassi_e_costrutti_di_base/06-postback.md).
- PHP 8.3 con l'estensione `mbstring`, un terminale e il server integrato
  avviato dalla radice del repository con `php -S 127.0.0.1:8000 -t www`.

## Guide

| Guida | Risultato atteso |
|---|---|
| [01 — Le stringhe in PHP](01-le_stringhe_in_php.md) | Byte e caratteri UTF-8, quoting (apici, heredoc, nowdoc), escape, conversioni, confronti, catalogo delle funzioni sulle stringhe |
| [02 — Le espressioni regolari in PHP](02-le_espressioni_regolari_in_php.md) | Funzioni `preg_`, delimitatori, modificatori, classi, quantificatori, ancore, gruppi, regex in HTML e JavaScript |
| [03 — Le funzioni in PHP](03-le_funzioni_in_php.md) | Parametri e ritorni tipizzati, `strict_types`, opzionali, nominati, variadici, riferimenti, scope, closure e arrow function, ricorsione, librerie, casi di prova |
| [04 — Separare PHP e HTML](04-separare_php_e_html.md) | Prima elabora poi mostra, sintassi alternativa, logica–controllore–viste, `vista()`, layout e frammenti |

## Esempi ed esercizi guidati

| Guida | Esempio | Esercizio guidato |
|---|---|---|
| 01 | [01 — Operazioni sulle stringhe](esempi/01-operazioni_sulle_stringhe.md) | [01 — La scheda del nome](esercizi/01-la_scheda_del_nome.md)<br>[02 — Un form scritto con heredoc](esercizi/02-form_con_heredoc.md) |
| 02 | [02 — Banco di prova delle regex](esempi/02-banco_di_prova_delle_regex.md)<br>[03 — Il codice fiscale: tante regex, meno codice](esempi/03-regex_per_il_codice_fiscale.md) | [03 — Progettare e provare le regex](esercizi/03-progettare_e_provare_le_regex.md) |
| 03 | [04 — Libreria di funzioni di validazione](esempi/04-libreria_di_funzioni_di_validazione.md) | [04 — Scrivere e provare i validatori](esercizi/04-scrivere_e_provare_i_validatori.md) |
| 04 | [05 — Separare PHP e HTML](esempi/05-separare_php_e_html.md) | [05 — Riorganizzare una pagina mescolata](esercizi/05-riorganizzare_una_pagina_mescolata.md) |

Gli esercizi guidati si svolgono in `www/cap05-esercizi/`. La libreria
`validatori.php` degli esercizi 03 e 04 sarà usata nel capitolo 06 per il
form di anagrafica utenti.

## Laboratori e autovalutazione

- [Esempi eseguibili e procedura di avvio](esempi/README.md)
- [Esercizi guidati, esercizi autonomi e attività di sintesi](esercizi/README.md)
- [Soluzioni degli esercizi autonomi](soluzioni/README.md)
- [Quiz di 30 domande](quiz/README.md) e [soluzioni commentate](quiz/soluzioni.md)

---

[Capitolo precedente — Accesso a pagina riservata](../04-Accesso_a_pagina_riservata/README.md) · [Capitolo successivo — Form validation](../06-Form_validation/README.md) · [Indice del corso](../README.md)
