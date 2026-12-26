# M1 — Architettura Web, Stack LAMP/XAMPP e Primo Script PHP 8

> **Autore:** Prof. Marco R. Cristaldi · **Realizzato con:** Intelligenza Artificiale Google Gemini  
> **Ruolo nel corso:** OBBLIGATORIO · **Unità / Incontro:** Unità 1 · Fondamenti Server-Side · **Durata:** 45 minuti  
> **Prerequisiti:** Basi di HTML5 e navigazione Web  
> **Strumenti:** PC con XAMPP (Apache + MySQL + PHP 8.2+), VS Code, browser, LIM  
> **Versione:** v1 — Dispensa Easy-to-Read con esempi graduati e Tabella Fonti KSM

---

## 1. Perché questo argomento serve

Un sito HTML statico mostra sempre lo stesso contenuto a ogni visitatore.  
Con **PHP 8+** il server Web elabora i dati in tempo reale e genera pagine HTML personalizzate.  
In questo modulo impari come dialogano **browser (client)**, **server Web (Apache)** e **interprete PHP**, e prepari il tuo ambiente di lavoro con **XAMPP** e il server integrato `php -S`.  
Avvii inoltre il progetto filo rosso del corso, **Catalogo & Ordini**, su cui costruirai tutti i moduli fino alla Seconda Prova.

Questa dispensa usa criteri **Easy-to-Read**: frasi brevi, forma attiva, parole chiave in grassetto e codice commentato. Per la stampa usa il font **Lexend** (12–13 pt), allineamento a sinistra e interlinea 1,5.

---

## 2. Confronto pratico: PRIMA e DOPO

### PRIMA — Aprire un file `.php` con doppio clic dal desktop
Uno studente salva `catalogo.php` sul desktop e lo apre nel browser come `file:///C:/Users/Studente/Desktop/catalogo.php`.
- Il browser **non interpreta PHP**: mostra il codice sorgente grezzo oppure nasconde tutto dentro i tag `<?php ... ?>`.
- Nessun server Web riceve richieste HTTP e nessuna connessione al database può partire.

### DOPO — Eseguire lo script tramite server Web (XAMPP o `php -S`)
Lo studente copia `catalogo.php` in `C:\xampp\htdocs\catalogo_ordini\`, avvia **Apache** da XAMPP e apre `http://localhost/catalogo_ordini/catalogo.php`.
- **Apache** riconosce l'estensione `.php` e passa il file all'interprete **PHP 8**.
- PHP esegue le istruzioni sul server e restituisce solo **HTML puro** al browser.
- Se premi *Visualizza sorgente pagina* nel browser, il codice PHP resta invisibile e protetto sul server.

---

## 3. Concetti chiave e metodo operativo

### 3.1 Architettura Web a 3 livelli (Client, Server Web, DBMS)
Un'applicazione Web moderna separa i compiti su **3 livelli**:

| Livello | Chi lavora | Cosa fa nel progetto *Catalogo & Ordini* |
| :--- | :--- | :--- |
| **1. Presentazione (Client)** | Browser (HTML5, CSS3, JS) | Mostra la pagina del catalogo e invia le richieste HTTP dell'utente. |
| **2. Applicativo (Server Web)** | Apache/Nginx + **PHP 8+** | Elabora form, gestisce sessioni/ruoli e costruisce l'HTML o il JSON. |
| **3. Dati (Server Database)** | **MySQL 8+ / MariaDB** | Conserva in modo sicuro le tabelle `Clienti`, `Prodotti` e `Ordini`. |

### 3.2 Ciclo di una richiesta HTTP verso una pagina PHP
1. Il browser invia una richiesta HTTP (`GET /catalogo_ordini/index.php`).
2. **Apache** intercetta l'estensione `.php` e richiama il motore **PHP 8**.
3. PHP legge i dati (eventualmente dal database MySQL) e produce testo **HTML**.
4. Apache risponde con codice di stato `200 OK` e invia solo l'HTML generato al browser.

### 3.3 Tag PHP, `declare(strict_types=1)` e primo script
Un file PHP mescola HTML e blocchi `<?php ... ?>`. Nelle file che contengono solo codice PHP si omette il tag di chiusura `?>` per evitare spazi bianchi indesiderati negli header HTTP.

