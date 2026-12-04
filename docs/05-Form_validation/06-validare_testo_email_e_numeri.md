# 06 — Validare testo, email e numeri

Il nome deve essere testo non vuoto. Nel modulo completo `strlen()` misura
la lunghezza in byte UTF-8. Il limite è 80 byte per il nome e 500 per le note.
Per esempio, `é` occupa due byte in UTF-8. Se un requisito conta caratteri
anziché byte, valuta `mb_strlen($testo, 'UTF-8')` con l'estensione `mbstring`.
Gli esempi del capitolo usano `strlen()` e funzionano senza quell'estensione.
[Manuale PHP su mb_strlen](https://www.php.net/manual/en/function.mb-strlen.php)

`FILTER_VALIDATE_EMAIL` controlla se il formato è accettato dal filtro.
Per confermare che una casella esista e appartenga alla persona servirebbe un
passaggio ulteriore, per esempio una conferma di ricezione.

```php
$quantita = filter_var('0', FILTER_VALIDATE_INT);
var_dump($quantita);           // int(0)
var_dump($quantita === false); // bool(false)
```

Con `FILTER_VALIDATE_INT` un dato valido produce un intero e un rifiuto
produce `false`. Usa `=== false` perché `0` è un risultato valido. Un cast
come `(int) '12mele'` può produrre `12` senza verificare il testo di partenza.
[Manuale PHP su filter_var](https://www.php.net/manual/en/function.filter-var.php)

**Prova tu.** Nel [modulo quantità](esempi/README.md#2-validare-una-quantità),
prova `0`, `10`, `11`, `2.5` e `12mele` e annota l'esito.


## Prevedere risultati e tipi

Esegui questo frammento autonomo con PHP e osserva sia il valore sia il tipo.

```php
<?php
foreach (['0', '7', '7.5', '12mele', ''] as $testo) {
    var_dump($testo, filter_var($testo, FILTER_VALIDATE_INT));
}
```

`'0'` e `'7'` producono `int(0)` e `int(7)`. Gli altri tre casi producono
`bool(false)`. Con un filtro puoi controllare formato e intervallo prima
di usare il valore in un calcolo. Inizia comunque con `is_string()` quando
il dato viene dal form, così puoi trattare un array inatteso in modo esplicito.

Per il limite del nome, prova 80 e 81 caratteri ASCII. Poi prova 40 e 41
lettere `é`, codificate in UTF-8. Nei due casi da 80 byte il nome è ammesso,
nei due casi oltre 80 byte viene mostrato un errore. Questo rende osservabile
la differenza tra contare byte e contare caratteri. Dichiarare l'unità nei
messaggi del modulo evita che il limite sembri arbitrario.

---

[Guida precedente](05-normalizzare_il_testo.md) · [Indice del capitolo](../05-Form_validation.md) · [Guida successiva](07-intervalli_e_scelte.md)
