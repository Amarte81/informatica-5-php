# M10 — Laboratorio Esame di Stato: Progetto Catalogo & Ordini

> **Autore:** Prof. Marco R. Cristaldi · **Realizzato con:** Intelligenza Artificiale Google Gemini  
> **Ruolo nel corso:** AVANZATO / EXTRA · **Unità / Incontro:** Unità 10 · Sintesi e Seconda Prova · **Durata:** 90 minuti  
> **Prerequisiti:** M1, M2, M3, M4, M5, M6, M7, M8, M9  
> **Strumenti:** PC con XAMPP, phpMyAdmin, cartella `codice/` del repository, LIM  
> **Versione:** v1 — Dispensa Easy-to-Read con simulazione d'esame e Tabella Fonti KSM

---

## 1. Perché questo argomento serve

Nella **Seconda Prova di Informatica dell'Esame di Stato** (6 ore), la traccia chiede sempre di progettare un database relazionale, scrivere query SQL, implementare una o più pagine Web dinamiche in **PHP 8+** e motivare le scelte architetturali, di sicurezza e hardware/software.  
Questo modulo finale integra tutti i mattoni costruiti da `M1` a `M9` nel progetto funzionante **`codice/` (*Catalogo & Ordini*)** e ti fornisce un metodo passo-passo per affrontare la prova senza perdere punti sui dettagli decisivi.

Questa dispensa usa criteri **Easy-to-Read**: frasi brevi, forma attiva, parole chiave in grassetto e codice commentato. Per la stampa usa il font **Lexend** (12–13 pt), allineamento a sinistra e interlinea 1,5.

---

## 2. Confronto pratico: PRIMA e DOPO

### PRIMA — Scrivere codice PHP improvvisato senza progetto né sicurezza
- Lo studente inizia subito a scrivere PHP senza elencare le tabelle e le chiavi esterne.
- Mescola query SQL concatenate con `$_POST`, dimentica `htmlspecialchars()`, non protegge l'area admin con `$_SESSION['ruolo']` e omette la gestione degli errori.
- Anche se l'idea funziona in parte, perde punti su sicurezza, integrità dei dati e qualità della relazione tecnica.

### DOPO — Metodo strutturato in 5 passi da Seconda Prova
1. **Analisi e DB 3NF:** definisce entità, relazioni (`1:N`, `N:M`), chiavi primarie/esterne e vincoli `CHECK` (`codice/catalogo_ordini.sql`).
2. **Connessione centralizzata:** isola PDO e helper di sicurezza (`e()`, CSRF, RBAC) in `codice/config/db.php`.
3. **Pagine pubbliche + protette:** separa consultazione `GET` (`index.php`), autenticazione con `password_verify` + 2FA (`login.php`), CRUD admin (`admin_prodotti.php`) e transazione ordine (`ordine_nuovo.php`).
4. **Scambio dati moderno:** espone l'endpoint JSON `api_prodotti.php` per chiamate asincrone `fetch()`.
5. **Relazione tecnica:** descrive architettura a 3 livelli, risorse hardware/software (LAMP/LEMP, RAID, HTTPS, backup) e scelte di sicurezza.

---

## 3. Concetti chiave e metodo operativo

### 3.1 Mappa architetturale completa di *Catalogo & Ordini* (`codice/`)

| File in `codice/` | Moduli integrati | Requisito tipico di Seconda Prova coperto |
| :--- | :--- | :--- |
| `catalogo_ordini.sql` | `M7` | Schema logico-fisico 3NF (`Categorie`, `Prodotti`, `Clienti`, `Ordini`, `Dettagli_Ordine`, `Log_Accessi`). |
| `config/db.php` | `M5`, `M7`, `M8` | Connessione PDO (`utf8mb4`), escape XSS `e()`, sessione `HttpOnly`, CSRF e guardia RBAC. |
| `models/Prodotto.php`, `Cliente.php` | `M6` | Classi PHP 8 con incapsulamento, ereditarietà e interfaccia `EsportabileArray`. |
| `index.php` | `M2`, `M3`, `M4`, `M7`, `M9` | Ricerca/filtro `GET` con PDO Prepared Statements + demo `fetch()`. |
| `registrazione.php`, `login.php`, `logout.php` | `M4`, `M5`, `M8` | Validazione `filter_input`, `password_hash`, `session_regenerate_id(true)`, flusso OTP 2FA e `Log_Accessi`. |
| `admin_prodotti.php` | `M4`, `M5`, `M7`, `M8` | Area riservata `admin`, CRUD prodotti e upload sicuro con `finfo`. |
| `ordine_nuovo.php` | `M7`, `M8` | Transazione PDO ACID (`beginTransaction`, `FOR UPDATE`, `commit`, `rollBack`). |
| `api_prodotti.php` | `M9` | Endpoint REST JSON (`GET` e `POST` admin) con codici di stato HTTP. |

