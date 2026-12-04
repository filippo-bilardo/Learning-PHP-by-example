# 02 — Costruire il form di login

L'attributo `action` indica il file destinatario. Con `method="post"` il
browser invia i campi nel corpo della richiesta. `name` stabilisce la chiave
che leggerà PHP. `id` permette a `label for` di associare il testo al campo.

Questo frammento va in `form.html`, nella stessa cartella di `ricevi.php`.

```html
<form action="ricevi.php" method="post">
    <label for="username">Username</label>
    <input id="username" name="username" required>

    <label for="password">Password</label>
    <input id="password" name="password" type="password" required>

    <button type="submit">Invia</button>
</form>
```

`type="password"` maschera i caratteri mentre digiti. La cifratura del
traffico dipende da HTTPS. `required` chiede al browser di bloccare un campo
vuoto durante il normale invio del form. Il server esegue comunque i suoi
controlli, perché può ricevere la richiesta anche da un altro client.
[HTML Standard sui campi password](https://html.spec.whatwg.org/multipage/input.html#password-state-(type=password))

> [!NOTE]
> **Tip & Trick**
> Nel pannello **Network** apri la richiesta a `ricevi.php`. Sotto **Headers**
> trovi metodo e URL. In **Payload** trovi i campi inviati. Usa una password
> inventata per questa osservazione.

[Esempio completo per osservare l'invio](esempi/README.md#1-osservare-i-dati-del-form)

---

[Guida precedente](01-il_problema_dell_accesso_riservato.md) · [Indice del capitolo](../04-Accesso_a_pagina_riservata.md) · [Guida successiva](03-ricevere_i_dati.md)
