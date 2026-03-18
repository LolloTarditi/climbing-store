<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    private int $id = 0;
    private ?string $name = null;
    private ?string $description = null;
    private ?float $price = null;
    private ?int $qta = null;
    private ?string $img = null;
    private  $created_at = null;
    private $updated_at = null;

    public function __construct($id = 0, $name = null, $description = null, $price = null, $qta = null, $img = null, $created_at = null, $updated_at = null)
    {
        $this->id = $id;
        $this->name = $name;
        $this->description = $description;
        $this->price = $price;
        $this->qta = $qta;
        $this->img = $img;
        $this->created_at = $created_at;
        $this->updated_at = $updated_at;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }
    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): void
    {
        $this->name = $name;
    }
    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): void
    {
        $this->description = $description;
    }
    public function getPrice(): ?float
    {
        return $this->price;
    }

    public function setPrice(?float $price): void
    {
        $this->price = $price;
    }
    public function getQta(): ?int
    {
        return $this->qta;
    }

    public function setQta(?int $qta): void
    {
        $this->qta = $qta;
    }
    public function getImg(): ?string
    {
        return $this->img;
    }

    public function setImg(?string $img): void
    {
        $this->img = $img;
    }
    public function getCreatedAt()
    {
        return $this->created_at;
    }

    public function setCreatedAt($created_at): void
    {
        $this->created_at = $created_at;
    }
    public function getUpdatedAt()
    {
        return $this->updated_at;
    }

    public function setUpdatedAt( $updated_at): void
    {
        $this->updated_at = $updated_at;
    }


}
