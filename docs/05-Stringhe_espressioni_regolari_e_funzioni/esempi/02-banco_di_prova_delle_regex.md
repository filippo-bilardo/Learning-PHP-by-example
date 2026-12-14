# Esempio 02 — Banco di prova delle regex

Guida di riferimento: [02 — Le espressioni regolari in PHP](../02-le_espressioni_regolari_in_php.md).

## Obiettivo

Provare un pattern PCRE su più stringhe in una volta, vedere l'esito di
`preg_match` (`1`, `0` o `false`), i gruppi catturati e il messaggio di
errore di un pattern non valido.

## File e avvio

| File | Ruolo |
|---|---|
| [02-regex.php](../../../www/05-stringhe-espressioni-regolari-e-funzioni/esempi/02-regex.php) | Banco di prova |
| [supporto.php](../../../www/05-stringhe-espressioni-regolari-e-funzioni/supporto.php) | `testoRicevuto()` e `h()` |

`GET http://127.0.0.1:8000/05-stringhe-espressioni-regolari-e-funzioni/esempi/02-regex.php` → 200.
Il form usa GET, quindi ogni prova ha un URL che si può copiare e condividere.

| Parametro | Significato |
|---|---|
| `pronto` | Pattern predefinito: `cap`, `provincia`, `username`, `nome`, `codice_fiscale`, `data`, `ancora` |
| `pattern` | Pattern completo di delimitatori e modificatori, per esempio `~^[0-9]{5}\z~` |
| `prove` | Stringhe di prova, una per riga |
| `acapo=1` | Aggiunge `\n` alla fine di ogni stringa |

> [!WARNING]
> Il banco di prova esegue pattern scritti dall'utente. È uno strumento di
> laboratorio da usare in locale o in Codespaces: non pubblicarlo su un
> server raggiungibile da tutti.

## Come funziona

Un pattern non valido fa emettere a `preg_match` un warning e restituire
`false`. La funzione `provaPattern()` intercetta il warning con
`set_error_handler()` e lo mostra nella tabella invece di stamparlo in cima
alla pagina.

```php
set_error_handler(static function (int $livello, string $messaggio) use (&$avviso): bool {
    $avviso = $messaggio;
    return true; // warning gestito
});
$esito = preg_match($pattern, $testo, $gruppi);
restore_error_handler();
```

`ini_set('pcre.backtrack_limit', '100000')` abbassa il limite di
backtracking: un pattern scritto male fallisce con `false` e il messaggio
«Backtrack limit exhausted» invece di occupare il server.

## Risultati attesi

| Pattern pronto | Stringa | Esito |
|---|---|---|
| `nome` | `Niccolò`, `D'Angelo`, `Anna Maria` | `1` |
| `nome` | `Anna  Maria` (due spazi), `R2D2` | `0` |
| `data` | `2026-12-12` | `1`, con i gruppi `2026`, `12`, `12` |
| `data` | `2026-02-30` | `1`: la regex controlla la forma, non l'esistenza della data |
| `ancora` (`\z`) con `acapo=1` | `20121` seguito da `\n` | `0` |
| pattern `~^[0-9]{5}$~` con `acapo=1` | `20121` seguito da `\n` | `1`: `$` accetta l'a capo finale |
| pattern `~(a~` | qualunque | `false` e «missing closing parenthesis» |

## Casi da provare

1. Scegli `cap`, poi togli le ancore (`~[0-9]{5}~`) e prova `abc201219xyz`.
2. Scegli `nome` e togli il modificatore `u`: osserva che cosa succede a `Niccolò`.
3. Scrivi `/[!@#$%^&*()_+<>/?]/` e leggi l'errore: è il bug della regex della
   password discusso nella guida 02. Correggilo cambiando delimitatore.

---

[Esempio precedente](01-operazioni_sulle_stringhe.md) · [Esempi del capitolo](README.md) · [Esempio successivo](03-libreria_di_funzioni_di_validazione.md)
