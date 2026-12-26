# M9 — Scambio Dati Moderno: JSON, API REST con PHP e Fetch

> **Autore:** Prof. Marco R. Cristaldi · **Realizzato con:** Intelligenza Artificiale Google Gemini  
> **Ruolo nel corso:** AVANZATO / EXTRA · **Unità / Incontro:** Unità 9 · Servizi Web e Asincronia · **Durata:** 60 minuti  
> **Prerequisiti:** M7, M8  
> **Strumenti:** PC con XAMPP, Browser DevTools (Network), `curl` / Thunder Client, LIM  
> **Versione:** v1 — Dispensa Easy-to-Read con esempi graduati e Tabella Fonti KSM

---

## 1. Perché questo argomento serve

Un'applicazione Web moderna non genera solo pagine HTML complete: spesso fornisce **dati grezzi in formato JSON** a un frontend JavaScript, a un'app mobile o a un altro servizio esterno.  
Con le **API REST in PHP 8** e le chiamate asincrone **`fetch()`** nel browser, puoi filtrare il catalogo o creare un nuovo prodotto **senza ricaricare l'intera pagina**.  
In questo modulo impari a costruire endpoint JSON puliti (`codice/api_prodotti.php`), usare i verbi e i codici di stato HTTP corretti e scegliere con consapevolezza tra **JSON** e **XML**.

Questa dispensa usa criteri **Easy-to-Read**: frasi brevi, forma attiva, parole chiave in grassetto e codice commentato. Per la stampa usa il font **Lexend** (12–13 pt), allineamento a sinistra e interlinea 1,5.

---

## 2. Confronto pratico: PRIMA e DOPO

### PRIMA — Restituire HTML mescolato o JSON senza intestazioni né codici HTTP
```php
// PROBLEMA: manca Content-Type, manca http_response_code e un echo di debug rompe il JSON!
echo "DEBUG OK";
echo json_encode($prodotti); // Il browser riceve testo non parsabile da response.json()!
```
- Qualsiasi output extra prima di `json_encode()` fa fallire `JSON.parse()` lato client con `SyntaxError`.
- Rispondere sempre `200 OK` anche in caso di errore confonde il frontend.

### DOPO — Endpoint REST PHP 8 pulito con `Content-Type` e codici di stato semantici
```php
<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

if (!$prodotto) {
    http_response_code(404);
    echo json_encode(['errore' => 'Prodotto non trovato'], JSON_UNESCAPED_UNICODE);
    exit;
}

http_response_code(200);
echo json_encode(['prodotto' => $prodotto], JSON_UNESCAPED_UNICODE);
```
- Il client legge sia lo stato HTTP (`resp.ok`, `resp.status`) sia un payload JSON sempre valido.

---

## 3. Concetti chiave e metodo operativo

### 3.1 Verbi HTTP e codici di stato nelle API REST

| Verbo HTTP | Operazione CRUD | Codice di successo tipico | Esempio su `api_prodotti.php` |
| :--- | :--- | :---: | :--- |
| **`GET`** | Lettura risorsa o elenco | `200 OK` | `GET api_prodotti.php` o `GET api_prodotti.php?id=1` |
| **`POST`** | Creazione nuova risorsa | `201 Created` | `POST api_prodotti.php` con body JSON |
| **`PUT` / `PATCH`** | Aggiornamento completo / parziale | `200 OK` | Aggiorna prezzo o giacenza prodotto |
| **`DELETE`** | Eliminazione risorsa | `200 OK` / `204 No Content` | Elimina un prodotto autorizzato |

**Codici di errore principali da conoscere:** `400 Bad Request` (JSON malformato), `401 Unauthorized` (login mancante), `403 Forbidden` (ruolo non admin), `404 Not Found` (ID inesistente), `405 Method Not Allowed`, `422 Unprocessable Entity` (dati non validi), `500 Internal Server Error`.

### 3.2 Leggere e scrivere JSON in PHP 8 (`codice/api_prodotti.php`)
- **Da array PHP a JSON:** `echo json_encode($dati, JSON_UNESCAPED_UNICODE);`.
- **Da body HTTP JSON ad array PHP:**
  ```php
  $raw = (string) file_get_contents('php://input');
  $input = json_decode($raw, true); // true = restituisce array associativo
  if (!is_array($input)) {
      http_response_code(400);
      echo json_encode(['errore' => 'Payload JSON non valido']);
      exit;
  }
  ```

