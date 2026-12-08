<?php

declare(strict_types=1);

namespace MaxServ\App\Repository;

use MaxServ\Core\Database\Connection;
use PDO;

class ProductRepository
{
    private PDO $pdo;

    public function __construct(Connection $connection)
    {
        $this->pdo = $connection->getConnection();
        
    }
    public function saveProducts(array $products): void
    {
        $sql = "
            INSERT INTO products (
                id,
                title,
                description,
                price,
                discount_percentage,
                brand,
                category,
                thumbnail,
                rating,
                stock
            ) VALUES (
                :id,
                :title,
                :description,
                :price,
                :discount_percentage,
                :brand,
                :category,
                :thumbnail,
                :rating,
                :stock
            )
            ON DUPLICATE KEY UPDATE
                title = VALUES(title),
                description = VALUES(description),
                price = VALUES(price),
                discount_percentage = VALUES(discount_percentage),
                brand = VALUES(brand),
                category = VALUES(category),
                thumbnail = VALUES(thumbnail),
                rating = VALUES(rating),
                stock = VALUES(stock)
        ";

        $statement = $this->pdo->prepare($sql);

        foreach ($products as $product) {
            $statement->execute([
                'id' => $product['id'],
                'title' => $product['title'],
                'description' => $product['description'],
                'price' => $product['price'],
                'discount_percentage' => $product['discountPercentage'],
                'brand' => $product['brand'] ?? null,
                'category' => $product['category'],
                'thumbnail' => $product['thumbnail'],
                'rating' => $product['rating'],
                'stock' => $product['stock'],
            ]);
        }
    }
    public function getAllProducts(): array
    {
        $sql = "SELECT * FROM products";

        $statement = $this->pdo->query($sql);

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }
    public function searchProducts(string $search): array
    {
        $sql = "SELECT * FROM products WHERE title LIKE :search";

        $statement = $this->pdo->prepare($sql);

        $statement->execute([
            'search' => '%' . $search . '%'
        ]);

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }
    public function getAllCategories(): array
    {
        $sql = "SELECT DISTINCT category FROM products ORDER BY category";

        $statement = $this->pdo->query($sql);

        return $statement->fetchAll(PDO::FETCH_COLUMN);
    }
    public function filterProducts(string $search, string $category, string $sort): array
    {
        $sql = "SELECT * FROM products WHERE title LIKE :search";

        $sortOptions = [
            'title_asc' => 'title ASC',
            'title_desc' => 'title DESC',
            'price_asc' => 'price ASC',
            'price_desc' => 'price DESC'
        ];

        $orderBy = $sortOptions[$sort] ?? '';

        if ($category !== '') {
            $sql .= " AND category = :category";
        }

        if ($orderBy !== '') {
            $sql .= " ORDER BY " . $orderBy;
        }
        
        $statement = $this->pdo->prepare($sql);

        $parameters = [
            'search' => '%' . $search . '%'
        ];

        if ($category !== '') {
            $parameters['category'] =$category;
        }
        
        $statement->execute($parameters);

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }
}
