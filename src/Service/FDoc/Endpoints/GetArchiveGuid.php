<?php

namespace App\Service\FDoc\Endpoints;

use App\Service\FDoc\FDocClient;

/**
 * Getting a guid for a package archive
 *
 * Class GetArchivePackage
 * @package App\Service\FDoc\Endpoints
 */
class GetArchiveGuid extends FDocClient
{
    protected static string $version = 'archive-srv/api/v1/';
    protected static string $endPoint = 'archive/package';

    /**
     * @param mixed ...$arguments
     * @return array
     */
    public function execute(...$arguments): array
    {
        list($token, $accessToken) = $arguments;

        $body = [
            'token' => $token,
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
