# 05 — Preparare gli utenti di prova e gli hash

Una funzione di hash per password produce una rappresentazione da conservare e verificare. La cifratura prevede una chiave con cui recuperare il dato originale. La procedura di login richiede soltanto di verificare che la password immessa corrisponda, perciò usa un hash adatto alle password.

## Verificare due hash della stessa password

Salva questo esempio in un file locale ed eseguilo con PHP da terminale. Usa soltanto la password fittizia del frammento.

```php
<?php
$password = 'Una-password-di-prova!';
$primo = password_hash($password, PASSWORD_DEFAULT);
$secondo = password_hash($password, PASSWORD_DEFAULT);

var_dump($primo === $secondo); // Normalmente false
var_dump(password_verify($password, $primo)); // true
var_dump(password_verify($password, $secondo)); // true
var_dump(password_verify('diversa', $primo)); // false
```

PHP genera un salt casuale e lo include nell'hash insieme a informazioni sull'algoritmo e sui parametri. Per questo la verifica si fa con `password_verify()` sul valore originale ricevuto e sull'hash conservato. Ricalcolare un nuovo hash e confrontare le stringhe fallirebbe anche con una password giusta.

Il popolamento genera gli hash nel terminale, inserisce tre account in una transazione e lascia intatte le righe dimostrative già presenti. In caso di errore durante gli inserimenti esegue il rollback. Le password di laboratorio servono al collaudo. Una password reale va scelta e trattata fuori dagli script pubblicati. Il campo da 255 caratteri accoglie valori di lunghezza diversa se `PASSWORD_DEFAULT` cambia in futuro. [PHP: password_hash](https://www.php.net/manual/en/function.password-hash.php) · [PHP: password_verify](https://www.php.net/manual/en/function.password-verify.php)

---

[Guida precedente](04-progettare_la_tabella_utenti.md) · [Indice del capitolo](README.md) · [Guida successiva](06-connessione_pdo.md)