### 3.3 Chiamate asincrone dal browser con `fetch()` (GET e POST)
```javascript
// Lettura GET asincrona
async function caricaCatalogo() {
  const resp = await fetch('api_prodotti.php');
  if (!resp.ok) throw new Error('Errore HTTP ' + resp.status);
  const dati = await resp.json();
  console.log('Prodotti ricevuti:', dati.totale, dati.prodotti);
}

// Invio POST JSON (richiede sessione admin attiva)
async function creaProdotto(nuovo) {
  const resp = await fetch('api_prodotti.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify(nuovo)
  });
  return resp.json();
}
```

### 3.4 Confronto sintetico: quando scegliere JSON e quando XML
- Scegli **JSON** (`application/json`) per API REST, chiamate `fetch()` e app Web/mobile: è più leggero, nativo in JavaScript e immediato con `json_encode()`.
- Scegli **XML** (`application/xml`) quando servono validazione rigorosa tramite schemi **XSD/DTD**, attributi tipizzati o fatturazione/interscambio istituzionale (es. FatturaPA).

### 📊 Perché questo metodo funziona (Evidenze e riferimenti)
- **Standard universale di interscambio:** il formato JSON è normato da [IETF RFC 8259](https://datatracker.ietf.org/doc/html/rfc8259) e supportato nativamente da [PHP Manual — JSON](https://www.php.net/manual/en/book.json.php) e dall'API browser [MDN — Fetch API](https://developer.mozilla.org/en-US/docs/Web/API/Fetch_API), riducendo la dimensione dei payload del **30–50%** rispetto a XML equivalente.
- **Semantica HTTP chiara:** l'uso corretto dei codici `2xx`/`4xx`/`5xx` secondo [IETF RFC 9110](https://datatracker.ietf.org/doc/html/rfc9110#section-15) permette a client Web, mobile e strumenti di test di gestire gli errori senza ambiguità.

---

## 4. Esempi ed esercizi graduati per difficoltà

> Questi esempi alimentano anche il **generatore interattivo nelle slide LIM** (`M9_LIM.html`).

### Livello Base
- **Traccia:** trasforma l'array PHP `['id' => 1, 'nome' => 'Mouse wireless', 'prezzo' => 24.90]` in risposta HTTP JSON corretta con stato `200`.
- **Indizio:** imposta prima `header('Content-Type: application/json; charset=utf-8');` e poi usa `json_encode()`.
- **Soluzione passo-passo:**
  1. `header('Content-Type: application/json; charset=utf-8');`
  2. `http_response_code(200);`
  3. `echo json_encode(['id' => 1, 'nome' => 'Mouse wireless', 'prezzo' => 24.90], JSON_UNESCAPED_UNICODE);`

### Livello Intermedio
- **Traccia:** scrivi la parte PHP che legge un payload `POST` JSON contenente `{"id_prodotto": 3, "quantita": 2}`, valida i due interi positivi e risponde `422` se mancano o sono `<= 0`.
- **Indizio:** usa `json_decode(file_get_contents('php://input'), true)` e `filter_var(..., FILTER_VALIDATE_INT)`.
- **Soluzione passo-passo:**
  1. `$input = json_decode((string) file_get_contents('php://input'), true);`
  2. `$id = filter_var($input['id_prodotto'] ?? null, FILTER_VALIDATE_INT);` e `$qta = filter_var($input['quantita'] ?? null, FILTER_VALIDATE_INT);`
  3. Se `!$id || !$qta || $qta <= 0`: `http_response_code(422); echo json_encode(['errore' => 'Parametri non validi']); exit;`

### Livello Avanzato
- **Traccia:** un frontend esegue `fetch('api_prodotti.php?id=999')` e l'endpoint risponde con HTTP `404` e `{"errore":"Prodotto non trovato"}`. Perché `catch (err)` in JavaScript **non** si attiva automaticamente su un `404`, e come devi gestirlo correttamente?
- **Indizio:** in `fetch()`, la Promise viene rigettata solo per errori di rete, non per risposte HTTP `4xx`/`5xx`.
- **Soluzione passo-passo:**
  1. `fetch()` risolve la Promise ogni volta che il server risponde, anche con `404` o `500`.
  2. Controlla sempre `if (!resp.ok)` (che è `false` fuori da `200..299`), leggi `const err = await resp.json();` e mostra `err.errore` nell'interfaccia.

---

## 5. Laboratorio d'aula a 3 livelli (25 minuti)

| Livello | Attività operativa in classe o laboratorio |
| :--- | :--- |
| **Base** | Apri `http://localhost/catalogo_ordini/api_prodotti.php` e `?id=1` nel browser e con `curl -i`, verificando `Content-Type: application/json` e lo stato `200` / `404` (`?id=999`). |
| **Intermedio** | Estendi lo script `fetch` in `codice/index.php` per aggiornare dinamicamente le righe di `<tbody id="tabella-prodotti">` usando `document.createElement` / `textContent` (senza `innerHTML` insicuro!). |
| **Avanzato** | Aggiungi a `codice/api_prodotti.php` un filtro opzionale `?cat=1` con PDO Prepared Statement e verifica la creazione di un nuovo prodotto via `POST` JSON autenticato come admin. |

---

## 6. Checklist di verifica finale (M9)

- [ ] Imposto sempre `header('Content-Type: application/json; charset=utf-8')` e `http_response_code(...)`.
- [ ] So convertire array PHP in JSON (`json_encode`) e leggere il corpo JSON di una `POST` (`php://input` + `json_decode`).
- [ ] Conosco il significato dei principali verbi REST (`GET`, `POST`, `PUT`/`PATCH`, `DELETE`) e codici HTTP (`200`, `201`, `400`, `403`, `404`, `422`).
- [ ] So scrivere una chiamata asincrona `fetch()` verificando `resp.ok` e aggiornando il DOM in sicurezza.

---

## 7. Valutazione delle Fonti secondo il Criterio KSM

> Tabella unica delle fonti. **Categoria:** `Primaria` (standard e documentazione ufficiale, almeno 1 obbligatoria) oppure `Secondaria` (manuali e corsi universitari). Pesi KSM: **K 35% · S 40% · M 25%**. Il **Grado D** è sempre escluso.

| Fonte / Riferimento | Categoria | K — Knowledge (35%) | S — Skills & Methodology (40%) | M — Mindset & Motivation (25%) | Grado KSM |
| :--- | :--- | :--- | :--- | :--- | :---: |
| **[IETF RFC 8259 — The JSON Data Interchange Format](https://datatracker.ietf.org/doc/html/rfc8259)** | Primaria | Standard normativo internazionale del formato JSON e codifica UTF-8. | Chiarisce tipi ammessi e sintassi rigorosa dei payload. | Standard aperto IETF, privo di interessi commerciali. | **Grado A** |
| **[PHP Manual — JSON Functions](https://www.php.net/manual/en/book.json.php)** | Primaria | Documentazione ufficiale di `json_encode`, `json_decode`, `JSON_THROW_ON_ERROR`. | Esempi chiari sui flag e sulla gestione degli errori di parsing. | Fonte primaria neutrale del PHP Group. | **Grado A** |
| **[MDN Web Docs — Using the Fetch API](https://developer.mozilla.org/en-US/docs/Web/API/Fetch_API/Using_Fetch)** | Primaria | Guida tecnica di riferimento per richieste `GET`/`POST`, header e controllo `response.ok`. | Snippet moderni `async/await` pronti per il browser. | Documentazione aperta della comunità Web. | **Grado A** |
| **[Manuale Tecnico di Informatica — Riferimenti 2026 (Sez. 4.6)](https://github.com/Amarte81/informatica-5-manuale-maturita-2026)** | Secondaria | Riepilogo mirato su JSON, XML, REST e `fetch()` per l'Esame di Stato. | Raccordo diretto con `codice/api_prodotti.php` e con il modulo TPSIT 5ª. | Triangolato con RFC 8259 e MDN. | **Grado B** |

---
*Autore: Prof. Marco R. Cristaldi · Realizzato con il supporto dell'intelligenza artificiale Google Gemini · PHP 8+: Guida e Lezioni per il Web Lato Server · Modulo M9*
