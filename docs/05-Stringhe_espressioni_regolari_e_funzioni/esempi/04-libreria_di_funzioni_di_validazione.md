# Esempio 04 — Libreria di funzioni di validazione

Guida di riferimento: [03 — Le funzioni in PHP](../03-le_funzioni_in_php.md).

## Obiettivo

Raccogliere le regole di validazione in una libreria di funzioni tipizzate e
verificarle con una tabella di casi di prova: chiamata, risultato atteso,
risultato ottenuto, esito.

## File e avvio

| File | Ruolo |
|---|---|
| [validazione.php](../../../www/05-stringhe-espressioni-regolari-e-funzioni/esempi/validazione.php) | Libreria: nessun output, solo funzioni |
| [04-funzioni.php](../../../www/05-stringhe-espressioni-regolari-e-funzioni/esempi/04-funzioni.php) | Pagina con i casi di prova |
| [supporto.php](../../../www/05-stringhe-espressioni-regolari-e-funzioni/supporto.php) | `testoRicevuto()` e `h()`, inclusi dalla libreria |

`GET http://127.0.0.1:8000/05-stringhe-espressioni-regolari-e-funzioni/esempi/04-funzioni.php` → 200,
con il messaggio «Casi superati: 21 su 21».

## Le funzioni della libreria

| Funzione | Restituisce |
|---|---|
| `utf8Valido(string): bool` | `true` se il testo è UTF-8 valido |
| `contaCaratteri(string): int` | Numero di caratteri; usa `mb_strlen` se disponibile, altrimenti una regex `/./su` |
| `erroreTesto(string, int, int): ?string` | Messaggio di errore oppure `null` |
| `erroreNomeProprio(string, int = 50): ?string` | Errore se il nome contiene caratteri diversi da lettere e separatori singoli |
| `erroreEmail(string): ?string` | Errore se `FILTER_VALIDATE_EMAIL` rifiuta il valore |
| `interoInIntervallo(string, int, int): ?int` | L'intero convertito oppure `null` |
| `dataIso(string): ?DateTimeImmutable` | La data oppure `null` per formato errato o data inesistente |
| `etaInAnni(DateTimeImmutable, DateTimeImmutable): int` | Anni compiuti |
| `requisitiPasswordMancanti(string, int = 8): array` | Elenco dei requisiti non rispettati (vuoto = valida) |
| `telefonoNormalizzato(string): ?string` | Numero senza spazi, punti e trattini, oppure `null` |

Le funzioni seguono due convenzioni: `errore...()` restituisce `null` se il
dato è valido, mentre le funzioni che convertono (`interoInIntervallo`,
`dataIso`) restituiscono il valore convertito oppure `null`.

## La pagina di prova

```php
$casi = [
    ['interoInIntervallo("0", 0, 10)', fn () => interoInIntervallo('0', 0, 10), 0],
    ['dataIso("2025-02-29")', fn () => dataIso('2025-02-29'), null],
    ['requisitiPasswordMancanti("Abcdef1!", minimo: 12)',
        fn () => requisitiPasswordMancanti('Abcdef1!', minimo: 12), ['almeno 12 caratteri']],
    // ...
];
foreach ($casi as [$descrizione, $calcola, $atteso]) {
    $ottenuto = $calcola();
    $ok = $ottenuto === $atteso; // confronto stretto: valore e tipo
}
```

Ogni caso contiene una **arrow function** che esegue la chiamata solo quando
serve. La pagina mostra anche:

- `normalizzaSpazi(string &$testo): void`, che modifica la variabile per
  riferimento;
- `primoErrore(?string ...$messaggi)`, funzione variadica;
- `prossimoNumeroCaso()`, con una variabile `static` che numera le righe;
- un argomento nominato (`minimo: 12`).

La data di riferimento è fissa (`2026-12-12`), così il caso sull'età dà lo
stesso risultato in qualunque giorno venga eseguito.

## Casi da provare

Modifica un valore atteso, per esempio `15` in `16` nel caso `etaInAnni`, e
ricarica: la riga diventa `KO` e il contatore scende a 20. Ripristina il
valore. Aggiungi poi un caso per `telefonoNormalizzato('12345')` (5 cifre):
il risultato atteso è `null`.

---

[Esempio precedente](03-regex_per_il_codice_fiscale.md) · [Esempi del capitolo](README.md) · [Esempio successivo](05-separare_php_e_html.md)
