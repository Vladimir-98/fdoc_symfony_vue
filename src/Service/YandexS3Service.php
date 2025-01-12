<?php

namespace App\Service;

use Aws\S3\S3Client;
use GuzzleHttp\Client;
use Aws\S3\Exception\S3Exception;
use Symfony\Component\HttpFoundation\Response;

class YandexS3Service
{
    private string $bucket;
    private S3Client $client;

    private const REGION = 'ru-central1';
    private const ENDPOINT = 'https://storage.yandexcloud.net';

    public function __construct(string $bucket, string $accessKey, string $accessSecret)
    {
        $this->client = new S3Client([
            'version' => 'latest',
            'endpoint' => self::ENDPOINT,
            'region' => self::REGION,
            'credentials' => [
                'key' => $accessKey,
                'secret' => $accessSecret,
            ],
        ]);

        $this->bucket = $bucket;
    }

    /**
     * @return string
     */
    private function getFolder(): string
    {
        $folderName = date('Y-m') . '/';

        try {
            $this->client->headObject([
                'Bucket' => $this->bucket,
                'Key' => $folderName,
            ]);
        } catch (S3Exception $e) {
            if ($e->getStatusCode() === 404) {
                $this->createFolder($folderName);
            }
        }

        return $folderName;
    }

    /**
     * @param string $folderName
     */
    private function createFolder(string $folderName): void
    {
        try {
            $this->client->putObject([
                'Bucket' => $this->bucket,
                'Key' => $folderName,
            ]);
        } catch (S3Exception $e) {
            throw new \RuntimeException('Failed to create folder in S3: ' . $e->getMessage(), $e->getCode(), $e);
        }
    }

    /**
     * @param string $key
     * @return string|null
     */
    public function getObject(string $key): ?string
    {
        $key = ltrim(parse_url($key, PHP_URL_PATH), '/');

        try {
            $result = $this->client->getObject([
                'Bucket' => $this->bucket,
                'Key' => $key,
            ]);
            return $result['Body']->getContents();
        } catch (S3Exception $e) {
            return null;
        }
    }

    /**
     * @param string $url
     * @param string $filename
     * @return string|null
     */
    public function uploadZipFromUrl(string $url, string $filename): ?string
    {
        try {
            $client = new Client();
            $response = $client->get($url);

            $folderName = $this->getFolder();
            $key = $folderName . $filename . '.zip';

            $result = $this->client->putObject([
                'Bucket' => $this->bucket,
                'Key' => $key,
                'Body' => $response->getBody()->getContents(),
            ]);

            return $result['@metadata']['effectiveUri'];
        } catch (\Exception $e) {
            return null;
        }
    }

    /**
     * @param string $filename
     * @return Response|null
     */
    public function downloadObject(string $filename): ?Response
    {
        $fileContent = $this->getObject($filename);

        if (!$fileContent) {
            return null;
        }

        $mimeType = $this->getMimeType($filename);

        $response = new Response($fileContent);
        $response->headers->set('Content-Type', $mimeType);
        $response->headers->set('Content-Disposition', 'attachment; filename="' . basename($filename) . '"');

        return $response;
    }

    /**
     * @param string $filename
     * @return string
     */
    private function getMimeType(string $filename): string
    {
        $extension = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

        return match ($extension) {
            'jpg', 'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'webp' => 'image/webp',
            'gif' => 'image/gif',
            'pdf' => 'application/pdf',
            'doc', 'docx' => 'application/msword',
            'xls', 'xlsx' => 'application/vnd.ms-excel',
            'txt' => 'text/plain',
            default => 'application/octet-stream',
        };
    }
}
