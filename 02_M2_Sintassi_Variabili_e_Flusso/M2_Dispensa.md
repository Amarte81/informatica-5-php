# M2 — Variabili, Tipi, Operatori, Stringhe e Controllo di Flusso

> **Autore:** Prof. Marco R. Cristaldi · **Realizzato con:** Intelligenza Artificiale Google Gemini  
> **Ruolo nel corso:** SPINA DORSALE · **Unità / Incontro:** Unità 2 · Basi del Linguaggio · **Durata:** 60 minuti  
> **Prerequisiti:** M1  
> **Strumenti:** PC con XAMPP o `php -S`, VS Code, LIM  
> **Versione:** v1 — Dispensa Easy-to-Read con esempi graduati e Tabella Fonti KSM

---

## 1. Perché questo argomento serve

Ogni pagina dinamica calcola prezzi, applica sconti, controlla disponibilità e formatta messaggi di testo.  
In questo modulo impari a dichiarare **variabili**, distinguere i **tipi di dato**, usare gli **operatori moderni di PHP 8** (`===`, `??`, `<=>`, `match`) e governare il flusso del programma con condizioni e cicli.  
Approfondisci le trappole tipiche del vecchio PHP (come il confronto debole `==`) per scrivere codice affidabile nel progetto **Catalogo & Ordini**.

Questa dispensa usa criteri **Easy-to-Read**: frasi brevi, forma attiva, parole chiave in grassetto e codice commentato. Per la stampa usa il font **Lexend** (12–13 pt), allineamento a sinistra e interlinea 1,5.

---

## 2. Confronto pratico: PRIMA e DOPO

### PRIMA — Confronto debole `==` e controlli verbosi (stile datato)
```php
$codice = "0";
if ($codice == false) {
    echo "Codice mancante!"; // Scatta per errore: "0" == false è vero!
}
$citta = isset($_GET['citta']) ? $_GET['citta'] : 'Catania';
```
- L'operatore `==` converte i tipi in silenzio (*type juggling*) e produce bug difficili da scovare.
- L'operatore ternario con `isset()` allunga il codice inutilmente.

### DOPO — Confronto stretto `===`, operatore `??` ed espressione `match` (PHP 8+)
```php
$codice = "0";
if ($codice === false) {
    echo "Codice mancante!"; // Falso: stringa !== booleano
}
$citta = $_GET['citta'] ?? 'Catania'; // Null coalescing: breve e leggibile

$sconto = match ($citta) {
    'Catania', 'Palermo' => 5,
    'Milano' => 0,
    default => 2,
};
```
- `===` e `!==` confrontano **valore e tipo** insieme.
- `??` assegna un valore predefinito quando una variabile manca o vale `null`.
- `match` (PHP 8+) usa sempre `===`, restituisce un valore e non richiede `break`.

---

## 3. Concetti chiave e metodo operativo

### 3.1 Variabili, costanti e tipi scalari
Ogni variabile inizia con `$` ed è *case-sensitive* (`$prezzo` è diversa da `$Prezzo`).

| Tipo / Concetto | Esempio PHP 8 | Regola pratica |
| :--- | :--- | :--- |
| **Intero (`int`)** | `$giacenza = 18;` | Numeri interi; `intdiv(7, 2)` restituisce `3`. |
| **Decimale (`float`)** | `$prezzo = 24.90;` | Usa il punto decimale; formatta con `number_format($prezzo, 2, ',', '.')`. |
| **Testo (`string`)** | `"Totale: $prezzo €"` o `'ID: ' . $id` | Doppie virgolette interpolano variabili; il punto `.` concatena. |
| **Booleano (`bool`)** | `$disponibile = true;` | Valori `true` o `false`. |
| **Costante (`const`)** | `const IVA = 0.22;` | Valore fisso senza `$`, scritto in MAIUSCOLO. |

### 3.2 Output con `echo` e differenza tra `"` e `'`
Per inviare testo o codice HTML alla pagina si usa il costrutto **`echo`** (non è una funzione obbligatoria con parentesi: si scrive direttamente `echo ...;`).

```php
$nome = "Mouse";
$prezzo = 24.90;

echo "Prodotto: $nome ($prezzo €)\n";               // Stampa: Prodotto: Mouse (24.9 €) + a capo
echo 'Prodotto: $nome ($prezzo €)\n';               // Stampa: Prodotto: $nome ($prezzo €)\n
echo 'Prodotto: ' . $nome . ' (' . $prezzo . ' €)'; // Stampa: Prodotto: Mouse (24.9 €)
```

- **Apici doppi (`"..."`):** eseguono l'**interpolazione** delle variabili (sostituiscono `$nome` con il suo valore) e interpretano i caratteri speciali (*escape*) come `\n` (a capo) o `\t` (tabulazione).
- **Apici singoli (`'...'`):** trattano il contenuto in modo **letterale**, senza valutare variabili né `\n`. Per inserire una variabile bisogna concatenare con il punto `.`.