```php
<?php
declare(strict_types=1); // Attiva il controllo rigoroso dei tipi nei parametri

$nomeNegozio = 'Catalogo & Ordini ITIS';
$oraServer = date('H:i:s');
?>
<!DOCTYPE html>
<html lang="it">
<head>
  <meta charset="UTF-8">
  <title><?= htmlspecialchars($nomeNegozio, ENT_QUOTES, 'UTF-8') ?></title>
</head>
<body>
  <!-- <?= ... ?> è la forma breve sicura di <?php echo ...; ?> -->
  <h1>Benvenuto in <?= htmlspecialchars($nomeNegozio, ENT_QUOTES, 'UTF-8') ?></h1>
  <p>Pagina generata dal server alle ore: <strong><?= $oraServer ?></strong></p>
  <p>Versione interprete attiva: <code>PHP <?= PHP_VERSION ?></code></p>
</body>
</html>
```

### 3.4 Ambienti di esecuzione: XAMPP, `php -S` e hosting LAMP/Altervista

| Ambiente | Quando usarlo | Comando o cartella radice |
| :--- | :--- | :--- |
| **XAMPP (Consigliato in lab)** | Tutto il corso con Apache + MySQL + phpMyAdmin pronti. | Cartella `C:\xampp\htdocs\catalogo_ordini\` → `http://localhost/catalogo_ordini/` |
| **Server integrato PHP CLI** | Test rapidi da VS Code senza configurare Apache. | `php -S localhost:8000 -t codice/` nel terminale |
| **Hosting LAMP / Altervista** | Pubblicazione online reale di un progetto scolastico. | Caricamento via File Manager o FTP nella root pubblica + attivazione PHP 8.x nel pannello |

