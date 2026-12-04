# 08 — Mostrare il contenuto riservato

PHP genera la scheda soltanto nel ramo in cui l'esito è `consentito`.
Il controllo deve precedere la generazione della risposta. Una pagina HTML
pubblica con la scheda avrebbe un indirizzo apribile direttamente.

Nel sorgente dell'esempio trovi questo frammento.

```php
<?php if ($esito === 'consentito'): ?>
    <h2>Accesso consentito</h2>
    <p>Materiale riservato: scheda del laboratorio A.</p>
<?php endif; ?>
```

> [!WARNING]
> **Errori comuni**
> Nascondere una sezione con `display: none` modifica la visualizzazione.
> Il testo è ancora nel corpo della risposta e può essere letto dal browser.
> Verifica la risposta HTTP prima di considerare protetto un contenuto.

In **Network → Response**, cerca `scheda del laboratorio A` dopo un invio
riuscito. Ripeti la ricerca dopo una password errata e aprendo `index.php`
direttamente con GET. La frase compare soltanto nella risposta al POST valido.
[Flusso delle richieste HTTP](../01-Introduzione/03-il_protocollo_http.md)

---

[Guida precedente](07-generare_la_risposta.md) · [Indice del capitolo](../04-Accesso_a_pagina_riservata.md) · [Guida successiva](09-organizzare_l_esempio_completo.md)
