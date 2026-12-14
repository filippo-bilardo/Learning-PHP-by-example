# Capitolo 06 — Form validation

## Controllare i dati prima di usarli

Il capitolo insegna a controllare i dati ricevuti da un form prima di usarli.
La guida 01 spiega perché e dove si valida, la guida 02 presenta i controlli
del browser. Le guide 03–06 seguono il procedimento lato server, fino alle
prove del form completo. La guida 07 aggiunge i controlli JavaScript.

Gli strumenti usati in tutto il capitolo (stringhe, espressioni regolari,
funzioni e separazione fra PHP e HTML) sono presentati nel
[capitolo 05](../05-Stringhe_espressioni_regolari_e_funzioni/README.md).

## Obiettivi

- Distinguere validazione lato client e lato server e motivare perché quella
  PHP è indispensabile.
- Usare tipi e attributi HTML5 per guidare chi compila.
- Separare acquisizione, normalizzazione, validazione e codifica dell'output;
  distinguere campo assente, stringa vuota e zero valido.
- Validare testi, email, numeri, date e scelte da un elenco, anche con
  regole che coinvolgono più campi.
- Raccogliere gli errori per campo, rispondere con il codice HTTP corretto,
  ripresentare il form e codificare l'output.
- Verificare i controlli con richieste valide, di confine e alterate.
- Usare la Constraint Validation API di JavaScript per migliorare i
  messaggi nel browser.

## Prerequisiti e ambiente

- [Sintassi e costrutti di base](../03-Sintassi_e_costrutti_di_base/README.md),
  in particolare [form HTML5](../03-Sintassi_e_costrutti_di_base/05-form_html5.md)
  e [postback](../03-Sintassi_e_costrutti_di_base/06-postback.md).
- [Stringhe, espressioni regolari e funzioni](../05-Stringhe_espressioni_regolari_e_funzioni/README.md) (capitolo 05).
- PHP 8.3 con l'estensione `mbstring`, un browser e il server integrato
  avviato dalla radice del repository con `php -S 127.0.0.1:8000 -t www`.
  Per la guida 07 servono le basi di JavaScript (variabili, funzioni, eventi).

## Guide

| Guida | Risultato atteso |
|---|---|
| [01 — Perché e dove validare](01-perche_e_dove_validare.md) | Scheda delle regole, tre livelli di controllo, procedimento lato server in sei passi |
| [02 — Validazione dei dati in HTML5](02-validazione_dei_dati_in_html5.md) | Tipi di input, attributi di vincolo, `novalidate`, `:user-invalid`, limiti del browser |
| [03 — Acquisire e normalizzare i dati](03-acquisire_e_normalizzare_i_dati.md) | Metodo HTTP, `$_POST` senza supposizioni, obbligatori e facoltativi, checkbox, `trim()` |
| [04 — Validare formati, numeri, date e scelte](04-validare_formati_numeri_date_e_scelte.md) | Lunghezza, regex, `filter_var()`, date, cataloghi, regole fra campi |
| [05 — Errori, risposta e output sicuro](05-errori_risposta_e_output_sicuro.md) | Errori per campo, codice 400, sticky form, `htmlspecialchars()` |
| [06 — Il form completo e i casi limite](06-il_form_completo_e_i_casi_limite.md) | Flusso della richiesta, piano di prove, richieste alterate con curl |
| [07 — Validazione lato client con JavaScript](07-validazione_lato_client_con_javascript.md) | Constraint Validation API, `setCustomValidity()`, eventi, messaggi accessibili |

## Esempi ed esercizi guidati

| Guida | Esempio | Esercizio guidato |
|---|---|---|
| 02 | [01 — Form di registrazione in HTML5](esempi/01-form_di_registrazione_in_html5.md) | [01 — Il form anagrafico in HTML5](esercizi/01-form_anagrafico_in_html5.md) |
| 03–05 | [02 — Validazione della registrazione in PHP](esempi/02-validazione_della_registrazione_in_php.md) | [02 — Validare l'anagrafica in PHP](esercizi/02-validare_l_anagrafica_in_php.md) |
| 07 | [03 — Validazione con JavaScript](esempi/03-validazione_con_javascript.md) | [03 — Controlli JavaScript sull'anagrafica](esercizi/03-controlli_javascript_sull_anagrafica.md) |

Le guide 01, 03, 04, 05 e 06 usano anche il **laboratorio di iscrizione**
(`www/06-form-validation/`), descritto negli [esempi](esempi/README.md) e
negli [esercizi autonomi](esercizi/README.md).

Gli esercizi guidati costruiscono la pagina `anagrafica.php` in
`www/cap06-esercizi/` e usano la libreria `validatori.php` scritta nel
capitolo 05 (`www/cap05-esercizi/`).

## Laboratori e autovalutazione

- [Esempi eseguibili e procedura di avvio](esempi/README.md)
- [Esercizi e attività di sintesi](esercizi/README.md)
- [Soluzioni degli esercizi autonomi](soluzioni/README.md)
- [Quiz di 30 domande](quiz/README.md) e [soluzioni commentate](quiz/soluzioni.md)

---

[Capitolo precedente — Stringhe, espressioni regolari e funzioni](../05-Stringhe_espressioni_regolari_e_funzioni/README.md) · [Capitolo successivo — Gestione delle sessioni](../07-Gestione_delle_sessioni_nelle_applicazioni_web/README.md) · [Indice del corso](../README.md)
