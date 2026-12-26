# PHP 8+: Guida e Lezioni per il Web Lato Server

**Disciplina:** Informatica · **Destinatari:** Classe 5ª ITIS Informatica  
**Autore:** Prof. Marco R. Cristaldi  
**Strumenti di realizzazione:** Materiali progettati e realizzati con il supporto dell'intelligenza artificiale **Google Gemini**.  
**Sito navigabile (GitHub Pages):** https://Amarte81.github.io/informatica-5-php/  
**Architettura del progetto:** [`STRUTTURA_PROGETTO.md`](STRUTTURA_PROGETTO.md)

Percorso completo di programmazione Web lato server in PHP 8+ orientato alla Seconda Prova dell'Esame di Stato: architettura LAMP/XAMPP, sintassi moderna, array, form HTML5, cookie e sessioni RBAC, OOP, database MySQL 8 con PDO e confronto MySQLi, sicurezza Web (SQLi, XSS, CSRF, 2FA), JSON/API REST e progetto guidato Catalogo & Ordini.

## Standard Didattico e Visivo

- **`assets/course-common.css` e `assets/course-common.js`**: stile e interazioni condivise da tutte le pagine (tema **Chiaro** di default per LIM + toggle **Scuro**, zoom testo `A−`/`A+`, scroll continuo su smartphone 9:16 con header a scomparsa, navigazione tra nodi).
- **`<ID>_Dispensa.md`**: dispensa discorsiva **Easy-to-Read** per studio e stampa A4 (frasi brevi, forma attiva, parole chiave in grassetto, esempi guidati, laboratorio a 3 livelli, box evidenze e **Tabella Fonti KSM unica 35/40/25** con categorie Primaria/Secondaria, senza Grado D).
- **`<ID>_LIM.html`**: slide navigabili widescreen **estratte dalla dispensa** (font **Lexend** + **JetBrains Mono**, layout **a 2 colonne 50/50** nelle slide di contenuto con colonna singola solo per grafici, widget e codice, zero bibliografia, generatori parametrici di esercizi `Base / Intermedio / Avanzato`, vista completa/stampa).

## Indice dei Moduli

| Modulo | Durata stimata | Slide LIM (`.html`) | Dispensa Stampa (`.md`) | Stato |
| :--- | :--- | :--- | :--- | :--- |
| `M1` | 45 min | [`M1_LIM.html`](01_M1_Architettura_Web_e_Ambiente/M1_LIM.html) | [`M1_Dispensa.md`](01_M1_Architettura_Web_e_Ambiente/M1_Dispensa.md) | Pronto |
| `M2` | 60 min | [`M2_LIM.html`](02_M2_Sintassi_Variabili_e_Flusso/M2_LIM.html) | [`M2_Dispensa.md`](02_M2_Sintassi_Variabili_e_Flusso/M2_Dispensa.md) | Pronto |
| `M3` | 60 min | [`M3_LIM.html`](03_M3_Array_e_Funzioni_PHP8/M3_LIM.html) | [`M3_Dispensa.md`](03_M3_Array_e_Funzioni_PHP8/M3_Dispensa.md) | Pronto |
| `M4` | 60 min | [`M4_LIM.html`](04_M4_Form_HTML5_GET_POST_Upload/M4_LIM.html) | [`M4_Dispensa.md`](04_M4_Form_HTML5_GET_POST_Upload/M4_Dispensa.md) | Pronto |
| `M5` | 60 min | [`M5_LIM.html`](05_M5_Cookie_Sessioni_e_RBAC/M5_LIM.html) | [`M5_Dispensa.md`](05_M5_Cookie_Sessioni_e_RBAC/M5_Dispensa.md) | Pronto |
| `M6` | 60 min | [`M6_LIM.html`](06_M6_OOP_Moderna_PHP8/M6_LIM.html) | [`M6_Dispensa.md`](06_M6_OOP_Moderna_PHP8/M6_Dispensa.md) | Pronto |
| `M7` | 90 min | [`M7_LIM.html`](07_M7_Database_PDO_MySQLi_CRUD/M7_LIM.html) | [`M7_Dispensa.md`](07_M7_Database_PDO_MySQLi_CRUD/M7_Dispensa.md) | Pronto |
| `M8` | 60 min | [`M8_LIM.html`](08_M8_Sicurezza_Web_e_2FA/M8_LIM.html) | [`M8_Dispensa.md`](08_M8_Sicurezza_Web_e_2FA/M8_Dispensa.md) | Pronto |
| `M9` | 60 min | [`M9_LIM.html`](09_M9_JSON_API_REST_e_Fetch/M9_LIM.html) | [`M9_Dispensa.md`](09_M9_JSON_API_REST_e_Fetch/M9_Dispensa.md) | Pronto |
| `M10` | 90 min | [`M10_LIM.html`](10_M10_Progetto_Seconda_Prova/M10_LIM.html) | [`M10_Dispensa.md`](10_M10_Progetto_Seconda_Prova/M10_Dispensa.md) | Pronto |

## Codice di Laboratorio (*Catalogo & Ordini*)

La cartella [`codice/`](codice/README.md) raccoglie lo schema MySQL 8+ ([`catalogo_ordini.sql`](codice/catalogo_ordini.sql)) e gli script **PHP 8.2+** verificati (`php -l`) pronti per **XAMPP**, `php -S` e hosting LAMP/Altervista (PDO + confronto MySQLi, OOP, CSRF, RBAC, 2FA OTP, transazioni ACID e API REST JSON).

