<?php

namespace App\Service\FDoc\Endpoints;

use App\Service\FDoc\FDocClient;

/**
 * Getting the status of a document or set.
 *
 * Class GetDocumentStatus
 * @package App\Service\FDoc\Endpoints
 */
class GetDocumentStatus extends FDocClient
{
    protected static string $endPoint = 'document/workflow/signing/status';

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
