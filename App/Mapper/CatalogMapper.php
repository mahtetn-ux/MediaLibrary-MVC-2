<?php

namespace App\Mapper;

use App\Model\Catalog;
use App\DTO\CatalogDTO;

class CatalogMapper
{
    public static function toModel(array $data): Catalog
    {
        return Catalog::fromArray([
            'id' => $data['media_id'] ?? null,
            'title' => $data['title'] ?? '',
            'category' => $data['category'] ?? '',
            'img' => $data['img'] ?? null
        ]);
    }

    public static function toDTO(Catalog $catalog): CatalogDTO
    {
        return new CatalogDTO(
            $catalog->getId(),
            $catalog->getTitle(),
            $catalog->getCategory(),
            $catalog->getImg()
        );
    }
}
