<?php

namespace App\Model;

class Catalog
{
    private int $id;
    private string $title;
    private string $category;
    private ?string $img;

    private function __construct() {}

    public static function fromArray(array $data): self
    {
        if (!isset($data['id'])) {
            throw new \InvalidArgumentException("Catalog requires ID");
        }

        $catalog = new self();

        $catalog->id = (int)$data['id'];
        $catalog->title = $data['title'];
        $catalog->category = $data['category'];
        $catalog->img = $data['img'] ?? null;

        return $catalog;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getCategory(): string
    {
        return $this->category;
    }

    public function getImg(): ?string
    {
        return $this->img;
    }
}
