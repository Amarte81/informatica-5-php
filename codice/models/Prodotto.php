<?php
declare(strict_types=1);

/**
 * Interfaccia per entità serializzabili verso API JSON.
 */
interface EsportabileArray
{
    /** @return array<string, mixed> */
    public function toArray(): array;
}

/**
 * Entità di dominio Prodotto (PHP 8+ con Constructor Property Promotion).
 */
class Prodotto implements EsportabileArray
{
    public function __construct(
        private int $idProdotto,
        private string $nomeProdotto,
        private float $prezzoUnitario,
        private int $giacenza,
        private string $categoria = 'Generica'
    ) {
        if ($prezzoUnitario < 0) {
            throw new InvalidArgumentException('Il prezzo unitario non può essere negativo.');
        }
        if ($giacenza < 0) {
            throw new InvalidArgumentException('La giacenza non può essere negativa.');
        }
    }

    public function getId(): int
    {
        return $this->idProdotto;
    }

    public function getNome(): string
    {
        return $this->nomeProdotto;
    }

    public function getPrezzo(): float
    {
        return $this->prezzoUnitario;
    }

    public function getGiacenza(): int
    {
        return $this->giacenza;
    }

    public function getCategoria(): string
    {
        return $this->categoria;
    }

    public function isDisponibile(int $quantitaRichiesta = 1): bool
    {
        return $quantitaRichiesta > 0 && $this->giacenza >= $quantitaRichiesta;
    }

    public function prezzoFormattato(): string
    {
        return number_format($this->prezzoUnitario, 2, ',', '.') . ' €';
    }

    /**
     * Calcola il subtotale con sconto opzionale in percentuale (0..90).
     */
    public function calcolaSubtotale(int $quantita, float $scontoPercento = 0.0): float
    {
        if ($quantita <= 0) {
            throw new InvalidArgumentException('La quantità deve essere positiva.');
        }
        $sconto = max(0.0, min(90.0, $scontoPercento));
        $lordo = $this->prezzoUnitario * $quantita;
        return round($lordo * (1 - $sconto / 100), 2);
    }

    public function toArray(): array
    {
        return [
            'id_prodotto'     => $this->idProdotto,
            'nome_prodotto'   => $this->nomeProdotto,
            'prezzo_unitario' => $this->prezzoUnitario,
            'giacenza'        => $this->giacenza,
            'categoria'       => $this->categoria,
        ];
    }
}

/**
 * Sottoclasse di esempio per ereditarietà e polimorfismo (M6).
 */
class ProdottoDigitale extends Prodotto
{
    public function __construct(
        int $idProdotto,
        string $nomeProdotto,
        float $prezzoUnitario,
        private string $urlDownload,
        string $categoria = 'Licenze Digitali'
    ) {
        parent::__construct($idProdotto, $nomeProdotto, $prezzoUnitario, 9999, $categoria);
    }

    public function getUrlDownload(): string
    {
        return $this->urlDownload;
    }

    public function isDisponibile(int $quantitaRichiesta = 1): bool
    {
        return $quantitaRichiesta > 0; // Un prodotto digitale ha copia sempre disponibile
    }
}
