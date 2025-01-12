<?php

namespace App\Service\FDoc\Endpoints;

use App\Service\FDoc\FDocClient;

/**
 * Return link to zip archive
 *
 * Class GetLinkArchiveZip
 * @package App\Service\FDoc\Endpoints
 */
class GetLinkArchiveZip extends FDocClient
{
    protected static string $version = 'archive-srv/api/v1/archive/';
    protected static string $endPoint = '/download/';

    /**
     * @param mixed ...$arguments
     * @return array
     */
    public function execute(...$arguments): array
    {
        list($token, $guid) = $arguments;

        $isString = !empty($token) && !empty($guid);

        $link = $isString ? $this->baseUrl . self::$version . $token . self:: $endPoint . $guid : null;

        return [
            'success' => $isString,
            'link' => $link
        ];
    }
}
