<?php

namespace App\DTO;

class CatalogDTO
{
    public function __construct(
        public int $id,
        public string $title,
        public string $category,
        public ?string $img
    ) {}
}
