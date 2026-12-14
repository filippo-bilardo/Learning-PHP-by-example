# 11 — Configurazione e sicurezza essenziale

Le opzioni di sessione devono essere impostate prima dell'avvio e coerenti con l'URL usato dal browser. Il laboratorio usa queste impostazioni.

| Impostazione | Scopo |
|---|---|
| HTTPS e `Secure` | Il traffico è cifrato dal trasporto e il browser limita l'invio del cookie al contesto sicuro |
| `HttpOnly` | Il cookie è escluso dall'accesso diretto tramite `document.cookie` |
| `SameSite=Lax` | Il browser limita l'invio in varie richieste originate da un altro sito |
| `session.use_only_cookies` | La gestione del laboratorio usa il cookie come mezzo per trasportare l'identificativo |
| `session.use_strict_mode` | PHP rifiuta identificativi non inizializzati con il gestore usato dal laboratorio |

In HTTP locale il flag `Secure` dipende dalla modalità di avvio. Il codice lo abilita con HTTPS rilevato dal server, con la variabile del server `PHP_CORSO_HTTPS=1` quando il front-end termina TLS, o in Codespaces che si apre tramite la porta HTTPS inoltrata. Il flag va verificato dal browser. Un'installazione dietro proxy deve conoscere la configurazione effettiva del server. Lasciare la scelta a un header ricevuto da un client generico rende il rilevamento inaffidabile.

## Il token per i form

In una richiesta cross-site il browser può allegare cookie secondo le sue regole. La protezione CSRF lega il POST a un form emesso per la sessione corrente. `tokenCsrf()` genera un valore casuale e lo salva nella sessione. Il form lo invia in un campo nascosto, e `controllaCsrf()` confronta il valore con quello memorizzato usando `hash_equals()`. Un campo mancante o non corrispondente riceve `403`. Il login, il logout e la modifica della preferenza usano questa verifica.

Il token, i cookie e i controlli di autorizzazione coprono problemi diversi. Il controllo del metodo POST precede l'elaborazione e la codifica HTML aiuta a proteggere il contesto della pagina. [PHP: gestione sicura](https://www.php.net/manual/en/features.session.security.management.php) · [OWASP: protezione CSRF](https://cheatsheetseries.owasp.org/cheatsheets/Cross-Site_Request_Forgery_Prevention_Cheat_Sheet.html)

---

[Guida precedente](10-durata_e_scadenza.md) · [Indice del capitolo](README.md) · [Guida successiva](12-errori_comuni_e_isolamento.md)
