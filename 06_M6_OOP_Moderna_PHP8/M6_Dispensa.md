# M6 — Programmazione a Oggetti (OOP) in PHP 8

> **Autore:** Prof. Marco R. Cristaldi · **Realizzato con:** Intelligenza Artificiale Google Gemini  
> **Ruolo nel corso:** SPINA DORSALE · **Unità / Incontro:** Unità 6 · Classi e Architettura del Codice · **Durata:** 60 minuti  
> **Prerequisiti:** M3  
> **Strumenti:** PC con XAMPP o `php -S`, VS Code, LIM  
> **Versione:** v1 — Dispensa Easy-to-Read con esempi graduati e Tabella Fonti KSM

---

## 1. Perché questo argomento serve

Quando un progetto cresce, tenere dati e regole sparsi in decine di array associativi diventa fragile: basta scrivere `'prezo'` invece di `'prezzo'` per introdurre un errore silenzioso.  
La **Programmazione Orientata agli Oggetti (OOP)** unisce **dati (proprietà)** e **comportamento (metodi)** dentro classi chiare e protette.  
In questo modulo impari a scrivere classi moderne in **PHP 8+** (*Constructor Property Promotion*, incapsulamento, ereditarietà, polimorfismo e interfacce), modellando `Prodotto`, `ProdottoDigitale`, `Cliente` e `ClienteVip` in `codice/models/`.

Questa dispensa usa criteri **Easy-to-Read**: frasi brevi, forma attiva, parole chiave in grassetto e codice commentato. Per la stampa usa il font **Lexend** (12–13 pt), allineamento a sinistra e interlinea 1,5.

---

## 2. Confronto pratico: PRIMA e DOPO

### PRIMA — Proprietà pubbliche senza controlli (stile PHP 5/7 verboso)
```php
class Prodotto {
    public $nome;
    public $prezzo;
}
$p = new Prodotto();
$p->prezzo = -50; // Nessun controllo! Prezzo negativo accettato in silenzio.
```
- Le proprietà `public` permettono di inserire valori impossibili (prezzi o giacenze negative).
- Dichiarare ogni proprietà 3 volte (attributo, parametro costruttore, `$this->...`) allunga il codice.

### DOPO — Incapsulamento e Constructor Property Promotion (PHP 8+)
```php
<?php
declare(strict_types=1);

class Prodotto
{
    public function __construct(
        private int $idProdotto,
        private string $nomeProdotto,
        private float $prezzoUnitario,
        private int $giacenza
    ) {
        if ($prezzoUnitario < 0 || $giacenza < 0) {
            throw new InvalidArgumentException('Prezzo e giacenza devono essere >= 0.');
        }
    }

    public function getNome(): string { return $this->nomeProdotto; }
    public function isDisponibile(int $qta = 1): bool { return $qta > 0 && $this->giacenza >= $qta; }
}
```
- Il costruttore PHP 8 dichiara e assegna le proprietà `private` in un solo passaggio.
- L'invariante di dominio (`prezzo >= 0`) è garantita fin dalla creazione dell'oggetto.

---

## 3. Concetti chiave e metodo operativo

### 3.1 I quattro pilastri OOP applicati a *Catalogo & Ordini*

| Pilastro OOP | Che cosa garantisce | Esempio in `codice/models/` |
| :--- | :--- | :--- |
| **Incapsulamento** | Nasconde lo stato interno (`private`/`protected`) ed espone metodi controllati (`public`). | `Prodotto` valida `$prezzoUnitario >= 0` nel costruttore. |
| **Ereditarietà (`extends`)** | Una sottoclasse riutilizza e specializza una classe padre (`parent::__construct`). | `ClienteVip extends Cliente`; `ProdottoDigitale extends Prodotto`. |
| **Polimorfismo** | Oggetti diversi rispondono allo stesso metodo con regole proprie. | `Cliente::getScontoPercento()` torna `0.0`, `ClienteVip` torna `10.0`. |
| **Astrazione (`interface`)** | Definisce un contratto di metodi che più classi si impegnano a rispettare. | `interface EsportabileArray { public function toArray(): array; }` |

