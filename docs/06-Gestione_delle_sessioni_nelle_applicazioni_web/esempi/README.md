# Laboratori sulle sessioni PHP

Avvia PHP dalla radice del repository del corso. Nel Codespace, se il server è già in esecuzione, apri la porta 8000 dal pannello **Ports**. In locale, esegui da terminale:

```bash
php -S 127.0.0.1:8000 -t www
```

Gli URL seguenti partono da `http://127.0.0.1:8000`. In Codespaces anteponi l'indirizzo HTTPS della porta inoltrata. Il laboratorio usa PHP 8.3 come riferimento e le normali sessioni PHP. Per l'account dimostrativo usa `studente` e `sessione-demo`.

| URL | Sorgente | Cosa osservare |
|---|---|---|
| `/06-gestione-delle-sessioni/esempi/contatore.php` | [Contatore](../../../www/06-gestione-delle-sessioni/esempi/contatore.php) | `1` al primo accesso, poi un incremento per richiesta |
| `/06-gestione-delle-sessioni/esempi/preferenza.php` | [Preferenza di visualizzazione](../../../www/06-gestione-delle-sessioni/esempi/preferenza.php) | Il contatore resta condiviso e il cambio di preferenza fa POST → GET |
| `/06-gestione-delle-sessioni/` | [Ingresso del login](../../../www/06-gestione-delle-sessioni/index.php) | Sessione anonima iniziale, rotazione del cookie dopo il POST valido |
| `/06-gestione-delle-sessioni/riservata.php` | [Area riservata](../../../www/06-gestione-delle-sessioni/riservata.php) | `302` da anonimo, `200` con nome e pulsante Esci da autenticato |
| `/06-gestione-delle-sessioni/profilo.php` | [Profilo](../../../www/06-gestione-delle-sessioni/profilo.php) | Stessa identità, in una richiesta separata |
| `/06-gestione-delle-sessioni/logout.php` | [Logout](../../../www/06-gestione-delle-sessioni/logout.php) | `405` via GET o `303` con POST e token validi |

[Funzioni di sessione](../../../www/06-gestione-delle-sessioni/sessione.php) · [Elaborazione del form](../../../www/06-gestione-delle-sessioni/login-form.php)

## Sequenza di osservazione

1. Apri **Network** e attiva **Preserve log**. Apri direttamente il profilo e identifica il `302` e il GET del login.
2. Invia la password sbagliata. Ricevi `403` e puoi ripetere l'invio con lo stesso form.
3. Accedi con le credenziali dimostrative. Identifica il POST con stato `303`, il successivo GET e il cambiamento del cookie. Registra solo nome, attributi ed esito del confronto del cookie.
4. Dalla pagina riservata apri il profilo in una seconda scheda. In un profilo browser indipendente richiedi lo stesso URL e osserva il redirect.
5. Torna alla prima scheda, fai logout e aggiorna la seconda. Il nuovo GET torna al login.
6. Per riprodurre le due scadenze in una copia, segui [Durata e scadenza](../10-durata_e_scadenza.md).

Le credenziali fisse permettono di concentrarsi sulla sessione. Nel [capitolo successivo](../../07-Login_con_PHP_e_MySQL/README.md) la stessa procedura usa account persistenti in MySQL.

[Indice del capitolo](../README.md) · [Esercizi](../esercizi/README.md)
