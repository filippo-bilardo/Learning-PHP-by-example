# 05 — Normalizzare il testo quando opportuno

Normalizzare significa applicare una trasformazione prevista dalle regole.
Il modulo toglie gli spazi marginali a nome ed email. `trim(' Ada ')`
produce `'Ada'`. Con il solo spazio, `trim()` produce `''` e il nome risulta
vuoto. Gli spazi interni di `Ada Rossi` restano al loro posto.

L'ordine conta. Estrai prima una stringa, poi normalizza il testo e applica
il controllo sul vuoto. In una password gli spazi fanno parte del valore
scelto dall'utente, quindi nel laboratorio del capitolo 04 la confrontiamo
così come è arrivata.

> [!TIP]
> **Best practice**
> Definisci una trasformazione per ogni campo che ne ha bisogno. Usa `trim()`
> per un nome solo se la regola del form prevede la rimozione degli spazi ai bordi.

**Prova tu.** Invia ` Ada ` e ` ada@example.test ` al [modulo breve](esempi/README.md).
Controlla il riepilogo. Poi invia uno spazio al posto del nome.
[Manuale PHP su trim](https://www.php.net/manual/en/function.trim.php)


## Dichiarare cosa cambia e quando

Una trasformazione può rendere accettabile un dato che rispetta la regola
una volta ripulito. Può anche perdere informazioni. Per valutare una scelta,
annota il dato originale, il testo dopo la trasformazione e il controllo che
riceve quel testo.

| Input | Regola scelta nel corso | Dato da controllare |
|---|---|---|
| `' Ada Rossi '` | Rimuovi gli spazi ai bordi del nome. | `'Ada Rossi'` |
| `' ada@example.test '` | Rimuovi gli spazi ai bordi dell'email. | `'ada@example.test'` |
| `'0'` | Controlla il formato con il filtro intero. | L'intero `0` se il filtro riesce. |
| Una password con uno spazio finale | Conserva tutti i caratteri. | La stringa originale. |
| Note con più righe | Conserva il testo e verifica il limite. | Le note ricevute. |

Nel form breve la stringa `"  "` diventa vuota prima del controllo. Nel
modulo completo la lunghezza del nome è calcolata dopo questo passaggio.
Se si inverte l'ordine, spazi superflui possono far superare il limite a un
nome che sarebbe ammesso. Per le note controlla invece il limite sul testo
che decidi effettivamente di usare. Applica l'escaping quando produci HTML.

---

[Guida precedente](04-obbligatori_e_facoltativi.md) · [Indice del capitolo](../05-Form_validation.md) · [Guida successiva](06-validare_testo_email_e_numeri.md)
