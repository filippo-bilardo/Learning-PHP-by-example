# 09 — Verificare password e stato dell’account

Il nome seleziona un possibile account. Il controllo vero e proprio richiede che `password_verify($password, $hash)` restituisca `true` e che la riga sia attiva.

| Riga trovata | Password verificata | Stato | Effetto |
|---|---|---|---|
| Sì | Sì | `1` | Salva l'identità in sessione |
| Sì | Sì | `0` | Rifiuta l'accesso |
| Sì | No | Qualsiasi | Rifiuta l'accesso |
| No | Qualsiasi | Assente | Rifiuta l'accesso |

## Un messaggio coerente per gli accessi negati

Il form risponde «Accesso non riuscito. Controlla le credenziali.» in tutti e tre i casi di rifiuto. Prova con la password corretta di `lab_marta` e con quella errata di `lab_ada`. In entrambi i casi controlla corpo e codice `403`. Un messaggio diverso per un utente inesistente permetterebbe di dedurre se il nome è registrato. Nel ramo senza riga l'esempio esegue comunque il confronto con un hash fittizio, per ridurre una differenza ovvia di lavoro. Questa scelta da sola non uniforma perfettamente i tempi osservabili. Per una pubblicazione reale vanno anche limitati i tentativi e monitorati gli accessi falliti.

Dopo la verifica la funzione restituisce solo ID e nome. Gli hash vanno protetti come dati riservati e non devono entrare nella pagina HTML o nel log. Il codice non li riscrive a ogni login. Un'eventuale migrazione degli hash userebbe `password_needs_rehash()` dopo una verifica riuscita, con un permesso di scrittura esplicitamente previsto. [PHP: password_verify](https://www.php.net/manual/en/function.password-verify.php)

---

[Guida precedente](08-query_parametrizzata.md) · [Indice del capitolo](README.md) · [Guida successiva](10-completare_login_e_navigazione.md)
