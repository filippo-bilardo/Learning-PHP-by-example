# 09 — Realizzare il logout

Il pulsante Esci provoca un cambio di stato. Usa un form POST con token e controlla metodo e token prima di alterare la sessione. Un semplice link GET è destinato alla navigazione e può essere attivato anche da un'anteprima o da una richiesta automatica.

## I tre effetti dell'uscita

| Azione | Effetto |
|---|---|
| `$_SESSION = []` | Svuota le chiavi visibili durante la richiesta corrente |
| `setcookie()` con scadenza passata | Chiede al browser di rimuovere il cookie con lo stesso nome, dominio e percorso |
| `session_destroy()` | Elimina i dati associati all'identificativo nell'archivio della sessione |

L'implementazione riusa le impostazioni del cookie per cancellare quello corretto. Dopo il POST valido invia `303` verso il login e termina. Il successivo GET può ricevere un nuovo cookie per una sessione anonima, necessaria al token del nuovo form. Valuta il logout aprendo una pagina riservata con una nuova richiesta. Il risultato atteso è `302` verso il login.

Il pulsante Indietro può mostrare per un istante una pagina già vista a seconda di come il browser gestisce la cronologia. Il laboratorio invia `Cache-Control: no-store` per le pagine di sessione. La protezione dipende dal controllo sul server a ogni nuova richiesta. L'uscita termina la sessione corrente. Per invalidare anche tutte quelle aperte su altri dispositivi servirebbe una regola applicativa aggiuntiva. [PHP: session_destroy](https://www.php.net/manual/en/function.session-destroy.php)

---

[Guida precedente](08-proteggere_le_pagine.md) · [Indice del capitolo](README.md) · [Guida successiva](10-durata_e_scadenza.md)
