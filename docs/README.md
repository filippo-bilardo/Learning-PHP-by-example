# PHP by Example

## Introduzione

Questo corso propone un percorso progressivo per costruire applicazioni web
con PHP 8.3. Ogni capitolo contiene obiettivi, guide, esempi ed esercizi.
Il progetto finale consigliato è una API per la gestione di attività con
utenti autenticati.

## Requisiti

- PHP 8.3 o successivo con estensioni `pdo_mysql`, `mbstring` e `openssl`
- Composer 2
- Un database MySQL 8 o MariaDB
- Un editor con supporto PHP, ad esempio Visual Studio Code

Per i primi capitoli bastano PHP e un browser; Composer, database ed estensioni
specifiche vengono utilizzati nelle attività che li richiedono.

## Capitoli disponibili

1. [Introduzione a PHP](01-Introduzione/README.md): linguaggio, modello client-server, HTTP, pagine statiche e dinamiche, sviluppo server-side.
2. [Ambiente di sviluppo](02-Ambiente_di_sviluppo/README.md): Web4Student, php.ini, Apache, Nginx, XAMPP, GitHub Codespaces e altre soluzioni online.
3. [Sintassi e costrutti di base](03-Sintassi_e_costrutti_di_base/README.md): variabili, tipi, operatori, strutture condizionali e cicli, con guide, esempi ed esercizi.

## Programma dei capitoli successivi

### Indici dei capitoli in preparazione

4. [Accesso a pagina riservata](04-Accesso_a_pagina_riservata.md): indice del percorso su form di login, controllo delle credenziali e risposta con contenuto riservato.
5. [Form validation](05-Form_validation.md): indice del percorso su validazione lato server, campi obbligatori, tipi, valori consentiti e gestione degli errori.
6. [Gestione delle sessioni nelle applicazioni web](06-Gestione_delle_sessioni_nelle_applicazioni_web.md): indice del percorso sulla persistenza dei dati tra richieste, `$_SESSION`, accesso a più pagine riservate, logout e scadenza.
7. [Login con PHP e MySQL](07-Login_con_PHP_e_MySQL.md): indice del percorso su tabella utenti, PDO, query parametrizzate, hash delle password e integrazione con le sessioni.

Gli argomenti seguenti descrivono il percorso previsto; le guide verranno
collegate all'indice quando saranno disponibili.

### Fondamenti

- Funzioni, file e date
- Programmazione a oggetti
- Composer e autoloading

### Web backend

- HTTP e server PHP: approfondimenti
- Routing e controller
- Form, validazione e upload
- Middleware e sicurezza HTTP
- Template e pagine dinamiche

### Persistenza e API

- Database relazionali con PDO
- Repository e query builder
- ORM con Doctrine
- Autenticazione e autorizzazione
- API REST

### Qualità e consegna

- Gestione degli errori e logging
- Testing
- Architettura e servizi
- CI/CD e qualità del codice
- Deployment

Segui i moduli nell'ordine indicato: ciascuno riusa le competenze del
precedente e amplia il progetto finale.

