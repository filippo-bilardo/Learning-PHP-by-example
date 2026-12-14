# Esercizio guidato 02 — Progettare e provare le regex

Guida di riferimento: [02 — Le espressioni regolari in PHP](../02-le_espressioni_regolari_in_php.md).
Esempio collegato: [02 — Banco di prova delle regex](../esempi/02-banco_di_prova_delle_regex.md).

## Scenario e obiettivo

Il form di **anagrafica utenti** del capitolo 06 chiede CAP, provincia,
nome, cognome, codice fiscale e cellulare. Ognuno ha un formato preciso. In
questo esercizio progetti un pattern per ciascun dato con il banco di prova,
poi scrivi uno script da terminale che verifica tutti i pattern su una
tabella di casi. Nell'[esercizio 03](03-scrivere_e_provare_i_validatori.md)
gli stessi pattern diventeranno funzioni di validazione.

**Prerequisiti:** guide 01 e 02; array e `foreach` del capitolo 03.

## Ambiente e file

| Voce | Valore |
|---|---|
| Strumento di progettazione | `http://127.0.0.1:8000/05-stringhe-espressioni-regolari-e-funzioni/esempi/02-regex.php` |
| Directory di lavoro | `www/cap05-esercizi/` nella tua copia del repository |
| File da creare | `prove-regex.php` |
| Esecuzione delle prove | `php www/cap05-esercizi/prove-regex.php` dalla radice del repository |

## Passi guidati

### 1. Progetta i pattern nel banco di prova

Per ogni riga della tabella incolla il pattern nel banco di prova e le
stringhe di prova, una per riga. Annota l'esito **prima** di premere «Prova».

| Dato | Pattern | Devono dare 1 | Devono dare 0 |
|---|---|---|---|
| CAP | `/^[0-9]{5}\z/` | `20121`, `00100` | `2012`, `2O121`, `20121 ` |
| Provincia | `/^[A-Z]{2}\z/` | `MI`, `RM` | `mi`, `MIL`, `M1` |
| Nome | `/^\p{L}+(?: \p{L}+)*\z/u` | `Anna`, `Anna Maria`, `Niccolò` | `Anna  Maria`, `Anna2`, ` Anna` |
| Cognome | `/^\p{L}+(?:[ \'’-]\p{L}+)*\z/u` | `Rossi`, `D'Angelo`, `Rossi-Bianchi`, `De Luca` | `Rossi--Bianchi`, `'Angelo` |
| Codice fiscale | `/^[A-Z]{6}[0-9LMNPQRSTUV]{2}[ABCDEHLMPRST][0-9LMNPQRSTUV]{2}[A-Z][0-9LMNPQRSTUV]{3}[A-Z]\z/` | `RSSMRA80A01F205X` | `RSSMRA80A01F205`, `RSSMRA80Z01F205X` |
| Cellulare (12 cifre con 39) | `/^39[0-9]{10}\z/` | `393331234567` | `3331234567`, `39333123456` |

Nel banco di prova il campo «pattern» vuole il pattern completo, così come lo
scrivi in PHP ma **senza** gli apici esterni: per il cognome scrivi
`/^\p{L}+(?:[ '’-]\p{L}+)*\z/u`.

Poi fai tre esperimenti e annota che cosa succede:

1. togli il modificatore `u` dal pattern del nome e prova `Niccolò`;
2. sostituisci `\z` con `$` nel CAP e prova con la casella «a capo» attiva;
3. togli `^` e `\z` dal CAP e prova `abc201219xyz`.

### 2. Lo script di prova

Il banco di prova è comodo per esplorare, ma ogni volta bisogna incollare
pattern e stringhe. Uno script raccoglie tutte le prove in un array e le
ripete in un secondo dopo ogni modifica.

Crea `prove-regex.php`. Ogni elemento di `$pattern` associa un nome al
pattern; ogni caso di `$casi` indica quale pattern usare, la stringa e il
risultato atteso di `preg_match()`.

