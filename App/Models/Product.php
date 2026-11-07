<?php
namespace App\Models;

use Framework\Core\Model;

/**
 * Class Product
 * Represents an e-shop product.
 */
class Product extends Model
{
    /**
     * Properties that can be set from a request. Primary key (id) is excluded.
     */
    protected static ?array $fillable = ['nazov', 'popis', 'cena', 'mnozstvo', 'cesta_k_obrazku'];

    protected ?int $id = null;
    protected string $nazov = '';
    protected ?string $popis = null;
    protected float $cena = 0.0;
    protected int $mnozstvo = 0;
    protected string $cesta_k_obrazku = '';

    // --- GETTERY (na získanie hodnôt) ---

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNazov(): string
    {
        return $this->nazov;
    }

    public function getPopis(): ?string
    {
        return $this->popis;
    }

    public function getCena(): float
    {
        return $this->cena;
    }

    public function getMnozstvo(): int
    {
        return $this->mnozstvo;
    }

    public function getCestaKObrazku(): string
    {
        return $this->cesta_k_obrazku;
    }

    // --- SETTERY (na nastavenie hodnôt) ---

    public function setNazov(string $nazov): void
    {
        $this->nazov = $nazov;
    }

    public function setPopis(?string $popis): void
    {
        $this->popis = $popis;
    }

    public function setCena(float $cena): void
    {
        $this->cena = $cena;
    }

    public function setMnozstvo(int $mnozstvo): void
    {
        $this->mnozstvo = $mnozstvo;
    }

    public function setCestaKObrazku(string $cesta_k_obrazku): void
    {
        $this->cesta_k_obrazku = $cesta_k_obrazku;
    }
}