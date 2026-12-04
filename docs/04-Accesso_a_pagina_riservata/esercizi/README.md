# Esercizi guidati e autonomi

Per iniziare, avvia il server e apri il [laboratorio](../esempi/README.md).
Per lavorare su una copia, crea `www/cap04-esercizi/` nella tua copia del
repository e usa l'URL `http://127.0.0.1:8000/cap04-esercizi/`. Conserva
le sottocartelle relative quando copi più file.

## 1. Costruisci e osserva il form

1. Crea `www/cap04-esercizi/ispeziona/` e copiaci `ispeziona/ricevi.php`.
2. Nella stessa cartella crea `form.html` con il modulo della [guida 02](../02-costruire_il_form.md).
3. Apri `cap04-esercizi/ispeziona/form.html` attraverso il server. Apri gli
   strumenti di sviluppo del browser e vai alla scheda **Network**.
4. Invia `ada` e una password inventata. Individua il POST, l'URL di
   destinazione e i due nomi dei campi. Nella risposta cerca il nome e la frase
   che indica la presenza del campo password.
5. Apri direttamente `ricevi.php` nel browser e confronta i codici 200 e 405.

**Risultato atteso** Il POST contiene entrambi i campi. La risposta indica
che il campo password è presente e il suo valore compare solo nella richiesta.

## 2. Controlla prima i campi, poi le credenziali

1. Copia `index.php` e `accesso.php` in `www/cap04-esercizi/`. Per mantenere
   funzionante la navigazione del laboratorio, copia anche `ispeziona/` e
   `separato/` nella stessa posizione.
2. In `accesso.php` trova la lettura con `??`, il controllo `is_string()` e
   il confronto `===`. Spiega a voce quale dato gestisce ciascun passaggio.
3. Invia `ada` con `Lab-Ada-04`, poi con una password errata. Apri la scheda
   **Response** di entrambe le richieste e cerca `scheda del laboratorio A`.
4. Digita ` ada ` con gli spazi e poi prova una password con uno spazio in
   più. Prevedi quale dei due valori viene modificato da `trim()`.
5. Con lo username di un utente inesistente, confronta il testo con quello
   della prova in cui soltanto la password è errata.

**Risultato atteso** La scheda compare con le credenziali corrette, anche se
lo username ha spazi marginali. Una password diversa produce sempre il
messaggio «Username o password non validi» e una risposta 403.

## 3. Prova dati mancanti e tipi inattesi

1. Dalla tua copia del form togli `required` a un campo, lascialo vuoto e
   invia. Controlla che l'errore arrivi da PHP con codice 400.
2. Togli anche `name` al campo. Il browser omette la chiave e PHP risponde
   ancora con 400. Ripristina il nome corretto dopo la prova.
3. Cambia temporaneamente il nome del campo username in `username[]` e invia
   un valore. PHP riceve un array e risponde con 400. La pagina deve mostrare
   il messaggio previsto senza generare avvisi o errori di tipo.
4. Ripristina gli attributi. Ripeti un invio corretto e apri direttamente
   l'URL di verifica della versione separata con GET.

**Risultato atteso** Il POST valido torna a funzionare e il GET diretto a
`separato/verifica.php` restituisce 405. Cerca la scheda nel corpo di ogni
risposta per confermare che compaia soltanto con l'invio valido.

### Prove facoltative da terminale

Questi comandi usano il laboratorio originale sul server locale. In
PowerShell, se `curl` è un alias, usa `curl.exe`.

```bash
curl -i --data 'username=ada' http://127.0.0.1:8000/04-accesso-a-pagina-riservata/index.php
curl -i --data-urlencode 'username[]=ada' --data 'password=Lab-Ada-04' http://127.0.0.1:8000/04-accesso-a-pagina-riservata/index.php
```

Entrambi restituiscono 400. Nel primo manca la password. Nel secondo lo
username è un array. Confrontali con un normale invio dal browser.

## 4. Attività di sintesi con due utenti

1. Prepara una tabella con due coppie, `ada` / `Lab-Ada-04` e `grace` /
   `Lab-Grace-04`, e assegna a ciascun utente una scheda diversa.
2. Nella copia di `accesso.php` applica prima gli stessi controlli sui tipi.
   Poi riconosci la coppia di Ada o quella di Grace. Come primo passo usa
   i due confronti completi e restituisci un esito distinto per ciascun utente.
3. Adatta i due script di risposta per riconoscere entrambi gli esiti riusciti.
   Stampa il saluto e la scheda corrispondenti nel ramo giusto. Aggiorna i
   messaggi se la tua versione cambia i nomi degli esiti.
4. Prova le due coppie corrette, poi combina lo username di un utente con la
   password dell'altro. Apri infine la pagina direttamente con GET.

**Risultato atteso** Ciascuna coppia corretta mostra una sola scheda. Nessuna
scheda compare per le coppie incrociate o per il GET. Consegna il codice e
una tabella che riporti credenziali di prova, metodo, codice e scheda mostrata.

## Esercizi autonomi

Lavora sulla stessa copia. Per ogni attività annota la richiesta effettuata,
il codice atteso, il codice ottenuto e la presenza della scheda.

| Livello | Consegna | Verifiche minime |
|---|---|---|
| Base | In `accesso.php` accetta username `ADA` e `Ada` come equivalenti ad `ada`. Mantieni il confronto esatto della password. | Username `ADA` valido con la password esatta. Stessa password con iniziale minuscola rifiutata. |
| Intermedio | In `index.php` rimostra il solo username dopo un errore, come valore del campo di testo. | Uno username con virgolette o `<` resta testo. Il campo password è vuoto anche dopo un errore. |
| Avanzato | Nella versione a due pagine aggiungi un messaggio se il metodo è diverso da POST e separa visivamente errori di campo e credenziali errate. | GET diretto con 405 e `Allow: POST`, campo mancante con 400 e password errata con 403. Nessuna scheda in questi tre casi. |

Consegna i file modificati e la tabella delle verifiche. Per l'esercizio
intermedio usa l'escaping HTML del laboratorio di osservazione.
[Soluzioni commentate](../soluzioni/README.md)

[Torna al capitolo](../../04-Accesso_a_pagina_riservata.md)
