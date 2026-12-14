# 14 — Verifiche e problemi frequenti

Un login riuscito prova il percorso nominale. Per capire se le condizioni imposte dal programma funzionano, isola i diversi motivi di successo e insuccesso e registra la risposta osservata.

| Prova | Atteso | Primo controllo se diverge |
|---|---|---|
| Primo accesso con un profilo browser pulito a `profilo.php` | `302` | Controllo della sessione prima dell'HTML |
| Login con `lab_ada` | `303` e pagina con nome corretto | Query, stato e hash di popolamento |
| Password corretta di `lab_marta` | `403` | Valore `attivo` e condizione finale |
| Nome in formato valido sconosciuto | Stesso `403` del caso precedente | Valore `false` restituito da `fetch()` |
| Campo trasmesso come array | `422` se token valido | Controllo `is_string()` |
| Campo con segni fuori dalla regola | `422` se token valido | Validazione prima del database |
| Connessione indisponibile nella copia locale | `503` | DSN, estensione, database e log |
| Profilo dopo logout o disabilitazione | `302` | Chiusura della sessione e nuova lettura |

## Controllare un dettaglio alla volta

Se la password originale verifica ma la stringa dell'hash cambia ad ogni esecuzione, è probabile che si stia ricalcolando l'hash. Usa `password_verify()`. Se due righe con lo stesso nome vengono accettate, controlla il vincolo `UNIQUE` nella tabella effettivamente usata dal PDO. Se MySQL mostra gli utenti di prova ma il sito risponde `503`, verifica che client e PDO usino host, porta e nome database corrispondenti.

Consegna una matrice con metodo, percorso, stato atteso, stato osservato e breve conclusione per ogni caso. Evita screenshot con cookie, configurazione, hash o credenziali reali. [Esercizi e consegna](esercizi/README.md)

---

[Guida precedente](13-organizzare_esempio_completo.md) · [Indice del capitolo](README.md)
