# 05 — I form HTML5

Un form raccoglie dati nel browser e li invia a un indirizzo. Il nome di ogni
campo determina la chiave che PHP riceve. Alla fine di questa guida saprai
costruire un form, prevedere quali dati invierà e ritrovarli in `$_GET`,
`$_POST` o `$_FILES`.

## Dal campo HTML al dato PHP

Questo esempio cerca un laboratorio per parola chiave. Quando premi **Cerca**,
il browser apre `ricerca.php` e aggiunge il parametro all'URL.

```html
<form action="ricerca.php" method="get">
    <label for="parola">Cerca un laboratorio</label>
    <input id="parola" name="q" type="search" required>
    <button type="submit">Cerca</button>
</form>
```

Con `PHP base` il risultato è un URL come `ricerca.php?q=PHP+base`. PHP
legge il testo decodificato in `$_GET['q']`. `id="parola"` collega
l'etichetta al campo. `name="q"` stabilisce la chiave usata nell'invio.
Se cambi soltanto l'`id` e il `for` corrispondente, la chiave resta `q`.

| Attributo | Funzione |
|---|---|
| `action` | Indica l'URL a cui inviare i dati. Se omesso, usa l'URL del documento. |
| `method` | Sceglie `get` o `post` per l'invio a un server. Il valore predefinito è `get`. |
| `enctype` | Sceglie la codifica del corpo del POST. Servono `multipart/form-data` e POST per inviare un file con un normale form HTML. |
| `autocomplete` | Indica al browser il significato di un campo, per esempio `email`, `username` o `current-password`. |

## Scegliere tra GET e POST

| Situazione | Metodo | Dove arrivano i dati in PHP |
|---|---|---|
| Ricerca, filtro, ordinamento | GET | Parametri nell'URL, accessibili con `$_GET`. L'indirizzo della ricerca si può salvare e condividere. |
| Iscrizione o invio di un login | POST | Campi nel corpo, accessibili con `$_POST` per le normali codifiche dei form. Un POST può avere anche parametri nell'URL, che restano in `$_GET`. |
| Upload tramite form | POST con `multipart/form-data` | File in `$_FILES` e campi di testo in `$_POST`. |

Usa GET per operazioni di lettura. Per i dati riservati usa un canale HTTPS.
`type="password"` maschera i caratteri sullo schermo e POST li mette nel
corpo della richiesta. La protezione del traffico dipende da HTTPS.
[HTML Standard sull'invio dei form](https://html.spec.whatwg.org/multipage/form-control-infrastructure.html#form-submission)

## Scegliere il controllo adatto

| Controllo | Quando usarlo | Che cosa arriva a PHP |
|---|---|---|
| `input type="text"` | Nome o codice breve | Una stringa, anche vuota se l'invio la ammette. |
| `type="email"` | Indirizzo email | Una stringa. Il browser può controllarne la forma. |
| `type="password"` | Password | Una stringa. Il server decide come verificarla. |
| `type="number"` | Quantità misurabile | Testo che il server deve verificare e convertire. Per un CAP con zeri iniziali, usa testo e suggerisci la tastiera con `inputmode="numeric"`. |
| `type="date"` | Una data di calendario | Il valore della data nel formato `AAAA-MM-GG` per le date usuali. Il browser può mostrarla con un formato locale diverso. |
| `textarea` | Testo su più righe | Una stringa. Il contenuto iniziale va tra i tag, anziché nell'attributo `value`. |
| `select` | Un'opzione da un elenco | Di norma il `value` dell'opzione selezionata. |
| Radio con lo stesso `name` | Una scelta in un gruppo | Il `value` del radio selezionato. Se nessuno è selezionato, la chiave manca. |
| Checkbox | Una scelta indipendente | Il `value` della casella se spuntata. Se la casella è vuota, il campo viene omesso. |
| `type="file"` | Caricamento | Nome, percorso temporaneo, dimensione ed esito del caricamento in `$_FILES`. |

Usa una `label` associata a ogni campo. Per raggruppare più radio o checkbox,
usa `fieldset` e `legend`. Un `placeholder` può suggerire un formato.
L'etichetta identifica il campo anche dopo che si è iniziato a scrivere.
Una breve istruzione si può associare al campo con `aria-describedby`.

## Campi assenti e selezioni multiple

Il browser invia i controlli che contribuiscono al form. Un campo di testo
lasciato vuoto viene normalmente inviato come `nome=`. Un campo senza `name`
o con `disabled` viene omesso. Un campo di testo con `readonly` resta invece
nell'invio. Un dato `hidden` è visibile e modificabile dal client e va trattato
come qualsiasi altro dato ricevuto.

Questo frammento usa chiavi con `[]` per chiedere a PHP di raccogliere più
valori sotto la stessa chiave.

```html
<fieldset>
    <legend>Argomenti che ti interessano</legend>
    <label><input type="checkbox" name="argomenti[]" value="php"> PHP</label>
    <label><input type="checkbox" name="argomenti[]" value="reti"> Reti</label>
</fieldset>
```

Con entrambe le caselle selezionate, un POST ordinario contiene valori come
`argomenti%5B%5D=php&argomenti%5B%5D=reti`. PHP li rende disponibili come
`$_POST['argomenti']`, un array con `php` e `reti`. Con nessuna selezione,
la chiave manca. La stessa convenzione si usa per `select multiple`. PHP deve
verificare che il dato sia un array e che ogni valore sia tra quelli ammessi.
[Come HTML costruisce l'elenco dei campi](https://html.spec.whatwg.org/multipage/form-control-infrastructure.html#constructing-the-entry-list) · [Variabili esterne in PHP](https://www.php.net/manual/en/language.variables.external.php)

## Controlli del browser e prova pratica

`required`, `min`, `max`, `step`, `minlength`, `maxlength` e `pattern`
consentono al browser di segnalare errori prima dell'invio. Il backend deve
applicare le regole del form a ogni richiesta. Per esempio, un campo con
`type="number"` non trasforma in intero il valore ricevuto in `$_POST`.
[HTML Standard sulla validazione](https://html.spec.whatwg.org/multipage/form-control-infrastructure.html#constraint-validation)

1. Avvia il server dalla radice del repository con `php -S 127.0.0.1:8000 -t www`.
2. Apri `http://127.0.0.1:8000/03-sintassi-e-costrutti-di-base/esempi/01_Variabili_TipiDati/06_Superglobali.php`.
3. In **Network** confronta i pulsanti GET e POST. Cerca il parametro in
   **Query String Parameters** o nel corpo della richiesta a seconda del metodo.
4. Nella tua copia del laboratorio aggiungi il gruppo `argomenti[]` al form
   POST. Prova con zero, una e due selezioni e confronta i nomi nel payload.
5. Aggiungi un campo `readonly` e uno `disabled`, entrambi con `name`. Prevedi
   quale sarà inviato e controlla la richiesta.

Per caricare un file di prova, usa il form POST del laboratorio. Il capitolo
mostra come osservare i metadati in `$_FILES`. La gestione del caricamento
richiede poi controlli su esito, dimensioni e tipo.
[Sorgente del laboratorio](../../www/03-sintassi-e-costrutti-di-base/esempi/01_Variabili_TipiDati/06_Superglobali.php)

[Indice del capitolo](README.md) · [Guida successiva — Postback](06-postback.md) · [Inizia il capitolo 05 — Stringhe, espressioni regolari e funzioni](../05-Stringhe_espressioni_regolari_e_funzioni/README.md)
