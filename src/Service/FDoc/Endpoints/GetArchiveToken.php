<?php

namespace App\Service\FDoc\Endpoints;

use App\Service\FDoc\FDocClient;

/**
 * Getting a token for a package archive
 *
 * Class GetArchiveToken
 * @package App\Service\FDoc\Endpoints
 */
class GetArchiveToken extends FDocClient
{
    protected static string $endPoint = 'corp/archives/document';

    /**
     * @param mixed ...$arguments
     * @return array
     */
    public function execute(...$arguments): array
    {
        list($id, $idType, $accessToken) = $arguments;

        $body = [
            'id' => $id,
            'idType' => $idType,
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
