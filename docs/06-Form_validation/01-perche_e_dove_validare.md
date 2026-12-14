# 01 — Perché e dove validare un form

Un form raccoglie dati scritti da persone, che sbagliano, e inviati da
browser e programmi che possono essere modificati. Prima di usare un dato
(salvarlo, calcolarci sopra, mostrarlo) bisogna stabilire se è accettabile.
Questa guida spiega come trasformare un requisito in regole verificabili,
dove si eseguono i controlli e quale procedimento seguono le guide 02–07.

**Obiettivi.** Al termine della guida saprai:

- distinguere un dato ricevuto, un dato formalmente valido e un dato
  accettabile per l'applicazione;
- scrivere per ogni campo una scheda di regole verificabili;
- confrontare i controlli del browser, di JavaScript e di PHP;
- osservare negli strumenti del browser chi ha prodotto un messaggio;
- descrivere il procedimento di validazione lato server in sei passi.

## 1. Tre domande su ogni dato

In un form di iscrizione PHP riceve l'età come testo. Per decidere se il dato
è utilizzabile servono più domande, in ordine.

| Dato ricevuto | È un intero? | Rispetta l'intervallo 14–100? | Esito |
|---|---|---|---|
| `"16"` | Sì | Sì | Accettato |
| `"12"` | Sì | No | Rifiutato: età troppo bassa |
| `"16.5"` | No | Non applicabile | Rifiutato: formato |
| `"sedici"` | No | Non applicabile | Rifiutato: formato |
| campo assente | Non applicabile | Non applicabile | Rifiutato: campo obbligatorio |

Si distinguono così tre livelli:

1. **dato ricevuto**: la stringa che arriva nella richiesta, oppure nulla;
2. **dato formalmente valido**: rispetta tipo e formato (un intero, un'email,
   una data esistente);
3. **dato accettabile**: rispetta anche le regole dell'applicazione
   (l'intervallo di età, un laboratorio fra quelli offerti, una password
   diversa dal nome).

La validazione stabilisce se un dato supera tutti e tre i livelli. Non
stabilisce se è **vero**: un'email ben formata può non esistere, una data di
nascita plausibile può essere falsa. Per quello servono altri passaggi, per
esempio un messaggio di conferma.

## 2. Dalla consegna alla regola verificabile

La frase «inserisci un'età valida» non basta per scrivere codice. Per
tradurla bisogna rispondere a domande precise.

| Domanda | Decisione per il campo `eta` |
|---|---|
| Il campo può mancare o essere vuoto? | No: è obbligatorio. |
| Quale tipo deve avere il risultato? | Un intero, ricavato dal testo del form. |
| Qual è il dominio ammesso? | Da 14 a 100, estremi inclusi. |
| Serve una normalizzazione? | Sì: si tolgono gli spazi ai bordi. |
| Quale messaggio guida la correzione? | «Inserisci un'età intera fra 14 e 100.» |
| Quando si usa il valore? | Solo quando anche tutti gli altri campi sono validi. |

Ripetendo le stesse domande per ogni campo si ottiene la **scheda delle
regole** del form. Questa è quella del modulo di iscrizione del laboratorio
(`/06-form-validation/`).

| Campo | Obbligatorio | Regola | Messaggio d'errore |
|---|---|---|---|
| Nome | Sì | Testo, 1–80 byte dopo `trim()` | Inserisci il nome come testo. |
| Email | Sì | Formato accettato da `FILTER_VALIDATE_EMAIL` | Inserisci un indirizzo email valido. |
| Età | Sì | Intero fra 14 e 100 | Inserisci un'età intera fra 14 e 100. |
| Accompagnatori | Sì | Intero fra 0 e 3; lo zero è valido | Inserisci un numero intero fra 0 e 3. |
| Laboratorio | Sì | Codice fra quelli offerti dal server (`php`, `reti`) | Scegli un laboratorio tra quelli proposti. |
| Note | No | Testo di al massimo 500 byte | Usa al massimo 500 byte di testo nelle note. |
| Regole | Sì | Checkbox con valore esatto `si` | Conferma di aver letto le regole del laboratorio. |

La scheda è utile tre volte: guida la scrittura del codice, fornisce i testi
dei messaggi e diventa la lista dei casi di prova.

## 3. Tre livelli di controllo

Lo stesso campo può essere controllato in tre punti.

