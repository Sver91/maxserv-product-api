<?php

declare(strict_types=1);

namespace MaxServ\App\Service;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use JsonException;

class ProductApiClient
{
    private Client $client;

    public function __construct()
    {
        $this->client = new Client();
    }

    public function getProducts(): array
    {
        try {
            $response = $this->client->get('https://dummyjson.com/products?limit=100');

            $body = $response->getBody()->getContents();

            $data = json_decode($body, true, 512, JSON_THROW_ON_ERROR);

            if (!isset($data['products']) || !is_array($data['products'])) {
                throw new \RuntimeException(
                    'De API-respons bevat geen geldige productenlijst.'
                );
            }

            return $data['products'];

        } catch (GuzzleException $exception) {
            throw new \RuntimeException(
                'Er is een fout opgetreden bij het ophalen van producten.',
                0,
                $exception
            );

        } catch (JsonException $exception) {
            throw new \RuntimeException(
                'De API heeft ongeldige JSON teruggegeven.',
                0,
                $exception
            );
        }
    }
}