### 3.2 Visibilità, `$this`, `parent::` e classi `readonly`
- **`private`:** accessibile solo dentro la stessa classe.
- **`protected`:** accessibile nella classe e nelle sue sottoclassi (es. `ClienteVip`).
- **`public`:** accessibile ovunque (interfaccia esterna dell'oggetto).
- **`$this->metodo()`:** richiama proprietà o metodi sull'istanza corrente.
- **Eccezioni (`try / catch`):** quando un dato viola le regole di dominio, lancia `InvalidArgumentException` invece di restituire `false` o stampare `echo`.

```php
class Cliente
{
    public function __construct(
        protected string $nome,
        protected string $cognome
    ) {}

    public function getScontoPercento(): float { return 0.0; }
}

class ClienteVip extends Cliente
{
    public function __construct(
        string $nome,
        string $cognome,
        private float $sconto = 10.0
    ) {
        parent::__construct($nome, $cognome);
    }

    public function getScontoPercento(): float { return $this->sconto; }
}
```

### 📊 Perché questo metodo funziona (Evidenze e riferimenti)
- **Riduzione del codice ripetitivo:** la *Constructor Property Promotion* introdotta in [PHP Manual — Constructor Promotion (PHP 8.0+)](https://www.php.net/manual/en/language.oop5.decon.php#language.oop5.decon.constructor.promotion) riduce del **40–60%** le righe boilerplate delle classi di dominio mantenendo la tipizzazione forte.
- **Manutenibilità modulare:** separare i modelli di dominio (entità + regole) dalla presentazione HTML segue i principi orientati agli oggetti documentati in [PHP Manual — Classes and Objects](https://www.php.net/manual/en/language.oop5.php) e nel *Manuale Maturità 2026*.

---

## 4. Esempi ed esercizi graduati per difficoltà

> Questi esempi alimentano anche il **generatore interattivo nelle slide LIM** (`M6_LIM.html`).

### Livello Base
- **Traccia:** crea una classe `Categoria` con proprietà `private int $id` e `private string $nome` usando la promozione del costruttore PHP 8, e un metodo `getEtichetta(): string` che restituisca `"[#1] Periferiche"`.
- **Indizio:** metti `private` direttamente davanti ai parametri di `__construct(...)`.
- **Soluzione passo-passo:**
  1. `class Categoria { public function __construct(private int $id, private string $nome) {} ... }`
  2. `public function getEtichetta(): string { return "[#{$this->id}] {$this->nome}"; }`
  3. Istanzia con `$cat = new Categoria(1, 'Periferiche'); echo $cat->getEtichetta();`.

### Livello Intermedio
- **Traccia:** aggiungi alla classe `Prodotto` il metodo `calcolaSubtotale(int $qta, float $scontoPerc = 0.0): float` che moltiplica prezzo per quantità, applica lo sconto e arrotonda a 2 decimali.
- **Indizio:** usa `$lordo = $this->prezzoUnitario * $qta;` e `round($lordo * (1 - $scontoPerc / 100), 2)`.
- **Soluzione passo-passo:**
  1. Controlla `if ($qta <= 0) { throw new InvalidArgumentException('Quantità non valida'); }`.
  2. Calcola `$lordo = $this->prezzoUnitario * $qta;` e applica lo sconto percentuale.
  3. Con prezzo `24.90`, `qta = 2`, `sconto = 10%`: `49.80 × 0.90 = 44.82`.

### Livello Avanzato
- **Traccia:** scrivi una funzione polimorfica `calcolaTotaleCliente(Cliente $c, Prodotto $p, int $qta): float` che funziona sia con `Cliente` sia con `ClienteVip` senza usare `if ($c instanceof ClienteVip)`.
- **Indizio:** richiama `$c->getScontoPercento()` e passalo a `$p->calcolaSubtotale($qta, ...)`.
- **Soluzione passo-passo:**
  1. `function calcolaTotaleCliente(Cliente $c, Prodotto $p, int $qta): float { return $p->calcolaSubtotale($qta, $c->getScontoPercento()); }`
  2. Se passi un `Cliente`, `getScontoPercento()` restituisce `0.0`.
  3. Se passi un `ClienteVip`, PHP invoca automaticamente il metodo sovrascritto (*override*) che restituisce `10.0` (o lo sconto personalizzato).

---

## 5. Laboratorio d'aula a 3 livelli (25 minuti)

| Livello | Attività operativa in classe o laboratorio |
| :--- | :--- |
| **Base** | Apri `codice/models/Prodotto.php` e `codice/models/Cliente.php`, esegui un piccolo script CLI `test_m6.php` che crea 2 prodotti e stampa `prezzoFormattato()`. |
| **Intermedio** | Crea una classe `RigaOrdine` (con `Prodotto $prodotto` e `int $quantita`) e un metodo `getSubtotale(): float`, rifiutando con eccezione una quantità superiore alla giacenza. |
| **Avanzato** | Implementa l'interfaccia `EsportabileArray` su `Cliente` e `RigaOrdine`, raccogli 3 oggetti misti in un array `EsportabileArray[]` e convertili in JSON con `array_map(fn($o) => $o->toArray(), $lista)`. |

---

## 6. Checklist di verifica finale (M6)

- [ ] Uso la *Constructor Property Promotion* di PHP 8 con proprietà `private` o `protected`.
- [ ] Applico l'incapsulamento per proteggere le invarianti di dominio con eccezioni.
- [ ] So creare sottoclassi con `extends`, `parent::__construct()` e override polimorfico.
- [ ] So definire e implementare una `interface` per uniformare il comportamento di classi diverse.

---

## 7. Valutazione delle Fonti secondo il Criterio KSM

> Tabella unica delle fonti. **Categoria:** `Primaria` (standard e documentazione ufficiale, almeno 1 obbligatoria) oppure `Secondaria` (manuali e corsi universitari). Pesi KSM: **K 35% · S 40% · M 25%**. Il **Grado D** è sempre escluso.

| Fonte / Riferimento | Categoria | K — Knowledge (35%) | S — Skills & Methodology (40%) | M — Mindset & Motivation (25%) | Grado KSM |
| :--- | :--- | :--- | :--- | :--- | :---: |
| **[PHP Manual — Classes and Objects (OOP PHP 8)](https://www.php.net/manual/en/language.oop5.php)** | Primaria | Specifica ufficiale di classi, visibilità, costruttori promossi, ereditarietà e interfacce. | Esempi ufficiali diretti per ogni costrutto OOP. | Documentazione neutrale e mantenuta dal PHP Group. | **Grado A** |
| **[PHP Manual — Exceptions](https://www.php.net/manual/en/language.exceptions.php)** | Primaria | Chiarisce gerarchia `Throwable`, `InvalidArgumentException` e blocchi `try/catch`. | Guida pratica alla gestione sicura degli errori di dominio. | Standard ufficiale del linguaggio. | **Grado A** |
| **[Manuale Tecnico di Informatica — Riferimenti 2026 (Sez. 4.2)](https://github.com/Amarte81/informatica-5-manuale-maturita-2026)** | Secondaria | Modello OOP `Cliente` / `ClienteVip` pronto per la Seconda Prova. | Coerenza totale con i file in `codice/models/`. | Triangolato con `php.net`. | **Grado B** |
| **[PHP: The Right Way — Programming Paradigms (OOP)](https://phptherightway.com/#object-oriented-programming)** | Secondaria | Sintesi delle migliori pratiche OOP in PHP moderno. | Orienta verso classi coese e interfacce pulite. | Risorsa comunitaria no-profit riconosciuta. | **Grado B** |

---
*Autore: Prof. Marco R. Cristaldi · Realizzato con il supporto dell'intelligenza artificiale Google Gemini · PHP 8+: Guida e Lezioni per il Web Lato Server · Modulo M6*