### 📊 Perché questo metodo funziona (Evidenze e riferimenti)
- **Diffusione reale lato server:** secondo le rilevazioni continuative di [W3Techs — Usage Statistics of PHP](https://w3techs.com/technologies/details/pl-php), PHP alimenta oltre il **74% dei siti Web** di cui è noto il linguaggio lato server, rendendolo una competenza chiave per l'Esame di Stato e il lavoro.
- **Prestazioni e sicurezza di PHP 8:** rispetto a PHP 5/7, **PHP 8.2/8.3** introduce compilazione JIT, tipizzazione rigorosa e rimozione delle vecchie API insicure, come documentato nelle [PHP 8 Release Notes ufficiali](https://www.php.net/manual/en/migration80.php) e nello standard HTTP [RFC 9110 (IETF)](https://datatracker.ietf.org/doc/html/rfc9110).

---

## 4. Esempi ed esercizi graduati per difficoltà

### Livello Base
- **Traccia:** crea un file `ciao_server.php` dentro `htdocs/lab01/` che stampi il nome del negozio *Catalogo & Ordini*, la data odierna nel formato `dd/mm/YYYY` e la versione di PHP installata.
- **Indizio:** usa `date('d/m/Y')` e la costante predefinita `PHP_VERSION`, poi apri il file tramite `http://localhost/lab01/ciao_server.php`.
- **Soluzione passo-passo:**
  1. Salva il file in `C:\xampp\htdocs\lab01\ciao_server.php` con `<?php $oggi = date('d/m/Y'); ?>`.
  2. Stampa in HTML: `<p>Data server: <?= $oggi ?> — PHP <?= PHP_VERSION ?></p>`.
  3. Verifica con *Ispeziona sorgente* nel browser che compaia solo HTML e nessun tag `<?php`.

### Livello Intermedio
- **Traccia:** uno script `test.php` mostra a video solo `<?= "Ciao"; ?>` come testo letterale nel browser. Identifica le 2 cause più probabili e correggile.
- **Indizio:** controlla la barra degli indirizzi del browser e il pannello di controllo di XAMPP.
- **Soluzione passo-passo:**
  1. **Causa 1:** il file è stato aperto con protocollo `file://` invece di `http://localhost/...`. Sposta il file in `htdocs/` e usa `http://localhost/`.
  2. **Causa 2:** il servizio Apache è fermo oppure l'estensione salvata è `test.php.txt`. Avvia Apache in XAMPP e rinomina il file in `.php`.

### Livello Avanzato
- **Traccia:** confronta cosa avviene quando aggiorni una pagina che stampa `date('H:i:s')` in PHP rispetto a una pagina che stampa `new Date().toLocaleTimeString()` in JavaScript, spiegando quale orologio viene letto e cosa succede se l'utente modifica l'ora del proprio PC.
- **Indizio:** pensa a quale macchina esegue il codice nei due casi (livello 1 vs livello 2).
- **Soluzione passo-passo:**
  1. `date('H:i:s')` gira sul **server** prima dell'invio HTTP: l'ora resta fissa finché non ricarichi la pagina ed è immune a modifiche dell'orologio locale del client (fondamentale per scadenze d'ordine e token OTP).
  2. `new Date()` gira nel **browser** (client): legge l'orologio del dispositivo dell'utente e può essere alterato lato client.

---

## 5. Laboratorio d'aula a 3 livelli (20 minuti)

| Livello | Attività operativa in classe o laboratorio |
| :--- | :--- |
| **Base** | Avvia Apache in XAMPP, crea `htdocs/catalogo_ordini/test_m1.php` con il codice della Sezione 3.3 e verifica il sorgente HTML nel browser. |
| **Intermedio** | Avvia lo stesso file con il server CLI `php -S localhost:8000` da VS Code e confronta gli header HTTP nella scheda *Network* di DevTools (`Status 200`, `Content-Type: text/html`). |
| **Avanzato** | Esplora la cartella `codice/` del repository, controlla le estensioni attive con `php -m` (verifica `pdo_mysql` e `mysqli`) e annota le risorse hardware/software dello stack LAMP per la relazione di Seconda Prova. |

---

## 6. Checklist di verifica finale (M1)

- [ ] So spiegare i 3 livelli di un'applicazione Web (Presentazione, Applicativo, Dati).
- [ ] Distinguo ciò che viene eseguito sul server (PHP) da ciò che arriva al browser (HTML/CSS/JS).
- [ ] Ho eseguito il mio primo script PHP tramite `http://localhost/...` (XAMPP o `php -S`).
- [ ] Conosco la sintassi `<?php ... ?>`, `<?= ... ?>` e il ruolo di `declare(strict_types=1);`.

---

## 7. Valutazione delle Fonti secondo il Criterio KSM

> Tabella unica delle fonti. **Categoria:** `Primaria` (standard e documentazione ufficiale, almeno 1 obbligatoria) oppure `Secondaria` (manuali e corsi universitari). Pesi KSM: **K 35% · S 40% · M 25%**. Il **Grado D** è sempre escluso.

| Fonte / Riferimento | Categoria | K — Knowledge (35%) | S — Skills & Methodology (40%) | M — Mindset & Motivation (25%) | Grado KSM |
| :--- | :--- | :--- | :--- | :--- | :---: |
| **[PHP Manual — Introduction & Getting Started (php.net)](https://www.php.net/manual/en/getting-started.php)** | Primaria | Documentazione ufficiale del PHP Group aggiornata a PHP 8.3/8.4. | Esempi minimi subito eseguibili su Apache e `php -S`. | Riferimento neutrale, gratuito e privo di fini commerciali. | **Grado A** |
| **[IETF RFC 9110 — HTTP Semantics](https://datatracker.ietf.org/doc/html/rfc9110)** | Primaria | Standard ufficiale che definisce richieste, risposte e codici di stato HTTP. | Chiarisce il modello request-response analizzato nei DevTools. | Fonte normativa internazionale aperta. | **Grado A** |
| **[Manuale Tecnico di Informatica — Riferimenti 2026 (Sez. 4–5)](https://github.com/Amarte81/informatica-5-manuale-maturita-2026)** | Secondaria | Sintesi mirata all'Esame di Stato ITIS su LAMP/LEMP e PHP 8+. | Allinea lessico e schemi al percorso della classe 5ª. | Triangolato con PHP Manual e standard IETF. | **Grado B** |
| **[PHP: The Right Way — Getting Started](https://phptherightway.com/)** | Secondaria | Guida comunitaria riconosciuta sulle buone pratiche PHP 8 moderne. | Indica installazione locale, server integrato e stile aggiornato. | Progetto open-source no-profit, costantemente revisionato. | **Grado B** |

---
*Autore: Prof. Marco R. Cristaldi · Realizzato con il supporto dell'intelligenza artificiale Google Gemini · PHP 8+: Guida e Lezioni per il Web Lato Server · Modulo M1*
