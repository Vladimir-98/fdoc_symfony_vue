<?php

namespace App\Service;

use Symfony\Contracts\HttpClient\HttpClientInterface;

class DaDataService
{
    const POST = 'POST';
    private HttpClientInterface $client;
    private string $apiKey;
    private string $baseUrl;

    public function __construct(string $baseUrl, string $apiKey, HttpClientInterface $client)
    {
        $this->client = $client;
        $this->apiKey = $apiKey;
        $this->baseUrl = $baseUrl. '/';
    }

    public function getAddressByCadastr(?string $cadastr): ?string
    {
        if(!$cadastr) return null;

        try {
            $response = $this->client->request('POST', $this->baseUrl . 'findById/address', [
                'headers' => [
                    'Content-Type' => 'application/json',
                    'Accept' => 'application/json',
                    'Authorization' => 'Token ' . $this->apiKey,
                ],
                'json' => [
                    'query' => $cadastr,
                ],
            ]);

            $data = $response->toArray();

            if (isset($data['suggestions'][0])) {
                return $data['suggestions'][0]['value'];
            }

        } catch (\Exception $e) {}

        return null;
    }
}
