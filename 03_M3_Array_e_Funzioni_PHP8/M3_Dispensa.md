# M3 — Array Numerici, Associativi e Funzioni Moderne PHP 8

> **Autore:** Prof. Marco R. Cristaldi · **Realizzato con:** Intelligenza Artificiale Google Gemini  
> **Ruolo nel corso:** SPINA DORSALE · **Unità / Incontro:** Unità 3 · Strutture Dati e Modularità · **Durata:** 60 minuti  
> **Prerequisiti:** M2  
> **Strumenti:** PC con XAMPP o `php -S`, VS Code, LIM  
> **Versione:** v1 — Dispensa Easy-to-Read con esempi graduati e Tabella Fonti KSM

---

## 1. Perché questo argomento serve

Un negozio reale gestisce decine di prodotti, righe di carrello e record restituiti dal database: le singole variabili non bastano.  
In PHP gli **array** sono mappe ordinate versatili che rappresentano sia liste numeriche sia record associativi (`chiave => valore`), esattamente nel formato restituito poi da **PDO** e **JSON**.  
Le **funzioni tipizzate di PHP 8** dividono il codice in blocchi riutilizzabili, testabili e protetti da errori di tipo.

Questa dispensa usa criteri **Easy-to-Read**: frasi brevi, forma attiva, parole chiave in grassetto e codice commentato. Per la stampa usa il font **Lexend** (12–13 pt), allineamento a sinistra e interlinea 1,5.

---

## 2. Confronto pratico: PRIMA e DOPO

### PRIMA — Variabili separate e codice ripetuto senza tipi
```php
$prod1_nome = "Mouse"; $prod1_prezzo = 24.90;
$prod2_nome = "Tastiera"; $prod2_prezzo = 69.50;
function somma($a, $b) { return $a + $b; } // Nessun tipo dichiarato
```
- Aggiungere 50 prodotti diventa ingestibile e impossibile da scorrere con un ciclo.
- Una funzione senza tipi accetta per errore stringhe o `null`, creando bug silenziosi.

### DOPO — Array multidimensionali, `foreach` e funzioni tipizzate PHP 8
```php
<?php
declare(strict_types=1);

$catalogo = [
    ['id' => 1, 'nome' => 'Mouse wireless', 'prezzo' => 24.90, 'giacenza' => 18],
    ['id' => 2, 'nome' => 'Tastiera compatta', 'prezzo' => 69.50, 'giacenza' => 9],
];

function calcolaValoreMagazzino(array $prodotti, float $iva = 0.0): float
{
    $totale = 0.0;
    foreach ($prodotti as $p) {
        $totale += $p['prezzo'] * $p['giacenza'];
    }
    return round($totale * (1 + $iva), 2);
}

echo calcolaValoreMagazzino($catalogo, iva: 0.22); // Named argument PHP 8
```
- Il catalogo cresce dinamicamente e si elabora con un solo ciclo `foreach`.
- I tipi su parametri e ritorno segnalano subito ogni errore prima della produzione.

---

## 3. Concetti chiave e metodo operativo

### 3.1 I tre usi principali degli array in PHP

| Tipo di array | Esempio PHP 8 | Uso tipico nel progetto |
| :--- | :--- | :--- |
| **Numerico (lista)** | `$categorie = ['Periferiche', 'Archiviazione'];` | Elenco ordinato con indici `0, 1, 2...`. Aggiungi in coda con `$categorie[] = 'Reti';`. |
| **Associativo (mappa)** | `$cliente = ['nome' => 'Anna', 'citta' => 'Palermo'];` | Rappresenta 1 riga di tabella o 1 form (`$_POST`, `$_SESSION`). |
| **Multidimensionale** | `$righe = [ ['nome' => 'Mouse', 'qta' => 2], ... ];` | Rappresenta un intero carrello o il risultato di `$stmt->fetchAll()`. |

