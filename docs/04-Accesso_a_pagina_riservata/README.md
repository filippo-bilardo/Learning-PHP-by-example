# Capitolo 04 — Accesso a pagina riservata

## Un primo accesso tramite form

Il capitolo applica i costrutti di base a un primo accesso tramite form:
ricevere username e password, controllarli sul server e generare una risposta
con contenuto riservato soltanto quando il controllo riesce. Non serve un
database: le credenziali sono dimostrative e definite nello script.

## Obiettivi

- Seguire il percorso dei dati dal form HTML al codice PHP.
- Distinguere il metodo della richiesta dalla presenza dei singoli campi.
- Usare `$_POST`, `$_SERVER`, `??`, `isset()` e confronti stretti.
- Gestire campi mancanti, tipi inattesi e credenziali errate.
- Generare la risposta di accesso consentito o negato sul server, con il
  codice HTTP adatto (200, 400, 403, 405).
- Verificare che un contenuto riservato non venga incluso nella risposta
  quando il controllo delle credenziali fallisce.

## Prerequisiti e ambiente

- [Sintassi e costrutti di base](../03-Sintassi_e_costrutti_di_base/README.md),
  in particolare [superglobali](../03-Sintassi_e_costrutti_di_base/01-variabili_tipi_dati.md#variabili-superglobali),
  [null coalescing](../03-Sintassi_e_costrutti_di_base/02-operatori.md#null-coalescing-operator),
  [isset()](../03-Sintassi_e_costrutti_di_base/03-strutture_condizionali.md#come-funziona-isset)
  e [form HTML5](../03-Sintassi_e_costrutti_di_base/05-form_html5.md).
- PHP 8.3, un browser con gli strumenti per sviluppatori e il server
  integrato avviato dalla radice del repository con
  `php -S 127.0.0.1:8000 -t www`.

## Guide

| Guida | Risultato atteso |
|---|---|
| [01 — Il problema dell'accesso riservato](01-il_problema_dell_accesso_riservato.md) | Pagina pubblica e contenuto riservato; flusso browser → PHP → risposta HTML |
| [02 — Costruire il form di login](02-costruire_il_form.md) | `action`, `method="post"`, campi, `name`, etichette e pulsante |
| [03 — Ricevere i dati in PHP](03-ricevere_i_dati.md) | `$_SERVER['REQUEST_METHOD']`, `$_POST`, `??`; prima apertura e invio del form |
| [04 — Controllare i campi ricevuti](04-controllare_i_campi.md) | Presenza, tipo stringa, campi vuoti, `trim()` sullo username, input inviati come array |
| [05 — Preparare le credenziali di laboratorio](05-credenziali_di_laboratorio.md) | Account dimostrativo, separazione fra dati di prova e logica di controllo |
| [06 — Verificare le credenziali](06-verificare_le_credenziali.md) | Confronto con `===` e `&&`, risultato booleano, rami `if`/`else` |
| [07 — Generare la risposta](07-generare_la_risposta.md) | Esito deciso prima dell'HTML, codici HTTP, messaggi senza ripetere la password |
| [08 — Mostrare il contenuto riservato](08-mostrare_il_contenuto_riservato.md) | Contenuto generato solo nel ramo autorizzato; controllo a ogni richiesta |
| [09 — Organizzare un esempio completo](09-organizzare_l_esempio_completo.md) | Funzione `verificaAccesso()` condivisa; stessa pagina oppure pagina destinataria |
| [10 — Errori comuni e verifiche](10-errori_comuni_e_verifiche.md) | `=` al posto di `===`, chiavi inesistenti, controlli solo HTML, password nell'URL |

## Esempi ed esercizi

Il laboratorio in `www/04-accesso-a-pagina-riservata/` contiene tre esempi da
provare in sequenza: l'ispezione dei dati del form, il login nella stessa
pagina e la versione con form e verifica in due pagine. Per le prove usa
`ada` e `Lab-Ada-04`.

- [Esempi eseguibili e procedura di avvio](esempi/README.md)
- [Esercizi guidati, esercizi autonomi e attività di sintesi](esercizi/README.md)
- [Soluzioni degli esercizi autonomi](soluzioni/README.md)
- [Quiz di 30 domande](quiz/README.md) e [soluzioni commentate](quiz/soluzioni.md)

> [!NOTE]
> **Tip & Trick**
> In questo capitolo l'esito dell'accesso vale solo per la richiesta
> corrente: ogni pagina riservata ripete la verifica. Il
> [capitolo 07](../07-Gestione_delle_sessioni_nelle_applicazioni_web/README.md)
> conserverà l'accesso fra le richieste con le sessioni, il
> [capitolo 08](../08-Login_con_PHP_e_MySQL/README.md) sostituirà le
> credenziali fisse con account in un database.

---

[Capitolo precedente — Sintassi e costrutti di base](../03-Sintassi_e_costrutti_di_base/README.md) · [Capitolo successivo — Stringhe, espressioni regolari e funzioni](../05-Stringhe_espressioni_regolari_e_funzioni/README.md) · [Indice del corso](../README.md)
