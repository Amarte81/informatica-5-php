# Struttura del Progetto — PHP 8+: Guida e Lezioni per il Web Lato Server

Questo file è la **mappa architetturale ufficiale** del corso. Ogni modifica a cartelle, nodi, prerequisiti o stato di avanzamento va aggiornata qui prima di rigenerare `README.md` e `index.html`.

## 1. Configurazione del Corso

```yaml
course_code: "INF-5-PHP"
course_title: "PHP 8+: Guida e Lezioni per il Web Lato Server"
course_subtitle: "Classe 5ª ITIS Informatica · Dispense Easy-to-Read, Slide LIM e Laboratorio Catalogo & Ordini"
discipline: "Informatica" # es. Informatica / TPSIT / Sistemi e Reti / Matematica / Fisica
target_audience: "Classe 5ª ITIS Informatica" # es. Classi 4ª–5ª ITIS Informatica / Docenti STEM
total_duration_hours: 10.8
github_owner: "Amarte81"
github_repo: "informatica-5-php"
github_pages_url: "https://Amarte81.github.io/informatica-5-php/"
author: "Prof. Marco R. Cristaldi"
ai_credits: "Google Gemini"
enable_classroom_voting: false # true solo per corsi con bivi votabili in aula
drive_root_id: "1iCopHZEaX_7ey3usecitT2r5-8gWN9-3" # opzionale: compila solo se il corso sincronizza anche con Google Drive
```

## 2. Palette Cromatica per Ruolo del Nodo (gestita da `assets/course-common.css`)

Ogni pagina imposta `data-node-type="<ruolo>"` su `<body>`; il foglio di stile comune applica automaticamente l'accento sia in **Tema Chiaro** (default LIM) sia in **Tema Scuro** (`[data-theme="dark"]`):

| Ruolo (`type`) | Etichetta | Accento Light | Accento Dark |
| :--- | :--- | :--- | :--- |
| `mandatory` | Obbligatorio | `#047857` (Emerald) | `#10b981` |
| `core` | Spina Dorsale | `#0369a1` (Sky) | `#38bdf8` |
| `bivio` | Bivio d'Aula | `#b45309` (Amber) | `#f59e0b` |
| `leaf` | Approfondimento | `#475569` (Slate) | `#94a3b8` |
| `advanced` | Avanzato / Extra | `#7e22ce` (Purple) | `#c084fc` |

## 3. Convenzioni di Cartelle e File

- **Asset condivisi (`assets/`):** `assets/course-common.css` e `assets/course-common.js` governano tema Chiaro/Scuro, zoom `A−`/`A+`, header sticky, scroll continuo mobile 9:16, navigazione slide e widget in tutte le pagine.
- **Cartelle radice numerate (`01_<ID>_<Slug>/`):** rappresentano i moduli principali in ordine di svolgimento.
- **Sottocartelle annidate (`<CartellaPadre>/<SubID>_<Slug>/`):** rappresentano sotto-argomenti, bivi o foglie di approfondimento.
- **Coppia obbligatoria per ogni nodo:**
  1. `<ID>_Dispensa.md` — **unica fonte di verità**: testo discorsivo Easy-to-Read, esempi, laboratorio a 3 livelli, checklist e **Tabella Fonti KSM unica** (`35/40/25`, colonna `Categoria` Primaria/Secondaria, almeno 1 fonte primaria, escluso Grado D).
  2. `<ID>_LIM.html` — **estratto dalla dispensa**: slide navigabili in `Lexend` + `JetBrains Mono` collegate a `assets/course-common.css` e `assets/course-common.js`, **sempre a 2 colonne 50/50** sulle slide di contenuto (eccezioni: `.single-col-wide` per slide `chart` / `widget` / `code`; `.single-col-narrow` max `65ch` per copertina e checklist), zero bibliografia, generatore parametrico di esercizi `Base / Intermedio / Avanzato` nei nodi con `has_generator: true`.

## 4. Albero delle Cartelle del Repository

