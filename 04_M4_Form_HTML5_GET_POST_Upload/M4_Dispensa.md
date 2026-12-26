# M4 — Form HTML5, Metodi GET/POST, Validazione e Upload di File

> **Autore:** Prof. Marco R. Cristaldi · **Realizzato con:** Intelligenza Artificiale Google Gemini  
> **Ruolo nel corso:** SPINA DORSALE · **Unità / Incontro:** Unità 4 · Interazione con l'Utente · **Durata:** 60 minuti  
> **Prerequisiti:** M3  
> **Strumenti:** PC con XAMPP, VS Code, DevTools del browser, LIM  
> **Versione:** v1 — Dispensa Easy-to-Read con esempi graduati e Tabella Fonti KSM

---

## 1. Perché questo argomento serve

Un'applicazione Web diventa interattiva quando riceve dati dai **moduli (form) HTML5**: ricerche nel catalogo, registrazioni di clienti, inserimento di nuovi prodotti e caricamento di immagini.  
Ogni dato che arriva dal browser è **non fidato**, perché chiunque può modificare l'HTML o la barra degli indirizzi.  
In questo modulo impari a scegliere tra **`GET`** e **`POST`**, validare gli input lato server con `filter_input()`, prevenire XSS in stampa e gestire l'upload sicuro con `$_FILES`.

Questa dispensa usa criteri **Easy-to-Read**: frasi brevi, forma attiva, parole chiave in grassetto e codice commentato. Per la stampa usa il font **Lexend** (12–13 pt), allineamento a sinistra e interlinea 1,5.

---

## 2. Confronto pratico: PRIMA e DOPO

### PRIMA — Fidarsi dell'input grezzo e stampare `$_POST` direttamente
```php
// PERICOLOSO: nessuna validazione e XSS diretto!
$nome = $_GET['q'];
echo "<p>Hai cercato: " . $nome . "</p>";
```
- Se il parametro `q` manca, PHP solleva un `Warning: Undefined array key`.
- Se un utente scrive `?q=<script>alert(1)</script>`, il browser esegue codice malevolo (**XSS**).

### DOPO — Lettura sicura con `??` / `filter_input()` ed escape `htmlspecialchars()`
```php
<?php
declare(strict_types=1);

$ricerca = trim((string) ($_GET['q'] ?? ''));
$idCategoria = filter_input(INPUT_GET, 'cat', FILTER_VALIDATE_INT) ?: 0;

function e(string $testo): string
{
    return htmlspecialchars($testo, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
?>
<p>Hai cercato: <strong><?= e($ricerca) ?></strong> (categoria <?= $idCategoria ?>)</p>
```
- Nessun warning se manca il parametro.
- L'intero `cat` viene validato dal motore PHP e ogni stringa viene neutralizzata prima di entrare nell'HTML.

---

## 3. Concetti chiave e metodo operativo

### 3.1 Quando scegliere `GET` e quando scegliere `POST`

| Criterio | Metodo `GET` (`$_GET`) | Metodo `POST` (`$_POST`) |
| :--- | :--- | :--- |
| **Dove viaggiano i dati** | Nell'URL (*query string*: `?q=mouse&cat=1`). | Nel corpo (*body*) della richiesta HTTP. |
| **Visibilità e segnalibri** | Visibili in cronologia e condivisibili come link. | Non compaiono nell'URL; non salvabili come bookmark. |
| **Uso corretto** | **Ricerche, filtri, paginazione** (operazioni di lettura). | **Login, registrazione, inserimenti, modifiche, upload**. |
| **Effetto sul server** | Idempotente: non deve mai modificare il database. | Può creare o aggiornare risorse sul server. |

### 3.2 Validazione lato server in PHP 8 e pattern PRG
La validazione HTML5 (`required`, `type="email"`, `min="0"`) migliora l'esperienza utente, ma va **sempre ripetuta sul server**:
- Controlla il metodo: `if ($_SERVER['REQUEST_METHOD'] === 'POST')`.
- Valida numeri ed email con `filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL)` e `FILTER_VALIDATE_FLOAT` / `FILTER_VALIDATE_INT`.
- Pulisci gli spazi superflui con `trim()`.
- **Pattern PRG (Post / Redirect / Get):** dopo un salvataggio `POST` riuscito, esegui `header('Location: index.php'); exit;` così un ricaricamento (F5) non invia due volte lo stesso ordine!

