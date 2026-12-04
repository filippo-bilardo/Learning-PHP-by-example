# 03 — Acquisire dati senza supposizioni

Leggi prima il metodo in `$_SERVER['REQUEST_METHOD']`. Il GET mostra il
modulo vuoto. Il POST legge i campi da `$_POST` ed esegue i controlli. Così un
POST con il corpo vuoto viene trattato come un invio da validare.

In `supporto.php`, `testoRicevuto()` estrae una stringa oppure restituisce
`null` se la chiave manca o contiene un valore di altro tipo.

```php
function testoRicevuto(array $campi, string $nome): ?string
{
    $valore = $campi[$nome] ?? null;
    return is_string($valore) ? $valore : null;
}
```

Un campo con `name="nome"` invia normalmente una stringa. Un campo con
`name="nome[]"` può invece far arrivare un array. L'helper permette di
controllare entrambi i casi prima di chiamare funzioni come `trim()`.
Quando serve sapere se una chiave era presente, verifica anche l'array
originale, come facciamo per le note facoltative.
[Manuale PHP su $_POST](https://www.php.net/manual/en/reserved.variables.post.php)

**Prova tu.** Confronta il risultato dell'helper con `['nome' => 'Ada']`,
`[]`, `['nome' => ['Ada']]` e `['nome' => '']`.


## Leggere la fonte giusta e conservare l'informazione utile

Supponi di aprire un form su `index.php?nome=Grace` e poi di inviare `Ada`
nel campo `nome`. La richiesta POST può avere entrambi i valori. Per la
validazione del form il laboratorio usa `$_POST['nome']`, che contiene
`Ada`. Un parametro in `$_GET` non riempie un campo mancante del modulo.

| Valore ricevuto in `$_POST` | Esito dell'helper | Passo successivo |
|---|---|---|
| `['nome' => 'Ada']` | `'Ada'` | Applica le regole sul testo. |
| `['nome' => '']` | `''` | Verifica se il campo può essere vuoto. |
| `[]` | `null` | Gestisci l'assenza. |
| `['nome' => ['Ada']]` | `null` | Rifiuta il tipo inatteso. |

L'helper semplifica la lettura di un campo obbligatorio, perché valore
assente e tipo inatteso richiedono entrambi una correzione. Per un campo
facoltativo quei casi portano a esiti diversi. L'assenza delle note è
ammessa. Una chiave `note` inviata come array deve produrre un errore.
Per questo `validaIscrizione()` verifica prima `array_key_exists('note', $campi)`.

> [!NOTE]
> **Verifica rapida**
> Un normale form POST usa una codifica che PHP interpreta in `$_POST`.
> Con `fetch()` e `FormData` funziona lo stesso principio. Un corpo JSON
> va invece letto da `php://input`.

[Guida al postback](../03-Sintassi_e_costrutti_di_base/06-postback.md)

---

[Guida precedente](02-controlli_del_browser_e_di_php.md) · [Indice del capitolo](../05-Form_validation.md) · [Guida successiva](04-obbligatori_e_facoltativi.md)
