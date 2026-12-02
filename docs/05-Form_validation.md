# Capitolo 05 — Form validation

**Stato:** indice del capitolo da sviluppare.

Il capitolo insegna a controllare sul server i dati ricevuti da un form prima
di usarli. Il percorso parte dai controlli essenziali del login e li estende
a un form con campi di tipi diversi, errori comprensibili e risultati verificabili.

## Obiettivi di apprendimento

- Distinguere validazione lato client e lato server.
- Separare acquisizione, eventuale normalizzazione, validazione e output.
- Distinguere campo assente, `null`, stringa vuota e zero valido.
- Verificare tipo, formato, lunghezza, intervallo e valori consentiti.
- Raccogliere gli errori per campo e ripresentare il form mantenendo i dati utili.
- Codificare i valori nel contesto HTML senza confondere escaping e validazione.
- Verificare i controlli con richieste valide e non valide, anche costruite
  direttamente senza passare dai controlli del browser.

## Prerequisiti

- [Sintassi e costrutti di base](03-Sintassi_e_costrutti_di_base/README.md).
- [Accesso a pagina riservata](04-Accesso_a_pagina_riservata.md).
- Form HTML, `$_POST`, `$_SERVER`, `??`, `isset()`, condizioni e array associativi.

## Indice delle guide previste

| N. | Guida | Argomenti e risultato atteso |
|---|---|---|
| 01 | Perché validare un form | Definire i requisiti dei campi e gli errori da intercettare. Distinguere dato ricevuto, dato formalmente valido e dato accettabile per l'applicazione. |
| 02 | Controlli del browser e controlli PHP | `required`, `type`, `min`, `max`, `minlength`, `maxlength` e `pattern`. Ripetere i controlli necessari sul server perché la richiesta può essere costruita senza il form. |
| 03 | Acquisire dati senza supposizioni | Verificare il metodo, usare `$_POST` esplicitamente e gestire chiavi mancanti con `??`. Riconoscere input scalari e array inattesi. |
| 04 | Campi obbligatori e facoltativi | `isset()`, `array_key_exists()`, `empty()` e stringhe vuote. Gestire checkbox non selezionate e valori come `'0'` senza scartarli per errore. |
| 05 | Normalizzare il testo quando opportuno | Rimuovere spazi marginali con `trim()` per i campi previsti. Definire le trasformazioni ammesse e mantenere invariata una password. |
| 06 | Validare testo, email e numeri | Tipo stringa, lunghezza, `FILTER_VALIDATE_EMAIL` e `FILTER_VALIDATE_INT`. Distinguere `false` da un intero valido uguale a zero; dichiarare eventuali estensioni necessarie per il testo Unicode. |
| 07 | Intervalli e insiemi di valori consentiti | Controllare età o quantità e verificare select, radio e checkbox sul server. Applicare confronti stretti e gestire opzioni modificate dal client. |
| 08 | Organizzare gli errori | Array associativo degli errori, messaggi per campo e controllo complessivo del form. Mostrare l'esito positivo solo quando tutti i requisiti sono soddisfatti. |
| 09 | Ripresentare il form e produrre l'output | Conservare i valori utili nella risposta, usare `htmlspecialchars()` nei contesti HTML appropriati e non ripopolare il campo password. Distinguere codifica dell'output e validazione dell'input. |
| 10 | Realizzare un form completo | Elaborare POST prima dell'HTML, applicare le regole e mostrare form, errori o riepilogo nella risposta corrente. Separare dati iniziali, controlli e presentazione. |
| 11 | Verificare casi limite e richieste alterate | Campo mancante, spazi, zero, formato errato, valore fuori intervallo, opzione sconosciuta e campo inviato come array. Confrontare risultato previsto e osservato. |

## Esempio progressivo previsto

Realizzare un **form di iscrizione a un'attività scolastica**, senza database,
con queste regole di laboratorio:

| Campo | Regole da sviluppare |
|---|---|
| Nome | Obbligatorio, stringa non vuota dopo la rimozione degli spazi marginali e lunghezza massima dichiarata. |
| Email | Obbligatoria e con formato accettato dalla validazione; il controllo sintattico non dimostra l'esistenza della casella. |
| Età | Obbligatoria, intero compreso fra 14 e 100 per questa esercitazione. |
| Numero di accompagnatori | Intero fra 0 e 3, con zero esplicitamente valido. |
| Laboratorio scelto | Uno dei codici ammessi dall'applicazione, per esempio `php` o `reti`. |
| Note | Facoltative, stringa con lunghezza massima dichiarata. |
| Accettazione delle regole | Checkbox obbligatoria con il valore previsto; gestire anche la sua assenza. |

La prima apertura mostra il form. Un POST non valido ripresenta i campi e gli
errori nella stessa risposta; un POST valido mostra il riepilogo dei dati
accettati. Ogni valore riprodotto nell'HTML viene codificato nel contesto in cui
è inserito. La gestione di file caricati sarà approfondita separatamente.

## Esercizi previsti

| Livello | Attività | Prove di completamento |
|---|---|---|
| Guidato | Aggiungere controlli a un form con nome ed email | Provare campi validi, mancanti, vuoti, con soli spazi e email non valida. |
| Base | Validare una quantità intera compresa fra 0 e 10 | Accettare `'0'` e rifiutare testo non numerico, numeri fuori intervallo e array. |
| Intermedio | Controllare una scelta e una checkbox | Rifiutare opzioni non previste e gestire una checkbox assente. |
| Sintesi | Completare il form di iscrizione | Raccogliere più errori, mantenere i dati utili e mostrare il riepilogo solo con dati validi. |

## Verifica e autovalutazione previste

- Quiz di 30 domande con soluzioni separate, quando il capitolo sarà sviluppato.
- Tabella con regola, input di prova, risultato atteso e risultato ottenuto.
- Prove con una richiesta alterata che superi i controlli HTML ma venga rifiutata da PHP.
- Spiegazione delle differenze fra `isset()`, `empty()`, cast, validazione ed escaping.
- Consegna dei sorgenti, URL di prova e descrizione di un errore individuato e corretto.

---

[Capitolo precedente: Accesso a pagina riservata](04-Accesso_a_pagina_riservata.md) · [Indice del corso](README.md) · [Capitolo successivo: Persistenza dei dati](06-Gestione_delle_sessioni_nelle_applicazioni_web.md)
