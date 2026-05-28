<?php

namespace App\Controller\Api;

use App\Service\CatalogService;
use App\Controller\api\ApiResponse;
// require_once BASE_PATH . '/App/Service/CatalogService.php';
// require_once BASE_PATH . '/App/Controller/api/ApiResponse.php';

class DetailsApiController
{
    private CatalogService $catalogService;

    public function __construct(CatalogService $catalogService)
    {
        $this->catalogService = $catalogService;
    }

    public function show(): void
    {
        $id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);

        if ($id === false || $id === null || $id < 1) {
            ApiResponse::badRequest('Missing or invalid item id');
            return;
        }

        $item = $this->catalogService->getSingleItem($id);

        if (empty($item)) {
            ApiResponse::notFound('Catalog item not found');
            return;
        }

        ApiResponse::success($item, 'Item fetched successfully');
    }
}
