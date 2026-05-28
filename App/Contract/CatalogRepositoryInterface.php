<?php

namespace App\Contract;


/**
 * Defines methods for retrieving catalog data
 * from the data source.
 */

interface CatalogRepositoryInterface
{
    public function getSingleItem(int $id): ?array;
    public function getCatalogCount(?string $category, ?string $search): int;
    public function getCatalog(
        ?string $section,
        ?string $search,
        int $limit,
        int $offset
    ): array;
}