```text
informatica-5-php/
├── assets/
│   ├── course-common.css
│   └── course-common.js
├── codice/
│   ├── catalogo_ordini.sql
│   ├── config/db.php
│   ├── models/Prodotto.php
│   ├── models/Cliente.php
│   ├── index.php, login.php, logout.php, registrazione.php
│   ├── admin_prodotti.php, ordine_nuovo.php, api_prodotti.php, esempi_mysqli.php
│   └── README.md
├── index.html
├── README.md
├── STRUTTURA_PROGETTO.md
├── 01_M1_Architettura_Web_e_Ambiente/
│   ├── M1_Dispensa.md
│   └── M1_LIM.html
├── 02_M2_Sintassi_Variabili_e_Flusso/
│   ├── M2_Dispensa.md
│   └── M2_LIM.html
├── 03_M3_Array_e_Funzioni_PHP8/
│   ├── M3_Dispensa.md
│   └── M3_LIM.html
├── 04_M4_Form_HTML5_GET_POST_Upload/
│   ├── M4_Dispensa.md
│   └── M4_LIM.html
├── 05_M5_Cookie_Sessioni_e_RBAC/
│   ├── M5_Dispensa.md
│   └── M5_LIM.html
├── 06_M6_OOP_Moderna_PHP8/
│   ├── M6_Dispensa.md
│   └── M6_LIM.html
├── 07_M7_Database_PDO_MySQLi_CRUD/
│   ├── M7_Dispensa.md
│   └── M7_LIM.html
├── 08_M8_Sicurezza_Web_e_2FA/
│   ├── M8_Dispensa.md
│   └── M8_LIM.html
├── 09_M9_JSON_API_REST_e_Fetch/
│   ├── M9_Dispensa.md
│   └── M9_LIM.html
├── 10_M10_Progetto_Seconda_Prova/
│   ├── M10_Dispensa.md
│   └── M10_LIM.html
```

## 5. Mappa dei Nodi, Prerequisiti e Stato

| ID | Padre | Percorso Cartella | Titolo del Modulo | Ruolo (`type`) | Durata (min) | Prerequisiti | Generatore Esercizi | Stato | Drive Folder ID (opz.) |
| :--- | :--- | :--- | :--- | :--- | :-: | :--- | :-: | :--- | :--- |
| `M1` | — | `01_M1_Architettura_Web_e_Ambiente` | Architettura Web, Stack LAMP/XAMPP e Primo Script PHP 8 | `mandatory` | 45 | HTML5 | No | Pronto | `18Ajftx55LrQKFROwoUwmRJ7zNE-Z2EBY` |
| `M2` | — | `02_M2_Sintassi_Variabili_e_Flusso` | Variabili, Tipi, Operatori, Stringhe e Controllo di Flusso | `core` | 60 | `M1` | Sì | Pronto | `1A2I2bguStwGW4G5Xo6T3Tgf3SJFL9SRq` |
| `M3` | — | `03_M3_Array_e_Funzioni_PHP8` | Array Numerici, Associativi e Funzioni Moderne PHP 8 | `core` | 60 | `M2` | Sì | Pronto | `1-9-SruG8ywU9XyVCATMYKauRLbW00bWc` |
| `M4` | — | `04_M4_Form_HTML5_GET_POST_Upload` | Form HTML5, Metodi GET/POST, Validazione e Upload di File | `core` | 60 | `M3` | Sì | Pronto | `1PX3n5Hqa3XXEr8oXkPGCQLZfRWPxCUGn` |
| `M5` | — | `05_M5_Cookie_Sessioni_e_RBAC` | Stato su HTTP: Cookie, Sessioni Server e Autenticazione RBAC | `core` | 60 | `M4` | Sì | Pronto | `1GE2KN2UdUxMhUQtzK0MEzfovSNkutbbC` |
| `M6` | — | `06_M6_OOP_Moderna_PHP8` | Programmazione a Oggetti (OOP) in PHP 8 | `core` | 60 | `M3` | Sì | Pronto | `1wcO9OHLjWVf9INKrVQuxu68xUeenl6Ti` |
| `M7` | — | `07_M7_Database_PDO_MySQLi_CRUD` | PHP e MySQL 8: PDO, Confronto MySQLi, CRUD e Transazioni | `core` | 90 | `M4`, `M6` | Sì | Pronto | `1pgpku_C3MseuS_WRxygGiwJCBaRzmqTY` |
| `M8` | — | `08_M8_Sicurezza_Web_e_2FA` | Sicurezza Web Lato Server: SQLi, XSS, CSRF, Password e 2FA | `core` | 60 | `M5`, `M7` | Sì | Pronto | `1-NugD9L4ZBlXzWDLPb-gfUIs6nI67FLD` |
| `M9` | — | `09_M9_JSON_API_REST_e_Fetch` | Scambio Dati Moderno: JSON, API REST con PHP e Fetch | `advanced` | 60 | `M7`, `M8` | Sì | Pronto | `13cWYOonAwguuyf6OIbrKhKXOk5YDGuxw` |
| `M10` | — | `10_M10_Progetto_Seconda_Prova` | Laboratorio Esame di Stato: Progetto Catalogo & Ordini | `advanced` | 90 | `M1`, `M2`, `M3`, `M4`, `M5`, `M6`, `M7`, `M8`, `M9` | No | Pronto | `1Q_rKui8Lb0Y153FQKfrgBA7RGppIQqeA` |

---
*Autore: Prof. Marco R. Cristaldi · Realizzato con il supporto dell'intelligenza artificiale Google Gemini*
