# M8 — Sicurezza Web Lato Server: SQLi, XSS, CSRF, Password e 2FA

> **Autore:** Prof. Marco R. Cristaldi · **Realizzato con:** Intelligenza Artificiale Google Gemini  
> **Ruolo nel corso:** SPINA DORSALE · **Unità / Incontro:** Unità 8 · Difesa dell'Applicazione · **Durata:** 60 minuti  
> **Prerequisiti:** M5, M7  
> **Strumenti:** PC con XAMPP, DevTools, LIM  
> **Versione:** v1 — Dispensa Easy-to-Read con esempi graduati e Tabella Fonti KSM

---

## 1. Perché questo argomento serve

Un'applicazione Web esposta su Internet subisce tentativi automatici di intrusione entro pochi minuti dalla pubblicazione.  
Nella Seconda Prova di Informatica la **sicurezza applicativa** è un criterio di valutazione centrale: non basta che il codice "funzioni", deve resistere agli attacchi più diffusi.  
In questo modulo impari le **5 difese essenziali** del backend PHP 8+: prevenzione di **SQL Injection**, **XSS**, **CSRF**, conservazione sicura delle **password** con `password_hash()` e **Autenticazione a 2 Fattori (2FA)** con codice OTP.

Questa dispensa usa criteri **Easy-to-Read**: frasi brevi, forma attiva, parole chiave in grassetto e codice commentato. Per la stampa usa il font **Lexend** (12–13 pt), allineamento a sinistra e interlinea 1,5.

---

## 2. Confronto pratico: PRIMA e DOPO

### PRIMA — Password in chiaro o con `md5()` e form senza protezione CSRF
```php
// GRAVI ERRORI:
$hash = md5($password); // MD5 è velocissimo e privo di salt: violabile in secondi!
// Form di eliminazione prodotto senza controllo token:
// un sito esterno può inviare un POST nascosto usando la sessione dell'admin!
```
- `md5()` e `sha1()` non vanno mai usati per le password: una GPU moderna prova miliardi di hash al secondo.
- Senza un token anti-CSRF, un link malevolo può innescare azioni indesiderate con i cookie dell'admin già autenticato.

### DOPO — `password_hash()`, `password_verify()`, token CSRF e OTP 2FA
```php
<?php
declare(strict_types=1);

// 1. Registrazione: bcrypt/argon2 con salt casuale automatico
$hash = password_hash($passwordChiaro, PASSWORD_DEFAULT);

// 2. Login: verifica resistente ad attacchi timing
if (password_verify($passwordInserita, $riga['password_hash'])) {
    session_regenerate_id(true);
}

// 3. CSRF: generazione crittografica + confronto in tempo costante
$_SESSION['csrf_token'] ??= bin2hex(random_bytes(32));
$valido = hash_equals($_SESSION['csrf_token'], (string) ($_POST['csrf_token'] ?? ''));
```
- Ogni password riceve un *salt* unico e un costo computazionale elevato.
- Il token CSRF garantisce che il `POST` provenga davvero dal form generato dal nostro server.

---

## 3. Concetti chiave e metodo operativo

### 3.1 Mappa delle 5 minacce Web e delle relative difese in PHP 8

| Minaccia | Come attacca | Difesa obbligatoria in PHP 8 (`codice/`) |
| :--- | :--- | :--- |
| **SQL Injection (SQLi)** | Inietta clausole SQL nei parametri (`' OR 1=1 --`). | **Prepared Statements** PDO (`EMULATE_PREPARES => false`) o MySQLi. |
| **Cross-Site Scripting (XSS)** | Inietta `<script>` in input ristampati nella pagina. | Escape di ogni output con `htmlspecialchars($s, ENT_QUOTES, 'UTF-8')`. |
| **Cross-Site Request Forgery (CSRF)** | Induce il browser autenticato a inviare richieste `POST` a nostra insaputa. | Token `random_bytes(32)` verificato con `hash_equals()` + cookie `SameSite=Lax`. |
| **Furto credenziali / DB leak** | Espone password salvate in chiaro o con MD5/SHA1. | `password_hash(..., PASSWORD_DEFAULT)` + `password_verify()` + **HTTPS (TLS 1.3)**. |
| **Accesso non autorizzato** | Chiama direttamente `admin_prodotti.php` o ruba la password. | **RBAC** lato server (`richiediAccesso('admin')`), tabella `Log_Accessi` e **2FA**. |

