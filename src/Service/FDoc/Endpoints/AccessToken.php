<?php

namespace App\Service\FDoc\Endpoints;

use App\Service\FDoc\FDocClient;

/**
 * Employee authentication request
 *
 * Class AccessToken
 * @package App\Service\FDoc\Endpoints
 */
class AccessToken extends FDocClient
{

    protected static string $endPoint = 'operator/accessToken';

    /**
     * @param mixed ...$arguments
     * @return array
     */
    public function execute(...$arguments): array
    {
        list($apiKey, $app, $grant, $grantType, $corpId) = $arguments;

        $options = [
            'json' => [
                'apiKey' => $apiKey,
                'grant' => $grant,
                'grantType' => $grantType,
                'app' => $app,
                'corpId' => $corpId,
            ],
        ];

        return $this->request(FDocClient::POST, $options);
    }
}