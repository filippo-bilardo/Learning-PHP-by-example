# Esercizi sul login con PHP e MySQL

Lavora con PHP e un database di laboratorio. Parti dall'[esempio completo](../esempi/README.md). Nei file PHP di prova usa la configurazione riservata del repository e un distinto nome di cookie per ogni copia web. Consegna gli script o le pagine modificate, il percorso usato e una tabella di input, risultato atteso e osservato. Evita dati reali, hash o cookie nelle schermate.

## A · Guidato — Preparare lo schema e gli account

**Obiettivo.** Dalla radice del progetto crea `tmp/login-db.php` come indicato nella guida ai laboratori. Importa `schema.sql` con il client e avvia `popolamento.php` da terminale. Esegui `SELECT username, attivo FROM utenti ORDER BY username;` e confronta i tre nomi con l'elenco della guida.

1. In una nuova directory locale `tmp/es07a` crea `verifica.php` usando il seguente codice. La prova legge un solo account e stampa esclusivamente l'esito.
2. Esegui `php tmp/es07a/verifica.php`. Con i dati originali ottieni `true`, poi `false`.
3. Riesegui il popolamento. Verifica che il numero di account dimostrativi sia ancora tre. Spiega dove si trova il vincolo che impedisce i doppioni.

```php
<?php
require dirname(__DIR__, 2) . '/www/07-login-con-php-e-mysql/database.php';

$query = connetti()->prepare('SELECT password_hash FROM utenti WHERE username = :nome');
$query->execute(['nome' => 'lab_ada']);
$hash = $query->fetchColumn();
if (!is_string($hash)) {
    exit("Account dimostrativo assente.\n");
}

var_dump(password_verify('Ada-lezione-07!', $hash));
var_dump(password_verify('errata', $hash));
```

## B · Autonomo — Cercare un account con PDO

**Obiettivo.** Crea `tmp/es07b/verifica_account.php`. Leggi un nome utente da `$argv[1]`, valida il formato, cerca per username con un placeholder e stampa soltanto il nome e lo stato. Tratta un risultato vuoto e un problema di connessione con messaggi diversi.

**Prove.** Usa `lab_ada`, `lab_assente` e un'esecuzione senza argomenti. Verifica che il programma distingua una riga, nessuna riga e input non valido.

**Suggerimento.** Usa un confronto esplicito tra `fetch()` e `false`. L'input da terminale segue la stessa regola dei nomi del form.

## C · Autonomo — Verificare credenziali e stato

**Obiettivo.** In `tmp/es07c` crea `casi.php` e costruisci una tabella di prove contro la funzione `cercaAccount()`. Usa i dati di laboratorio per un account attivo, uno assente e uno disabilitato. Stampa il nome del caso e `valido` o `rifiutato`, senza stampare le password.

**Prove.** Verifica due utenti attivi, password errata, utente assente e password esatta di Marta. Poi modifica solo lo stato di Marta nel tuo database di prova, ripeti il suo caso e ripristina lo stato. La stessa password dà un esito diverso secondo il valore di `attivo`.

**Suggerimento.** `cercaAccount()` restituisce `null` o un array con identità minima.

## D · Autonomo — Pagina delle proprie attività

**Obiettivo.** Copia i sorgenti del laboratorio 07 in `www/es07d-attivita`, imposta il nome del cookie `ES07DCORSO` e aggiungi `attivita.php`. Mostra un piccolo elenco dimostrativo associato al nome letto dal database. Aggiungi un link dall'area riservata.

**Prove.** Con due profili indipendenti accedi come Ada e Luca. Mostra due elenchi diversi. Verifica il redirect senza sessione e dopo la disabilitazione di uno dei due account. Ripristina lo stato alla fine. L'eventuale nome utente nella query string deve lasciare invariata l'identità associata alla sessione.

**Suggerimento.** Parti da `richiediProfilo()`, poi scegli l'elenco in base al nome restituito. Il parametro dell'URL non identifica il proprietario.

## E · Sintesi — Collaudare e documentare il flusso completo

**Obiettivo.** Crea `tmp/es07e/verifiche.md` per documentare il laboratorio 07 o la copia dell'esercizio D. Presenta schema, condizioni di avvio, percorso HTTP e controlli fino al logout. Se provi l'indisponibilità del database, fallo modificando la porta della sola copia locale e ripristinala subito.

**Prove minime.** Registra due login validi, account assente, password errata, account disabilitato, campo mancante, accesso diretto anonimo, revoca in corso di sessione, logout e servizio indisponibile. Per i casi con form usa un token valido, salvo quando stai verificando proprio il token. Spiega quale richiesta avviene dopo ogni redirect.

[Indice del capitolo](../README.md) · [Soluzioni](../soluzioni/README.md)
