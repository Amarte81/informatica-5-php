# M7 — PHP e MySQL 8: PDO, Confronto MySQLi, CRUD e Transazioni

> **Autore:** Prof. Marco R. Cristaldi · **Realizzato con:** Intelligenza Artificiale Google Gemini  
> **Ruolo nel corso:** SPINA DORSALE · **Unità / Incontro:** Unità 7 · Persistenza dei Dati · **Durata:** 90 minuti  
> **Prerequisiti:** M4, M6  
> **Strumenti:** PC con XAMPP (Apache + MySQL/MariaDB + phpMyAdmin), VS Code, LIM  
> **Versione:** v1 — Dispensa Easy-to-Read con esempi graduati e Tabella Fonti KSM

---

## 1. Perché questo argomento serve

Finora i dati vivevano solo in memoria o nella sessione. Per un sistema reale come **Catalogo & Ordini** serve un **DBMS relazionale (MySQL 8 / MariaDB)** che conservi clienti, prodotti e ordini in modo persistente e consistente.  
In questo modulo impari a collegare PHP 8 al database usando **PDO (PHP Data Objects)** come standard moderno multi-DBMS, a confrontarlo con **MySQLi** (OO e procedurale, richiesti spesso all'Esame di Stato), a scrivere tutte e 4 le operazioni **CRUD** con **Prepared Statements** e a proteggere gli ordini con **transazioni ACID**.

Questa dispensa usa criteri **Easy-to-Read**: frasi brevi, forma attiva, parole chiave in grassetto e codice commentato. Per la stampa usa il font **Lexend** (12–13 pt), allineamento a sinistra e interlinea 1,5.

---

## 2. Confronto pratico: PRIMA e DOPO

### PRIMA — Concatenare stringhe SQL (o usare le vecchie funzioni `mysql_*`)
```php
// 1) mysql_connect() è stata RIMOSSA da PHP 7/8!
// 2) Concatenare $_GET nella query apre una SQL Injection immediata:
$sql = "SELECT * FROM Clienti WHERE citta = '" . $_GET['citta'] . "'";
$ris = $pdo->query($sql); // VULNERABILE!
```
- Se l'attaccante passa `?citta=' OR '1'='1`, la query estrae l'intera tabella `Clienti`.

### DOPO — PDO con Prepared Statements nativi ed eccezioni attive
```php
<?php
declare(strict_types=1);

$pdo = new PDO('mysql:host=127.0.0.1;dbname=catalogo_ordini;charset=utf8mb4', 'root', '', [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
]);

$stmt = $pdo->prepare('SELECT id_cliente, cognome FROM Clienti WHERE citta = :citta');
$stmt->execute([':citta' => $citta]);
$clienti = $stmt->fetchAll();
```
- Il DBMS compila prima la struttura della query con il segnaposto `:citta` e tratta poi l'input come **puro dato**, mai come codice SQL.

---

## 3. Concetti chiave e metodo operativo

### 3.1 PDO vs MySQLi: quale scegliere e cosa sapere per l'Esame

| Caratteristica | **PDO (Standard principale del corso)** | **MySQLi (Confronto per Esame di Stato)** |
| :--- | :--- | :--- |
| **DBMS supportati** | 12+ DBMS (MySQL, MariaDB, PostgreSQL, SQLite…). | Solo MySQL e MariaDB. |
| **Stile API** | Solo Orientato agli Oggetti (pulito e uniforme). | Doppio: **OO** (`new mysqli`) e **Procedurale** (`mysqli_connect`). |
| **Segnaposto Prepared** | Nominali (`:citta`) oppure posizionali (`?`). | Solo posizionali (`?`) con `bind_param("sd", ...)`. |
| **Lettura ID inserito** | `$pdo->lastInsertId()` | `$conn->insert_id` / `mysqli_insert_id($conn)` |

### 3.2 Le 4 operazioni CRUD in PDO (`codice/index.php`, `codice/admin_prodotti.php`)
- **Create (`INSERT`):**
  ```php
  $stmt = $pdo->prepare('INSERT INTO Prodotti (nome_prodotto, prezzo_unitario, giacenza, id_categoria) VALUES (:n, :p, :g, :c)');
  $stmt->execute([':n' => $nome, ':p' => $prezzo, ':g' => $giacenza, ':c' => $idCat]);
  $nuovoId = (int) $pdo->lastInsertId();
  ```
- **Read (`SELECT`):** `$stmt->fetch()` legge 1 riga; `$stmt->fetchAll()` legge tutte le righe come array di array associativi.
- **Update (`UPDATE`):** `$stmt = $pdo->prepare('UPDATE Prodotti SET prezzo_unitario = :p WHERE id_prodotto = :id'); $stmt->execute(...);` (`$stmt->rowCount()` indica le righe modificate).
- **Delete (`DELETE`):** `$stmt = $pdo->prepare('DELETE FROM Prodotti WHERE id_prodotto = :id'); $stmt->execute([':id' => $id]);`.

### 3.3 Confronto completo con MySQLi OO e Procedurale (`codice/esempi_mysqli.php`)
```php
// MySQLi Orientato agli Oggetti (OO)
$conn = new mysqli('127.0.0.1', 'root', '', 'catalogo_ordini');
$conn->set_charset('utf8mb4');
$stmt = $conn->prepare('SELECT id_prodotto, nome_prodotto FROM Prodotti WHERE id_categoria = ? AND prezzo_unitario <= ?');
$stmt->bind_param('id', $idCategoria, $prezzoMax); // i=int, d=double, s=string, b=blob
$stmt->execute();
$ris = $stmt->get_result();
while ($riga = $ris->fetch_assoc()) { /* usa $riga */ }
$stmt->close();
$conn->close();

// MySQLi Procedurale (equivalente)
$conn = mysqli_connect('127.0.0.1', 'root', '', 'catalogo_ordini');
mysqli_set_charset($conn, 'utf8mb4');
$stmt = mysqli_prepare($conn, 'SELECT id_cliente, cognome FROM Clienti WHERE citta = ?');
mysqli_stmt_bind_param($stmt, 's', $citta);
mysqli_stmt_execute($stmt);
$ris = mysqli_stmt_get_result($stmt);
while ($riga = mysqli_fetch_assoc($ris)) { /* usa $riga */ }
mysqli_stmt_close($stmt);
mysqli_close($conn);
```

### 3.4 Transazioni ACID in PDO (`codice/ordine_nuovo.php`)
Quando un cliente conferma un ordine servono **3 operazioni atomiche**: inserire in `Ordini`, inserire in `Dettagli_Ordine` e scalare `Prodotti.giacenza`. Se la terza fallisce, le prime due vanno annullate!
```php
$pdo->beginTransaction();
try {
    // 1. Blocca riga e verifica giacenza (SELECT ... FOR UPDATE)
    // 2. INSERT INTO Ordini (...)  -> $idOrdine = (int) $pdo->lastInsertId();
    // 3. INSERT INTO Dettagli_Ordine (...)
    // 4. UPDATE Prodotti SET giacenza = giacenza - :qta WHERE id_prodotto = :id
    $pdo->commit();
} catch (Throwable $e) {
    if ($pdo->inTransaction()) { $pdo->rollBack(); }
    throw $e;
}
```

### 📊 Perché questo metodo funziona (Evidenze e riferimenti)
- **Eliminazione strutturale della SQL Injection:** con `PDO::ATTR_EMULATE_PREPARES => false` il driver invia query e parametri in due pacchetti distinti al motore MySQL, azzerando la possibilità di alterare l'albero sintattico SQL ([PHP Manual — PDO Prepared Statements](https://www.php.net/manual/en/pdo.prepared-statements.php)).
- **Integrità dei dati concorrenti:** l'uso di motori `InnoDB` con `beginTransaction()` e `SELECT ... FOR UPDATE` garantisce le proprietà **ACID** documentate in [MySQL 8.0 Reference Manual — InnoDB Locking & Transactions](https://dev.mysql.com/doc/refman/8.0/en/innodb-locking-reads.html).

---

## 4. Esempi ed esercizi graduati per difficoltà

> Questi esempi alimentano anche il **generatore interattivo nelle slide LIM** (`M7_LIM.html`).

### Livello Base
- **Traccia:** scrivi il codice PDO per estrarre `nome_prodotto` e `prezzo_unitario` di tutti i prodotti con `prezzo_unitario <= :max` ordinati per prezzo crescente.
- **Indizio:** usa `$pdo->prepare(...)`, `$stmt->execute([':max' => $prezzoMax])` e `$stmt->fetchAll()`.
- **Soluzione passo-passo:**
  1. `$stmt = $pdo->prepare('SELECT nome_prodotto, prezzo_unitario FROM Prodotti WHERE prezzo_unitario <= :max ORDER BY prezzo_unitario ASC');`
  2. `$stmt->execute([':max' => $prezzoMax]);`
  3. `$prodotti = $stmt->fetchAll();`

### Livello Intermedio
- **Traccia:** traduci la query PDO `SELECT id_cliente, email FROM Clienti WHERE citta = :c AND ruolo = :r` nel corrispondente Prepared Statement **MySQLi OO**.
- **Indizio:** sostituisci i segnaposto nominali con `?` e passa la stringa di tipi `'ss'` a `bind_param`.
- **Soluzione passo-passo:**
  1. `$stmt = $conn->prepare('SELECT id_cliente, email FROM Clienti WHERE citta = ? AND ruolo = ?');`
  2. `$stmt->bind_param('ss', $citta, $ruolo);`
  3. `$stmt->execute(); $ris = $stmt->get_result();`

### Livello Avanzato
- **Traccia:** spiega che cosa succede in `ordine_nuovo.php` se due clienti ordinano contemporaneamente l'ultima unità disponibile (`giacenza = 1`) **senza** transazione e `FOR UPDATE`, e come la transazione risolve l'anomalia.
- **Indizio:** pensa a due richieste che leggono entrambe `giacenza = 1` nello stesso millisecondo (*race condition*).
- **Soluzione passo-passo:**
  1. Senza `FOR UPDATE`, entrambi gli script leggono `giacenza = 1`, creano due ordini e portano la giacenza a `-1` (o violano il vincolo `CHECK (giacenza >= 0)` lasciando un ordine orfano).
  2. Con `beginTransaction()` e `SELECT ... FOR UPDATE`, la seconda transazione attende il `commit()` della prima, poi legge `giacenza = 0`, lancia eccezione ed esegue `rollBack()` senza creare ordini fantasma.

---

## 5. Laboratorio d'aula a 3 livelli (35 minuti)

| Livello | Attività operativa in classe o laboratorio |
| :--- | :--- |
| **Base** | Importa `codice/catalogo_ordini.sql` in phpMyAdmin, apri `codice/index.php` in XAMPP e verifica il filtro per categoria e parola chiave. |
| **Intermedio** | Aggiungi una pagina `storico_ordini.php` che mostra al cliente loggato i suoi ordini con una `INNER JOIN` tra `Ordini`, `Dettagli_Ordine` e `Prodotti` tramite PDO. |
| **Avanzato** | Testa `codice/ordine_nuovo.php` ordinando una quantità superiore alla giacenza e verifica in phpMyAdmin che nessuna riga parziale sia rimasta in `Ordini` grazie al `rollBack()`; poi confronta `codice/esempi_mysqli.php` eseguendo una query equivalente in MySQLi OO. |

---

## 6. Checklist di verifica finale (M7)

- [ ] Configuro PDO con `charset=utf8mb4`, `ERRMODE_EXCEPTION`, `FETCH_ASSOC` ed `EMULATE_PREPARES => false`.
- [ ] Scrivo tutte le operazioni CRUD (`SELECT`, `INSERT`, `UPDATE`, `DELETE`) usando solo Prepared Statements.
- [ ] So leggere e convertire una query tra PDO e MySQLi (OO e procedurale) per la Seconda Prova.
- [ ] Uso `beginTransaction()`, `commit()` e `rollBack()` per operazioni multi-tabella come gli ordini.

---

## 7. Valutazione delle Fonti secondo il Criterio KSM

> Tabella unica delle fonti. **Categoria:** `Primaria` (standard e documentazione ufficiale, almeno 1 obbligatoria) oppure `Secondaria` (manuali e corsi universitari). Pesi KSM: **K 35% · S 40% · M 25%**. Il **Grado D** è sempre escluso.

| Fonte / Riferimento | Categoria | K — Knowledge (35%) | S — Skills & Methodology (40%) | M — Mindset & Motivation (25%) | Grado KSM |
| :--- | :--- | :--- | :--- | :--- | :---: |
| **[PHP Manual — PDO & MySQLi](https://www.php.net/manual/en/book.pdo.php)** | Primaria | Documentazione ufficiale completa di PDO, prepared statements e transazioni. | Esempi verificati su DSN, fetch mode e gestione eccezioni `PDOException`. | Fonte primaria neutrale del PHP Group. | **Grado A** |
| **[MySQL 8.0 Reference Manual — Transactions & InnoDB](https://dev.mysql.com/doc/refman/8.0/en/sql-transactional-statements.html)** | Primaria | Specifica ufficiale di `START TRANSACTION`, `COMMIT`, `ROLLBACK` e `FOR UPDATE`. | Chiarisce il funzionamento reale dei lock di riga in InnoDB. | Documentazione tecnica ufficiale del DBMS. | **Grado A** |
| **[Manuale Tecnico di Informatica — Riferimenti 2026 (Sez. 4.4)](https://github.com/Amarte81/informatica-5-manuale-maturita-2026)** | Secondaria | Confronto diretto MySQLi Procedurale / MySQLi OO / PDO orientato alla Maturità. | Nomi di tabelle e colonne coerenti con `codice/catalogo_ordini.sql`. | Triangolato con PHP Manual e MySQL 8 docs. | **Grado B** |
| **[PHP: The Right Way — Databases (PDO)](https://phptherightway.com/#databases)** | Secondaria | Raccomanda PDO + utf8mb4 + prepared statements come standard moderno. | Aiuta a evitare errori comuni di configurazione charset/emulazione. | Risorsa comunitaria aperta e indipendente. | **Grado B** |

---
*Autore: Prof. Marco R. Cristaldi · Realizzato con il supporto dell'intelligenza artificiale Google Gemini · PHP 8+: Guida e Lezioni per il Web Lato Server · Modulo M7*
