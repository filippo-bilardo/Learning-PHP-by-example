# Capitolo 05 — Form validation

## Controllare i dati prima di usarli

Il capitolo insegna a controllare i dati ricevuti da un form prima di usarli.
Le guide 01–03 presentano gli strumenti del linguaggio: stringhe, funzioni
ed espressioni regolari. Le guide 04–10 seguono il procedimento di
validazione, dal browser al server, fino all'organizzazione del codice e
alle prove del form completo. La guida 11 aggiunge i controlli JavaScript.

## Obiettivi

- Manipolare stringhe UTF-8 distinguendo byte e caratteri, e scegliere il
  quoting adatto (apici, heredoc, nowdoc).
- Scrivere funzioni tipizzate, raccolte in una libreria e verificate con
  casi di prova.
- Progettare espressioni regolari ancorate per formati come CAP, sigla di
  provincia e codice fiscale.
- Distinguere validazione lato client e lato server e motivare perché quella
  PHP è indispensabile.
- Separare acquisizione, normalizzazione, validazione e codifica dell'output;
  distinguere campo assente, stringa vuota e zero valido.
- Raccogliere gli errori per campo, ripresentare il form e codificare
  l'output.
- Tenere separati logica PHP e HTML con template, viste e layout.
- Verificare i controlli con richieste valide, di confine e alterate.
- Usare la Constraint Validation API di JavaScript per guidare chi compila.

## Prerequisiti e ambiente

- [Sintassi e costrutti di base](../03-Sintassi_e_costrutti_di_base/README.md),
  in particolare [form HTML5](../03-Sintassi_e_costrutti_di_base/05-form_html5.md)
  e [postback](../03-Sintassi_e_costrutti_di_base/06-postback.md).
- [Accesso a una pagina riservata](../04-Accesso_a_pagina_riservata/01-il_problema_dell_accesso_riservato.md).
- PHP 8.3 con l'estensione `mbstring`, un browser e il server integrato
  avviato dalla radice del repository con `php -S 127.0.0.1:8000 -t www`.
  Per la guida 11 servono le basi di JavaScript (variabili, funzioni, eventi).

## Guide

### Strumenti del linguaggio

| Guida | Risultato atteso |
|---|---|
| [01 — Le stringhe in PHP](01-le_stringhe_in_php.md) | Byte e caratteri UTF-8, quoting (apici, heredoc, nowdoc), escape, conversioni, confronti, catalogo delle funzioni sulle stringhe |
| [02 — Le funzioni in PHP](02-le_funzioni_in_php.md) | Parametri e ritorni tipizzati, `strict_types`, opzionali, nominati, variadici, riferimenti, scope, closure e arrow function, ricorsione, librerie, casi di prova |
| [03 — Le espressioni regolari in PHP](03-le_espressioni_regolari_in_php.md) | Funzioni `preg_`, delimitatori, modificatori, classi, quantificatori, ancore, gruppi |

### Validare un form

| Guida | Risultato atteso |
|---|---|
| [04 — Perché e dove validare](04-perche_e_dove_validare.md) | Scheda delle regole, tre livelli di controllo, procedimento lato server in sei passi |
| [05 — Validazione dei dati in HTML5](05-validazione_dei_dati_in_html5.md) | Tipi di input, attributi di vincolo, `novalidate`, `:user-invalid`, limiti del browser |
| [06 — Acquisire e normalizzare i dati](06-acquisire_e_normalizzare_i_dati.md) | Metodo HTTP, `$_POST` senza supposizioni, obbligatori e facoltativi, checkbox, `trim()` |
| [07 — Validare formati, numeri, date e scelte](07-validare_formati_numeri_date_e_scelte.md) | Lunghezza, regex, `filter_var()`, date, cataloghi, regole fra campi |
| [08 — Errori, risposta e output sicuro](08-errori_risposta_e_output_sicuro.md) | Errori per campo, codice 400, sticky form, `htmlspecialchars()` |
| [09 — Separare PHP e HTML](09-separare_php_e_html.md) | Prima elabora poi mostra, sintassi alternativa, logica–controllore–viste, `vista()`, layout |
| [10 — Il form completo e i casi limite](10-il_form_completo_e_i_casi_limite.md) | Flusso della richiesta, piano di prove, richieste alterate con curl |
| [11 — Validazione lato client con JavaScript](11-validazione_lato_client_con_javascript.md) | Constraint Validation API, `setCustomValidity()`, eventi, messaggi accessibili |

## Esempi ed esercizi guidati

| Guida | Esempio | Esercizio guidato |
|---|---|---|
| 01 | [01 — Operazioni sulle stringhe](esempi/01-operazioni_sulle_stringhe.md) | [01 — La scheda del nome](esercizi/01-la_scheda_del_nome.md) |
| 02 | [02 — Libreria di funzioni di validazione](esempi/02-libreria_di_funzioni_di_validazione.md) | [02 — Scrivere e provare i validatori](esercizi/02-scrivere_e_provare_i_validatori.md) |
| 03 | [03 — Banco di prova delle regex](esempi/03-banco_di_prova_delle_regex.md) | [03 — Regex per i dati anagrafici](esercizi/03-regex_per_i_dati_anagrafici.md) |
| 05 | [04 — Form di registrazione in HTML5](esempi/04-form_di_registrazione_in_html5.md) | [04 — Il form anagrafico in HTML5](esercizi/04-form_anagrafico_in_html5.md) |
| 06–08 | [05 — Validazione della registrazione in PHP](esempi/05-validazione_della_registrazione_in_php.md) | [05 — Validare l'anagrafica in PHP](esercizi/05-validare_l_anagrafica_in_php.md) |
| 09 | [07 — Separare PHP e HTML](esempi/07-separare_php_e_html.md) | [07 — Riorganizzare una pagina mescolata](esercizi/07-riorganizzare_una_pagina_mescolata.md) |
| 11 | [06 — Validazione con JavaScript](esempi/06-validazione_con_javascript.md) | [06 — Controlli JavaScript sull'anagrafica](esercizi/06-controlli_javascript_sull_anagrafica.md) |

Le guide 04, 06, 07, 08 e 10 usano anche il **laboratorio di iscrizione**
(`www/05-form-validation/`), descritto negli [esempi](esempi/README.md) e
negli [esercizi autonomi](esercizi/README.md).

Gli esercizi guidati 02–06 costruiscono un'unica applicazione: la libreria
`validatori.php` e la pagina `anagrafica.php` in `www/cap05-esercizi/`.
L'esercizio 07 riusa `validatori.php` per riorganizzare una pagina nuova.

## Laboratori e autovalutazione

- [Esempi eseguibili e procedura di avvio](esempi/README.md)
- [Esercizi e attività di sintesi](esercizi/README.md)
- [Soluzioni degli esercizi autonomi](soluzioni/README.md)
- [Quiz di 30 domande](quiz/README.md) e [soluzioni commentate](quiz/soluzioni.md)

---

[Capitolo precedente — Accesso a pagina riservata](../04-Accesso_a_pagina_riservata/01-il_problema_dell_accesso_riservato.md) · [Capitolo successivo — Gestione delle sessioni](../06-Gestione_delle_sessioni_nelle_applicazioni_web/README.md) · [Indice del corso](../README.md)
