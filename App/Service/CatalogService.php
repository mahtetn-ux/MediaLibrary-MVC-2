<?php

namespace App\Service;

use App\Repository\CatalogRepository;
use App\Mapper\CatalogMapper;
use App\DB\Database;

class CatalogService extends BaseService
{
    private const ITEMS_PER_PAGE = 8;

    private const ALLOWED_CATEGORIES = [
        'books',
        'movies',
        'music'
    ];

    protected function makeDefaultRepository()
    {
        return new CatalogRepository(Database::getConnection());
    }

    // -----------------------------
    // MAIN ENTRY POINT
    // -----------------------------
    public function getCatalogPage(array $queryParams): array
    {
        $section = $this->getCategory($queryParams);
        $search = $this->getSearchTerm($queryParams);
        $currentPage = $this->getCurrentPage($queryParams);

        $totalItems = $this->repo->getCatalogCount($section, $search);
        $totalItems = $totalItems ?? 0;

        $foundInFullCatalog = 0;

        if ($search !== null && $section !== null) {
            $foundInFullCatalog = $this->repo->getCatalogCount(null, $search) ?? 0;
        }

        $pagination = $this->buildPagination($totalItems, $currentPage);

        $catalogModels = $this->repo->getCatalog(
            $section,
            $search,
            $pagination['limit'],
            $pagination['offset']
        );

        $catalog = array_map(
            fn($item) => CatalogMapper::toDTO($item),
            $catalogModels
        );

        return [
            'catalog' => $catalog,
            'section' => $section,
            'search' => $search,
            'currentPage' => $pagination['currentPage'],
            'totalPages' => $pagination['totalPages'],
            'totalItems' => $totalItems,
            'foundInFullCatalog' => $foundInFullCatalog,
            'pageTitle' => $this->buildPageTitle($section)
        ];
    }

    // -----------------------------
    // CATEGORY
    // -----------------------------
    private function getCategory(array $queryParams): ?string
    {
        $category = $queryParams['cat'] ?? null;

        if ($category && in_array($category, self::ALLOWED_CATEGORIES, true)) {
            return $category;
        }

        return null;
    }

    public function getSingleItem(int $id): ?array
    {
        return $this->repo->getSingleItem($id);
    }

    public function getRandomCatalog(): array
    {
        $models = $this->repo->getRandomCatalog();

        return array_map(
            fn($item) => CatalogMapper::toDTO($item),
            $models
        );
    }
    // -----------------------------
    // SEARCH
    // -----------------------------
    private function getSearchTerm(array $queryParams): ?string
    {
        $search = trim($queryParams['s'] ?? '');
        return $search !== '' ? $search : null;
    }

    // -----------------------------
    // PAGE
    // -----------------------------
    private function getCurrentPage(array $queryParams): int
    {
        $page = filter_var($queryParams['pg'] ?? 1, FILTER_VALIDATE_INT);

        return ($page === false || $page < 1) ? 1 : $page;
    }

    // -----------------------------
    // PAGINATION
    // -----------------------------
    private function buildPagination(int $totalItems, int $currentPage): array
    {
        $totalPages = max(1, (int) ceil($totalItems / self::ITEMS_PER_PAGE));

        if ($currentPage > $totalPages) {
            $currentPage = $totalPages;
        }

        return [
            'limit' => self::ITEMS_PER_PAGE,
            'offset' => ($currentPage - 1) * self::ITEMS_PER_PAGE,
            'currentPage' => $currentPage,
            'totalPages' => $totalPages
        ];
    }

    // -----------------------------
    // TITLE
    // -----------------------------
    private function buildPageTitle(?string $section): string
    {
        return $section ? ucfirst($section) : "Full Catalog";
    }
}
