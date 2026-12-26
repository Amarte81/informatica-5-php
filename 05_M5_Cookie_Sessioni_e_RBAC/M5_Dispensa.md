# M5 — Stato su HTTP: Cookie, Sessioni Server e Autenticazione RBAC

> **Autore:** Prof. Marco R. Cristaldi · **Realizzato con:** Intelligenza Artificiale Google Gemini  
> **Ruolo nel corso:** SPINA DORSALE · **Unità / Incontro:** Unità 5 · Stato e Controllo Accessi · **Durata:** 60 minuti  
> **Prerequisiti:** M4  
> **Strumenti:** PC con XAMPP, DevTools (Application/Storage), LIM  
> **Versione:** v1 — Dispensa Easy-to-Read con esempi graduati e Tabella Fonti KSM

---

## 1. Perché questo argomento serve

Il protocollo **HTTP è senza stato (*stateless*)**: appena il server invia una pagina, dimentica chi ha fatto la richiesta.  
Senza un meccanismo di stato, il cliente perderebbe il login e il carrello a ogni clic.  
In questo modulo impari come usare **Cookie HTTP** (per preferenze non sensibili) e **Sessioni PHP lato server** (per identità, carrello e **RBAC — Role-Based Access Control**), proteggendole dal furto e dalla fissazione di sessione.

Questa dispensa usa criteri **Easy-to-Read**: frasi brevi, forma attiva, parole chiave in grassetto e codice commentato. Per la stampa usa il font **Lexend** (12–13 pt), allineamento a sinistra e interlinea 1,5.

---

## 2. Confronto pratico: PRIMA e DOPO

### PRIMA — Salvare il ruolo in un cookie modificabile dal client
```php
// GRAVE VULNERABILITÀ: il client può cambiare il cookie in DevTools!
setcookie('ruolo', 'cliente', time() + 3600);
if (($_COOKIE['ruolo'] ?? '') === 'admin') {
    // Un utente cambia il cookie in "admin" ed entra nell'area riservata!
}
```
- Chiunque apre DevTools → *Application* → *Cookies* e modifica `ruolo=admin` ottiene l'accesso amministratore.

### DOPO — Identità e ruolo in `$_SESSION` sul server con `session_regenerate_id(true)`
```php
<?php
declare(strict_types=1);

session_set_cookie_params([
    'lifetime' => 0,
    'path'     => '/',
    'secure'   => !empty($_SERVER['HTTPS']),
    'httponly' => true,
    'samesite' => 'Lax',
]);
session_start();

// Al login riuscito: rigenera l'ID di sessione contro Session Fixation
session_regenerate_id(true);
$_SESSION['id_cliente'] = 1;
$_SESSION['ruolo'] = 'admin';
```
- Nel browser viaggia solo un identificativo casuale (`PHPSESSID`) protetto da `HttpOnly` e `SameSite=Lax`.
- Il ruolo `'admin'` rimane nella memoria/archivio del **server**, impossibile da alterare dal browser.

---

## 3. Concetti chiave e metodo operativo

### 3.1 Cookie HTTP vs Sessioni Server

