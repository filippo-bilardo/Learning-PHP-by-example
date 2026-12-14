# 12 — Errori comuni e prove di isolamento

Esegui le prove in due profili indipendenti, A e B. Due schede dello stesso profilo normalmente condividono i cookie. Anche finestre private della stessa sessione di navigazione possono condividere il loro archivio di cookie. Prova con due browser o con due profili realmente distinti.

| Sintomo | Primo controllo |
|---|---|
| Alla ricarica il contatore resta a `1` | Controlla se il browser rimanda il cookie e se il nome della sessione coincide |
| Il contatore funziona ma la preferenza parte da `0` | Controlla percorso del cookie, host e come le due pagine inizializzano la sessione |
| Il login riesce e il profilo ritorna al login | Controlla `Set-Cookie`, richiesta successiva e funzionamento dell'archivio |
| Il logout restituisce `403` | Riapri la pagina del form e controlla la sessione associata al token |
| Il logout sembra riuscire ma il profilo è ancora raggiungibile | Prova un nuovo GET e verifica la cancellazione del record e il controllo della pagina |
| Il server segnala che gli header sono già stati inviati | Cerca il primo output e controlla i file inclusi |

## Raccogliere una prova ripetibile

In A accedi e apri il profilo. In B apri direttamente lo stesso URL, annotando `302`. In A apri l'area riservata in una seconda scheda e fai logout nella prima. Ricarica la seconda e osserva il nuovo `302`. Registra URL, metodo, atteso ed effettivo senza riportare il valore dei cookie. Se una prova fallisce, cambia una sola condizione, ripetila e annota il passaggio che ha stabilito la causa.

[Tabella dei casi e URL dei laboratori](esempi/README.md) · [Esercizi di verifica](esercizi/README.md)

---

[Guida precedente](11-configurazione_e_sicurezza.md) · [Indice del capitolo](README.md)
