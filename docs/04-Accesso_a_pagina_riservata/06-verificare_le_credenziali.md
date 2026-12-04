# 06 — Verificare le credenziali

Dopo aver controllato presenza, tipo e campi vuoti, il programma può
confrontare le due stringhe ricevute con quelle attese. `===` confronta tipo e
valore. `&&` richiede che entrambe le condizioni siano vere.

Questo frammento è l'ultima parte di `verificaAccesso()`.

```php
$consentito = $username === $usernameAtteso && $password === $passwordAttesa;
return $consentito ? 'consentito' : 'negato';
```

| Username corrisponde | Password corrisponde | Esito |
|---|---|---|
| Sì | Sì | `consentito` |
| Sì | No | `negato` |
| No | Sì | `negato` |
| No | No | `negato` |

`verificaAccesso()` restituisce anche `campi_non_validi` quando il programma
si ferma prima dei confronti. In `index.php` un ramo `if` usa l'esito per
scegliere la risposta. Prova le quattro combinazioni della tabella con dati
non vuoti. Poi aggiungi un caso con password vuota e confronta il messaggio.
[Operatori di confronto e operatori logici](../03-Sintassi_e_costrutti_di_base/02-operatori.md)

---

[Guida precedente](05-credenziali_di_laboratorio.md) · [Indice del capitolo](../04-Accesso_a_pagina_riservata.md) · [Guida successiva](07-generare_la_risposta.md)