### 3.2 Scorrere e trasformare array senza reinventare la ruota
- **`foreach ($lista as $valore)`** oppure **`foreach ($mappa as $chiave => $valore)`**: il ciclo ideale per ogni array.
- **Funzioni di libreria essenziali:**
  - `count($arr)` — numero di elementi.
  - `in_array($x, $arr, true)` — cerca `$x` con confronto stretto (`true` obbligatorio!).
  - `array_key_exists('email', $cliente)` — verifica se una chiave esiste.
  - `array_filter($catalogo, fn($p) => $p['giacenza'] > 0)` — filtra con **arrow function** (`fn`).
  - `array_map(fn($p) => $p['nome'], $catalogo)` — estrae o trasforma ogni elemento.
  - `explode(',', $csv)` e `implode(', ', $lista)` — converte tra stringa e array.
  - `usort($catalogo, fn($a, $b) => $a['prezzo'] <=> $b['prezzo'])` — ordina per prezzo con `<=>`.

### 3.3 Funzioni moderne PHP 8 e inclusione modulare
- **Tipi sui parametri e ritorno:** `function applicaSconto(float $prezzo, float $perc = 0.0): float`.
- **Union types (`int|float`) e nullable (`?string`):** accettano più tipi o `null` in modo esplicito.
- **Named arguments (PHP 8):** `applicaSconto(prezzo: 84.0, perc: 10.0)` migliora la leggibilità.
- **Inclusione di librerie:** usa `require_once __DIR__ . '/config/db.php';` per i file essenziali (blocca lo script se manca) e `include` solo per frammenti HTML opzionali.

