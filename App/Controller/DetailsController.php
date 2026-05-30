<?php

namespace App\Controller;

use App\Service\CatalogService;

use App\Exception\NotFoundException;

/**
 * Handles displaying detailed information
 * for a single catalog item.
 */

class DetailsController extends BaseController
{
    private CatalogService $catalogService;

    public function __construct(CatalogService $catalogService)
    {
        // Inject catalog service dependency
        $this->catalogService = $catalogService;
    }

    // Show item details page
    public function show()
    {
        // Validate item ID from URL
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        // Redirect if ID is invalid
        if (!$id) {
            throw new NotFoundException("Invalid Item Id");
        }

        // Get item data from service
        $item = $this->catalogService->getSingleItem($id);

        // Redirect if item does not exist
        if (empty($item)) {
            throw new NotFoundException(
                'Item not found'
            );
        }

        // Page information
        $pageTitle = $item['title'];
        $section   = $item['category'];

        // Load details view
        $this->view('details', compact(
            'item',
            'pageTitle',
            'section'
        ));
    }
}
