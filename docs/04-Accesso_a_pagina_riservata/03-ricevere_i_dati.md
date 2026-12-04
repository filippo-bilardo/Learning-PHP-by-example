# 03 — Ricevere i dati in PHP

PHP mette il metodo HTTP in `$_SERVER['REQUEST_METHOD']`. I campi di un
normale form POST sono in `$_POST`. Il metodo indica come è arrivata la
richiesta. Le chiavi indicano quali campi sono stati effettivamente ricevuti.

Questo frammento mostra i tre controlli del laboratorio.

```php
$metodo = $_SERVER['REQUEST_METHOD'] ?? '';
$invio = $metodo === 'POST';
$username = $_POST['username'] ?? null;
$passwordPresente = isset($_POST['password']);
```

| Espressione | Risultato |
|---|---|
| `$metodo === 'POST'` | Vero se la richiesta usa POST, anche con il corpo vuoto. |
| `$_POST['username'] ?? null` | Il valore del campo o `null` se la chiave è assente o vale `null`. |
| `isset($_POST['password'])` | Vero se la chiave esiste e il valore è diverso da `null`, anche con una stringa vuota. |

Il laboratorio mostra lo username come testo HTML e dice solo se il campo
password è presente. Apri `ricevi.php` direttamente con il browser e osserva
il `405`. Poi usa il form e osserva il `200`. Una query nell'URL verrebbe
letta da `$_GET`. Il controllo del login legge i valori da `$_POST`.
[Manuale PHP su $_POST](https://www.php.net/manual/en/reserved.variables.post.php)

---

[Guida precedente](02-costruire_il_form.md) · [Indice del capitolo](../04-Accesso_a_pagina_riservata.md) · [Guida successiva](04-controllare_i_campi.md)
