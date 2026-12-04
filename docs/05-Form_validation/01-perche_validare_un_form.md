# 01 — Perché validare un form

In un form di iscrizione, PHP riceve l'età come testo. La stringa `"16"`
rappresenta un intero e rispetta il limite del laboratorio. `"12"` rappresenta
un intero, ma l'iscrizione richiede almeno 14 anni. `"sedici"` fallisce già
il controllo del formato.

| Dato ricevuto | È un intero valido? | Rispetta l'intervallo 14–100? |
|---|---|---|
| `"16"` | Sì | Sì |
| `"12"` | Sì | No |
| `"sedici"` | No | Controllo non applicabile |

Per ogni campo scrivi prima quali valori accetti. Poi separa le operazioni.
Acquisisci il dato, applica eventuali trasformazioni previste, controlla le
regole e scegli la risposta. Quando inserisci il valore in HTML, codificalo
per il punto in cui compare.

**Prova tu.** Definisci le regole per una quantità da 0 a 10. Poi classifica
`0`, `11`, `3.5` e un campo assente prima di leggere il codice.
[Esempi del capitolo](esempi/README.md)


## Dalla consegna alla regola verificabile

Considera la frase «inserisci un'età valida». Per tradurla in codice, individua
il tipo, l'intervallo e il comportamento quando il campo manca. Scrivi anche
come aiutare chi ha inviato un valore errato. Nel laboratorio la regola si
formalizza così.

| Domanda | Decisione per il campo `eta` |
|---|---|
| Il campo può mancare? | È obbligatorio per l'iscrizione. |
| Quale tipo produce il controllo? | Un intero, ricavato da un valore testuale del form. |
| Qual è il dominio ammesso? | Da 14 a 100, estremi inclusi. |
| Quale messaggio guida la correzione? | «Inserisci un’età intera fra 14 e 100.» |
| Quando uso il risultato? | Quando anche tutti gli altri campi sono validi. |

Parti da un dato noto, per esempio `16`, e prova `13`, `14`, `100` e `101`.
Questi quattro valori verificano entrambe le soglie. Prova a parte `16.5`
per controllare la regola del tipo. In un form con molte regole è utile
avere una richiesta di riferimento valida. Cambiare un campo alla volta ti
permette di attribuire ogni messaggio alla regola che lo ha prodotto.

---

[Indice del capitolo](../05-Form_validation.md) · [Guida successiva](02-controlli_del_browser_e_di_php.md)
