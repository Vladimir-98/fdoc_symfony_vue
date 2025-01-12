<?php

namespace App\Service\FDoc\Endpoints;

use App\Service\FDoc\FDocClient;

/**
 * Checking the access code (API Key)
 *
 * Class VerifyApiKey
 * @package App\Service\FDoc\Endpoints
 */
class VerifyApiKey extends FDocClient
{
    protected static string $endPoint = 'verifyApiKey';

    /**
     * @param mixed ...$arguments
     * @return array
     */
    public function execute(...$arguments): array
    {
        list($apiKey, $app, $grant) = $arguments;

        $options = [
            'query' => [
                'apiKey' => $apiKey,
                'app' => $app,
            ],
            'headers' => [
                'Authorization' => 'Basic ' . $grant,
            ],
        ];

        return $this->request(FDocClient::GET, $options);
    }
}
