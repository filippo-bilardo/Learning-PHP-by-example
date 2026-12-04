# 04 — Controllare i campi ricevuti

Un controllo utile risponde nell'ordine a tre domande. Il campo è arrivato?
Contiene una stringa? La stringa è utilizzabile? Dopo `?? null`, `is_string()`
esclude sia i campi mancanti sia gli array. Solo dopo puoi usare `trim()`.

Questo frammento è tratto dalla funzione che verifica le credenziali.

```php
$username = $campi['username'] ?? null;
$password = $campi['password'] ?? null;

if (!is_string($username) || !is_string($password)) {
    return 'campi_non_validi';
}

$username = trim($username);
if ($username === '' || $password === '') {
    return 'campi_non_validi';
}
```

Lo username `' ada '` diventa `'ada'`. La password conserva ogni carattere,
compresi gli spazi. La stringa `'0'` supera il controllo sul vuoto e arriva
al confronto delle credenziali. Un filtro con `empty()` scarterebbe anche
`'0'`. PHP può ricevere un array da un form con un campo chiamato
`username[]`, quindi il controllo del tipo è utile prima di elaborare il testo.
[Tipi di dati e superglobali](../03-Sintassi_e_costrutti_di_base/01-variabili_tipi_dati.md#variabili-superglobali)

Prova a inviare uno username composto da soli spazi e poi `0`. In quale caso
il programma segnala un campo vuoto? In quale arriva al confronto?

---

[Guida precedente](03-ricevere_i_dati.md) · [Indice del capitolo](../04-Accesso_a_pagina_riservata.md) · [Guida successiva](05-credenziali_di_laboratorio.md)