**Funzioni principali sulle stringhe (PHP 8):**

| Funzione | Cosa fa | Esempio e risultato |
| :--- | :--- | :--- |
| **`str_contains($testo, $cerca)`** | Verifica se una stringa contiene una sottostringa (*case-sensitive*) e restituisce `true` o `false`. | `str_contains('Disco SSD 1TB', 'SSD')` → `true` |
| **`str_starts_with($testo, $prefisso)`** | Controlla se la stringa inizia con un prefisso esatto (`true` / `false`). | `str_starts_with('PRD-104', 'PRD-')` → `true` |
| **`str_ends_with($testo, $suffisso)`** | Controlla se la stringa termina con un suffisso esatto (`true` / `false`). | `str_ends_with('foto.png', '.png')` → `true` |
| **`trim($testo)`** | Rimuove spazi bianchi, tabulazioni e a-capo superflui all'inizio e alla fine della stringa. | `trim('  Mouse  ')` → `'Mouse'` |
| **`strlen($testo)`** | Restituisce la lunghezza in byte della stringa. | `strlen('PHP8')` → `4` |

### 3.3 Operatori aritmetici, logici, booleani bit a bit e di confronto

Prima di scrivere una condizione `if`, occorre conoscere gli operatori con cui si eseguono calcoli, si combinano condizioni logiche, si applicano operazioni booleane sui singoli bit e si confrontano valori.

#### 1. Operatori aritmetici
| Operatore | Nome | Spiegazione | Esempio e risultato |
| :--- | :--- | :--- | :--- |
| **`+`** | Addizione | Somma due valori numerici | `10 + 5` → `15` |
| **`-`** | Sottrazione | Calcola la differenza tra due numeri | `10 - 5` → `5` |
| **`*`** | Moltiplicazione | Calcola il prodotto tra due numeri | `4 * 3` → `12` |
| **`/`** | Divisione | Divisione esatta (restituisce `float` se non divisibile) | `7 / 2` → `3.5` |
| **`%`** | Modulo (resto) | Restituisce il resto della divisione intera | `7 % 2` → `1` |
| **`**`** | Potenza | Eleva la base all'esponente | `2 ** 3` → `8` |
| **`intdiv($a, $b)`** | Divisione intera | Restituisce solo il quoziente intero | `intdiv(7, 2)` → `3` |

#### 2. Operatori logici
Operano su valori o espressioni di verità (`true` / `false`) per costruire condizioni composte (`&&` e `||` usano la valutazione a corto circuito e hanno precedenza più alta rispetto alle varianti `and` / `or`):

| Operatore | Nome | Spiegazione | Esempio e risultato |
| :--- | :--- | :--- | :--- |
| **`&&`** (`and`) | **AND logico** | Restituisce `true` solo se **entrambe** le condizioni sono vere | `true && false` → `false` |
| **`||`** (`or`) | **OR logico** | Restituisce `true` se **almeno una** condizione è vera | `true || false` → `true` |
| **`!`** | **NOT logico** | Inverte il valore di verità (`true` diventa `false` e viceversa) | `!true` → `false` |
| **`xor`** | **XOR logico (OR esclusivo)** | Restituisce `true` se **esattamente una** delle due condizioni è vera, ma non entrambe | `true xor false` → `true`; `true xor true` → `false` |

#### 3. Operatori booleani bit a bit (*bitwise*)
Applicano le porte dell'algebra booleana **singolo bit per singolo bit** sulla rappresentazione binaria dei numeri interi (esempio con `6 = 110₂` e `3 = 011₂`):

| Operatore | Nome | Spiegazione | Esempio e risultato |
| :--- | :--- | :--- | :--- |
| **`&`** | **AND bit a bit** | Imposta il bit a `1` solo se **entrambi** i bit corrispondenti valgono `1` | `6 & 3` (`110₂ & 011₂` = `010₂`) → `2` |
| **`\|`** | **OR bit a bit** | Imposta il bit a `1` se **almeno uno** dei due bit vale `1` | `6 \| 3` (`110₂ \| 011₂` = `111₂`) → `7` |
| **`^`** | **XOR bit a bit** | Imposta il bit a `1` se i due bit sono **diversi** tra loro | `6 ^ 3` (`110₂ ^ 011₂` = `101₂`) → `5` |
| **`~`** | **NOT bit a bit** | Inverte ogni singolo bit (complemento a 1; in complemento a 2 equivale a `-$x - 1`) | `~5` → `-6` |
| **`<<`** | **Shift a sinistra** | Sposta i bit verso sinistra di `n` posizioni (equivale a moltiplicare per $2^n$) | `3 << 1` (`011₂` → `110₂`) → `6` |
| **`>>`** | **Shift a destra** | Sposta i bit verso destra di `n` posizioni (equivale a dividere interamente per $2^n$) | `6 >> 1` (`110₂` → `011₂`) → `3` |

