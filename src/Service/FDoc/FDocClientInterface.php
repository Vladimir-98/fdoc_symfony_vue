<?php

namespace App\Service\FDoc;

/**
 * Interface FDocClientInterface
 * @package App\Service\FDoc
 */
interface FDocClientInterface
{
    const OK = 'OK';
    const GET = 'GET';
    const PUT = 'PUT';
    const POST = 'POST';
    const ERROR = 'ERROR';
    const SUCCESS = 'SUCCESS';

    const SIGNED = 'SIGNED';
    const PACKAGE = 'package';
    const DOCUMENT = 'document';

    const GRANT_TYPE_PASSWORD = 'password';
    const GRANT_TYPE_REFRESH_TOKEN = 'refreshToken';

    /**
     * @return string
     */
    public static function getEndPoint(): string;

    /**
     * @param string $method
     * @param array $options
     * @return array
     */
    public function request(string $method, array $options = []): array;

}