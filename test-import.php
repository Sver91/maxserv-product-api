<?php

require_once '/var/www/html/vendor/autoload.php';

// Databaseverbinding maken
$connection = new \MaxServ\Core\Database\Connection(
    getenv('DB_HOST'),
    getenv('DB_USER'),
    getenv('DB_PASSWORD'),
    getenv('DB_DATABASE')
);

// De benodigde klassen aanmaken
$apiClient = new \MaxServ\App\Service\ProductApiClient();

$repository = new \MaxServ\App\Repository\ProductRepository($connection);

$importService = new \MaxServ\App\Service\ProductImportService(
    $apiClient,
    $repository
);

// De import uitvoeren
try {
    $amount = $importService->importProducts();

    echo $amount . ' producten geïmporteerd!';

} catch (\Throwable $exception) {
    echo 'De productimport is mislukt: ' . $exception->getMessage();

    throw $exception;
}
