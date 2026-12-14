# 05 — Preparare le credenziali di laboratorio

Il laboratorio usa un solo account fittizio. In `accesso.php`, le variabili
`$usernameAtteso` e `$passwordAttesa` descrivono il dato di riferimento. Le
variabili `$username` e `$password` contengono i dati della richiesta.

| Dato atteso | Valore dimostrativo |
|---|---|
| Username | `ada` |
| Password | `Lab-Ada-04` |

> [!TIP]
> **Best practice**
> Usa credenziali inventate per gli esempi condivisi. In un'applicazione reale
> salva un hash della password e verifica la corrispondenza con la funzione
> dedicata. Il corso affronta questo passaggio nel capitolo sul login con MySQL.

Il form chiede allo studente di digitare entrambi i valori. Il sorgente HTML
della risposta contiene i campi, mentre l'account di prova si legge nella
guida o nel sorgente PHP del repository. In una copia personale cambia lo
username atteso in `grace` e verifica quale nome consente l'accesso, a parità
di password. Aggiorna anche il saluto per mantenerlo coerente.
[Login con PHP e MySQL](../08-Login_con_PHP_e_MySQL/README.md)

---

[Guida precedente](04-controllare_i_campi.md) · [Indice del capitolo](../04-Accesso_a_pagina_riservata.md) · [Guida successiva](06-verificare_le_credenziali.md)