### 3.3 Upload sicuro di file con `$_FILES`
Il form deve usare **`method="post"`** e **`enctype="multipart/form-data"`**. Sul server segui sempre questi 4 controlli (vedi anche `codice/admin_prodotti.php`):
1. Verifica `$_FILES['immagine']['error'] === UPLOAD_ERR_OK`.
2. Controlla la dimensione massima (`$_FILES['immagine']['size'] <= 2_000_000`).
3. Rileva il tipo MIME reale del contenuto con `new finfo(FILEINFO_MIME_TYPE)` (non fidarti di `$_FILES['immagine']['type']` né dell'estensione del nome originale!).
4. Genera un nome casuale con `bin2hex(random_bytes(8))` e sposta il file con `move_uploaded_file()`.

```php
if (isset($_FILES['immagine']) && $_FILES['immagine']['error'] === UPLOAD_ERR_OK) {
    $tmp = $_FILES['immagine']['tmp_name'];
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($tmp);
    $ammessi = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    if ($_FILES['immagine']['size'] <= 2_000_000 && isset($ammessi[$mime])) {
        $nuovoNome = bin2hex(random_bytes(8)) . '.' . $ammessi[$mime];
        move_uploaded_file($tmp, __DIR__ . '/uploads/' . $nuovoNome);
    }
}
```

### 📊 Perché questo metodo funziona (Evidenze e riferimenti)
- **Separazione sicura tra lettura e scrittura:** lo standard [IETF RFC 9110 — Safe Methods](https://datatracker.ietf.org/doc/html/rfc9110#section-9.2.1) stabilisce che `GET` deve restare privo di effetti collaterali sul server; usare `POST` + PRG previene doppi ordini e richieste indesiderate.
- **Difesa in profondità sull'upload:** la guida [OWASP File Upload Cheat Sheet](https://cheatsheetseries.owasp.org/cheatsheets/File_Upload_Cheat_Sheet.html) dimostra che rinominare il file e verificare il MIME reale lato server blocca l'esecuzione di script PHP mascherati da immagini (`shell.php.jpg`).

---

## 4. Esempi ed esercizi graduati per difficoltà

> Questi esempi alimentano anche il **generatore interattivo nelle slide LIM** (`M4_LIM.html`).

### Livello Base
- **Traccia:** scrivi un form HTML5 di ricerca per il catalogo che invii il campo `q` tramite metodo `GET` alla stessa pagina `index.php` e ristampi il valore inserito in modo sicuro.
- **Indizio:** usa `<form method="get" action="index.php">` e `value="<?= htmlspecialchars($q, ENT_QUOTES, 'UTF-8') ?>"`.
- **Soluzione passo-passo:**
  1. In PHP: `$q = trim((string) ($_GET['q'] ?? ''));`
  2. Nel form: `<input type="text" name="q" value="<?= htmlspecialchars($q, ENT_QUOTES, 'UTF-8') ?>">`.
  3. L'URL diventa `index.php?q=mouse` e il testo rimane nel campo di ricerca senza rischi XSS.

### Livello Intermedio
- **Traccia:** valida lato server un form `POST` di inserimento prodotto che riceve `nome` (non vuoto), `prezzo` (decimale `>= 0`) e `giacenza` (intero `>= 0`), raccogliendo tutti gli errori in un array `$errori`.
- **Indizio:** usa `filter_input(INPUT_POST, 'prezzo', FILTER_VALIDATE_FLOAT)` e controlla `=== false || $prezzo < 0`.
- **Soluzione passo-passo:**
  1. `$nome = trim((string) ($_POST['nome'] ?? ''));` → se `$nome === ''`, aggiungi errore.
  2. `$prezzo = filter_input(INPUT_POST, 'prezzo', FILTER_VALIDATE_FLOAT);` → se `$prezzo === false || $prezzo < 0`, aggiungi errore.
  3. `$giacenza = filter_input(INPUT_POST, 'giacenza', FILTER_VALIDATE_INT);` → controlla `$giacenza === false || $giacenza < 0`.

### Livello Avanzato
- **Traccia:** un utente carica un file chiamato `foto.png.php` di 15 KB contenente codice PHP. Spiega perché controllare solo `str_ends_with($_FILES['f']['name'], '.png')` è sbagliato e mostra i 3 controlli corretti che lo bloccano.
- **Indizio:** cosa ispeziona `finfo(FILEINFO_MIME_TYPE)` rispetto al nome del file?
- **Soluzione passo-passo:**
  1. Controllare il nome originale fallisce con doppie estensioni o header MIME falsificati dal client.
  2. `finfo` legge i *magic bytes* reali del file e rileva `text/x-php` (non presente nella whitelist `['image/jpeg', 'image/png', 'image/webp']`).
  3. Rinominando il file con `bin2hex(random_bytes(8)) . '.' . $estensioneAmmessa`, il file originale non mantiene mai il nome né l'estensione `.php`.

---

## 5. Laboratorio d'aula a 3 livelli (25 minuti)

| Livello | Attività operativa in classe o laboratorio |
| :--- | :--- |
| **Base** | Apri `codice/index.php` e osserva come il form `GET` filtra per `q` e `cat`; ispeziona la query string nella scheda *Network* di DevTools. |
| **Intermedio** | Crea una pagina `contatto_m4.php` con form `POST` (nome, email, messaggio), validazione completa con `filter_input()` e redirect PRG dopo l'invio valido. |
| **Avanzato** | Estendi `contatto_m4.php` con un campo `<input type="file" name="allegato">` che accetti solo PDF o PNG fino a 1 MB usando `finfo`, salvando il file con nome casuale in `uploads/`. |

---

## 6. Checklist di verifica finale (M4)

- [ ] Scelgo correttamente tra `GET` (ricerche/filtri) e `POST` (login/scritture/upload).
- [ ] Valido sempre tutti i dati lato server con `filter_input()`, `trim()` e controlli di intervallo.
- [ ] Applico sempre `htmlspecialchars(..., ENT_QUOTES, 'UTF-8')` quando stampo input dell'utente.
- [ ] So configurare un form `multipart/form-data` e validare un file caricato con `finfo` e `move_uploaded_file()`.

---

## 7. Valutazione delle Fonti secondo il Criterio KSM

> Tabella unica delle fonti. **Categoria:** `Primaria` (standard e documentazione ufficiale, almeno 1 obbligatoria) oppure `Secondaria` (manuali e corsi universitari). Pesi KSM: **K 35% · S 40% · M 25%**. Il **Grado D** è sempre escluso.

| Fonte / Riferimento | Categoria | K — Knowledge (35%) | S — Skills & Methodology (40%) | M — Mindset & Motivation (25%) | Grado KSM |
| :--- | :--- | :--- | :--- | :--- | :---: |
| **[PHP Manual — Handling File Uploads & Data Filtering](https://www.php.net/manual/en/features.file-upload.post-method.php)** | Primaria | Documentazione ufficiale su `$_GET`, `$_POST`, `$_FILES`, `filter_input` e `finfo`. | Riporta costanti `UPLOAD_ERR_*` ed esempi di `move_uploaded_file`. | Fonte primaria neutrale del PHP Group. | **Grado A** |
| **[MDN Web Docs — Sending Form Data](https://developer.mozilla.org/en-US/docs/Learn_web_development/Extensions/Forms/Sending_and_retrieving_form_data)** | Primaria | Chiarisce codifica URL, `multipart/form-data` e differenza GET/POST. | Schemi visivi sul traffico HTTP tra browser e server. | Risorsa standard aperta per sviluppatori Web. | **Grado A** |
| **[OWASP — File Upload Cheat Sheet](https://cheatsheetseries.owasp.org/cheatsheets/File_Upload_Cheat_Sheet.html)** | Primaria | Linee guida internazionali di sicurezza per upload di file. | Elenca checklist operative (whitelist MIME, rename casuale, limiti peso). | Fondazione no-profit di riferimento mondiale. | **Grado A** |
| **[Manuale Tecnico di Informatica — Riferimenti 2026 (Sez. 3.3 e 4.3)](https://github.com/Amarte81/informatica-5-manuale-maturita-2026)** | Secondaria | Riassume form HTML5, `$_GET`, `$_POST` e `$_FILES` per la Maturità. | Esempi compatibili con le tracce ministeriali di 5ª. | Triangolato con PHP Manual e OWASP. | **Grado B** |

---
*Autore: Prof. Marco R. Cristaldi · Realizzato con il supporto dell'intelligenza artificiale Google Gemini · PHP 8+: Guida e Lezioni per il Web Lato Server · Modulo M4*
