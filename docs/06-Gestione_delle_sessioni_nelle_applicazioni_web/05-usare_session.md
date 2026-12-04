# 05 — Usare la superglobale $_SESSION

La superglobale è un array associativo. Una chiave descrive il significato del dato, per esempio `visite` per il numero di richieste al contatore e `visualizzazione` per la scelta fra elenco e schede.

## Prevedere il risultato

Parti da una nuova sessione. Lo snippet presuppone che sia già stata avviata.

```php
$_SESSION['visite'] = ($_SESSION['visite'] ?? 0) + 1;
$_SESSION['visualizzazione'] = 'schede';

echo $_SESSION['visite']; // 1 al primo passaggio
echo $_SESSION['visualizzazione']; // schede

unset($_SESSION['visualizzazione']);
echo $_SESSION['visualizzazione'] ?? 'elenco'; // elenco
```

| Valore per la chiave `visite` | `isset($_SESSION['visite'])` | `$_SESSION['visite'] ?? 9` |
|---|---|---|
| Chiave assente | `false` | `9` |
| `null` | `false` | `9` |
| `0` | `true` | `0` |

`isset()` risponde alla domanda «c'è un valore diverso da `null`?». Se serve distinguere la chiave assente dalla chiave impostata a `null`, usa `array_key_exists()`. Il valore restituito da `??` va assegnato alla sessione soltanto se vuoi salvare davvero l'impostazione predefinita. Con `unset()` elimini una singola chiave. Fai la prova nel laboratorio delle preferenze e controlla che il contatore mantenga il numero raggiunto.

Conserva dati semplici, piccoli e coerenti con la durata della visita. Una password serve al confronto durante il login e la copia della riga utente aggiungerebbe dati inutili. Il laboratorio conserva identificativo, nome e orari dell'accesso.

---

[Guida precedente](04-avviare_e_riprendere_la_sessione.md) · [Indice del capitolo](README.md) · [Guida successiva](06-condividere_dati_tra_pagine.md)
