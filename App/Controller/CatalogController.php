<?php

namespace App\Controller;

use App\Service\CatalogService;

class CatalogController
{
    private CatalogService $catalogService;

    public function __construct(CatalogService $catalogService)
    {
        $this->catalogService = $catalogService;
    }

    /**
     * Homepage (HTML)
     */
    public function home(): void
    {
        $pageTitle = "Personal Media Library";

        $section = "catalog";

        $random = $this->catalogService->getRandomCatalog();

        require BASE_PATH . '/view/home.php';
    }

    /**
     * Catalog Page (HTML)
     */
    public function index(): void
    {
        $data = $this->catalogService->getCatalogPage($_GET);

        extract($data);

        require BASE_PATH . '/view/catalog.php';
    }
}
