<?php

namespace App\Response;

use OpenApi\Annotations as OA;

class BaseResponse
{
    /**
     * @OA\Property(type="boolean", default="true")
     *
     * @var bool
     */
    public bool $status;

    /**
     * @OA\Property(type="string", default="Some message")
     *
     * @var string
     */
    public string $message;


    public function __construct(
        bool $status,
        string $message
    )
    {
        $this->status = $status;
        $this->message = $message;
    }
}