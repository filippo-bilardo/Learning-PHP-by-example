# 08 — Organizzare gli errori

Usa un array con il nome del campo come chiave. Il form può così mostrare il
messaggio vicino al campo a cui si riferisce. Due `if` distinti permettono di
rilevare due errori nello stesso invio.

```php
$errori = [];
if ($nome === '') {
    $errori['nome'] = 'Inserisci il nome.';
}
if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
    $errori['email'] = 'Inserisci un indirizzo email valido.';
}
```

Con nome vuoto ed email malformata, l'array contiene due elementi. Un
`elseif` dopo il primo controllo impedirebbe al secondo di partire quando
manca il nome. `elseif` è utile invece per controlli sullo stesso campo in
ordine di priorità, come vuoto e poi lunghezza massima.

Nel laboratorio, il riepilogo richiede **sia un POST sia l'assenza di errori**.
Il GET iniziale ha un array di errori vuoto e deve mostrare il modulo.

**Prova tu.** Invia il [modulo breve](esempi/README.md) con entrambi i campi
sbagliati. Controlla quanti messaggi ricevi e dove compaiono.


## Collegare ogni messaggio al campo

Nel modulo completo la chiave `eta` corrisponde al campo con `id="eta"`.
Il campo usa `aria-describedby="messaggio-eta"` per associare il testo di
aiuto o l'errore presente in quel paragrafo. Un messaggio generale segnala
che ci sono correzioni da fare. I messaggi per campo spiegano cosa cambiare.

Un messaggio come «Inserisci un’età intera fra 14 e 100» descrive formato e
intervallo. Se una regola riguarda più campi, scegli dove l'utente può agire.
Per esempio, una conferma email diversa dall'email principale si segnala
accanto a `conferma_email`. Conserva gli altri valori inseriti per evitare
che l'utente debba riscriverli.

> [!TIP]
> **Verifica pratica**
> Invia una richiesta con email errata, età `13` e nome `Ada`. Cerca due
> messaggi distinti, controlla che `Ada` resti nel form e verifica che la
> risposta non contenga il riepilogo. Poi correggi un solo campo e ripeti.

---

[Guida precedente](07-intervalli_e_scelte.md) · [Indice del capitolo](../05-Form_validation.md) · [Guida successiva](09-ripresentare_il_form.md)
