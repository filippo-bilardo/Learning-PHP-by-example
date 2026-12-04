# Soluzioni degli esercizi sulle sessioni

## A · Contatore

Avvia la sessione prima dell'HTML e leggi `$_SESSION['visite'] ?? 0` prima dell'incremento. La visita seguente riparte dal valore scritto se il cookie è inviato. In un secondo profilo il valore riparte da `1`. Una variabile assegnata a `0` in cima al file viene reinizializzata a ogni richiesta. [Sorgente completo del contatore](../../../www/06-gestione-delle-sessioni/esempi/contatore.php)

## B · Preferenza

Entrambe le pagine chiamano `avviaSessione('ES06BCORSO')`. `index.php` mostra il risultato leggendo `$_SESSION['visualizzazione'] ?? 'elenco'`. In `scegli.php`, verifica il token e controlla che la scelta appartenga a `['elenco', 'schede']` tramite `in_array($scelta, $ammesse, true)`. Per il ripristino passa un valore dedicato e usa `unset($_SESSION['visualizzazione'])`. Dopo una modifica invia un `303` verso `index.php`. Una scelta vuota con token valido restituisce `422` e la preferenza precedente rimane disponibile. [Implementazione della preferenza](../../../www/06-gestione-delle-sessioni/esempi/preferenza.php)

## C · Due pagine protette

Parti dall'[ingresso del laboratorio](../../../www/06-gestione-delle-sessioni/index.php), cambia il nome del cookie e conserva l'ordine validazione, verifica, rotazione e redirect. Usa lo stesso nome in `riservata.php` e `attivita.php`. In entrambi i file avvia la sessione, poi chiama `richiediUtente()` prima dell'HTML. Usa `e($utente['username'])` per il saluto. Nella pagina delle attività puoi mostrare un array dimostrativo. Su accesso diretto anonimo il risultato è `302`; dopo login valido è `200` su entrambe le pagine. [Pagina protetta completa](../../../www/06-gestione-delle-sessioni/riservata.php)

## D · Uscita

Nel form usa `method="post"`, `action="logout.php"` e un input nascosto `csrf` con `e(tokenCsrf())`. Crea `logout.php` come nel [sorgente completo](../../../www/06-gestione-delle-sessioni/logout.php) usando `ES06DCORSO`. Il GET produce `405` e il POST senza token `403`. Il POST valido termina la sessione ed emette `303`. Utente, cookie autenticato e record di sessione hanno ciclo di vita distinto, perciò l'uscita li gestisce tutti nell'ordine stabilito da `terminaSessione()`.

## E · Scadenze

Nella copia privata imposta `INATTIVITA_MASSIMA = 10` e `DURATA_MASSIMA = 30`. Nelle [funzioni del laboratorio](../../../www/06-gestione-delle-sessioni/sessione.php) il controllo d'inattività usa `ultima_attivita`, mentre la durata massima parte da `accesso`. Il primo orario avanza sulle pagine protette e il secondo rimane fisso. Dopo oltre 10 secondi senza richieste, l'accesso scade. Con richieste ogni 5 secondi raggiunge comunque il limite a 30. Dopo la scadenza si osserva `302` e un nuovo login. Due profili hanno orari indipendenti in sessioni distinte.

[Esercizi](../esercizi/README.md) · [Indice del capitolo](../README.md)
