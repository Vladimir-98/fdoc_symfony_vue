<?php

namespace App\Service\FDoc\Endpoints;

use App\Service\FDoc\FDocClient;

/**
 * Sending a set of documents
 *
 * Class SendDocuments
 * @package App\Service\FDoc\Endpoints
 */
class SendDocuments extends FDocClient
{
    protected static string $endPoint = 'document';

    /**
     * @param mixed ...$arguments
     * @return array
     */
    public function execute(...$arguments): array
    {
        list($accessToken, $client, $documents, $package, $app) = $arguments;

        $documents = $documents->getAll()->map(fn($d) => $d->toArray());

        $body = [
            'documents' => $documents->toArray(),
            'client' => $client->toArray(),
            'package' => $package->toArray(),
            'app' => $app,
        ];

        $options = [
            'headers' => [
                'Authorization' => 'Bearer ' . $accessToken,
                'Content-Type' => 'application/json',
            ],
            'json' => $body,
        ];

        return $this->request(FDocClient::POST, $options);
    }
}
