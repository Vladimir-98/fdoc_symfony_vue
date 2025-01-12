<?php

namespace App\Service\FDoc\Endpoints;

use App\Service\FDoc\FDocClient;

/**
 * Set Webhooks
 *
 * Class VerifyApiKey
 * @package App\Service\FDoc\Endpoints
 */
class Webhooks extends FDocClient
{
    protected static string $endPoint = 'corp/webhooks';

    /**
     * @param mixed ...$arguments
     * @return array
     */
    public function execute(...$arguments): array
    {
        list($apiKey, $url, $app, $grant) = $arguments;

        $options = [
            'headers' => [
                'Authorization' => 'Basic ' . $grant,
            ],
            'json' => [
                'apiKey' => $apiKey,
                'events' => [
                    [
                        'url' => $url,
                        'code' => 'SetStatus'
                    ]
                ],
                'channelTypeCode' => 'API',
                'app' => $app,
            ],
        ];

        return $this->request(FDocClient::PUT, $options);
    }
}
