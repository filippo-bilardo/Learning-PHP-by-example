# Soluzioni degli esercizi autonomi

Applica i frammenti alla tua copia. I sorgenti di partenza e i percorsi sono
nella [pagina degli esempi](../esempi/README.md).

## Base — Username con maiuscole e minuscole

Dopo il controllo `is_string()`, sostituisci `$username = trim($username);`
con `$username = strtolower(trim($username));`. Usa uno username atteso
tutto minuscolo. Per l'account ASCII `ada`, sia `ADA` sia `Ada` producono la
stessa stringa. Conserva `$password` com'è nel confronto `===`.

Con `ADA` e `Lab-Ada-04` la risposta è 200. Con `ADA` e `lab-Ada-04` è 403.

## Intermedio — Riproporre lo username

Prima dell'HTML prepara il testo da inserire nell'attributo `value`.

```php
$usernamePerIlForm = $metodo === 'POST' ? ($_POST['username'] ?? '') : '';
$usernameHtml = is_string($usernamePerIlForm)
    ? htmlspecialchars($usernamePerIlForm, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')
    : '';
```

Nel campo username aggiungi `value="<?= $usernameHtml ?>"`. Mantieni
l'attributo racchiuso fra virgolette e lascia il campo password privo di
un valore iniziale. Prova uno username come `Ada "A" <3`. Nel sorgente della
risposta le virgolette interne e `<` sono codificati. Un username ricevuto come
array lascia il campo vuoto.

## Avanzato — Distinguere le risposte

Usa come riferimento [verifica.php](../../../www/04-accesso-a-pagina-riservata/separato/verifica.php).
Prima dell'HTML, un metodo diverso da POST imposta 405 e `Allow: POST`.
Il POST chiama `verificaAccesso()`. Mappa `campi_non_validi` a 400 e `negato`
a 403, quindi usa un ramo HTML per ciascun messaggio. Puoi usare sottotitoli
«Controlla i campi» e «Accesso negato» per rendere evidente la differenza.
Mantieni la scheda all'interno del ramo `consentito`.

Apri direttamente il verificatore e prova due invii errati. Verifica i
codici 405, 400 e 403 e controlla che la scheda compaia solo dopo un POST valido.

[Torna agli esercizi](../esercizi/README.md) · [Indice del capitolo](../../04-Accesso_a_pagina_riservata.md)
