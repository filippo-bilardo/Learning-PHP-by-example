# 10 — Realizzare un form completo

Il modulo di iscrizione contiene sette campi. `index.php` legge il metodo e
chiama `validaIscrizione()` solo per POST. La funzione è in `iscrizione.php`
e restituisce `errori` per campo e `dati` da mostrare se tutti i controlli
sono riusciti. `supporto.php` contiene l'estrazione delle stringhe e l'escaping.

```mermaid
flowchart TD
    A[Arriva la richiesta] --> B{Metodo HTTP}
    B -->|GET| C[Form iniziale]
    B -->|POST| D[Acquisisci, normalizza e valida]
    B -->|Altro metodo non ammesso| E[405 con Allow]
    D --> F{Ci sono errori?}
    F -->|Sì| G[400 con form ed errori]
    F -->|No| H[200 con riepilogo]
```

Il metodo HEAD è trattato come GET. La risposta HTTP a HEAD omette il corpo.
Il riepilogo conclude la prova. Per eseguire il modulo apri
`/05-form-validation/` dal server del corso e usa, per esempio, `Ada Rossi`,
`ada@example.test`, età `16`, `0` accompagnatori, laboratorio `PHP` e
checkbox selezionata. Prova prima con note vuote, poi inserisci del testo.
[Esempio completo e percorsi di esecuzione](esempi/README.md)


## Seguire un dato dall'invio alla risposta

Prendiamo l'invio con età `16`, laboratorio `php` e accompagnatori `0`.
Il browser manda stringhe. `testoRicevuto()` estrae solo i campi testuali.
Il filtro converte età e accompagnatori rispettivamente negli interi `16`
e `0`. Il catalogo associa `php` all'etichetta `PHP`. Se tutte le regole
riescono, la funzione restituisce questi valori nel riepilogo.

| Punto del codice | Domanda per orientarsi |
|---|---|
| `index.php` prima dell'HTML | Quale metodo è arrivato? Quale codice deve avere la risposta? |
| `validaIscrizione()` | Quali campi rispettano le regole? Quali messaggi devo preparare? |
| Form di `index.php` | Quali dati utili ripropongo e dove mostro il singolo errore? |
| Riepilogo di `index.php` | Come rappresento i valori verificati nell'HTML? |

Ripeti lo stesso invio cambiando soltanto `laboratorio` in un codice non
ammesso. `validaIscrizione()` restituisce l'errore del campo e un riepilogo
vuoto. Il file di ingresso risponde 400 e il form mostra nuovamente nome,
email e quantità. Confronta questo comportamento con il [postback](../03-Sintassi_e_costrutti_di_base/06-postback.md)
del capitolo 03, che usa la stessa struttura su un solo campo.

---

[Guida precedente](09-ripresentare_il_form.md) · [Indice del capitolo](../05-Form_validation.md) · [Guida successiva](11-verificare_casi_limite.md)
