<?php

namespace App\Models;

use Framework\Core\Model;

class Workshop extends Model
{
    // Názov tabuľky v databáze
    protected static string $table = 'workshops';

    protected ?int $id = null;
    protected ?string $nazov = null;
    protected ?float $cena = null;
    protected ?string $adresa = null;

    // --- GETTERY ---
    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNazov(): ?string
    {
        return $this->nazov;
    }

    public function getCena(): ?float
    {
        return $this->cena;
    }

    public function getAdresa(): ?string
    {
        return $this->adresa;
    }

    // --- SETTERY ---
    public function setNazov(?string $nazov): void
    {
        $this->nazov = $nazov;
    }

    public function setCena(?float $cena): void
    {
        $this->cena = $cena;
    }

    public function setAdresa(?string $adresa): void
    {
        $this->adresa = $adresa;
    }
}