| Livello | Dove viene eseguito | Quando | Si può aggirare? | A che cosa serve |
|---|---|---|---|---|
| Attributi HTML5 (`required`, `type`, `pattern`…) | Nel browser | All'invio del form | Sì: `novalidate`, strumenti per sviluppatori, richieste costruite a mano | Riscontro immediato senza codice ([guida 02](02-validazione_dei_dati_in_html5.md)) |
| JavaScript | Nel browser | Mentre si scrive e all'invio | Sì: basta disattivare JavaScript | Messaggi chiari e regole che HTML non esprime ([guida 07](07-validazione_lato_client_con_javascript.md)) |
| PHP | Sul server | Quando arriva la richiesta | **No** | Protezione dell'applicazione e dei dati ([guide 03–06](03-acquisire_e_normalizzare_i_dati.md)) |

Il browser appartiene a chi invia la richiesta, che può modificarlo. Una
richiesta HTTP si può anche inviare senza browser, per esempio con `curl`.

```bash
curl -i -X POST http://127.0.0.1:8000/06-form-validation/ \
  --data 'nome=Ada&email=ada%40example.test&eta=13&accompagnatori=0&laboratorio=php&regole=si'
```

La richiesta contiene un'età che il form non permetterebbe di scegliere, e
arriva comunque al server. Per questo vale una regola senza eccezioni:

> **Ogni regola necessaria si controlla in PHP.** I controlli del browser
> migliorano l'esperienza d'uso, ma non proteggono l'applicazione.

I controlli HTML e PHP possono avere dettagli diversi. Nel modulo di
iscrizione il campo età usa `pattern="[0-9]+"` per suggerire che servono
cifre, mentre solo PHP verifica l'intervallo 14–100.

| Regola | Controllo nel browser | Controllo PHP nel laboratorio |
|---|---|---|
| Campo obbligatorio | `required` | Dopo aver verificato il tipo, controlla che il testo non sia vuoto |
| Intero in un intervallo | `min`, `max`, `step` oppure `pattern` | `FILTER_VALIDATE_INT` con `min_range` e `max_range` |
| Valore scelto da un elenco | Le `option` del `select` | Ricerca del codice nell'array dei valori ammessi |
| Checkbox obbligatoria | `required` | Confronto con il valore esatto `si` |

## 4. Osservare chi produce il messaggio

Negli strumenti per sviluppatori del browser (F12) la scheda **Rete**
(*Network*) mostra le richieste inviate. È il modo più rapido per capire se
un messaggio viene dal browser o dal server.

1. Apri `http://127.0.0.1:8000/06-form-validation/` e la scheda Rete.
2. Scrivi `11` nell'età e invia: il browser mostra un fumetto e **nessuna
   richiesta POST** compare nell'elenco. Il messaggio è del browser.
3. Con gli strumenti per sviluppatori aggiungi l'attributo `novalidate` al
   tag `<form>` e invia di nuovo: compare un POST con stato **400**. Nella
   scheda *Risposta* trovi il messaggio scritto da PHP.
4. Ricarica la pagina: la modifica fatta negli strumenti sparisce e i
   controlli del browser tornano attivi.

Un messaggio nella lingua del browser, in un fumetto, senza richiesta in
Rete, è del browser. Un messaggio nella pagina, dopo una richiesta con stato
400, è del server.

## 5. Il procedimento lato server

Le guide successive seguono tutte lo stesso procedimento in sei passi.

| Passo | Domanda | Strumenti | Guida |
|---|---|---|---|
| 1. Metodo | La richiesta è un invio del form? | `$_SERVER['REQUEST_METHOD']` | [03](03-acquisire_e_normalizzare_i_dati.md) |
| 2. Acquisizione | Il campo esiste ed è una stringa? | `??`, `is_string()`, `array_key_exists()` | [03](03-acquisire_e_normalizzare_i_dati.md) |
| 3. Normalizzazione | Quali trasformazioni sono previste? | `trim()`, maiuscole per una sigla | [03](03-acquisire_e_normalizzare_i_dati.md) |
| 4. Validazione | Tipo, formato, intervallo, valori ammessi, regole fra campi | `filter_var()`, `preg_match()`, `DateTimeImmutable` | [04](04-validare_formati_numeri_date_e_scelte.md) |
| 5. Risposta | Tutti i campi sono validi? | Errori per campo, codice 200 o 400 | [05](05-errori_risposta_e_output_sicuro.md) |
| 6. Output | Come inserisco i valori nell'HTML? | `htmlspecialchars()` al momento della stampa | [05](05-errori_risposta_e_output_sicuro.md) |

