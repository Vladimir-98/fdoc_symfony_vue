<?php

namespace App\Service\FDoc;

use App\Service\FDoc\Model\Client;
use App\Service\FDoc\Model\Package;
use App\Service\FDoc\Endpoints\Webhooks;
use App\Service\FDoc\Endpoints\AccessToken;
use App\Service\FDoc\Endpoints\VerifyApiKey;
use App\Service\FDoc\Endpoints\SendDocuments;
use App\Service\FDoc\Model\DocumentCollection;
use App\Service\FDoc\Endpoints\GetArchiveGuid;
use App\Service\FDoc\Endpoints\GetDocumentLink;
use App\Service\FDoc\Endpoints\GetArchiveToken;
use App\Service\FDoc\Endpoints\GetDocumentStatus;
use App\Service\FDoc\Endpoints\GetLinkArchiveZip;

/**
 * Class FDocApi
 * @package App\FDoc
 *
 * @method static array getLinkArchiveZip(string $token, string $guid)
 * @method static array getArchiveGuid(string $token, string $accessToken)
 * @method static array verifyApiKey(string $apiKey, string $app, string $grant)
 * @method static array setWebhooks(string $apiKey, string $url, string $app, string $grant)
 * @method static array getDocumentLink(string $id, string $idType, string $accessToken)
 * @method static array getArchiveToken(string $id, string $idType, string $accessToken)
 * @method static array getDocumentStatus(string $id, string $idType, string $accessToken)
 * @method static array accessToken(string $apiKey, string $app, string $grant, string $grantType, string $corpId)
 * @method static array sendDocuments(string $accessToken, Client $client, DocumentCollection $documents, Package $package, string $app)
 */
class FDocApi
{

    /** @return string[] */
    private static function getEndpoints(): array
    {
        return [
            'setWebhooks' => Webhooks::class,
            'accessToken' => AccessToken::class,
            'verifyApiKey' => VerifyApiKey::class,
            'sendDocuments' => SendDocuments::class,
            'getArchiveGuid' => GetArchiveGuid::class,
            'getDocumentLink' => GetDocumentLink::class,
            'getArchiveToken' => GetArchiveToken::class,
            'getLinkArchiveZip' => GetLinkArchiveZip::class,
            'getDocumentStatus' => GetDocumentStatus::class,
        ];
    }

    /**
     * @param string $name
     * @param array $arguments
     * @return mixed
     */
    public static function __callStatic(string $name, array $arguments)
    {
        $endpoints = self::getEndpoints();

        if (!array_key_exists($name, $endpoints)) {
            throw new \BadMethodCallException("Method {$name} is not defined in the FDocApi.");
        }

        $endpointClass = $endpoints[$name];
        $endpointInstance = new $endpointClass();

        return $endpointInstance->execute(...$arguments);
    }

    /**
     * @param string $message
     * @param array $context
     */
    public static function logError(string $message, array $context = []): void
    {
        $logMessage = "[" . date('Y-m-d H:i:s') . "] $message\n";
        foreach ($context as $key => $value) {
            $logMessage .= "$key: " . print_r($value, true) . "\n";
        }
        file_put_contents('var/log/f_doc-'.date('d').'.log',print_r($logMessage,true).PHP_EOL,FILE_APPEND);
    }
}