```php
<?php
declare(strict_types=1);

// Pattern dei dati anagrafici: apici singoli, così \ e $ restano letterali.
$pattern = [
    'cap'       => '/^[0-9]{5}\z/',
    'provincia' => '/^[A-Z]{2}\z/',
    'nome'      => '/^\p{L}+(?: \p{L}+)*\z/u',
    'cognome'   => '/^\p{L}+(?:[ \'’-]\p{L}+)*\z/u',
    'cf'        => '/^[A-Z]{6}[0-9LMNPQRSTUV]{2}[ABCDEHLMPRST][0-9LMNPQRSTUV]{2}[A-Z][0-9LMNPQRSTUV]{3}[A-Z]\z/',
    'cellulare' => '/^39[0-9]{10}\z/',
];

// [nome del pattern, stringa, risultato atteso di preg_match]
$casi = [
    ['cap', '20121', 1],
    ['cap', '00100', 1],
    ['cap', '2012', 0],
    ['cap', '2O121', 0],
    ['cap', "20121\n", 0],
    ['provincia', 'MI', 1],
    ['provincia', 'mi', 0],
    ['provincia', 'MIL', 0],
    ['nome', 'Anna Maria', 1],
    ['nome', 'Niccolò', 1],
    ['nome', 'Anna  Maria', 0],
    ['nome', 'Anna2', 0],
    ['cognome', "D'Angelo", 1],
    ['cognome', 'Rossi-Bianchi', 1],
    ['cognome', 'Rossi--Bianchi', 0],
    ['cf', 'RSSMRA80A01F205X', 1],
    ['cf', 'RSSMRA80A01F205', 0],
    ['cf', 'RSSMRA80Z01F205X', 0],
    ['cellulare', '393331234567', 1],
    ['cellulare', '3331234567', 0],
];

$superati = 0;
foreach ($casi as [$nome, $testo, $atteso]) {
    $ottenuto = preg_match($pattern[$nome], $testo);
    $ok = $ottenuto === $atteso;
    if ($ok) {
        $superati++;
    }
    printf("%s %-10s %-20s => %s\n", $ok ? 'OK' : 'KO', $nome, var_export($testo, true), var_export($ottenuto, true));
}
printf("Casi superati: %d su %d\n", $superati, count($casi));
```

`var_export()` mostra la stringa tra apici, così uno spazio o un `\n` finale
si vede. Il caso `"20121\n"` verifica l'ancora `\z`: con `$` il risultato
sarebbe `1`.

**Prevedi**, poi verifica cambiando temporaneamente lo script:

1. che cosa stampa la riga di `Niccolò` se togli `u` dal pattern del nome?
2. che cosa succede al caso `"20121\n"` se sostituisci `\z` con `$`?

### 3. Normalizzare prima di controllare

Il cellulare va memorizzato come 12 cifre con il prefisso `39`, ma l'utente
può scrivere `333 123 4567` oppure `+39 333 1234567`. Prima si
**normalizza**, poi si controlla il formato. Aggiungi in fondo allo script:

```php
echo PHP_EOL . 'Cellulari normalizzati' . PHP_EOL;
foreach (['333 123 4567', '+39 333 1234567', '12345'] as $scritto) {
    $cifre = preg_replace('/[\s+]/', '', $scritto);   // toglie spazi e +
    if (preg_match('/^3[0-9]{9}\z/', $cifre) === 1) {
        $cifre = '39' . $cifre;                      // numero italiano senza prefisso
    }
    $valido = preg_match($pattern['cellulare'], $cifre) === 1;
    printf("%-18s => %s\n", var_export($scritto, true), $valido ? $cifre : 'non valido');
}
```

## Risultato atteso

```text
$ php www/cap05-esercizi/prove-regex.php
OK cap        '20121'              => 1
OK cap        '00100'              => 1
...
OK cellulare  '3331234567'         => 0
Casi superati: 20 su 20

Cellulari normalizzati
'333 123 4567'     => 393331234567
'+39 333 1234567'  => 393331234567
'12345'            => non valido
```

Se una riga è `KO`, confronta il risultato con la tabella del passo 1 e
correggi il pattern, non il caso di prova.

## Consegna e criteri di completamento

- La tabella del passo 1 con l'esito previsto e quello osservato per ogni
  stringa, più le osservazioni sui tre esperimenti.
- `prove-regex.php` con almeno i 20 casi indicati, tutti `OK`, e due casi in
  più per il codice fiscale scritti **prima** di eseguire.
- Le risposte alle due domande del passo 2.
- Una frase che spiega perché il pattern del codice fiscale non basta a dire
  che un codice è corretto (suggerimento: carattere di controllo, data,
  comune).

## Per andare oltre

1. Aggiungi `'0039 333 1234567'` all'elenco dei cellulari: che cosa ottieni?
   Modifica la normalizzazione perché accetti anche il prefisso `0039`.
2. Con `preg_replace('/[^a-z0-9_]/', '', $username)` togli da uno username
   tutti i caratteri non ammessi: prova con `Ada.Rossi!99`.
3. Usa `preg_match()` con il terzo argomento per estrarre dal codice fiscale
   anno (caratteri 7–8) e mese (carattere 9) con due gruppi di cattura.

---

[Esercizio precedente](01-la_scheda_del_nome.md) · [Esercizi del capitolo](README.md) · [Esercizio successivo](03-scrivere_e_provare_i_validatori.md)
