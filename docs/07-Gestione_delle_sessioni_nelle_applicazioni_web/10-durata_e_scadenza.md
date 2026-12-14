# 10 — Durata e scadenza

Il cookie con `lifetime = 0` è un cookie di sessione del browser. Il ripristino delle schede può mantenerlo disponibile. La garbage collection di PHP riguarda la pulizia dell'archivio. La decisione di autorizzare una richiesta deve avvenire nel codice dell'applicazione, confrontando gli orari a ogni accesso protetto.

## Due orologi con scopi differenti

| Controllo | Dato da cui parte | Cosa lo aggiorna |
|---|---|---|
| Inattività | `ultima_attivita` | Ultima richiesta protetta accettata |
| Durata massima | `accesso` | Nuovo login riuscito |

Nel laboratorio il login alle 10:00 assegna entrambe le chiavi. Se l'ultima pagina protetta è stata aperta alle 10:03, alle 10:08 scatta il limite di inattività di 300 secondi. Se si naviga spesso fino alle 10:30, scatta la durata massima di 1800 secondi. La funzione confronta con `>=`, quindi il limite esatto è già scaduto. Il controllo precede l'aggiornamento dell'orario, altrimenti una richiesta tardiva potrebbe estendere una sessione già scaduta.

## Prova in una copia locale

Riduci `INATTIVITA_MASSIMA` a 10 e `DURATA_MASSIMA` a 30. Accedi, aspetta 11 secondi, richiedi il profilo e osserva il redirect. Ripeti il login e visita alternativamente le due pagine protette ogni 5 secondi per più di 30 secondi. Al primo accesso oltre il secondo limite torni al login. Infine ripristina i tempi originali. Se la sessione PHP sparisce prima, controlla il gestore e la configurazione di pulizia. [PHP: configurazione delle sessioni](https://www.php.net/manual/en/session.configuration.php)

---

[Guida precedente](09-realizzare_il_logout.md) · [Indice del capitolo](README.md) · [Guida successiva](11-configurazione_e_sicurezza.md)