| Caratteristica | Cookie (`setcookie` / `$_COOKIE`) | Sessione (`session_start` / `$_SESSION`) |
| :--- | :--- | :--- |
| **Dove vivono i dati** | Nel browser dell'utente (max ~4 KB). | Sul **server**; il browser conserva solo `PHPSESSID`. |
| **Modificabile dal client** | Sì (visibile e alterabile in DevTools). | No (l'utente non accede ai dati salvati sul server). |
| **Durata tipica** | Persistente fino a `expires` (es. 30 giorni). | Fino al logout o alla scadenza di inattività. |
| **Uso corretto** | Preferenze UI (tema chiaro/scuro, lingua). | **Login, ruolo RBAC, carrello, token CSRF**. |

### 3.2 I 3 flag di sicurezza obbligatori dei cookie
Quando crei un cookie con `setcookie()` (o configuri `session_set_cookie_params()`):
1. **`httponly => true`:** impedisce a JavaScript (`document.cookie`) di leggere il cookie in caso di XSS.
2. **`secure => true`:** invia il cookie solo su connessioni cifrate **HTTPS** (in produzione).
3. **`samesite => 'Lax'` (o `'Strict'`):** limita l'invio automatico del cookie da siti terzi, mitigando attacchi **CSRF**.

### 3.3 Ciclo completo: Login, Protezione RBAC e Logout pulito
- **Login (`codice/login.php`):** verifica le credenziali → chiama `session_regenerate_id(true)` → salva `$_SESSION['id_cliente']` e `$_SESSION['ruolo']`.
- **Guardia RBAC (`codice/config/db.php`):** all'inizio di ogni pagina riservata (es. `admin_prodotti.php`):
```php
session_start();
if (!isset($_SESSION['id_cliente']) || ($_SESSION['ruolo'] ?? '') !== 'admin') {
    header('Location: login.php');
    exit; // OBBLIGATORIO: senza exit il resto della pagina verrebbe eseguito!
}
```
- **Logout (`codice/logout.php`):** svuota `$_SESSION = []`, scade il cookie `PHPSESSID` con `time() - 42000` e chiama `session_destroy()`.

### 📊 Perché questo metodo funziona (Evidenze e riferimenti)
- **Protezione dal Session Hijacking e Fixation:** la guida [OWASP Session Management Cheat Sheet](https://cheatsheetseries.owasp.org/cheatsheets/Session_Management_Cheat_Sheet.html) indica `session_regenerate_id(true)` al cambio di privilegio e i flag `HttpOnly` + `SameSite` come controlli di prima linea contro il furto di sessione.
- **Standard dei cookie sul Web:** il comportamento degli attributi `Secure`, `HttpOnly` e `SameSite` è normato da [IETF RFC 6265](https://datatracker.ietf.org/doc/html/rfc6265) e implementato in [PHP Manual — Sessions](https://www.php.net/manual/en/book.session.php).

---

## 4. Esempi ed esercizi graduati per difficoltà

> Questi esempi alimentano anche il **generatore interattivo nelle slide LIM** (`M5_LIM.html`).

### Livello Base
- **Traccia:** imposta un cookie chiamato `preferenza_valuta` con valore `'EUR'`, durata 7 giorni, `httponly` attivo e `samesite` impostato a `'Lax'`.
- **Indizio:** 7 giorni corrispondono a `7 * 24 * 3600` (`604800`) secondi; passa un array di opzioni a `setcookie()`.
- **Soluzione passo-passo:**
  1. Chiama `setcookie()` **prima** di qualsiasi output HTML.
  2. `setcookie('preferenza_valuta', 'EUR', ['expires' => time() + 604800, 'path' => '/', 'httponly' => true, 'samesite' => 'Lax']);`
  3. Alla richiesta successiva leggi `$_COOKIE['preferenza_valuta'] ?? 'EUR'`.

### Livello Intermedio
- **Traccia:** gestisci un mini-carrello in `$_SESSION['carrello']` come mappa `[id_prodotto => quantita]` che incrementa la quantità di un prodotto quando riceve un `POST` con `id_prodotto`.
- **Indizio:** avvia `session_start()`, inizializza `$_SESSION['carrello'] ??= [];` e usa `($_SESSION['carrello'][$id] ?? 0) + 1`.
- **Soluzione passo-passo:**
  1. `session_start();`
  2. `$id = filter_input(INPUT_POST, 'id_prodotto', FILTER_VALIDATE_INT);`
  3. Se `$id > 0`: `$_SESSION['carrello'][$id] = ($_SESSION['carrello'][$id] ?? 0) + 1;`

### Livello Avanzato
- **Traccia:** trova i **2 errori di sicurezza** in questo blocco di controllo accesso e riscrivilo in forma sicura:
  ```php
  session_start();
  if ($_SESSION['ruolo'] != 'admin') {
      header('Location: login.php');
  }
  echo "Pannello segreto eliminazione utenti";
  ```
- **Indizio:** cosa succede se manca `exit;` dopo `header()`? E se `$_SESSION['ruolo']` non esiste?
- **Soluzione passo-passo:**
  1. **Errore 1 (manca `exit`):** PHP invia l'header `Location` ma continua comunque a stampare `"Pannello segreto..."` nel corpo della risposta (visibile con `curl`).
  2. **Errore 2 (confronto debole e chiave non verificata):** manca `isset()` / `??` e usa `!=` invece di `!==`.
  3. **Correzione:** `if (!isset($_SESSION['id_cliente']) || ($_SESSION['ruolo'] ?? '') !== 'admin') { header('Location: login.php'); exit; }`

---

## 5. Laboratorio d'aula a 3 livelli (25 minuti)

| Livello | Attività operativa in classe o laboratorio |
| :--- | :--- |
| **Base** | Crea `preferenze_m5.php` che salva il tema (`chiaro`/`scuro`) in un cookie sicuro e verifica i flag `HttpOnly` e `SameSite` in DevTools → *Application*. |
| **Intermedio** | Ispeziona `codice/login.php` e `codice/logout.php`: osserva in DevTools come cambia il valore del cookie `PHPSESSID` subito dopo il login grazie a `session_regenerate_id(true)`. |
| **Avanzato** | Implementa in `carrello_m5.php` l'aggiunta, la rimozione e lo svuotamento di prodotti in `$_SESSION['carrello']`, bloccando la pagina di checkout se l'utente non ha effettuato il login. |

---

## 6. Checklist di verifica finale (M5)

- [ ] So spiegare perché HTTP è stateless e quando usare Cookie rispetto a Sessioni.
- [ ] Imposto sempre `httponly`, `samesite` (e `secure` in HTTPS) sui cookie di sessione.
- [ ] Applico `session_regenerate_id(true)` al login e svuoto/distruggo la sessione al logout.
- [ ] Inserisco sempre `exit;` subito dopo `header('Location: ...')` nelle guardie RBAC.

---

## 7. Valutazione delle Fonti secondo il Criterio KSM

> Tabella unica delle fonti. **Categoria:** `Primaria` (standard e documentazione ufficiale, almeno 1 obbligatoria) oppure `Secondaria` (manuali e corsi universitari). Pesi KSM: **K 35% · S 40% · M 25%**. Il **Grado D** è sempre escluso.

| Fonte / Riferimento | Categoria | K — Knowledge (35%) | S — Skills & Methodology (40%) | M — Mindset & Motivation (25%) | Grado KSM |
| :--- | :--- | :--- | :--- | :--- | :---: |
| **[PHP Manual — Session Handling & `setcookie`](https://www.php.net/manual/en/book.session.php)** | Primaria | Riferimento ufficiale su `session_start`, `session_regenerate_id`, `session_destroy`. | Riporta esempi di logout sicuro e configurazione cookie. | Documentazione primaria neutrale del PHP Group. | **Grado A** |
| **[OWASP — Session Management Cheat Sheet](https://cheatsheetseries.owasp.org/cheatsheets/Session_Management_Cheat_Sheet.html)** | Primaria | Standard di sicurezza per gestione sessioni, cookie flag e protezione RBAC. | Elenca misure concrete contro hijacking e session fixation. | Fondazione internazionale no-profit di sicurezza Web. | **Grado A** |
| **[IETF RFC 6265 — HTTP State Management Mechanism](https://datatracker.ietf.org/doc/html/rfc6265)** | Primaria | Specifica formale degli header `Set-Cookie` e `Cookie`. | Permette di leggere correttamente il traffico nei DevTools. | Standard tecnico aperto IETF. | **Grado A** |
| **[Manuale Tecnico di Informatica — Riferimenti 2026 (Sez. 4.3 e 4.5)](https://github.com/Amarte81/informatica-5-manuale-maturita-2026)** | Secondaria | Sintesi mirata a cookie, sessioni e protezione RBAC d'esame. | Esempi identici alla struttura di `codice/login.php`. | Triangolato con PHP Manual e OWASP. | **Grado B** |

---
*Autore: Prof. Marco R. Cristaldi · Realizzato con il supporto dell'intelligenza artificiale Google Gemini · PHP 8+: Guida e Lezioni per il Web Lato Server · Modulo M5*