### 📊 Perché questo metodo funziona (Evidenze e riferimenti)
- **Struttura dati unificata:** in PHP tutti gli array sono implementati internamente come **hash table ordinate** con accesso medio $O(1)$ per chiave, come documentato in [PHP Manual — Arrays](https://www.php.net/manual/en/language.types.array.php).
- **Contratti espliciti contro i bug:** l'uso di `declare(strict_types=1)` insieme a type declarations e union types (PHP 8.0+) intercetta errori di tipo al confine della funzione, come descritto in [PHP Manual — Type declarations](https://www.php.net/manual/en/language.types.declarations.php).

---

## 4. Esempi ed esercizi graduati per difficoltà

> Questi esempi alimentano anche il **generatore interattivo nelle slide LIM** (`M3_LIM.html`).

### Livello Base
- **Traccia:** crea un array associativo `$prodotto` con chiavi `nome`, `prezzo`, `giacenza` e scrivi un ciclo `foreach` che stampi ogni coppia `chiave: valore`.
- **Indizio:** usa `foreach ($prodotto as $chiave => $valore)`.
- **Soluzione passo-passo:**
  1. `$prodotto = ['nome' => 'SSD NVMe 1 TB', 'prezzo' => 84.00, 'giacenza' => 12];`
  2. `foreach ($prodotto as $k => $v) { echo "$k: $v<br>"; }`
  3. L'output mostra le tre coppie nell'ordine di inserimento.

### Livello Intermedio
- **Traccia:** dato un array `$carrello` di prodotti (`['nome' => ..., 'prezzo' => ..., 'qta' => ...]`), scrivi una funzione tipizzata `calcolaTotaleCarrello(array $righe): float` che restituisca il totale arrotondato a 2 decimali.
- **Indizio:** inizializza `$totale = 0.0;`, somma `$riga['prezzo'] * $riga['qta']` in un `foreach` e usa `round($totale, 2)`.
- **Soluzione passo-passo:**
  1. Definisci `function calcolaTotaleCarrello(array $righe): float`.
  2. Somma ogni riga nel `foreach ($righe as $r) { $totale += $r['prezzo'] * $r['qta']; }`.
  3. Restituisci `round($totale, 2)`. Con `[24.90 × 2, 16.90 × 1]` restituisce `66.7`.

### Livello Avanzato
- **Traccia:** filtra un catalogo multidimensionale tenendo solo i prodotti con `giacenza > 0` e `prezzo <= 50.0`, poi ordinali dal meno caro al più caro usando `array_filter`, `usort` e arrow function `fn`.
- **Indizio:** `array_filter` filtra gli elementi; `usort` usa l'operatore spaceship `$a['prezzo'] <=> $b['prezzo']`.
- **Soluzione passo-passo:**
  1. `$filtrati = array_filter($catalogo, fn(array $p): bool => $p['giacenza'] > 0 && $p['prezzo'] <= 50.0);`
  2. `usort($filtrati, fn(array $a, array $b): int => $a['prezzo'] <=> $b['prezzo']);`
  3. Verifica: `usort` reindicizza l'array filtrato da `0`, pronto per `json_encode()` o per una tabella HTML.

---

## 5. Laboratorio d'aula a 3 livelli (25 minuti)

| Livello | Attività operativa in classe o laboratorio |
| :--- | :--- |
| **Base** | Crea `catalogo_array.php` con 5 prodotti del progetto *Catalogo & Ordini* in un array multidimensionale e stampali in una tabella HTML usando `foreach`. |
| **Intermedio** | Sposta le funzioni `calcolaSubtotale()` e `formattaEuro()` in un file separato `funzioni.php`, includilo con `require_once` e usalo nella pagina del catalogo. |
| **Avanzato** | Aggiungi una funzione `filtraCatalogo(array $prodotti, ?float $prezzoMax = null, bool $soloDisponibili = true): array` con named arguments e testala con `php -f` da terminale su 3 casi diversi. |

---

## 6. Checklist di verifica finale (M3)

- [ ] Distinguo array numerici, associativi e multidimensionali e li scorro con `foreach`.
- [ ] So usare `count`, `in_array(..., true)`, `array_filter`, `array_map` e `usort`.
- [ ] Scrivo funzioni PHP 8 con tipi espliciti su parametri e valore di ritorno.
- [ ] Uso `require_once` per separare le funzioni condivise dalle pagine HTML.

---

## 7. Valutazione delle Fonti secondo il Criterio KSM

> Tabella unica delle fonti. **Categoria:** `Primaria` (standard e documentazione ufficiale, almeno 1 obbligatoria) oppure `Secondaria` (manuali e corsi universitari). Pesi KSM: **K 35% · S 40% · M 25%**. Il **Grado D** è sempre escluso.

| Fonte / Riferimento | Categoria | K — Knowledge (35%) | S — Skills & Methodology (40%) | M — Mindset & Motivation (25%) | Grado KSM |
| :--- | :--- | :--- | :--- | :--- | :---: |
| **[PHP Manual — Arrays & Array Functions](https://www.php.net/manual/en/ref.array.php)** | Primaria | Specifica completa di `array_filter`, `array_map`, `usort`, `in_array`. | Esempi ufficiali chiari su confronto stretto e chiavi. | Documentazione neutrale e sempre aggiornata. | **Grado A** |
| **[PHP Manual — Functions & Arrow Functions](https://www.php.net/manual/en/functions.arrow.php)** | Primaria | Definizione ufficiale di type hints, named arguments e `fn()`. | Mostra scoping delle variabili e sintassi PHP 8+. | Standard primario del PHP Group. | **Grado A** |
| **[Manuale Tecnico di Informatica — Riferimenti 2026 (Sez. 4.1–4.2)](https://github.com/Amarte81/informatica-5-manuale-maturita-2026)** | Secondaria | Riepiloga array associativi, `foreach` e funzioni utili d'esame. | Allinea i nomi delle funzioni agli esercizi della Seconda Prova. | Triangolato con `php.net`. | **Grado B** |
| **[PHP: The Right Way — Functional & Code Style](https://phptherightway.com/)** | Secondaria | Buone pratiche su modularità, `require_once` e tipizzazione. | Guida pratica alla scrittura di codice pulito e leggibile. | Risorsa comunitaria aperta senza bias commerciali. | **Grado B** |

---
*Autore: Prof. Marco R. Cristaldi · Realizzato con il supporto dell'intelligenza artificiale Google Gemini · PHP 8+: Guida e Lezioni per il Web Lato Server · Modulo M3*
