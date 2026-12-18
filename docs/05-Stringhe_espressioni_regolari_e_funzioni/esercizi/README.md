# Esercizi del capitolo 05

Avvia il server del corso come indicato negli [esempi](../esempi/README.md).
Svolgi gli esercizi in `www/cap05-esercizi/`, nella tua copia del
repository: gli script da terminale si eseguono dalla radice con
`php www/cap05-esercizi/nome-file.php`, le pagine si aprono in
`http://127.0.0.1:8000/cap05-esercizi/`.

## Esercizi guidati

Ogni esercizio guidato ha una pagina con passi, risultato atteso e criteri
di completamento. Gli esercizi 03 e 04 costruiscono la libreria
`validatori.php`, che il capitolo 06 userà per il form di anagrafica utenti.

| N. | Esercizio | Guida | File prodotti |
|---|---|---|---|
| 01 | [La scheda del nome](01-la_scheda_del_nome.md) | [01](../01-le_stringhe_in_php.md) | `scheda-nome.php` |
| 02 | [Un form scritto con heredoc](02-form_con_heredoc.md) | [01](../01-le_stringhe_in_php.md) | `iscrizione-heredoc.php` |
| 03 | [Progettare e provare le regex](03-progettare_e_provare_le_regex.md) | [02](../02-le_espressioni_regolari_in_php.md) | `prove-regex.php` |
| 04 | [Scrivere e provare i validatori](04-scrivere_e_provare_i_validatori.md) | [03](../03-le_funzioni_in_php.md) | `validatori.php`, `test-validatori.php` |
| 05 | [Riorganizzare una pagina mescolata](05-riorganizzare_una_pagina_mescolata.md) | [04](../04-separare_php_e_html.md) | `newsletter/` con controllore, logica e viste |

## Esercizi autonomi

| Livello | Consegna | Verifiche minime |
|---|---|---|
| Base | Scrivi `etichette.php`, uno script da terminale che stampa una riga per prodotto a partire da un array con codice, nome, prezzo e descrizione. Il codice va senza spazi e in maiuscolo, il nome con le iniziali maiuscole, il prezzo in formato italiano con `€`, la descrizione tagliata a 30 caratteri con `…` se più lunga. | `'  ab-123 '` → `AB-123`; `'PENNA blu'` → `Penna Blu`; `1234.5` → `1.234,50 €`; una descrizione di 60 caratteri termina con `…` e ne conta 30. |
| Intermedio | Scrivi in `targhe.php` la funzione `targaNormalizzata(string $targa): ?string`: toglie spazi e trattini, porta in maiuscolo e restituisce la targa se ha il formato `AA000AA` senza le lettere I, O, Q e U, altrimenti `null`. Verificala con `test-targhe.php`. | `'ab 123 cd'` e `'AB-123-CD'` → `AB123CD`; `AI123CD`, `AB123CQ`, `AB12CD`, `AB1234CD` e `''` → `null`; almeno 8 casi `OK`. |
| Avanzato | Crea la cartella `targhe/` con una pagina che riceve un elenco di targhe in una textarea, una per riga, e mostra una tabella con la scritta originale e la targa normalizzata o «non valida». Separa logica, controllore e viste come nella guida 04. | GET 200; POST con una targa non valida 400; textarea vuota 400 con messaggio; `targhe[]=x` 400 senza errori PHP; `PUT` 405; `<b>` mostrato come testo. |

Confronta il tuo lavoro con le [soluzioni commentate](../soluzioni/README.md).

## Attività di sintesi — Generatore di username

Il gestore di attività del corso deve proporre uno username a ogni nuovo
utente. Realizza in `www/cap05-esercizi/username/`:

1. una libreria `username.php` con:
   - `usernameBase(string $nome, string $cognome): ?string`, che produce
     `nome.cognome` in minuscolo, senza accenti, spazi, apostrofi o altri
     simboli, al massimo 20 caratteri; restituisce `null` se nome o cognome
     non contengono lettere;
   - `usernameLibero(string $base, array $esistenti): string`, che aggiunge
     `2`, `3`… finché lo username non è fra quelli esistenti, senza superare
     i 20 caratteri;
2. uno script `test-username.php` con almeno 8 casi, scritti **prima** del
   codice, fra cui `Niccolò` / `D'Angelo` → `niccolo.dangelo` e un cognome
   lungo che richiede il taglio;
3. una pagina con controllore e vista che riceve nome e cognome e mostra lo
   username proposto, considerando già occupati `ada.rossi` e `ada.rossi2`.

**Consegna.** I tre file, l'output di `test-username.php` e una tabella di
prove della pagina con richiesta, codice HTTP e risultato visibile.

**Criteri di valutazione.** Correttezza delle funzioni sui casi di prova;
uso delle funzioni `mb_` o di una mappa esplicita per gli accenti; funzioni
senza output e senza accesso a `$_POST`; pagina con elaborazione prima
dell'output, codice 400 per dati non validi e valori codificati con `h()`.

[Torna al capitolo](../README.md)
