# Esempio 01 — Operazioni sulle stringhe

Guida di riferimento: [01 — Le stringhe in PHP](../01-le_stringhe_in_php.md).

## Obiettivo

Osservare il risultato delle funzioni principali sulle stringhe applicate a
un testo che contiene spazi ai bordi, una lettera accentata e un apostrofo,
e confrontare apici singoli, doppi apici, heredoc e nowdoc.

## File e avvio

| File | Ruolo |
|---|---|
| [01-stringhe.php](../../../www/05-stringhe-espressioni-regolari-e-funzioni/esempi/01-stringhe.php) | Pagina dell'esempio |
| [supporto.php](../../../www/05-stringhe-espressioni-regolari-e-funzioni/supporto.php) | Funzioni `testoRicevuto()` e `h()` |
| [stile.css](../../../www/05-stringhe-espressioni-regolari-e-funzioni/esempi/stile.css) | Stile comune degli esempi |

Dalla radice del repository avvia il server e apri la pagina.

```bash
php -S 127.0.0.1:8000 -t www
```

`GET http://127.0.0.1:8000/05-stringhe-espressioni-regolari-e-funzioni/esempi/01-stringhe.php` → 200.
Il parametro facoltativo `?testo=` sostituisce il testo predefinito
`"  Niccolò D'Angelo  "`.

## Come funziona

Lo script prepara un array di righe `[codice mostrato, risultato]` e le
stampa in una tabella. Il risultato passa per `var_export()`, che mostra il
tipo (`false`, `8`, `'testo'`) e rende visibili gli spazi.

```php
$righe = [
    ['strlen($testo)', strlen($testo)],
    ['mb_strlen($testo)', $mb ? mb_strlen($testo) : 'mbstring non disponibile'],
    ['strtoupper($pulito)', strtoupper($pulito)],
    // ...
];
```

`$mb = function_exists('mb_strlen')` permette alla pagina di funzionare anche
senza l'estensione mbstring, indicandolo nella tabella. La seconda parte
scrive il codice di confronto in un **nowdoc**, così può mostrarlo senza che
PHP interpreti `$nome` o `\n`.

Ogni valore stampato nell'HTML passa per `h()`: anche il testo inserito
dall'utente con `?testo=<script>` viene mostrato come testo.

## Risultato atteso (PHP 8.3 con mbstring)

| Espressione | Risultato |
|---|---|
| `strlen($testo)` | `21` |
| `mb_strlen($testo)` | `20` |
| `strtoupper($pulito)` | `'NICCOLò D\'ANGELO'` |
| `mb_strtoupper($pulito)` | `'NICCOLÒ D\'ANGELO'` |
| `substr($pulito, 0, 7)` | `'Niccol'` seguito da un byte non valido (mostrato come `�`) |
| `mb_substr($pulito, 0, 7)` | `'Niccolò'` |
| `strpos($pulito, " ")` | `8` (posizione in byte) |
| `strpos($pulito, "#")` | `false` |
| `$a = 'Ciao $nome\n'` | `'Ciao $nome\\n'` |
| `$b = "Ciao $nome\n"` | `'Ciao Ada'` seguito da un a capo |
| `$d` (nowdoc) | `'Ciao {$nome}!'` |

## Casi da provare

- `?testo=%20%20%20` (solo spazi): `trim()` produce `''`, `explode()` un array
  con una stringa vuota.
- `?testo=<b>ciao</b>`: la pagina mostra i tag come testo; l'ultima riga
  mostra la versione codificata da `htmlspecialchars()`.
- `?testo=Città`: `strlen` vale 6, `mb_strlen` 5.

---

[Esempi del capitolo](README.md) · [Esempio successivo](02-banco_di_prova_delle_regex.md)
