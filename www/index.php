<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Learning PHP by Example</title>
    <style>
        body { max-width: 850px; margin: 3rem auto; padding: 0 1rem; font: 1.1rem/1.6 system-ui, sans-serif; color: #243047; }
        h1, h2 { color: #494c80; }
        a { color: #393e91; }
        li { margin-bottom: .6rem; }
        code { background: #f0f0f7; padding: .15rem .3rem; }
    </style>
</head>
<body>
    <h1>Learning PHP by Example</h1>
    <p>Un corso pratico per imparare lo sviluppo web lato server con PHP 8.3,
        partendo da piccoli esempi fino a form, sessioni, database e API.</p>
    <p>Leggi le guide, esegui gli esempi e modifica il codice per osservare
        come cambia la risposta del server.</p>

    <h2>Guide del corso</h2>
    <p>Le guide si aprono su GitHub; i sorgenti si trovano nella cartella <code>docs</code>.</p>
    <h3>01 — Introduzione a PHP</h3>
    <ul>
        <li><a href="https://github.com/filippo-bilardo/Learning-PHP-by-example/blob/main/docs/README.md">Indice del corso</a></li>
        <li><a href="https://github.com/filippo-bilardo/Learning-PHP-by-example/blob/main/docs/01-Introduzione/README.md">Prima esercitazione</a></li>
        <li><a href="https://github.com/filippo-bilardo/Learning-PHP-by-example/blob/main/docs/01-Introduzione/01-introduzione_a_php.md">Introduzione a PHP</a></li>
        <li><a href="https://github.com/filippo-bilardo/Learning-PHP-by-example/blob/main/docs/01-Introduzione/02-modello_client_server_multilivello.md">Il modello client-server</a></li>
        <li><a href="https://github.com/filippo-bilardo/Learning-PHP-by-example/blob/main/docs/01-Introduzione/03-il_protocollo_http.md">Il protocollo HTTP</a></li>
        <li><a href="https://github.com/filippo-bilardo/Learning-PHP-by-example/blob/main/docs/01-Introduzione/04-pagine_web_statiche_e_dinamiche.md">Pagine web statiche e dinamiche</a></li>
        <li><a href="https://github.com/filippo-bilardo/Learning-PHP-by-example/blob/main/docs/01-Introduzione/05-sviluppo_server_side.md">Sviluppo server-side</a></li>
        <li><a href="https://github.com/filippo-bilardo/Learning-PHP-by-example/blob/main/.devcontainer/README.md">Ambiente Codespaces</a></li>
    </ul>

    <h3>02 — Ambiente di sviluppo</h3>
    <ul>
        <li><a href="https://github.com/filippo-bilardo/Learning-PHP-by-example/blob/main/docs/02-Ambiente_di_sviluppo/README.md">Presentazione e indice del capitolo</a></li>
        <li><a href="https://github.com/filippo-bilardo/Learning-PHP-by-example/blob/main/docs/02-Ambiente_di_sviluppo/01-componenti_e_strumenti.md">Componenti e strumenti</a></li>
        <li><a href="https://github.com/filippo-bilardo/Learning-PHP-by-example/blob/main/docs/02-Ambiente_di_sviluppo/02-web4student.md">Web4Student</a></li>
        <li><a href="https://github.com/filippo-bilardo/Learning-PHP-by-example/blob/main/docs/02-Ambiente_di_sviluppo/03-configurazione_php_ini.md">Configurazione di PHP e php.ini</a></li>
        <li><a href="https://github.com/filippo-bilardo/Learning-PHP-by-example/blob/main/docs/02-Ambiente_di_sviluppo/04-apache_e_configurazione.md">Apache e sua configurazione</a></li>
        <li><a href="https://github.com/filippo-bilardo/Learning-PHP-by-example/blob/main/docs/02-Ambiente_di_sviluppo/05-nginx_e_configurazione.md">Nginx e sua configurazione</a></li>
        <li><a href="https://github.com/filippo-bilardo/Learning-PHP-by-example/blob/main/docs/02-Ambiente_di_sviluppo/06-ambiente_locale_con_xampp.md">Ambiente locale con XAMPP</a></li>
        <li><a href="https://github.com/filippo-bilardo/Learning-PHP-by-example/blob/main/docs/02-Ambiente_di_sviluppo/07-sviluppo_online_con_github_e_codespaces.md">Sviluppo online con GitHub e Codespaces</a></li>
        <li><a href="https://github.com/filippo-bilardo/Learning-PHP-by-example/blob/main/docs/02-Ambiente_di_sviluppo/08-altre_soluzioni_online.md">Altre soluzioni di sviluppo online</a></li>
        <li><a href="https://github.com/filippo-bilardo/Learning-PHP-by-example/blob/main/docs/02-Ambiente_di_sviluppo/esercizi/README.md">Esercizi guidati: Web4Student, Git e GitHub, Codespaces</a></li>
    </ul>

    <h3>03 — Sintassi e costrutti di base</h3>
    <ul>
        <li><a href="https://github.com/filippo-bilardo/Learning-PHP-by-example/blob/main/docs/03-Sintassi_e_costrutti_di_base/README.md">Presentazione e indice del capitolo</a></li>
        <li><a href="https://github.com/filippo-bilardo/Learning-PHP-by-example/blob/main/docs/03-Sintassi_e_costrutti_di_base/01-variabili_tipi_dati.md">Variabili e tipi di dati</a></li>
        <li><a href="https://github.com/filippo-bilardo/Learning-PHP-by-example/blob/main/docs/03-Sintassi_e_costrutti_di_base/02-operatori.md">Operatori</a></li>
        <li><a href="https://github.com/filippo-bilardo/Learning-PHP-by-example/blob/main/docs/03-Sintassi_e_costrutti_di_base/03-strutture_condizionali.md">Strutture condizionali</a></li>
        <li><a href="https://github.com/filippo-bilardo/Learning-PHP-by-example/blob/main/docs/03-Sintassi_e_costrutti_di_base/04-cicli_iterazioni.md">Cicli e iterazioni</a></li>
    </ul>

    <h3>04 — Accesso a pagina riservata</h3>
    <ul>
        <li><a href="https://github.com/filippo-bilardo/Learning-PHP-by-example/blob/main/docs/04-Accesso_a_pagina_riservata/README.md">Guide ed esercizi</a></li>
        <li><a href="04-accesso-a-pagina-riservata/">Laboratorio di accesso per la singola richiesta</a></li>
    </ul>

    <h3>05 — Stringhe, espressioni regolari e funzioni</h3>
    <ul>
        <li><a href="https://github.com/filippo-bilardo/Learning-PHP-by-example/blob/main/docs/05-Stringhe_espressioni_regolari_e_funzioni/README.md">Guide ed esercizi</a></li>
        <li><a href="05-stringhe-espressioni-regolari-e-funzioni/esempi/">Esempi su stringhe, regex, funzioni e separazione fra PHP e HTML</a></li>
    </ul>

    <h3>06 — Form validation</h3>
    <ul>
        <li><a href="https://github.com/filippo-bilardo/Learning-PHP-by-example/blob/main/docs/06-Form_validation/README.md">Guide ed esercizi</a></li>
        <li><a href="06-form-validation/esempi/">Esempi di validazione HTML5, PHP e JavaScript</a></li>
        <li><a href="06-form-validation/">Laboratorio di iscrizione e validazione</a></li>
    </ul>

    <h3>07 — Gestione delle sessioni nelle applicazioni web</h3>
    <ul>
        <li><a href="https://github.com/filippo-bilardo/Learning-PHP-by-example/blob/main/docs/07-Gestione_delle_sessioni_nelle_applicazioni_web/README.md">Guide ed esercizi</a></li>
        <li><a href="07-gestione-delle-sessioni/">Laboratorio di accesso, sessione e logout</a></li>
        <li><a href="07-gestione-delle-sessioni/esempi/contatore.php">Contatore e preferenze</a></li>
    </ul>

    <h3>08 — Login con PHP e MySQL</h3>
    <ul>
        <li><a href="https://github.com/filippo-bilardo/Learning-PHP-by-example/blob/main/docs/08-Login_con_PHP_e_MySQL/README.md">Guide ed esercizi</a></li>
        <li><a href="08-login-con-php-e-mysql/">Laboratorio di login con account MySQL</a></li>
    </ul>

    <h2>Esempi da eseguire</h2>
    <ol>
        <li><a href="01-hello-php/">Hello PHP</a>: un saluto generato con <code>echo</code> e le informazioni di <code>phpinfo()</code>.</li>
        <li><a href="02-pagina-riservata/">Pagina riservata</a>: un form di login e una sessione PHP.</li>
        <li><a href="03-sintassi-e-costrutti-di-base/">Sintassi e costrutti di base</a>: 22 esempi PHP con codice e risultato e un laboratorio sulle superglobali.</li>
    </ol>
</body>
</html>
