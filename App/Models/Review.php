<?php

namespace App\Models;
use Framework\Core\Model;

class Review extends Model
{
    protected ?int $id = null;
    protected ?int $produkt_id = null;
    protected ?string $autor = null;
    protected ?int $hodnotenie = null;
    protected ?string $komentar = null;
    protected ?string $datum = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getProduktId(): ?int
    {
        return $this->produkt_id;
    }

    public function getAutor(): ?string
    {
        return $this->autor;
    }

    public function getHodnotenie(): ?int
    {
        return $this->hodnotenie;
    }

    public function getKomentar(): ?string
    {
        return $this->komentar;
    }

    public function getDatum(): ?string
    {
        return $this->datum;
    }

    public function setAutor(?string $autor): void
    {
        $this->autor = $autor;
    }

    public function setId(?int $id): void
    {
        $this->id = $id;
    }

    public function setProduktId(?int $produkt_id): void
    {
        $this->produkt_id = $produkt_id;
    }

    public function setHodnotenie(?int $hodnotenie): void
    {
        $this->hodnotenie = $hodnotenie;
    }

    public function setKomentar(?string $komentar): void
    {
        $this->komentar = $komentar;
    }

    public function setDatum(?string $datum): void
    {
        $this->datum = $datum;
    }


}