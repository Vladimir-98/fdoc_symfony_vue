<?php

namespace App\Service\FDoc;

use Symfony\Component\HttpClient\HttpClient;
use Symfony\Contracts\HttpClient\HttpClientInterface;

abstract class FDocClient implements FDocClientInterface
{

    protected string $baseUrl;
    protected static string $endPoint = '';
    protected static string $version = 'opengate/api/v1/';

    /** @var HttpClientInterface */
    private HttpClientInterface $client;

    public function __construct()
    {
        $this->baseUrl = $_ENV['FDOC_URL'] . '/';
        $this->client = HttpClient::create();
    }

    public static function getEndPoint(): string
    {
        return static::$endPoint;
    }

    abstract public function execute(...$arguments): array;

    /**
     * @param string $method
     * @param array $options
     * @return array
     */
    public function request(string $method, array $options = []): array
    {
        try {

            $endPoint = static::$version . static::$endPoint;

            $url = $this->baseUrl . $endPoint;

            $response = $this->client->request($method, $url, $options);

            if ($response->getStatusCode() !== 200) {

                FDocApi::logError('Request failed', [
                    'endpoint' => $endPoint,
                    'status_code' => $response->getStatusCode(),
                    'response' => $response->getContent(false)
                ]);

                return [];
            }

            return json_decode($response->getContent(), true) ?? [];

        } catch (\Exception $e) {
            FDocApi::logError('Exception during API request', [
                'exception' => $e->getMessage(),
                'endpoint' => $endPoint,
                'method' => $method,
                'options' => $options,
            ]);
            return [];
        }
    }
}