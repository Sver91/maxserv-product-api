<?php

declare(strict_types=1);

namespace MaxServ\App\Controller;

use MaxServ\Core\Render\TemplateRenderer;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Error\SyntaxError;
use MaxServ\App\Repository\ProductRepository;

readonly class IndexController
{
    public function __construct(
        private TemplateRenderer $templateRenderer,
        private ProductRepository $productRepository
    ) {
    }

    /**
     * @throws RuntimeError
     * @throws SyntaxError
     * @throws LoaderError
     */
    public function index(): void
    {
        $search = $_GET['search'] ?? '';
        $category = $_GET['category'] ?? '';
        $sort = $_GET['sort'] ?? '';
        $categories = $this->productRepository->getAllCategories();

            $products = $this->productRepository->filterProducts($search, $category, $sort);

        echo $this->templateRenderer->render('index.html.twig', [
            'products' => $products,
            'search' => $search,
            'category' => $category,
            'sort' => $sort,
            'categories' => $categories
        ]);
    }
}
