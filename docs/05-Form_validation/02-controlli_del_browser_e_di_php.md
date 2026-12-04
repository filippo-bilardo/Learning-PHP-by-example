# 02 — Controlli del browser e controlli PHP

Gli attributi HTML danno un riscontro immediato vicino al campo. La stessa
regola va verificata in PHP quando arriva la richiesta. Anche altri client
possono inviarla, senza aver usato il form.

| Attributo | Esempio | Effetto nel browser |
|---|---|---|
| `required` | `<input name="nome" required>` | Richiede un valore. |
| `type` | `<input name="email" type="email">` | Applica il controllo del formato previsto per un'email. |
| `min`, `max`, `step` | `<input type="number" min="0" max="10" step="1">` | Controlla l'intervallo e i valori a passi di un'unità. |
| `minlength`, `maxlength` | `<input minlength="2" maxlength="40">` | Impone limiti di lunghezza al testo immesso. |
| `pattern` | `<input pattern="[0-9]+">` | Richiede una o più cifre quando il campo contiene testo. |

`inputmode="numeric"` suggerisce una tastiera numerica su mobile. Nel modulo
completo lo abbiniamo a `pattern`. PHP controlla oltre alle cifre il tipo di
valore ricevuto e l'intervallo. Per una prova guidata, aggiungi `novalidate`
al tag `<form>` nella tua copia. Invia un'email malformata e verifica il
messaggio che arriva dal server. Poi ripristina i controlli del browser.
[HTML Standard sulla validazione dei form](https://html.spec.whatwg.org/multipage/form-control-infrastructure.html#the-constraint-validation-api)


## Osservare chi produce il messaggio

Con un `<input type="number" min="0" max="10" step="1">`, prova a digitare
`11` e a inviare il modulo. Con la scheda **Network** già aperta, osserva se
compare un nuovo POST. Il browser può bloccare la richiesta e mostrare un
proprio messaggio vicino al campo. La stessa prova con `novalidate` sulla tua
copia lascia arrivare il valore a PHP. Se PHP rifiuta `11`, in Network leggi
il codice 400 e trovi il messaggio nel corpo della risposta.

| Regola | Controllo anticipato | Controllo PHP nel laboratorio |
|---|---|---|
| Campo obbligatorio | `required` | Dopo aver verificato il tipo, controlla il contenuto. |
| Numero intero nell'intervallo | Per un controllo numerico, `min`, `max`, `step` | `FILTER_VALIDATE_INT` con `min_range` e `max_range`. |
| Valore scelto nel catalogo | Elenco delle `option` nel `select` | Cerca il codice nell'array delle opzioni ammesse. |

Definisci le regole del server per il dominio dell'applicazione. I controlli
HTML possono essere simili e avere dettagli diversi. Nel modulo di iscrizione
i campi numerici usano `pattern` per suggerire cifre, mentre il backend
stabilisce anche l'intervallo. Prova una richiesta con `eta=13`: il campo
contiene cifre valide e PHP rifiuta comunque l'iscrizione.
[Guida ai form HTML5](../03-Sintassi_e_costrutti_di_base/05-form_html5.md)

---

[Guida precedente](01-perche_validare_un_form.md) · [Indice del capitolo](../05-Form_validation.md) · [Guida successiva](03-acquisire_i_dati.md)
