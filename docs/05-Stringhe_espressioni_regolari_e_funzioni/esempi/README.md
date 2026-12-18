# Esempi del capitolo 05

Dalla radice del repository avvia PHP con la cartella pubblica `www`.

```bash
php -S 127.0.0.1:8000 -t www
```

Apri `http://127.0.0.1:8000/05-stringhe-espressioni-regolari-e-funzioni/esempi/`
per l'elenco eseguibile. In Codespaces apri la porta 8000 e usa gli stessi
percorsi. Gli esempi non richiedono un database e usano le funzioni `mb_`
dell'estensione mbstring quando è disponibile.

| N. | Esempio | Guida | URL |
|---|---|---|---|
| 01 | [Operazioni sulle stringhe](01-operazioni_sulle_stringhe.md) | [01](../01-le_stringhe_in_php.md) | `/05-stringhe-espressioni-regolari-e-funzioni/esempi/01-stringhe.php` |
| 02 | [Banco di prova delle regex](02-banco_di_prova_delle_regex.md) | [02](../02-le_espressioni_regolari_in_php.md) | `/05-stringhe-espressioni-regolari-e-funzioni/esempi/02-regex.php` |
| 03 | [Il codice fiscale: tante regex, meno codice](03-regex_per_il_codice_fiscale.md) | [02](../02-le_espressioni_regolari_in_php.md) | `/05-stringhe-espressioni-regolari-e-funzioni/esempi/03-codice-fiscale.php` |
| 04 | [Libreria di funzioni di validazione](04-libreria_di_funzioni_di_validazione.md) | [03](../03-le_funzioni_in_php.md) | `/05-stringhe-espressioni-regolari-e-funzioni/esempi/04-funzioni.php` |
| 05 | [Separare PHP e HTML](05-separare_php_e_html.md) | [04](../04-separare_php_e_html.md) | `/05-stringhe-espressioni-regolari-e-funzioni/esempi/05-contatti.php` e `05-contatti-mescolato.php` |

I sorgenti sono in `www/05-stringhe-espressioni-regolari-e-funzioni/`:

- [supporto.php](../../../www/05-stringhe-espressioni-regolari-e-funzioni/supporto.php):
  `testoRicevuto()` e `h()`, usate da tutti gli esempi;
- [esempi/validazione.php](../../../www/05-stringhe-espressioni-regolari-e-funzioni/esempi/validazione.php):
  la libreria dell'esempio 04, riusata dal modulo contatti dell'esempio 05 e
  copiata negli esempi del capitolo 06;
- [esempi/codice-fiscale.php](../../../www/05-stringhe-espressioni-regolari-e-funzioni/esempi/codice-fiscale.php):
  pattern e funzioni sul codice fiscale dell'esempio 03;
- [esempi/vista.php](../../../www/05-stringhe-espressioni-regolari-e-funzioni/esempi/vista.php)
  e la cartella `esempi/viste/`: le viste dell'esempio 05.

[Torna al capitolo](../README.md) · [Esercizi](../esercizi/README.md)
