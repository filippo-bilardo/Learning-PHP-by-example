# Esercizi sulle sessioni PHP

Avvia PHP come indicato nei [laboratori](../esempi/README.md). Crea le cartelle `www/es06a-contatore`, `www/es06b-preferenza`, `www/es06c-area`, `www/es06d-uscita` e `www/es06e-attivita` per tenere separate le prove. Usa nomi distinti per i cookie in ciascun esercizio. Per riusare i sorgenti del corso mantieni la cartella `06-gestione-delle-sessioni` sotto `www`. Per ogni attività consegna i file, l'URL di prova e una tabella con caso, risultato atteso e osservato. Registra gli attributi dei cookie senza includere i loro valori.

## A · Guidato — Contare le aperture

**Obiettivo.** Misura quante volte una persona apre la pagina nella sessione corrente. Ripassa la differenza tra [variabili locali e stato](../01-http_e_lo_stato.md).

1. Crea `index.php` in `www/es06a-contatore` e inserisci il codice seguente.
2. Apri `/es06a-contatore/` in un profilo browser pulito. Ricarica due volte e osserva `1`, `2`, `3`.
3. Apri lo stesso URL in un secondo profilo browser e verifica che riparta da `1`. Torna al primo e osserva `4` alla nuova richiesta.
4. Usa **Network** per mostrare in quale risposta compare `Set-Cookie` e in quale richiesta successiva il browser rimanda il cookie. Spiega perché una variabile ordinaria con valore iniziale `0` darebbe sempre `1`.

```php
<?php
require dirname(__DIR__) . '/06-gestione-delle-sessioni/sessione.php';
avviaSessione('ES06ACORSO');

$_SESSION['visite'] = ($_SESSION['visite'] ?? 0) + 1;
echo '<p>Visite: ', $_SESSION['visite'], '</p>';
```

## B · Autonomo — Conservare una preferenza

**Obiettivo.** In `www/es06b-preferenza` crea `index.php` per mostrare lo stato e `scegli.php` con un form. Il gestore di attività può mostrare i lavori come `elenco` o `schede`. Usa `elenco` alla prima visita, salva soltanto le opzioni ammesse via POST con token e fornisci un pulsante per cancellare la preferenza.

**Prove.** Verifica il valore iniziale, il cambio a `schede`, la lettura dall'altro file, il ripristino e l'isolamento tra profili. Rifiuta una richiesta con opzione vuota e token valido con `422`.

**Suggerimento.** Usa la stessa chiave in entrambe le pagine e separa il valore predefinito da quello salvato.

## C · Autonomo — Proteggere due pagine

**Obiettivo.** In `www/es06c-area` prepara `index.php`, `riservata.php` e `attivita.php`. Parti dal laboratorio 06 e usa un account dimostrativo. La prima pagina protetta mostra il nome utente, la seconda il riepilogo delle attività. Fai il controllo della sessione a ogni richiesta.

**Prove.** In un profilo nuovo visita le due pagine direttamente e ottieni un redirect per entrambe. Invia dati errati, verifica che l'accesso resti negato, poi accedi con i dati corretti e visita entrambe. Confronta gli identificativi in Network senza registrarne i valori.

**Suggerimento.** Riusare il controller e le funzioni del laboratorio consente di concentrarsi sul flusso. Il controllo viene eseguito prima del primo tag HTML.

## D · Autonomo — Terminare l’accesso

**Obiettivo.** Copia i file dell'esercizio precedente in `www/es06d-uscita`, cambia il nome del cookie e crea `logout.php`. Aggiungi un form Esci alle due pagine protette e usa il token della sessione.

**Prove.** Richiedi il logout con GET e verifica `405`. Prova un POST senza token dalla copia locale e confronta con il POST generato dal form. Dopo l'uscita verifica di ricevere il redirect anche in una scheda in cui la pagina riservata era già aperta.

**Suggerimento.** Per eliminare il cookie usa lo stesso percorso con cui lo hai creato. Verifica entrambe le pagine dopo il logout.

## E · Sintesi — Verificare due limiti di durata

**Obiettivo.** Copia i file dell'area con uscita in `www/es06e-attivita`. Copia nella stessa cartella anche `sessione.php` e punta gli include alla copia locale. Imposta 10 secondi per inattività e 30 per durata massima. Usa un nuovo nome per il cookie di questa prova.

**Prove.** Dopo 11 secondi senza attività controlla il profilo. Ripeti il login e naviga ogni 5 secondi per oltre 30 secondi. Poi ripeti i due casi in profili distinti sfalsando il login. Consegna gli orari, i codici di risposta e una spiegazione di quale controllo è scattato.

[Indice del capitolo](../README.md) · [Soluzioni](../soluzioni/README.md)
