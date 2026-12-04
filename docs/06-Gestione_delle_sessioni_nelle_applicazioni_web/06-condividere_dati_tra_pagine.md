# 06 — Condividere dati fra più pagine

Due file separati possono leggere lo stesso array di sessione se la richiesta porta il cookie giusto e i file avviano una sessione con lo stesso nome. Il laboratorio usa `CORSODATI06` nelle due pagine di `esempi/`. Il browser invia questo cookie solo per il percorso impostato dal programma.

## Esperimento con contatore e preferenza

| Azione in un profilo pulito | Effetto |
|---|---|
| Apri `contatore.php` | Il contatore passa da valore assente a `1` |
| Ricarica | Il contatore diventa `2` |
| Apri `preferenza.php` | Leggi `2` e la visualizzazione predefinita `elenco` |
| Salva `schede` | Il POST aggiorna la chiave e il redirect carica la pagina con GET |
| Ripristina la preferenza | La chiave viene rimossa e appare `elenco` |
| Apri la preferenza da un altro profilo browser | Appaiono `0` e `elenco` nella nuova sessione |

La pagina preferenze usa un valore scelto da una lista ammessa. Anche se l'interfaccia offre tre opzioni, il server le ricontrolla. Il `303 See Other` dopo POST fa caricare la pagina con GET, così ricaricare il risultato ripete la lettura. Il contatore misura quante volte viene eseguito il relativo script. Un aggiornamento conta come richiesta, quindi il valore misura le aperture e può crescere più volte per la stessa persona.

Nel gestore di attività la visualizzazione scelta può servire alla sola visita. Per mantenerla disponibile a giorni di distanza su dispositivi diversi, occorre salvarla con l'account. [Sorgenti e avvio dei laboratori](esempi/README.md)

---

[Guida precedente](05-usare_session.md) · [Indice del capitolo](README.md) · [Guida successiva](07-collegare_login_e_sessione.md)
