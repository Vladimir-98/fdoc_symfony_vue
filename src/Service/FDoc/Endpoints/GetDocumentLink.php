<?php

namespace App\Service\FDoc\Endpoints;

use App\Service\FDoc\FDocClient;

/**
 * Getting a link to a document
 *
 * Class GetDocumentLink
 * @package App\Service\FDoc\Endpoints
 */
class GetDocumentLink extends FDocClient
{
    protected static string $endPoint = 'document';

    /**
     * @param mixed ...$arguments
     * @return array
     */
    public function execute(...$arguments): array
    {
        list($id, $idType, $accessToken) = $arguments;

        $options = [
            'headers' => [
                'Authorization' => 'Bearer ' . $accessToken,
                'Content-Type' => 'application/json',
            ],
            'query' => [
                'id' => $id,
                'idType' => $idType,
            ],
        ];

        return $this->request(FDocClient::GET, $options);
    }
}
