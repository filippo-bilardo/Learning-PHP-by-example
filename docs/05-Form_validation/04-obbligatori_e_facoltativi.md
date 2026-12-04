# 04 — Campi obbligatori e facoltativi

Decidi prima che cosa significa «completo» per il campo. Il nome richiede
una stringa con del testo. Le note possono mancare oppure contenere testo
vuoto. Il numero di accompagnatori può essere zero.

| Stato di `$dati['campo']` | `isset(...)` | `array_key_exists('campo', $dati)` | `empty(...)` |
|---|---|---|---|
| Chiave assente | `false` | `false` | `true` |
| `null` | `false` | `true` | `true` |
| `''` | `true` | `true` | `true` |
| `'0'` | `true` | `true` | `true` |
| `'Ada'` | `true` | `true` | `false` |

Se devi distinguere `'0'` dalla stringa vuota dopo aver verificato il tipo,
usa `$valore === ''`. Per le note, `array_key_exists()` consente di accettare
una chiave assente e rifiutare una chiave arrivata con un valore di tipo array.
Per la checkbox, la mancata selezione di solito omette il campo. Controlla
in PHP che il valore ricevuto corrisponda esattamente a `si`.
[Controlli di presenza in PHP](../03-Sintassi_e_costrutti_di_base/03-strutture_condizionali.md#valori-opzionali-isset-ed-empty)

**Prova tu.** Compila tutti i campi validi e lascia le note vuote. Ripeti
senza spuntare le regole, con i controlli del browser disattivati nella tua copia.
Confronta le due risposte.


## Tre campi, tre regole

Il nome è obbligatorio. Anche un campo presente con `''` va corretto. Per
una nota facoltativa, l'assenza può diventare una stringa vuota, purché il
valore ricevuto abbia il tipo giusto quando è presente. La checkbox richiede
invece una conferma precisa. Il valore di prova `no` è presente e non vuoto,
ma non corrisponde al valore `si` previsto dal form.

```php
$note = array_key_exists('note', $campi)
    ? testoRicevuto($campi, 'note')
    : '';

if ($note === null) {
    $errori['note'] = 'Le note devono essere testo.';
}
```

In questo frammento, `null` è il segnale di un tipo inatteso perché l'assenza
è stata gestita prima. Prova a ragionare sulla differenza tra un form che
omette `note` e un campo `note[]` inviato con una selezione.

Per una quantità, prepara un caso con `0` e uno con stringa vuota. Entrambi
possono produrre `true` con `empty()`, ma soltanto il primo diventa un intero
ammesso da `FILTER_VALIDATE_INT`. Definisci il controllo partendo dalla
regola del campo e scegli un confronto esplicito per l'esito.

---

[Guida precedente](03-acquisire_i_dati.md) · [Indice del capitolo](../05-Form_validation.md) · [Guida successiva](05-normalizzare_il_testo.md)
