# 07 — Ricevere e validare il form di login

Il form ha un campo `username` e un campo `password`. Controllare i vincoli nel browser aiuta a correggere i dati prima dell'invio. Il backend deve applicare gli stessi criteri e i limiti ulteriori che derivano dal sistema di autenticazione.

| Controllo | Decisione nel laboratorio |
|---|---|
| Metodo | `GET` presenta il form e `POST` richiede il login |
| Token | Un valore mancante o diverso da quello della sessione produce `403` |
| Tipo | Una chiave mancante o non testuale viene trattata come campo vuoto |
| Username | Rimuovi gli spazi esterni e verifica 3–30 caratteri minuscoli ASCII, cifre o underscore |
| Password | Conserva esattamente i caratteri inviati e verifica la lunghezza in byte |

L'esempio accetta fino a 72 byte per la compatibilità con bcrypt usato da `PASSWORD_DEFAULT` in PHP 8.3. Bcrypt tronca oltre quel limite. Il form rifiuta anche un byte nullo. Alcuni caratteri UTF-8 occupano più di un byte, quindi `strlen()` è appropriata per questo controllo specifico. Se passi a un algoritmo con una politica diversa, adegua i limiti durante la creazione e la verifica degli account. [PHP: password_hash](https://www.php.net/manual/en/function.password-hash.php)

## Seguire due richieste

Su un POST con token valido, `username` vuoto dà `422` prima di interrogare MySQL. Un login con dati del formato giusto ma credenziali errate arriva al database e dà `403`. Il programma può ripresentare il nome utente dopo codifica HTML. Il campo password torna vuoto: una nuova prova richiede che sia reinserita. [Acquisizione dei dati nel capitolo 05](../05-Form_validation/06-acquisire_e_normalizzare_i_dati.md)

---

[Guida precedente](06-connessione_pdo.md) · [Indice del capitolo](README.md) · [Guida successiva](08-query_parametrizzata.md)