#### 4. Operatori di confronto (base per `if` e `while`)
Confrontano due valori e restituiscono un booleano (`true` o `false`), oppure `-1`/`0`/`1` con `<=>`:

| Operatore | Nome | Spiegazione | Esempio e risultato |
| :--- | :--- | :--- | :--- |
| **`===`** | Identico | Vero se **valore e tipo** sono uguali (sempre consigliato) | `"5" === 5` → `false` |
| **`!==`** | Non identico | Vero se **valore o tipo** sono diversi (sempre consigliato) | `"5" !== 5` → `true` |
| **`==`** | Uguale debole | Confronta convertendo automaticamente i tipi (*da evitare*) | `"5" == 5` → `true` |
| **`!=`** | Diverso debole | Negazione di `==` con conversione automatica (*da evitare*) | `"5" != 5` → `false` |
| **`<`** | Minore | Vero se il primo operando è strettamente minore del secondo | `3 < 5` → `true` |
| **`<=`** | Minore o uguale | Vero se il primo è minore oppure uguale al secondo | `5 <= 5` → `true` |
| **`>`** | Maggiore | Vero se il primo operando è strettamente maggiore del secondo | `10 > 5` → `true` |
| **`>=`** | Maggiore o uguale | Vero se il primo è maggiore oppure uguale al secondo | `120 >= 100` → `true` |
| **`<=>`** | *Spaceship* | Restituisce `-1` (`$a < $b`), `0` (`$a == $b`), `1` (`$a > $b`) | `10 <=> 20` → `-1` |
| **`??`** | *Null coalescing* | Restituisce il valore a sinistra se esiste e non è `null`, altrimenti il default a destra | `$_GET['citta'] ?? 'Catania'` |

### 3.4 Strutture di selezione e cicli
```php
<?php
declare(strict_types=1);

$totale = 120.50;
$speseSpedizione = ($totale >= 100.0) ? 0.0 : 6.90;

if ($totale >= 150.0) {
    $fascia = 'Premium';
} elseif ($totale >= 80.0) {
    $fascia = 'Standard';
} else {
    $fascia = 'Base';
}

// Ciclo for: contatore noto a priori (es. tabella sconti per quantità 1..5)
for ($qta = 1; $qta <= 5; $qta++) {
    $subtotale = $qta * 24.90;
    echo "Quantità $qta -> " . number_format($subtotale, 2, ',', '.') . " €\n";
}

// Ciclo while: condizione verificata prima di entrare
$scorte = 3;
while ($scorte > 0) {
    $scorte--;
}
```

