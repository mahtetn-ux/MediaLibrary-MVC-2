<?php

namespace App\Controller\Api;

use App\Service\CatalogService;

// require_once BASE_PATH . '/App/Service/CatalogService.php';
// require_once BASE_PATH . '/App/Controller/api/ApiResponse.php';

class CatalogApiController
{
    private CatalogService $catalogService;

    public function __construct(CatalogService $catalogService)
    {
        $this->catalogService = $catalogService;
    }

    public function index(): void
    {
        $data = $this->catalogService->getCatalogPage($_GET);

        ApiResponse::success($data, 'Catalog fetched successfully');
    }
}
