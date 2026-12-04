# 11 — Proteggere le pagine e mostrare il profilo

La sessione dice chi ha superato il login. Il server usa l'ID memorizzato nella sessione per scegliere il profilo. La pagina deve controllare anche che l'account esista ancora e sia attivo.

```sql
SELECT id, username, creato_il
FROM utenti
WHERE id = :id AND attivo = 1
```

PDO associa `:id` come intero. La query recupera soltanto le colonne necessarie alla visualizzazione. Se la riga manca, `richiediProfilo()` chiude la sessione e rimanda al login. Il profilo di ogni utente dipende dall'ID ottenuto sul server. L'applicazione ignora un eventuale parametro di ID nella query string di `profilo.php`.

## Verificare la revoca dell’accesso

1. Accedi con `lab_ada` e apri il profilo.
2. Nel solo database di laboratorio imposta `attivo = 0` per `lab_ada`.
3. Ricarica il profilo. La nuova lettura non trova una riga attiva e ricevi il redirect.
4. Riporta `attivo = 1` nel database. Serve un nuovo login perché la sessione precedente è terminata.

Il costo è una query per pagina protetta. Se più avanti introduci una cache per ridurre le letture, decidi quanto ritardo è accettabile dopo una disabilitazione. Per estendere il progetto a risorse con proprietario, aggiungi il controllo che associa l'attività all'ID autenticato. La presenza di una sessione basta a sapere chi chiede la risorsa. L'autorizzazione riguarda il permesso di leggerla. [Confronto fra autenticazione e autorizzazione](../06-Gestione_delle_sessioni_nelle_applicazioni_web/08-proteggere_le_pagine.md)

---

[Guida precedente](10-completare_login_e_navigazione.md) · [Indice del capitolo](README.md) · [Guida successiva](12-logout_e_gestione_degli_errori.md)
