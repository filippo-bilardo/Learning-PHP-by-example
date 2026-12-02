# Capitolo 04 — Accesso a pagina riservata

**Stato:** indice del capitolo da sviluppare.

Il capitolo applica i costrutti di base a un primo accesso tramite form:
ricevere username e password, controllarli sul server e generare una risposta
con contenuto riservato soltanto quando il controllo riesce.

## Obiettivi di apprendimento

- Seguire il percorso dei dati dal form HTML al codice PHP.
- Distinguere il metodo della richiesta dalla presenza dei singoli campi.
- Usare `$_POST`, `$_SERVER`, `??`, `isset()` e confronti stretti.
- Gestire campi mancanti, tipi inattesi e credenziali errate.
- Generare la risposta di accesso consentito o negato sul server.
- Verificare che un contenuto riservato non venga incluso nella risposta
  quando il controllo delle credenziali fallisce.

## Prerequisiti

- [Sintassi e costrutti di base](03-Sintassi_e_costrutti_di_base/README.md).
- [Superglobali](03-Sintassi_e_costrutti_di_base/01-variabili_tipi_dati.md#variabili-superglobali),
  [null coalescing](03-Sintassi_e_costrutti_di_base/02-operatori.md#null-coalescing-operator)
  e [isset()](03-Sintassi_e_costrutti_di_base/03-strutture_condizionali.md#come-funziona-isset).
- Elementi HTML `form`, `label`, `input` e `button` e un ambiente PHP funzionante.

## Indice delle guide previste

| N. | Guida | Argomenti e risultato atteso |
|---|---|---|
| 01 | Il problema dell'accesso riservato | Pagina pubblica, richiesta di accesso e contenuto da mostrare solo dopo il controllo. Rappresentare il flusso browser → PHP → risposta HTML. |
| 02 | Costruire il form di login | `action`, `method="post"`, campi username e password, `name`, etichette e pulsante. Comprendere perché `type="password"` riguarda la visualizzazione del campo. |
| 03 | Ricevere i dati in PHP | `$_SERVER['REQUEST_METHOD']`, `$_POST`, `??` e `isset()`. Distinguere la prima apertura della pagina dall'invio del form. |
| 04 | Controllare i campi ricevuti | Presenza, tipo stringa e campi vuoti; `trim()` sullo username senza modificare automaticamente la password. Gestire anche input inviati come array. |
| 05 | Preparare le credenziali di laboratorio | Username e password dimostrativi definiti nello script. Separare dati di prova e logica di controllo; esplicitare la semplificazione didattica. |
| 06 | Verificare le credenziali | Condizioni con `===` e `&&`, risultato booleano e rami `if`/`else`. Il confronto avviene nel backend e non nel browser. |
| 07 | Generare la risposta | Accesso consentito, errore sui campi o credenziali non valide. Mostrare messaggi comprensibili senza ripetere la password nella pagina. |
| 08 | Mostrare il contenuto riservato | Generare il contenuto solo nel ramo autorizzato. Ogni richiesta che mostra dati riservati deve essere controllata sul server. |
| 09 | Organizzare un esempio completo | Preparazione dei dati prima dell'HTML, form e risposta; confronto tra elaborazione nella stessa pagina e pagina PHP destinataria del form. |
| 10 | Errori comuni e verifiche | Uso di `=` invece di `===`, letture di chiavi inesistenti, controlli solo HTML e invio di password nell'URL. Provare casi validi, errati e richieste dirette. |

## Esempio progressivo previsto

Il laboratorio svilupperà una pagina con form di accesso e una risposta PHP:

1. Apertura iniziale: viene mostrato il form.
2. Invio con dati mancanti o di tipo errato: viene mostrato un errore sui campi.
3. Invio con credenziali errate: viene negato l'accesso.
4. Invio con credenziali corrette: la risposta contiene il messaggio di
   benvenuto e il contenuto riservato dimostrativo.

In questa prima versione **l'esito vale per la richiesta corrente**. Ogni
nuova richiesta che deve mostrare il contenuto ripete la verifica sul server.
Nascondere un collegamento o un elemento con CSS non realizza questo controllo.
Il browser deve ricevere soltanto l'HTML consentito per quella richiesta.

Non occorre un database. Le credenziali dimostrative servono a comprendere il
flusso; la gestione delle password di un'applicazione reale verrà approfondita
nel percorso successivo.

## Esercizi previsti

| Livello | Attività | Prove di completamento |
|---|---|---|
| Guidato | Costruire e inviare il form di login | Individuare metodo, URL e campi nel pannello Network del browser. |
| Base | Mostrare una risposta diversa per accesso consentito e negato | Provare credenziali corrette, username errato e password errata. |
| Intermedio | Gestire campi mancanti, vuoti e di tipo inatteso | Provare una richiesta senza campi e una con `username[]=Ada`, senza warning o errori di tipo. |
| Sintesi | Realizzare un accesso con due utenti dimostrativi e contenuti personalizzati | Il contenuto di ogni utente compare solo con le relative credenziali; nessun contenuto riservato compare nelle risposte negate. |

## Verifica e autovalutazione previste

- Quiz di 30 domande con soluzioni separate, quando il capitolo sarà sviluppato.
- Consegna dei sorgenti, URL di prova e tabella dei casi verificati.
- Spiegazione della differenza fra controllo nel browser e controllo sul server.
- Confronto fra validazione dei campi e verifica delle credenziali, che verrà
  ripreso nel [capitolo 05 — Form validation](05-Form_validation.md).

---

[Capitolo precedente: Sintassi e costrutti di base](03-Sintassi_e_costrutti_di_base/README.md) · [Indice del corso](README.md) · [Capitolo successivo: Form validation](05-Form_validation.md)
