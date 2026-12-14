# Esercizio guidato 01 — La scheda del nome

Guida di riferimento: [01 — Le stringhe in PHP](../01-le_stringhe_in_php.md).
Esempio collegato: [01 — Operazioni sulle stringhe](../esempi/01-operazioni_sulle_stringhe.md).

## Scenario e obiettivo

La segreteria vuole una pagina che, ricevuto un nome completo scritto in
modo disordinato, mostri il testo ripulito, la sua lunghezza, le iniziali e
uno username proposto. Realizzerai la pagina usando solo funzioni sulle
stringhe e osserverai la differenza fra byte e caratteri.

**Prerequisiti:** guida 01, form con metodo GET, `foreach`.

## Ambiente e file

| Voce | Valore |
|---|---|
| Directory di lavoro | La radice della tua copia del repository |
| File da creare | `www/cap05-esercizi/scheda-nome.php` |
| Avvio | `php -S 127.0.0.1:8000 -t www` |
| URL | `http://127.0.0.1:8000/cap05-esercizi/scheda-nome.php` |
| Estensioni | `mbstring` (presente in XAMPP e in Codespaces) |

## Passi guidati

### 1. Leggi il nome senza supposizioni

Crea il file con la funzione di codifica e la lettura del parametro. Se il
parametro manca o è un array, la pagina usa una stringa vuota.

```php
<?php
declare(strict_types=1);

// Codifica un testo per l'HTML.
function h(string $testo): string
{
    return htmlspecialchars($testo, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

$ricevuto = $_GET['nome'] ?? '';
$nome = is_string($ricevuto) ? $ricevuto : '';
```

### 2. Normalizza gli spazi

Togli gli spazi ai bordi con `trim()`. Finché il testo contiene due spazi
consecutivi, sostituiscili con uno solo.

```php
// 1. Normalizzazione: spazi ai bordi e spazi ripetuti.
$pulito = trim($nome);
while (str_contains($pulito, '  ')) {
    $pulito = str_replace('  ', ' ', $pulito);
}
```

**Prevedi:** quante volte viene eseguito il ciclo con `"Anna␣␣␣␣Maria"` (quattro spazi)?

### 3. Calcola le iniziali

Dividi il testo in parole con `explode()` e prendi il primo **carattere** di
ciascuna con `mb_substr()`.

```php
// 2. Iniziali: la prima lettera di ogni parola, in maiuscolo.
$iniziali = [];
foreach (explode(' ', $pulito) as $parola) {
    if ($parola !== '') {
        $iniziali[] = mb_strtoupper(mb_substr($parola, 0, 1)) . '.';
    }
}
```

### 4. Proponi uno username

Lo username è in minuscolo, senza lettere accentate, con `_` al posto degli
spazi e senza apostrofi. `strtr()` sostituisce più caratteri in una volta.

```php
// 3. Username proposto: minuscolo, senza accenti, spazi e apostrofi.
$accenti = ['à' => 'a', 'è' => 'e', 'é' => 'e', 'ì' => 'i', 'ò' => 'o', 'ù' => 'u'];
$username = strtr(mb_strtolower($pulito), $accenti);
$username = str_replace([' ', "'", '’'], ['_', '', ''], $username);
?>
```

### 5. Mostra i risultati

Aggiungi l'HTML. Ogni valore passa per `h()`. L'ultima riga usa di proposito
`strrev()`, che inverte i **byte**.

```php
<!doctype html>
<html lang="it">
<head>
    <meta charset="utf-8">
    <title>Scheda del nome</title>
</head>
<body>
    <h1>Scheda del nome</h1>
    <form method="get" action="scheda-nome.php">
        <label for="nome">Nome e cognome</label>
        <input id="nome" name="nome" value="<?= h($nome) ?>">
        <button type="submit">Analizza</button>
    </form>
    <?php if ($pulito !== ''): ?>
        <table>
            <tr><th>Normalizzato</th><td><?= h($pulito) ?></td></tr>
            <tr><th>Byte / caratteri</th><td><?= strlen($pulito) ?> / <?= mb_strlen($pulito) ?></td></tr>
            <tr><th>Maiuscolo</th><td><?= h(mb_strtoupper($pulito)) ?></td></tr>
            <tr><th>Iniziali</th><td><?= h(implode(' ', $iniziali)) ?></td></tr>
            <tr><th>Username proposto</th><td><?= h($username) ?></td></tr>
            <tr><th>strrev (sbagliato)</th><td><?= h(strrev($pulito)) ?></td></tr>
        </table>
    <?php endif; ?>
</body>
</html>
```

## Casi di prova

| Input | Normalizzato | Byte / caratteri | Iniziali | Username |
|---|---|---|---|---|
| `␣␣Niccolò␣␣␣D'Angelo␣` | `Niccolò D'Angelo` | 17 / 16 | `N. D.` | `niccolo_dangelo` |
| `Anna Maria Rossi` | `Anna Maria Rossi` | 16 / 16 | `A. M. R.` | `anna_maria_rossi` |
| `Élodie Dupont` | `Élodie Dupont` | 14 / 13 | `É. D.` | `elodie_dupont` |
| Solo spazi | La tabella non compare | | | |
| `<b>Ada</b>` | `<b>Ada</b>` mostrato come testo | 10 / 10 | `<.` | `<b>ada</b>` |

Nella riga `strrev`, `Niccolò` diventa `olocciN` con un simbolo `�`: i due
byte della `ò` sono stati invertiti e non formano più un carattere valido.

## Consegna e criteri di completamento

- Il file `scheda-nome.php` e una tabella con i cinque casi di prova:
  risultato atteso e ottenuto.
- La pagina non produce warning con il parametro assente o con `?nome[]=x`.
- Spiega in due righe perché la colonna «Byte» supera la colonna
  «Caratteri» per `Niccolò`.

## Per andare oltre

1. L'ultimo caso propone uno username con `<` e `>`. Aggiungi un passo che
   rimuove ogni carattere diverso da `a-z`, `0-9` e `_`. Lo farai con una
   regex nell'[esercizio 02](02-progettare_e_provare_le_regex.md).
2. Aggiungi `ç`, `ñ` e `ü` alla tabella degli accenti e verifica con `Müller`.

---

[Esercizi del capitolo](README.md) · [Esercizio successivo](02-progettare_e_provare_le_regex.md)