### 3.2 Schema della Relazione Tecnica per la Seconda Prova
Quando la traccia chiede di descrivere l'infrastruttura del sistema, includi sempre questi 4 blocchi chiari:
- **Architettura a 3 livelli:** Browser (HTML5/CSS3/JS) → Server Web (Apache/Nginx + PHP 8+) → Server Database (MySQL 8+ InnoDB).
- **Risorse hardware:** server multi-core, RAM adeguata per Web+DB, dischi SSD/NVMe in **RAID** (ridondanza), storage dedicato per media caricati, gruppo di continuità (**UPS**) e backup automatici giornalieri su sede separata.
- **Risorse software:** Linux, Apache/Nginx, PHP 8.2+, MySQL 8+ (stack **LAMP/LEMP**), certificato **HTTPS (TLS 1.3)**, esportazione dati in CSV/JSON.
- **Sicurezza e fruibilità:** Prepared Statements (SQLi), `htmlspecialchars` (XSS), token CSRF, `password_hash` + 2FA, RBAC + `Log_Accessi`, layout responsive accessibile da smartphone.

### 3.3 Deploy su XAMPP locale e su hosting Altervista/LAMP
- **Locale (XAMPP):** copia `codice/` in `htdocs/catalogo_ordini/`, importa `catalogo_ordini.sql` in phpMyAdmin e verifica `DB_HOST`, `DB_USER`, `DB_PASS` in `config/db.php`.
- **Online (Altervista / LAMP):** attiva PHP 8.x nel pannello di gestione, importa `catalogo_ordini.sql` nel database assegnato dall'hosting, aggiorna le credenziali in `config/db.php` (senza mai committare password reali su GitHub!) e forza HTTPS.