La [guida 04 del capitolo 05](../05-Stringhe_espressioni_regolari_e_funzioni/04-separare_php_e_html.md) ha mostrato come tenere separati questi
passi dall'HTML, la [guida 06](06-il_form_completo_e_i_casi_limite.md) li
riunisce in un form completo e insegna a verificarlo.

## 6. Provare le regole in modo ordinato

Le regole si verificano con poche prove scelte bene, non con molti tentativi
a caso.

- **Parti da una richiesta valida di riferimento**, per esempio `Ada Rossi`,
  `ada@example.test`, età `16`, `0` accompagnatori, laboratorio `php`,
  regole accettate.
- **Cambia un campo alla volta**: ogni messaggio si attribuisce così alla
  regola che lo ha prodotto.
- **Prova i valori di confine**: per l'intervallo 14–100 bastano `13`, `14`,
  `100` e `101`. Prova a parte `16.5` e `sedici` per la regola del tipo.
- **Prova i casi speciali**: campo assente, stringa vuota, solo spazi, `0`,
  valore inviato come array (`eta[]=16`).
- **Annota per ogni prova** il codice HTTP, i messaggi e dove compaiono.

> [!TIP]
> **Best practice**
> Scrivi la scheda delle regole prima del codice e conservala con il
> progetto. Ogni riga della scheda deve corrispondere a un controllo PHP e
> ad almeno due casi di prova: uno accettato e uno rifiutato.

> [!NOTE]
> **Tip & Trick**
> Nella scheda Rete il menu contestuale di una richiesta offre «Copia come
> cURL»: incolli il comando nel terminale, cambi un valore e ripeti la prova
> senza il form.

> [!WARNING]
> **Errori comuni**
> Considerare «validato» un campo perché il form ha `required`; scrivere la
> regola dell'intervallo solo nell'HTML; provare soltanto con dati corretti.
> Un controllo che non hai visto fallire non è stato verificato.

## Prova tu

1. Scrivi la scheda delle regole per un campo «quantità» da 0 a 10, con
   messaggio d'errore. Classifica `0`, `10`, `11`, `3.5`, `''` e campo
   assente prima di leggere il codice di
   [quantita.php](../../www/06-form-validation/quantita.php).
2. Con la scheda Rete aperta, invia il [modulo di iscrizione](esempi/README.md#3-modulo-di-iscrizione-completo)
   con un'email malformata, prima con i controlli del browser e poi con
   `novalidate`. Descrivi le due risposte.

## Sintesi

- Un dato può essere ricevuto, formalmente valido e accettabile: la
  validazione controlla tutti e tre i livelli, non la verità del dato.
- La scheda delle regole traduce i requisiti in controlli, messaggi e casi
  di prova.
- HTML5 e JavaScript migliorano l'esperienza d'uso; solo PHP protegge
  l'applicazione, perché la richiesta può essere costruita senza il form.
- La scheda Rete mostra se un messaggio viene dal browser o dal server.
- Il procedimento lato server: metodo, acquisizione, normalizzazione,
  validazione, risposta, output.

## Esempio ed esercizio

- [Esempi del laboratorio di iscrizione](esempi/README.md)
- [Esercizio 1 — Aggiungi i controlli a nome ed email](esercizi/README.md#1-aggiungi-i-controlli-a-nome-ed-email)

## Riferimenti

- [MDN: validazione dei form lato client](https://developer.mozilla.org/en-US/docs/Learn_web_development/Extensions/Forms/Form_validation)
- [HTML Standard: Constraint validation](https://html.spec.whatwg.org/multipage/form-control-infrastructure.html#constraints)
- [OWASP: Input Validation Cheat Sheet](https://cheatsheetseries.owasp.org/cheatsheets/Input_Validation_Cheat_Sheet.html)
- [Ripasso: form HTML5](../03-Sintassi_e_costrutti_di_base/05-form_html5.md)

---

[Capitolo precedente — Stringhe, espressioni regolari e funzioni](../05-Stringhe_espressioni_regolari_e_funzioni/README.md) · [Indice del capitolo](README.md) · [Guida successiva](02-validazione_dei_dati_in_html5.md)
