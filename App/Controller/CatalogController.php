<?php

namespace App\Controller;

use App\Service\CatalogService;

class CatalogController extends BaseController
{
    public function __construct(
        private CatalogService $catalogService
    ) {}

    public function home(): void
    {
        $pageTitle = "Personal Media Library";
        $section = "catalog";
        $random = $this->catalogService->getRandomCatalog();

        $this->view('home', compact(
            'pageTitle',
            'section',
            'random'
        ));
    }

    public function index(): void
    {
        $data = $this->catalogService->getCatalogPage($_GET);

        $this->view('catalog', $data);
    }
}
