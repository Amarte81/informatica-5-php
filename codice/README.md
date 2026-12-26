# Codice di Laboratorio — Progetto Filo Rosso *Catalogo & Ordini*

Questa cartella contiene lo schema del database MySQL 8+ e gli script **PHP 8.2+** usati lungo i moduli `M1`–`M10` del corso.

## Contenuto

| File | Modulo di riferimento | Scopo didattico |
| :--- | :--- | :--- |
| `catalogo_ordini.sql` | `M7`, `M10` | Schema relazionale 3NF (`Categorie`, `Prodotti`, `Clienti`, `Ordini`, `Dettagli_Ordine`, `Log_Accessi`) e dati dimostrativi. |
| `config/db.php` | `M5`, `M7`, `M8` | Connessione PDO centralizzata (`utf8mb4`, eccezioni, prepared statements nativi), escape `e()`, sessione sicura, token CSRF e RBAC. |
| `models/Prodotto.php` | `M6` | Classi `Prodotto` e `ProdottoDigitale` con PHP 8 Constructor Property Promotion e interfaccia `EsportabileArray`. |
| `models/Cliente.php` | `M6` | Classi `Cliente` e `ClienteVip` coerenti con il *Manuale Tecnico Maturità 2026*. |
| `index.php` | `M4`, `M7`, `M9` | Catalogo pubblico con filtro `GET`, query PDO parametrizzate e demo `fetch()` verso API JSON. |
| `registrazione.php` | `M4`, `M8` | Form `POST` con validazione, CSRF e `password_hash(..., PASSWORD_DEFAULT)`. |
| `login.php` / `logout.php` | `M5`, `M8` | Autenticazione con `password_verify()`, `session_regenerate_id(true)`, RBAC e flusso opzionale OTP 2FA. |
| `admin_prodotti.php` | `M4`, `M5`, `M7`, `M8` | Area riservata `admin` (CRUD prodotti + upload immagine verificato con `finfo`). |
| `ordine_nuovo.php` | `M7`, `M10` | Transazione PDO ACID (`beginTransaction`, `FOR UPDATE`, `commit`, `rollBack`). |
| `api_prodotti.php` | `M9` | Endpoint REST JSON (`GET` e `POST`) con codici di stato HTTP e `json_encode`/`json_decode`. |
| `esempi_mysqli.php` | `M7` | Confronto didattico tra **MySQLi procedurale** e **MySQLi OO** con Prepared Statements. |

## Avvio rapido in laboratorio (XAMPP)

1. Avvia **Apache** e **MySQL** dal pannello di controllo XAMPP.
2. Apri `http://localhost/phpmyadmin`, clicca su **Importa** e seleziona `catalogo_ordini.sql`.
3. Copia la cartella `codice/` dentro `htdocs/catalogo_ordini/` (su Windows: `C:\xampp\htdocs\catalogo_ordini\`).
4. Apri nel browser `http://localhost/catalogo_ordini/index.php`.
5. Account dimostrativi precaricati (password per tutti: `Didattica2026!`):
   - **Admin:** `admin@scuola.it`
   - **Cliente standard:** `anna.bianchi@scuola.it`
   - **Cliente con 2FA OTP attiva:** `luca.verdi@scuola.it`

## Avvio rapido da terminale (senza XAMPP per test veloci)

```bash
php -S localhost:8000 -t codice/
```
(Richiede comunque un'istanza MySQL/MariaDB attiva per le pagine che interrogano il database.)
