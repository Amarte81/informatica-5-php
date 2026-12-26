<?php
declare(strict_types=1);

/**
 * Entità Cliente e ClienteVip — coerenti con il Manuale Maturità 2026 (Sez. 4.2).
 */
class Cliente
{
    public function __construct(
        protected int $idCliente,
        protected string $nome,
        protected string $cognome,
        protected string $email,
        protected string $citta,
        protected string $ruolo = 'cliente'
    ) {
    }

    public function getId(): int
    {
        return $this->idCliente;
    }

    public function getNomeCompleto(): string
    {
        return $this->nome . ' ' . $this->cognome;
    }

    public function getCitta(): string
    {
        return $this->citta;
    }

    public function isAdmin(): bool
    {
        return $this->ruolo === 'admin';
    }

    public function getScontoPercento(): float
    {
        return 0.0;
    }
}

class ClienteVip extends Cliente
{
    public function __construct(
        int $idCliente,
        string $nome,
        string $cognome,
        string $email,
        string $citta,
        private float $scontoFidelizzazione = 10.0
    ) {
        parent::__construct($idCliente, $nome, $cognome, $email, $citta, 'cliente');
    }

    public function getScontoPercento(): float
    {
        return $this->scontoFidelizzazione;
    }
}
