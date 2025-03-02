<?php

namespace App\Response;

use OpenApi\Annotations as OA;

class NotFoundResponse
{
    /**
     * @OA\Property(type="boolean", default="false")
     *
     * @var bool
     */
    public bool $status;

    /**
     * @OA\Property(type="string", default="Object not found!")
     *
     * @var string
     */
    public string $message;

}
