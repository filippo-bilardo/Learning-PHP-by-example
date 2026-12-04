# 07 — Intervalli e insiemi di valori consentiti

Specifica i limiti nella regola PHP. Per gli accompagnatori, `min_range` e
`max_range` includono entrambi gli estremi. I valori ammessi sono 0, 1, 2 e 3.

```php
$accompagnatori = filter_var($testo, FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 0, 'max_range' => 3],
]);
```

Per `<select>` o per un gruppo di radio, prepara sul server il catalogo dei
codici ammessi. Il modulo usa `['php' => 'PHP', 'reti' => 'Reti']`. Solo dopo
aver verificato che il dato sia una stringa, cercalo con `array_key_exists()`.
Il riepilogo usa l'etichetta del catalogo. Con una lista di valori puoi anche
usare `in_array($valore, $ammessi, true)` e mantenere il confronto stretto.

Per la checkbox è sufficiente un confronto con `si`. Campo assente, `no` e
un array falliscono la regola. Prova a cambiare temporaneamente il valore di
un'opzione nella tua copia del form e verifica il messaggio sul laboratorio.
[Filtri PHP di validazione](https://www.php.net/manual/en/filter.filters.validate.php)


## Intervalli, cataloghi e regole combinate

Un intervallo è adatto a valori ordinati. Per la scelta del laboratorio
servono invece codici specifici. Un codice può essere formalmente del tipo
`string` e restare estraneo al catalogo. Con una chiave del catalogo ottieni
sia il controllo sia l'etichetta da mostrare nel riepilogo.

```php
$laboratorio = testoRicevuto($campi, 'laboratorio');
if ($laboratorio === null || !array_key_exists($laboratorio, LABORATORI)) {
    $errori['laboratorio'] = 'Scegli un laboratorio tra quelli proposti.';
}
```

Una regola può dipendere da due campi. Per esempio, un docente può richiedere
una nota soltanto a chi sceglie `reti`. Verifica prima che la scelta appartenga
al catalogo e che le note siano testo. Dopo questi controlli verifica il
contenuto delle note per quella scelta specifica. Prova la stessa nota vuota
con `php` e `reti` e documenta i due risultati attesi. Questa variante è
proposta negli esercizi autonomi.

[Traccia delle note obbligatorie per Reti](esercizi/README.md#esercizi-autonomi)

---

[Guida precedente](06-validare_testo_email_e_numeri.md) · [Indice del capitolo](../05-Form_validation.md) · [Guida successiva](08-organizzare_gli_errori.md)