### 📊 Perché questo metodo funziona (Evidenze e riferimenti)
- **Allineamento ai Quadri di Riferimento MIM:** i [Quadri di Riferimento per la Seconda Prova ITIS Informatica (MIM)](https://www.istruzione.it/esame_di_stato/) valutano esplicitamente la coerenza tra modello relazionale, implementazione Web lato server sicura e documentazione delle scelte tecnologiche.
- **Standard di qualità del codice:** organizzare la soluzione in moduli coesi (configurazione, modelli, viste, API) riduce gli errori in fase d'esame e rispecchia le buone pratiche di [PHP: The Right Way](https://phptherightway.com/) e [OWASP ASVS](https://owasp.org/www-project-application-security-verification-standard/).

---

## 4. Simulazione guidata di Seconda Prova (3 livelli di difficoltà)

### Livello Base — Quesito di consultazione filtrata
- **Traccia:** scrivi la pagina PHP che riceve via `GET` una categoria (`cat`) e un prezzo massimo (`pmax`), interroga `Prodotti` in PDO e stampa una tabella HTML sicura con i prodotti disponibili (`giacenza > 0`).
- **Indizio:** usa `filter_input(INPUT_GET, ...)` per validare i due numeri e `e()` su ogni cella HTML.
- **Soluzione passo-passo:**
  1. Valida `$cat = filter_input(INPUT_GET, 'cat', FILTER_VALIDATE_INT);` e `$pmax = filter_input(INPUT_GET, 'pmax', FILTER_VALIDATE_FLOAT);`.
  2. Prepara `SELECT nome_prodotto, prezzo_unitario, giacenza FROM Prodotti WHERE id_categoria = :cat AND prezzo_unitario <= :pmax AND giacenza > 0 ORDER BY prezzo_unitario ASC`.
  3. Esegui con array associativo di parametri e stampa le righe passando ogni testo da `htmlspecialchars(..., ENT_QUOTES, 'UTF-8')`.

### Livello Intermedio — Quesito di autenticazione e inserimento protetto
- **Traccia:** progetta lo script `nuovo_prodotto.php` riservato agli amministratori che valida il form `POST`, verifica il token CSRF, inserisce il prodotto in `Prodotti` e registra l'azione in `Log_Accessi`.
- **Indizio:** inizia con `richiediAccesso('admin');` e usa 2 Prepared Statements PDO (o una transazione).
- **Soluzione passo-passo:**
  1. Chiama `richiediAccesso('admin')` e `verificaTokenCsrf($_POST['csrf_token'] ?? null)`.
  2. Valida nome, prezzo (`>= 0`), giacenza (`>= 0`) e categoria con `filter_input()`.
  3. Esegui `INSERT INTO Prodotti ...`, leggi `$pdo->lastInsertId()` e inserisci `'creazione_prodotto_' . $id` in `Log_Accessi` con `$_SESSION['id_cliente']` e `$_SERVER['REMOTE_ADDR']`.

### Livello Avanzato — Traccia completa con transazione e API JSON
- **Traccia:** estendi *Catalogo & Ordini* aggiungendo la pagina di **annullamento ordine** (`annulla_ordine.php`) che in una singola transazione PDO: (a) verifica che l'ordine appartenga al cliente loggato e sia in stato `'confermato'`, (b) imposta lo stato su `'annullato'` e (c) ripristina la `giacenza` di tutti i prodotti presenti in `Dettagli_Ordine`. Esponi inoltre il riepilogo dell'ordine in formato JSON.
- **Indizio:** usa `beginTransaction()`, `SELECT ... FOR UPDATE`, un ciclo `foreach` sulle righe di `Dettagli_Ordine` per fare `UPDATE Prodotti SET giacenza = giacenza + :qta` e `commit()`.
- **Soluzione passo-passo:**
  1. Verifica sessione + token CSRF + ID ordine intero.
  2. In transazione, controlla `SELECT stato FROM Ordini WHERE id_ordine = :o AND id_cliente = :c FOR UPDATE`. Se non esiste o non è `'confermato'`, solleva eccezione.
  3. Leggi `SELECT id_prodotto, quantita FROM Dettagli_Ordine WHERE id_ordine = :o`, aggiorna `Prodotti.giacenza` per ogni riga, aggiorna `Ordini.stato = 'annullato'`, esegui `commit()` e restituisci `json_encode(['stato' => 'annullato', 'id_ordine' => $idOrdine])`.

---

## 5. Laboratorio d'aula a 3 livelli (45 minuti — Simulazione integrale)

| Livello | Attività operativa in classe o laboratorio |
| :--- | :--- |
| **Base** | Avvia l'intera cartella `codice/` in XAMPP, importa `catalogo_ordini.sql`, registra un nuovo cliente, accedi, acquista 1 prodotto e verifica in phpMyAdmin l'aggiornamento di `Ordini`, `Dettagli_Ordine` e `Prodotti.giacenza`. |
| **Intermedio** | Implementa la pagina `miei_ordini.php` per mostrare lo storico ordini del cliente loggato con data, stato, elenco prodotti e totale, applicando RBAC e `e()`. |
| **Avanzato** | Implementa la transazione `annulla_ordine.php` della Sezione 4 (Livello Avanzato) e redigi 1 pagina di **Relazione Tecnica** con schema architetturale a 3 livelli, risorse hardware/software e tabella dei controlli di sicurezza applicati. |

---

## 6. Checklist di verifica finale (M10 — Pronti per la Seconda Prova)

- [ ] So progettare un database 3NF coerente con i requisiti di una traccia d'esame e importarlo in MySQL 8.
- [ ] Scrivo senza esitazioni connessioni PDO sicure, Prepared Statements, CRUD, transazioni e il confronto con MySQLi.
- [ ] Applico sempre le 5 difese Web: SQLi, XSS, CSRF, `password_hash`/2FA e RBAC con `exit;`.
- [ ] So esporre e consumare un endpoint JSON REST con `fetch()` e motivare le scelte hardware/software nella relazione tecnica.

---

## 7. Valutazione delle Fonti secondo il Criterio KSM

> Tabella unica delle fonti. **Categoria:** `Primaria` (standard e documentazione ufficiale, almeno 1 obbligatoria) oppure `Secondaria` (manuali e corsi universitari). Pesi KSM: **K 35% · S 40% · M 25%**. Il **Grado D** è sempre escluso.

| Fonte / Riferimento | Categoria | K — Knowledge (35%) | S — Skills & Methodology (40%) | M — Mindset & Motivation (25%) | Grado KSM |
| :--- | :--- | :--- | :--- | :--- | :---: |
| **[Ministero dell'Istruzione e del Merito — Esame di Stato e Quadri di Riferimento](https://www.istruzione.it/esame_di_stato/)** | Primaria | Definisce nuclei tematici, competenze e griglie di valutazione della Seconda Prova ITIS. | Orienta la struttura della simulazione e della relazione tecnica. | Fonte istituzionale primaria ufficiale. | **Grado A** |
| **[PHP Manual — Security & Database Integration](https://www.php.net/manual/en/security.php)** | Primaria | Riferimento ufficiale su sicurezza, PDO, sessioni e configurazione di produzione. | Permette di validare ogni scelta implementativa in laboratorio. | Documentazione neutrale mantenuta dal PHP Group. | **Grado A** |
| **[OWASP Application Security Verification Standard (ASVS)](https://owasp.org/www-project-application-security-verification-standard/)** | Primaria | Checklist completa dei requisiti di sicurezza per applicazioni Web moderne. | Struttura l'audit finale del progetto *Catalogo & Ordini*. | Standard no-profit di riferimento internazionale. | **Grado A** |
| **[Manuale Tecnico di Informatica — Riferimenti 2026 (Completo)](https://github.com/Amarte81/informatica-5-manuale-maturita-2026)** | Secondaria | Sintesi integrata di ER, SQL, HTML5/CSS3, PHP 8+, Sicurezza e Architettura 3-tier. | Allinea interamente il percorso `M1`–`M10` al materiale di classe 5ª. | Triangolato con MIM, PHP Manual e OWASP. | **Grado B** |

---
*Autore: Prof. Marco R. Cristaldi · Realizzato con il supporto dell'intelligenza artificiale Google Gemini · PHP 8+: Guida e Lezioni per il Web Lato Server · Modulo M10*
