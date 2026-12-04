# 07 — Collegare login e sessione

Un visitatore può avere già una sessione per il token del form o un'impostazione temporanea. L'autenticazione cambia ciò che quella sessione può fare. Solo dopo aver verificato le credenziali il programma registra l'identità autenticata.

## Seguire la transizione nel laboratorio

1. Il `GET index.php` crea o riprende la sessione anonima e visualizza il form.
2. Il `POST index.php` verifica il token e il formato dei campi, quindi richiama la funzione che controlla le credenziali.
3. `autentica()` chiama `session_regenerate_id(true)`. Se la rigenerazione riesce, assegna a `$_SESSION` l'ID utente, il nome e gli orari.
4. Il browser riceve il nuovo cookie e un `303`, quindi apre `riservata.php` con GET.

Metti a confronto le intestazioni del primo GET e del POST riuscito. L'identificativo cambia mentre il nome del cookie rimane `CORSOSESS06`. La rotazione riduce il rischio che un identificativo precedente dia accesso dopo il passaggio a utente autenticato. Nel laboratorio la variante con `true` elimina subito il vecchio record. Le applicazioni con richieste parallele o reti instabili devono gestire l'eventuale uso simultaneo del vecchio identificativo secondo la strategia di migrazione del manuale.

L'ID di sessione collega il browser a una visita. L'ID utente identifica il profilo anche quando la stessa persona apre una sessione da un altro dispositivo. La password si usa una sola volta nel confronto e resta fuori dall'array. [PHP: rigenerazione e gestione sicura](https://www.php.net/manual/en/features.session.security.management.php)

---

[Guida precedente](06-condividere_dati_tra_pagine.md) · [Indice del capitolo](README.md) · [Guida successiva](08-proteggere_le_pagine.md)
