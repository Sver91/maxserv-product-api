<?php

declare(strict_types=1);

namespace MaxServ\App\Service;

use MaxServ\App\Repository\ProductRepository;

class ProductImportService
{

    private ProductApiClient $apiClient;
    private ProductRepository $productRepository;

    public function __construct(
        ProductApiClient $apiClient,
        ProductRepository $productRepository
    ){
        $this->apiClient = $apiClient;
        $this->productRepository = $productRepository;
    }

    public function importProducts(): int
    {
        $products = $this->apiClient->getProducts();

        $this->productRepository->saveProducts($products);

        return count($products);
    }
}