### 3.2 Flusso completo di Autenticazione a 2 Fattori (2FA) con OTP (`codice/login.php`)
Nella tabella `Clienti` (`codice/catalogo_ordini.sql`) sono previste le colonne `twofa_enabled`, `twofa_secret`, `otp_hash` e `otp_scadenza`:
1. **Passo 1 (Password):** verifica email e `password_verify()`. Se `twofa_enabled === 1`, salva `$_SESSION['attesa_2fa'] = $id` (senza ancora attivare la sessione completa!).
2. **Passo 2 (Generazione OTP):** genera un codice a 6 cifre con **`random_int(100000, 999999)`** (crittograficamente sicuro — mai `rand()`!), salva nel DB solo `password_hash($otp)` e la scadenza `now + 5 minuti`.
3. **Passo 3 (Verifica e invalidazione):** confronta l'OTP con `password_verify()`, controlla che non sia scaduto, **azzera subito** `otp_hash` e `otp_scadenza` nel DB, rimuove `$_SESSION['attesa_2fa']`, chiama `session_regenerate_id(true)` e apre la sessione definitiva.

### 📊 Perché questo metodo funziona (Evidenze e riferimenti)
- **Priorità mondiale della sicurezza Web:** nel rapporto [OWASP Top 10:2021](https://owasp.org/Top10/), *Broken Access Control* (`A01`) e *Injection* (`A03`) occupano rispettivamente il **1° e il 3° posto** tra le vulnerabilità più critiche delle applicazioni Web.
- **Impatto della 2FA:** studi operativi di sicurezza di Google e Microsoft citati nelle linee guida [NIST SP 800-63B](https://pages.nist.gov/800-63-3/sp800-63b.html) e [OWASP Authentication Cheat Sheet](https://cheatsheetseries.owasp.org/cheatsheets/Authentication_Cheat_Sheet.html) mostrano che l'autenticazione a più fattori blocca oltre il **99% degli attacchi automatici** di credential stuffing.

---

## 4. Esempi ed esercizi graduati per difficoltà

> Questi esempi alimentano anche il **generatore interattivo nelle slide LIM** (`M8_LIM.html`).

### Livello Base
- **Traccia:** trasforma il salvataggio della password `$pwd` e la verifica al login sostituendo `md5($pwd)` con le funzioni sicure di PHP 8.
- **Indizio:** usa `password_hash($pwd, PASSWORD_DEFAULT)` in registrazione e `password_verify($pwdInserita, $hashSalvato)` al login.
- **Soluzione passo-passo:**
  1. In registrazione: `$hash = password_hash($pwd, PASSWORD_DEFAULT);` (colonna SQL `VARCHAR(255)`).
  2. Al login: `if (password_verify($pwdInserita, $riga['password_hash'])) { ... }`.
  3. Non confrontare mai due chiamate a `password_hash()` con `===`, perché ogni chiamata usa un salt diverso!

### Livello Intermedio
- **Traccia:** proteggi un form `POST` di eliminazione ordine dal rischio CSRF, scrivendo sia il campo nascosto HTML sia la verifica PHP lato server.
- **Indizio:** usa `bin2hex(random_bytes(32))` in sessione, `<input type="hidden" name="csrf_token">` e `hash_equals()`.
- **Soluzione passo-passo:**
  1. Genera il token una volta per sessione: `$_SESSION['csrf_token'] ??= bin2hex(random_bytes(32));`.
  2. Nel form: `<input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">`.
  3. Nel ricevitore POST: `if (!hash_equals($_SESSION['csrf_token'] ?? '', (string) ($_POST['csrf_token'] ?? ''))) { http_response_code(400); exit; }`.

### Livello Avanzato
- **Traccia:** un collega genera il codice OTP 2FA con `rand(100000, 999999)`, lo salva in chiaro nel DB e dimentica di azzerarlo dopo la verifica. Individua le **3 vulnerabilità** e proponi la correzione per ciascuna.
- **Indizio:** analizza prevedibilità del generatore, furto del DB e riutilizzo del codice (*replay attack*).
- **Soluzione passo-passo:**
  1. `rand()` non è crittograficamente sicuro → usa **`random_int(100000, 999999)`**.
  2. OTP in chiaro nel DB è esposto in caso di leak → salva **`password_hash($otp, PASSWORD_DEFAULT)`** e verifica con `password_verify()`.
  3. OTP non azzerato resta riutilizzabile fino a scadenza → imposta **`otp_hash = NULL, otp_scadenza = NULL`** subito dopo il primo utilizzo riuscito.

---

## 5. Laboratorio d'aula a 3 livelli (25 minuti)

| Livello | Attività operativa in classe o laboratorio |
| :--- | :--- |
| **Base** | Prova a inserire `<script>alert('XSS')</script>` nel campo ricerca di `codice/index.php` e verifica che appaia come testo innocuo grazie a `e()`. |
| **Intermedio** | Effettua il login in `codice/login.php` con l'account `luca.verdi@scuola.it` (password `Didattica2026!`, 2FA attiva), completa la verifica OTP e controlla in phpMyAdmin che `otp_hash` torni `NULL`. |
| **Avanzato** | Esegui un audit di sicurezza su `codice/admin_prodotti.php`: prova da DevTools a rimuovere o alterare il campo nascosto `csrf_token` prima di inviare il form e verifica che il server risponda con `400 Bad Request`. |

---

## 6. Checklist di verifica finale (M8)

- [ ] Associo correttamente SQLi, XSS e CSRF alla rispettiva difesa PHP 8.
- [ ] Uso solo `password_hash()` / `password_verify()` (mai `md5()` o `sha1()`) e `random_int()` / `random_bytes()`.
- [ ] Proteggo ogni form `POST` critico con token CSRF verificato via `hash_equals()`.
- [ ] So progettare e spiegare i 3 passi lato server di una verifica 2FA con OTP e registrazione in `Log_Accessi`.

---

## 7. Valutazione delle Fonti secondo il Criterio KSM

> Tabella unica delle fonti. **Categoria:** `Primaria` (standard e documentazione ufficiale, almeno 1 obbligatoria) oppure `Secondaria` (manuali e corsi universitari). Pesi KSM: **K 35% · S 40% · M 25%**. Il **Grado D** è sempre escluso.

| Fonte / Riferimento | Categoria | K — Knowledge (35%) | S — Skills & Methodology (40%) | M — Mindset & Motivation (25%) | Grado KSM |
| :--- | :--- | :--- | :--- | :--- | :---: |
| **[OWASP Top 10 & Cheat Sheet Series](https://cheatsheetseries.owasp.org/)** | Primaria | Standard globale di sicurezza Web (SQLi, XSS, CSRF, Auth, Password Storage). | Checklist operative e anti-pattern verificabili in laboratorio. | Fondazione no-profit autorevole e aperta. | **Grado A** |
| **[PHP Manual — Password Hashing & CSPRNG (`random_int`)](https://www.php.net/manual/en/book.password.php)** | Primaria | Specifica ufficiale di `password_hash`, `password_verify`, `hash_equals` e `random_bytes`. | Indica lunghezza colonne (`VARCHAR(255)`) e buone pratiche PHP 8. | Documentazione ufficiale del PHP Group. | **Grado A** |
| **[NIST SP 800-63B — Digital Identity Guidelines](https://pages.nist.gov/800-63-3/sp800-63b.html)** | Primaria | Standard governativo USA su lunghezza password e autenticazione a più fattori (2FA). | Definisce requisiti tecnici per OTP monouso e scadenze. | Standard tecnico pubblico e neutrale. | **Grado A** |
| **[Manuale Tecnico di Informatica — Riferimenti 2026 (Sez. 4.5)](https://github.com/Amarte81/informatica-5-manuale-maturita-2026)** | Secondaria | Schema sintetico di sicurezza Web, RBAC e 2FA calibrato per la Maturità. | Esempi PHP identici alla struttura di `codice/login.php`. | Triangolato con OWASP e PHP Manual. | **Grado B** |

---
*Autore: Prof. Marco R. Cristaldi · Realizzato con il supporto dell'intelligenza artificiale Google Gemini · PHP 8+: Guida e Lezioni per il Web Lato Server · Modulo M8*