### 📊 Perché questo metodo funziona (Evidenze e riferimenti)
- **Confronti più prevedibili in PHP 8:** in PHP 8.0 la semantica dei confronti stringa-numero è stata corretta (`0 == "catania"` ora è `false`, mentre in PHP 7 era `true`), eliminando una delle principali cause di errori logici documentate nella [Guida alla migrazione PHP 8.0 (php.net)](https://www.php.net/manual/en/migration80.incompatible.php).
- **Meno righe e zero fall-through:** l'espressione `match` introdotta in PHP 8.0 elimina i bug da `break` dimenticato tipici di `switch`, come specificato in [PHP Manual — Match expression](https://www.php.net/manual/en/control-structures.match.php).

---

## 4. Esempi ed esercizi graduati per difficoltà

> Questi esempi alimentano anche il **generatore interattivo nelle slide LIM** (`M2_LIM.html`).

### Livello Base
- **Traccia:** calcola il prezzo finale di un mouse che costa `24.90 €` con IVA al `22%` usando una costante `IVA` e formatta il risultato con 2 decimali e virgola italiana.
- **Indizio:** moltiplica `$prezzo * (1 + IVA)` e usa `number_format($finale, 2, ',', '.')`.
- **Soluzione passo-passo:**
  1. `const IVA = 0.22; $prezzo = 24.90;`
  2. `$finale = $prezzo * (1 + IVA);` → `30.378`
  3. `echo number_format($finale, 2, ',', '.') . ' €';` → stampa `30,38 €`.

### Livello Intermedio
- **Traccia:** dato `$stato = 'spedito'`, usa un'espressione `match` per restituire l'etichetta leggibile (`'in_attesa' => 'In lavorazione'`, `'confermato' => 'Ordine confermato'`, `'spedito' => 'Pacco spedito'`, `default => 'Stato sconosciuto'`).
- **Indizio:** `match ($stato)` restituisce direttamente il valore assegnabile a `$etichetta`.
- **Soluzione passo-passo:**
  1. Scrivi `$etichetta = match ($stato) { 'in_attesa' => 'In lavorazione', 'confermato' => 'Ordine confermato', 'spedito' => 'Pacco spedito', default => 'Stato sconosciuto' };`
  2. Con `$stato = 'spedito'`, `$etichetta` vale `'Pacco spedito'`.
  3. Se `$stato` è `0` (intero), il ramo `default` viene scelto perché `match` confronta con `===`.

### Livello Avanzato
- **Traccia:** analizza perché `if ("10" == 10)` è vero mentre `if ("10" === 10)` è falso, e scrivi un ciclo `for` che calcola lo sconto progressivo (`5%` ogni 2 unità acquistate, fino a un massimo del `20%`) per quantità da `1` a `10`.
- **Indizio:** usa `intdiv($qta, 2) * 5` e `min(20, ...)` per fissare il tetto massimo dello sconto.
- **Soluzione passo-passo:**
  1. `"10" == 10` converte la stringa in intero e risulta `true`; `"10" === 10` controlla anche il tipo (`string !== int`) e risulta `false`.
  2. Nel ciclo `for ($qta = 1; $qta <= 10; $qta++)`, calcola `$sconto = min(20, intdiv($qta, 2) * 5);`.
  3. Verifica i casi limite: con `$qta = 1` lo sconto è `0%`; con `$qta = 8` e `$qta = 10` lo sconto si ferma a `20%`.

---

## 5. Laboratorio d'aula a 3 livelli (25 minuti)

| Livello | Attività operativa in classe o laboratorio |
| :--- | :--- |
| **Base** | Crea `preventivo_m2.php` che calcola subtotale, IVA (22%) e totale di 3 prodotti usando variabili, costanti e `number_format()`. |
| **Intermedio** | Aggiungi il calcolo delle spese di spedizione tramite `match` sulla città (`Catania`, `Palermo`, `Altra`) e stampa una tabella HTML con un ciclo `for` per quantità da 1 a 5. |
| **Avanzato** | Aggiungi un filtro con `str_contains()` e `str_starts_with()` per verificare un codice sconto (es. `ITIS-2026`), gestendo con `??` eventuali valori mancanti e testando 3 casi limite. |

---

## 6. Checklist di verifica finale (M2)

- [ ] Uso `===` e `!==` al posto di `==` e `!=` nei confronti.
- [ ] So applicare l'operatore `??` per gestire valori mancanti o `null`.
- [ ] So scrivere selezioni con `if / elseif / else` e con l'espressione `match` di PHP 8.
- [ ] So iterare con `for` e `while` e formattare numeri e stringhe in italiano.

---

## 7. Valutazione delle Fonti secondo il Criterio KSM

> Tabella unica delle fonti. **Categoria:** `Primaria` (standard e documentazione ufficiale, almeno 1 obbligatoria) oppure `Secondaria` (manuali e corsi universitari). Pesi KSM: **K 35% · S 40% · M 25%**. Il **Grado D** è sempre escluso.

| Fonte / Riferimento | Categoria | K — Knowledge (35%) | S — Skills & Methodology (40%) | M — Mindset & Motivation (25%) | Grado KSM |
| :--- | :--- | :--- | :--- | :--- | :---: |
| **[PHP Manual — Types, Operators & Control Structures](https://www.php.net/manual/en/langref.php)** | Primaria | Riferimento normativo completo su tipi scalari, operatori e `match`. | Esempi ufficiali riproducibili direttamente via CLI o XAMPP. | Documentazione neutrale mantenuta dal PHP Group. | **Grado A** |
| **[PHP Manual — String Functions (PHP 8)](https://www.php.net/manual/en/ref.strings.php)** | Primaria | Specifica ufficiale di `str_contains`, `str_starts_with`, `number_format`. | Chiarisce parametri, valori di ritorno e casi limite. | Fonte primaria aperta e aggiornata. | **Grado A** |
| **[Manuale Tecnico di Informatica — Riferimenti 2026 (Sez. 4.1–4.2)](https://github.com/Amarte81/informatica-5-manuale-maturita-2026)** | Secondaria | Tabelle compatte di sintassi PHP 8+ pronte per la Seconda Prova. | Esempi allineati al dominio Clienti/Prodotti/Ordini. | Coerente e triangolato con `php.net`. | **Grado B** |
| **[PHP: The Right Way — Language Highlights](https://phptherightway.com/#language_highlights)** | Secondaria | Riassume le scelte di stile consigliate in PHP moderno. | Favorisce codice leggibile e difensivo fin dai primi esercizi. | Risorsa comunitaria no-profit consolidata. | **Grado B** |

---
*Autore: Prof. Marco R. Cristaldi · Realizzato con il supporto dell'intelligenza artificiale Google Gemini · PHP 8+: Guida e Lezioni per il Web Lato Server · Modulo M2*
